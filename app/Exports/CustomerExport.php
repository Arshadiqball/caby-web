<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomerExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }
    /**
     * Query to fetch the data for export
     */
    public function query()
    {
        $query = User::query()->where("role", "=", USER_ROLE);
        if ( $this->filters['search_value'] &&  $this->filters['search_value']) {
            $search =  $this->filters['search_value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
            $query->orWhere('user_code', 'ILIKE', "%$search%");

        }

        if( $this->filters["status"] &&  $this->filters["status"] != "all"){
            $query->where("status",  $this->filters["status"]);
        }

        if( $this->filters["gender"] &&  $this->filters["gender"] != "all"){
            $query->where("gender",  $this->filters["gender"]);
        }
        if ( $this->filters['start_date'] &&  $this->filters['end_date']) {
            $query->whereBetween('created_at', [date("Y-m-d", strtotime( $this->filters['start_date'])), date("Y-m-d", strtotime( $this->filters['end_date']))]);
        } elseif ( $this->filters['start_date']) {
            $query->whereDate('created_at', '>=', date("Y-m-d", strtotime( $this->filters['start_date'])));
        } elseif ( $this->filters['end_date']) {
            $query->whereDate('created_at', '<=', date("Y-m-d", strtotime( $this->filters['end_date'])));
        }

        return $query;
    }

    public function headings(): array
    {
        return ['Sl No.', 'User Code', 'Name', 'Email', 'Phone', 'Gender', 'Date of Birth', 'Wallet Amount', 'Registered On', 'Status'];
    }

    /**
     * Map the data to match the specified columns
     */
    public function map($user): array
    {
        static $index = 1;
        return [
            $index++,
            $user->user_code,
            $user->name,
            $user->email,
            $user->dial_code." ".$user->phone,
            $user->gender_text,
            $user->dob,
            $user->wallet_amount,
            $user->format_created_at,
            $user->status_text
        ];
    }

}

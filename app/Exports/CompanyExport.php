<?php
namespace App\Exports;

use App\Models\Companies;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CompanyExport implements FromQuery, WithHeadings, WithMapping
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
        $query = Companies::query();
        $query->with('user');
        $query->whereHas('user', function ($query) {
            $query->where('role', COMPANY_ROLE); // Filter by user role
        });
        if ($this->filters['search_value'] && $this->filters['search_value']) {
            $search = $this->filters['search_value'];
            $query->where('company_name', 'ILIKE', "%$search%");
            $query->orWhere('contact_person', 'ILIKE', "%$search%");
            $query->orWhereHas('user', function ($query) use ($search) {
                $query->where('email', 'ILIKE', "%$search%");
                $query->orWhere('user_code', 'ILIKE', "%$search%");
            });
        }

        if($this->filters["status"] && $this->filters["status"] != "all"){
            $query->WhereHas('user', function ($query)  {
                $query->where("status", $this->filters["status"]);
            });
        }

        if ($this->filters['start_date'] && $this->filters['end_date']) {
            $query->whereBetween('companies.created_at', [date("Y-m-d", strtotime($this->filters['start_date'])), date("Y-m-d", strtotime($this->filters['end_date']))]);
        } elseif ($this->filters['start_date']) {
            $query->whereDate('companies.created_at', '>=', date("Y-m-d", strtotime($this->filters['start_date'])));
        } elseif ($this->filters['end_date']) {
            $query->whereDate('companies.created_at', '<=', date("Y-m-d", strtotime($this->filters['end_date'])));
        }

        return $query;
    }

    public function headings(): array
    {
        return ['Sl No.', 'Company Code', 'Name', 'Contact Person', 'Email', 'Phone', 'Document Number','Document Expiry Date',  'Account Number', 'Bank Name', 'Swift Code', 'IBAN Code', 'Registered On', 'Status'];
    }

    /**
     * Map the data to match the specified columns
     */
    public function map($user): array
    {
        static $index = 1;
        return [
            $index++,
            $user->user->user_code,
            $user->company_name,
            $user->contact_person,
            $user->user->email,
            $user->user->dial_code." ".$user->user->phone,
            $user->document_number,
            $user->expiry_date,
            $user->account_number,
            $user->bank_name,
            $user->swift_code,
            $user->iban_code,
            $user->format_created_at,
            $user->user->status_text
        ];
    }

}

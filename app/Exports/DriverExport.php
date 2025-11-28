<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DriverExport implements FromQuery, WithHeadings, WithMapping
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
        $query = User::query()->where("role", "=", DRIVER_ROLE);
        $query->with(['driverCompany', 'driver_details']);
        if ($this->filters['search_value'] && $this->filters['search_value']) {
            $search = $this->filters['search_value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
            $query->orWhere('user_code', 'ILIKE', "%$search%");
        }
        if($this->filters['company'] && $this->filters['company'] != "all"){
            $query->where('company_id', $this->filters['company']);
        }
        if($this->filters['gender'] && $this->filters['gender'] != "all"){
            $query->where('gender', $this->filters['gender']);
        }
        if($this->filters['status'] && $this->filters['status'] != "all"){
            $query->where('status', $this->filters['status']);
        }

        return $query;
    }

    public function headings(): array
    {
        return ['Sl No.', 'Driver ID', 'Company', 'Name', 'Email', 'Phone', 'Gender', 'Date of Birth', 'Wallet Amount', 'Registered On', 'Vehicle Type', 'Vehicle Make', 'Vehicle Model', 'Licence Number', 'License Expiry Date', 'RTA Permit Number', 'RTA Permit Expiry Date', 'Emirates ID Number', 'Emirates ID Expiry Date', 'Ownership Certificate Number', 'Ownership Certificate Expiry Date'];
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
            $user->driverCompany->company_name ?? 'N/A',
            $user->name,
            $user->email,
            $user->dial_code." ".$user->phone,
            $user->gender_text,
            $user->dob,
            $user->wallet_amount,
            $user->format_created_at,
            $user->driver_details->vehicleType->name ?? 'N/A',
            $user->driver_details->vehicleMake->name ?? 'N/A',
            $user->driver_details->vehicleModel->name?? 'N/A',
            $user->driver_details->driving_licence_number ?? 'N/A',
            $user->driver_details->driving_licence_expiry_date ?? 'N/A',
            $user->driver_details->rta_permit_number?? 'N/A',
            $user->driver_details->rta_permit_expiry_date?? 'N/A',
            $user->driver_details->emirates_id_number?? 'N/A',
            $user->driver_details->emirates_id_expiry_date?? 'N/A',
            $user->driver_details->ownership_certifcate_number?? 'N/A',
            $user->driver_details->ownership_certifcate_expiry_date?? 'N/A',
        ];
    }

}

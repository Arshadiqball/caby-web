<?php
namespace App\Exports;

use App\Models\Bookings;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RiderExport implements FromQuery, WithHeadings, WithMapping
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
        $query = Bookings::query();
        $query->with(['user', 'driver', 'vehicleType']);
        if ($this->filters['search_value'] && $this->filters['search_value']) {
            $search = $this->filters['search_value'];
            $query->where('booking_code', 'ILIKE', "%$search%");
            $query->orWhereHas('user', function ($query) use ($search) {
                $query->where('name', 'ILIKE', "%$search%");
            });
        }

        if ($this->filters['start_date'] && $this->filters['end_date']) {
            $query->whereBetween('created_at', [date("Y-m-d 00:00:00", strtotime($this->filters['start_date'])), date("Y-m-d 23:59:59", strtotime($this->filters['end_date']))]);
        } elseif ($this->filters['start_date']) {
            $query->whereDate('created_at', '>=', date("Y-m-d", strtotime($this->filters['start_date'])));
        } elseif ($this->filters['end_date']) {
            $query->whereDate('created_at', '<=', date("Y-m-d", strtotime($this->filters['end_date'])));
        }

        if($this->filters["payment_status"] && $this->filters["payment_status"] != "all"){
            $query->Where('payment_type', $this->filters["payment_status"]);
        }

        if($this->filters["booking_status"] && $this->filters["booking_status"] != "all"){
            $query->Where('booking_status', $this->filters["booking_status"]);
        }

        return $query;
    }

    public function headings(): array
    {
        return ['Sl No.', 'Booking Status', 'Booking Code', 'Pickup Location', 'Drop Location', 'Vehicle Type', 'Payment Type', 'Base Fare', 'RTA Commission', 'Rate Per Kilometer', 'Total Kilometer Charge', 'Total Charge', 'Amount to pay', 'Wallet Amount Used', 'Distance Kilometer', 'Driver Instructions', 'Friend Name', 'Friend Phone Number', 'Driver Name', 'Driver Commission', 'Cabby Commission', 'Salik', 'Surcharge', 'City Crossing Fee', 'Booking On', 'Cancel Title', 'Cancel Reason', 'Overall Rating', 'Driver Rating', 'Refer a Friend Rating'];
    }

    /**
     * Map the data to match the specified columns
     */
    public function map($user): array
    {
        static $index = 1;
        return [
            $index++,
            booking_status_text($user->booking_status),
            $user->booking_code,
            $user->pickup_location_name,
            $user->dropoff_location_name,
            $user->vehicleType->name,
            $user->payment_type,
            $user->base_fare,
            $user->rta_commssion,
            $user->rate_per_km,
            $user->total_km_charge,
            $user->total_charge,
            $user->amount_to_pay,
            $user->wallet_amount_used,
            $user->distance_km,
            $user->driver_instructions,
            $user->friend_name,
            $user->friend_phone_number,
            $user->driver->name,
            $user->driver_commission,
            $user->caby_commission,
            $user->salik,
            $user->surcharge,
            $user->city_crossing_fee,
            $user->format_created_at,
            $user->cancell_title,
            $user->cancell_reason,
            $user->overall_rating,
            $user->driver_rating,
            $user->refer_friend_rating

        ];
    }

}

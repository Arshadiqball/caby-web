<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Bookings;

class ProcessScheduledOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:process-scheduled-order';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        date_default_timezone_set('Asia/Dubai');
        $list = Bookings::where(['is_scheduled'=>1,'booking_status'=>BOOKING_STATUS_PENDING])->whereDate('needed_date','=',date('Y-m-d'))->where('needed_time','=',date('H:i').":00")->get();
        if($list->count() > 0){
            foreach($list as $k){
                exec("php " . base_path() . "/artisan app:assign-scheduled-order-to-driver " . $k->id . " > /dev/null 2>&1 & ");
            }
        }
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Bookings;
use App\Models\WalletHistories;
use App\Models\User;

class AlloteCommissionToDriver extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:allote-commission-to-driver {id}';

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
        $id = $this->argument("id");

        $order = Bookings::with(['user'])->where(['id'=>$id,'booking_status'=>BOOKING_COMPLETED])->get();
        if($order->count() > 0){
            $order = $order->first();
            //base fare+ rate per km+waiting charge+surge charge
            $coomon_charge = $order->base_fare + $order->total_km_charge + $order->surcharge + $order->waiting_charge - $order->coupon_discount;

            $caby_commission = ($coomon_charge * $order->caby_commission) / 100;

            $item= Bookings::find($order->id);
            $item->caby_commission_amount = $caby_commission;
            $item->driver_amount_transfered =  ( $coomon_charge - $caby_commission + $order->salik + $order->city_crossing_fee);
            $item->save();


            $user = User::find($order->driver_id);
            $user->wallet_amount = $user->wallet_amount + $item->driver_amount_transfered;
            $user->save();

            $wallet = new WalletHistories();
            $wallet->user_id = $order->driver_id;
            $wallet->pay_type = 'credit';
            $wallet->amount = $item->driver_amount_transfered;
            $wallet->remark = "commssion for  for the booking #".$order->booking_code;
            $wallet->created_at = gmdate('Y-m-d H:i:s');
            $wallet->updated_at = gmdate('Y-m-d H:i:s');
            $wallet->save();
        }
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\Bookings;

class SendBookingNotificationToUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-booking-notification-to-user {id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    protected $firebaseService;
    protected $notificationService;
    protected $database;

    public function __construct(FirebaseService $firebaseService,FirebasePushNotificationService $notificationService)
     {
         parent::__construct();
 
         $this->database = $firebaseService->getDatabase();
         $this->notificationService = $notificationService;
       
     }
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $id = $this->argument("id");

        $order = Bookings::with(['user'])->where(['id'=>$id])->get();
        if($order->count() > 0){
            $order = $order->first();

            $notification_id = time();
            if($order->booking_status == BOOKING_STATUS_PENDING){
                $ntype = 'pending_booking';
                $title = "Finding Your Caby";
                $description = 'Your booking has been placed. finding your caby';
            }
            if($order->booking_status == BOOKING_CABY_ON_THE_WAY){
                $ntype = 'caby_on_the_way';
                $title = "Caby is on the way";
                $description = 'Your caby is on the way to pickup point';
            }
            if($order->booking_status == BOOKING_CABY_ARRIVED_ON_PICKUP_POINT){
                $ntype = 'caby_arrived';
                $title = "Your caby has arrived";
                $description = 'Your caby has been arrived at pick up point';
            }
            if($order->booking_status == BOOKING_CABY_STARTED_JURNEY){
                $ntype = 'started_jurney';
                $title = "En route to destincation";
                $description = 'En route to destincation';
            }
            if($order->booking_status == BOOKING_COMPLETED){
                $ntype = 'booiking_completed';
                $title = "Journey Completed";
                $description = 'Your booking has been completed.';
            }
            if($order->booking_status == BOOKING_CANCELLED){
                $ntype = 'bookking_cnacelled';
                $title = "Booking cancelled";
                $description = 'Your booking has been cancelled';
            }
            if($order->booking_status == BOOKING_DRIVER_CANCELLED){
                $ntype = 'bookking_cancelled_by_driver';
                $title = "Booking cancelled";
                $description = 'Your booking has been cancelled by driver';
            }

            $customer = $order->user;

            if (!empty($customer->firebase_user_key)) {
                $notification_data["Nottifications/" . $customer->firebase_user_key . "/" . $notification_id] = [
                    "title" => $title,
                    "description" => $description,
                    "notificationType" => $ntype,
                    "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                    "order_id" => (string) $id,
                    "url" => "",
                    "imageURL" => '',
                    "read" => "0",
                    "seen" => "0",
                ];
                $this->database->getReference()->update($notification_data);
            }
            if (!empty($customer->user_device_token)) {
                if($ntype){
                    $result = $this->notificationService->sendNotification($customer->user_device_token,
                        [
                            "title" => $title,
                            "body" => $description
                        ],
                        [
                            "type" => $ntype,
                            "notificationID" => (string)$notification_id,
                            "order_id" => (string) $id,
                            "imageURL" => "",
                        ]);
                    printr($result);
                }
            }
        }
    }
}

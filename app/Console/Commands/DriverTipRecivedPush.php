<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\TipAmount;


class DriverTipRecivedPush extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:driver-tip-recived-push {id}';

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

        $order = TipAmount::with(['driver'])->where(['id'=>$id])->get();
        if($order->count() > 0){
            $order = $order->first();

            $notification_id = time();
            $ntype = 'tip_received';
            $title = "Tip Received";
            $description = 'You have successfully recived a tip for your last ride';

            $customer = $order->driver;

            if (!empty($customer->firebase_user_key)) {
                $notification_data["Nottifications/" . $customer->firebase_user_key . "/" . $notification_id] = [
                    "title" => $title,
                    "description" => $description,
                    "notificationType" => $ntype,
                    "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                    "order_id" => (string) $order->booking_id,
                    "url" => "",
                    "imageURL" => '',
                    "read" => "0",
                    "seen" => "0",
                ];
                $this->database->getReference()->update($notification_data);
            }
            if (!empty($customer->user_device_token)) {
                 $result = $this->notificationService->sendNotification($customer->user_device_token,
                    [
                        "title" => $title,
                        "body" => $description
                    ],
                    [
                        "type" => $ntype,
                        "notificationID" => (string)$notification_id,
                        "order_id" => (string) $order->booking_id,
                        "imageURL" => "",
                    ]);
                printr($result);
            }
        }
    }
}

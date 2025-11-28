<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\Bookings;
use App\Models\DriverAllotedOrders;
use App\Models\User;

class AssignScheduledOrderToDriver extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:assign-scheduled-order-to-driver {id}';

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
            if($order->is_scheduled == 0){
                echo "not schedulked order"; exit;
            }
            $this->selectDriver($order);
        }
    }

    public function selectDriver($order){
            sleep(10);
            $vehicle_type_id = $order->vehicle_type_id;
            $latitude  = $order->pickup_latitude;
            $longitude = $order->pickup_longitude;
            $customer_user_id = $order->user_id;
            $distance  = 50;

            $distanceQuery = User::select([
                        'users.id',
                        \DB::raw("6371 * acos(cos(radians(" . $latitude . "))
                        * cos(radians(latitude::float))
                        * cos(radians(longitude::float) - radians(" . $longitude . "))
                        + sin(radians(" . $latitude . "))
                        * sin(radians(latitude::float))) AS distance"),
                        'vehicle_types.position',
                        'vehicle_types.name as vehicle_type_name',
                        'vehicle_types.map_icon'
                    ])
                    ->whereNotIn('users.id', DriverAllotedOrders::where(['order_status' => config('global.driver_alloted_order_status_pending')])->select('driver_id'))
                    ->whereNotIn('users.id', DriverAllotedOrders::where(['order_status' => config('global.driver_alloted_order_status_accepted')])->select('driver_id'))
                    
                    ->where('users.id', '!=', $customer_user_id)
                    ->where([
                        'role' => DRIVER_ROLE,
                        'deleted' => 0,
                        'hide_profile' => 0,
                        'users.status' => 1
                    ])
                    ->whereNotNull('latitude')
                    ->where('longitude', '!=', 0)
                    ->whereNotNull('access_token')
                    ->where('user_device_token', '!=', '')
                    ->join('driver_details', 'driver_details.user_id', 'users.id')
                    ->join('vehicle_types', 'vehicle_types.id', 'driver_details.vehicle_type_id');

            
                $distanceQuery = $distanceQuery->where('driver_details.vehicle_type_id','=',$vehicle_type_id);
        
        
            // Use a derived table to filter by distance and join to get full user details
            $users = \DB::table(\DB::raw("({$distanceQuery->toSql()}) as distance_table"))
                        ->mergeBindings($distanceQuery->getQuery())  // Bind parameters from the subquery
                        ->where('distance', '<=', $distance)  // Filter by 50 km radius
                        ->join('users', 'users.id', '=', 'distance_table.id') // Join to get complete user info
                        ->orderBy('distance', 'asc')
                        ->limit(1)
                        ->get();
            printr($users->toArray());
            $more_usrs = 1;
            if($users->count() > 0){
                $order_id = $order->id;
                $customer = $users->first();
                
                echo $customer->name."---";
                $check = DriverAllotedOrders::where(['order_id'=>$order_id,'order_status'=>config('global.driver_alloted_order_status_pending')])->get();
                if($check->count() > 0){
                    DriverAllotedOrders::where(['order_id'=>$order_id,'order_status'=>config('global.driver_alloted_order_status_pending')])->update(['order_status'=>config('global.driver_alloted_order_status_no_response'),'updated_at'=>gmdate('Y-m-d H:i:s')]);
                }
                    $allote = new DriverAllotedOrders();
                    $allote->driver_id =  $customer->id;
                    $allote->order_id  = $order_id;
                    $allote->order_status = config('global.driver_alloted_order_status_pending');
                    $allote->created_at = gmdate('Y-m-d H:i:s');
                    $allote->updated_at = gmdate('Y-m-d H:i:s');
                    $allote->save();

                    
                        $title = 'New Order';
                        $description = "You have a new order #".$order->booking_code." ";
                        $ntype = 'driver_new_order';
                        

                    $notification_id = time();
                    if (!empty($customer->firebase_user_key)) {
                        $notification_data["Nottifications/" . $customer->firebase_user_key . "/" . $notification_id] = [
                            "title" => $title,
                            "description" => $description,
                            "notificationType" => $ntype,
                            "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                            "orderId" => (string) $order_id,
                            "invoiceId" => (string) $order->booking_code,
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
                            "orderId" => (string) $order_id,
                            "invoiceId" => (string) $order->booking_code,
                            "imageURL" => "",
                        ]);
                        
                    }
            }else{
                $more_usrs = 0;
            }

            

            if($more_usrs == 1){
                sleep(20);
                $orderData = Bookings::find($order->id);
                if($orderData->booking_status == BOOKING_STATUS_PENDING){
                    $this->selectDriver($order);
                }else{
                    echo "order status already changed from pending";
                }
                
            }else{
                echo "no more drivers";

                $orderData = Bookings::find($order->id);
                if($orderData->booking_status == BOOKING_STATUS_PENDING){
                    $item = Bookings::find($order->id);
                    $item->booking_status = BOOKING_CANCELLED;
                    $item->updated_at = gmdate('Y-m-d H:i:s');
                    $item->save();
                    exec("php " . base_path() . "/artisan app:send-booking-notification-to-user " . $order->id . " > /dev/null 2>&1 & ");
                }
            }
    }
}

<?php

$config['server_mode']                  = 'live'; //live

$config['site_name']                                    = env("APP_NAME", 'Caby');
$config['date_timezone']                                = 'Asia/Dubai';
$config['datetime_format']                                = 'M d, Y h:i A';
$config['date_format']                                    = 'M d, Y';
$config['date_format_excel']                            = 'd/m/Y';
$config['default_currency_code']                        = 'AED';
$config['booking_prefix']                        = 'CB';
$config['user_prefix']                        = 'CBU';
$config['driver_prefix']                        = 'CBD';

$config['upload_bucket']                        = 'public'; //'s3';//s3
$config['upload_path']                                  = 'storage/';
$config['user_image_upload_dir']                        = 'users/';
$config['vehicle_type_image_upload_dir']                        = 'vehicle_types/';
$config['vehicle_make_image_upload_dir']                        = 'vehicle_makes/';
$config['driver_docs_upload_dir']                        = 'driver_docs/';


$config['google_map_key']                       = 'AIzaSyBjQCbGVJJAE_tUGqE7tHJr9XsHQPQ1d6U';
$config['socket_url']                           = 'http://dxbitprojects.com:4001/';


$config['driver_alloted_order_status_pending']             = 0;
$config['driver_alloted_order_status_accepted']            = 1;
$config['driver_alloted_order_status_rejected']            = 2;
$config['driver_alloted_order_status_no_response']         = 3;
$config['driver_alloted_order_status_completed']           = 4;


define('ADMIN_ROLE',1);
define('USER_ROLE',3);
define('DRIVER_ROLE',4);
define('COMPANY_ROLE',5);

define('MALS_CODE',1);
define('ATTRACTION_CODE',2);
define('BUSINESS_CODE',3);
define('MEDICAL_CODE',4);


define('PAYMENT_TYPE_CARD', 1);
define('PAYMENT_TYPE_CASH', 2);
define('PAYMENT_TYPE_WALLET', 3);
define('PAYMENT_TYPE_APPLE_PAY', 4);
define('PAYMENT_TYPE_GOOGLE_PAY', 5);
define('PAYMENT_TYPE_SAMSUNG_PAY', 6);

define("BOOKING_STATUS_PENDING",0);
define("BOOKING_CABY_ON_THE_WAY",1);
define("BOOKING_CABY_ARRIVED_ON_PICKUP_POINT",2);
define("BOOKING_CABY_STARTED_JURNEY",3);
define("BOOKING_COMPLETED",4);
define("BOOKING_CANCELLED",10);
define("BOOKING_DRIVER_CANCELLED",11);
return $config;

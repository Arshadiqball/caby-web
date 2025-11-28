<?php

use Twilio\Rest\Client;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Illuminate\Support\Facades\Auth;
use Twilio\Exceptions\TwilioException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

if (! function_exists('get_storage_path') ) {
    function get_storage_path( $filename='', $dir='' )
    {
        if ( !empty($filename) ) {

            $upload_dir = config('global.upload_path');
            if (! empty($dir) ) {
                $dir= config("global.{$dir}");
            }
            if ( \Storage::disk(config('global.upload_bucket'))->exists($dir.$filename) ) {
               return \Storage::url("{$dir}{$filename}");
           }
        }


        return '';
    }
}
if (! function_exists('get_uploaded_image_url') ) {
    function get_uploaded_image_url( $filename='', $dir='', $default_file='placeholder.png' )
    {

        if ( !empty($filename) ) {

            $upload_dir = config('global.upload_path');
            if (! empty($dir) ) {
                $dir= config("global.{$dir}");

            }
            //return "https://d3ddfgbh7llnio.cloudfront.net/".$dir.$filename;
            return \Storage::disk(config('global.upload_bucket'))->url($dir.$filename);
        //     if ( \Storage::disk(config('global.upload_bucket'))->exists($dir.$filename) ) {

        //         return \Storage::disk(config('global.upload_bucket'))->url($dir.$filename);

        //    }else{

        //     return asset(\Storage::url("{$dir}{$filename}"));
        //    }
        }
        return '';
        if ( !empty($default_file) ) {
            if (! empty($dir) ) {
                $dir= config("global.{$dir}");
            }
            $default_file = asset('admin-assets/assets/img/placeholder.jpg');
        }
        if (! empty($default_file) ) {
            return $default_file;
        }


        return \Storage::url("logo.png");
    }
}
if (! function_exists('time_ago') ) {
    function time_ago( $datetime, $now=NULL, $timezone='Etc/GMT' )
    {
        if (! $now ) {
            $now = time();
        }
        $timezone_user  = new DateTimeZone($timezone);
        $date           = new DateTime($datetime, $timezone_user);
        $timestamp      = $date->getTimestamp();
        $timespan       = explode(', ', timespan($timestamp, $now));
        $timespan       = $timespan[0] ?? '';
        $timespan       = strtolower($timespan);

        if (! empty($timespan) ) {
            if ( stripos($timespan, 'second') !== FALSE ) {
                $timespan = 'few seconds ago';
            } else {
                $timespan .= " ago";
            }
        }

        return $timespan;
    }
}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

function mapArrayByIndex($array, $index) {
    $result = [];
    foreach ($array as $arr) {
        $result[$arr[$index]] = $arr;
    }
    return $result;
}



if (! function_exists('get_date_in_timezone') ) {
    function get_date_in_timezone($date, $format="d-M-Y h:i a",$timezone='',$server_time_zone="Etc/GMT")
    {
        if($timezone == ''){
            $timezone = config('global.date_timezone');
        }
        try {
            $timezone_server    = new DateTimeZone($server_time_zone);
            $timezone_user      = new DateTimeZone($timezone);
        }
        catch (Exception $e) {
            $timezone_server    = new DateTimeZone($server_time_zone);
            $timezone_user      = new DateTimeZone($server_time_zone);
        }


        $dt = new DateTime($date, $timezone_server);

        $dt->setTimezone($timezone_user);

        return $dt->format($format);
    }
}


function image_upload($request,$model,$file_name, $mb_file_size = 25)
{
    if(empty($model)) $model = 'category';
    if($request->file($file_name ))
    {
        $file = $request->file($file_name);
        return  file_save($file,$model, $mb_file_size);
    }
    return ['status' =>false,'link'=>null,'message' => 'Unable to upload file'];
}

if (! function_exists('array_combination') ) {
    function array_combination($arrays, $i = 0)
    {
        if (!isset($arrays[$i])) {
            return array();
        }
        if ($i == count($arrays) - 1) {
            return $arrays[$i];
        }

        // get combinations from subsequent arrays
        $tmp = array_combination($arrays, $i + 1);

        $result = array();

        // concat each array from tmp with each element from $arrays[$i]
        foreach ($arrays[$i] as $v) {
            foreach ($tmp as $t) {
                $result[] = is_array($t) ?
                    array_merge(array($v), $t) :
                    array($v, $t);
            }
        }

        return $result;
    }
}

function file_save($file,$model,$mb_file_size=25)
{
     try {
        $model = str_replace('/','',$model);
        //validateSize
        $precision = 2;
        $size = $file->getSize();
        $size = (int) $size;
        $base = log($size) / log(1024);
        $suffixes = array(' bytes', ' KB', ' MB', ' GB', ' TB');
        $dSize = round(pow(1024, $base - floor($base)), $precision) . $suffixes[floor($base)];

        $aSizeArray = explode(' ', $dSize);
        if ($aSizeArray[0] > $mb_file_size && ($aSizeArray[1] == 'MB' || $aSizeArray[1] == 'GB' || $aSizeArray[1] == 'TB')) {
            return ['status' =>false,'link'=>null,'message' => 'Image size should be less than equal '.$mb_file_size.' MB'];
        }
        // rename & upload files to upload folder

        $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs($model,$fileName,config('global.upload_bucket'));
        $image_url = $fileName;

        return ['status' =>true,'link'=>$image_url,'message' => 'file uploaded'];

    } catch (\Exception $e) {
        return ['status' =>false,'link'=> null ,'message' => $e->getMessage()];
    }
}
if (! function_exists('deleteFile') ) {
    function deleteFile($path)
    {
        try {
            $root_path = base_path() . $path;
            if (file_exists($root_path))
                unlink($root_path);
        } catch (\Exception $e) {
            return false;
        }
    }
}

function printr($data){
  echo '<pre>';
  var_dump($data);
  echo '</pre>';
}
function url_title($str, $separator = '-', $lowercase = FALSE)
{
    if ($separator == 'dash')
    {
        $separator = '-';
    }
    else if ($separator == 'underscore')
    {
        $separator = '_';
    }

    $q_separator = preg_quote($separator);

    $trans = array(
        '&.+?;'                 => '',
        '[^a-z0-9 _-]'          => '',
        '\s+'                   => $separator,
        '('.$q_separator.')+'   => $separator
    );

    $str = strip_tags($str);

    foreach ($trans as $key => $val)
    {
        $str = preg_replace("#".$key."#i", $val, $str);
    }

    if ($lowercase === TRUE)
    {
        $str = strtolower($str);
    }

    return trim($str, $separator);
}

function send_email($to, $subject, $mailbody)
{

    require base_path("vendor/autoload.php");
    $mail = new PHPMailer(true);
    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = env('MAIL_USERNAME');
        $mail->Password = env('MAIL_PASSWORD');
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;
        $mail->setFrom(env('MAIL_FROM_ADDRESS'));
        $mail->addAddress($to);
        $mail->addBCC("sooraj.a2solution@gmail.com");
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $mailbody;
        // $mail->SMTPOptions = array(
        //     'ssl' => array(
        //         'verify_peer' => false,
        //         'verify_peer_name' => false,
        //         'allow_self_signed' => true
        //     )
        // );
        if (!$mail->send()) {
            // dd($e->getMessage());
            return 0;
        } else {
            return 1;
        }
    } catch (Exception $e) {
         //dd($e->getMessage());
        return 0;
    }
}

function send_normal_SMS($message, $mobile_numbers, $sender_id = "")
{
    return true;
    $curl = curl_init();
    $token = env('SMS_API_KEY'); // Replace it with your API Token
    $originator = "MyDrWorld"; // Replace it with your Sender ID
    $recipients = array("+".str_replace("+","",$mobile_numbers)); // Replace it with real recipients
    $content = $message;
    $message_obj =  array(
        "channel"=> "sms",
        "msg_type"=> "text",
        "recipients"=> $recipients,
        "content"=> $content,
        "data_coding"=> "auto"
    );
    $globals_obj = array(
        "originator"=> $originator,
        "report_url"=> "https://the_url_to_recieve_delivery_report.com",
    );
    $payload = json_encode(
        array(
            "messages"=> array($message_obj),
            "message_globals"=> $globals_obj
        )
    );
    curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.d7networks.com/messages/v1/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>$payload,
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer '.$token
    ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    return  $response;
}

function send_normal_SMSTwilo($message, $receiverNumber, $sender_id = "")
{
    return true;
    try {
        $receiverNumber = '+'.str_replace("+","",$receiverNumber);
        $account_sid = getenv("TWILIO_SID");
        $auth_token = getenv("TWILIO_TOKEN");
        $twilio_number = getenv("TWILIO_FROM");
        $client = new Client($account_sid, $auth_token);
        $client->messages->create($receiverNumber, [
            'from' => $twilio_number,
            'body' => $message]
        );
        return 1;
    } catch (TwilioException $e) {
        return $e->getMessage();
        // return 0;
    }
}

function convert_all_elements_to_string($data = null, $emptyArrayShouldBeObject = false)
{
    if ($data != null) {
        array_walk_recursive($data, function (&$value, $key) use ($emptyArrayShouldBeObject) {
            if (!is_object($value)) {
                if ($value) {
                    $value = (string) $value;
                } else {
                    $value = (string) $value;
                }
            } else {
                $json = json_encode($value);
                $array = json_decode($json, true);

                array_walk_recursive($array, function (&$obj_val, $obj_key) use ($emptyArrayShouldBeObject) {
                    $obj_val = (string) $obj_val;
                });

                if (!empty($array)) {
                    $json = json_encode($array);
                    $value = json_decode($json);
                } else {
                    if ($emptyArrayShouldBeObject) {
                        $value = (object)[];
                    } else {
                        $value = [];
                    }
                }
            }
        });
    }
    return $data;
}
function thousandsCurrencyFormat($num) {

    if( $num > 1000 ) {
        $x = round($num);
        $x_number_format = number_format($x);
        $x_array = explode(',', $x_number_format);
        $x_parts = array('k', 'm', 'b', 't');
        $x_count_parts = count($x_array) - 1;
        $x_display = $x;
        $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
        $x_display .= $x_parts[$x_count_parts - 1];
        return $x_display;
    }

    return $num;
}


function decryptor( $string) {
    $output = false;

    $encrypt_method = "AES-128-CBC";
    //pls set your unique hashing key
    $secret_key = 'muni';
    $secret_iv = 'muni123';

    // hash
    $key = hash('sha256', $secret_key);

    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);


        //decrypt the given text/string/number
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);


    return $output;
}


function generate_otp($count=4){
    if($count == 3){
        return 111;
    }

  return 1111;
  //return rand(1111,9999);
}
function wallet_history($data=[])
    {
        $data = (object)$data;
        $WalletHistory = new \App\Models\WalletHistory();
        $WalletHistory->user_id	        = $data->user_id;
        $WalletHistory->wallet_amount	= $data->wallet_amount;
        $WalletHistory->pay_type	    = $data->pay_type;
        $WalletHistory->description	    = $data->description;
        $WalletHistory->is_earning	    = isset($data->is_earning) ? $data->is_earning : 0;
        $WalletHistory->pay_method	    = isset($data->pay_method) ? $data->pay_method : 0;
        $WalletHistory->created_at	    = gmdate('Y-m-d H:i:00');
        $WalletHistory->updated_at	    = gmdate('Y-m-d H:i:00');

        if($WalletHistory->save()){
            exec("php " . base_path() . "/artisan wallet_history:push " . $WalletHistory->id . " > /dev/null 2>&1 & ");
            return 1;
        }

        return 0;
    }
    if (! function_exists('web_date_in_timezone') ) {
        function web_date_in_timezone($date, $format="d M Y h:i A",$server_time_zone="Etc/GMT")
        {
//            $timezone = session('user_timezone');
             // $timezone = 'Asia/Dubai';
            $timezone = 'Asia/Dubai';
            if(!$timezone){
                $timezone = $server_time_zone;
            }
            $timezone_server    = new DateTimeZone($server_time_zone);
            $timezone_user      = new DateTimeZone($timezone);
            $dt = new DateTime($date, $timezone_server);
            $dt->setTimezone($timezone_user);
            return $dt->format($format);
        }
    }

    if (! function_exists('api_date_in_timezone') ) {
        function api_date_in_timezone($date, $format,$timezone,$server_time_zone="Etc/GMT")
        {

            if($timezone ==''){
                $timezone ='Asia/Dubai';
            }
            if(empty( $format)) $format="d M Y h:i A";
            $timezone_server    = new DateTimeZone($server_time_zone);
            $timezone_user      = new DateTimeZone($timezone);
            $dt = new DateTime($date, $timezone_server);
            $dt->setTimezone($timezone_user);
            return $dt->format($format);
        }
    }

    function removeNamespaceFromXML( $xml )
{
    // Because I know all of the the namespaces that will possibly appear in
    // in the XML string I can just hard code them and check for
    // them to remove them
    $toRemove = ['rap', 'turss', 'crim', 'cred', 'j', 'rap-code', 'evic'];
    // This is part of a regex I will use to remove the namespace declaration from string
    $nameSpaceDefRegEx = '(\S+)=["\']?((?:.(?!["\']?\s+(?:\S+)=|[>"\']))+.)["\']?';

    // Cycle through each namespace and remove it from the XML string
   foreach( $toRemove as $remove ) {
        // First remove the namespace from the opening of the tag
        $xml = str_replace('<' . $remove . ':', '<', $xml);
        // Now remove the namespace from the closing of the tag
        $xml = str_replace('</' . $remove . ':', '</', $xml);
        // This XML uses the name space with CommentText, so remove that too
        $xml = str_replace($remove . ':commentText', 'commentText', $xml);
        // Complete the pattern for RegEx to remove this namespace declaration
        $pattern = "/xmlns:{$remove}{$nameSpaceDefRegEx}/";
        // Remove the actual namespace declaration using the Pattern
        $xml = preg_replace($pattern, '', $xml, 1);
    }

    // Return sanitized and cleaned up XML with no namespaces
    return $xml;
}

function namespacedXMLToArray($xml)
{
    // One function to both clean the XML string and return an array
    return json_decode(json_encode(simplexml_load_string(removeNamespaceFromXML($xml))), true);
}
function check_permission($module,$permission){
    $userid = Auth::user()->id;
    $privilege = 0;
    if ($userid > 1) {
        $privileges = \App\Models\UserPrivileges::privilege();
        $privileges = json_decode($privileges, true);
        if (!empty($privileges[$module][$permission])) {
            if ($privileges[$module][$permission] == 1) {
                $privilege = 1;
            }
        }
    } else {
        $privilege = 1;
    }
    return $privilege;
}

function get_user_permission($model, $operation = 'r')
{
    $return = false;
    if(Auth::user()){

        if (Auth::user()->role_id == '1' || Auth::user()->id == '1') {
            $return = true;
        } else/* if (Auth::user()->is_admin_access == 1) */ {

            $user_permissions = App\Models\RolePermissions::where(['user_role_id_fk' => Auth::user()->role_id])->get()->toArray();
            $user_permissions = array_column($user_permissions, 'permissions', 'module_key');
            //dd($user_permissions);
            if (isset($user_permissions[strtolower($model)])) {
                $permissions = json_decode($user_permissions[strtolower($model)] ?? '');
                if (in_array($operation, $permissions)) {
                    $return = true;
                }
            }
        }
    }else{

    }

    return $return;
}

function retrive_hash_tags($data=''){
    $d = explode(" ",$data);
    $words=[];
    foreach($d as $k){
        if(substr($k,0,1) == '#'){
          $words[]=ltrim($k,'#');
        }

    }
    return $words;
}
function GetDrivingDistance($lat1, $lat2, $long1, $long2)
    {

        $dist = '-';
        $time = '-';
        $km=$tm=0;
        if( $lat1 != '' && $lat2 != '' && $long1 != '' && $long2 != ''){
            $url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=".$lat1.",".$long1."&destinations=".$lat2.",".$long2."&mode=driving&key=".config('global.google_map_key');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_PROXYPORT, 3128);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            $response = curl_exec($ch);
            curl_close($ch);
            $response_a = json_decode($response, true);
            //printr($response_a);

            if(isset($response_a['rows'][0]['elements'][0]['distance']['text'])){
                $dist = $response_a['rows'][0]['elements'][0]['distance']['text'];
                $time = $response_a['rows'][0]['elements'][0]['duration']['text'];
                $km = $response_a['rows'][0]['elements'][0]['distance']['value'];
                $tm = $response_a['rows'][0]['elements'][0]['duration']['value'];
                $km = $km/1000;
                $km = round($km,2);
            }
        }
        return array('distance' => (string)$dist, 'time' => (string)$time,'km'=>(string)$km,'tm'=>(string)$tm);
    }
    function GetDrivingDistanceToMultipleLocations($from_latlong, $destinations)
    {
        $distance_data = file_get_contents('https://maps.googleapis.com/maps/api/distancematrix/json?origins='.$from_latlong.'&destinations='.$destinations.'&mode=driving&key='.config('global.google_map_key'));
        return json_decode($distance_data, true);
    }



if (!function_exists('validateAccesToken')) {
    function validateAccesToken($access_token)
    {
        $user = App\Models\User::where(['access_token' => $access_token])->get();

        if ($user->count() == 0) {
            http_response_code(401);
            echo json_encode([
                'status' => "0",
                'message' => 'Session Expired Please Login To Continue',
                'oData' => (object)[],
                'errors' => (object) [],
            ]);
            exit;
        } else {
            $user = $user->first();
            if ($user != null) { //$user->active == 1
                return $user->id;
            } else {
                http_response_code(401);
                echo json_encode([
                    'status' => "0",
                    'message' => 'Session Expired Please Login To Continue',
                    'oData' => (object)[],
                    'errors' => (object) [],
                ]);
                exit;
            }
        }
    }
}

if (!function_exists('processAccesToken')) {
    function processAccesToken($access_token)
    {
        $user = App\Models\User::where(['access_token' => $access_token])->get();

        if ($user->count() == 0) {
            return 0;
        } else {
            $user = $user->first();
            return $user->id??0;
        }
    }
}


if (!function_exists('getDiffInDays')) {
    function getDiffInDays($start_date, $end_date)
    {
        $start_date = \Carbon\Carbon::parse($start_date);
        $end_date = \Carbon\Carbon::parse($end_date);

        $days = $end_date->diffInDays($start_date);
        $days = $days > 0 ? $days : 1;
        return $days;
    }
}

if (!function_exists('getRemainingDaysToGo')) {
    function getRemainingDaysToGO($date)
    {
        $remaining = [
            'd' => 0,
            'h' => 0,
            'm' => 0,
            's' => 0,
        ];

        try {
            $targetDate = \Carbon\Carbon::parse($date);
            $now = \Carbon\Carbon::now();

            $diff = $targetDate->diff($now);

            $remaining = [
                'd' => $diff->d,
                'h' => $diff->h,
                'm' => $diff->i,
                's' => $diff->s,
            ];
        } catch (\Throwable $th) {
            //
        }

        return $remaining;
    }
}



function compareDates($date1, $date2)
{
    return strtotime($date1) - strtotime($date2);
}

if (!function_exists('snakeToTitle')) {
    function snakeToTitle($string)
    {
        $string = str_replace('_', ' ', $string);
        return ucwords($string);
    }
}



function capitalizeAndRemoveAWordInArray($array, $word = null)
{
    $array = array_map(function ($string) use ($word) {
        if (!empty($word)) {
            $string = str_replace($word, '', $string);
        }
        $string = ucwords($string);
        $string = str_replace('_', ' ', $string);
        return $string;
    }, $array);

    return $array;
}


function get_payment_type_text($key){
    if($key==PAYMENT_TYPE_CARD){
        $text = 'Card';
    }else if($key==PAYMENT_TYPE_CASH){
        $text = 'Cash';
    }else if($key==PAYMENT_TYPE_WALLET){
        $text = 'Wallet';
    }
    else if($key==PAYMENT_TYPE_APPLE_PAY){
        $text = 'Apple Pay';
    }else if($key==PAYMENT_TYPE_GOOGLE_PAY){
        $text = 'Google Pay';
    }else if($key==PAYMENT_TYPE_SAMSUNG_PAY){
        $text = 'Samsung Pay';
    }else{
        $text = 'NA';
    }
    return $text;
}
function cms_type($key){
    if($key==1){
        $text = 'Hospital';
    }else if($key==2){
        $text = 'App/Website';
    }else if($key==3){
        $text = 'Clinic';
    }
    else if($key==4){
        $text = 'Doctor';
    }
    else if($key==5){
            $text = 'Agent';

    }else{
        $text = 'NA';
    }
    return $text;
}

function booking_status_text($status){
    $text='Finding Your Caby';
    switch ($status) {
        case BOOKING_STATUS_PENDING:
            $text='Finding Your Caby';
            break;
        case BOOKING_CABY_ON_THE_WAY:
            $text='Caby is on the way';
            break;
        case BOOKING_CABY_ARRIVED_ON_PICKUP_POINT:
            $text='Your caby has arrived';
            break;
        case BOOKING_CABY_STARTED_JURNEY:
            $text='En route to destincation';
            break;
        case BOOKING_COMPLETED:
            $text='Booking Completed';
            break;
        case BOOKING_CANCELLED:
            $text='Booking cancelled';
            break;
        case BOOKING_DRIVER_CANCELLED:
            $text='Booking cancelled';
            break;
        default:
            $text='Finding Your Caby';
            break;
    }
    return $text;
}


function booking_status_driver_text($status){
    $text='New booking';
    switch ($status) {
        case BOOKING_STATUS_PENDING:
            $text='New booking';
            break;
        case BOOKING_CABY_ON_THE_WAY:
            $text='Picking Up Rider';
            break;
        case BOOKING_CABY_ARRIVED_ON_PICKUP_POINT:
            $text='Rider Notified';
            break;
        case BOOKING_CABY_STARTED_JURNEY:
            $text='Dropping off Rider';
            break;
        case BOOKING_COMPLETED:
            $text='Booking Completed';
            break;
        case BOOKING_CANCELLED:
            $text='Booking cancelled';
            break;
        case BOOKING_DRIVER_CANCELLED:
            $text='Booking cancelled';
            break;
        default:
            $text='New booking';
            break;
    }
}

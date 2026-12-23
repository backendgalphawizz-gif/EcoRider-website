<?php
function check_installer(){
  
  $file = "INSTALLER_TRUE.php";
    if(file_exists($file)){
        redirect(base_url().'Installer/installer.php');
    } 
}
function get_icon(){

	$ci = & get_instance();
	$ci->db->select('*');
	$ci->db->where('id', 1);
	$ci->db->from('settings');
	$result = $CI->db->get()->row();
	return $result;

}
function get_airports(){

	$ci = & get_instance();

	//$settings = $ci->db->select('country')->get('settings')->row();

	

	$results = $ci->db->query('SELECT airport_list.name,airport_list.code FROM airport_list INNER JOIN settings ON airport_list.iso = settings.country ORDER BY airport_list.name ASC')->result();	

	return json_encode($results);



}

function get_stations(){
	$ci = & get_instance();
	$results = $ci->db->order_by('package','ASC')->get('round_trip_package')->result();	
	return json_encode($results);
}

function get_cab_info(){
	$ci = & get_instance();
	$results = $ci->db->order_by('package','ASC')->get('round_trip_package')->result();	
	return json_encode($results);
}

function get_wallet($user){
	$ci = & get_instance();
	$settings = $ci->db->select('currency')->get('settings')->row();
	$results = $ci->db->select('wallet_amount')->where('username',$user)->get('userdetails')->row();	
	list($word,$code) = explode(',', $settings->currency);
	$amount = $results->wallet_amount>0?$results->wallet_amount:0;
	return $code.$amount;
}



function convert_to_usd($amount,$from_Currency){	

		$to_Currency = 'USD';

		$amount = urlencode($amount);

		$from_Currency = urlencode($from_Currency);

		$to_Currency = urlencode($to_Currency);

		$get = file_get_contents("https://www.google.com/finance/converter?a=$amount&from=$from_Currency&to=$to_Currency");

		$get = explode("<span class=bld>",$get);

		$get = explode("</span>",$get[1]);

		return $converted_amount = preg_replace("/[^0-9\.]/", null, $get[0]);

	}


	function push_notification_android($title='',$types='',$sender_user_id='',$receiver_user_id=''){
        //API URL of FCM
        $ci     = & get_instance();
        $url = 'https://fcm.googleapis.com/fcm/send';
        $apiKey = $ci->config->item('android_server_key');
        $deviceInfo = getdatafromtable("driver_details",array("user_id" => $receiver_user_id),'user_fullname,device_id');
        $token = @$deviceInfo[0]['user_gcm_code'];
       // $token = "dH7iP5Bjv7k:APA91bF9l4phK3iq4y9L_wKjKlcQDyJvvfDpUQ6Wi9YdpdRrg-QWemCarYXbRLqsvxhZ1UXgRLgew4awYOuZcr7vVZREItrKdskfdxIqKdnSrmTpziKuh1oDC0ONVRiHfXSJ4Jt4SWmX";
        $fields = array (
            'registration_ids' => array (
                    $token
            ),
            'data' => array (
                    "message" => $title,
                    'message_info' => $title  
            ),                
            'priority' => 'high',
            'notification' => array(
                        'title' => "Notification",
                        'body' => $title,                            
            ),
        );
        $fields = json_encode ($fields );
       // print_r($fields );die;

        //header includes Content type and api key
        $headers = array(
        'Content-Type:application/json',
        'Authorization:key='.$apiKey
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        $result = curl_exec($ch);
        curl_close($ch);
        return json_decode($result);
    }

    function send_notification($fcmMsg, $registrationIDs_chunks, $data_book) {
        $ci     = & get_instance();
        $url = 'https://fcm.googleapis.com/fcm/send';
        $server_key = "YOUR_FCM_SERVER_KEY";

        $fcmFields = [];
        $registrationIDs[] = $registrationIDs_chunks;
        $fcmFields = array(
            'registration_ids' => $registrationIDs,  // expects an array of ids
            'priority' => 'high',
            'notification' => $fcmMsg,
            'data' => $data_book,
        );

        $headers = array(
            'Authorization: key=' . $server_key,
            'Content-Type: application/json'
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmFields));
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }

?>
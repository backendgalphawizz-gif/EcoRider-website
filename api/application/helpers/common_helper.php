<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//admin helper function  start

	if(!function_exists('loginCheck')){
		function loginCheck(){
            
            $CI = get_instance();	
            if(loggedId()){
				return TRUE;
			}else{	
                //this code is user for clear cache
                header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
                header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); 
                header("Cache-Control: no-store, no-cache, must-revalidate"); 
                header("Cache-Control: post-check=0, pre-check=0", false);
                header("Pragma: no-cache");
                $CI->messages->setMessage('Please login first.','pageerror');
				redirect('login');					
			}
		}
	}
	function generatePassword($len)
	{
	    $lower = array('a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z');
	    $upper = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
	    $specials = array('!','#','$','%','@');
	    $digits = array('0','1','2','3','4','5','6','7','8','9');
	    $all = array($lower, $upper, $specials, $digits);

	    $pwd = $lower[array_rand($lower, 1)];
	    $pwd = $pwd . $upper[array_rand($upper, 1)];
	    $pwd = $pwd . $specials[array_rand($specials, 1)];
	    $pwd = $pwd . $digits[array_rand($digits, 1)];

	    for($i = strlen($pwd); $i < max(8, $len); $i++)
	    {
	        $temp = $all[array_rand($all, 1)];
	        $pwd = $pwd . $temp[array_rand($temp, 1)];
	    }
	    return str_shuffle($pwd);
	} 
	function generateRandomString($length = 8) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

	function push_notification_android($title='',$types='',$sender_user_id='',$receiver_user_id=''){
        //API URL of FCM
        $ci     = & get_instance();
        $url = 'https://fcm.googleapis.com/fcm/send';
        $apiKey = $ci->config->item('android_server_key');
        $deviceInfo = getdatafromtable("users",array("user_id" => $receiver_user_id),'user_fullname,user_gcm_code');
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
        // echo "<pre>";print_r(json_decode($result));die;
        //  if ($result === FALSE) {
        //  die('FCM Send Error: ' . curl_error($ch));
        //  }
        curl_close($ch);
        return json_decode($result);
        //print_r($result);die;
    }
	function isValidTimezoneId($timezoneId){
	  $savedZone = date_default_timezone_get(); # save current zone
	  $res = $savedZone == $timezoneId; # it's TRUE if param matches current zone
	  if (!$res) { # 0r...
	    @date_default_timezone_set($timezoneId); # try to set new timezone
	     $res = date_default_timezone_get() == $timezoneId; # it's true if new timezone set matches param string.
	    }else{
	    return false;	
	    }
	  date_default_timezone_set($savedZone); # restore back old timezone
	  return $res; # set result
  }

	/*
	 * @descript: This function is used to Upload an image
	 * @return config setting
	 */
	
	function set_upload_options($dirPath,$allowedTypes,$fileName="") {   
	   //  upload an image and document options
		$config = array();
		$config['upload_path'] = $dirPath;
		$config['allowed_types'] = $allowedTypes;
		$config['overwrite'] = FALSE;
		
		if($fileName!=""){
			 $config['file_name'] = $fileName;
		}
		
		return $config;
	}




	if(! function_exists('check_expiry_year'))
	{
		function check_expiry_year($expiry_year)
		{
			$cur_year = date('Y');
            if($expiry_year>=$cur_year)
		    { 
				return true; 
			}
			else
			{ 
				return false;
			}
		}
	}

	if(! function_exists('check_expiry_month_year'))
	{
		function check_expiry_month_year($expiry_month,$expiry_year)
		{
			$cur_year  = date('Y');
			$cur_month = date('m');
            if($expiry_year>=$cur_year)
		    { 
		    	if($expiry_year == $cur_year)
		    	{
			    	if($expiry_month>=$cur_month)
						return true; 
					else
						return false;
				}
				else
				{
					return true;
				}
			}
			else
			{ 
				return false;
			}
		}
	}
	
	if(! function_exists('check_expiry_day_month_year'))
	{
		function check_expiry_day_month_year($date='')
		{
			$cur_date  = date('Y-m-d');

            if($date >= $cur_date)
		    { 
		      return true; 
			}
			else
			{ 
				return false;
			}
		}
	}
	if(! function_exists('check_authorization')) {
	//Check Auth for customer or merchant 
	function check_authorization($logout = NULL) {
		$ci = & get_instance();
		$ci->load->model('dynamic_model');
		$ci->lang->load("message","english");

	    $auth_token = $ci->input->get_request_header('Authorization');
	    $user_token = json_decode(base64_decode($auth_token));
	    if(!empty($user_token)){
	    	$usid     =  $user_token->userid;
			$auth_key =  $user_token->token;
			if($usid != '' && $auth_key != '') {
				$condition = array(
					'user_id' => $usid,
					'token' => $auth_key
				);
				$loguser = $ci->dynamic_model->getdatafromtable('users', $condition);
                  //echo $ci->db->last_query();die;
				 //print_r($loguser);die;
				if($loguser) {
					//if($usid == $loguser[0]['id'] && $auth_key == $loguser[0]['token']) {
					if($usid == $loguser[0]['user_id'] && $auth_key == $loguser[0]['token'] && $loguser[0]['status'] == 'Active') {
                     
						if(!empty($logout)) {
							$data2 = array(
								'token' => '',
								'device_id'   => '',
								'device_type' => ''
								//'Is_LoggedIn' => '0'
							);
			                $wheres = array("user_id" => $usid);
			                $result = $ci->dynamic_model->updateRowWhere("users", $wheres, $data2);

							return $ci->lang->line('logout_success');
						} else {
							return true;
						}

					} else {
						return $ci->lang->line('session_expire');
					}


				} else {
					return $ci->lang->line('varify_token_userid');
				}
			} else {
				return $ci->lang->line('header_required');
			}
	    } else {
	    	return $ci->lang->line('header_required');
	    }

	 }
}
	if(! function_exists('getuniquenumber'))
	{
		function getuniquenumber()
		{
			//////////////////GENERATE TRX #
			$a1 = date("ymd", time());
			$a2 = rand(100,999);
			$u = substr(uniqid(), 7);
			$c = chr(rand(97,122));
			$c2 = chr(rand(97,122));
			$c3 = chr(rand(97,122));
			$ok = "$c$u$c2$a2$c3";
			$txn_id = strtoupper($ok);
			return $txn_id;
			//////////////////GENERATE TRX #
		}
	}
/* function used for encrypt password with sha512  */
	if (!function_exists('encrypt_password'))
	{
		function encrypt_password($password)
		{
			$ci     = &get_instance();
			$key    = $ci->config->item('encryption_key');
			$salt1  = hash('sha512', $key . $password);
		    $salt2  = hash('sha512', $password . $key);
			$hashed_password = hash('sha512', $salt1 . $password . $salt2);
			return $hashed_password;
		}
	}

function image_check($image, $url,$flag=''){
    $CI = &get_instance();
    $filename = "$url$image";

    if (!empty($image)) {
        if (@getimagesize($filename)) {
            return $filename;
        } else {  
            return ($flag=='') ? $url.'userdefault.png' : false;
        }
    } else {
        return ($flag=='') ? $url.'userdefault.png' : false;
    }
}
/* * ********Encrypt******* */
function hash_password($password){
	return password_hash($password, PASSWORD_BCRYPT);
}
/* * *******Compare******** */
function verify_password_hash($password, $hash){ 
	return password_verify($password, $hash) ? "verified" : "invalid";
}

function update_data($table = null, $data = array(), $where = array()) {
	$ci = & get_instance();
	$ci->db->update($table, $data, $where);
	if ($ci->db->affected_rows() > 0)
	return true;
	else
	return false;
}
///** * create a encoded id for sequrity pupose  */
if (!function_exists('encode_id')) {
	function encode_id($id, $salt){
		$ci = &get_instance();
		$id = $ci->encrypt->encode($id . $salt);
		$id = str_replace("=", "~", $id);
		$id = str_replace("+", "_", $id);
		$id = str_replace("/", "-", $id);
		return $id;
	}
}
/** * decode the id which made by encode_id() */
if (!function_exists('decode_id')) {
	function decode_id($id, $salt) {
		$ci = &get_instance();
		$id = str_replace("_", "+", $id);
		$id = str_replace("~", "=", $id);
		$id = str_replace("-", "/", $id);
		$id = $ci->encrypt->decode($id);
		if ($id && strpos($id, $salt) !== false) {
		return str_replace($salt, "", $id);
		}
	}
}



function makeslug($slugdata){
	$title = $slugdata;
	$title = trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-zA-Z0-9_.]/', ' ', $title)));
	return strtolower(str_replace(' ', '_', $title));
}

// Get table data 
function getdatafromtable($tbnm, $condition = array(), $data = '*', $limit = '', $offset = ''){
	$CI = get_instance();
	$CI->load->model('dynamic_model');
	$result = $CI->dynamic_model->getdatafromtable($tbnm, $condition, $data, $limit, $offset);
	return $result;

}
function get_options($value){
	$CI = get_instance();
	$CI->load->model('dynamic_model');
	$condition = array( 'option_name' => $value );
	$result = $CI->dynamic_model->getoptions($condition);
	return $result[0]['option_value'];

}
// Get Table record count
function getdatacount($tbnm, $condition = array()){
	$CI = get_instance();
	$CI->load->model('dynamic_model');
	$result = $CI->dynamic_model->countdata($tbnm, $condition);
	return $result[0]['counting'];
}
/* * ********** Email Function  ************* */
if (!function_exists('email_function')) {
	function email_function($to, $subject, $msg, $cc = '', $attachemt = ''){
		$CI = get_instance();
		$CI->load->library('email');
		$CI->email->from('prathak.godawat@consagous.com', 'Kohdy');
		$CI->email->to($to);
		$CI->email->subject($subject);
		$CI->email->message($msg);
		$CI->email->set_mailtype('html');
		if($attachemt != ''){
			$CI->email->attach($attachemt);
		}
		if($CI->email->send()) {
			$result = "1";
		} else {
			$result = "0";
		}
		return $result;
	}
}

// Get user role Name using Role ID
if (!function_exists('get_role_name')) {
	function get_role_name($roleid){
		$CI = get_instance();
		$CI->load->model('dynamic_model');
		$condition = array('role_id' => $roleid);
		$result = $CI->dynamic_model->getdatafromtable('manage_roles', $condition, 'role_name');
		return $result[0]['role_name'];
	}
}

// Get slug info

if (!function_exists('get_slug_name')) {
	function get_slug_name($slug_name=''){
		$CI = get_instance();
		$CI->load->model('dynamic_model');
		$condition = array('slug' => $slug_name);
		$result = $CI->dynamic_model->getdatafromtable('static_page',$condition,'slug');
		if (!empty($result)) {
			return false;
		}else{
			return true;
		}
	}
}


// Get Limited Words
if (!function_exists('limit_words')) {
	function limit_words($string, $word_limit) {
	    $words = explode(" ",$string);
	    return implode(" ", array_splice($words, 0, $word_limit));
	}
}

// Get Date with right format
if (!function_exists('get_formated_date')){
	function get_formated_date($timestramdate,$type=''){
		if($type=='1'){
             $formated_date = date("d M-Y - h:i A",strtotime($timestramdate));

		}else{
			 $formated_date = date("d M-Y - h:i A",$timestramdate);
		}
	    return $formated_date ;
	}
}

// Get Date with right format
if (!function_exists('get_date')){
	function get_date($timestramdate,$type=''){
		if($type=='1'){
             $formated_date = date("d M-y ",strtotime($timestramdate));

		}else{
			 $formated_date = date("d M-y",$timestramdate);
		}
	    return $formated_date ;
	}
}

// Version Check API

 function version_check_helper() {
 	$arg = array();
 	$CI = get_instance();
	$version_code =  $CI->input->get_request_header('version', true);
	
	if(!empty($version_code)){
		$api_version =  config_item('api_version'); 
		$api_forcefully =  config_item('api_forcefully'); 
		if($version_code >= $api_version) {
			$arg['status'] = 1;
			$arg['code'] = '465';
			$arg['message'] = 'App is Uptodate';
		} else{
			if($api_forcefully){
				$arg['status'] = 0;
				$arg['code'] = '467';
				$arg['message'] = 'Major Update Available';
			} else {
				$arg['status'] = 0;
				$arg['code'] = '466';
				$arg['message'] = 'Minor Update Available';
			}
		}
	} else {
		$arg['status'] = 0;
		$arg['message'] = 'Please Send App Version';
	}
	return $arg;
 }
  function version_check_helper1() {
 	$arg = array();
 	$CI = get_instance();
	 $version_code =  $CI->input->get_request_header('version', true);
	
	if(!empty($version_code)){
		 $api_version =  config_item('api_version'); 
		 $api_forcefully =  config_item('api_forcefully'); 
		if($version_code >= $api_version) {
			$arg['status'] = 1;
			$arg['error_code'] = '465';
			$arg['error_line']= __line__;
			$arg['message'] = 'App is Up to date';
			$arg['data']  =json_decode('{}');
		} else{
			if($api_forcefully){
				$arg['status'] = 0;
				$arg['error_code'] = '467';
				$arg['error_line']= __line__;
				$arg['message'] = 'Major Update Available';
				$arg['data']  = json_decode('{}');
			} else {
				$arg['status'] = 0;
				$arg['error_code'] = '466';
				$arg['error_line']= __line__;
				$arg['message'] = 'Minor Update Available';
				$arg['data']  = json_decode('{}');
			}
		}
	} else {
		$arg['status'] = 0;
		$arg['error_code'] = REST_Controller::HTTP_NOT_FOUND;
		$arg['error_line']= __line__;
		$arg['message'] = 'Please Send App Version';
		$arg['data']  = json_decode('{}');
	}
	return $arg;
 }




// Get single Validation Error for API
function get_form_error($error){
	if(count($error) > 0){
		foreach($error as $key=>$value){
			return $value;
			break;
		}	
	}
}

	// Get ip_info
	if(! function_exists('ip_info'))
	{
		function ip_info($ip = NULL, $purpose = "location", $deep_detect = TRUE)
		{
		    $output = NULL;
		    if (filter_var($ip, FILTER_VALIDATE_IP) === FALSE) {
		        $ip = $_SERVER["REMOTE_ADDR"];
		        $ip = $_SERVER["HTTP_HOST"];
		        if ($deep_detect) {
		            if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP))
		                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		            if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP))
		                $ip = $_SERVER['HTTP_CLIENT_IP'];
		        }
		    }
		    $purpose    = str_replace(array("name", "\n", "\t", " ", "-", "_"), NULL, strtolower(trim($purpose)));
		    $support    = array("country", "countrycode", "state", "region", "city", "location", "address");
		    $continents = array(
		        "AF" => "Africa",
		        "AN" => "Antarctica",
		        "AS" => "Asia",
		        "EU" => "Europe",
		        "OC" => "Australia (Oceania)",
		        "NA" => "North America",
		        "SA" => "South America"
		    );
		    if (filter_var($ip, FILTER_VALIDATE_IP) && in_array($purpose, $support)) {
		        $ipdat = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $ip));
		        if (@strlen(trim($ipdat->geoplugin_countryCode)) == 2) {
		            switch ($purpose) {
		                case "location":
		                    $output = array(
		                        "city"           => @$ipdat->geoplugin_city,
		                        "state"          => @$ipdat->geoplugin_regionName,
		                        "country"        => @$ipdat->geoplugin_countryName,
		                        "country_code"   => @$ipdat->geoplugin_countryCode,
		                        "continent"      => @$continents[strtoupper($ipdat->geoplugin_continentCode)],
		                        "continent_code" => @$ipdat->geoplugin_continentCode
		                    );
		                    break;
		                case "address":
		                    $address = array($ipdat->geoplugin_countryName);
		                    if (@strlen($ipdat->geoplugin_regionName) >= 1)
		                        $address[] = $ipdat->geoplugin_regionName;
		                    if (@strlen($ipdat->geoplugin_city) >= 1)
		                        $address[] = $ipdat->geoplugin_city;
		                    $output = implode(", ", array_reverse($address));
		                    break;
		                case "city":
		                    $output = @$ipdat->geoplugin_city;
		                    break;
		                case "state":
		                    $output = @$ipdat->geoplugin_regionName;
		                    break;
		                case "region":
		                    $output = @$ipdat->geoplugin_regionName;
		                    break;
		                case "country":
		                    $output = @$ipdat->geoplugin_countryName;
		                    break;
		                case "countrycode":
		                    $output = @$ipdat->geoplugin_countryCode;
		                    break;
		            }
		        }
		    }
		    return $output;
		}
	}

	// Get OS
	if(! function_exists('getOS'))
	{
		function getOS()
		{
		    global $user_agent;
		    $os_platform = "Unknown OS Platform";

		    $os_array    = array(
	                            '/windows nt 10/i'     =>  'Windows 10',
	                            '/windows nt 6.3/i'     =>  'Windows 8.1',
	                            '/windows nt 6.2/i'     =>  'Windows 8',
	                            '/windows nt 6.1/i'     =>  'Windows 7',
	                            '/windows nt 6.0/i'     =>  'Windows Vista',
	                            '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
	                            '/windows nt 5.1/i'     =>  'Windows XP',
	                            '/windows xp/i'         =>  'Windows XP',
	                            '/windows nt 5.0/i'     =>  'Windows 2000',
	                            '/windows me/i'         =>  'Windows ME',
	                            '/win98/i'              =>  'Windows 98',
	                            '/win95/i'              =>  'Windows 95',
	                            '/win16/i'              =>  'Windows 3.11',
	                            '/macintosh|mac os x/i' =>  'Mac OS X',
	                            '/mac_powerpc/i'        =>  'Mac OS 9',
	                            '/linux/i'              =>  'Linux',
	                            '/ubuntu/i'             =>  'Ubuntu',
	                            '/iphone/i'             =>  'iPhone',
	                            '/ipod/i'               =>  'iPod',
	                            '/ipad/i'               =>  'iPad',
	                            '/android/i'            =>  'Android',
	                            '/blackberry/i'         =>  'BlackBerry',
	                            '/webos/i'              =>  'Mobile'
		                    );

		    foreach ($os_array as $regex => $value)
		    { 
		        if (preg_match($regex, $user_agent))
		        {
		            $os_platform = $value;
		        }
		    }
		    return $os_platform;
		}
	}

	if(! function_exists('getBrowser'))
	{
		function getBrowser()
		{
		    $user_agent     = $_SERVER['HTTP_USER_AGENT'];
		    $browser        = "Unknown Browser";
		    $browser_array  = array(
		                            '/msie/i'       =>  'Internet Explorer',
		                            '/firefox/i'    =>  'Firefox',
		                            '/safari/i'     =>  'Safari',
		                            '/chrome/i'     =>  'Chrome',
		                            '/edge/i'       =>  'Edge',
		                            '/opera/i'      =>  'Opera',
		                            '/netscape/i'   =>  'Netscape',
		                            '/maxthon/i'    =>  'Maxthon',
		                            '/konqueror/i'  =>  'Konqueror',
		                            '/mobile/i'     =>  'Handheld Browser'
		                        );

		    foreach($browser_array as $regex => $value)
		    { 
		        if(preg_match($regex, $user_agent))
		        {
		            $browser = $value;
		        }
		    }
		    return $browser;
		}
	}

		/****************Function checkuserid**********************
     * @type            : Function
     * @Author          : Aamir
     * @function name   : checkuserid
     * @description     : Check user id in header.   
     * @param           : null 
     * @return          : null 
     * ********************************************************** */

	function checkuserid($datatype=''){
 	//$datatype 1 means array default object for zero status case
	if($datatype==''){
      $datatype= json_decode('{}');
	}elseif($datatype=='1'){
     $datatype= array();
	}else{
	 $datatype= '';
	}
 	$arg = array();
 	$CI = get_instance();
	$userid =  $CI->input->get_request_header('userid', true);
	$role =  $CI->input->get_request_header('role', true);
	
	if(!empty($userid)){
		$data = getuserdetail($userid,$role);
		if($data){
		$email_verified = $data['email_verified'];
	    $mobile_verified = $data['mobile_verified'];
	    $status = $data['status'];
		
    	if ($email_verified != 1) {
        $arg['status']     = 0;
		$arg['error_code']  = EMAILNOTVERIFED;
		$arg['error_line']= __line__;
		$arg['message']    = $CI->lang->line('email_not_varify');
		$arg['data']     = $data;
		return $arg;
		exit();
        }

        if ($mobile_verified != 1) {
        $arg['status']     = 0;
		$arg['error_code']  = MOBILENOTVERIFIED;
		$arg['error_line']= __line__;
		$arg['message']    = $CI->lang->line('otp_not_verify');
		$arg['data']     = $data;
		return $arg;
		exit();
        }

		if ($status == 'Deactive') {
		$arg['status']    = 0;
		$arg['message']   = $CI->lang->line('user_deactive');
		$arg['error_code'] = ERROR_AUTHORIZATION_CODE;
		$arg['error_line']= __line__;
		$arg['data']      =  $datatype; 
		return $arg;
		exit();
		}

		$arg['status'] = 1;
		$arg['error_code'] = REST_Controller::HTTP_OK;
		$arg['error_line']= __line__;
		$arg['message'] = '';
		$arg['data']  = $data;
		} else {
		$arg['status']    = 0;
		$arg['error_code'] = ERROR_AUTHORIZATION_CODE;
	 	$arg['error_line']= __line__;
	 	$arg['message']   = $CI->lang->line('invalid_detail');
	 	$arg['data']      =  $datatype; 
		}
	}else{
		$arg['status'] = 0;
		$arg['error_code'] = ERROR_AUTHORIZATION_CODE;
		$arg['error_line']= __line__;
		$arg['message'] = 'Please Send Userid';
		$arg['data']  =  $datatype; 
	}
	return $arg;
 }


 		/****************Function getuserdetail*******************
     * @type            : Function
     * @Author          : Aamir
     * @function name   : getuserdetail
     * @description     : get all user details.   
     * @param           : null 
     * @return          : null 
     * ********************************************************** */

		function getuserdetail_old($id){

			$CI = &get_instance();
			$CI->db->select('*');
			$CI->db->from('user');
			$CI->db->where('id',$id);
			$datauser = $CI->db->get()->result_array();
			$datauser1 = @$datauser[0];
			if($datauser1['id']){
	        $full_name = $datauser1['name'];
	        $lastname = $datauser1['lastname'];
	        $user_id = $datauser1['id'];
	        $email = $datauser1['email'];
	        $email_verified = $datauser1['email_verified'];
	        $mobile_verified = $datauser1['mobile_verified'];
	        $status = $datauser1['status'];
	        $password = $datauser1['password'];
	        $zipcode = $datauser1['zipcode'];
	        $country = $datauser1['country'];
	        $country_code = (!empty($datauser1['country_code'])) ? $datauser1['country_code'] : "" ;
	        $emer_country_code = (!empty($datauser1['emergency_country_code'])) ? $datauser1['emergency_country_code'] : "" ;
	        $state = $datauser1['state'];
	        $city = $datauser1['city'];
	        $address = $datauser1['address'];
	        $location = (!empty($datauser1['location'])) ? $datauser1['location'] : '';
	        $lat = (!empty($datauser1['lat'])) ? $datauser1['lat'] : '';
	        $lang = (!empty($datauser1['lang'])) ? $datauser1['lang'] : '';
	        $gender = $datauser1['gender'];
	        $emergency_contact_person =(!empty($datauser1['emergency_contact_person'])) ? $datauser1['emergency_contact_person'] : '';
	        $emergency_contact_no =(!empty($datauser1['emergency_contact_no'])) ? $datauser1['emergency_contact_no'] : '';
	        $notification = !empty($datauser1['notification']) ? json_decode($datauser1['notification']) : "";
	        $age = !empty($datauser1['date_of_birth']) ? date('Y') - date('Y',strtotime($datauser1['date_of_birth'])) : "";
	        
	        //image detail
	        if($datauser1['profile_img']){
	        	$img = site_url().'uploads/user/'.$datauser1['profile_img'];
				$imgname = pathinfo($img, PATHINFO_FILENAME);
				$ext = pathinfo($img, PATHINFO_EXTENSION);
				$thumb = site_url().'uploads/user/'.$imgname.'_thumb.'.$ext;
			}
	        $thumburl = !empty($thumb) ? $thumb : site_url().'uploads/userdefault.png';
	        $imgurl = !empty($img) ? $img : site_url().'uploads/userdefault.png';
	        //for instructor
	        if($datauser1['role_id']==4){
	        	$other_info=getdatafromtable("instructor_details",array("user_id"=>$datauser1['id']));
            	$skill = (!empty($other_info[0]['skill'])) ? get_categories($other_info[0]['skill']) : ""; 
            	$experience =  (!empty($other_info[0]['total_experience'])) ? $other_info[0]['total_experience'] : "";
            	$appointment_fees_type =   (!empty($other_info[0]['appointment_fees_type'])) ? $other_info[0]['appointment_fees_type'] : "";
            	$appointment_fees =   (!empty($other_info[0]['appointment_fees'])) ? $other_info[0]['appointment_fees'] : "";
            	$about =   (!empty($other_info[0]['about'])) ? $other_info[0]['about'] : "";
            return array("id"=>$user_id,"name"=>$full_name,"lastname"=>$lastname,"email"=>$email,"password"=>$password,"mobile"=>$datauser1['mobile'],"role_id"=>$datauser1['role_id'],"date_of_birth"=>$datauser1['date_of_birth'],'age'=>$age,'profile_img'=>$imgurl,'thumb'=>$thumburl,'email_verified'=>$email_verified,'mobile_verified'=>$mobile_verified,'status'=>$status,'notification'=>$notification,'zipcode'=>$zipcode,'country'=>$country,'country_code'=>$country_code,'state'=>$state,'city'=>$city,'address'=>$address,'lat'=>$lat,'lang'=>$lang,'emergency_contact_person'=>$emergency_contact_person,'emergency_contact_no'=>$emergency_contact_no,'emergency_country_code'=>$emer_country_code,'address'=>$address,'skill'=>$skill,'experience'=>$experience,'appointment_fees_type'=>$appointment_fees_type,'appointment_fees'=>$appointment_fees,'street'=>$location,'gender'=>$gender,'about'=>$about);
	       
	        }else{
	        	//for users
	        	return array("id"=>$user_id,"name"=>$full_name,"lastname"=>$lastname,"email"=>$email,"password"=>$password,"mobile"=>$datauser1['mobile'],"role_id"=>$datauser1['role_id'],"date_of_birth"=>$datauser1['date_of_birth'],'age'=>$age,'profile_img'=>$imgurl,'thumb'=>$thumburl,'email_verified'=>$email_verified,'mobile_verified'=>$mobile_verified,'status'=>$status,'notification'=>$notification,'zipcode'=>$zipcode,'country'=>$country,'country_code'=>$country_code,'state'=>$state,'city'=>$city,'address'=>$address,'lat'=>$lat,'lang'=>$lang,'emergency_contact_person'=>$emergency_contact_person,'emergency_contact_no'=>$emergency_contact_no,'emergency_country_code'=>$emer_country_code,'street'=>$location,'gender'=>$gender);

	        }  
	        } else {
	        return array();
	        }        
    	}
    	function getuserdetail($id='',$role=''){
		   $ci = & get_instance();
           $ci->load->model('dynamic_model');
           if(empty($role)){
           $condition=array('user.id'=>$id);
           }else{
           $condition=array('user.id'=>$id,'user_role.role_id'=>$role);
           }
           $on='user_role.user_id = user.id';
           $datauser = $ci->dynamic_model->getTwoTableData('user.*,user_role.role_id','user','user_role',$on,$condition);
			$datauser1 = @$datauser[0];
			if($datauser1['id']){
	        $full_name = $datauser1['name'];
	        $lastname = $datauser1['lastname'];
	        $user_id = $datauser1['id'];
	        $email = $datauser1['email'];
	        $email_verified = $datauser1['email_verified'];
	        $mobile_verified = $datauser1['mobile_verified'];
	        $status = $datauser1['status'];
	        $password = $datauser1['password'];
	        $zipcode = $datauser1['zipcode'];
	        $country = $datauser1['country'];
	        $country_code = (!empty($datauser1['country_code'])) ? $datauser1['country_code'] : "" ;
	        $emer_country_code = (!empty($datauser1['emergency_country_code'])) ? $datauser1['emergency_country_code'] : "" ;
	        $state = $datauser1['state'];
	        $city = $datauser1['city'];
	        $address = $datauser1['address'];
	        $location = (!empty($datauser1['location'])) ? $datauser1['location'] : '';
	        $lat = (!empty($datauser1['lat'])) ? $datauser1['lat'] : '';
	        $lang = (!empty($datauser1['lang'])) ? $datauser1['lang'] : '';
	        $gender = $datauser1['gender'];
	        $emergency_contact_person =(!empty($datauser1['emergency_contact_person'])) ? $datauser1['emergency_contact_person'] : '';
	        $emergency_contact_no =(!empty($datauser1['emergency_contact_no'])) ? $datauser1['emergency_contact_no'] : '';
	        $notification = !empty($datauser1['notification']) ? json_decode($datauser1['notification']) : "";
	        $age = !empty($datauser1['date_of_birth']) ? date('Y') - date('Y',strtotime($datauser1['date_of_birth'])) : "";
	        
	        //image detail
	        if($datauser1['profile_img']){
	        	$img = site_url().'uploads/user/'.$datauser1['profile_img'];
				$imgname = pathinfo($img, PATHINFO_FILENAME);
				$ext = pathinfo($img, PATHINFO_EXTENSION);
				$thumb = site_url().'uploads/user/'.$imgname.'_thumb.'.$ext;
			}
	        $thumburl = !empty($thumb) ? $thumb : site_url().'uploads/userdefault.png';
	        $imgurl = !empty($img) ? $img : site_url().'uploads/userdefault.png';
	        //for instructor
	        if($datauser1['role_id']==4){
	        	$other_info=getdatafromtable("instructor_details",array("user_id"=>$datauser1['id']));
            	$skill = (!empty($other_info[0]['skill'])) ? get_categories($other_info[0]['skill']) : ""; 
            	$experience =  (!empty($other_info[0]['total_experience'])) ? $other_info[0]['total_experience'] : "";
            	$appointment_fees_type =   (!empty($other_info[0]['appointment_fees_type'])) ? $other_info[0]['appointment_fees_type'] : "";
            	$appointment_fees =   (!empty($other_info[0]['appointment_fees'])) ? $other_info[0]['appointment_fees'] : "";
            	$about =   (!empty($other_info[0]['about'])) ? $other_info[0]['about'] : "";
            return array("id"=>$user_id,"name"=>$full_name,"lastname"=>$lastname,"email"=>$email,"password"=>$password,"mobile"=>$datauser1['mobile'],"role_id"=>$datauser1['role_id'],"date_of_birth"=>$datauser1['date_of_birth'],'age'=>"$age",'profile_img'=>$imgurl,'thumb'=>$thumburl,'email_verified'=>$email_verified,'mobile_verified'=>$mobile_verified,'status'=>$status,'notification'=>$notification,'zipcode'=>$zipcode,'country'=>$country,'country_code'=>$country_code,'state'=>$state,'city'=>$city,'address'=>$address,'lat'=>$lat,'lang'=>$lang,'emergency_contact_person'=>$emergency_contact_person,'emergency_contact_no'=>$emergency_contact_no,'emergency_country_code'=>$emer_country_code,'address'=>$address,'skill'=>$skill,'experience'=>$experience,'appointment_fees_type'=>$appointment_fees_type,'appointment_fees'=>$appointment_fees,'street'=>$location,'gender'=>$gender,'about'=>$about);
	       
	        }else{
	        	//for users
	        	return array("id"=>$user_id,"name"=>$full_name,"lastname"=>$lastname,"email"=>$email,"password"=>$password,"mobile"=>$datauser1['mobile'],"role_id"=>$datauser1['role_id'],"date_of_birth"=>$datauser1['date_of_birth'],'age'=>"$age",'profile_img'=>$imgurl,'thumb'=>$thumburl,'email_verified'=>$email_verified,'mobile_verified'=>$mobile_verified,'status'=>$status,'notification'=>$notification,'zipcode'=>$zipcode,'country'=>$country,'country_code'=>$country_code,'state'=>$state,'city'=>$city,'address'=>$address,'lat'=>$lat,'lang'=>$lang,'emergency_contact_person'=>$emergency_contact_person,'emergency_contact_no'=>$emergency_contact_no,'emergency_country_code'=>$emer_country_code,'street'=>$location,'gender'=>$gender);

	        }  
	        } else {
	        return array();
	        }   
    	}

	/****************Function getbusinessdetails*******************
     * @type            : Function
     * @Author          : Aamir
     * @function name   : getbusinessdetails
     * @description     : get all business details.   
     * @param           : null 
     * @return          : null 
     * ********************************************************** */

	function getbusinessdetails_old($id='',$usid='',$dist='',$flag=''){

			$CI = &get_instance();
			$CI->db->select('*');
			$CI->db->from('business');
			$CI->db->where('id',$id);
			$CI->db->where('status','Active');
			$databusiness = $CI->db->get()->result_array();
            // $con=array('business.id'=>$id,'business.status'=>'Active','user.status'=>'Active');
            // $on='business.user_id = user.id';
            // $databusiness = $CI->dynamic_model->getTwoTableData('user.status as user_status,business.*','business','user',$on,$con);
			if(isset($databusiness[0]['id'])){
	        $databusiness = $databusiness[0];
			
	        $getcat = '';
	      	if($databusiness['category']){
	      	$ids = $databusiness['category'];
	      	$sql = "SELECT GROUP_CONCAT(category_name) AS category_name FROM manage_category
            WHERE id IN ($ids)";
			$getcat = $CI->dynamic_model->get_query_result($sql);	
			$getcat = $getcat[0]->category_name;
			}

			$img = site_url().'uploads/business/'.$databusiness['logo'];
			$imgname = pathinfo($img, PATHINFO_FILENAME);
			$ext = pathinfo($img, PATHINFO_EXTENSION);
			$thumb = site_url().'uploads/business/'.$imgname.'_thumb.'.$ext;

			$busi_img = site_url().'uploads/business/'.$databusiness['business_image'];
			$imgnamebusi = pathinfo($busi_img, PATHINFO_FILENAME);
			$extbusi = pathinfo($busi_img, PATHINFO_EXTENSION);
			$thumb_img = site_url().'uploads/business/'.$imgnamebusi.'_thumb.'.$extbusi;

			$distance= (!empty($dist)) ? $dist.' Km' : '0 Km';
            //Check my favourite status
            //service_type 1 for business
            $where=array("user_id"=>$usid,"service_id"=>$id,"service_type"=>1);
			$user_favourite= $CI->dynamic_model->getdatafromtable("user_business_favourite",$where);
		    $favourite= (!empty($user_favourite)) ? '1' : '0';

		    //latest product
		    //flag==1 means no product data show
		    $product_data=($flag==1) ? [] : get_product_list($id);  
	        return array("business_id"=>$id,"business_name"=>$databusiness['business_name'],"email"=>$databusiness['primary_email'],"address"=>$databusiness['address'],"city"=>$databusiness['city'],"state"=>$databusiness['state'],"country"=>$databusiness['country'],"business_phone"=>$databusiness['business_phone'],"logo"=>$img,"thumb"=>$thumb,"business_img"=>$busi_img,"business_thumb"=>$thumb_img,"skills"=>$getcat,"class_categories"=>$getcat,"workshop_categories"=>$getcat, "instructor_categories"=>$getcat, "services_categories"=>$getcat,"distance"=>$distance,"favourite"=>$favourite,"latitude"=>$databusiness['lat'],"longitude"=>$databusiness['longitude'],"product_details"=>$product_data);
	        } else {
	        return array();
	        }
    }
    function getbusinessdetails($id='',$usid='',$dist='',$flag=''){

			$CI = &get_instance();
			$con=array('business.id'=>$id,'business.status'=>'Active','user.status'=>'Active');
            $on='business.user_id = user.id';
            $databusiness = $CI->dynamic_model->getTwoTableData('user.status as user_status,business.*','business','user',$on,$con);
			if(isset($databusiness[0]['id'])){
	        $databusiness = $databusiness[0];	
	        $getcat ='';
			$where = array('type'=>1,'parent_id !='=>0);
            $findresult = $CI->dynamic_model->getdatafromtable('business_category', $where,'category');
			if(!empty($findresult)){
			$ids=array_column($findresult,'category');
			$condition = array('status' =>'Active','category_type'=>2,'category_parent !='=>0);
            $getcat = $CI->dynamic_model->getWhereInData('manage_category','id',$ids,$condition,'GROUP_CONCAT(category_name) AS category_name'); 
            if(!empty($getcat)){
             $getcat = $getcat[0]['category_name'];	
            }
            }
			$img = site_url().'uploads/business/'.$databusiness['logo'];
			$imgname = pathinfo($img, PATHINFO_FILENAME);
			$ext = pathinfo($img, PATHINFO_EXTENSION);
			$thumb = site_url().'uploads/business/'.$imgname.'_thumb.'.$ext;

			$busi_img = site_url().'uploads/business/'.$databusiness['business_image'];
			$imgnamebusi = pathinfo($busi_img, PATHINFO_FILENAME);
			$extbusi = pathinfo($busi_img, PATHINFO_EXTENSION);
			$thumb_img = site_url().'uploads/business/'.$imgnamebusi.'_thumb.'.$extbusi;

			$distance= (!empty($dist)) ? $dist.' Km' : '0 Km';
            //Check my favourite status
            //service_type 1 for business
            $where=array("user_id"=>$usid,"service_id"=>$id,"service_type"=>1);
			$user_favourite= $CI->dynamic_model->getdatafromtable("user_business_favourite",$where);
		    $favourite= (!empty($user_favourite)) ? '1' : '0';

		    //latest product
		    //flag==1 means no product data show
		    $product_data=($flag==1) ? [] : get_product_list($id);  
	        return array("business_id"=>$id,"business_name"=>$databusiness['business_name'],"email"=>$databusiness['primary_email'],"address"=>$databusiness['address'],"city"=>$databusiness['city'],"state"=>$databusiness['state'],"country"=>$databusiness['country'],"business_phone"=>$databusiness['business_phone'],"logo"=>$img,"thumb"=>$thumb,"business_img"=>$busi_img,"business_thumb"=>$thumb_img,"skills"=>$getcat,"class_categories"=>$getcat,"workshop_categories"=>$getcat, "instructor_categories"=>$getcat, "services_categories"=>$getcat,"distance"=>$distance,"favourite"=>$favourite,"latitude"=>$databusiness['lat'],"longitude"=>$databusiness['longitude'],"product_details"=>$product_data);
	        } else {
	        return array();
	        }
    }
    /****************Function getpassesdetails*******************
     * @type            : Function
     * @Author          : Aamir
     * @function name   : getpassesdetails
     * @description     : get all passes details.   
     * @param           : null 
     * @return          : null 
     * ********************************************************** */
	function getpassesdetails($service_id='',$user_id=''){
		$CI = &get_instance();
		$CI->db->select('*');
		$CI->db->from('business_passes');
		$CI->db->where('id',$service_id);
		$CI->db->where('status',"Active");
		$passes_data = $CI->db->get()->row_array();
		if(!empty($passes_data)){	
        	$passesdata['pass_id']  = $passes_data['id'];
        	$passesdata['pass_name']= ucwords($passes_data['pass_name']);
        	// $passes_data['service_type'] 1 class 2 workshop
        	if($passes_data['service_type']==1){
        	$classes_data = $CI->dynamic_model->getdatafromtable('business_class',array("id"=>$passes_data['service_id']));
        	$passesdata['class_name']= (!empty($classes_data)) ? ucwords($classes_data[0]['class_name']) : "";
        	}else{
        	$classes_data = $CI->dynamic_model->getdatafromtable('business_workshop',array("id"=>$passes_data['service_id']));
        	$passesdata['class_name']= (!empty($classes_data)) ? ucwords($classes_data[0]['workshop_name']) : "";
        	}

            //Check my favourite status
            //service_type 1 for business ,2 passes
            $whe=array("user_id"=>$user_id,"service_id"=>$passes_data['id'],"service_type"=>2);
			$user_favourite= $CI->dynamic_model->getdatafromtable("user_business_favourite",$whe);
		    $favourite= (!empty($user_favourite)) ? '1' : '0';
        	$passesdata['booking_pass_id']= $passes_data['pass_id'];
        	$passType  = (!empty($passes_data['pass_type'])) ? $passes_data['pass_type'] : '';

			$pass_type_subcat  = (!empty($passes_data['pass_type_subcat'])) ? $passes_data['pass_type_subcat'] : '';
			$pass_type=get_passes_type_name($passType,$pass_type_subcat);
        	
        	$passesdata['pass_type']= $pass_type;
        	$passesdata['start_date']= date("d M Y ",$passes_data['purchase_date']);
        	$passesdata['end_date']  = date("d M Y ",$passes_data['pass_end_date']);
        	$passesdata['start_date_utc']= $passes_data['purchase_date'];
        	$passesdata['end_date_utc']  = $passes_data['pass_end_date'];
        	$passesdata['amount'] = $passes_data['amount'];
        	$passesdata['tax'] = '0';
        	$passesdata['pass_validity'] = $passes_data['pass_validity'];
        	$passesdata['favourite'] = $favourite;
        	 //Check my passes purchase status
            $condition=array("user_id"=>$user_id,"service_id"=>$passes_data['id'],"service_type"=>1,"status"=>"Success");
			$purchase_data= $CI->dynamic_model->getdatafromtable("user_booking",$condition);
		    $purchase_data= (!empty($purchase_data)) ? '1' : '0';
        	$passesdata['is_purchase'] =$purchase_data;
        	 //Check cart added or not in your cart bucket
            $condition1=array("user_id"=>$user_id,"service_id"=>$passes_data['id'],"service_type"=>1,"status"=>"Pending");
			$cart_data= $CI->dynamic_model->getdatafromtable("user_booking",$condition1);
		    $cartdata= (!empty($cart_data)) ? '1' : '0';
        	$passesdata['is_cart'] =$cartdata;
             


         return $passesdata; 
        }else{
        return array();
        }
    }
   function get_product_list($business_id='',$limit='5',$offset='0',$search_val='',$sort_price='')
   {
		$CI = &get_instance();
		$response=array();
	   	$where=array("business_id"=>$business_id);
	   	$search_val=trim($search_val);
	   	if(!empty($search_val)){
	   		$where= 'business_id= "'.$business_id.'" AND (product_name LIKE "%'.$search_val.'%")';
	   	}else{
	   		$where= 'business_id= "'.$business_id.'"';
	   	}
	   	if(!empty($sort_price)){
	   		$order_by=($sort_price =='low') ? 'Asc' : 'DESC'; 
	        $order_name='price';
	   	}else{
            $order_by='DESC'; 
	        $order_name='create_dt';
	   	}
		$product_data= $CI->dynamic_model->getdatafromtable("business_product",$where,"*",$limit,$offset,$order_name,$order_by);
		//echo $CI->db->last_query();die;
		if(!empty($product_data)){
		    foreach($product_data as $value){
	        	$productdata['product_id']    = $value['id'];
	        	$productdata['product_name']   = $value['product_name'];
	        	$productdata['product_price']   = $value['price'];
	        	$productdata['product_status']   = $value['status'];
	        	$productdata['product_description'] = $value['details'];
	        	$image_datas =get_product_images($value['id']);
				$productdata['product_images'] = $image_datas;
				$response[]	        = $productdata;
	        }  
	    }
	    return $response;
    }
    function get_product_images($product_id='')
    {
    	$CI = &get_instance();
		$imgarr=array();
		$image_data = $CI->dynamic_model->getdatafromtable("business_product_images",array("product_id"=>$product_id));
    	if(!empty($image_data)){
      	foreach($image_data as $value1){	
      	      $imgdata['product_image_id']=$value1['id'];
      	      $imgdata['image_name']=base_url().'uploads/products/'.$value1['image_name'] ;   
       	      $imgarr[]	        = $imgdata;
       	  } 	  
       	}
       	return $imgarr;
	}
	// Get Category Name using category ID
    function get_categories($category_id='',$type=''){
        $CI = get_instance();
        $getcat = '';
        if($category_id && $type=='' || $type=='1'){
          $sql = "SELECT GROUP_CONCAT(category_name) AS category_name FROM manage_category
        WHERE id IN ($category_id) AND status='Active' AND category_parent=0";
         $getcat = $CI->dynamic_model->get_query_result($sql);   
         $getcat = (!empty($getcat[0]->category_name)) ? $getcat[0]->category_name : '';
        }else{
			$ids=$category_id;
			$condition = array('status' =>'Active','category_type'=>2,'category_parent !='=>0);
            $getcat = $CI->dynamic_model->getWhereInData('manage_category','id',$ids,$condition,'GROUP_CONCAT(category_name) AS category_name'); 
            if(!empty($getcat)){
             $getcat = $getcat[0]['category_name'];	
            }
        }
        return $getcat;
    }
    // Get SubCategory Name using category ID
    function get_subcategories(){
        $CI = get_instance();
        $getcat = '';
         $sql = "SELECT GROUP_CONCAT(subcat_name) AS subcat_name FROM subcategories
        WHERE status='1'";
         $getcat = $CI->dynamic_model->get_query_result($sql);   
         $getcat = (!empty($getcat[0]->subcat_name)) ? $getcat[0]->subcat_name : '';

        return $getcat;
    }
     function get_restro_subcategories($res_id=''){
        $CI = get_instance();
        $getcat = '';
        $condition = array('farmer_id' =>$res_id);
        $result = $CI->dynamic_model->getdatafromtable('products',$condition);
        if(!empty($result)){
        	$sub_cat = array_column($result,'sub_cat_id');
        	$condition1 = array('status' =>'1');
            $getcat = $CI->dynamic_model->getWhereInData('subcategories','sub_cat_id',$sub_cat,$condition1,' GROUP_CONCAT(subcat_name) AS subcat_name');
            $getcat = (!empty($getcat[0]['subcat_name'])) ? str_replace(',',', ',$getcat[0]['subcat_name']) : '';
       }
        return $getcat;
    }
    // Get Category data
    function get_categories_data($category_id='',$type=''){
        $CI = get_instance();
        $getcat = [];
        if($category_id && $type=='' || $type=='1'){
          $sql = "SELECT  id,category_name FROM manage_category
        WHERE id IN ($category_id) AND status='Active' AND category_parent=0";
        $getcat = $CI->dynamic_model->get_query_result($sql);   
        }else{
			$ids=$category_id;
			$condition = array('status' =>'Active','category_type'=>2,'category_parent !='=>0);
            $getcat = $CI->dynamic_model->getWhereInData('manage_category','id',$ids,$condition,'id,category_name');      
        } 
        return $getcat;
    }
    // Get business type Name  
    function get_business_type_name($business_type_id=''){
        $CI = get_instance();
        $condition = array('id' => $business_type_id);
        $result = $CI->dynamic_model->getdatafromtable('manage_business_type',$condition);
        return (!empty($result[0]['business_type'])) ? $result[0]['business_type']: '';
    }
      // Get Family Name  
    function get_family_name($relative_id=''){
        $CI = get_instance();
        $condition = array('id' => $relative_id);
        $result = $CI->dynamic_model->getdatafromtable('manage_relations',$condition);
        return (!empty($result[0]['name'])) ? $result[0]['name']: '';
    }
    // Get passes Name  
    function get_passes_type_name($pass_type_id='',$pass_type_subcat=''){
        $CI = get_instance();
        if(!empty($pass_type_id && $pass_type_subcat)){
        $condition = array('id' => $pass_type_subcat,'parent_id' => $pass_type_id,'status' =>"Active");
       }else{
       	 $condition = array('id' => $pass_type_id,'parent_id' =>0,'status' =>"Active");
       }
        $result = $CI->dynamic_model->getdatafromtable('manage_pass_type',$condition);
        return (!empty($result[0]['pass_type'])) ? $result[0]['pass_type']: '';
    }
   // Get services type Name  
    function get_services_type_name($service_type_id=''){
        $CI = get_instance();
        $getservice = '';
        if($service_type_id){
        $sql = "SELECT GROUP_CONCAT(service_name) AS service_name FROM manage_services_type
        WHERE id IN ($service_type_id)";
         $getservice= $CI->dynamic_model->get_query_result($sql);   
         $getservice = (!empty($getservice[0]->service_name)) ? $getservice[0]->service_name : '';
        }
        return $getservice;
    }
    // Get business type Name  
    function get_product_quantity($business_id='',$product_id=''){
        $CI = get_instance();
        $condition = array('id' => $product_id,'business_id' => $business_id);
        $result = $CI->dynamic_model->getdatafromtable('business_product',$condition);
        return (!empty($result[0]['quantity'])) ? $result[0]['quantity']: '';
    }
    // Get check cart and return total amount
    function check_cart($user_id=''){
        $CI = get_instance();
        $condition = array('user_id'=>$user_id,'status'=>"Pending");
        $result = $CI->dynamic_model->getdatafromtable('user_booking',$condition);
        if(!empty($result)){
             //calculate total amount
            $find_sub_total    = array_column($result,'sub_total');
            $total_amt  = array_sum($find_sub_total) ;
            return number_format((float)$total_amt, 2, '.', '');
        }else{
        	return false;
        }
    }
     // Get calculate tax for cart
    function calculate_tax_for_cart($user_id=''){
        $CI = get_instance();
        $condition = array('user_id'=>$user_id,'status'=>"Pending");
        $result = $CI->dynamic_model->getdatafromtable('user_booking',$condition);
        if(!empty($result)){
             //calculate total amount
            $find_sub_total    = array_column($result,'sub_total');
            $total_amt  = array_sum($find_sub_total) ;
            return number_format((float)$total_amt, 2, '.', '');
        }else{
        	return false;
        }
    }
    // Get get passes status
    function get_passes_checkin_status($user_id='',$service_id='',$service_type='',$date=''){
        $CI = get_instance();
        $condition="user_id=".$user_id." AND service_id=".$service_id." AND service_type=".$service_type." AND DATE(FROM_UNIXTIME(create_dt))='".$date."'";
       	$user_attendance= $CI->dynamic_model->getdatafromtable('user_attendance',$condition);
       	if(!empty($user_attendance)){
        $passes_status= (!empty($user_attendance[0]['status'])) ? $user_attendance[0]['status'] : '';
    	return $passes_status;
        }else{
        	return '';
        }
    }
    // check purchase passses status
    function get_passes_status($user_id='',$business_id='',$service_id='',$service_type=''){
        $CI = get_instance();
        //service_type 1= classes=1 & 2=workshop
        if($service_type=='1'){
          $where=array("user_id"=>$user_id,"business_id"=>$business_id,"class_id"=>$service_id,"service_type"=>'1');
        }else{
       $where=array("user_id"=>$user_id,"business_id"=>$business_id,"workshop_id"=>$service_id,"service_type"=>'1');
        }
		$passes_data = $CI->dynamic_model->getdatafromtable('user_booking',$where);
       	if(!empty($passes_data)){
        $passes_status= (!empty($passes_data[0]['status'])) ? $passes_data[0]['status'] : '';
    	return $passes_status;
        }else{
        	return '';
        }
    }
    // get_signed_class_or_workshop_count
    function get_checkin_class_or_workshop_count($service_id='',$service_type='',$date=''){
        $CI = get_instance();
        $date = date("Y-m-d",$date);
        $condition=" service_id=".$service_id." AND service_type=".$service_type." AND status ='checkin' AND DATE(FROM_UNIXTIME(create_dt))='".$date."'";
       	$user_attendance= $CI->dynamic_model->getdatafromtable('user_attendance',$condition,'count(status) as status');
       	if(!empty($user_attendance)){
        $count_data= (!empty($user_attendance[0]['status'])) ? $user_attendance[0]['status'] : '0';
    	return $count_data;
        }else{
        	return '0';
        }
    }
	function date_of_birth($dateOfBirth=''){
		$today = date("Y-m-d");
		$diff = date_diff(date_create($dateOfBirth), date_create($today));
		return $diff->format('%y');
	}
	// Get slots name  
    function get_slots_time($slot_id=''){
        $CI = get_instance();
        $condition = array('slot_id'=>$slot_id);
        $result = $CI->dynamic_model->getdatafromtable('business_slots',$condition);
        return (!empty($result[0]['slot_time_from'])) ? $result[0]['slot_time_from']."-".$result[0]['slot_time_to']: '';
    }
    /****************Function get_instrucotor_business_details*******************
     * @type            : Function
     * @Author          : Aamir
     * @function name   : get_instrucotor_business_details
     * @description     : get all business details.   
     * @param           : null 
     * @return          : null 
     * ********************************************************** */

    if(!function_exists('pushNotification')){
		function pushNotification($title='',$types='',$sender_user_id='',$receiver_user_id=''){
			$ci     = & get_instance();
			$notification_setting = '';
			$deviceInfo = getdatafromtable("user",array("id" => $receiver_user_id),'name,lastname,device_token,device_type,notification');
			$senderInfo = getdatafromtable("user",array("id" => $sender_user_id),'name,lastname');
			$sender_name=(!empty($senderInfo[0]['name'])) ? $senderInfo[0]['name'].' '. $senderInfo[0]['lastname'] :  "";
			$token = $deviceInfo[0]['device_token'];
			// $token='f1FK79raZ6w:APA91bFTdPvN6QpIdjR4CIcYCAMKUWtBHku-kr9Osxc5xACEyl6GX3D6KKCwY3vAmY_xfCvv99vM_vpMsGLYw49AJSQ4sv_0RUzEJHaG45khZUNpn6VIjMRffy23Yz_ck71as6q-ka65';	
			$device_type = $deviceInfo[0]['device_type'];	
		    $title = str_replace('*USERNAME*',$sender_name,$title);
		    $getnotification=json_decode($deviceInfo[0]['notification']); 
			$appNotification=$getnotification->app_notification;
			if($appNotification == 1){

				$apiKey = $ci->config->item('android_server_key');
				$badge = "1";		     
			    if($receiver_user_id != ''){
			    	$badge = getdatacount('notification', array('recepient_id' => $receiver_user_id, 'is_read' => 0));
			    } else {
			    	$badge = "1";
			    }
			    $msg = array(
					'body' => $title,
			        'title' => $title,
			        'type' => $types,
			        'notification_setting' => $notification_setting,
			        'icon' => 'icon',
			        "sound" => "push_short_duration.caf",
			        "badge" => $badge,
			        "user_id" => encode($receiver_user_id),
			        "click_action" => "FCM_PLUGIN_ACTIVITY"
			    );

				if($device_type == 'android'){
				    $fields = array(
				        'to' => $token,
				        'data' => $msg,
				        'content_available' => true,
				        'priority' => 'high',
				        'sound' => 'push_short_duration.caf'
				    );
				} else {
				    $fields = array(
				        'to' => $token,
				        'notification' => $msg,
				        'data' => $msg,
				        'content_available' => true,
				        'priority' => 'high',
				        'sound' => 'push_short_duration.caf'
				    );
				}

				$headers = array(
		            'Authorization: key=' . $apiKey,
		            'Content-Type: application/json'
		        );
				$ch = curl_init();
			    curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
			    curl_setopt($ch, CURLOPT_POST, true);
			    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
				$response = curl_exec($ch);
				curl_close($ch);
				return true;
           }else{
               return false;
           }

		}
	}

		// Get slots name  
    function get_avg_rating($rating_type_id='',$rating_type='1',$restaurant_id=''){
        $CI = get_instance();
        $rating="";
         //get rating data
        if($rating_type==1){
	    $restaurant_rating = $CI->dynamic_model->getdatafromtable('restaurant_rating', array('restaurant_id' => $rating_type_id),'COUNT(*) as rating_count,SUM(rating) as rating');
	   }elseif($rating_type==3){
	   	 $restaurant_rating = $CI->dynamic_model->getdatafromtable('product_rating', array('restaurant_id' => $restaurant_id),'COUNT(*) as rating_count,SUM(rating) as rating');

	   }else{
	   	 $restaurant_rating = $CI->dynamic_model->getdatafromtable('product_rating', array('product_id' => $rating_type_id),'COUNT(*) as rating_count,SUM(rating) as rating');

	   }     
        if(!empty($restaurant_rating)){
            $rating_count=!empty($restaurant_rating)? $restaurant_rating[0]['rating_count'] :"";
           
            if(!empty($restaurant_rating[0]['rating'])){
             $aveRating= $restaurant_rating[0]['rating']/$rating_count ;
             $averating = round($aveRating,1);
            // $averating =number_format((float)$aveRating, 2, '.', '');
             $rating ="$averating";
            }else{
             $rating ="";
            } 
        }else{
           $rating ="";
        }

        return $rating;
    }
    

	if (!function_exists('send_notification')) {
	// function send_notification($fcmMsg, $registrationIDs_chunks, $data_book) {
    //     $ci     = & get_instance();
    //     $url = 'https://fcm.googleapis.com/fcm/send';
    //     $server_key = "YOUR_FCM_SERVER_KEY";

    //     $fcmFields = [];
    //     $registrationIDs[] = $registrationIDs_chunks;
    //     $fcmFields = array(
    //         'registration_ids' => $registrationIDs,  // expects an array of ids
    //         'priority' => 'high',
    //         'notification' => $fcmMsg,
    //         'data' => $data_book,
    //     );

    //     $headers = array(
    //         'Authorization: key=' . $server_key,
    //         'Content-Type: application/json'
    //     );

    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
    //     curl_setopt($ch, CURLOPT_POST, true);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmFields));
    //     $result = curl_exec($ch);
    //     curl_close($ch);
    //     return $result;
    // }

	// function send_notification($fcmMsg, $registrationIDs, $data) {
	// 	$curl = curl_init();
	// 	$title = $fcmMsg['title'];
	// 	$body = $fcmMsg['body'];
	// 	$tokens = [];
	// 	if(is_array($registrationIDs)) {
	// 		$tokens = $registrationIDs;
	// 	} else {
	// 		$tokens[] = $registrationIDs;
	// 	}

	// 	// $tokens = $tokens[0];
	
	// 	curl_setopt_array($curl, array(
	// 		CURLOPT_URL => 'https://firebase.alphawizzserver.com',
	// 		CURLOPT_RETURNTRANSFER => true,
	// 		CURLOPT_ENCODING => '',
	// 		CURLOPT_MAXREDIRS => 10,
	// 		CURLOPT_TIMEOUT => 0,
	// 		CURLOPT_FOLLOWLOCATION => true,
	// 		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	// 		CURLOPT_CUSTOMREQUEST => 'POST',
	// 		CURLOPT_POSTFIELDS => ['title' => $title, 'body' => $body, 'data' => json_encode($data), 'project' => 'ecorider', 'type' => 'multi',  'token' => json_encode($tokens)],
	// 	));
	
	// 	$response = curl_exec($curl);
	
	// 	curl_close($curl);
	
	// 	return $response;
	// 	// return $fcmFields;
	// }

	function send_notification($fcmMsg, $registrationIDs, $data = [], $android = []) {

		$registrationID = $registrationIDs[0];

		$title = $fcmMsg['title'];
		$body = $fcmMsg['body'];

		$data['type'] = $fcmMsg['type'] ?? "";
		$data['sound_check'] = $fcmMsg['sound_check'] ?? "false";

		$android = [
			"channelId" => $fcmMsg['android']['channelId'] ?? 'channel_sound_test',
			"sound" => $fcmMsg['sound'] ?? "test.mp3",
		];

		$payload = [
			'token'   => $registrationID,
			'title'   => $title,
			'body'    => $body,
			'project' => 'ecorider',
			'data'    => $data,
			'android' => $android
		];

		// return $payload;

		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://firebase.alphawizzserver.com/api/send-notification',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 15,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => json_encode($payload),
			CURLOPT_HTTPHEADER => [
				'Accept: application/json',
				'Content-Type: application/json'
			],
		));

		$response = curl_exec($curl);

		curl_close($curl);
		// echo $response;
		return true;
	}

}




// Email Function without mailer
if (!function_exists('sendEmailCI')) {
	
	 function sendEmailCI($to, $from, $subject = '', $body = '', $attachments = array(), $filePath = '') {
	   $CI = &get_instance();
	  //echo "hi";die;
	   $config = array();
        $config['protocol'] = PROTOCOL;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['smtp_user'] = SMTP_USER;
        $config['smtp_pass'] =SMTP_PASS;
        $config['mailtype'] = 'html';
        
        
        
        $CI->email->set_header('Content-Type', 'text/html');
        $CI->load->library('email', $config);
        
        $CI->email->from(SITE_EMAIL,SITE_NAME);
        $CI->email->to($to);
        $CI->email->subject($subject);
        
        //$Link = base_url()."AdminLogin/ForgetPassword";
        $CI->email->message($body);
        if($CI->email->send()) {
           return true;
        } else {
         return false;
        }
}
}

if (!function_exists('calculate_overtime_charge')) {
    /**
     * Overtime is counted in minutes.
     * Under 60 minutes: charge per minute (hourly rate / 60).
     * 60 minutes or more: full hours at hourly rate + remaining minutes per minute.
     */
    function calculate_overtime_charge($overtime_minutes, $hourly_rate)
    {
        $overtime_minutes = max(0, (int) ceil(floatval($overtime_minutes)));
        $hourly_rate = floatval($hourly_rate);

        if ($overtime_minutes <= 0 || $hourly_rate <= 0) {
            return array(
                'minutes' => 0,
                'charge' => 0.0,
                'per_minute_rate' => 0.0,
                'billing_mode' => 'none',
            );
        }

        $per_minute_rate = round($hourly_rate / 60, 4);

        if ($overtime_minutes < 60) {
            return array(
                'minutes' => $overtime_minutes,
                'charge' => round($overtime_minutes * $per_minute_rate, 2),
                'per_minute_rate' => $per_minute_rate,
                'billing_mode' => 'minute',
            );
        }

        $hours = intdiv($overtime_minutes, 60);
        $remaining_minutes = $overtime_minutes % 60;

        return array(
            'minutes' => $overtime_minutes,
            'charge' => round(($hours * $hourly_rate) + ($remaining_minutes * $per_minute_rate), 2),
            'per_minute_rate' => $per_minute_rate,
            'billing_mode' => 'hour_minute',
            'overtime_hours' => $hours,
            'overtime_remaining_minutes' => $remaining_minutes,
        );
    }
}

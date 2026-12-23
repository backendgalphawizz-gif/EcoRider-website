<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

date_default_timezone_set("Asia/kolkata");

class Cron extends CI_Controller
{
 	public function index() {
		$query1 = $this->db->query("SELECT * FROM `surge_charge` WHERE `date` = '" . date('Y-m-d') . "' AND `start_time` <= '".date('H:i:s')."' AND `end_time` >= '".date('H:i:s')."' order by `id` DESC");
        $data = $query1->result_array();
		//print_r($this->db->last_query());die;
        if(!empty($data)) {
        	$resp = [];
	        foreach($data as $notification) {

				//print_r($notification);die;
	            $rad = $notification['radius'];
	            $lat = $notification['lat'];
	            $lng = $notification['lang'];
				$location = $notification['location'];
	            $vehicle_type = $notification['vehicle_type'];
	            $sql = "SELECT *, distance FROM(SELECT    *, ( 3959 * acos ( cos ( radians($lat) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians($lng) ) + sin ( radians($lat) ) * sin( radians( latitude ) ) )) AS distance FROM driver_details) tmp WHERE is_active = 1 AND car_type = $vehicle_type having tmp.distance <= $rad ORDER by distance";
	            $query = $this->db->query($sql);
	            $driver =  $query->result();
	            $count = 0;
	            foreach($driver as $driver1) {
	                $fcm_ids = $driver1->device_id;
	                $message="Surge Active";
	                $msg = "Hello $driver1->user_name ! $message ! $location ";
	                $fcmMsg = array(
	                    'title' => $msg,
	                    'body' => $msg,
	                    'android' => array(
	                        'channelId' => 'high_importance_channel',
	                    ),
	                );
	                $resp[] = send_notification($fcmMsg, $fcm_ids, $driver1);

					$notify_data = array(
						'title'=>'Surge Activate',
						'message'=>$message,
						'driver_id'=>$driver1->id,
					);
	$this->db->insert('notification_message',$notify_data);

	//print_r($this->db->last_query());die;
	                $count++;
	            }
	        }
	        echo json_encode(['status' => true, 'msg' => "$count notification sent success"]);
        } else {
        	echo json_encode(['status' => false, 'msg' => 'No surge found']);
        }
        exit;
 	}
}
<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

// Load the Rest Controller library
require APPPATH . 'libraries/REST_Controller.php';

class Ride extends REST_Controller {

	public function __construct() { 
    	parent::__construct();

    	$this->load->Model('BlogsModel');
	}

    public function rental_get() {
        $resp = $this->db->query("SELECT *,houly_setup.id as cab_id ,car_model.car_model as car_name FROM houly_setup left join car_model on houly_setup.cartype=car_model.id where houly_setup.car_categories='1'");
        $data = $resp->result_array('driver_details');


        $resp = $this->db->query("SELECT *,houly_setup.id as cab_id ,car_model.car_model as car_name FROM houly_setup left join car_model on houly_setup.cartype=car_model.id where houly_setup.car_categories='2'");
        $data1 = $resp->result_array('driver_details');





        for ($i=0; $i <count($data) ; $i++) { 
        
         $data[$i]['hours_data'] =  json_decode(str_replace('\\', '', $data[$i]['hours_data']), true);

        }

        
        for ($i=0; $i <count($data1) ; $i++) { 
        
            $data1[$i]['hours_data'] =  json_decode(str_replace('\\', '', $data1[$i]['hours_data']), true);
   
           }
   

        echo json_encode(['status' => true, 'bike_data' => $data,'car_data'=>$data1]);
        exit;
    }

}

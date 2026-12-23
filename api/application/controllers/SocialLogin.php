<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

// Load the Rest Controller library
require APPPATH . '/libraries/REST_Controller.php';

class SocialLogin extends REST_Controller {

    public function __construct() { 
    	 
        parent::__construct();
        
        // Load the user model
        $this->load->model('SocialMediaLoginModel');
    }

    public function Login_post(){
        
        $name = $this->post('user_fullname');
        $email = $this->post('user_email');
        $social = $this->post('social');
        $password = $this->post('user_password');
        $date=date("Y-m-d H:i:s");
        
        if(!empty($name) && !empty($email)) {
            $social_data = array('user_fullname'=>$name,'user_email'=>$email,'social'=>$social,'status'=>1,'created'=>$date,'modified'=>$date,'user_password'=>md5($password));
            $result = $this->SocialMediaLoginModel->saveUser($social_data);
            // if($result['status'] == 1){
                $this->response([
                    'status' => TRUE,
                    'message' => 'User login successfully.',
                    'data' =>$result[0]
                    
                ], REST_Controller::HTTP_OK);
            // }
        
      
        }
    
        else {
        
            $this->response([
                'status' => false,
                'message' => 'Provide Proper Information',
                
                
            ], REST_Controller::HTTP_BAD_REQUEST);
        
        }
    }

}
<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');



// Load the Rest Controller library

require APPPATH . 'libraries/REST_Controller.php';

class Paypal extends REST_Controller {
     public function __construct()
    {
                parent::__construct();
                // Your own constructor code
                $this->load->database();
               
                $this->load->model('Products_Model'); 
                //$this->load->model('CommonModel');
                $this->load->model('dynamic_model');
                //$this->load->model('Users_model');
                $this->load->library('session');
                $this->load->library('form_validation');
    }
    public function payment_success_post($user_id='',$order_id=''){
        
        $user_id = $this->post('user_id');

        $order_id = $this->post('order_id');

        $where=array('sale_id'=>$order_id,'user_id'=>$user_id);
        $results = $this->dynamic_model->getdatafromtable('sale',$where);
        //print_r($this->db->last_query());die;
              if(!empty($results)){
            $this->response([

                'status' => TRUE,

                'message' => 'Your Payment Succesfully .',

                'data' => $results

                

            ], REST_Controller::HTTP_OK); 

      }
      else {
           $this->response([
                'status' => FALSE,
                'message' => ' Not Found.',
            ], REST_Controller::HTTP_BAD_REQUEST); 

      }
     
    }
    public function payment_cancel(){
     $this->load->view("payment/cancel");
    }
    public function paypal_payment_post($order_id=''){
        
        $user_id = $this->post('user_id');
        $order_id = $this->post('sale_id');
        
        $enableSandbox = false;
        $paypalUrl = $enableSandbox ? 'https://www.paypal.com/in/home' : 'https://www.paypal.com/in/home';
        
        $user_data = $this->dynamic_model->getdatafromtable('registers',array("user_id"=>$user_id));
        //print_r($user_data);die;
        $payer_email=!empty($user_data[0]['user_email'])? $user_data[0]['user_email']: 0;
            //print_r($payer_email);die;
        /*$payer_email='user@gmail.com';
*/
        // Product being purchased.
        $results = $this->dynamic_model->getdatafromtable('sale',array("sale_id"=>$order_id));
        //print_r($this->db->last_query());die;
        $itemName=!empty($results[0]['subject'])? $results[0]['subject']: 0;
        //$itemAmount=!empty($results[0]['price'])? $results[0]['price']: 0;
        $itemAmount=1;
        if(empty($itemAmount && $itemName && $payer_email && $user_id )){
                

           // for your site.
            $paypalConfig = [
                'email' => 'vasimahmad7898@gmail.com',
                'return_url' => base_url().'/Payment/payment_success/'.$user_id.'/'.$order_id,
                'cancel_url' => base_url().'/Payment/payment_cancel',
                'notify_url' => base_url().'/Payment/payment_success'
            ];
        
            //print_r($paypalConfig);die;
            $bn='PP-BuyNowBF:btn_buynow_LG.gif:NonHostedGuest';
            $data = [];
            $data['cmd'] ='_xclick';
            $data['no_note'] = '1';
            $data['lc'] = 'UK';
            $data['bn'] ='PP-BuyNowBF:btn_buynow_LG.gif:NonHostedGuest';
            $data['payer_email'] = $payer_email;
        
            // Set the PayPal account.
            $data['business'] = $paypalConfig['email'];
        
            // Set the PayPal return addresses.
            $data['return'] = stripslashes($paypalConfig['return_url']);
            $data['cancel_return'] = stripslashes($paypalConfig['cancel_url']);
           $data['notify_url'] = stripslashes($paypalConfig['notify_url']);
        
            // Set the details about the product being purchased, including the amount
            // and currency so that these aren't overridden by the form data.
            $data['item_name'] = $itemName;
            $data['amount'] = $itemAmount;
            $data['currency_code'] = 'INR';
        
            // Add any custom fields for the query string.
            //$data['custom'] = USERID;
        
            // Build the query string from the data.
            $queryString = http_build_query($data);
            $final_url=  trim($paypalUrl,' ') . '?' . $queryString;
                    
            $this->response([

                'status' => TRUE,

                'message' => 'Your Payment Succesfully .',

                'data' => $final_url

                

            ], REST_Controller::HTTP_OK); 

      }
      else {
           $this->response([
                'status' => FALSE,
                'message' => ' Not Found.',
            ], REST_Controller::HTTP_BAD_REQUEST); 

      }       
     }


} 
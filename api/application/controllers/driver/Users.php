<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

// Load the Rest Controller library
require APPPATH . 'libraries/REST_Controller.php';

class Users extends REST_Controller {

    public function __construct() { 
       parent::__construct();

       $this->load->Model(['BlogsModel', 'User']);
    }

    public function AddShippingAddress_post(){
        $address1 = $this->input->post  ('address1');
        $address2 = $this->input->post('address2');
        $city = $this->input->post('city');
        $state = $this->input->post('state');
        $pincode = $this->input->post('pincode');
        $User_id = $this->input->post('User_id');

        $address_data  = array('User_id'=>$User_id,'address1'=>$address1,'address2'=>$address2,'City'=>$city,'State'=>$state,'Pincode'=>$pincode);
        echo json_encode($address_data);
    }

    public function addWallet_post() {
        $userId = $this->input->post('user_id');
        if($userId) {
            $userWallet = $this->User->getUserWallet($userId);
            date_default_timezone_set("Asia/Calcutta");
            $date_added=(date("Y-m-d H:i:s"));
            $user_wallet_transaction = array(
                'amount' => $this->input->post('amount'),
                'user_id' => $this->input->post('user_id'),
                'transaction_id' => $this->input->post('transaction_id'),
                'created_at'=>$date_added,
                'sign'=>'+'

            );
            $amountToUpdate =$userWallet['wallet_amount'] +$this->input->post('amount') ;
          //  print_r($amountToUpdate);die;
            $resp = $this->User->updateWalletAmount($user_wallet_transaction, $userId, $amountToUpdate);
            if($resp) {
                $this->response([

                        'status' => TRUE,

                        'message' => 'Amount added success.'

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([

                        'status' => FALSE,

                        'message' => 'Something went wrong'

                ], REST_Controller::HTTP_OK);
            }
        } else {
            $this->response([

                        'status' => FALSE,

                        'message' => 'Something went wrong'

                ], REST_Controller::HTTP_OK);
        }
    }

    public function getWallet_get($user_id = "") {
        if($user_id) {

            $userWallet = $this->User->getUserWallet($user_id);
            
            $transactionDetails = $this->User->getWalletTransactions($user_id);
           // print_r($this->db->last_query());die;

            $this->response([

                    'status' => TRUE,

                    'message' => 'Wallet amount',

                    'amount' => $userWallet['wallet_amount'],

                    'transactions' => $transactionDetails

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                    'status' => FALSE,

                    'message' => 'Something went wrong',

                    'amount' => 0.00,

                    'transactions' => []

            ], REST_Controller::HTTP_OK);
        }
    }


}

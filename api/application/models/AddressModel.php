<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');



class AddressModel extends CI_Model {

    public function __construct() {

        parent::__construct();        

        // Load the database library

        $this->load->database();        

        // $this->userTbl = 'registers';

    }

    public function addAddress($addDeliveryAdd){

        $this->db->insert('delivery',$addDeliveryAdd);

        return $this->db->insert_id();

    }


    public function editAddress($delivery_id,$editDeliveryAdd){

       $this->db->where('delivery_id', $delivery_id);

       $this->db->update('delivery', $editDeliveryAdd);

       $this->db->select('*');

       $this->db->from('delivery');

       $this->db->where('delivery_id', $delivery_id);

       $data = $this->db->get()->row();

       if($data){

        return $data;

       }

       else{

        return false;

       }

    }


    public function getAddressList($user_id){

       $this->db->select('*');

       $this->db->from('delivery');

       $this->db->where('user_id', $user_id);

       $query = $this->db->get();

       if ($query->num_rows() == 1)
       {
          return $query->result_array(); 
       }
        elseif ($query->num_rows() > 1)
        {
            return $query->result_array(); 
        }

       else{

        return false;

       }

    }


    public function deleteAddress($delivery_id,$user_id){
      //echo $delivery_id.'<br/>'.$user_id;die;
      $this->db->select("*");    

      $this->db->from('delivery');

      $this->db->where('delivery_id',$delivery_id);

      $this->db->where('user_id',$user_id);

      $data = $this->db->get()->row();

      if($data){
          //die("ASdasd")
          $this->db->where('delivery_id', $delivery_id);

          $this->db->where('user_id',$user_id);

          $this->db->delete('delivery');

          return true;

      }else{
        return false;
      }
    }


    public function deleteUser($user_id){
      $this->db->select("*");    
      $this->db->from('registers');
      $this->db->where('user_id',$user_id);
      $data = $this->db->get()->row();
      if($data){
          $this->db->where('user_id', $user_id);
          $this->db->delete('registers');
          return true;
      }
      else{
          return false;
      }
    }

    public function outlets(){

      $this->db->select("outlets_id,pickup_outlets");    

      $this->db->from('pickupOutlets');

      $data = $this->db->get()->result_array();

      if($data)

      {

          return $data;

      }

      else

      {

        return false;

      }

    }


    public function checkout($data){
      $this->db->insert('sale',$data);
      return $this->db->insert_id();
    }

    public function insertOrderData($dataItems){
      $this->db->insert('sale_items',$dataItems);
      return $this->db->insert_id();
    }


}
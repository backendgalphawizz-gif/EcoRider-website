<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class NotificationApiModel extends CI_Model {

    public function __construct() {

        parent::__construct();

        // Load the database library

        $this->load->database();

        // $this->userTbl = 'registers';

    }

    public function addNotification($data){

        $this->db->insert('notification_list',$data);

        return $this->db->insert_id();

    }

    public function addRating($reviewData){

        $this->db->insert('product_rating',$reviewData);

        return $this->db->insert_id();

    }

 public function product_rating($products_id){
      $this->db->select("product_rating.*,registers.user_fullname,registers.user_image");
      $this->db->from('product_rating');
       $this->db->join('registers','registers.user_id=product_rating.user_id');
      $this->db->where('products_id',$products_id);
      $productdata = $this->db->get()->result();

      return $productdata;
    }


     public function all_rating($products_id){
      $this->db->select("count(id) AS reviews");
      $this->db->from('product_rating');
       //$this->db->join('registers','registers.user_id=product_rating.user_id');
      $this->db->where('products_id',$products_id);
      $productdata = $this->db->get()->result();

      return $productdata;
    }

     public function addShopRating($reviewData){

        $this->db->insert('shop_rating',$reviewData);

        return $this->db->insert_id();

    }


    public function getUser($store_id){
      $this->db->select("*");
      $this->db->from('users');
      $this->db->where('user_id',$store_id);
      $userdata = $this->db->get()->row();

      return $userdata;
    }

    public function getNotificationList1($user_id){
      $this->db->select("*");
      $this->db->from('notification_list');
      $this->db->where('user_id',$user_id);
      $notificationdata = $this->db->get()->result_array();

      
      foreach ($notificationdata as $key) {
        if($notificationdata > 0){
           $ct = count($notificationdata);
        }

          $data[] = array('id'=>$key['id'],'user_id'=>$key['user_id'],'notification'=>$key['notification'],'invoice_id'=>$key['invoice_id'],'device_id'=>$key['device_id'],'created_date'=>$key['created_date'],'status'=>$key['status']);
          
      }


      return $res = array('count'=>$ct,'data'=>$data);
    }
    public function getNotificationList($user_id){
      $this->db->select("*");
      // $this->db->from('notification_list');
      $this->db->from('notification');
      $this->db->where('user_id',$user_id);
      $notificationdata = $this->db->get()->result_array();
      if($notificationdata){
        return $notificationdata;
      }

      else{
        return false;
      }
     
    }

    public function reviewListing($user_id,$product_id){
      $this->db->select("*");
      $this->db->from('rating');
      $this->db->where('user_id',$user_id);
      $this->db->where('product_id',$product_id);
      $userdata = $this->db->get()->result();

      if($userdata){
        return $userdata;
      }

      else{
        return false;
      }
      
    }

    
   public function get_review_data($where)
   {
    $this->db->select('*');
    $this->db->from('product_rating');
    $this->db->where($where);
    $query = $this->db->get();
    return $query->row();

   }



    public function update($table,$data,$where_data){
    $this->db->where($where_data);
    $insertData=$this->db->update($table,$data);
    if($insertData){
      return TRUE;
    }else{
      return FALSE;
    }
  }

  public function selectPreviousNotification($table,$wheredata,$order=""){

      date_default_timezone_set('Asia/Calcutta');
      $date_time = date('Y-m-d');


       $this->db->select('*');
       $this->db->order_by($order);
       $this->db->from($table);
       $this->db->where($wheredata);
       $this->db->where('date' >= $date_time);
       //$this->db->where("(date_time >= " .$date_time . ")");
       $query = $this->db->get();
       return $query->result_array();
  }



  public function all_login($email){
    $this->db->select('*');
    $this->db->from('registers');
    $this->db->where('user_email',$email);
    $user_data = $this->db->get()->result();

    return $user_data;
  }


}

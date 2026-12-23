<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class User extends CI_Model
{

  public function __construct()
  {
    parent::__construct();

    // Load the database library
    $this->load->database();

    $this->userTbl = 'userdetails';
    $this->userTbl1 = 'driver_details';
  }


  public function selectdata($table, $wheredata, $order = "")
  {
    $this->db->select('*');
    $this->db->order_by($order);
    $this->db->from($table);
    $this->db->where($wheredata);
    $query = $this->db->get();
    return $query->result_array();
  }

  public function orderDeliveryDetails($sale_id = '', $user_id = '')
  {
    $this->db->select('sale.*,sale_items.*,products.product_name,products.discount_price');
    $this->db->from('sale_items');
    $this->db->join('sale', 'sale.sale_id = sale_items.sale_id');
    $this->db->join('products', 'products.product_id = sale_items.product_id');
    $this->db->where('sale_items.sale_id', $sale_id);
    $this->db->where('sale.delivery_boy_id', $user_id);

    $or_details = $this->db->get()->result_array();
    //print_r($this->db->last_query());die();
    if ($or_details) {
      return $or_details;
    } else {
      return false;
    }
  }
  public function deliverBoyOrderHistory($delivery_boy_id = '')
  {

    $orderstatus = $this->db->query('SELECT * FROM `sale` WHERE `status` In("2","3") AND `delivery_boy_id` = "' . $delivery_boy_id . '" Order by sale_id DESC')->result();
    return  $orderstatus;
  }

  public function orderDetailsSum($sale_id)
  {
    $this->db->select('sum(sale.total_amount) as total_amount');
    $this->db->from('sale');
    $this->db->where('sale.sale_id', $sale_id);
    $this->db->join('sale_items', 'sale_items.sale_id = sale.sale_id');
    //$this->db->where('delivery_boy_id',$user_id);

    $or_details = $this->db->get()->result();
    //print_r($this->db->last_query());die();
    if ($or_details) {
      return $or_details;
    } else {
      return false;
    }
  }

  public function customerData($cus_id = '', $sale_id = '')
  {
    $this->db->select('registers.user_phone,registers.user_fullname,sale.status,sale.phone_no');
    $this->db->from('registers');
    $this->db->join('sale', 'sale.user_id = registers.user_id');
    $this->db->where('sale.sale_id', $sale_id);
    $this->db->where('registers.user_id', $cus_id);

    $cus_data = $this->db->get()->row();
    if ($cus_data) {
      return $cus_data;
    } else {
      return false;
    }
  }

  public function delivery_view($user_id = '')
  {
    $this->db->select('*');
    $this->db->from('registers');
    $this->db->where('user_id', $user_id);
    $data = $this->db->get()->row();
    return $data;
  }


  public function get_profile($user_id = '')
  {
    $this->db->select('*');
    $this->db->from('userdetails');
    $this->db->where('id', $user_id);
    $data = $this->db->get()->row();
    return $data;
  }


  public function get_setting()
  {
    $this->db->select('user_number,driver_number,ride_cancellation_time,email');
    $this->db->from('settings');
    $data = $this->db->get()->row();
    return $data;
  }

  public function get_details($user_id = '')
  {
    $this->db->select('*');
    $this->db->from('driver_details');
    $this->db->where('id', $user_id);
    $data = $this->db->get()->row();
    return $data;
  }

  public function get_AllData($table)
  {
    $this->db->select('*');
    $this->db->from($table);
    // $data = $this->db->where('status', 1)->get()->result_array();
    $data = $this->db->get()->result_array();
    return $data;
  }


  public function get_cabs()
  {
    $this->db->select('*');
    $this->db->from('car_categories');
    $data = $this->db->get()->result();
    return $data;
  }



  public function get_model($car_type_id)
  {
    $this->db->select('*');
    $this->db->from('car_model');
    $this->db->where('car_type_id', $car_type_id);
    $data = $this->db->get()->result();
    return $data;
  }
  /*
     * Get rows from the users table
     */
  function getRows($con)
  {
    $this->db->select("*");
    $this->db->from('registers');
    $this->db->where('user_email', $con['user_email']);
    $this->db->where('user_password', $con['user_password']);
    $data1 = $this->db->get()->row_array();

    if (!empty($data1)) {

      return $data1;
    } else {

      return false;
    }
  }


  function checkEmail($con, $user_id = '')
  {
    $this->db->select("*");
    $this->db->from('driver_details');
    $this->db->where('email', $con['email']);
    if (!empty($user_id)) {
      $this->db->where('id !=', $user_id);
    }

    $data1 = $this->db->get()->row_array();

    if (!empty($data1)) {

      return $data1;
    } else {

      return false;
    }
  }
  public function checkMobile($con, $user_id = '')
  {
    $this->db->select("*");
    $this->db->from('driver_details');
    $this->db->where('phone', $con['mobile']);
    if (!empty($user_id)) {
      $this->db->where('id !=', $user_id);
    }
    $data1 = $this->db->get()->row_array();
    if (!empty($data1)) {
      return $data1;
    } else {
      return false;
    }
  }
  function checkPhone($con1, $user_id = '')
  {
    $this->db->select("*");
    $this->db->from('userdetails');
    $this->db->where('mobile', $con1['user_phone']);
    if (!empty($user_id)) {
      $this->db->where('id !=', $user_id);
    }
    $data1 = $this->db->get()->row_array();

    if (!empty($data1)) {

      return $data1;
    } else {

      return false;
    }
  }

  function checkPhone_driver($con1, $user_id = '')
  {
    $this->db->select("*");
    $this->db->from('driver_details');
    if (!empty($con1['user_phone'])) {
      $this->db->where('phone', $con1['user_phone']);
    }
    if (!empty($user_id)) {
      $this->db->where('id !=', $user_id);
    }
    if (!empty($con1['email'])) {
      $this->db->where('email', $con1['email']);
    }
    $data1 = $this->db->get()->row_array();

    if (!empty($data1)) {

      return $data1;
    } else {

      return false;
    }
  }


  public function updateFirebase($user_id, $firebaseToken)
  {
    $this->db->where('user_id', $user_id);
    $query = $this->db->update('registers', array('firebaseToken' => $firebaseToken));

    if ($query) {
      return true;
    } else {
      return false;
    }
  }




  public function checkEmailAvailable($email)
  {
    $this->db->select('*');
    $this->db->from('userdetails');
    $this->db->where('email', $email);
    $data = $this->db->get()->result();
    $count = count($data);

    if ($count > 0) {
      return true;
    } else {
      return false;
    }
  }

  /*
     * Insert user data
     */
  public function insert($data)
  {
    //add created and modified date if not exists
    if (!array_key_exists("created", $data)) {
      $data['created'] = date("Y-m-d H:i:s");
    }
    if (!array_key_exists("modified", $data)) {
      $data['modified'] = date("Y-m-d H:i:s");
    }

    //insert user data to users table
    $insert = $this->db->insert($this->userTbl, $data);

    //return the status
    return $insert ? $this->db->insert_id() : false;
  }



  public function insert1($data)
  {
    //add created and modified date if not exists


    //insert user data to users table
    $insert = $this->db->insert($this->userTbl1, $data);

    //return the status
    return $insert ? $this->db->insert_id() : false;
  }

  /*
     * Update user data
     */
  public function update($data, $id)
  {
    //add modified date if not exists
    if (!array_key_exists('modified', $data)) {
      $data['modified'] = date("Y-m-d H:i:s");
    }

    //update user data in users table
    $update = $this->db->update($this->userTbl, $data, array('id' => $id));

    //return the status
    return $update ? true : false;
  }

  /*
     * Delete user data
     */
  public function delete($id)
  {
    //update user from users table
    $delete = $this->db->delete('users', array('id' => $id));
    //return the status
    return $delete ? true : false;
  }

  //change password

  public function changePassword($data)
  {
    // if($user_type == 1){
    //   $table = 'Doctors';
    // }
    // else {
    //   $table = 'Patients';
    // }
    //print_r($data);
    $this->db->select('user_id,user_password');
    $this->db->from('registers');
    $this->db->where('user_id', $data['user_id']);
    $this->db->where('user_password', $data['user_password']);
    $count = count($data);

    if ($count < 0) {
      return false;
    } else {
      //$this->db->where('user_id',$data['user_id']);
      $this->db->update('registers', array('user_password' => $data['user_cpassword']));
      return true;
    }
  }


  //editProfile

  public function getUserImage($user_id)
  {
    $this->db->select("user_image");
    $this->db->from('registers');
    $this->db->where('user_id', $user_id);
    $this->db->get()->result();
  }


  public function updateDoctorProfile($data, $user_id)
  {
    $this->db->where('user_id', $user_id);
    $this->db->update('registers', $data);
    return true;
  }

  public function farmerList()
  {
    $this->db->select("user_id,user_name");
    $this->db->from('users');
    $data = $this->db->get()->result();

    if ($data) {
      return $data;
    } else {
      return false;
    }
  }

  public function updateProfile($table, $data, $where_data)
  {
    $this->db->where($where_data);
    $insertData = $this->db->update($table, $data);
    if ($insertData) {
      return TRUE;
    } else {
      return FALSE;
    }
  }

  public function singleRowdata($where_data, $table)
  {
    $this->db->where($where_data);
    $query = $this->db->get($table);
    return $query->row();
  }

  public function insertData($data, $table)
  {
    $this->db->set($data);
    $insertData = $this->db->insert($table);
    if ($insertData) {
      return $this->db->insert_id();;
    } else {
      return FALSE;
    }
  }

  public function checkotp($otp, $user_id)
  {
    $this->db->select('*');
    $this->db->from('userdetails');
    $this->db->where('otp', $otp);
    $this->db->where('id', $user_id);
    $data = $this->db->get()->result();
    $count = count($data);

    if ($count > 0) {
      return true;
    } else {
      return false;
    }
  }


  public function checkotp_new($otp, $mobile)
  {
    $this->db->select('*');
    $this->db->from('userdetails');
    $this->db->where('otp', $otp);
    $this->db->where('mobile', $mobile);
    $data = $this->db->get()->result();
    $count = count($data);

    if ($count > 0) {
      return true;
    } else {
      return false;
    }
  }




  public function checkotp2($otp, $user_id)
  {
    $this->db->select('*');
    $this->db->from('driver_details');
    $this->db->where('otp', $otp);
    $this->db->where('is_verified', 1);
    $this->db->where('id', $user_id);
    $data = $this->db->get()->result();
    $count = count($data);

    if ($count > 0) {
      return true;
    } else {
      return false;
    }
  }


  public function checkotp1($mobile)
  {
    $this->db->select('*');

    $this->db->from('userdetails');
    $this->db->where('mobile', $mobile);


    $query = $this->db->get();

    $result = $query->row_array();



    return $result;
  }
  public function updateData($table, $data, $where_data)
  {
    $this->db->where($where_data);
    $insertData = $this->db->update($table, $data);
    if ($insertData) {
      return TRUE;
    } else {
      return FALSE;
    }
  }
  function getRowsLogin($params = array())
  {
    $this->db->select('*');
    $this->db->from($this->userTbl);

    //fetch data by conditions
    if (array_key_exists("conditions", $params)) {
      foreach ($params['conditions'] as $key => $value) {
        $this->db->where($key, $value);
      }
    }

    if (array_key_exists("id", $params)) {
      $this->db->where('id', $params['id']);
      $query = $this->db->get();
      $result = $query->row_array();
    } else {
      //set start and limit
      if (array_key_exists("start", $params) && array_key_exists("limit", $params)) {
        $this->db->limit($params['limit'], $params['start']);
      } elseif (!array_key_exists("start", $params) && array_key_exists("limit", $params)) {
        $this->db->limit($params['limit']);
      }

      if (array_key_exists("returnType", $params) && $params['returnType'] == 'count') {
        $result = $this->db->count_all_results();
      } elseif (array_key_exists("returnType", $params) && $params['returnType'] == 'single') {
        $query = $this->db->get();
        $result = ($query->num_rows() > 0) ? $query->row_array() : false;
      } else {
        $query = $this->db->get();
        $result = ($query->num_rows() > 0) ? $query->result_array() : false;
      }
    }

    //return fetched data
    return $result;
  }

  public function updateFirebaseForCustomer($user_id, $firebaseToken, $otp)
  {
    $this->db->where('id', $user_id);
    $query = $this->db->update('userdetails', array('user_gcm_code' => $firebaseToken, 'otp' => $otp));

    if ($query) {
      return true;
    } else {
      return false;
    }
  }

  public function AllNotificationsWithdriver($driver_id)
  {
    // $this->db->select("n.*,b.area,c.name as city_name,b.amount,b.departure_date,b.return_date,ud.email as user_email,ud.username,b.pickup_date,b.pickup_time,b.pickup_address,b.drop_address,");
    $this->db->select("b.*,n.*,b.area,b.amount,b.departure_date,b.return_date,ud.mobile,ud.email as user_email,ud.username,ud.user_image,b.pickup_date,b.pickup_time,b.pickup_address,b.drop_address,b.in_out_city,b.one_tow_way,b.booking_times,b.booking_types,b.reporting_time,b.latitude,b.longitude");
    $this->db->from("notification_message as n");
    $this->db->join("bookingdetails as b", "b.id = n.booking_id", "left");
    // $this->db->join("city as c","b.pickup_address = c.id","left");
    $this->db->join("userdetails as ud", "b.user_id = ud.id", "left");
    $this->db->where('n.driver_id', $driver_id);
    $this->db->where('n.noti_id', 0);
    $this->db->order_by('n.id', 'DESC');
    $result = $this->db->get();
    return $result->result_array();
  }

  public function get_color()
  {
    $this->db->select("*");
    $this->db->from('colors');

    $this->db->get()->result();
  }

  function get_login($params = array())
  {
    $this->db->select('*');
    $this->db->from($this->userTbl1);

    //fetch data by conditions
    if (array_key_exists("conditions", $params)) {
      foreach ($params['conditions'] as $key => $value) {
        $this->db->where($key, $value);
      }
    }

    if (array_key_exists("id", $params)) {
      $this->db->where('id', $params['id']);
      $query = $this->db->get();
      $result = $query->row_array();
    } else {
      //set start and limit
      if (array_key_exists("start", $params) && array_key_exists("limit", $params)) {
        $this->db->limit($params['limit'], $params['start']);
      } elseif (!array_key_exists("start", $params) && array_key_exists("limit", $params)) {
        $this->db->limit($params['limit']);
      }

      if (array_key_exists("returnType", $params) && $params['returnType'] == 'count') {
        $result = $this->db->count_all_results();
      } elseif (array_key_exists("returnType", $params) && $params['returnType'] == 'single') {
        $query = $this->db->get();
        $result = ($query->num_rows() > 0) ? $query->row_array() : false;
      } else {
        $query = $this->db->get();
        $result = ($query->num_rows() > 0) ? $query->result_array() : false;
      }
    }

    //return fetched data
    return $result;
  }


  public function newcheckEmailAvailable($user_email)
  {
    $this->db->select("user_email");
    $this->db->from('registers');
    $this->db->where('user_email', $user_email);
    $this->db->get()->result();
  }

  public function get_profile_driver($user_id = '')
  {

    $this->db->select('*');
    $this->db->from('driver_details');
    $this->db->join('car_categories', 'driver_details.car_type = car_categories.id', 'Left');

    $this->db->where('driver_details.id', $user_id);
    $data = $this->db->get()->row();
    return $data;
  }


  public function updateProfile1($data, $user_id)
  {
    $this->db->where('id', $user_id);
    $this->db->update('driver_details', $data);
    return true;
  }

  public function getamount($user_id)
  {
    $this->db->select('wallet_amount');
    $this->db->from('driver_details');
    $this->db->where('id', $user_id);
    $query = $this->db->get();
    //print_r($this->db->last_query()); 
    return $query->result();
  }

  public function updateWalletAmount($post_data, $user_id, $updated_amount)
  {
    $this->db->where('id', $user_id);
    if ($this->db->update('userdetails', ['wallet_amount' => $updated_amount])) {
      $this->db->insert('user_wallet_transactions', $post_data);
      return true;
    }
    return false;
  }

  public function getUserWallet($user_id)
  {
    $this->db->select('wallet_amount');
    $this->db->from('userdetails');
    $this->db->where('id', $user_id);
    $query = $this->db->get();
    return $query->row_array();
  }

  public function getWalletTransactions($user_id)
  {
      $this->db->select('*');
      $this->db->from('user_wallet_transactions');
      $this->db->where('user_id', $user_id);
      $this->db->order_by('id', 'desc');

      $result = $this->db->get()->result_array();

      foreach ($result as &$row) {
          if (!empty($row['transaction_id'])) {
              $row['transaction_id'] = str_replace('_', ' ', $row['transaction_id']);
          }
      }

      return $result;
  }


  public function checkUserlogin($email = '', $password = '')
  {
    $this->db->select('*');
    $this->db->from('userdetails');
    $this->db->where('email', $email);
    // if($password != ''){
    // $this->db->where('password', md5($password));
    // }
    $query = $this->db->get();
    return $query->row_array();
  }


  // public function UserBookingList($user_id){

  //     $this->db->select('b.uneaque_id as booking_id,b.area,c.name as city_name,car.car_model,b.booking_types,b.booking_times as booking_time,b.amount');
  //     $this->db->select("CASE WHEN b.taxi_type = 1 THEN 'manually' WHEN b.taxi_type = 2 THEN 'automatic' ELSE 'null' END AS vehicle_type", FALSE);
  //     $this->db->select('d.user_name,b.status');
  //     $this->db->from('bookingdetails as b');
  //     $this->db->join('car_model as car', 'car.id = b.taxi_modal','left');
  //     $this->db->join('city as c','c.id = b.pickup_address','left');
  //     $this->db->join('driver_details as d','d.id = b.driver_id','left');
  //     $this->db->where('b.user_id', $user_id);
  //     // $this->db->where("b.status","Accepted");
  //     $this->db->order_by('b.id','desc');
  //     $query = $this->db->get();
  //     return $query->result_array();
  // }

  // public function UserBookingList($user_id)
  // {

  //   $this->db->select('b.uneaque_id as booking_id,b.area,b.pickup_address,b.drop_address,b.in_out_city,b.one_tow_way,b.pickup_date,b.pickup_time,car.car_model,b.booking_types,b.booking_times as booking_time,b.driver_amount,b.platfarm_charge,b.gst_charge,b.amount,b.reporting_time');
  //   $this->db->select("CASE WHEN b.taxi_type = 1 THEN 'manually' WHEN b.taxi_type = 2 THEN 'automatic' ELSE 'null' END AS vehicle_type", FALSE);
  //   $this->db->select('d.user_name,b.status');
  //   $this->db->from('bookingdetails as b');
  //   $this->db->join('car_model as car', 'car.id = b.taxi_modal', 'left');
  //   // $this->db->join('city as c','c.id = ','left');
  //   $this->db->join('driver_details as d', 'd.id = b.driver_id', 'left');
  //   $this->db->where('b.user_id', $user_id);
  //   // $this->db->where("b.status","Accepted");
  //   $this->db->order_by('b.id', 'desc');
  //   $query = $this->db->get();
  //   return $query->result_array();
  // }

  // public function UserBookingList($user_id)
  // {
  //   $today = date('Y-m-d');

  //   // Common SELECT part
  //   $this->db->select('b.*,b.uneaque_id as booking_id, b.area, b.pickup_address,d.longitude as driver_long,d.latitude as driver_lat, b.drop_address,t.type as trip_type, t.image as trip_image, b.pickup_date, b.pickup_time, car.car_model,car.car_image, b.booking_types, b.booking_times as booking_time, b.driver_amount, b.platfarm_charge, b.gst_charge, b.amount, b.reporting_time');
  //   // $this->db->select("CASE WHEN b.taxi_type = 1 THEN 'manually' WHEN b.taxi_type = 2 THEN 'automatic' ELSE 'null' END AS vehicle_type", FALSE);
  //   $this->db->select('d.user_name as driver_name,d.phone as driver_number,d.user_image as driver_image,AVG(dr.rating) as driver_rating,dr.comment as driver_comment, b.status');
  //   $this->db->from('bookingdetails as b');
  //   $this->db->join('car_model as car', 'car.id = b.vehicle_id', 'left');
  //   $this->db->join('trip_types as t', 't.id = b.trip_id', 'left');
  //   $this->db->join('driver_review as dr', 'dr.driver_id = b.driver_id', 'left');
  //   $this->db->join('driver_details as d', 'd.id = b.driver_id', 'left');
  //   $this->db->where('b.user_id', $user_id);
  //   $this->db->where('b.pickup_date >=', $today);
  //   $this->db->group_by('b.uneaque_id');
  //   $this->db->order_by('b.uneaque_id', 'desc');
  //   $upcoming = $this->db->get()->result_array();

  //   // Rebuild query for past bookings
  //   $this->db->select('b.*,b.uneaque_id as booking_id, b.area, b.pickup_address,d.longitude as driver_long,d.latitude as driver_lat, t.type as trip_type, t.image as trip_image, b.drop_address, b.pickup_date, b.pickup_time, car.car_model,car.car_image, b.booking_types, b.booking_times as booking_time, b.driver_amount, b.platfarm_charge, b.gst_charge, b.amount, b.reporting_time');
  //   // $this->db->select("CASE WHEN b.taxi_type = 1 THEN 'manually' WHEN b.taxi_type = 2 THEN 'automatic' ELSE 'null' END AS vehicle_type", FALSE);
  //   $this->db->select('d.user_name as driver_name,d.phone as driver_number,d.user_image as driver_image,AVG(dr.rating) as driver_rating,dr.comment as driver_comment, b.status');
  //   $this->db->from('bookingdetails as b');
  //   $this->db->join('car_model as car', 'car.id = b.vehicle_id', 'left');
  //   $this->db->join('trip_types as t', 't.id = b.trip_id', 'left');
  //   $this->db->join('driver_review as dr', 'dr.driver_id = b.driver_id', 'left');
  //   $this->db->join('driver_details as d', 'd.id = b.driver_id', 'left');
  //   $this->db->where('b.user_id', $user_id);
  //   $this->db->where('b.pickup_date <', $today);
  //   $this->db->group_by('b.uneaque_id');
  //   $this->db->order_by('b.uneaque_id', 'desc');
  //   $past = $this->db->get()->result_array();

  //   return [
  //     'upcomingbooking' => $upcoming,
  //     'pastbooking' => $past
  //   ];
  // }

  public function UserBookingList($user_id)
  {
    $today = date('Y-m-d');

    // Common SELECT part for upcoming bookings
    $this->db->select('b.*, b.uneaque_id as booking_id, b.area, b.pickup_address, d.longitude as driver_long, d.latitude as driver_lat, b.drop_address, t.type as trip_type, t.image as trip_image, b.pickup_date, b.pickup_time, car.car_model, car.car_image, b.booking_types, b.booking_times as booking_time, b.driver_amount, b.platfarm_charge, b.gst_charge, b.amount, b.reporting_time');
    $this->db->select('d.user_name as driver_name, d.phone as driver_number, d.user_image as driver_image, b.status');

    // Get rating and comment for THIS SPECIFIC booking
    $this->db->select('dr.rating as driver_rating, dr.comment as driver_comment');

    // Get driver's overall average rating (optional)
    $this->db->select('(SELECT AVG(rating) FROM driver_review WHERE driver_id = b.driver_id) as driver_overall_rating');

    $this->db->from('bookingdetails as b');
    $this->db->join('car_model as car', 'car.id = b.vehicle_id', 'left');
    $this->db->join('trip_types as t', 't.id = b.trip_id', 'left');
    $this->db->join('driver_details as d', 'd.id = b.driver_id', 'left');
    $this->db->join('driver_review as dr', 'dr.booking_id = b.uneaque_id AND dr.driver_id = b.driver_id', 'left');
    $this->db->where('b.user_id', $user_id);
    $this->db->where('b.pickup_date >=', $today);
    $this->db->group_by('b.uneaque_id');
    $this->db->order_by('b.uneaque_id', 'desc');
    $upcoming = $this->db->get()->result_array();

    // Rebuild query for past bookings
    $this->db->select('b.*, b.uneaque_id as booking_id, b.area, b.pickup_address, d.longitude as driver_long, d.latitude as driver_lat, t.type as trip_type, t.image as trip_image, b.drop_address, b.pickup_date, b.pickup_time, car.car_model, car.car_image, b.booking_types, b.booking_times as booking_time, b.driver_amount, b.platfarm_charge, b.gst_charge, b.amount, b.reporting_time');
    $this->db->select('d.user_name as driver_name, d.phone as driver_number, d.user_image as driver_image, b.status');

    // Get rating and comment for THIS SPECIFIC booking
    $this->db->select('dr.rating as driver_rating, dr.comment as driver_comment');

    // Get driver's overall average rating (optional)
    $this->db->select('(SELECT AVG(rating) FROM driver_review WHERE driver_id = b.driver_id) as driver_overall_rating');

    $this->db->from('bookingdetails as b');
    $this->db->join('car_model as car', 'car.id = b.vehicle_id', 'left');
    $this->db->join('trip_types as t', 't.id = b.trip_id', 'left');
    $this->db->join('driver_details as d', 'd.id = b.driver_id', 'left');
    $this->db->join('driver_review as dr', 'dr.booking_id = b.uneaque_id AND dr.driver_id = b.driver_id', 'left');
    $this->db->where('b.user_id', $user_id);
    $this->db->where('b.pickup_date <', $today);
    $this->db->group_by('b.uneaque_id');
    $this->db->order_by('b.uneaque_id', 'desc');
    $past = $this->db->get()->result_array();

    return [
      'upcomingbooking' => $upcoming,
      'pastbooking' => $past
    ];
  }
  public function UserBookingList1($user_id)
  {
    // $this->db->select('d.*');

    $this->db->select('d.user_name,d.phone,d.email,d.user_image,d.car_no,d.license_no,d.gender,b.reporting_time,no.assigned_by,b.latitude,b.longitude,b.driver_id');
    $this->db->select('b.status,b.uneaque_id as booking_id,b.area,c.name as city_name,car.car_model,b.booking_types,b.booking_times as booking_time,b.driver_amount,b.platfarm_charge,b.gst_charge,b.amount,b.start_otp,b.booking_otp,b.delivery_type');
    $this->db->select("CASE WHEN b.taxi_type = 1 THEN 'manually' WHEN b.taxi_type = 2 THEN 'automatic' ELSE 'null' END AS vehicle_type", FALSE);

    $this->db->from('bookingdetails as b');
    $this->db->join('car_model as car', 'car.id = b.taxi_modal', 'left');
    $this->db->join('city as c', 'c.id = b.pickup_address', 'left');
    $this->db->join('driver_details as d', 'd.id = b.driver_id', 'left');
    $this->db->join('userdetails as u', 'u.id = b.user_id');
    $this->db->join('notification_message as no', 'no.booking_id = b.id', 'left');
    $this->db->where('b.user_id', $user_id);
    $this->db->where('no.delete_status', 1);
    // $this->db->where("b.status","Completed");
    $this->db->order_by('b.id', 'desc');
    $query = $this->db->get();
    return $query->result_array();
  }

  public function driver_notify_post($booking_id, $latitude, $longitude, $user_id)
  {

    $setting = $this->db->select('*')->from('settings')->get()->row_array();

    $sql = " SELECT *,
      (6371 * ACOS(COS(RADIANS($latitude)) * COS(RADIANS(u.latitude)) * COS(RADIANS(u.longitude) - RADIANS($longitude)) + SIN(RADIANS($latitude)) * SIN(RADIANS(u.latitude)))) AS distance
  FROM
      `driver_details` `u`
  WHERE
      -- `u`.`is_active` = 1
       `u`.`online_ofline` = 1
      -- AND `u`.`reject` = 0
     AND `u`.`is_verified`=1
   HAVING `distance` <= " . $setting['radius'] . "
  ORDER BY
      `u`.`id` DESC;
        ";
    $query = $this->db->query($sql);
    $user_Data = $query->result_array();
    foreach ($user_Data as $user_val) {



      $fcm_ids = $user_val['user_gcm_code']; //$user_val['device_id'];

      $name = $user_val['user_name'];

      $title = 'Ride Request';
      $msg = "Hello $name You Have New Ride Request";
      $fcmMsg = array(
        'title' => $title,
        'body' => $msg,
        "sound" => "test.mp3",

        'android' => array(
          'channelId' => 'high_importance_channel',
          'importance' => 'high',
          'priority' => 'high',
        ),

      );
      $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "user_id" => $user_id, "booking_id" => $booking_id, 'added_notify_date' => date("Y-m-d H:i:s"), "read_unread"  => "0", 'delete_status'  => "0", "noti_id" => "0",);
      $this->db->insert("notification_message", $noti);
      // print_r($this->db->last_query());die;
      $this->send_notification($fcmMsg, $fcm_ids, $booking_id);
    }
    return true;
  }


  public function send_notification($fcmMsg, $registrationIDs_chunks, $data_book = '')
  {
    $fcmFields = [];
    //$registrationIDs_chunks1= json_encode($registrationIDs_chunks);
    //print_r($registrationIDs_chunks);

    // 01-05-2026 rahul
    // $registrationIDs[] = $registrationIDs_chunks;
    $registrationIDs = is_array($registrationIDs_chunks)
        ? $registrationIDs_chunks
        : [$registrationIDs_chunks];

    // $fcmFields = array(
    //   'registration_ids' => $registrationIDs, // expects an array of ids
    //   'priority' => 'high',
    //   'notification' => $fcmMsg,
    //   // 'data' => $data_book,
    //   //   'data' => $fcmMsg,
    // );
    $fcmFields = [
        'registration_ids' => $registrationIDs,
        'priority' => 'high',
        'notification' => $fcmMsg,
        'data' => [
            'type' => 'ride_request',
            'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
        ],
    ];

    $server_key = "YOUR_FCM_SERVER_KEY";
    $headers = array(
      'Authorization: key=' . $server_key,
      'Content-Type: application/json',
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

    return $fcmFields;
  }

  public function is_user_registered($mobile)
  {
    $this->db->where('mobile', $mobile);
    $query = $this->db->get('userdetails');

    return $query->num_rows() > 0;
  }






  //   function send_notification($fcmMsg, $registrationIDs_chunks, $data_book) {
  //     $ci     = & get_instance();
  //     $url = 'https://fcm.googleapis.com/fcm/send';
  //     $server_key = "YOUR_FCM_SERVER_KEY";

  //     $fcmFields = [];
  //     $registrationIDs[] = $registrationIDs_chunks;

  //     $fcmFields = array(
  //         'registration_ids' => $registrationIDs,  // expects an array of ids
  //         'priority' => 'high',
  //         'notification' => $fcmMsg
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
  //     print_r($result);
  //     curl_close($ch);
  //     return $result;
  // }

}

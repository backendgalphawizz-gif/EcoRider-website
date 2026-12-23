<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . 'libraries/REST_Controller.php';

class Payment extends REST_Controller
{

    public function __construct()
    {

        parent::__construct();

        $this->load->database();

        $this->load->library('session');

        $this->load->model('dynamic_model');

        $this->load->model('Products_Model');

        $this->load->model('CategoryModel');
    }

    public function Billing_old_post()
    {

        $firstname = $this->post('firstname');

        $lastname = $this->post('lastname');

        $address = $this->post('address');

        $phone = $this->post('phone');

        $zip_code = $this->post('zip_code');

        $city = $this->post('city');

        $state = $this->post('state');

        $email = $this->post('email');

        $shipping = $this->post('shipping');

        $device_id = $this->post('device_id');

        $user_id = $this->post('user_id');

        $check_status = $this->dynamic_model->getdatafromtable('registers', array("user_id" => $user_id, "status" => 1));

        if (empty($check_status)) {

            $this->response([

                'status' => false,

                'message' => 'Your account has been deactivated.PLease contact to administrator',

            ], REST_Controller::HTTP_OK);
        } else {

            $subtotal = $this->post('subtotal');

            $Products = $this->post('products');

            //$Products = json_decode($p, true);

            $updatedata = array();

            $time = time();

            $new_address = $address . ' ' . $city . ' ' . $state;

            $insert_data = array(
                'user_id' => $user_id,
                'delivery_time' => date("h:i:sa"),
                'delivery_address' => $new_address,
                'total_amount' => $subtotal,
                'First_name' => $firstname,
                'Last_name' => $lastname,
                'email' => $email,
                'shipping_charge' => $shipping,
                'zip_code' => $zip_code,
                'order_id' => $time,
                'status' => '1',
                'date' => date("Y-m-d"),
            );

            $this->db->insert('sale', $insert_data);

            $latest_sale_id = $this->db->insert_id();

            foreach ($Products as $data) {

                //get product price

                $product_data = $this->db->get_where('products', array('product_id =' => $data['product_id']))->result_array();

                $product_price = !empty($product_data[0]['price']) ? $product_data[0]['price'] : '0';

                $farmer_id = !empty($product_data[0]['farmer_id']) ? $product_data[0]['farmer_id'] : '0';

                $sale_items = array('sale_id' => $latest_sale_id, 'product_id' => $data['product_id'], 'quantity' => $data['quantity'], 'price' => $product_price, 'vendor_id' => $farmer_id);

                if ($sale_items) {

                    $this->db->insert('sale_items', $sale_items);

                    //also update vendor id in sale

                    $updatedata['restaurant_id'] = $farmer_id;

                    $this->dynamic_model->updateRowWhere('sale', array('sale_id' => $latest_sale_id), $updatedata);
                }
            }

            $this->response([

                'status' => true,

                'message' => 'Order  Successfully.',

                'invoice_id' => $latest_sale_id,

            ], REST_Controller::HTTP_OK);
        }
    }

    /****************Function get_order_request**************************
     * @type            : Function
     * @function name   : get_order_request
     * @description     : get_order_request
     * @param           : null
     * @return          : null
     * ********************************************************** */
    public function get_order_request_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('user_id', 'User Id', 'required', array(
                'required' => $this->lang->line('user_id'),
            ));
            if ($this->form_validation->run() == false) {
                //print_r($this->form_validation->error_array());die;
                $arg['status'] = 0;
                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {
                $time = time();
                $response = array();
                $userid = $this->input->post('user_id');
                // $where = array('delivery_boy_id' => $userid,'is_status' =>1,'status' =>1);
                // $booking_request = $this->dynamic_model->getdatafromtable("sale",$where,"*", "","","sale_id","DESC");
                // if(!empty($booking_request)){

                // $book_data=$booking_request;
                // }else{
                // $where="(is_status =1 AND status=1) AND FIND_IN_SET($userid,req_deliveryboy_ids)";
                // $booking_request = $this->dynamic_model->getdatafromtable("sale",$where,"*", "","","sale_id","DESC");
                // $book_data=$booking_request;
                // }
                //$where="(is_status =1 AND status=1) AND FIND_IN_SET($userid,req_deliveryboy_ids)  OR delivery_boy_id =$userid AND (is_status =1 AND status=1) ";
                $where = "( FIND_IN_SET($userid,req_deliveryboy_ids)  OR delivery_boy_id =$userid) AND is_status In('1','2') AND status IN('1','2','4','3')";
                $booking_request = $this->dynamic_model->getdatafromtable("sale", $where, "*", "", "", "sale_id", "DESC");
                $book_data = $booking_request;

                //print_r($book_data);die;
                if (!empty($book_data)) {
                    foreach ($book_data as $key => $value) {
                        $delivery_boy_id = $value['delivery_boy_id'];
                        $sale_id = $value['sale_id'];
                        $cond = array("driver_id" => $delivery_boy_id, "sale_id" => $sale_id, "user_type" => 0);
                        $cancel_data = $this->dynamic_model->getdatafromtable('driver_cancel_booking', $cond);
                        $sale_id1 = !empty($cancel_data[0]['sale_id']) ? $cancel_data[0]['sale_id'] : '';

                        if ($sale_id !== $sale_id1) {
                            //if($value['status'] !=='4'){
                            $user_id = $value['user_id'];
                            //get user info
                            $user_data = $this->dynamic_model->getdatafromtable('registers', array("user_id" => $user_id));
                            $user_fullname = !empty($user_data[0]['user_fullname']) ? $user_data[0]['user_fullname'] : '';
                            $image = !empty($user_data[0]['user_image']) ? $user_data[0]['user_image'] : '';
                            $bookData['sale_id'] = $value['sale_id'];
                            $bookData['order_id'] = $value['sale_id'];
                            $bookData['invoice_id'] = $value['sale_id'];
                            $bookData['delivery_boy_id'] = $value['delivery_boy_id'];
                            $bookData['user_id'] = $value['user_id'];
                            $bookData['username'] = $user_fullname;
                            $bookData['image'] = $image;
                            $bookData['delivery_time'] = $value['delivery_time_from'];

                            $farmer_data = $this->dynamic_model->getdatafromtable('users', array("user_id" => $value['new_store_id']));
                            $pick_address = !empty($farmer_data[0]['street_address']) ? $farmer_data[0]['street_address'] : '';
                            $pick_latitude = !empty($farmer_data[0]['latitude']) ? $farmer_data[0]['latitude'] : '';
                            $pick_longnitute = !empty($farmer_data[0]['longnitute']) ? $farmer_data[0]['longnitute'] : '';

                            $bookData['pick_address'] = $pick_address;
                            $bookData['pick_latitude'] = $pick_latitude;
                            $bookData['pick_longitude'] = $pick_longnitute;

                            $bookData['delivery_address'] = $value['delivery_address'];
                            $bookData['delivery_latitude'] = $value['delivery_latitude'];
                            $bookData['delivery_longitude'] = $value['delivery_longitude'];
                            // $bookingRequest['distance']=$value['distance'].' Miles';
                            $bookData['total_amount'] = $value['total_amount'];

                            $bookData['status'] = $value['status'];
                            $bookData['is_status'] = $value['is_status'];
                            $bookData['user_type'] = '1';
                            $response[] = $bookData;
                            //}
                        }
                        //print_r($bookData1);die;
                    }
                    if (!empty($response)) {
                        $arg['status'] = 1;
                        $arg['error_code'] = REST_Controller::HTTP_OK;
                        $arg['error_line'] = __LINE__;
                        $arg['message'] = "Record found";
                        $arg['data'] = $response;
                    } else {
                        $arg['status'] = 0;
                        $arg['error_code'] = REST_Controller::HTTP_OK;
                        $arg['error_line'] = __LINE__;
                        $arg['message'] = "Record not found";
                        $arg['data'] = [];
                    }
                } else {
                    $arg['status'] = 0;
                    $arg['error_code'] = REST_Controller::HTTP_OK;
                    $arg['error_line'] = __LINE__;
                    $arg['message'] = "Record not found";
                    $arg['data'] = [];
                }
            }
        }
        $this->response($arg, REST_Controller::HTTP_OK);
    }

    public function accept_order_request_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('user_id', 'User Id', 'required');
            $this->form_validation->set_rules('order_id', 'Order Id', 'required');
            $this->form_validation->set_rules('status', 'Status', 'required');
            if ($this->form_validation->run() == false) {
                $arg['status'] = 0;
                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {

                $time = time();
                $response = array();
                $userid = $this->input->post('user_id');
                $request_id = $this->input->post('order_id');
                $request_type = $this->input->post('status');
                $request_data = $this->dynamic_model->getdatafromtable('sale', array("sale_id" => $request_id));
                //if(!empty($request_data)){

                //if(!empty($requestId)){
                //Send Notification to driver
                if ($request_type == '2') {
                    $data = array(
                        'delivery_boy_id' => $userid,
                        'is_status' => $request_type,
                        'status' => 2,
                        'order_received_time' => date("Y-m-d H:i:s"),
                    );
                    $where = array("sale_id" => $request_id);
                    $requestId = $this->dynamic_model->updateRowWhere("sale", $where, $data);
                    //update in register table
                    $where1 = array("user_id" => $userid);
                    $udata = array('is_avaible' => 1);
                    $this->dynamic_model->updateRowWhere("registers", $where1, $udata);

                    $reciver_notification = 'Your booking request accepted successfully';
                    $notification_type = 3;
                } else {
                    $data = array(
                        'is_status' => 1,
                        'status' => 0,
                        'delivery_boy_id' => 0,
                    );
                    $where = array("sale_id" => $request_id);
                    $requestId = $this->dynamic_model->updateRowWhere("sale", $where, $data);
                    //Insert data in driver_cancel_booking table
                    $insertdata = array('sale_id' => $request_id, 'driver_id' => $userid);
                    $this->dynamic_model->insertdata("driver_cancel_booking", $insertdata);
                    //update in register table
                    $where1 = array("user_id" => $userid);
                    $udata = array('is_avaible' => 0);
                    $this->dynamic_model->updateRowWhere("registers", $where1, $udata);
                    //send notification to admin
                    $date = date("Y-m-d");
                    $datetime = date("Y-m-d H:i:s");
                    $admin_notification = "Driver has been cancel request for Order number $request_id";
                    $notification_data1 = array(
                        'notification' => $admin_notification,
                        'invoice_id' => $request_id,
                        'date' => $datetime,
                    );
                    $this->dynamic_model->insertdata('notification_list', $notification_data1);

                    $reciver_notification = 'Your booking request declined';
                    $notification_type = 4;
                }
                $date = date("Y-m-d");
                $datetime = date("Y-m-d H:i:s");

                $notification_data = array(
                    'user_id' => $request_data[0]['user_id'],
                    'types' => $notification_type,
                    //'types_id'=> $request_id,
                    'notification' => $reciver_notification,
                    'date' => $datetime,
                );
                $this->dynamic_model->insertdata('notification_list', $notification_data);
                $push_notification = push_notification_android($reciver_notification, $notification_type, '', $request_data[0]['user_id']);

                $msg = ($request_type == '2') ? "Order request accept successfully" : "Order request reject successfully";
                $arg['status'] = 1;
                $arg['error_code'] = REST_Controller::HTTP_OK;
                $arg['error_line'] = __LINE__;
                $arg['message'] = $msg;
                $arg['data'] = $response;
            }
        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }
    public function Billing_post()
    {

        //echo "hi";die;
        $paymenttype = $this->post('paymenttype');

        $payment_method = $paymenttype;
        // $payment_status=($paymenttype=='online') ? '1' :'0';
        $payment_status = '1';

        $firstname = $this->post('firstname');

        $phone = $this->post('phone');

        $zip_code = $this->post('zip_code');

        $address = !empty($this->post('address')) ? $this->post('address') : '';

        $city = !empty($this->post('city')) ? $this->post('city') : '';

        $country = !empty($this->post('country')) ? $this->post('country') : '';

        $state = !empty($this->post('state')) ? $this->post('state') : '';

        $email = $this->post('email');

        $user_id = $this->post('user_id');

        $store_id = $this->post('store_id');

        $note = $this->post('note');

        $coupon_discount = $this->post('coupon_discount');

        $coupon_type = $this->post('coupon_type');

        $coupon_id = $this->post('coupon_id');

        //print_r($coupon_id);die;
        /*$table_no =!empty($this->post('table_no')) ? $this->post('table_no') : '0' ;*/

        $total_final_amount = $this->post('total_final_amount');

        $delivery_type = $this->post('delivery_type');

        $shipping = $this->post('shipping');

        // $coupon_id=!empty($coupon_id) ? $coupon_id:'0';
        $shipping = !empty($shipping) ? $shipping : '0';

        $check_status = $this->dynamic_model->getdatafromtable('registers', array("user_id" => $user_id));

        $time = time();

        $updatedata = array();

        $restro_status = 0;

        $restro_id_arr = [];

        $subtotal = $this->post('subtotal');

        $Products = $this->post('products');

        //$Products = json_decode($p, true);

        //get coupon data

        $coupon_data = $this->dynamic_model->getdatafromtable('coupons', array("coupon_id" => $coupon_id));
        /*

        $coupon_id=!empty($coupon_data[0]['coupon_id']) ? $coupon_data[0]['coupon_id']:'0'; */

        $discount_type = !empty($coupon_data[0]['discount_type']) ? $coupon_data[0]['discount_type'] : '0';

        $discount_value = !empty($coupon_data[0]['discount_value']) ? $coupon_data[0]['discount_value'] : '0';

        /*  $updateData=array("is_type"=>2);
        $wh=array("coupon_id"=>$coupon_id);
        $this->dynamic_model->updateRowWhere('coupons',$wh,$updateData);
         */

        //check  coupon used
        $coupondata = $this->dynamic_model->getdatafromtable('coupons', array("coupon_id" => $coupon_id));

        $user_coupon_used = $this->dynamic_model->getdatafromtable('user_coupon_used', array("coupon_id" => $coupon_id, "user_id" => $user_id));

        if (empty($user_coupon_used)) {

            if (!empty($coupondata)) {

                $inserdata = array('user_id' => $user_id, 'coupon_id' => $coupon_id);

                $this->db->insert('user_coupon_used', $inserdata);

                //print_r($this->db->last_query());die;

            }
        }

        /* $Products = $this->dynamic_model->getdatafromtable('products');*/

        foreach ($Products as $value) {
            //print_r($value);die;

            $product_data = $this->db->get_where('products', array('product_id =' => $value['product_id']))->result_array();

            /*  $restro_id_arr[]=!empty($product_data[0]['store_id']) ? $product_data[0]['store_id']:'0'; */
        }

        $condition1 = array('user_status' => '1');

        $check_restro_status = $this->dynamic_model->getWhereInData('users', 'user_id', $restro_id_arr, $condition1);
        //print_r($this->db->last_query());die;

        if (empty($check_restro_status)) {

            $restro_status = 0;
        } else {

            $restro_status = 1;
        }

        // echo $restro_status;die;

        // if($restro_status==0){
        if ($coupon_type == 'Flat') {
            $coupon_discount1 = ltrim($coupon_discount, '£');
        } else {
            $coupon_discount1 = rtrim($coupon_discount, '%');
        }

        $user_data = array('pincode' => $zip_code, 'address' => $address, 'city' => $city, 'country' => $country, 'state' => $state);

        $this->dynamic_model->updateRowWhere('registers', array('user_id' => $user_id), $user_data);

        //print_r($this->db->last_query());die;
        $new_address = $address . ' , ' . $city . ' , ' . $state;

        $insert_data = array(
            'user_id' => $user_id,
            'restaurant_id' => $store_id,
            'delivery_time' => date("h:i:sa"),
            'delivery_address' => $new_address,

            'total_amount' => $subtotal,
            'First_name' => $firstname,
            'phone_no' => $phone,
            'email' => $email,
            'shipping_charge' => $shipping,
            'delivery_type' => $delivery_type,
            'zip_code' => $zip_code,

            'order_id' => $time,
            'payment_status' => $payment_status,
            'date' => date("Y-m-d h:i:sa"),
            'coupon_discount' => $discount_value,
            'coupon_type' => $discount_type,

            'total_final_amount' => $total_final_amount,
            'payment_method' => $payment_method,
            'note' => $note,
            'country' => $country,
            'coupon_discount' => $coupon_discount1,
            'coupon_type' => $coupon_type,
            'coupon_id' => $coupon_id,
        );

        $this->db->insert('sale', $insert_data);

        $latest_sale_id = $this->db->insert_id();
        //print_r($check_status);die;

        // print_r($check_status);die;
        $from_email = "info@alphawizztest.tk";

        $user_email = $check_status[0]['user_email'];

        $user_fullname = $check_status[0]['user_fullname'];

        $user_phone = $check_status[0]['user_phone'];

        $to = $user_email;
        $subject = "New Order ";
        $msg = "New Order";
        // $headers = "From: $from_email" . "\r\n" .
        // "CC: info@dreamshelters.co.in";
        //Load email library

        $txt = '
         <html lang="en-US">

         <head>
             <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
             <title>Appointment Reminder Email Template</title>
             <meta name="description" content="Appointment Reminder Email Template">
         </head>
         <style>
             a:hover {text-decoration: underline !important;}
         </style>

         <body marginheight="0" topmargin="0" marginwidth="0" style="margin: 0px; background-color: #f2f3f8;" leftmargin="0">
             <table cellspacing="0" border="0" cellpadding="0" width="100%" bgcolor="#f2f3f8"
                 style="@import url(https://fonts.googleapis.com/css?family=Rubik:300,400,500,700|Open+Sans:300,400,600,700); font-family: "Open Sans", sans-serif;">
                 <tr>
                     <td>
                         <table style="background-color: #f2f3f8; max-width:670px; margin:0 auto;" width="100%" border="0"
                             align="center" cellpadding="0" cellspacing="0">
                             <tr>
                                 <td style="height:80px;">&nbsp;</td>
                             </tr>
                             <!-- Logo -->
                             <tr>
                                 <td style="text-align:center;">
                                   <a href="https://inhost.co.uk//" title="logo" target="_blank">
                                     <img width="60" src="https://inhost.co.uk//new_theme/assets/img/banner/Haji-Baba-Main-Logo.jpg" title="logo" alt="logo">
                                   </a>
                                 </td>
                             </tr>
                             <tr>
                                 <td style="height:20px;">&nbsp;</td>
                             </tr>
                             <!-- Email Content -->
                             <tr>
                                 <td>
                                     <table width="95%" border="0" align="center" cellpadding="0" cellspacing="0"
                                         style="max-width:670px; background:#fff; border-radius:3px;-webkit-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);-moz-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);box-shadow:0 6px 18px 0 rgba(0,0,0,.06);padding:0 40px;">
                                         <tr>
                                             <td style="height:40px;">&nbsp;</td>
                                         </tr>
                                         <!-- Title -->
                                         <tr>
                                             <td style="padding:0 15px; text-align:center;">
                                                 <h1 style="color:#1e1e2d; font-weight:400; margin:0;font-size:32px;font-family:"Rubik",sans-serif;">Order Successfully</h1>
                                                 <span style="display:inline-block; vertical-align:middle; margin:29px 0 26px; border-bottom:1px solid #cecece;
                                                 width:100px;"></span>
                                             </td>
                                         </tr>
                                         <!-- Details Table -->
                                         <tr>
                                             <td>
                                                 <table cellpadding="0" cellspacing="0"
                                                     style="width: 100%; border: 1px solid #ededed">
                                                     <tbody>
                                                     <tr>
                                                     <td
                                                         style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                         Order Id :</td>
                                                     <td
                                                         style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                        ' . $latest_sale_id . '</td>
                                                 </tr>
                                                         <tr>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                                 User Fullname:</td>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                                ' . $user_fullname . '</td>
                                                         </tr>
                                                         <tr>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                                 User Email:</td>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                                 ' . $user_email . '</td>
                                                         </tr>

                                                         <tr>
                                                         <td
                                                             style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                             User Phone:</td>
                                                         <td
                                                             style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                             ' . $user_phone . '</td>
                                                     </tr>

                                                     </tbody>
                                                 </table>
                                             </td>
                                         </tr>
                                         <tr>
                                             <td style="height:40px;">&nbsp;</td>
                                         </tr>
                                     </table>
                                 </td>
                             </tr>
                             <tr>
                                 <td style="height:20px;">&nbsp;</td>
                             </tr>
                             <tr>
                                 <td style="text-align:center;">
                                         <p style="font-size:14px; color:#455056bd; line-height:18px; margin:0 0 0;">&copy; <strong>https://inhost.co.uk/</strong></p>
                                 </td>
                             </tr>
                         </table>
                     </td>
                 </tr>
             </table>
         </body>

         </html>';
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        // More headers
        $headers .= "From: $from_email" . "\r\n" .
            "CC: info@dreamshelters.co.in";

        if (mail($to, $subject, $txt, $headers)) {

            $this->send_mail1_post($user_email);
        } else {
        }
        // print_r($this->db->last_query());die;

        if ($latest_sale_id) {
            if ($coupon_id == 0) {
            } else {
                $inserdata = array('user_id' => $user_id, 'coupon_id' => $coupon_id);
                $this->db->insert('user_coupon_used', $inserdata);
            }
        }

        foreach ($Products as $data) {

            //get product price

            $product_data = $this->db->get_where('products', array('product_id =' => $data['product_id']))->result_array();

            /// $product_price=!empty($product_data[0]['price']) ? $product_data[0]['price']:'0';

            $farmer_id = !empty($product_data[0]['farmer_id']) ? $product_data[0]['farmer_id'] : '0';

            $sale_items = array('sale_id' => $latest_sale_id, 'product_id' => $data['product_id'], 'quantity' => $data['quantity'], 'price' => $data['price'], 'vendor_id' => $farmer_id, 'variant_id' => $data['variant_id']);

            if ($sale_items) {

                $this->db->insert('sale_items', $sale_items);

                $new_id = $this->db->insert_id();

                $updatedata['restaurant_id'] = $store_id;

                $this->dynamic_model->updateRowWhere('sale', array('sale_id' => $latest_sale_id), $updatedata);
            }

            if ($new_id) {
                $remove_cart = $this->Products_Model->get_user_info();
                if ($remove_cart[0]['user_id']) {
                    $condition = array('user_id' => $remove_cart[0]['user_id']);

                    $this->db->where($condition);

                    $this->db->delete('product_cart');
                }
            }

            $this->db->select('*');
            $this->db->from('registers');
            $this->db->where('user_id', $user_id);
            $user = $this->db->get()->row();
            // print_r($this->db->last_query());die;

            //  print_r($query );die;
            if (!empty($user)) {

                $title = "Order Added Successfully";

                $meassge = "rohit";

                $user_gcm_code = !empty($user->user_gcm_code) ? $user->user_gcm_code : "";

                $this->send_push_notification_post($user_gcm_code, $title, $meassge, $latest_sale_id);
                date_default_timezone_set("Asia/Calcutta"); //India time (GMT+5:30)
                $date = date('d/m/Y H:i:s');
                $d = explode(' ', $date)[0];

                $t = explode(' ', $date)[1];
                $notification_data = array('user_id' => $user_id, 'notification' => $meassge, 'invoice_id' => $latest_sale_id, 'status' => 1, 'date' => $d, 'time' => $t);
                $this->db->insert('notification_list', $notification_data);
            }

            $this->response([

                'status' => true,

                'message' => 'Order Added Successfully.',

                'invoice_id' => $latest_sale_id,

            ], REST_Controller::HTTP_OK);

            // }else{

            //    $this->response([

            //             'status' => FALSE,

            //             'message' => 'Deactivated restaurant'

            //         ], REST_Controller::HTTP_OK);

            // }

            // }

        }
    }

    //  public function NotificationCount_get(){

    //      if(!empty($this->session->userdata('notification_count'))){

    //          $count = $this->session->userdata('notification_count');

    //          $n = $count+1;

    //          $this->session->set_userdata('notification_count',$n);

    //      }

    //     else {

    //         $this->session->set_userdata('notification_count',0);

    //         $n = $this->session->userdata('notification_count');

    //     }

    //      $this->response([

    //                 'status' => TRUE,

    //                 'message' => 'Order Addedd Successfully.',

    //                 'count' =>$this->session->userdata('notification_count')

    //             ], REST_Controller::HTTP_OK);

    //  }

    public function Notification_get()
    {

        //API URL of FCM

        $url = 'https://fcm.googleapis.com/fcm/send';

        $api_key = 'YOUR_FCM_SERVER_KEY';

        $device_id = 'f6XldFlANio:APA91bEi81Npk2yhzkMBo5OnW7bCoskF0DmPsy-AVNKGEwQ6H2O27LEu_i4-4XcBpeAuTLhhaXiVMVn-sU7Z9eO7ek3-SpZ1KlbfIO-gVH0Ws4CBT2I034kRTE1agcGqkCHrvSjGTn0D';

        $fields = array(

            'registration_ids' => array(

                $device_id,

            ),

            'data' => array(

                "message" => 'Hello I am fine',

            ),

        );

        //header includes Content type and api key

        $headers = array(

            'Content-Type:application/json',

            'Authorization:key=' . $api_key,

        );

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);

        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);

        if ($result === false) {

            die('FCM Send Error: ' . curl_error($ch));
        }

        curl_close($ch);

        if (json_decode($result)->success == 1) {

            $this->response([

                'status' => true,

                'message' => 'Notification Send Successfully.',

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => json_decode($result),

            ], REST_Controller::HTTP_BAD_REQUEST);
        }

        return $result;
    }

    public function confirmPayment_post()
    {

        $sale_id = $this->post('invoice_id');

        $user_id = $this->post('user_id');

        $payment_method = $this->post('payment_method');

        $device_id = $this->post('device_id');

        $condition_array = array('sale_id' => $sale_id, 'user_id' => $user_id);

        $update_data = array('is_paid' => 1, 'payment_method' => $payment_method);

        $message = '';

        $this->db->where($condition_array);

        $this->db->update('sale', $update_data);

        // $this->db->affected_rows() > 0

        if (true) {

            $message = 'payment done successfully';

            if (!empty($this->session->userdata('count'))) {

                $count = $this->session->userdata('count');

                $newCount = $count + 1;

                //echo $newCount;

                $this->session->set_userdata('count', $newCount);
            } else {

                $this->session->set_userdata('count', 1);
            }

            $count = $this->session->userdata('count');

            if (!empty($device_id)) {

                $url = 'https://fcm.googleapis.com/fcm/send';

                $api_key = 'YOUR_FCM_SERVER_KEY';

                $fields = array(

                    'registration_ids' => array(

                        $device_id,

                    ),

                    'data' => array(

                        "message" => 'payment successfully done',

                    ),

                );

                $field_object = (object) $fields;

                // print_r(json_encode($field_object));exit;

                //header includes Content type and api key

                $headers = array(

                    'Content-Type:application/json',

                    'Authorization:key=' . $api_key,

                );

                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, $url);

                curl_setopt($ch, CURLOPT_POST, true);

                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($field_object));

                $result = curl_exec($ch);

                if ($result === false) {

                    die('FCM Send Error: ' . curl_error($ch));
                }

                curl_close($ch);

                //  print_r(json_decode($result));exit;

                if (json_decode($result)->success == 1) {

                    date_default_timezone_set("Asia/Calcutta"); //India time (GMT+5:30)

                    $date = date('d/m/Y H:i:s');

                    $d = explode(' ', $date)[0];

                    $t = explode(' ', $date)[1];

                    $notification_data = array('user_id' => $user_id, 'notification' => $message, 'invoice_id' => $sale_id, 'status' => 1, 'device_id' => $device_id, 'date' => $d, 'time' => $t);

                    $this->db->insert('notification_list', $notification_data);

                    $this->response([

                        'status' => true,

                        'message' => 'Payment Done Successfully .',

                    ], REST_Controller::HTTP_OK);
                } else {

                    echo 'api key error';
                }
            } else {

                $this->response([

                    'status' => true,

                    'message' => 'Payment sucessfully done. provide device id for notification',

                ], REST_Controller::HTTP_OK);
            }
        } else {

            $message = 'payment failed';

            $this->response([

                'status' => false,

                'message' => 'Payment already Done .',

            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    public function testing_get()
    {

        echo $this->session->userdata('count');
    }

    public function GetNotificationList_post()
    {

        $user_id = $this->post('user_id');

        $this->db->select('*');

        $this->db->from('notification_list');

        $this->db->where('user_id', $user_id);

        $data = $this->db->get()->result_array();

        if (!empty($data)) {

            $this->response([

                'status' => true,

                'data' => $data,

            ]);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Notification not found',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function GetAllNotification_post()
    {

        $user_id = $this->post('user_id');

        $this->db->select('*');

        $this->db->from('notification_list');

        $where_condition = array('user_id' => $user_id, 'watched' => 0);

        $this->db->where($where_condition);

        $count = count($this->db->get()->result_array());

        $this->session->set_userdata('notification_count', $count);

        $counts = $this->session->userdata('notification_count');

        $this->response([

            'status' => true,

            'count' => $counts,

        ], REST_Controller::HTTP_OK);
    }

    public function clearNotification_post()
    {

        $user_id = $this->post('user_id');

        $update_data = array('watched' => 1);

        $this->db->where('user_id', $user_id);

        $this->db->update('notification_list', $update_data);

        $this->response([

            'status' => true,

            'count' => 0,

        ], REST_Controller::HTTP_OK);
    }

    public function GetMyInvoice_post()
    {

        $invoice_id = $this->post('Invoice_id');

        $this->db->select('*');

        $this->db->from('sale_items');

        $this->db->join('sale', 'sale.sale_id = sale_items.sale_id');

        $this->db->join('products', 'products.product_id = sale_items.product_id');

        $this->db->where('sale_items.sale_id', $invoice_id);

        $data = $this->db->get()->result_array();

        //   echo $this->db->last_query();exit;

        for ($i = 0; $i < count($data); $i++) {

            $array = explode(",", $data[$i]['thumbnails_image']);

            $data[$i]['images'] = $array;
        }

        if (!empty($data)) {

            $this->response([

                'status' => true,

                'message' => 'Your Order.',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Order Not Found.',

            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    public function GetMyAllInvoice_post()
    {

        $id = $this->post('User_id');
        $this->db->select('*');

        $this->db->from('sale_items');

        $this->db->join('sale', 'sale.sale_id = sale_items.sale_id');

        $this->db->join('products', 'products.product_id = sale_items.product_id');

        $this->db->where('sale.user_id', $id);

        $this->db->where('sale.is_paid =', 1);

        $this->db->group_by('sale.sale_id');

        $data = $this->db->get()->result_array();

        //print_r($data);die;

        //echo $this->db->last_query();exit;

        if (!empty($data)) {

            $this->response([

                'status' => true,

                'message' => 'Your Order.',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Order Not Found.',
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    public function getOrderRouteDetails_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            //  $this->form_validation->set_rules('user_id','User Id','required',array(
            //     'required' => $this->lang->line('user_id')
            // ));
            $this->form_validation->set_rules('order_id', 'Order Id', 'required');
            if ($this->form_validation->run() == false) {
                //print_r($this->form_validation->error_array());die;
                $arg['status'] = 0;
                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {

                $time = time();
                $response = array();
                // $user_id = $this->input->post('user_id');
                $order_id = $this->input->post('order_id');
                $where2 = array("sale_id" => $order_id);
                $bookingdata = $this->dynamic_model->getdatafromtable("sale", $where2);
                if (!empty($bookingdata)) {
                    foreach ($bookingdata as $key => $value) {
                        $user_id = $value['user_id'];
                        //get user info
                        $user_data = $this->dynamic_model->getdatafromtable('registers', array("user_id" => $user_id));
                        $user_fullname = !empty($user_data[0]['user_fullname']) ? $user_data[0]['user_fullname'] : '';
                        $image = !empty($user_data[0]['user_image']) ? $user_data[0]['user_image'] : '';
                        $bookData['sale_id'] = $value['sale_id'];
                        $bookData['order_id'] = $value['sale_id'];
                        $bookData['user_id'] = $value['user_id'];
                        $bookData['username'] = $user_fullname;
                        $bookData['image'] = $image;
                        $farmer_data = $this->dynamic_model->getdatafromtable('users', array("user_id" => 1));
                        $pick_address = !empty($farmer_data[0]['street_address']) ? $farmer_data[0]['street_address'] : '';
                        $pick_latitude = !empty($farmer_data[0]['latitude']) ? $farmer_data[0]['latitude'] : '';
                        $pick_longnitute = !empty($farmer_data[0]['longitude']) ? $farmer_data[0]['longitude'] : '';

                        $bookData['pick_address'] = $pick_address;
                        $bookData['pick_latitude'] = $pick_latitude;
                        $bookData['pick_longitude'] = $pick_longnitute;
                        $bookData['delivery_address'] = $value['delivery_address'];
                        /* $bookData['date_time']=$value['on_date'].' '.$value['delivery_time_from'];*/
                        $bookData['delivery_latitude'] = $value['delivery_latitude'];
                        $bookData['delivery_longitude'] = $value['delivery_longitude'];
                        $bookData['total_amount'] = $value['total_amount'];
                        $bookData['delivery_boy_id'] = $value['delivery_boy_id'];
                        $whe = array("user_id" => $value['delivery_boy_id']);
                        $userdata = $this->dynamic_model->getdatafromtable("registers", $whe);

                        $bookData['delivery_boy_name'] = !empty($userdata[0]['user_fullname']) ? $userdata[0]['user_fullname'] : '';
                        $bookData['delivery_boy_image'] = !empty($userdata[0]['user_image']) ? base_url() . '/customer_profiles/' . $userdata[0]['user_image'] : '';
                        $bookData['delivery_boy_mobile'] = !empty($userdata[0]['user_phone']) ? $userdata[0]['user_phone'] : '';
                        $bookData['delivery_boy_latitude'] = !empty($userdata[0]['latitude']) ? $userdata[0]['latitude'] : '';
                        $bookData['delivery_boy_longitude'] = !empty($userdata[0]['longitude']) ? $userdata[0]['longitude'] : '';

                        $bookData['order_received_time'] = !empty($value['order_received_time']) ? $value['order_received_time'] : '';
                        $bookData['food_prepare_time'] = !empty($value['food_prepare_time']) ? $value['food_prepare_time'] : '';
                        $bookData['order_pickup_time'] = !empty($value['order_pickup_time']) ? $value['order_pickup_time'] : '';
                        $bookData['order_delivered_time'] = !empty($value['order_delivered_time']) ? $value['order_delivered_time'] : '';
                        $bookData['order_time_complete'] = !empty($value['order_time_complete']) ? $value['order_time_complete'] : '';

                        $bookData['status'] = $value['status'];
                        $bookData['is_status'] = $value['is_status'];
                        $response = $bookData;
                    }
                    $arg['status'] = 1;
                    $arg['error_code'] = REST_Controller::HTTP_OK;
                    $arg['error_line'] = __LINE__;
                    $arg['message'] = "Record found";
                    $arg['data'] = $response;
                } else {
                    $arg['status'] = 0;
                    $arg['error_code'] = REST_Controller::HTTP_OK;
                    $arg['error_line'] = __LINE__;
                    $arg['message'] = "Record not found";
                    $arg['data'] = [];
                }
            }
        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }
    /****************Function update_user_lat_lang**************************
     * @type            : Function
     * @Author          : Arpit
     * @function name   : update_user_lat_lang
     * @description     : update_user_lat_lang
     * @param           : null
     * @return          : null
     * ********************************************************** */
    public function update_user_lat_lang_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('user_id', 'User Id', 'required', array(
                'required' => $this->lang->line('user_id'),
            ));
            $this->form_validation->set_rules('latitude', 'Lang', 'required');
            $this->form_validation->set_rules('longitude', 'Lang', 'required');
            if ($this->form_validation->run() == false) {
                $arg['status'] = 0;
                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {

                $time = time();
                $user_id = $this->input->post('user_id');
                $latitude = $this->input->post('latitude');
                $longitude = $this->input->post('longitude');
                $data2 = array('latitude' => $latitude, 'longitude' => $longitude);
                //update lat lang in users table
                $where = array("user_id" => $user_id);
                $updateData = $this->dynamic_model->updateRowWhere("registers", $where, $data2);

                // if($updateData){
                $arg['status'] = 1;
                $arg['error_code'] = REST_Controller::HTTP_OK;
                $arg['error_line'] = __LINE__;
                $arg['message'] = "Updated successfully";
                $arg['data'] = [];
                // }else{
                //      $arg['status']    = 0;
                //     $arg['error_code'] = HTTP_OK;
                //     $arg['error_line']= __line__;
                //     $arg['message']   = "Record not updated";
                //     $arg['data']      = [];

                // }

            }
        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }
    /****************Function get_user_lat_lang*************************
     * @type            : Function
     * @Author          : Arpit
     * @function name   : get_user_lat_lang
     * @description     : get_user_lat_lang
     * @param           : null
     * @return          : null
     * ********************************************************** */
    public function get_user_lat_lang_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('user_id', 'User Id', 'required', array(
                'required' => $this->lang->line('user_id'),
            ));
            if ($this->form_validation->run() == false) {
                $arg['status'] = 0;
                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {

                $time = time();
                $user_id = $this->input->post('user_id');
                $data2 = array('user_id' => $user_id);
                $where = array("user_id" => $user_id);
                $userData = $this->dynamic_model->getdatafromtable("registers", $where, 'user_id,user_fullname,user_email,user_image,user_phone,latitude,longitude,login_status');

                if ($userData) {
                    $arg['status'] = 1;
                    $arg['error_code'] = REST_Controller::HTTP_OK;
                    $arg['error_line'] = __LINE__;
                    $arg['message'] = "Record found";
                    $arg['data'] = @$userData[0];
                } else {
                    $arg['status'] = 0;
                    $arg['error_code'] = REST_Controller::HTTP_OK;
                    $arg['error_line'] = __LINE__;
                    $arg['message'] = "Record not found";
                    $arg['data'] = json_decode("{}");
                }
            }
        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }

    public function getmynotification_post()
    {

        $user_id = $this->post('user_id');
        $sql = "update  notification_list set status=0 where user_id=$user_id";
        $query = $this->db->query($sql);
        $this->db->select('*');

        $this->db->from('notification_list');

        $this->db->where('user_id', $user_id);

        $data = $this->db->get()->result_array();

        //print_r($data);die;

        //echo $this->db->last_query();exit;

        if (!empty($data)) {

            $this->response([

                'status' => true,

                'message' => 'Your notification .',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => ' Not Found.',
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    public function admin_send_mail_post()
    {

        $this->db->select('*');

        $this->db->from('users');

        $data = $this->db->get()->result_array();

        $from_email = "info@alphawizztest.tk";

        $user_email = $data[0]['user_email'];

        $user_fullname = $data[0]['user_fullname'];

        $user_phone = $data[0]['user_phone'];

        $to = "info@alphawizztest.tk";
        $subject = "Your Profile Updated";
        $msg = "Changes your Profile";
        // $headers = "From: $from_email" . "\r\n" .
        // "CC: info@dreamshelters.co.in";
        //Load email library

        $txt = "<html>
        <head>
        <title>Order Request</title>
        </head>
        <body>
        <h3>Dear, " . $user_fullname . "</h3>
         <p>Email:  " . $user_email . ".</p>
          <p>Mobile No:  " . $user_phone . ".</p>
         <p>Message:  " . $msg . "</p>
        </body>
        </html>";
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        // More headers
        $headers .= "From: $from_email" . "\r\n" .
            "CC: info@dreamshelters.co.in";

        if (mail($to, $subject, $txt, $headers)) {
        } else {
        }
    }

    public function All_store_order_post()
    {

        $store_id = $this->post('store_id');

        $myOrder = $this->CategoryModel->store_all_data($store_id);
        //print_r($this->db->last_query());die;

        if ($myOrder) {
            foreach ($myOrder as $key) {

                $fatchAmt = $this->db->query('SELECT sale_items.* ,sale_items.price as item_price,sale_items.quantity as item_quantity,unit.*,products.* FROM sale_items inner join products on products.product_id=sale_items.product_id inner join unit on products.unit=unit.id WHERE sale_id = "' . $key->sale_id . '"')->result();

                foreach ($fatchAmt as $fatchAmt_d) {
                    $subtotal = $key->subtotal;
                    if (empty($subtotal)) {
                        $new_sub_total = $key->total_amount;
                    } else {
                        $new_sub_total = $key->subtotal;
                    }

                    $new_price = $fatchAmt_d->price;
                }
                $orders[] = array(

                    'order_id' => $key->sale_id,

                    'order_invoice_id' => $key->order_id,

                    'order_time' => $key->date,

                    'payment_method' => $key->payment_method,

                    'total_final_amount' => $key->total_final_amount,

                    'delivery_address' => $key->delivery_address,

                    'sub_total_amount' => $new_sub_total,

                    'coupon_discount' => $key->coupon_discount,

                    'coupon_type' => $key->coupon_type,

                    'shipping_charge' => $key->shipping_charge,

                    'delivery_type' => $key->delivery_type,

                    'order_status' => $key->status,

                    'new_price' => $new_price,

                    'user_fullname' => $key->user_fullname,

                    'user_email' => $key->user_email,

                    'user_phone' => $key->user_phone,

                    'line_item_data' => $fatchAmt,

                );
            }

            // die;

            $this->response([

                'status' => true,

                'message' => 'orders get successfully',

                'myOrder' => $orders,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'No results found',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function send_mail1_post($user_email)
    {

        $this->db->select('*');

        $this->db->from('registers');

        $this->db->where('user_email', $user_email);

        $data = $this->db->get()->result_array();

        $this->db->select('*');

        $this->db->from('users');

        $admin_data = $this->db->get()->result_array();

        $from_email = "info@alphawizztest.tk";

        $admin_name = $admin_data[0]['user_name'];

        $user_email = $data[0]['user_email'];

        $user_fullname = $data[0]['user_fullname'];

        $user_phone = $data[0]['user_phone'];

        $user_password = $data[0]['user_password'];
        $to = "ram3@mailinator.com";
        $subject = "New Order Received";
        $msg = "Order Received";
        // $headers = "From: $from_email" . "\r\n" .
        // "CC: info@dreamshelters.co.in";
        //Load email library

        $txt = '
         <html lang="en-US">

         <head>
             <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
             <title>Appointment Reminder Email Template</title>
             <meta name="description" content="Appointment Reminder Email Template">
         </head>
         <style>
             a:hover {text-decoration: underline !important;}
         </style>

         <body marginheight="0" topmargin="0" marginwidth="0" style="margin: 0px; background-color: #f2f3f8;" leftmargin="0">
             <table cellspacing="0" border="0" cellpadding="0" width="100%" bgcolor="#f2f3f8"
                 style="@import url(https://fonts.googleapis.com/css?family=Rubik:300,400,500,700|Open+Sans:300,400,600,700); font-family: "Open Sans", sans-serif;">
                 <tr>
                     <td>
                         <table style="background-color: #f2f3f8; max-width:670px; margin:0 auto;" width="100%" border="0"
                             align="center" cellpadding="0" cellspacing="0">
                             <tr>
                                 <td style="height:80px;">&nbsp;</td>
                             </tr>
                             <!-- Logo -->
                             <tr>
                                 <td style="text-align:center;">
                                   <a href="https://inhost.co.uk//" title="logo" target="_blank">
                                     <img width="60" src="https://inhost.co.uk//new_theme/assets/img/banner/Haji-Baba-Main-Logo.jpg" title="logo" alt="logo">
                                   </a>
                                 </td>
                             </tr>
                             <tr>
                                 <td style="height:20px;">&nbsp;</td>
                             </tr>
                             <!-- Email Content -->
                             <tr>
                                 <td>
                                     <table width="95%" border="0" align="center" cellpadding="0" cellspacing="0"
                                         style="max-width:670px; background:#fff; border-radius:3px;-webkit-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);-moz-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);box-shadow:0 6px 18px 0 rgba(0,0,0,.06);padding:0 40px;">
                                         <tr>
                                             <td style="height:40px;">&nbsp;</td>
                                         </tr>
                                         <!-- Title -->
                                         <tr>
                                             <td style="padding:0 15px; text-align:center;">
                                                 <h1 style="color:#1e1e2d; font-weight:400; margin:0;font-size:32px;font-family:"Rubik",sans-serif;">New Registration</h1>
                                                 <span style="display:inline-block; vertical-align:middle; margin:29px 0 26px; border-bottom:1px solid #cecece;
                                                 width:100px;"></span>
                                             </td>
                                         </tr>
                                         <!-- Details Table -->
                                         <tr>
                                             <td>
                                                 <table cellpadding="0" cellspacing="0"
                                                     style="width: 100%; border: 1px solid #ededed">
                                                     <tbody>

                                                     <tr>
                                                     <td
                                                         style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                        Dear:</td>

                                                        <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                                 ' . $admin_name . '</td>

                                                 </tr>
                                                         <tr>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                                 User Fullname:</td>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                                ' . $user_fullname . '</td>
                                                         </tr>
                                                         <tr>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                                 User Email:</td>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                                 ' . $user_email . '</td>
                                                         </tr>

                                                         <tr>
                                                         <td
                                                             style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                             User Phone:</td>
                                                         <td
                                                             style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                             ' . $user_phone . '</td>
                                                     </tr>

                                                     </tbody>
                                                 </table>
                                             </td>
                                         </tr>
                                         <tr>
                                             <td style="height:40px;">&nbsp;</td>
                                         </tr>
                                     </table>
                                 </td>
                             </tr>
                             <tr>
                                 <td style="height:20px;">&nbsp;</td>
                             </tr>
                             <tr>
                                 <td style="text-align:center;">
                                         <p style="font-size:14px; color:#455056bd; line-height:18px; margin:0 0 0;">&copy; <strong>https://inhost.co.uk/</strong></p>
                                 </td>
                             </tr>
                         </table>
                     </td>
                 </tr>
             </table>
         </body>

         </html>';
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        // More headers
        $headers .= "From: $from_email" . "\r\n" .
            "CC: info@dreamshelters.co.in";

        if (mail($to, $subject, $txt, $headers)) {
        } else {
        }
    }

    public function send_push_notification_post($device_token = '', $title = '', $message = '', $order_id = '')
    {
        $url = 'https://fcm.googleapis.com/fcm/send';
        $api_key = $this->config->item('android_server_key');
        $fields = array(
            'registration_ids' => array(
                $device_token,
            ),
            'data' => array(
                "message" => $message,
                'order_id' => $order_id,
            ),
            'priority' => 'high',
            'notification' => array(
                'title' => "Notification",
                'body' => $title,

            ),
        );
        $field_object = (object) $fields;
        $headers = array(
            'Content-Type:application/json',
            'Authorization:key=' . $api_key,
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($field_object));
        $result = curl_exec($ch);
        if ($result === false) {
            // die('FCM Send Error: ' . curl_error($ch));
        }
        curl_close($ch); //India time (GMT+5:30)
        return true;
    }

    public function booking_trip_post()
    {
        $paymenttype = $this->post('paymenttype');
        $username = $this->post('username');
        $pickup_address = $this->post('pickup_address');
        $drop_address = $this->post('drop_address');
        $taxi_type = $this->post('taxi_type');
        $fuel_type = $this->post('fuel_type');
        $distance = $this->post('distance');
        $amount = $this->post('amount');
        $paid_amount = $this->post('paid_amount');
        $transaction = $this->post('transaction');
        $km = $this->post('km');
        $user_id = $this->post('user_id');
        $latitude = $this->post('latitude');
        $longitude = $this->post('longitude');
        $drop_latitude = $this->post('drop_latitude');
        $drop_longitude = $this->post('drop_longitude');
        $gst_amount = $this->post('gst_amount');
        $cancel_charge = $this->post('cancel_charge');
        $surge_amount = $this->post('surge_amount');
        $promo_discount = $this->post('promo_discount');
        $surge_percentage = $this->post('surge_percentage');

        // $admin_commision = $this->post('admin_commision');

        if (empty($paymenttype)) {

            $this->response([

                'status' => false,

                'message' => 'Payment Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($username)) {

            $this->response([

                'status' => false,

                'message' => 'User Name Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($user_id)) {

            $this->response([

                'status' => false,

                'message' => 'User Id Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($pickup_address)) {

            $this->response([

                'status' => false,

                'message' => 'Pick Up  Address Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($drop_address)) {

            $this->response([

                'status' => false,

                'message' => 'Drop  Address Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($taxi_type)) {

            $this->response([

                'status' => false,

                'message' => 'Vehical Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($distance)) {

            $this->response([

                'status' => false,

                'message' => 'Distance Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($amount)) {

            $this->response([

                'status' => false,

                'message' => 'Amount Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($paid_amount)) {

            $this->response([

                'status' => false,

                'message' => 'Paid Amount Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($transaction)) {

            $this->response([

                'status' => false,

                'message' => 'Transaction Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($km)) {

            $this->response([

                'status' => false,

                'message' => 'Kilo Meter Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($latitude)) {

            $this->response([

                'status' => false,

                'message' => 'Pick up  latitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($longitude)) {

            $this->response([

                'status' => false,

                'message' => 'Pick up longitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($drop_latitude)) {

            $this->response([

                'status' => false,

                'message' => 'Drop latitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($longitude)) {

            $this->response([

                'status' => false,

                'message' => 'drop longitude Required',

            ], REST_Controller::HTTP_OK);
        } else {


            $paymenttype = $this->post('paymenttype');

            $username = $this->post('username');

            $pickup_address = $this->post('pickup_address');

            $drop_address = $this->post('drop_address');
            $taxi_type = $this->post('taxi_type');
            $delivery_type = $this->post('delivery_type');
            $distance = $this->post('distance');
            $amount = $this->post('amount');
            $paid_amount = $this->post('paid_amount');
            $transaction = $this->post('transaction');
            $km = $this->post('km');
            $user_id = $this->post('user_id');
            $drop_latitude = $this->post('drop_latitude');
            $drop_longitude = $this->post('drop_longitude');
            $longitude = $this->post('longitude');
            $latitude = $this->post('latitude');
            $latitude = $this->post('latitude');

            $gst_amount = $this->post('gst_amount');
            $base_fare = $this->post('base_fare');
            $time_amount = $this->post('time_amount');
            $rate_per_km = $this->post('rate_per_km');
            $gst_amount = $this->post('gst_amount');
            $surge_amount = $this->post('surge_amount');
            $total_time = $this->post('total_time');
            $admin_commision = $this->post('admin_commission');

            $surge_percentage = (isset($_POST['surge_percentage']) && !empty($_POST['surge_percentage'])) ? $_POST['surge_percentage'] : "";
            $promo_code = (isset($_POST['promo_code']) && !empty($_POST['promo_code'])) ? $_POST['promo_code'] : "";
            $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : "";

            $cancel_charge = $this->post('cancel_charge');
            $taxi_id = $this->post('taxi_id');

            $result = $this->db->query('SELECT uneaque_id FROM `bookingdetails` order by id desc')->result_array();

            if (empty($result[0]['uneaque_id'])) {
                $unique_id = '001';
            } else {
                $unique_id = $result[0]['uneaque_id'] + 1;
            }

            $sql = "Select commision from settings where 1";
            $query = $this->db->query($sql);
            $comm = $query->row_array();


            // if(!empty($promo_code))
            // {


            // $sql = "Select * from promocode where promocode='$promo_code' ";
            // $query = $this->db->query($sql);
            // $comm1 = $query->row_array();

            // $type=$comm1['type'];
            // $amount=$comm1['amount'];

            // if($type=='Percentage')
            // {
            //     $promo_discount=($amount / 100) * $paid_amount;
            // }
            // else
            // {
            //     $promo_discount=($amount ;
            // }
            // }


            if ($admin_commision != 0) {
                $admin_commision = $admin_commision;

                $final_amount = round($paid_amount + $promo_discount);

                $admin_commission1 = ($admin_commision / 100) * $final_amount;

                $admin_commission = round($admin_commission1);
            }

            date_default_timezone_set("Asia/Calcutta");
            $start_date = (date("h:i:A"));
            $end_date = (date("h:i:A"));
            $booking_time = (date("H:i:s"));
            $date_added = (date("Y-m-d H:i:s"));

            //print_r($date_added);die;
            $created_date = (date("Y-m-d"));

            $otp = mt_rand(1000, 9999);

            $data_book = array(
                'user_id' => $user_id,
                'username' => $username,
                'pickup_address' => $pickup_address,
                'drop_address' => $drop_address,
                'taxi_type' => $taxi_type,
                'amount' => $amount,
                'paid_amount' => $paid_amount,
                'transaction' => $paymenttype,
                'km' => $km,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'total_time' => $total_time,
                'drop_latitude' => $drop_latitude,
                'drop_longitude' => $drop_longitude,
                'booking_type' => "Point To Point",
                'status' => "Pending",
                'gst_amount' => $gst_amount,
                'surge_amount' => $surge_amount,
                'rate_per_km' => $rate_per_km,
                'base_fare' => $base_fare,
                'time_amount' => $time_amount,
                'cancel_charge' => $cancel_charge,
                'taxi_id' => $taxi_id,
                'uneaque_id' => $unique_id,
                'promo_discount' => @$promo_discount,
                'admin_commision' => @$admin_commission,
                'start_time' => $start_date,
                'booking_time' => $booking_time,
                'end_time' => $end_date,
                'date_added' => $date_added,
                'created_date' => $created_date,
                'promo_code' => $promo_code,
                'booking_otp' => $otp,
                'delivery_type' => $delivery_type,
                'surge_percentage' => $surge_percentage,
            );


            if ($paymenttype == 'Wallet') {

                $sql = "SELECT *
                         FROM `userdetails` where id= $user_id ";
                $query = $this->db->query($sql);
                $user_data = $query->row_array();


                $wallet = $user_data['wallet_amount'] - $paid_amount;



                $data = array(
                    'wallet_amount' => $wallet,
                );

                $this->db->where('id', $user_id);
                $this->db->update('userdetails', $data);

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();


                $data1 = array('estimate_amount_wallet' => $paid_amount);
                $this->db->where('id', $last_id);
                $this->db->update('bookingdetails', $data1);


                $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $last_id));



                $uneaque_id = $booking_details[0]['uneaque_id'];

                date_default_timezone_set("Asia/Calcutta");

                $time = (date("H:i:A"));

                $date = date('Y-m-d H:i:s');
                $userData_reffer = array(
                    'user_id' => $user_id,
                    'amount' => $paid_amount,
                    'transaction_id' => 'Booking Done Trip-id- ' . $uneaque_id . '',
                    'sign' => 'debit',
                    'created_at' => $date,
                );

                $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);
            } else {

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();
            }

            $sql = "SELECT * FROM `settings`";
            $query = $this->db->query($sql);
            $setting = $query->row_array();
            $wallet_amount = $setting['wallet_amount'];

            $setting = $this->db->query("select * from settings where id=1")->row();

            //     $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
            // FROM `driver_details` `u` left join `bookingdetails` on `bookingdetails`.`assigned_for`=`u`.`id` WHERE `u`.`is_active` = 1 and `bookingdetails`.`booking_time` !='$booking_time' and `bookingdetails`.`accept_reject`!='1' and  `u`.`online_ofline`=1   and  `u`.`reject`=0  and  `u`.`car_type`=$delivery_type and `u`.wallet_amount >=$wallet_amount
            // HAVING `distance` <= $setting->radius
            // ORDER BY `u`.`id` DESC"; 

            // and `u`.wallet_amount >=$wallet_amount


            // $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
            // FROM `driver_details` `u`  WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1   and  `u`.`reject`=0  and  `u`.`car_type`=$delivery_type 
            // HAVING `distance` <= $setting->radius
            // ORDER BY `u`.`id` DESC";
            // $query = $this->db->query($sql);
            // $user_Data = $query->result_array();
            date_default_timezone_set('Asia/Kolkata');
            $current_date = date('Y-m-d');

            $this->db->select('*, ( 6371 * acos ( cos ( radians(' . $latitude . ') ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians(' . $longitude . ') )+ sin ( radians(' . $latitude . ') ) * sin( radians(u.latitude) )) ) AS distance');
            $this->db->from('driver_details u');
            $this->db->where('u.is_active', 1);
            $this->db->where('u.online_ofline', 1);
            $this->db->where('u.reject', 0);
            // $this->db->where('u.car_type', $delivery_type);
            // $this->db->where('u.end_date >=', $current_date);
            // $this->db->having('distance <=', $setting->radius);
            $this->db->order_by('u.id', 'DESC');
            $query = $this->db->get();
            $user_Data = $query->result_array();


            $data_book = array(
                'Booking_id' => $last_id,
                'user_id' => $user_id,
                'username' => $username,
                'pickup_address' => $pickup_address,
                'drop_address' => $drop_address,
                'taxi_type' => $taxi_type,
                'amount' => $amount,
                'paid_amount' => $paid_amount,
                'transaction' => $paymenttype,
                'km' => $km,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'drop_latitude' => $drop_latitude,
                'drop_longitude' => $drop_latitude,
                'rate_per_km' => $rate_per_km,
                'base_fare' => $base_fare,
                'time_amount' => $time_amount,
                // 'actionButtons' => array(
                //     'key' => 'REPLY',
                //     'label' => 'Reply',
                //     'autoCancel' => 'true',
                //     'buttonType' => 'InputField',
                // ),
            );
            $fcm_ids = [];
            foreach ($user_Data as $user_val) {

                $fcm_ids[0][] = $user_val['device_id'];

                $name = $user_val['name'];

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
                $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $last_id, 'added_notify_date' => date("Y-m-d H:i:s"));
                $this->db->insert("notification_message", $noti);

                send_notification($fcmMsg, $fcm_ids, $data_book);
                unset($fcm_ids);
                // $this->send_notification($fcmMsg, registrationIDs_chunks: $fcm_ids, $data_book);
            }
        }

        if (!empty($last_id)) {
            $this->response([

                'status' => true,

                'message' => 'Ride Booking successfully',

                'booking_id' => $unique_id,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Server Error',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function shedual_booking_trip_post()
    {
        $paymenttype = $this->post('paymenttype');
        $username = $this->post('username');
        $pickup_address = $this->post('pickup_address');
        $drop_address = $this->post('drop_address');
        $taxi_type = $this->post('taxi_type');
        $fuel_type = $this->post('fuel_type');
        $distance = $this->post('distance');
        $amount = $this->post('amount');
        $paid_amount = $this->post('paid_amount');
        $transaction = $this->post('transaction');
        $km = $this->post('km');
        $user_id = $this->post('user_id');
        $latitude = $this->post('latitude');
        $longitude = $this->post('longitude');
        $drop_latitude = $this->post('drop_latitude');
        $drop_longitude = $this->post('drop_longitude');
        $drop_longitude = $this->post('drop_longitude');
        $pickup_date = $this->post('pickup_date');
        $pickup_time = $this->post('pickup_time');
        $base_fare = $this->post('base_fare');
        $time_amount = $this->post('time_amount');
        $rate_per_km = $this->post('rate_per_km');
        $total_time = $this->post('total_time');
        $cancel_charge = $this->post('cancel_charge');
        $gst_amount = $this->post('gst_amount');
        $service_charge = $this->post('service_charge');
        $taxi_id = $this->post('taxi_id');

        $vendor_id = $this->post('vendor_id');
        $vehicle_id = $this->post('vehicle_id');
        $order_type = $this->post('order_type');

        $promo_code = (isset($_POST['promo_code']) && $_POST['promo_code'] != '') ? $_POST['promo_code'] : "";
        $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : "";

        $delivery_type = $this->post('delivery_type');
        $admin_commision = $this->post('admin_commission');

        if (empty($paymenttype)) {

            $this->response([

                'status' => false,

                'message' => 'Payment Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($username)) {

            $this->response([

                'status' => false,

                'message' => 'User Name Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($user_id)) {

            $this->response([

                'status' => false,

                'message' => 'User Id Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($pickup_address)) {

            $this->response([

                'status' => false,

                'message' => 'Pick Up  Address Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($drop_address) && strtolower($order_type) != 'hourly') {

            $this->response([

                'status' => false,

                'message' => 'Drop  Address Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($taxi_type)) {

            $this->response([

                'status' => false,

                'message' => 'Vehical Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($distance)) {

            $this->response([

                'status' => false,

                'message' => 'Distance Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($amount)) {

            $this->response([

                'status' => false,

                'message' => 'Amount Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($transaction)) {

            $this->response([

                'status' => false,

                'message' => 'Transaction Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($km)) {

            $this->response([

                'status' => false,

                'message' => 'Kilo Meter Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($latitude)) {
            $this->response([
                'status' => false,
                'message' => 'Pick up  latitude Required',
            ], REST_Controller::HTTP_OK);
        } else if (empty($longitude)) {

            $this->response([

                'status' => false,

                'message' => 'Pick up longitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($drop_latitude) && strtolower($order_type) != 'hourly') {

            $this->response([

                'status' => false,

                'message' => 'Drop latitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($longitude) && strtolower($order_type) != 'hourly') {

            $this->response([

                'status' => false,

                'message' => 'drop longitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($pickup_time)) {

            $this->response([

                'status' => false,

                'message' => 'Pick Up Time Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($pickup_date)) {

            $this->response([

                'status' => false,

                'message' => 'Pick Up Date Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $this->db->query("DELETE FROM `bookingdetails` WHERE `created_at` <= DATE_SUB(NOW(), INTERVAL 5 MINUTE) AND status = 'incart'");

            $unique_id = $this->db->query('SELECT id FROM `bookingdetails` order by id desc')->row()->id ?? 0;

            $unique_id = 'UT' . date('dmY') . ($unique_id + 1);

            $sql = "Select commision from settings where 1";
            $query = $this->db->query($sql);
            $comm = $query->row_array();

            $final_amount = $this->post('rate_per_km');
            $point_used = $this->post('point_used') ?? 0;

            // if ($admin_commision <= 0) {

            //     $final_amount = round($paid_amount + $promo_discount);

            //     $admin_commission1 = ($final_amount * $admin_commision) / 100;

            //     $admin_commission = round($admin_commission1);
            // }

            date_default_timezone_set("Asia/Calcutta");
            $start_date = (date("h:i:A"));

            $end_date = (date("h:i:A"));

            $date_added = (date("Y-m-d H:i:s"));

            $created_date = date("Y-m-d");

            $booking_time = date("H:i");

            $otp = mt_rand(1000, 9999);

            $price = $this->post("unit_price");
            $last_cancel_charge = $this->post("last_cancel_charge");
            $return_date = ''; // $this->post("return_date")!='null' && $this->post("return_date")!='' && $this->post("return_date")!='false' ? date('Y-m-d H:i:s', strtotime($this->post('return_date'))) : '';

            $data_book = array(
                'user_id' => $user_id,
                'username' => $username,
                'pickup_address' => $pickup_address,
                'drop_address' => $drop_address,
                'taxi_type' => $taxi_type,
                'amount' => ($final_amount - ($promo_discount ?? 0) - ($point_used ?? 0)),
                'paid_amount' => 0,
                'transaction' => $paymenttype,
                'km' => $km,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'drop_latitude' => $drop_latitude,
                'drop_longitude' => $drop_longitude,
                'pickup_time' => $pickup_time,
                'return_date' => $return_date,
                'pickup_date' => $pickup_date,
                'total_time' => $total_time != '' && $total_time != 'null' && $total_time != null ? $total_time : 0,
                'booking_type' => $order_type,
                'status' => "pending",
                'gst_amount' => $gst_amount,
                'booking_otp' => $otp,
                'rate_per_km' => $rate_per_km,
                'base_fare' => $base_fare,
                'cancel_charge' => $cancel_charge ?? 0,
                'last_cancel_charge' => $last_cancel_charge ?? 0,

                'fuel_type' => $fuel_type ?? 'Petrol',

                'time_amount' => $time_amount,
                'taxi_id' => $vehicle_id,
                'created_date' => $created_date,
                'booking_time' => $booking_time,

                'uneaque_id' => $unique_id,
                'promo_discount' => $promo_discount ?? 0,
                'point_used' => $point_used ?? 0,
                'admin_commision' => $admin_commision ?? 0,
                'start_time' => @$start_date,
                'end_time' => @$end_date,
                "date_added" => $date_added,
                "promo_code" => $promo_code,
                'delivery_type' => $delivery_type,
                'surge_amount' => 0,

                'vehicle_id' => 0,
                'vendor_id' => 0,
                'order_type' => $order_type,
                'price' => $price,
                'tax_amount' => $this->post('gst_amount'),
                'sub_total' => $this->post('base_fare'),
                'extra_km_price' => 0,
                'extra_km' => 0,
                'distance' => $km,
                'service_charge' => $service_charge ?? 0,
                'final_total' => ($final_amount - ($promo_discount ?? 0) - ($point_used ?? 0)),


                'is_parking' => $this->post('is_parking') == 'Included' ? 0 : 1,
                'is_toll_tax' => $this->post('is_toll_tax') == 'Included' ? 0 : 1,
                'is_night_charge' => $this->post('night_charge') == 'Included' ? 0 : 1,
                'is_state_tax' => $this->post('state_tax') == 'Included' ? 0 : 1,
            );

            if ($promo_code != '') {
                $this->db->set('total_coupon', 'total_coupon - ' . 1, FALSE)->where('promocode', $promo_code)->update('promocode');
            }

            if (strtolower($paymenttype) == 'Wallet') {

                $sql = "SELECT *
                         FROM `userdetails` where id= $user_id ";
                $query = $this->db->query($sql);
                $user_data = $query->row_array();

                $wallet = $user_data['wallet_amount'] - $paid_amount;

                $data = array(
                    'wallet_amount' => $wallet
                );

                $this->db->where('id', $user_id);
                $this->db->update('userdetails', $data);

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();


                $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $last_id));

                $uneaque_id = $booking_details[0]['uneaque_id'];

                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');
                $userData_reffer = array(
                    'user_id' => $user_id,
                    'amount' => $paid_amount,
                    'transaction_id' => 'Booking Done Trip-id-' . $uneaque_id . '',
                    'created_at' => $date,
                    'sign' => 'debit',
                );

                $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);
            } else {

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();
            }

            if (!empty($last_id)) {
                // $sql = "SELECT * FROM `settings`";
                // $query = $this->db->query($sql);
                // $setting = $query->row_array();

                // $wallet_amount = $setting['wallet_amount'];
                $radius = 5; // $setting['radius'];




                //and `u`.wallet_amount >=$wallet_amount

                // $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance,u.id as driver_id
                // FROM `driver_details` `u` left join `bookingdetails` on `bookingdetails`.`assigned_for`=`u`.`id` WHERE `u`.`is_active` = 1  and  `u`.`online_ofline`=1   and  `u`.`reject`=0  and  `u`.`car_type`=$delivery_type 
                // HAVING `distance` <= $radius
                // ORDER BY `u`.`id` DESC";

                // $this->db->select('bookingdetails.*, ( 6371 * acos ( cos ( radians('.$latitude .') ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians(' . $longitude . ') )+ sin ( radians(' . $latitude . ') ) * sin( radians(u.latitude) )) ) AS distance, u.id as driver_id');
                // $this->db->from('driver_details u');
                // $this->db->join('bookingdetails', 'bookingdetails.assigned_for = u.id', 'left');
                // $this->db->where('u.is_active', 1);
                // $this->db->where('u.online_ofline', 1);
                // $this->db->where('u.reject', 0);
                // // $this->db->where('u.car_type', $delivery_type);
                // // $this->db->where('u.end_date >=', $pickup_date);
                // // $this->db->having('distance <=', $radius);
                // $this->db->order_by('u.id', 'DESC');

                // $query = $this->db->get();
                // $user_Data = $query->result_array();
                // print_r($user_Data);die;
                if (trim($order_type) == 'current') {


                    $user_Data = $this->db
                        // ->join('vehicles', 'vehicles.vendor_id = driver_details.id')
                        // ->where('vehicles.vehicle_type', $vehicle_id)
                        ->get('driver_details')->result_array();
                    $data_book = array(
                        'Booking_id' => $last_id,
                        'user_id' => $user_id,
                        'username' => $username,
                        'pickup_address' => $pickup_address,
                        'drop_address' => $drop_address,
                        'taxi_type' => $taxi_type,
                        'amount' => $amount,
                        'paid_amount' => $paid_amount,
                        'transaction' => $paymenttype,
                        'km' => $km,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'drop_latitude' => $drop_latitude,
                        'drop_longitude' => $drop_longitude,
                        'pickup_time' => $pickup_time,
                        'pickup_date' => $pickup_date,
                        'rate_per_km' => $rate_per_km,
                        'base_fare' => $base_fare,
                        'time_amount' => $time_amount,
                        'promo_discount' => $promo_discount,
                        'booking_type' => "current",
                        'status' => "Pending",
                        // 'actionButtons' => array(
                        //     'key' => 'REPLY',
                        //     'label' => 'Reply',
                        //     'autoCancel' => 'true',
                        //     'buttonType' => 'InputField',
                        // ),
                    );


                    $fcm_ids = [];
                    foreach ($user_Data as $user_val) {

                        $title = 'New Booking';
                        $msg = 'Received New Booking';
                        // $noti = array("title" => $title, "message" => $msg, "booking_id" => $last_id, "driver_id" => $user_val['driver_id'], 'added_notify_date' => date("Y-m-d H:i:s"));

                        // $this->db->insert("notification_message", $noti);
                        if ($user_val['device_id'] != '') {
                            $fcm_ids[0][] = $user_val['device_id'];
                            $title = 'Ride Request';
                            $msg = "Hello, You Have New Ride Request";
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
                            send_notification($fcmMsg, $fcm_ids, $data_book);
                            unset($fcm_ids);
                        }
                    }
                    // exit('1');

                }
                // exit('2');
                // $this->send_notification($fcmMsg, $fcm_ids, $data_book);

                $this->response([

                    'status' => true,

                    'message' => 'Ride Booking successfully',

                    'booking_id' => $last_id

                ], REST_Controller::HTTP_OK);
            } else {

                $this->response([

                    'status' => false,

                    'message' => 'Server Error',

                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function send_notification1($fcmMsg, $data, $registrationIDs)
    {

        send_notification($fcmMsg, $registrationIDs, $data);
        return false;

        $server_key = "YOUR_FCM_SERVER_KEY"; // get this from Firebase project settings->Cloud Messaging
        $user_token = $registrationIDs; // Token generated from Android device after setting up firebase
        $title = $fcmMsg;
        $n_msg = $data;

        $ndata = array('title' => $title, 'body' => $n_msg);

        $url = 'https://fcm.googleapis.com/fcm/send';

        $fields = array();
        $fields['data'] = $ndata;

        $fields['to'] = $user_token;
        $headers = array(
            'Content-Type:application/json',
            'Authorization:key=' . $server_key,
        );
        print_r(json_encode($fields));
        die;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        if ($result === false) {
            die('FCM Send Error: ' . curl_error($ch));
        }
        // print_r($result);
        curl_close($ch);
    }
    /*
    function send_notification($fcmMsg, $registrationIDs_chunks)
    {
    $fcmFields = [];
    //$registrationIDs_chunks1= json_encode($registrationIDs_chunks);
    //print_r($registrationIDs_chunks);
    foreach ($registrationIDs_chunks as $registrationIDs) {
    $data['data']=$fcmMsg;
    $fcmFields = array(
    'registration_ids' => $registrationIDs,  // expects an array of ids
    'priority' => 'high',
    'notification' => $data,
    //   'data' => $fcmMsg,
    );
    $server_key="YOUR_FCM_SERVER_KEY";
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
    }
    //print_r($result );
    //print_r(json_encode($fcmFields) );
    return $fcmFields;
    }*/

    public function get_booking_history_post()
    {
        $user_id = $this->post('user_id');
        if (empty($user_id)) {

            $this->response([

                'status' => false,

                'message' => 'User Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "Select * from bookingdetails where user_id=$user_id order By id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get Booking detail',
                    'data' => $data,
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    // public function get_booking_by_id_post()
    // {

    //     $booking_id = $this->post('booking_id');
    //     if (empty($booking_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Booking Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else {
    //         // $sql = "Select * from bookingdetails where id=$booking_id AND status = 'Pending'";

    //         // $sql = "Select * from bookingdetails where id=$booking_id order By id desc";
    //         // $query = $this->db->query($sql);
    //         // $data = $query->row_array();

    //         $sql = "SELECT bookingdetails.*,driver_review.*,driver_details.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact, bookingdetails.id as id
    //         FROM bookingdetails join userdetails on userdetails.id =bookingdetails.user_id
    //         LEFT JOIN driver_details on driver_details.id =bookingdetails.assigned_for
    //         LEFT JOIN driver_review on driver_review.driver_id = bookingdetails.assigned_for
    //         WHERE bookingdetails.id=$booking_id and bookingdetails.assigned_for='0' and accept_reject='0'  or accept_reject!='5' order by  bookingdetails.id desc ";
    //         $query = $this->db->query($sql);
    //         $data = $query->row_array();

    //         if($data['accept_reject']=='5')
    //         {

    //             $this->response([
    //                 'status' => false,
    //                 'message' => 'Ride Cancel By You',
    //             ], REST_Controller::HTTP_OK);
    //         }
    //         }
    //         else if$data['accept_reject']=='3'
    //         {
    //             $this->response([
    //                 'status' => false,
    //                 'message' => 'Ride Completed',
    //             ], REST_Controller::HTTP_OK);
    //         }
    //         else
    //         {
    //             $this->response([
    //                 'status' => false,
    //                 'message' => 'Ride already Accepted',
    //             ], REST_Controller::HTTP_OK);
    //         }



    //         if (!empty($data)) {
    //             $this->response([
    //                 'status' => true,
    //                 'message' => 'Get Booking detail',
    //                 'data' => $data,
    //             ], REST_Controller::HTTP_OK);
    //         } else {
    //             $this->response([
    //                 'status' => false,
    //                 'message' => 'Ride already Accepted',
    //             ], REST_Controller::HTTP_OK);
    //         }
    //     }
    // }


    public function get_booking_by_id_post()
    {

        $booking_id = $this->post('booking_id');
        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "SELECT car_model.car_model as vehicle_model, car_model.car_image as vehicle_image, trip_types.type as trip_type, trip_types.image as trip_image, bookingdetails.*,driver_review.*,driver_details.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,userdetails.mobile as user_number,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact, bookingdetails.id as id
            FROM bookingdetails
            LEFT JOIN car_model ON car_model.id = bookingdetails.vehicle_id
            LEFT JOIN trip_types ON trip_types.id = bookingdetails.trip_id 
            LEFT join userdetails on userdetails.id =bookingdetails.user_id
            LEFT JOIN driver_details on driver_details.id =bookingdetails.assigned_for
            LEFT JOIN driver_review on driver_review.driver_id = bookingdetails.assigned_for
            WHERE bookingdetails.id=$booking_id   order by  bookingdetails.id desc ";
            $query = $this->db->query($sql);
            $data = $query->row_array();

            if ($data) {
                $data['user_image'] = ($data['user_image']) ? base_url() . 'upload/customer_profiles/' . $data['user_image'] : $data['user_image'];
                $data['vehicle_image'] = ($data['vehicle_image']) ? base_url() . 'upload/customer_profiles/' . $data['vehicle_image'] : $data['vehicle_image'];
                $data['trip_image'] = ($data['trip_image']) ? base_url() . $data['trip_image'] : $data['trip_image'];
            }


            // print_r($data);die;

            if ($data['accept_reject'] == '4') {

                $this->response([
                    'status' => false,
                    'message' => 'Ride Cancel By User',
                ], REST_Controller::HTTP_OK);
            } else if ($data['accept_reject'] == '3') {
                $this->response([
                    'status' => false,
                    'message' => 'Ride Completed',
                ], REST_Controller::HTTP_OK);
            } else
                if ($data['accept_reject'] == '5') {

                $this->response([
                    'status' => false,
                    'message' => 'Ride Cancel By YOu',
                ], REST_Controller::HTTP_OK);
            } elseif (!empty($data)) {




                $this->response([
                    'status' => true,
                    'message' => 'Get Booking detail',
                    'data' => $data,
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Ride already Accepted',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function getBookingid_post()
    {

        $booking_id = $this->post('booking_id');
        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else {
            // $sql = "Select * from bookingdetails where id=$booking_id AND status = 'Pending'";

            $sql = "SELECT bookingdetails.*,driver_review.*,driver_details.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact, bookingdetails.id as id
            FROM bookingdetails join userdetails on userdetails.id =bookingdetails.user_id
            LEFT JOIN driver_details on driver_details.id =bookingdetails.assigned_for
            LEFT JOIN driver_review on driver_review.driver_id = bookingdetails.assigned_for
            WHERE bookingdetails.id=$booking_id  and accept_reject!='5' or  accept_reject!='4' order by  bookingdetails.id desc ";



            $query = $this->db->query($sql);
            $data = $query->row();

            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get Booking detail',
                    'data' => $data,
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }
    public function cancel_ride_post()
    {
        $booking_id = $this->post('booking_id');
        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = $this->db->query("UPDATE bookingdetails SET status='Cancelled' WHERE id = " . $booking_id);

            $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));
            // $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("uneaque_id" => $booking_id, "accept_reject!=" => 5));

            $assigned_for = $booking_details[0]['assigned_for'];


            $driver_id = $booking_details[0]['assigned_for'];

            $sql = $this->db->query("UPDATE bookingdetails SET accept_reject='4' WHERE id = " . $booking_id);

            $sql1 = $this->db->query("UPDATE bookingdetails SET assigned_for='' WHERE id = " . $booking_id);

            $paid_amount = $booking_details[0]['paid_amount'];

            $user_id = $booking_details[0]['user_id'];

            if (!empty($booking_details)) {

                if ($booking_details[0]['transaction'] != 'Cash') {

                    $cancel_charge = $booking_details[0]['cancel_charge'];

                    $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

                    $user_wallet = $user_data[0]['wallet_amount'] + $paid_amount;


                    $total = $user_wallet - $cancel_charge;

                    date_default_timezone_set("Asia/Calcutta");

                    $date = date('Y-m-d H:i:s');

                    // $this->db->insert('user_wallet_transactions', [
                    //     'user_id' => $user_id,
                    //     'amount' => $paid_amount,
                    //     'transaction_id' => 'cancel_ride Trip-Id-'.$booking_id,
                    //     'created_at' => $date,
                    // ]);


                    //    $this->db->where('id', $user_id)->set('wallet_amount', 'wallet_amount + ' . ($paid_amount ), false)->update('userdetails');

                } else {


                    if (!empty($assigned_for)) {


                        $cancel_charge = $booking_details[0]['cancel_charge'];

                        $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

                        $user_wallet = $user_data[0]['wallet_amount'] + $paid_amount;


                        $total = $user_wallet - $cancel_charge;

                        date_default_timezone_set("Asia/Calcutta");

                        $date = date('Y-m-d H:i:s');

                        $this->db->insert('user_wallet_transactions', [
                            'user_id' => $user_id,
                            'amount' => $cancel_charge,
                            'transaction_id' => 'cancel_ride_charge Trip-id-' . $booking_id,
                            'sign' => 'debit',
                            'created_at' => $date,
                        ]);


                        // $this->db->where('id', $user_id)->set('cancel_charge', 'cancel_charge +' . $cancel_charge, false)->update('userdetails');

                    }
                }

                // $sql_accept = $this->db->query("UPDATE userdetails SET wallet_amount='$total' WHERE id = " . $user_id);

                $reason = '';
                $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

                // $sql_accept = $this->db->query("UPDATE bookingdetails SET accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);


                // if (isset($booking_details[0]['assigned_for'])) {
                $assigned_for = $booking_details[0]['assigned_for'];
                $drivers = $this->db->select('*')->get('driver_details')->result();
                foreach ($drivers as $driver_data) {
                    $userId = $driver_data->id;
                    $user_name = $driver_data->user_name;
                    $phone = $driver_data->phone;
                    $fcm_ids[0][] = $driver_data->device_id;
                    $message = 'Booking cancelled by user';
                    $msg = "Hello $user_name ! $message";
                    $fcmMsg = array(
                        'title' => $msg,
                        'body' => $msg,
                        'android' => array(
                            'channelId' => 'high_importance_channel',
                        ),
                    );
                    send_notification($fcmMsg, $fcm_ids, $driver_data);
                    unset($fcm_ids);
                }
                // date_default_timezone_set("Asia/Calcutta");
                // $added_notify_date = date("Y-m-d H:i:s");
                // $notify_data = array(
                //     'title' => 'Change Location',
                //     'message' => $message,
                //     'driver_id' => $userId,
                //     'added_notify_date' => $added_notify_date,
                // );
                // $this->db->insert('notification_message', $notify_data);
                // }
            }

            // print_r($booking_details);exit;

            if (!empty($sql)) {
                $this->response([
                    'status' => true,
                    'message' => 'Cancel Ride Successfully',

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Server error',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function accept_reject_driver_post()
    {

        $booking_id = $this->post('booking_id');
        $accept_reject = $this->post('accept_reject');
        $driver_id = $this->post('driver_id');
        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($accept_reject)) {

            $this->response([

                'status' => false,

                'message' => 'Accept Reject Status Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($driver_id)) {

            $this->response([

                'status' => false,

                'message' => 'Driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            date_default_timezone_set("Asia/Calcutta");

            $date_added = (date("Y-m-d H:i:s"));

            // $sql = "Select * from bookingdetails where accept_reject=0 or accept_reject=5 and id=$booking_id";

            $sql = "Select * from bookingdetails where accept_reject=0 or accept_reject=5 and id=$booking_id";
            $query = $this->db->query($sql);
            $data = $query->row();

            if (!empty($data)) {

                if ($accept_reject == 3) {

                    $start_date = date('Y-m-d');
                    $end_date = date('Y-m-d');

                    $sql_accept = $this->db->query(
                        "UPDATE bookingdetails SET accept_reject='$accept_reject',assigned_for='$driver_id',driver_id='$driver_id',start_time='$start_date',end_time='$end_date',date_added='$date_added' WHERE id = " . $booking_id
                    );

                    $admin_seller = "Select * from adminlogin where id=1";
                    $query_bal = $this->db->query($admin_seller);
                    $admin_bal = $query_bal->row_array();

                    $balance = $admin_bal['balance'];

                    $bool_det = "Select * from bookingdetails where id=$booking_id";
                    $query_book = $this->db->query($bool_det);
                    $admin_com = $query_book->row_array();

                    $setting = "Select * from settings ";
                    $setting_book = $this->db->query($setting);
                    $setting_com = $setting_book->row_array();

                    // $commision = $setting_com['commision'];
                    // $amo = $admin_com['paid_amount'] * $commision / 100;

                    $amo = ($admin_com['gst_charge'] + $admin_com['platfarm_charge']) ?? 0;

                    $amo_bal = $amo + $balance;

                    $driverAmount = $admin_com['amount'] - $amo ?? 0;

                    $sql_accept = $this->db->query("UPDATE adminlogin SET balance='$amo_bal' WHERE id = 1");

                    $data = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

                    $driverTotalAmount = $data[0]['wallet_amount'] + $driverAmount;

                    $time = (date("H:i:A"));
                    $date = date("Y-m-d");

                    $userData = array(
                        'driver_id' => $driver_id,
                        'balance' => $driverAmount,
                        'Note' => "You Have Complete Ride Booking id $booking_id Amount $driverAmount",
                        'total_balance' => $data[0]['wallet_amount'] + $driverAmount,
                        'booking_trip' => 1,
                        'date_added' => $date,
                        'time' => $time,
                    );

                    $insert = $this->db->insert("wallet_transaction", $userData);

                    $sql_accept = $this->db->query(
                        "UPDATE driver_details SET wallet_amount='$driverTotalAmount' WHERE id = " . $driver_id
                    );
                }
                if ($accept_reject == 1) {


                    date_default_timezone_set("Asia/Calcutta");
                    $date_added = (date("Y-m-d H:i:s"));
                    $booking_data = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id, "status" => 'Cancelled'));


                    if (empty($booking_data)) {

                        $booking_data1 = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

                        // $vehicle_id = $this->db->where('vendor_id', $driver_id)->get('vehicles')->row()->id ?? 0;
                        $vehicle_id = $booking_data1[0]['vehicle_id'] ?? 0;

                        $sql_accept = $this->db->query(
                            "UPDATE bookingdetails SET accept_reject='$accept_reject',assigned_for='$driver_id',driver_id='$driver_id', vehicle_id='$vehicle_id', date_added='$date_added' WHERE id = " . $booking_id
                        );
                        if ($sql_accept) {
                            $data_user = $booking_data1[0]['user_id'];
                            $sql_user = "Select * from userdetails where id=$data_user";
                            $query_user = $this->db->query($sql_user);
                            $user_data = $query_user->row();

                            $user_name = $user_data->username;
                            $user_id = $user_data->id;
                            $sql_driver = "Select * from driver_details where id=$driver_id";
                            $query_driver = $this->db->query($sql_driver);
                            $driver_data = $query_driver->row();
                            $query = $this->db->query("SELECT * FROM bookingdetails where id = " . $booking_id);
                            $book = $query->result_array();

                            $book_id = $book[0]['id'];

                            $name = $driver_data->user_name;
                            $phone = $driver_data->phone;
                            $driver_id = $driver_data->id;


                            $fcm_ids[0][] = $user_data->device_id;

                            $title = 'Ride Accepted';
                            $msg = "Hello $user_name Your Ride Accepted By $name Please Contact $phone";

                            $fcmMsg = array(
                                'title' => $title,
                                'body' => $msg,
                                'android' => array(
                                    'channelId' => 'high_importance_channel',
                                    'importance' => 'high',
                                    'priority' => 'high',
                                ),

                                // 'actionButtons' => array(
                                //     array(
                                //         'key' => 'Accept',
                                //         'label' => 'Accept',
                                //         'autoCancel' => 'true',
                                //         'buttonType' => 'InputField',
                                //     ),

                                //     array(
                                //         'key' => 'Reject',
                                //         'label' => 'Reject',
                                //         'autoCancel' => 'true',
                                //         'buttonType' => 'InputField',
                                //     ),
                                // ),

                            );

                            $noti = array("title" => $title, "message" => $msg, "user_id" => @$user_id, "booking_id" => $booking_id);
                            $this->db->insert("notification_message", $noti);

                            // send_notification($fcmMsg, $fcm_ids, $data);
                            send_notification($fcmMsg, $fcm_ids, []);

                            $this->response([

                                'status' => true,

                                'message' => 'Ride Accepted Successfully',

                            ], REST_Controller::HTTP_OK);
                        } else {
                            $this->response([

                                'status' => false,

                                'message' => 'Server Error',

                            ], REST_Controller::HTTP_OK);
                        }
                    } else {
                        $this->response([

                            'status' => false,

                            'message' => 'Ride Cancel',

                        ], REST_Controller::HTTP_OK);
                    }
                } else if ($accept_reject == 2) {

                    $this->response([

                        'status' => false,

                        'message' => 'You Have Reject Ride',

                    ], REST_Controller::HTTP_OK);
                }
                if ($accept_reject == 3) {

                    $this->response([

                        'status' => true,

                        'message' => 'You Have Complete Ride',

                    ], REST_Controller::HTTP_OK);
                }
            } else {

                $this->response([

                    'status' => false,

                    'message' => 'Ride Accept Another Driver',

                ], REST_Controller::HTTP_OK);
            }
        }
    }
    // public function accept_reject_driver_post()
    // {

    //     $booking_id = $this->post('booking_id');
    //     $accept_reject = $this->post('accept_reject');
    //     $driver_id = $this->post('driver_id');
    //     if (empty($booking_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Booking Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($accept_reject)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Accept Reject Status Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($driver_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Driver Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else {

    //         date_default_timezone_set("Asia/Calcutta");

    //         $date_added = (date("Y-m-d H:i:s"));

    //         // $sql = "Select * from bookingdetails where accept_reject=0 or accept_reject=5 and id=$booking_id";

    //         $sql = "Select * from bookingdetails where accept_reject=0 or accept_reject=5 and id=$booking_id";
    //         $query = $this->db->query($sql);
    //         $data = $query->row();

    //         if (!empty($data)) {

    //             if ($accept_reject == 3) {

    //                 $start_date = date('Y-m-d');
    //                 $end_date = date('Y-m-d');

    //                 $sql_accept = $this->db->query(
    //                     "UPDATE bookingdetails SET accept_reject='$accept_reject',assigned_for='$driver_id',start_time='$start_date',end_time='$end_date',date_added='$date_added' WHERE id = " . $booking_id
    //                 );

    //                 $admin_seller = "Select * from adminlogin where id=1";
    //                 $query_bal = $this->db->query($admin_seller);
    //                 $admin_bal = $query_bal->row_array();

    //                 $balance = $admin_bal['balance'];

    //                 $bool_det = "Select * from bookingdetails where id=$booking_id";
    //                 $query_book = $this->db->query($bool_det);
    //                 $admin_com = $query_book->row_array();

    //                 $setting = "Select * from settings ";
    //                 $setting_book = $this->db->query($setting);
    //                 $setting_com = $setting_book->row_array();

    //                 $commision = $setting_com['commision'];
    //                 $amo = $admin_com['paid_amount'] * $commision / 100;

    //                 $amo_bal = $amo + $balance;

    //                 $sql_accept = $this->db->query("UPDATE adminlogin SET balance='$amo_bal' WHERE id = 1");

    //                 $data = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                 // $setting_data = $this->dynamic_model->getdatafromtable('incentive_add');
    //                 $date = date("Y-m-d");
    //                 $sql = "Select * from incentive_add where driver_id=$driver_id OR driver_id=0 and '$date' between start_date and end_date";
    //                 $query = $this->db->query($sql);
    //                 $incentive_add = $query->row_array();

    //                 $userData = array(
    //                     'driver_id' => $driver_id,
    //                     'booking_id' => $booking_id,
    //                     'ride_status' => 'Complete',

    //                 );
    //                 $insert = $this->db->insert("rides_complete", $userData);

    //                 $sql_user = "Select count(id) as count from rides_complete where driver_id=$driver_id";
    //                 $query_user = $this->db->query($sql_user);
    //                 $count_data = $query_user->result_array();
    //                 $count = $count_data[0]['count'];

    //                 $sql_user = "Select * from incentive_add where
    //                FIND_IN_SET('$driver_id',driver_id)
    //                 and '$date' between start_date and end_date";
    //                 $query_user = $this->db->query($sql_user);
    //                 $setting_data = $query_user->row();
    //                 if (!empty($setting_data)) {
    //                     $max_day = $setting_data->end_date;
    //                     $inc_id = $setting_data->id;

    //                     $amount = $setting_data->amount;
    //                     $no_trips = $setting_data->trips;

    //                     $incentive_date = $data[0]['incentive_date'];

    //                     $data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                     $wallet_amount = $data1[0]['wallet_amount'];
    //                     $total = $wallet_amount + $amount;

    //                     if ($count == $no_trips) {

    //                         date_default_timezone_set("Asia/Calcutta");

    //                         $time = (date("H:i:A"));

    //                         $date = date("Y-m-d");
    //                         $userData = array(
    //                             'driver_id' => $driver_id,
    //                             'balance' => $total,
    //                             'Note' => 'Incentive Bonus',
    //                             'incentive_status' => 1,
    //                             'number_trips' => $no_trips,
    //                             'from_date' => $incentive_date,
    //                             'to_date' => $max_day,
    //                             'date_added' => $date,
    //                             'incentive_id' => $inc_id,

    //                             'time' => $time,

    //                         );

    //                         $insert = $this->db->insert("wallet_transaction", $userData);

    //                         $condition = array('driver_id' => $driver_id);

    //                         $this->db->where($condition);

    //                         $this->db->delete('rides_complete');

    //                         // "UPDATE bookingdetails SET accept_reject='$accept_reject',assigned_for='$driver_id' WHERE id = " .$booking_id );

    //                         $sql_accept = $this->db->query(
    //                             "UPDATE driver_details SET wallet_amount='$total' WHERE id = " . $driver_id
    //                         );
    //                     }
    //                 }

    //                 $reffer_earn = "Select * from refferal_setting where type='Driver' ";
    //                 $query_reffer_earn = $this->db->query($reffer_earn);
    //                 $setting_reffer_earn = $query_reffer_earn->row();

    //                 $refferal_amount = $setting_reffer_earn->refferal_amount;

    //                 $reffer_amount = $setting_reffer_earn->reffer_amount;
    //                 $minimum_booking_reffer = $setting_reffer_earn->minimum_booking_reffer;

    //                 if ($count == $minimum_booking_reffer) {

    //                     $reffer_data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                     if (!empty($reffer_data1[0]['friends_code'])) {
    //                         $friend_code_check = $this->dynamic_model->getdatafromtable('driver_details', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                         if (!empty($friend_code_check)) {
    //                             $wallet_amount = $data1[0]['wallet_amount'];
    //                             $total_reffer = $wallet_amount + $reffer_amount;

    //                             $userData_reffer1 = array(
    //                                 'driver_id' => $driver_id,
    //                                 'balance' => $total_reffer,
    //                                 'Note' => 'Reffer And Earn Bonus',
    //                                 'refferal_status' => '1',

    //                                 'sign' => '+'

    //                             );

    //                             /*  $insert = $this->db->insert("wallet_transaction", $userData_reffer1);
    //                                 $sql_accept1 = $this->db->query( "UPDATE driver_details SET wallet_amount='$total_reffer' WHERE id = " . $driver_id
    //                             );*/
    //                             $reffer_data2 = $this->dynamic_model->getdatafromtable('driver_details', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                             $wallet_amount1 = $reffer_data2[0]['wallet_amount'];
    //                             $total_reffer1 = $wallet_amount1 + $refferal_amount;

    //                             date_default_timezone_set("Asia/Calcutta");
    //                             $time = (date("H:i:A"));
    //                             $date = date("Y-m-d");
    //                             $userData_reffer = array(
    //                                 'driver_id' => $reffer_data2[0]['id'],
    //                                 'balance' => $total_reffer1,
    //                                 'Note' => 'Reffer And Earn Bonus',
    //                                 'reffera_id' => $driver_id,
    //                                 'refferal_status' => '2',
    //                                 'time' => $time,
    //                                 'date_added' => $date,
    //                                 'sign' => '+'
    //                             );

    //                             $insert = $this->db->insert("wallet_transaction", $userData_reffer);

    //                             $sql_accept = $this->db->query(
    //                                 "UPDATE driver_details SET wallet_amount='$total_reffer1' WHERE id = " . $reffer_data2[0]['id']
    //                             );
    //                         }
    //                     }
    //                 }
    //             }
    //             if ($accept_reject == 1) {


    //                 date_default_timezone_set("Asia/Calcutta");
    //                 $date_added = (date("Y-m-d H:i:s"));
    //                 $booking_data = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id, "status" => 'Cancelled'));


    //                 if (empty($booking_data)) {

    //                     $booking_data1 = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

    //                     // $vehicle_id = $this->db->where('vendor_id', $driver_id)->get('vehicles')->row()->id ?? 0;
    //                     $vehicle_id = $booking_data1[0]['vehicle_id'] ?? 0;

    //                     $sql_accept = $this->db->query(
    //                         "UPDATE bookingdetails SET accept_reject='$accept_reject',assigned_for='$driver_id', vehicle_id='$vehicle_id', date_added='$date_added' WHERE id = " . $booking_id
    //                     );
    //                     if ($sql_accept) {
    //                         $data_user = $booking_data1[0]['user_id'];
    //                         $sql_user = "Select * from userdetails where id=$data_user";
    //                         $query_user = $this->db->query($sql_user);
    //                         $user_data = $query_user->row();

    //                         $user_name = $user_data->username;
    //                         $user_id = $user_data->id;
    //                         $sql_driver = "Select * from driver_details where id=$driver_id";
    //                         $query_driver = $this->db->query($sql_driver);
    //                         $driver_data = $query_driver->row();
    //                         $query = $this->db->query("SELECT * FROM bookingdetails where id = " . $booking_id);
    //                         $book = $query->result_array();

    //                         $book_id = $book[0]['id'];

    //                         $name = $driver_data->user_name;
    //                         $phone = $driver_data->phone;
    //                         $driver_id = $driver_data->id;


    //                         $fcm_ids = $user_data->device_id;

    //                         $title = 'Ride Accepted';
    //                         $msg = "Hello $user_name Your Ride Accepted By $name Please Contact $phone";

    //                         $fcmMsg = array(
    //                             'title' => $title,
    //                             'body' => $msg,
    //                             'android' => array(
    //                                 'channelId' => 'high_importance_channel',
    //                                 'importance' => 'high',
    //                                 'priority' => 'high',
    //                             ),

    //                             'actionButtons' => array(
    //                                 array(
    //                                     'key' => 'Accept',
    //                                     'label' => 'Accept',
    //                                     'autoCancel' => 'true',
    //                                     'buttonType' => 'InputField',
    //                                 ),

    //                                 array(
    //                                     'key' => 'Reject',
    //                                     'label' => 'Reject',
    //                                     'autoCancel' => 'true',
    //                                     'buttonType' => 'InputField',
    //                                 ),
    //                             ),

    //                         );

    //                         $noti = array("title" => $title, "message" => $msg, "user_id" => @$user_id, "booking_id" => $booking_id);
    //                         $this->db->insert("notification_message", $noti);

    //                         send_notification($fcmMsg, $fcm_ids, $data);

    //                         $this->response([

    //                             'status' => true,

    //                             'message' => 'Ride Accepted Successfully',

    //                         ], REST_Controller::HTTP_OK);
    //                     } else {
    //                         $this->response([

    //                             'status' => false,

    //                             'message' => 'Server Error',

    //                         ], REST_Controller::HTTP_OK);
    //                     }
    //                 } else {
    //                     $this->response([

    //                         'status' => false,

    //                         'message' => 'Ride Cancel',

    //                     ], REST_Controller::HTTP_OK);
    //                 }
    //             } else if ($accept_reject == 2) {

    //                 $this->response([

    //                     'status' => false,

    //                     'message' => 'You Have Reject Ride',

    //                 ], REST_Controller::HTTP_OK);
    //             }
    //             if ($accept_reject == 3) {

    //                 $this->response([

    //                     'status' => true,

    //                     'message' => 'You Have Complete Ride',

    //                 ], REST_Controller::HTTP_OK);
    //             }
    //         } else {

    //             $this->response([

    //                 'status' => false,

    //                 'message' => 'Ride Accept Another Driver',

    //             ], REST_Controller::HTTP_OK);
    //         }
    //     }
    // }

    // This Api Confidencial do it at your own risk




    // public function complete_ride_driver_post()
    // {
    //     $booking_id = $this->post('booking_id');
    //     $accept_reject = $this->post('accept_reject');
    //     $driver_id = $this->post('driver_id');
    //     $otp = $this->post('otp');
    //     $distance = $this->post('extra_distance') ?? 0;
    //     $type = $this->post('type');
    //     $time = ceil(floatval($this->post('extra_time') ?? 0));
    //     $settings = $this->db->get('settings')->row_array();

    //     $admin_percentage = $settings['admin_commision'] ?? 10;

    //     if (empty($booking_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Booking Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($accept_reject)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Accept Reject Status Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($driver_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Driver Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else {

    //         $sql_driver = "Select * from bookingdetails where id=$booking_id";
    //         $query_driver = $this->db->query($sql_driver);
    //         $booking_data = $query_driver->row();

    //         // $booking_data->vehicle_id;

    //         $carModelId = $booking_data->vehicle_id;
    //         $city_id = $booking_data->city_id;

    //         $car = $this->db->where('id', $carModelId)->get('car_model')->row();

    //         $city_rates = $this->db->where('id', $city_id)->where('car_model_id', $carModelId)->where('status', '1')->get('city')->row();

    //         if ($city_rates) {
    //             $over_time_amount = $city_rates->overtime_rate ?? $settings['over_time_amount'];
    //         } else {
    //             $over_time_amount = $car->per_hour_overtime_charges ? $car->per_hour_overtime_charges : $settings['over_time_amount'];
    //         }

    //         $booking_otp = $booking_data->start_otp;
    //         if (($accept_reject != 3) || ($booking_otp != $otp)) {

    //             $this->response([

    //                 'status' => false,

    //                 'message' => 'OTP invalid',

    //             ], REST_Controller::HTTP_OK);
    //         } else {

    //             $sql = "Select * from bookingdetails where id=$booking_id";
    //             $query = $this->db->query($sql);
    //             $data = $query->row();

    //             $hours = $data->hours;
    //             $paid_amount = $data->amount ?? 0;

    //             // Calculate charges based on API parameters and city/car rates
    //             $per_km_rate = 0;
    //             if ($city_rates) {
    //                 $per_km_rate = $city_rates->per_km_rate ?? 0;
    //             } else {
    //                 $per_km_rate = $car->per_km_charge ?? $settings['per_km_charge'] ?? 0;
    //             }

    //             $extra_time_charge = (!empty($time)) ? ($time * $over_time_amount) : 0;
    //             $extra_km_charge = (!empty($distance)) ? ($distance * $per_km_rate) : 0;

    //             date_default_timezone_set("Asia/Calcutta");

    //             $date_added = date("Y-m-d H:i:s");

    //             $add_on_charge = '0';

    //             if (!empty($data)) {

    //                 if ($distance == '0' && $time == '0') {
    //                     $add_on_distance = '0';
    //                     $add_on_time = '0';
    //                     $final_amount = $paid_amount;
    //                 } elseif (!empty($time)) {
    //                     $add_on_time = $time;
    //                     $time_charger = $over_time_amount;
    //                     $add_on_charge =  $time * $over_time_amount;
    //                     $final_amount = $paid_amount + $add_on_charge;
    //                 } else {
    //                     $add_on_distance = '0';
    //                     $add_on_time = '0';
    //                     $add_on_charge = '0';
    //                     $final_amount = $paid_amount;
    //                 }

    //                 if ($accept_reject == 3) {

    //                     date_default_timezone_set("Asia/Calcutta");

    //                     $start_time = date('h:i:s');
    //                     // $date_added = date("Y-m-d H:i:s");


    //                     // $uploaded_images = array();

    //                     // if (!empty($_FILES["ride_images"]["tmp_name"][0])) {
    //                     //     $uploads_dir = './upload/ride_images';

    //                     //     if (!is_dir($uploads_dir)) {
    //                     //         mkdir($uploads_dir, 0777, TRUE);
    //                     //     }

    //                     //     $files = $_FILES["ride_images"];
    //                     //     $files_count = count($_FILES["ride_images"]["name"]);

    //                     //     for ($i = 0; $i < $files_count; $i++) {
    //                     //         if (!empty($files["tmp_name"][$i])) {
    //                     //             $tmp_name = $files["tmp_name"][$i];
    //                     //             $temp = explode(".", $files["name"][$i]);
    //                     //             $new_filename = 'ride_image_' . $booking_id . '_' . time() . '_' . $i . '.' . end($temp);

    //                     //             if (move_uploaded_file($tmp_name, "$uploads_dir/$new_filename")) {
    //                     //                 $uploaded_images[] = 'upload/ride_images/' . $new_filename;
    //                     //             }
    //                     //         }
    //                     //     }
    //                     // }

    //                     // $ride_images_string = !empty($uploaded_images) ? implode(',', $uploaded_images) : '';

    //                     $uploaded_images = [];

    //                     if (!empty($_FILES['ride_complete_images']['name'][0])) {

    //                         $uploads_dir = FCPATH . 'upload/ride_images/';

    //                         if (!is_dir($uploads_dir)) {
    //                             mkdir($uploads_dir, 0777, true);
    //                         }

    //                         foreach ($_FILES['ride_complete_images']['tmp_name'] as $key => $tmp_name) {

    //                             $filename = $_FILES['ride_complete_images']['name'][$key];
    //                             $ext = pathinfo($filename, PATHINFO_EXTENSION);

    //                             $new_filename = 'ride_' . $booking_id . '_' . time() . '_' . $key . '.' . $ext;

    //                             if (move_uploaded_file($tmp_name, $uploads_dir . $new_filename)) {

    //                                 $uploaded_images[] = 'upload/ride_images/' . $new_filename;

    //                             }
    //                         }
    //                     }

    //                     $ride_images_string = implode(',', $uploaded_images);


    //                     $update_images = $this->db->where('id', $booking_id)
    //                         ->update('bookingdetails', ['ride_complete_images' => $ride_images_string]);


                        

    //                     $sql_acceptdata = [
    //                         'payment_status'    => 1,
    //                         'accept_reject'     => $accept_reject,
    //                         'amount'            => $final_amount,
    //                         'assigned_for'      => $driver_id,
    //                         'end_time'          => $start_time,
    //                         // 'date_added'        => $date_added,
    //                         'extra_time'        => $time,
    //                         'extra_time_charge' => $add_on_charge,
    //                         'status'            => 'complete',
    //                         'admin_percentage'  => $admin_percentage
    //                     ];

    //                     $this->db->where('id', $booking_id);
    //                     $sql_accept = $this->db->update('bookingdetails', $sql_acceptdata);





    //                     $bool_det = "Select * from bookingdetails where id=$booking_id";
    //                     $query_book = $this->db->query($bool_det);
    //                     $admin_com = $query_book->row_array();

    //                     $base_amount = $admin_com['base_fare'];

    //                     // $admin_commision = ($admin_com['gst_amount'] + $admin_com['platfarm_charge']) ?? 0;
    //                     $admin_commission_amount = ($base_amount * $admin_percentage) / 100;



    //                     $sql_accept = $this->db->query("UPDATE adminlogin SET balance = balance + '$admin_commission_amount' WHERE id = 1");

    //                     $transaction = $admin_com['transaction'];
    //                     $user_id = $admin_com['user_id'];
    //                     $uneaque_id = $admin_com['uneaque_id'];

    //                     $booking_amount = $admin_com['amount'];

    //                     $user_id = @$admin_com['user_id'];

    //                     $userData1 = array(
    //                         'user_id' => $user_id,
    //                         'booking_id' => $booking_id,
    //                         'ride_status' => 'Complete',

    //                     );

    //                     $insert = $this->db->insert("rides_complete", $userData1);

    //                     $extra_amount = 0;

    //                     if ($admin_commision) {

    //                         $final_commision = $admin_commission_amount;

    //                         $driver_amo = $admin_com['amount'] - $final_commision - $admin_com['gst_amount'];

    //                         $driver_wallet = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));
    //                         $wallet_amount1_dri = $driver_wallet[0]['wallet_amount'] + $admin_com['amount'];
    //                         $deduct_amount = $wallet_amount1_dri - $final_commision;

    //                         date_default_timezone_set("Asia/Calcutta");

    //                         $time = date("H:i:A");

    //                         $date = date("Y-m-d");

    //                         $userData_reffer = array(
    //                             'driver_id' => $driver_id,
    //                             'balance' => $final_commision,
    //                             'Note' => 'Deduct Admin Commission',
    //                             'date_added' => $date,
    //                             'time' => $time,
    //                             'incentive_status' => 0,
    //                             'incentive_bounus_status' => 0,
    //                             'booking_trip' => 0,
    //                         );
    //                         $insert = $this->db->insert("wallet_transaction", $userData_reffer);
    //                         //    print_r($this->db->last_query());die;
    //                         $sql_accept = $this->db->query("UPDATE driver_details SET wallet_amount='$deduct_amount' WHERE id = " . $driver_id);
    //                     }

    //                     date_default_timezone_set("Asia/Calcutta");

    //                     // $date_added = (date("Y-m-d H:i:s"));

    //                     // $this->db->query("UPDATE bookingdetails SET admin_commision='$final_commision' WHERE id = " . $booking_id);

    //                     $query_wallet_book = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");

    //                     $wallet_book_total = $query_wallet_book->row_array();
    //                     $total_balance_book = 0;
    //                     if (!empty($wallet_book_total)) {
    //                         $total_balance_book = $wallet_book_total['total_balance'];
    //                     }

    //                     $transaction = $admin_com['transaction'] ?? time();
    //                     $total_book_amo = $total_balance_book;
    //                     if ($transaction != 'Cash') {
    //                         $total_book_amo = (float) $total_balance_book + (float) $driver_amo + (float) $add_on_charge;
    //                     }
    //                     $book_id = $admin_com['id'];
    //                     date_default_timezone_set("Asia/Calcutta");
    //                     $time = (date("H:i:A"));
    //                     $date = date("Y-m-d");
    //                     $userData = array(
    //                         'driver_id' => $driver_id,
    //                         'balance' => $driver_amo,
    //                         'Note' => "You Have Complete Ride Booking id $book_id Amount $driver_amo",
    //                         'total_balance' => $total_book_amo,
    //                         'booking_trip' => 1,
    //                         'date_added' => $date,
    //                         'time' => $time,
    //                     );

    //                     $insert = $this->db->insert("wallet_transaction", $userData);

    //                     if ($add_on_charge != 0) {
    //                         $userData_addon = array(
    //                             'driver_id' => $driver_id,
    //                             'balance' => $add_on_charge,
    //                             'Note' => "You Recieved extra amount for Booking id $book_id Amount $add_on_charge",
    //                             'total_balance' => $total_book_amo,
    //                             'booking_trip' => 1,
    //                             'date_added' => $date,
    //                             'time' => $time,
    //                         );
    //                         $insert = $this->db->insert("wallet_transaction", $userData_addon);
    //                     }


    //                     // Refferal Code start here 

    //                     // for user to user
    //                     $user_id = $admin_com['user_id'];
    //                     $user = $this->db->get_where('userdetails', ['id' => $user_id])->row_array();

    //                     if ($user['first_order'] == "0" && !empty($user['friends_code']) && !empty($user['referral_enabled'])) {
    //                         $ref_settings = $this->db->get_where('refferal_setting', [
    //                             'is_enabled' => 1,
    //                             'type' => 'User'
    //                         ])->row_array();

    //                         if (!empty($ref_settings)) {
    //                             $min_bookings = intval($ref_settings['minimum_booking_reffer']);
    //                             $referral_amount = floatval($ref_settings['refferal_amount']);
    //                             $friend_amount = floatval($ref_settings['reffer_amount']);
    //                             $no_person = intval($ref_settings['no_person']);

    //                             $referral_user = $this->db->get_where('userdetails', ['referral_code' => $user['friends_code']])->row_array();

    //                             if (!empty($referral_user)) {
    //                                 $referral_id = $referral_user['id'];
    //                                 $friend_id = $user_id;

    //                                 $existing_referral = $this->db->get_where('referral_history', [
    //                                     'referral_id' => $referral_id,
    //                                     'friend_id' => $friend_id
    //                                 ])->row_array();

    //                                 $insert_data = [
    //                                     'referral_id' => $referral_id,
    //                                     'friend_id' => $friend_id,
    //                                     'ride_id' => $booking_id,
    //                                     'referral_bonus' => $referral_amount,
    //                                     'friend_bonus' => $friend_amount,
    //                                     'status' => 'rewarded',
    //                                     'created_at' => date('Y-m-d H:i:s'),
    //                                 ];

    //                                 if ($existing_referral) {
    //                                     $this->db->where('id', $existing_referral['id']);
    //                                     $this->db->update('referral_history', $insert_data);
    //                                 } else {
    //                                     $this->db->insert('referral_history', $insert_data);
    //                                 }

    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $referral_amount, false)
    //                                     ->where('id', $referral_id)
    //                                     ->update('userdetails');

    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $friend_amount, false)
    //                                     ->where('id', $friend_id)
    //                                     ->update('userdetails');

    //                                 $this->db->where('id', $friend_id)->update('userdetails', ['first_order' => 1]);
    //                             }
    //                         }
    //                     }

    //                     // for user to user end here 


    //                     // for driver to driver start here 


    //                     // Check if driver referral bonus applies
    //                     $driver = $this->db->get_where('driver_details', ['id' => $driver_id])->row_array();

    //                     // echo "<pre>";
    //                     // print_r($driver);
    //                     // die;

    //                     if (!empty($driver) && $driver['first_order'] == "0" && !empty($driver['friends_code']) && !empty($driver['referral_enabled'])) {


    //                         $driver_ref_settings = $this->db->get_where('refferal_setting', [
    //                             'is_enabled' => 1,
    //                             'type' => 'Driver'
    //                         ])->row_array();

    //                         if (!empty($driver_ref_settings)) {
    //                             $min_bookings_driver = intval($driver_ref_settings['minimum_booking_reffer']);
    //                             $referral_amount_driver = floatval($driver_ref_settings['refferal_amount']);
    //                             $friend_amount_driver = floatval($driver_ref_settings['reffer_amount']);
    //                             $no_person_driver = intval($driver_ref_settings['no_person']);

    //                             $referral_driver = $this->db->get_where('driver_details', ['referral_code' => $driver['friends_code']])->row_array();

    //                             if (!empty($referral_driver)) {
    //                                 $referral_id_driver = $referral_driver['id'];
    //                                 $friend_id_driver = $driver_id;

    //                                 $existing_referral_driver = $this->db->get_where('referral_history', [
    //                                     'referral_id' => $referral_id_driver,
    //                                     'friend_id' => $friend_id_driver
    //                                 ])->row_array();

    //                                 $insert_data_driver = [
    //                                     'referral_id' => $referral_id_driver,
    //                                     'friend_id' => $friend_id_driver,
    //                                     'ride_id' => $booking_id,
    //                                     'type' => 'Driver',
    //                                     'referral_bonus' => $referral_amount_driver,
    //                                     'friend_bonus' => $friend_amount_driver,
    //                                     'status' => 'rewarded',
    //                                     'created_at' => date('Y-m-d H:i:s'),
    //                                 ];

    //                                 if ($existing_referral_driver) {
    //                                     $this->db->where('id', $existing_referral_driver['id']);
    //                                     $this->db->update('referral_history', $insert_data_driver);

    //                                     $referral_id = $existing_referral_driver['id'];
    //                                 } else {
    //                                     $this->db->insert('referral_history', $insert_data_driver);
    //                                     $referral_id = $this->db->insert_id();
    //                                 }


    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $referral_amount_driver, false)
    //                                     ->where('id', $referral_id_driver)
    //                                     ->update('driver_details');

    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $friend_amount_driver, false)
    //                                     ->where('id', $friend_id_driver)
    //                                     ->update('driver_details');

    //                                 $this->db->where('id', $friend_id_driver)->update('driver_details', ['first_order' => 1]);

    //                                 $date = date("Y-m-d");
    //                                 $time = date("H:i:A");

    //                                 // Referrer bonus transaction
    //                                 $this->db->insert('wallet_transaction', [
    //                                     'driver_id' => $referral_id_driver,
    //                                     'balance' => $referral_amount_driver,
    //                                     'Note' => "Referral Bonus from friend driver $friend_id_driver",
    //                                     'date_added' => $date,
    //                                     'time' => $time,
    //                                     'booking_trip ' => 0,
    //                                     'reffera_id ' => $referral_id
    //                                 ]);

    //                                 // Friend bonus transaction
    //                                 $this->db->insert('wallet_transaction', [
    //                                     'driver_id' => $friend_id_driver,
    //                                     'balance' => $friend_amount_driver,
    //                                     'Note' => "Referral Bonus for joining",
    //                                     'date_added' => $date,
    //                                     'time' => $time,
    //                                     'booking_trip ' => 0,
    //                                     'reffera_id ' => $referral_id
    //                                 ]);
    //                             }
    //                         }
    //                     }



    //                     // for driver to driver end here 






    //                     $data = $admin_com;

    //                     $data_user = $data['user_id'];
    //                     $sql_user = "Select * from userdetails where id=$data_user";
    //                     $query_user = $this->db->query($sql_user);
    //                     $user_data = $query_user->row();
    //                     $user_name = $user_data->username;


    //                     $fcm_ids[0][] = $user_data->device_id;

    //                     if ($type == 'Rental Booking') {
    //                         $msg = "Your ride completed Please Make Payment";
    //                     } else {
    //                         $msg = "Your ride completed";
    //                     }
    //                     $fcmMsg = array(
    //                         'title' => 'Complete',
    //                         'body' => $msg,
    //                         'android' => array(
    //                             'channelId' => 'high_importance_channel',
    //                             'importance' => 'high',
    //                             'priority' => 'high',
    //                         ),
    //                     );
    //                     send_notification($fcmMsg, $fcm_ids, $data);

    //                     if ($sql_accept) {

    //                         $this->response([

    //                             'status' => true,

    //                             'message' => 'You Have Complete Ride',

    //                         ], REST_Controller::HTTP_OK);
    //                     } else {

    //                         $this->response([

    //                             'status' => true,

    //                             'message' => 'Server Error',

    //                         ], REST_Controller::HTTP_OK);
    //                     }
    //                 } else {

    //                     $this->response([

    //                         'status' => true,

    //                         'message' => 'status not correct',

    //                     ], REST_Controller::HTTP_OK);
    //                 }
    //             } else {

    //                 $this->response([

    //                     'status' => true,

    //                     'message' => 'Booking Not Found',

    //                 ], REST_Controller::HTTP_OK);
    //             }

    //             // }

    //         }
    //     }
    // }

    // public function complete_ride_driver_post()
    // {
       
    //     $booking_id = $this->post('booking_id');
    //     $accept_reject = $this->post('accept_reject');
    //     $driver_id = $this->post('driver_id');
    //     $otp = $this->post('otp');
    //     $distance = $this->post('extra_distance') ?? 0;
    //     $type = $this->post('type');
    //     $time = ceil(floatval($this->post('extra_time') ?? 0));
    //     $settings = $this->db->get('settings')->row_array();

    //     $admin_percentage = $settings['admin_commision'] ?? 10;



    //     if (empty($booking_id)) {
    //         $this->response([
    //             'status' => false,
    //             'message' => 'Booking Id Required',
    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($accept_reject)) {
    //         $this->response([
    //             'status' => false,
    //             'message' => 'Accept Reject Status Required',
    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($driver_id)) {
    //         $this->response([
    //             'status' => false,
    //             'message' => 'Driver Id Required',
    //         ], REST_Controller::HTTP_OK);
    //     } else {

    //         $sql_driver = "Select * from bookingdetails where id=$booking_id";
    //         $query_driver = $this->db->query($sql_driver);
    //         $booking_data = $query_driver->row();

    //         $carModelId = $booking_data->vehicle_id;
    //         $city_id = $booking_data->city_id;
    //         $car = $this->db->where('id', $carModelId)->get('car_model')->row();
    //         $city_rates = $this->db->where('id', $city_id)->where('car_model_id', $carModelId)->where('status', '1')->get('city')->row();
    //         if ($city_rates) {
    //             $over_time_amount = $city_rates->overtime_rate ?? $settings['over_time_amount'];
    //         } else {
    //             $over_time_amount = $car->per_hour_overtime_charges ? $car->per_hour_overtime_charges : $settings['over_time_amount'];
    //         }
    //         $booking_otp = $booking_data->start_otp;
    //         if (($accept_reject != 3) || ($booking_otp != $otp)) {
    //             $this->response([
    //                 'status' => false,
    //                 'message' => 'OTP invalid',
    //             ], REST_Controller::HTTP_OK);
    //         } else {

    //             $sql = "Select * from bookingdetails where id=$booking_id";
    //             $query = $this->db->query($sql);
    //             $data = $query->row();
    //             $hours = $data->hours;
    //             $paid_amount = $data->amount ?? 0;

    //             // Calculate charges based on API parameters and city/car rates
    //             $per_km_rate = 0;
    //             if ($city_rates) {
    //                 $per_km_rate = $city_rates->per_km_rate ?? 0;
    //             } else {
    //                 $per_km_rate = $car->per_km_charge ?? $settings['per_km_charge'] ?? 0;
    //             }

    //             $extra_time_charge = (!empty($time)) ? ($time * $over_time_amount) : 0;
    //             $extra_km_charge = (!empty($distance)) ? ($distance * $per_km_rate) : 0;
    //             date_default_timezone_set("Asia/Calcutta");
    //             $date_added = date("Y-m-d H:i:s");
    //             $add_on_charge = '0';
    //             if (!empty($data)) {

    //                 if ($distance == '0' && $time == '0') {
    //                     $add_on_distance = '0';
    //                     $add_on_time = '0';
    //                     $final_amount = $paid_amount;
    //                 } elseif (!empty($time)) {
    //                     $add_on_time = $time;
    //                     $time_charger = $over_time_amount;
    //                     $add_on_charge =  $time * $over_time_amount;
    //                     $final_amount = $paid_amount + $add_on_charge;
    //                 } else {
    //                     $add_on_distance = '0';
    //                     $add_on_time = '0';
    //                     $add_on_charge = '0';
    //                     $final_amount = $paid_amount;
    //                 }

    //                 if ($accept_reject == 3) {
    //                     date_default_timezone_set("Asia/Calcutta");
    //                     $start_time = date('h:i:s');
    //                     // $date_added = date("Y-m-d H:i:s");
                      
    //                     $uploaded_images = [];
    //                     if (!empty($_FILES['ride_complete_images']['name'][0])) {
    //                         $uploads_dir = FCPATH . 'upload/ride_images/';
    //                         if (!is_dir($uploads_dir)) {
    //                             mkdir($uploads_dir, 0777, true);
    //                         }
    //                         foreach ($_FILES['ride_complete_images']['tmp_name'] as $key => $tmp_name) {
    //                             $filename = $_FILES['ride_complete_images']['name'][$key];
    //                             $ext = pathinfo($filename, PATHINFO_EXTENSION);
    //                             $new_filename = 'ride_' . $booking_id . '_' . time() . '_' . $key . '.' . $ext;
    //                             if (move_uploaded_file($tmp_name, $uploads_dir . $new_filename)) {
    //                                 $uploaded_images[] = 'upload/ride_images/' . $new_filename;
    //                             }
    //                         }
    //                     }

    //                     $ride_images_string = implode(',', $uploaded_images);
    //                     $update_images = $this->db->where('id', $booking_id)
    //                         ->update('bookingdetails', ['ride_complete_images' => $ride_images_string]);
                      
    //                     $sql_acceptdata = [
    //                         'payment_status'    => 1,
    //                         'accept_reject'     => $accept_reject,
    //                         'amount'            => $final_amount,
    //                         'assigned_for'      => $driver_id,
    //                         'end_time'          => $start_time,
    //                         // 'date_added'        => $date_added,
    //                         'extra_time'        => $time,
    //                         'extra_time_charge' => $add_on_charge,
    //                         'status'            => 'complete',
    //                         'admin_percentage'  => $admin_percentage
    //                     ];

    //                     $this->db->where('id', $booking_id);
    //                     $sql_accept = $this->db->update('bookingdetails', $sql_acceptdata);

    //                     $bool_det = "Select * from bookingdetails where id=$booking_id";
    //                     $query_book = $this->db->query($bool_det);
    //                     $admin_com = $query_book->row_array();
    //                     $base_amount = $admin_com['base_fare'];
                      
    //                     $admin_commission_amount = ($base_amount * $admin_percentage) / 100;
    //                     $sql_accept = $this->db->query("UPDATE adminlogin SET balance = balance + '$admin_commission_amount' WHERE id = 1");
    //                     $transaction = $admin_com['transaction'];
    //                     $user_id = $admin_com['user_id'];
    //                     $uneaque_id = $admin_com['uneaque_id'];
    //                     $booking_amount = $admin_com['amount'];
    //                     $user_id = @$admin_com['user_id'];
    //                     $userData1 = array(
    //                         'user_id' => $user_id,
    //                         'booking_id' => $booking_id,
    //                         'ride_status' => 'Complete',
    //                     );

    //                     $insert = $this->db->insert("rides_complete", $userData1);
    //                     $extra_amount = 0;

    //                     // Deduct commission + GST from driver wallet for Cash payments
    //                     $payment_media = strtolower(trim($admin_com['payment_media'] ?? ''));
    //                     if ($payment_media == 'cash') {
    //                         $commission_amount = floatval($admin_com['admin_commision'] ?? 0);
    //                         $gst_amount = floatval($admin_com['gst_amount'] ?? 0);
    //                         $total_deduction = $commission_amount + $gst_amount;

    //                         if ($total_deduction > 0) {
    //                             // Get current driver wallet balance
    //                             $driver_wallet = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));
    //                             $current_wallet = floatval($driver_wallet[0]['wallet_amount']);
    //                             $new_wallet_balance = $current_wallet - $total_deduction;

    //                             // Create wallet_transaction entry for commission deduction
    //                             date_default_timezone_set("Asia/Calcutta");
    //                             $time = date("H:i:A");
    //                             $date = date("Y-m-d");
    //                             $datetime = date("Y-m-d H:i:s");

    //                             $userData_commission = array(
    //                                 'driver_id' => $driver_id,
    //                                 'user_id' => 0,
    //                                 'booking_id' => $booking_id,
    //                                 'cr_dr' => '-1',  // -1 for debit/deduction
    //                                 'Note' => 'Commission (' . $commission_amount . ') + GST (' . $gst_amount . ') deducted for booking ' . $booking_id,
    //                                 'balance' => $new_wallet_balance,
    //                                 'mid' => '',
    //                                 'txn_id' => 'COMMISSION_' . $booking_id . '_' . time(),
    //                                 'txn_amount' => $total_deduction,
    //                                 'payment_mode' => 'Cash',
    //                                 'currency' => 'INR',
    //                                 'txn_date' => $datetime,
    //                                 'status' => 'TXN_SUCCESS',
    //                                 'respcode' => '01',
    //                                 'respmsg' => 'Commission Deducted',
    //                                 'gateway_name' => 'INTERNAL',
    //                                 'bank_txn_id' => '',
    //                                 'bank_name' => '',
    //                                 'checksumhash' => '',
    //                                 'date_added' => $datetime,
    //                                 'date_modified' => $datetime,
    //                                 'time' => $time,
    //                                 'incentive_status' => 0,
    //                                 'incentive_bounus_status' => 0,
    //                                 'booking_trip' => 0,
    //                             );
    //                             $insert = $this->db->insert("wallet_transaction", $userData_commission);
                                
    //                             // Update driver wallet balance
    //                             $sql_accept = $this->db->query("UPDATE driver_details SET wallet_amount='$new_wallet_balance' WHERE id = " . $driver_id);
                                
    //                             // Log for debugging
    //                             error_log("[COMMISSION DEDUCTION] Booking: $booking_id, Driver: $driver_id, Deducted: $total_deduction (Commission: $commission_amount, GST: $gst_amount), New Balance: $new_wallet_balance");
    //                         }
    //                     }

    //                     date_default_timezone_set("Asia/Calcutta");
                       
    //                     $query_wallet_book = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");
    //                     $wallet_book_total = $query_wallet_book->row_array();
    //                     $total_balance_book = 0;
    //                     if (!empty($wallet_book_total)) {
    //                         $total_balance_book = $wallet_book_total['total_balance'];
    //                     }

    //                     $transaction = $admin_com['transaction'] ?? time();
    //                     $total_book_amo = $total_balance_book;
    //                     if ($transaction != 'Cash') {
    //                         $total_book_amo = (float) $total_balance_book + (float) $driver_amo + (float) $add_on_charge;
    //                     }
    //                     $book_id = $admin_com['id'];
    //                     date_default_timezone_set("Asia/Calcutta");
    //                     $time = (date("H:i:A"));
    //                     $date = date("Y-m-d");
    //                     $userData = array(
    //                         'driver_id' => $driver_id,
    //                         'balance' => $driver_amo,
    //                         'Note' => "You Have Complete Ride Booking id $book_id Amount $driver_amo",
    //                         'total_balance' => $total_book_amo,
    //                         'booking_trip' => 1,
    //                         'date_added' => $date,
    //                         'time' => $time,
    //                     );

    //                     $insert = $this->db->insert("wallet_transaction", $userData);

    //                     if ($add_on_charge != 0) {
    //                         $userData_addon = array(
    //                             'driver_id' => $driver_id,
    //                             'balance' => $add_on_charge,
    //                             'Note' => "You Recieved extra amount for Booking id $book_id Amount $add_on_charge",
    //                             'total_balance' => $total_book_amo,
    //                             'booking_trip' => 1,
    //                             'date_added' => $date,
    //                             'time' => $time,
    //                         );
    //                         $insert = $this->db->insert("wallet_transaction", $userData_addon);
    //                     }

                     
    //                     // for user to user
    //                     $user_id = $admin_com['user_id'];
    //                     $user = $this->db->get_where('userdetails', ['id' => $user_id])->row_array();

    //                     if ($user['first_order'] == "0" && !empty($user['friends_code']) && !empty($user['referral_enabled'])) {
    //                         $ref_settings = $this->db->get_where('refferal_setting', [
    //                             'is_enabled' => 1,
    //                             'type' => 'User'
    //                         ])->row_array();

    //                         if (!empty($ref_settings)) {
    //                             $min_bookings = intval($ref_settings['minimum_booking_reffer']);
    //                             $referral_amount = floatval($ref_settings['refferal_amount']);
    //                             $friend_amount = floatval($ref_settings['reffer_amount']);
    //                             $no_person = intval($ref_settings['no_person']);

    //                             $referral_user = $this->db->get_where('userdetails', ['referral_code' => $user['friends_code']])->row_array();

    //                             if (!empty($referral_user)) {
    //                                 $referral_id = $referral_user['id'];
    //                                 $friend_id = $user_id;

    //                                 $existing_referral = $this->db->get_where('referral_history', [
    //                                     'referral_id' => $referral_id,
    //                                     'friend_id' => $friend_id
    //                                 ])->row_array();

    //                                 $insert_data = [
    //                                     'referral_id' => $referral_id,
    //                                     'friend_id' => $friend_id,
    //                                     'ride_id' => $booking_id,
    //                                     'referral_bonus' => $referral_amount,
    //                                     'friend_bonus' => $friend_amount,
    //                                     'status' => 'rewarded',
    //                                     'created_at' => date('Y-m-d H:i:s'),
    //                                 ];

    //                                 if ($existing_referral) {
    //                                     $this->db->where('id', $existing_referral['id']);
    //                                     $this->db->update('referral_history', $insert_data);
    //                                 } else {
    //                                     $this->db->insert('referral_history', $insert_data);
    //                                 }

    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $referral_amount, false)
    //                                     ->where('id', $referral_id)
    //                                     ->update('userdetails');

    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $friend_amount, false)
    //                                     ->where('id', $friend_id)
    //                                     ->update('userdetails');

    //                                 $this->db->where('id', $friend_id)->update('userdetails', ['first_order' => 1]);
    //                             }
    //                         }
    //                     }

                      

    //                     // Check if driver referral bonus applies
    //                     $driver = $this->db->get_where('driver_details', ['id' => $driver_id])->row_array();

    //                     if (!empty($driver) && $driver['first_order'] == "0" && !empty($driver['friends_code']) && !empty($driver['referral_enabled'])) {

    //                         $driver_ref_settings = $this->db->get_where('refferal_setting', [
    //                             'is_enabled' => 1,
    //                             'type' => 'Driver'
    //                         ])->row_array();

    //                         if (!empty($driver_ref_settings)) {
    //                             $min_bookings_driver = intval($driver_ref_settings['minimum_booking_reffer']);
    //                             $referral_amount_driver = floatval($driver_ref_settings['refferal_amount']);
    //                             $friend_amount_driver = floatval($driver_ref_settings['reffer_amount']);
    //                             $no_person_driver = intval($driver_ref_settings['no_person']);

    //                             $referral_driver = $this->db->get_where('driver_details', ['referral_code' => $driver['friends_code']])->row_array();

    //                             if (!empty($referral_driver)) {
    //                                 $referral_id_driver = $referral_driver['id'];
    //                                 $friend_id_driver = $driver_id;

    //                                 $existing_referral_driver = $this->db->get_where('referral_history', [
    //                                     'referral_id' => $referral_id_driver,
    //                                     'friend_id' => $friend_id_driver
    //                                 ])->row_array();

    //                                 $insert_data_driver = [
    //                                     'referral_id' => $referral_id_driver,
    //                                     'friend_id' => $friend_id_driver,
    //                                     'ride_id' => $booking_id,
    //                                     'type' => 'Driver',
    //                                     'referral_bonus' => $referral_amount_driver,
    //                                     'friend_bonus' => $friend_amount_driver,
    //                                     'status' => 'rewarded',
    //                                     'created_at' => date('Y-m-d H:i:s'),
    //                                 ];

    //                                 if ($existing_referral_driver) {
    //                                     $this->db->where('id', $existing_referral_driver['id']);
    //                                     $this->db->update('referral_history', $insert_data_driver);

    //                                     $referral_id = $existing_referral_driver['id'];
    //                                 } else {
    //                                     $this->db->insert('referral_history', $insert_data_driver);
    //                                     $referral_id = $this->db->insert_id();
    //                                 }


    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $referral_amount_driver, false)
    //                                     ->where('id', $referral_id_driver)
    //                                     ->update('driver_details');

    //                                 $this->db->set('wallet_amount', 'wallet_amount + ' . $friend_amount_driver, false)
    //                                     ->where('id', $friend_id_driver)
    //                                     ->update('driver_details');

    //                                 $this->db->where('id', $friend_id_driver)->update('driver_details', ['first_order' => 1]);

    //                                 $date = date("Y-m-d");
    //                                 $time = date("H:i:A");

    //                                 // Referrer bonus transaction
    //                                 $this->db->insert('wallet_transaction', [
    //                                     'driver_id' => $referral_id_driver,
    //                                     'balance' => $referral_amount_driver,
    //                                     'Note' => "Referral Bonus from friend driver $friend_id_driver",
    //                                     'date_added' => $date,
    //                                     'time' => $time,
    //                                     'booking_trip ' => 0,
    //                                     'reffera_id ' => $referral_id
    //                                 ]);

    //                                 // Friend bonus transaction
    //                                 $this->db->insert('wallet_transaction', [
    //                                     'driver_id' => $friend_id_driver,
    //                                     'balance' => $friend_amount_driver,
    //                                     'Note' => "Referral Bonus for joining",
    //                                     'date_added' => $date,
    //                                     'time' => $time,
    //                                     'booking_trip ' => 0,
    //                                     'reffera_id ' => $referral_id
    //                                 ]);
    //                             }
    //                         }
    //                     }

    //                     $data = $admin_com;
    //                     $data_user = $data['user_id'];
    //                     $sql_user = "Select * from userdetails where id=$data_user";
    //                     $query_user = $this->db->query($sql_user);
    //                     $user_data = $query_user->row();
    //                     $user_name = $user_data->username;


    //                     $fcm_ids[0][] = $user_data->device_id;

    //                     if ($type == 'Rental Booking') {
    //                         $msg = "Your ride completed Please Make Payment";
    //                     } else {
    //                         $msg = "Your ride completed";
    //                     }
    //                     $fcmMsg = array(
    //                         'title' => 'Complete',
    //                         'body' => $msg,
    //                         'android' => array(
    //                             'channelId' => 'high_importance_channel',
    //                             'importance' => 'high',
    //                             'priority' => 'high',
    //                         ),
    //                     );
    //                     send_notification($fcmMsg, $fcm_ids, $data);
    //                     if ($sql_accept) {
    //                         $this->response([
    //                             'status' => true,
    //                             'message' => 'You Have Complete Ride',
    //                         ], REST_Controller::HTTP_OK);
    //                     } else {
    //                         $this->response([
    //                             'status' => true,
    //                             'message' => 'Server Error',
    //                         ], REST_Controller::HTTP_OK);
    //                     }
    //                 } else {

    //                     $this->response([

    //                         'status' => true,

    //                         'message' => 'status not correct',

    //                     ], REST_Controller::HTTP_OK);
    //                 }
    //             } else {

    //                 $this->response([

    //                     'status' => true,

    //                     'message' => 'Booking Not Found',

    //                 ], REST_Controller::HTTP_OK);
    //             }

    //             // }

    //         }
    //     }
    // }

    public function complete_ride_driver_post()
    {
        $booking_id = $this->post('booking_id');
        $accept_reject = $this->post('accept_reject');
        $driver_id = $this->post('driver_id');
        $otp = $this->post('otp');
        $distance = $this->post('extra_distance') ?? 0;
        $type = $this->post('type');
        $time = ceil(floatval($this->post('extra_time') ?? 0));
        $settings = $this->db->get('settings')->row_array();

        $admin_percentage = $settings['admin_commision'] ?? 10;

        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($accept_reject)) {

            $this->response([

                'status' => false,

                'message' => 'Accept Reject Status Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($driver_id)) {

            $this->response([

                'status' => false,

                'message' => 'Driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql_driver = "Select * from bookingdetails where id=$booking_id";
            $query_driver = $this->db->query($sql_driver);
            $booking_data = $query_driver->row();

            // $booking_data->vehicle_id;

            $carModelId = $booking_data->vehicle_id;
            $city_id = $booking_data->city_id;

            $car = $this->db->where('id', $carModelId)->get('car_model')->row();

            $city_rates = $this->db->where('id', $city_id)->where('car_model_id', $carModelId)->where('status', '1')->get('city')->row();

            if ($city_rates) {
                $over_time_amount = $city_rates->overtime_rate ?? $settings['over_time_amount'];
            } else {
                $over_time_amount = $car->per_hour_overtime_charges ? $car->per_hour_overtime_charges : $settings['over_time_amount'];
            }

            $booking_otp = $booking_data->start_otp;
            if (($accept_reject != 3) || ($booking_otp != $otp)) {

                $this->response([

                    'status' => false,

                    'message' => 'OTP invalid',

                ], REST_Controller::HTTP_OK);
            } else {

                $sql = "Select * from bookingdetails where id=$booking_id";
                $query = $this->db->query($sql);
                $data = $query->row();

                $hours = $data->hours;
                $paid_amount = $data->amount ?? 0;

                $per_km_rate = 0;
                if ($city_rates) {
                    $per_km_rate = $city_rates->per_km_rate ?? 0;
                } else {
                    $per_km_rate = $car->per_km_charge ?? $settings['per_km_charge'] ?? 0;
                }

                $overtime_pricing = calculate_overtime_charge($time, $over_time_amount);
                $extra_time_charge = $overtime_pricing['charge'];
                $extra_km_charge = (!empty($distance)) ? ($distance * $per_km_rate) : 0;

                date_default_timezone_set("Asia/Calcutta");

                $date_added = date("Y-m-d H:i:s");

                $add_on_charge = '0';

                if (!empty($data)) {

                    if ($distance == '0' && $time == '0') {
                        $add_on_distance = '0';
                        $add_on_time = '0';
                        $final_amount = $paid_amount;
                    } elseif (!empty($time)) {
                        $add_on_time = $overtime_pricing['minutes'];
                        $time_charger = $overtime_pricing['per_minute_rate'];
                        $add_on_charge = $overtime_pricing['charge'];
                        $final_amount = $paid_amount + $add_on_charge;
                    } else {
                        $add_on_distance = '0';
                        $add_on_time = '0';
                        $add_on_charge = '0';
                        $final_amount = $paid_amount;
                    }

                    if ($accept_reject == 3) {

                        date_default_timezone_set("Asia/Calcutta");

                        $start_time = date('h:i:s');
                        // $date_added = date("Y-m-d H:i:s");


                        // $uploaded_images = array();

                        // if (!empty($_FILES["ride_images"]["tmp_name"][0])) {
                        //     $uploads_dir = './upload/ride_images';

                        //     if (!is_dir($uploads_dir)) {
                        //         mkdir($uploads_dir, 0777, TRUE);
                        //     }

                        //     $files = $_FILES["ride_images"];
                        //     $files_count = count($_FILES["ride_images"]["name"]);

                        //     for ($i = 0; $i < $files_count; $i++) {
                        //         if (!empty($files["tmp_name"][$i])) {
                        //             $tmp_name = $files["tmp_name"][$i];
                        //             $temp = explode(".", $files["name"][$i]);
                        //             $new_filename = 'ride_image_' . $booking_id . '_' . time() . '_' . $i . '.' . end($temp);

                        //             if (move_uploaded_file($tmp_name, "$uploads_dir/$new_filename")) {
                        //                 $uploaded_images[] = 'upload/ride_images/' . $new_filename;
                        //             }
                        //         }
                        //     }
                        // }

                        // $ride_images_string = !empty($uploaded_images) ? implode(',', $uploaded_images) : '';

                        $uploaded_images = [];

                        if (!empty($_FILES['ride_complete_images']['name'][0])) {

                            $uploads_dir = FCPATH . 'upload/ride_images/';

                            if (!is_dir($uploads_dir)) {
                                if (!@mkdir($uploads_dir, 0777, true)) {
                                    error_log("[UPLOAD_ERROR] Failed to create directory: $uploads_dir for booking $booking_id");
                                    $uploads_dir = null;
                                }
                            }
                            
                            if ($uploads_dir && !is_writable($uploads_dir)) {
                                error_log("[UPLOAD_ERROR] Directory is not writable: $uploads_dir for booking $booking_id");
                                $uploads_dir = null;
                            }

                            if ($uploads_dir) {
                                foreach ($_FILES['ride_complete_images']['tmp_name'] as $key => $tmp_name) {

                                    $filename = $_FILES['ride_complete_images']['name'][$key];
                                    $ext = pathinfo($filename, PATHINFO_EXTENSION);

                                    $new_filename = 'ride_' . $booking_id . '_' . time() . '_' . $key . '.' . $ext;
                                    $full_path = $uploads_dir . $new_filename;

                                    if (move_uploaded_file($tmp_name, $full_path)) {
                                        $uploaded_images[] = 'api/upload/ride_images/' . $new_filename;
                                        error_log("[UPLOAD_SUCCESS] Ride complete image uploaded: $full_path for booking $booking_id");
                                    } else {
                                        error_log("[UPLOAD_FAILED] Could not move uploaded file from $tmp_name to $full_path for booking $booking_id");
                                    }
                                }
                            }
                        } else {
                            error_log("[UPLOAD_WARNING] No ride complete images provided for booking $booking_id");
                        }

                        // Only update database if images were successfully uploaded
                        if (!empty($uploaded_images)) {
                            $ride_images_string = implode(',', $uploaded_images);
                            $update_images = $this->db->where('id', $booking_id)
                                ->update('bookingdetails', ['ride_complete_images' => $ride_images_string]);
                            error_log("[DB_UPDATE] Updated booking $booking_id with ride complete images: $ride_images_string");
                        } else {
                            error_log("[UPLOAD_SKIPPED] No images uploaded for booking $booking_id - database not updated");
                        }


                    
                        $sql_acceptdata = [
                            'payment_status'    => 1,
                            'accept_reject'     => $accept_reject,
                            'amount'            => $final_amount,
                            'assigned_for'      => $driver_id,
                            'end_time'          => $start_time,
                            // 'date_added'        => $date_added,
                            'extra_time'        => $overtime_pricing['minutes'],
                            'extra_time_charge' => $add_on_charge,
                            'status'            => 'complete',
                            'admin_percentage'  => $admin_percentage
                        ];

                        $this->db->where('id', $booking_id);
                        $sql_accept = $this->db->update('bookingdetails', $sql_acceptdata);


                        $bool_det = "Select * from bookingdetails where id=$booking_id";
                        $query_book = $this->db->query($bool_det);
                        $admin_com = $query_book->row_array();

                        $base_amount = $admin_com['base_fare'];

                        // $admin_commision = ($admin_com['gst_amount'] + $admin_com['platfarm_charge']) ?? 0;
                        $admin_commission_amount = ($base_amount * $admin_percentage) / 100;

                        // $sql_accept = $this->db->query("UPDATE adminlogin SET balance = balance + '$admin_commission_amount' WHERE id = 1");

                        $transaction = $admin_com['transaction'];
                        $user_id = $admin_com['user_id'];
                        $uneaque_id = $admin_com['uneaque_id'];

                        $booking_amount = $admin_com['amount'];

                        $user_id = @$admin_com['user_id'];

                        $userData1 = array(
                            'user_id' => $user_id,
                            'booking_id' => $booking_id,
                            'ride_status' => 'Complete',

                        );

                        $insert = $this->db->insert("rides_complete", $userData1);

                        $extra_amount = 0;

                        // Handle wallet transactions based on payment method
                        $payment_media = strtolower(trim($admin_com['payment_media'] ?? ''));

                        $commission_amount = floatval($admin_com['admin_commision'] ?? 0);
                        $gst_amount = floatval($admin_com['gst_amount'] ?? 0);
                        $total_commission_gst = $commission_amount + $gst_amount;
                        $complete_ride_amount = floatval($admin_com['amount'] ?? 0);

                        date_default_timezone_set("Asia/Calcutta");
                        $time = date("H:i:A");
                        $date = date("Y-m-d");
                        $datetime = date("Y-m-d H:i:s");

                        $driver_wallet = $this->dynamic_model->getdatafromtable('driver_details', ["id" => $driver_id]);
                        $current_wallet = !empty($driver_wallet) ? floatval($driver_wallet[0]['wallet_amount']) : 0;

                        $send_notification = true;

                        $this->db->trans_start();

                        if ($payment_media == 'cash') {

                            $cash_txn_id = 'CASH_COMM_' . $booking_id;

                            $existing_cash_txn = $this->db
                                ->where('booking_id', $booking_id)
                                ->where('driver_id', $driver_id)
                                ->where('txn_id', $cash_txn_id)
                                ->get('wallet_transaction')
                                ->row_array();

                            if (empty($existing_cash_txn) && $total_commission_gst > 0) {

                                $new_wallet_balance = $current_wallet - $total_commission_gst;

                                $this->db->insert("wallet_transaction", [
                                    'driver_id' => $driver_id,
                                    'user_id' => 0,
                                    'booking_id' => $booking_id,
                                    'cr_dr' => '-1',
                                    'Note' => 'Commission (' . $commission_amount . ') + GST (' . $gst_amount . ') deducted for booking ' . $booking_id,
                                    'balance' => $new_wallet_balance,
                                    'mid' => '',
                                    'txn_id' => $cash_txn_id,
                                    'txn_amount' => $total_commission_gst,
                                    'payment_mode' => 'Cash',
                                    'payment_method' => 'wallet',
                                    'currency' => 'INR',
                                    'txn_date' => $datetime,
                                    'status' => 'TXN_SUCCESS',
                                    'respcode' => '01',
                                    'respmsg' => 'Commission+GST Deducted',
                                    'gateway_name' => 'INTERNAL',
                                    'bank_txn_id' => '',
                                    'bank_name' => '',
                                    'checksumhash' => '',
                                    'date_added' => $datetime,
                                    'date_modified' => $datetime,
                                    'time' => $time,
                                    'incentive_status' => 0,
                                    'incentive_bounus_status' => 0,
                                    'booking_trip' => 0,
                                    'admin_pay' => 1,
                                    'sign' => '-',
                                    'description' => 'Cash ride commission + GST debit'
                                ]);

                                $this->db->where('id', $driver_id)->update('driver_details', [
                                    'wallet_amount' => $new_wallet_balance
                                ]);

                                $this->db->set('balance', 'balance + ' . $total_commission_gst, false)
                                    ->where('id', 1)
                                    ->update('adminlogin');

                                if ($new_wallet_balance < 0) {
                                    $send_notification = false;
                                }
                            }

                        } else {

                            $credit_txn_id = 'ONLINE_CREDIT_' . $booking_id;
                            $debit_txn_id = 'ONLINE_COMM_' . $booking_id;

                            $existing_credit_txn = $this->db
                                ->where('booking_id', $booking_id)
                                ->where('driver_id', $driver_id)
                                ->where('txn_id', $credit_txn_id)
                                ->get('wallet_transaction')
                                ->row_array();

                            if (empty($existing_credit_txn) && $complete_ride_amount > 0) {

                                $current_wallet = $current_wallet + $complete_ride_amount;

                                $this->db->insert("wallet_transaction", [
                                    'driver_id' => $driver_id,
                                    'user_id' => 0,
                                    'booking_id' => $booking_id,
                                    'cr_dr' => '+1',
                                    'Note' => 'Online ride amount credited for booking ' . $booking_id,
                                    'balance' => $current_wallet,
                                    'mid' => '',
                                    'txn_id' => $credit_txn_id,
                                    'txn_amount' => $complete_ride_amount,
                                    'payment_mode' => 'Online',
                                    'payment_method' => 'online',
                                    'currency' => 'INR',
                                    'txn_date' => $datetime,
                                    'status' => 'TXN_SUCCESS',
                                    'respcode' => '01',
                                    'respmsg' => 'Ride Amount Credited',
                                    'gateway_name' => 'ONLINE',
                                    'bank_txn_id' => '',
                                    'bank_name' => '',
                                    'checksumhash' => '',
                                    'date_added' => $datetime,
                                    'date_modified' => $datetime,
                                    'time' => $time,
                                    'incentive_status' => 0,
                                    'incentive_bounus_status' => 0,
                                    'booking_trip' => 1,
                                    'admin_pay' => 0,
                                    'sign' => '+',
                                    'description' => 'Online ride amount credit'
                                ]);

                                $this->db->where('id', $driver_id)->update('driver_details', [
                                    'wallet_amount' => $current_wallet
                                ]);
                            }

                            $existing_debit_txn = $this->db
                                ->where('booking_id', $booking_id)
                                ->where('driver_id', $driver_id)
                                ->where('txn_id', $debit_txn_id)
                                ->get('wallet_transaction')
                                ->row_array();

                            if (empty($existing_debit_txn) && $total_commission_gst > 0) {

                                $current_wallet = $current_wallet - $total_commission_gst;

                                $this->db->insert("wallet_transaction", [
                                    'driver_id' => $driver_id,
                                    'user_id' => 0,
                                    'booking_id' => $booking_id,
                                    'cr_dr' => '-1',
                                    'Note' => 'Commission (' . $commission_amount . ') + GST (' . $gst_amount . ') deducted for booking ' . $booking_id,
                                    'balance' => $current_wallet,
                                    'mid' => '',
                                    'txn_id' => $debit_txn_id,
                                    'txn_amount' => $total_commission_gst,
                                    'payment_mode' => 'Online',
                                    'payment_method' => 'wallet',
                                    'currency' => 'INR',
                                    'txn_date' => $datetime,
                                    'status' => 'TXN_SUCCESS',
                                    'respcode' => '01',
                                    'respmsg' => 'Commission+GST Deducted',
                                    'gateway_name' => 'INTERNAL',
                                    'bank_txn_id' => '',
                                    'bank_name' => '',
                                    'checksumhash' => '',
                                    'date_added' => $datetime,
                                    'date_modified' => $datetime,
                                    'time' => $time,
                                    'incentive_status' => 0,
                                    'incentive_bounus_status' => 0,
                                    'booking_trip' => 1,
                                    'admin_pay' => 1,
                                    'sign' => '-',
                                    'description' => 'Online ride commission + GST debit'
                                ]);

                                $this->db->where('id', $driver_id)->update('driver_details', [
                                    'wallet_amount' => $current_wallet
                                ]);

                                $this->db->set('balance', 'balance + ' . $total_commission_gst, false)
                                    ->where('id', 1)
                                    ->update('adminlogin');
                            }
                        }

                        $this->db->trans_complete();

                        if ($this->db->trans_status() === false) {
                            $this->response([
                                'status' => false,
                                'message' => 'Wallet transaction failed'
                            ], REST_Controller::HTTP_OK);
                        }

                        date_default_timezone_set("Asia/Calcutta");

                        // Wallet transactions already handled above based on payment method (cash or online)


                        // Refferal Code start here 

                        // for user to user
                        $user_id = $admin_com['user_id'];
                        $user = $this->db->get_where('userdetails', ['id' => $user_id])->row_array();

                        if ($user['first_order'] == "0" && !empty($user['friends_code']) && !empty($user['referral_enabled'])) {
                            $ref_settings = $this->db->get_where('refferal_setting', [
                                'is_enabled' => 1,
                                'type' => 'User'
                            ])->row_array();

                            if (!empty($ref_settings)) {
                                $min_bookings = intval($ref_settings['minimum_booking_reffer']);
                                $referral_amount = floatval($ref_settings['refferal_amount']);
                                $friend_amount = floatval($ref_settings['reffer_amount']);
                                $no_person = intval($ref_settings['no_person']);

                                $referral_user = $this->db->get_where('userdetails', ['referral_code' => $user['friends_code']])->row_array();

                                if (!empty($referral_user)) {
                                    $referral_id = $referral_user['id'];
                                    $friend_id = $user_id;

                                    $existing_referral = $this->db->get_where('referral_history', [
                                        'referral_id' => $referral_id,
                                        'friend_id' => $friend_id
                                    ])->row_array();

                                    $insert_data = [
                                        'referral_id' => $referral_id,
                                        'friend_id' => $friend_id,
                                        'ride_id' => $booking_id,
                                        'referral_bonus' => $referral_amount,
                                        'friend_bonus' => $friend_amount,
                                        'status' => 'rewarded',
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ];

                                    if ($existing_referral) {
                                        $this->db->where('id', $existing_referral['id']);
                                        $this->db->update('referral_history', $insert_data);
                                    } else {
                                        $this->db->insert('referral_history', $insert_data);
                                    }

                                    $this->db->set('wallet_amount', 'wallet_amount + ' . $referral_amount, false)
                                        ->where('id', $referral_id)
                                        ->update('userdetails');

                                    $this->db->set('wallet_amount', 'wallet_amount + ' . $friend_amount, false)
                                        ->where('id', $friend_id)
                                        ->update('userdetails');

                                    $this->db->where('id', $friend_id)->update('userdetails', ['first_order' => 1]);
                                }
                            }
                        }

                        // for user to user end here 


                        // for driver to driver start here 


                        // Check if driver referral bonus applies
                        $driver = $this->db->get_where('driver_details', ['id' => $driver_id])->row_array();

                        // echo "<pre>";
                        // print_r($driver);
                        // die;

                        if (!empty($driver) && $driver['first_order'] == "0" && !empty($driver['friends_code']) && !empty($driver['referral_enabled'])) {


                            $driver_ref_settings = $this->db->get_where('refferal_setting', [
                                'is_enabled' => 1,
                                'type' => 'Driver'
                            ])->row_array();

                            if (!empty($driver_ref_settings)) {
                                $min_bookings_driver = intval($driver_ref_settings['minimum_booking_reffer']);
                                $referral_amount_driver = floatval($driver_ref_settings['refferal_amount']);
                                $friend_amount_driver = floatval($driver_ref_settings['reffer_amount']);
                                $no_person_driver = intval($driver_ref_settings['no_person']);

                                $referral_driver = $this->db->get_where('driver_details', ['referral_code' => $driver['friends_code']])->row_array();

                                if (!empty($referral_driver)) {
                                    $referral_id_driver = $referral_driver['id'];
                                    $friend_id_driver = $driver_id;

                                    $existing_referral_driver = $this->db->get_where('referral_history', [
                                        'referral_id' => $referral_id_driver,
                                        'friend_id' => $friend_id_driver
                                    ])->row_array();

                                    $insert_data_driver = [
                                        'referral_id' => $referral_id_driver,
                                        'friend_id' => $friend_id_driver,
                                        'ride_id' => $booking_id,
                                        'type' => 'Driver',
                                        'referral_bonus' => $referral_amount_driver,
                                        'friend_bonus' => $friend_amount_driver,
                                        'status' => 'rewarded',
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ];

                                    if ($existing_referral_driver) {
                                        $this->db->where('id', $existing_referral_driver['id']);
                                        $this->db->update('referral_history', $insert_data_driver);

                                        $referral_id = $existing_referral_driver['id'];
                                    } else {
                                        $this->db->insert('referral_history', $insert_data_driver);
                                        $referral_id = $this->db->insert_id();
                                    }


                                    $this->db->set('wallet_amount', 'wallet_amount + ' . $referral_amount_driver, false)
                                        ->where('id', $referral_id_driver)
                                        ->update('driver_details');

                                    $this->db->set('wallet_amount', 'wallet_amount + ' . $friend_amount_driver, false)
                                        ->where('id', $friend_id_driver)
                                        ->update('driver_details');

                                    $this->db->where('id', $friend_id_driver)->update('driver_details', ['first_order' => 1]);

                                    $date = date("Y-m-d");
                                    $time = date("H:i:A");

                                    // Referrer bonus transaction
                                    $this->db->insert('wallet_transaction', [
                                        'driver_id' => $referral_id_driver,
                                        'balance' => $referral_amount_driver,
                                        'Note' => "Referral Bonus from friend driver $friend_id_driver",
                                        'date_added' => $date,
                                        'time' => $time,
                                        'booking_trip ' => 0,
                                        'reffera_id ' => $referral_id
                                    ]);

                                    // Friend bonus transaction
                                    $this->db->insert('wallet_transaction', [
                                        'driver_id' => $friend_id_driver,
                                        'balance' => $friend_amount_driver,
                                        'Note' => "Referral Bonus for joining",
                                        'date_added' => $date,
                                        'time' => $time,
                                        'booking_trip ' => 0,
                                        'reffera_id ' => $referral_id
                                    ]);
                                }
                            }
                        }



                        // for driver to driver end here 






                        $data = $admin_com;

                        $data_user = $data['user_id'];
                        $sql_user = "Select * from userdetails where id=$data_user";
                        $query_user = $this->db->query($sql_user);
                        $user_data = $query_user->row();
                        $user_name = $user_data->username;


                        $fcm_ids[0][] = $user_data->device_id;

                        if ($type == 'Rental Booking') {
                            $msg = "Your ride completed Please Make Payment";
                        } else {
                            $msg = "Your ride completed";
                        }
                        $fcmMsg = array(
                            'title' => 'Complete',
                            'body' => $msg,
                            'android' => array(
                                'channelId' => 'high_importance_channel',
                                'importance' => 'high',
                                'priority' => 'high',
                            ),
                        );
                        
                        // Send notification only if wallet is not negative (for cash payments)
                        if ($send_notification) {
                            send_notification($fcmMsg, $fcm_ids, $data);
                        } else {
                            error_log("[NOTIFICATION_BLOCKED] Booking: $booking_id, Driver: $driver_id - Notification not sent due to negative wallet balance");
                        }

                        if ($sql_accept) {

                            $this->response([

                                'status' => true,

                                'message' => 'You Have Complete Ride',

                            ], REST_Controller::HTTP_OK);
                        } else {

                            $this->response([

                                'status' => true,

                                'message' => 'Server Error',

                            ], REST_Controller::HTTP_OK);
                        }
                    } else {

                        $this->response([

                            'status' => true,

                            'message' => 'status not correct',

                        ], REST_Controller::HTTP_OK);
                    }
                } else {

                    $this->response([

                        'status' => true,

                        'message' => 'Booking Not Found',

                    ], REST_Controller::HTTP_OK);
                }

                // }

            }
        }
    }


    // public function complete_ride_driver_post() {
    //     $booking_id = $this->post('booking_id');
    //     $accept_reject = $this->post('accept_reject');
    //     $driver_id = $this->post('driver_id');
    //     $otp = $this->post('otp');
    //     $distance = $this->post('extra_distance') ?? 0;
    //     $type = $this->post('type');
    //     $time = $this->post('extra_time') ?? 0;

    //     if (empty($booking_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Booking Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($accept_reject)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Accept Reject Status Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($driver_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Driver Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else {

    //         $sql_driver = "Select * from bookingdetails where id=$booking_id";
    //         $query_driver = $this->db->query($sql_driver);
    //         $booking_data = $query_driver->row();

    //         $booking_otp = $booking_data->start_otp;

    //         // echo "<pre>";
    //         // print_r($booking_data);die;

    //         if ($accept_reject != 3 && $booking_otp != $otp) {

    //             $this->response([

    //                 'status' => false,

    //                 'message' => 'OTP invalid',

    //             ], REST_Controller::HTTP_OK);

    //         } else {

    //             $booking = $this->db->where('id', $booking_id)->get('bookingdetails')->row_array();

    //             $sql = "Select * from bookingdetails where id=$booking_id";
    //             $query = $this->db->query($sql);
    //             $data = $query->row();

    //             $hours = $data->hours;
    //             $extra_time_charge = $data->extra_time_charge ?? 0;
    //             $extra_km_charge = $data->extra_km_charge ?? 0;
    //             $paid_amount = $data->paid_amount ?? 0;

    //             date_default_timezone_set("Asia/Calcutta");

    //             $date_added = date("Y-m-d H:i:s");

    //             if (!empty($data)) {

    //                 if ($type == 'Rental Booking') {
    //                     $total_amount_distance = $extra_km_charge * $distance;



    //                     $total_amount_time = $extra_time_charge * $time;

    //                     if ($distance == '0' || $time != '0') {

    //                         $add_on_time = $time;
    //                         $add_on_distance = $distance;

    //                         $add_on_charge = $total_amount_time;


    //                         $final_amount = $paid_amount + $total_amount_time;

    //                     } elseif ($time == '0' || $distance != 0) {
    //                         $add_on_time = $time;
    //                         $add_on_distance = $distance;
    //                         $add_on_charge = $total_amount_distance - $extra_km_charge;
    //                         $final_amount = $paid_amount + $total_amount_distance;
    //                     } elseif ($total_amount_time > $total_amount_distance) {

    //                         $add_on_time = $time;
    //                         $add_on_distance = $distance;

    //                         // $add_on_charge=$total_amount_distance-$extra_km_charge;

    //                         $add_on_charge = $total_amount_time;
    //                         $final_amount = $paid_amount + $total_amount_time;
    //                     } elseif ($total_amount_distance > $total_amount_time) {


    //                         $add_on_time = $time;
    //                         $add_on_distance = $distance;

    //                         // $add_on_charge=$total_amount_distance-$extra_km_charge;

    //                         $add_on_charge = $total_amount_distance;
    //                         $final_amount = $paid_amount + $total_amount_distance;
    //                     } else {
    //                         $add_on_charge = $total_amount_distance;
    //                         $add_on_time = $time;
    //                         $add_on_distance = $distance;

    //                         $final_amount = $paid_amount + $total_amount_distance;

    //                     }
    //                 } elseif ($distance == '0' || $time == '0') {
    //                     $add_on_distance = '0';
    //                     $add_on_time = '0';
    //                     $add_on_charge = '0';
    //                     $final_amount = $paid_amount;
    //                 } else {

    //                     $add_on_distance = '0';
    //                     $add_on_time = '0';
    //                     $add_on_charge = '0';
    //                     $final_amount = $paid_amount;
    //                 }


    //                 if ($accept_reject == 3) {

    //                     date_default_timezone_set("Asia/Calcutta");
    //                     $start_time = date('h:i:s');
    //                     $date_added = date("Y-m-d H:i:s");


    //                     if ($type == 'Rental Booking') {
    //                         $sql_accept = $this->db->query(
    //                             "UPDATE bookingdetails SET payment_status='1',accept_reject='$accept_reject',paid_amount='$final_amount',amount='$final_amount',add_on_charge='$add_on_charge',add_on_time='$add_on_time',add_on_distance='$add_on_distance',assigned_for='$driver_id',date_added='$date_added' WHERE id = " . $booking_id
    //                         );
    //                     } elseif ($type == 'intercity') {

    //                         $sql_accept = $this->db->query(
    //                             "UPDATE bookingdetails SET payment_status='1',accept_reject='$accept_reject',paid_amount='$paid_amount',amount='$paid_amount',assigned_for='$driver_id',end_time='$start_time',date_added='$date_added' WHERE id = " . $booking_id
    //                         );


    //                         $data = array(
    //                             'ride_status' => '3'
    //                         );
    //                         $this->db->where('booking_id', $booking_id);
    //                         $this->db->update('sharing_rides', $data);

    //                     } else {
    //                         $sql_accept = $this->db->query(
    //                             "UPDATE bookingdetails SET payment_status='1',accept_reject='$accept_reject',paid_amount='$paid_amount',assigned_for='$driver_id',end_time='$start_time',date_added='$date_added',status='complete' WHERE id = " . $booking_id
    //                         );

    //                     }


    //                     $admin_seller = "Select * from adminlogin where id=1";
    //                     $query_bal = $this->db->query($admin_seller);
    //                     $admin_bal = $query_bal->row_array();

    //                     $balance = $admin_bal['balance'];

    //                     $bool_det = "Select * from bookingdetails where id=$booking_id";
    //                     $query_book = $this->db->query($bool_det);
    //                     $admin_com = $query_book->row_array();

    //                     $admin_commision = ($admin_com['gst_amount'] + $admin_com['platfarm_charge']) ?? 0;

    //                     $transaction = $admin_com['transaction'];
    //                     $user_id = $admin_com['user_id'];
    //                     $uneaque_id = $admin_com['uneaque_id'];

    //                     // $post_com = $this->db->where('booking_id', $uneaque_id)->get('posts')->row()->commission ?? 0;

    //                     // if($post_com > 0) {

    //                     //     $userData_reffer = array(
    //                     //         'vendor_id' => $admin_com['vendor_id'],
    //                     //         'booking_id' => $booking_id,
    //                     //         'amount' => $post_com,
    //                     //         'message' => 'Booking Done Trip-id- ' . $uneaque_id . '',
    //                     //         'type' => 'credit',
    //                     //         'status' => 'success'
    //                     //     );

    //                     //     $insert = $this->db->insert("seller_wallet_transactions", $userData_reffer);

    //                     //     $this->db->set('balance', 'balance + ' . $post_com, FALSE)->where('id', $admin_com['vendor_id'])->update('sellers');
    //                     // }

    //                     // $estimate_amount_wallet = $admin_com['estimate_amount_wallet'];
    //                     // if (strtolower($transaction) == 'wallet') {
    //                     //     $sql = "SELECT * FROM `userdetails` where id= $user_id ";
    //                     //     $query = $this->db->query($sql);
    //                     //     $user_data = $query->row_array();
    //                     //     $user_paid = $paid_amount - ($promo_discount??0) - $estimate_amount_wallet;
    //                     //     $wallet = $user_data['wallet_amount'] - $user_paid;


    //                     //     $data = array(
    //                     //         'wallet_amount' => $wallet,
    //                     //     );

    //                     //     $this->db->where('id', $user_id);
    //                     //     $this->db->update('userdetails', $data);
    //                     //     date_default_timezone_set("Asia/Calcutta");

    //                     //     $time = (date("H:i:A"));

    //                     //     $date = date('Y-m-d H:i:s');
    //                     //     $userData_reffer = array(
    //                     //         'user_id' => $user_id,
    //                     //         'amount' => $user_paid,
    //                     //         'transaction_id' => 'Booking Done Trip-id- ' . $uneaque_id . '',
    //                     //         'sign' => 'debit',
    //                     //         'created_at' => $date,
    //                     //     );

    //                     //     $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);

    //                     // }

    //                     // $admin_commision = $admin_com['admin_commision'];

    //                     // $sql_accept = $this->db->query(
    //                     //     "UPDATE userdetails SET first_order='1' WHERE id = " . $admin_com['user_id']
    //                     // );

    //                     // $reffer_earn1 = "Select * from refferal_setting where type='User' ";
    //                     // $query_reffer_earn1 = $this->db->query($reffer_earn1);
    //                     // $setting_reffer_earn1 = $query_reffer_earn1->row();

    //                     // $refferal_amount1 = $setting_reffer_earn1->refferal_amount;

    //                     // $this->db->set('first_order', 'first_order + ' . 1, FALSE)->where('id', $admin_com['user_id'])->update('userdetails');

    //                     // $userd = $this->db->where('id', $admin_com['user_id'])->get('userdetails')->row_array();

    //                     // if($userd['friends_code'] != '' && $userd['first_order'] == 1) {
    //                     //     $this->db->set('point_value', 'point_value + ' . $refferal_amount1, FALSE)->where('referral_code', $userd['friends_code'])->update('userdetails');
    //                     // }

    //                     // $setting = "Select * from settings ";
    //                     // $setting_book = $this->db->query($setting);
    //                     // $setting_com = $setting_book->row_array();

    //                     $commision = $admin_commision;
    //                     $total = $admin_com['amount'];
    //                     $amo = $admin_commision;
    //                     $driver_amo = $admin_com['paid_amount'];

    //                     $amo_bal = $amo + $balance;

    //                     // $sql_accept1 = $this->db->query("UPDATE adminlogin SET balance='$amo_bal' WHERE id = 1");
    //                     $data = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                     $car_type = $data[0]['car_type'];

    //                     $date = date("Y-m-d");
    //                     $sql = "Select * from incentive_add where  vehicle_type='$car_type' and  FIND_IN_SET($driver_id,driver_id)  and '$date' between start_date and end_date  order by id desc";
    //                     $query = $this->db->query($sql);
    //                     $incentive_add = $query->row_array();



    //                     $user_id = @$admin_com['user_id'];

    //                     $userData1 = array(
    //                         'user_id' => $user_id,
    //                         'booking_id' => $booking_id,
    //                         'ride_status' => 'Complete',

    //                     );

    //                     $insert = $this->db->insert("rides_complete", $userData1);

    //                     $sql_user1 = "Select count(id) as count from rides_complete where user_id=$user_id and complete_status=0";
    //                     $query_user1 = $this->db->query($sql_user1);
    //                     $count_data1 = $query_user1->result_array();

    //                     $total_trip = $count_data1[0]['count'];



    //                     $no_person = $setting_reffer_earn1->no_person;

    //                     $reffer_amount1 = $setting_reffer_earn1->reffer_amount;
    //                     $minimum_booking_reffer1 = $setting_reffer_earn1->minimum_booking_reffer;

    //                     if ($total_trip == $minimum_booking_reffer1) {

    //                         date_default_timezone_set("Asia/Calcutta");

    //                         $time = (date("H:i:A"));
    //                         $date = date("Y-m-d");

    //                         $userData_reffer1 = array(
    //                             'user_id' => $user_id,
    //                             'amount' => $refferal_amount1,
    //                             'transaction_id' => 'Reffer And Earn Bonus',
    //                             'refferal_status' => '2',
    //                             'sign' => '+',

    //                             'created_at' => $date,
    //                         );
    //                         //    $insert = $this->db->insert("user_wallet_transactions", $userData_reffer1);
    //                     }


    //                     //   $userData_reffer1 = array(
    //                     //             'user_id' => $user_id,
    //                     //             'balance' => $reffer_amount1,
    //                     //             'Note' => 'Reffer And Earn Bonus',
    //                     //             'refferal_status' => '2',
    //                     //             'total_balance'=>$total_ref_bal
    //                     //  );
    //                     //  $insert = $this->db->insert("wallet_transaction", $userData_reffer1);

    //                     $old_distance = $booking['distance'];
    //                     $start = $this->db->where('booking_id', $booking_id)->where('title', 'start_meter')->get('booking_images')->row_array();
    //                     $end = $this->db->where('booking_id', $booking_id)->where('title', 'end_meter')->get('booking_images')->row_array();
    //                     $distance = ($end['value']??0) - ($start['value']??0);

    //                     $extra_amount = 0;

    //                     $postArr = [];
    //                     $extra_amount += $postArr['parking_charge'] = $this->post('parking_charges') ?? 0;
    //                     $extra_amount += $postArr['toll_tax_charge'] = $this->post('toll_tax_charges') ?? 0;
    //                     $extra_amount += $postArr['railway_airport_entry_charge'] = $this->post('airport_railway_entry_charges') ?? 0;
    //                     $final_total = $booking['final_total'];

    //                     if($distance > $old_distance) {

    //                         $extra_distance = $distance - $old_distance;

    //                         $extra_distance_amount = $extra_distance * $booking['price'];

    //                         // $extra_distance_amount;

    //                         $postArr['extra_km'] = $extra_distance;
    //                         $postArr['extra_km_price'] = $extra_distance_amount;

    //                         $extra_amount += $extra_distance_amount;


    //                     }
    //                     $postArr['final_total'] = $final_total + $extra_amount;
    //                     $booked = $this->db->where('id', $booking_id)->get('bookingdetails')->row_array();
    //                     $this->db->where('booking_id', $booked['uneaque_id'])->update('posts', ['status' => 2]);
    //                     $this->db->where('id', $booking_id)->update('bookingdetails', $postArr);

    //                     if (!empty($incentive_add)) {

    //                         $las_inc_id = $incentive_add['id'];
    //                         $userData = array(
    //                             'driver_id' => $driver_id,
    //                             'booking_id' => $booking_id,
    //                             'ride_status' => 'Complete',
    //                             'incentive_id' => $las_inc_id,
    //                         );

    //                         $insert = $this->db->insert("rides_complete", $userData);

    //                         $sql_user = "Select count(id) as count from rides_complete  where driver_id=$driver_id and complete_status=0";
    //                         $query_user = $this->db->query($sql_user);
    //                         $count_data = $query_user->result_array();


    //                         $count = $count_data[0]['count'];


    //                         $sql_user1 = "Select count(id) as count from rides_complete where user_id=$user_id and complete_status=0";
    //                         $query_user1 = $this->db->query($sql_user1);
    //                         $count_data1 = $query_user1->result_array();

    //                         $count1 = $count_data1[0]['count'];

    //                         $sql_user = "SELECT * FROM incentive_add WHERE vehicle_type = 1 AND ('$date' between start_date and end_date) and is_active=1 and type=0  and vehicle_type='$car_type'";
    //                         $query_user1 = $this->db->query($sql_user);
    //                         $setting_data = $query_user1->row();




    //                         if (!empty($setting_data)) {
    //                             $max_day = $setting_data->end_date;
    //                             $inc_id = $setting_data->id;

    //                             $amount = $setting_data->amount;
    //                             $no_trips = $setting_data->trips;

    //                             $incentive_date = $data[0]['incentive_date'];

    //                             $query_wallet_inc = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");

    //                             $wallet_inc_total = $query_wallet_inc->row_array();
    //                             $total_balance_inc = 0;
    //                             if (!empty($wallet_inc_total)) {
    //                                 $total_balance_inc = $wallet_inc_total['total_balance'];
    //                             }
    //                             $total_inc = (float) $total_balance_inc + (float) $amount;

    //                             $data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                             $wallet_amount = $data1[0]['wallet_amount'];
    //                             $total = $amount;
    //                             $date1 = date("Y-m-d");
    //                             if ($count <= $no_trips) {
    //                                 $query_check_inc = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id and  incentive_id=$inc_id order by wallet_id desc limit 1");
    //                                 $check_inc = $query_check_inc->result_array();
    //                             }

    //                             date_default_timezone_set("Asia/Calcutta");

    //                             $time = (date("H:i:s"));
    //                             $date = date("Y-m-d");


    //                             if ($count == $no_trips) {
    //                                 $userData = array(
    //                                     'driver_id' => $driver_id,
    //                                     'balance' => $total,
    //                                     'Note' => 'Incentive Bonus',
    //                                     'incentive_status' => 1,
    //                                     'number_trips' => $no_trips,
    //                                     'from_date' => $incentive_date,
    //                                     'to_date' => $max_day,
    //                                     'incentive_id' => $inc_id,
    //                                     'total_balance' => $total_inc,
    //                                     'time' => $time,
    //                                     'date_added' => $date,
    //                                 );

    //                                 $query_check_inc = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id and incentive_id=$inc_id and Note='Incentive Bonus' order by wallet_id desc limit 1");
    //                                 $check_inc = $query_check_inc->result_array();
    //                                 //  print_r($this->db->last_query());die;
    //                                 if (empty($check_inc)) {
    //                                     $insert = $this->db->insert("wallet_transaction", $userData);
    //                                     //  print_r($this->db->last_query());die;
    //                                 }

    //                                 $this->db->query("UPDATE rides_complete SET complete_status='1' WHERE driver_id = " . $driver_id);
    //                             }

    //                             $query = $this->db->query("INSERT INTO complete_incentive_ride (driver_id, incentive_id,date_added) VALUES ($driver_id, $inc_id,'$date1')");
    //                         }

    //                         $get_dri = "Select * from driver_details where id='$driver_id'";
    //                         $query_get_dri = $this->db->query($get_dri);
    //                         $setting_dri = $query_get_dri->row();
    //                         $driver_date = date("Y-m-d", strtotime($setting_dri->created_at));
    //                         $sql_user = "Select * from joining_bonus where is_active=1 and vehicle_type='$car_type'";
    //                         $query_user = $this->db->query($sql_user);
    //                         $setting_data = $query_user->row();
    //                         $days = $setting_data->start_date;
    //                         $date_cur_plus = date($driver_date, strtotime("+$days days"));

    //                         $new_date = date("Y-m-d");
    //                         if ($date_cur_plus <= $new_date) {
    //                             $max_day = $setting_data->end_date;
    //                             $inc_id = $setting_data->id;

    //                             $amount = $setting_data->amount;
    //                             $no_trips = $setting_data->trips;

    //                             $incentive_date = $data[0]['incentive_date'];

    //                             $data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                             $wallet_amount = $data1[0]['wallet_amount'];

    //                             $query_wallet_bou = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");

    //                             $wallet_bou_total = $query_wallet_bou->row_array();

    //                             $total_balance_bou = 0;
    //                             if (!empty($wallet_bou_total)) {
    //                                 $total_balance_bou = $wallet_bou_total['total_balance'];
    //                             }

    //                             $total_bou = (float) $total_balance_bou + (float) $amount;
    //                             $bounus_status = "Select * from wallet_transaction where driver_id=$driver_id and incentive_bounus_status=1";
    //                             $query_bounus_status = $this->db->query($bounus_status);
    //                             $bounus_status_true = $query_bounus_status->result_array();
    //                             $car_type = $data1[0]['car_type'];

    //                             $query = $this->db->query("SELECT * FROM incentive_add WHERE FIND_IN_SET('$driver_id', driver_id) and type = 1 AND vehicle_type='$car_type' order by id Desc");

    //                             $cou_id = $query->row_array();

    //                             $new_cou_id = @$cou_id['id'];
    //                             if (empty($bounus_status_true)) {
    //                                 if ($count <= $no_trips) {
    //                                     $date1 = date("Y-m-d");
    //                                     $query = $this->db->query("INSERT INTO complete_incentive_ride (driver_id, incentive_id,date_added) VALUES ($driver_id, $new_cou_id,'$date1')");
    //                                 }
    //                                 date_default_timezone_set("Asia/Calcutta");

    //                                 $time = (date("H:i:A"));
    //                                 $date = date("Y-m-d");

    //                                 if ($count == $no_trips) {
    //                                     $userData = array(
    //                                         'driver_id' => $driver_id,
    //                                         'balance' => $cou_id['amount'],
    //                                         'Note' => 'Joining Bonus',
    //                                         'incentive_bounus_status' => 1,
    //                                         'number_trips' => $no_trips,
    //                                         'from_date' => $incentive_date,
    //                                         'to_date' => $max_day,
    //                                         'incentive_id' => $inc_id,
    //                                         'total_balance' => $total_bou,
    //                                         'time' => $time,
    //                                         'date_added' => $date,
    //                                     );
    //                                     $insert = $this->db->insert("wallet_transaction", $userData);

    //                                     $this->db->query("UPDATE rides_complete SET complete_status='1' WHERE driver_id = " . $driver_id);
    //                                 }
    //                             }
    //                         }

    //                         $reffer_earn = "Select * from refferal_setting where type='Driver' ";
    //                         $query_reffer_earn = $this->db->query($reffer_earn);
    //                         $setting_reffer_earn = $query_reffer_earn->row();
    //                         $refferal_amount = $setting_reffer_earn->refferal_amount;

    //                         $reffer_amount = $setting_reffer_earn->refferal_amount;
    //                         $minimum_booking_reffer = $setting_reffer_earn->minimum_booking_reffer;

    //                         $user_id = @$admin_com['user_id'];

    //                         $reffer_earn1 = "Select * from refferal_setting where type='User' ";
    //                         $query_reffer_earn1 = $this->db->query($reffer_earn1);
    //                         $setting_reffer_earn1 = $query_reffer_earn1->row();

    //                         $refferal_amount1 = $setting_reffer_earn1->refferal_amount;

    //                         $no_person = $setting_reffer_earn1->no_person;

    //                         $reffer_amount1 = $setting_reffer_earn1->refferal_amount;
    //                         $minimum_booking_reffer1 = $setting_reffer_earn1->minimum_booking_reffer;

    //                         $reffer_earn13 = "Select count(wallet_id) as count  from wallet_transaction where refferal_status='1' ";
    //                         $query_reffer_earn3 = $this->db->query($reffer_earn13);
    //                         $setting_reffer_earn3 = $query_reffer_earn3->row_array();

    //                         $total_count = $setting_reffer_earn3['count'];

    //                         // $userData_reffer1 = array(
    //                         //     'user_id' => $user_id,
    //                         //     'balance' => $reffer_amount1,
    //                         //     'Note' => 'Reffer And Earn Bonus',
    //                         //     'refferal_status' => '2',
    //                         //     'total_balance'=>$total_ref_bal
    //                         // );

    //                         // $insert = $this->db->insert("wallet_transaction", $userData_reffer1);

    //                         // if ($no_person != $total_count) {





    //                         if ($minimum_booking_reffer1 == $count1) {
    //                             $reffer_data1 = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

    //                             if (!empty($reffer_data1[0]['friends_code'])) {
    //                                 $friend_code_check = $this->dynamic_model->getdatafromtable('userdetails', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                                 if (!empty($friend_code_check)) {
    //                                     $wallet_amount = $reffer_data1[0]['wallet_amount'];
    //                                     $total_reffer = $wallet_amount + $reffer_amount1;

    //                                     $reffer_data2 = $this->dynamic_model->getdatafromtable('userdetails', array("referral_code" => $reffer_data1[0]['friends_code']));


    //                                     $userData_reffer1 = array(
    //                                         'user_id' => $reffer_data2[0]['id'],
    //                                         'amount' => $reffer_amount1,
    //                                         'transaction_id' => 'Reffer And Earn Bonus',
    //                                         // 'refferal_status' => '2',
    //                                         'sign' => 'credit',
    //                                         'created_at' => $date,
    //                                     );
    //                                     $insert = $this->db->insert("user_wallet_transactions", $userData_reffer1);
    //                                     // $sql_accept1 = $this->db->query(
    //                                     //     "UPDATE userdetails SET wallet_amount='$total_reffer' WHERE id = " . $user_id
    //                                     // );
    //                                     $reffer_data2 = $this->dynamic_model->getdatafromtable('userdetails', array("referral_code" => $reffer_data1[0]['friends_code']));

    //                                     $wallet_amount1 = $reffer_data2[0]['wallet_amount'];
    //                                     $user_id = $reffer_data2[0]['id'];
    //                                     $total_reffer1 = $wallet_amount1 + $reffer_amount1;

    //                                     // date_default_timezone_set("Asia/Calcutta");

    //                                     //      $date=date("Y-m-d");

    //                                     //     $time=(date("H:i:A"));
    //                                     date_default_timezone_set("Asia/Calcutta");
    //                                     $date = date("Y-m-d");
    //                                     $time = (date("H:i:A"));

    //                                     $query_wallet_ref = $this->db->query("SELECT * FROM wallet_transaction WHERE user_id= $user_id order by wallet_id desc limit 1");

    //                                     $wallet_ref_total = $query_wallet_ref->row_array();

    //                                     $total_ref_bal = $total_reffer;

    //                                     $userData_reffer1 = array(
    //                                         'user_id' => $user_id,
    //                                         'balance' => $reffer_amount1,
    //                                         'Note' => 'Reffer And Earn Bonus',
    //                                         'reffera_id' => $reffer_data1[0]['id'],
    //                                         'refferal_status' => '2',
    //                                         'total_balance' => $total_ref_bal,
    //                                         'date_added' => $date,
    //                                         'time' => $time,
    //                                         'sign' => '+'
    //                                     );

    //                                     $insert = $this->db->insert("wallet_transaction", $userData_reffer1);

    //                                     $sql_accept = $this->db->query(
    //                                         "UPDATE userdetails SET wallet_amount='$total_reffer1' WHERE id = " . $user_id
    //                                     );
    //                                 }
    //                             }
    //                         }



    //                         if ($count == $minimum_booking_reffer && false) {
    //                             $reffer_data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));
    //                             if (!empty($reffer_data1[0]['friends_code'])) {
    //                                 $friend_code_check = $this->dynamic_model->getdatafromtable('driver_details', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                                 if (!empty($friend_code_check)) {
    //                                     $wallet_amount = $data1[0]['wallet_amount'];
    //                                     $total_reffer = $wallet_amount + $reffer_amount;

    //                                     // $userData_reffer1 = array(
    //                                     //     'driver_id' => $driver_id,
    //                                     //     'balance' => $reffer_amount,
    //                                     //     'Note' => 'Reffer And Earn Bonus',
    //                                     //     'refferal_status' => '1',
    //                                     //     'incentive_status' => '0',
    //                                     //     'incentive_bounus_status' => '0',
    //                                     //     'booking_trip' => '0',

    //                                     // );

    //                                     // $insert = $this->db->insert("wallet_transaction", $userData_reffer1);
    //                                     // $sql_accept1 = $this->db->query(
    //                                     // "UPDATE driver_details SET wallet_amount='$total_reffer' WHERE id = " . $driver_id
    //                                     // );

    //                                     $reffer_data2 = $this->dynamic_model->getdatafromtable('driver_details', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                                     $wallet_amount1 = $reffer_data2[0]['wallet_amount'];
    //                                     $driver_id1 = $reffer_data2[0]['id'];
    //                                     $total_reffer1 = $wallet_amount1 + $reffer_amount;

    //                                     $query_wallet_ref = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id1 order by wallet_id desc limit 1");

    //                                     $wallet_ref_total = $query_wallet_ref->row_array();

    //                                     $total_ref_bal = $wallet_ref_total['total_balance'];

    //                                     date_default_timezone_set("Asia/Calcutta");

    //                                     $time = (date("H:i:A"));
    //                                     $date = date("Y-m-d");

    //                                     $userData_reffer = array(
    //                                         'driver_id' => $reffer_data2[0]['id'],
    //                                         'balance' => $reffer_amount,
    //                                         'Note' => 'Reffer And Earn Bonus',
    //                                         'reffera_id' => $driver_id,
    //                                         'refferal_status' => '2',
    //                                         'total_balance' => $total_ref_bal,
    //                                         'refferal_status' => '1',
    //                                         'incentive_status' => '0',
    //                                         'incentive_bounus_status' => '0',
    //                                         'booking_trip' => '0',
    //                                         'time' => $time,
    //                                         'date_added' => $date,
    //                                         'sign' => '+'
    //                                     );

    //                                     $insert = $this->db->insert("wallet_transaction", $userData_reffer);

    //                                     // $sql_accept = $this->db->query(
    //                                     //     "UPDATE driver_details SET wallet_amount='$total_reffer1' WHERE id = " . $reffer_data2[0]['id']
    //                                     // );
    //                                 }
    //                             }
    //                         }
    //                     }
    //                     $sql = "SELECT * FROM `settings` `s` ";
    //                     $query = $this->db->query($sql);
    //                     $setting_data = $query->result_array();

    //                     $final_commision = 0;

    //                     if (!empty($setting_data) && $amo != 0) {

    //                         $commision = $setting_data[0]['commision'];

    //                         $final_commision = $amo;

    //                         $driver_wallet = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));
    //                         $wallet_amount1_dri = $driver_wallet[0]['wallet_amount'] + $booking['final_total'];
    //                         $deduct_amount = $wallet_amount1_dri - $final_commision;

    //                         date_default_timezone_set("Asia/Calcutta");

    //                         $time = date("H:i:A");

    //                         $date = date("Y-m-d");

    //                         $userData_reffer = array(
    //                             'driver_id' => $driver_id,
    //                             'balance' => $final_commision,
    //                             'Note' => 'Deduct Admin Commission',
    //                             'date_added' => $date,
    //                             'time' => $time,

    //                             'incentive_status' => 0,
    //                             'incentive_bounus_status' => 0,
    //                             'booking_trip' => 0,
    //                         );
    //                         $insert = $this->db->insert("wallet_transaction", $userData_reffer);
    //                         //    print_r($this->db->last_query());die;
    //                         $sql_accept = $this->db->query("UPDATE driver_details SET wallet_amount='$deduct_amount' WHERE id = " . $driver_id);
    //                     }

    //                     date_default_timezone_set("Asia/Calcutta");

    //                     $date_added = (date("Y-m-d H:i:s"));

    //                     // $this->db->query("UPDATE bookingdetails SET admin_commision='$final_commision' WHERE id = " . $booking_id);

    //                     $query_wallet_book = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");

    //                     $wallet_book_total = $query_wallet_book->row_array();
    //                     $total_balance_book = 0;
    //                     if (!empty($wallet_book_total)) {
    //                         $total_balance_book = $wallet_book_total['total_balance'];
    //                     }

    //                     $transaction = $admin_com['transaction'];
    //                     $total_book_amo = $total_balance_book;
    //                     if ($transaction != 'Cash') {
    //                         $total_book_amo = (float) $total_balance_book + (float) $driver_amo;
    //                     }
    //                     $book_id = $admin_com['id'];
    //                     date_default_timezone_set("Asia/Calcutta");
    //                     $time = (date("H:i:A"));
    //                     $date = date("Y-m-d");
    //                     $userData = array(
    //                         'driver_id' => $driver_id,
    //                         'balance' => $driver_amo,
    //                         'Note' => "You Have Complete Ride Booking id $book_id Amount $driver_amo",
    //                         'total_balance' => $total_book_amo,
    //                         'booking_trip' => 1,
    //                         'date_added' => $date,
    //                         'time' => $time,
    //                     );
    //                     $insert = $this->db->insert("wallet_transaction", $userData);

    //                     $sql = "Select * from bookingdetails where  id=$booking_id";
    //                     $query = $this->db->query($sql);
    //                     $data = $query->row();

    //                     $data_user = $data->user_id;
    //                     $sql_user = "Select * from userdetails where id=$data_user";
    //                     $query_user = $this->db->query($sql_user);
    //                     $user_data = $query_user->row();
    //                     $user_name = $user_data->username;

    //                     $sql_driver = "Select * from driver_details where id=$driver_id";
    //                     $query_driver = $this->db->query($sql_driver);
    //                     $driver_data = $query_driver->row();
    //                     $query = $this->db->query("SELECT * FROM bookingdetails where id = " . $booking_id);
    //                     $book = $query->result_array();

    //                     $book_id = $book[0]['id'];

    //                     $name = $driver_data->name;
    //                     $phone = $driver_data->phone;

    //                     $fcm_ids = $user_data->device_id;

    //                     if ($type == 'Rental Booking') {
    //                         $msg = "Your ride completed Please Make Payment";
    //                     } else {
    //                         $msg = "Your ride completed";
    //                     }
    //                     $fcmMsg = array(
    //                         'title' => 'Complete',
    //                         'body' => $msg,
    //                         'android' => array(
    //                             'channelId' => 'high_importance_channel',
    //                             'importance' => 'high',
    //                             'priority' => 'high',
    //                         ),
    //                     );
    //                     // send_notification($fcmMsg, $fcm_ids, $data);
    //                     send_notification($fcmMsg, $fcm_ids, $data);

    //                     if ($sql_accept) {

    //                         $this->response([

    //                             'status' => true,

    //                             'message' => 'You Have Complete Ride',

    //                         ], REST_Controller::HTTP_OK);
    //                     } else {

    //                         $this->response([

    //                             'status' => true,

    //                             'message' => 'Server Error',

    //                         ], REST_Controller::HTTP_OK);
    //                     }
    //                 } else {

    //                     $this->response([

    //                         'status' => true,

    //                         'message' => 'status not correct',

    //                     ], REST_Controller::HTTP_OK);

    //                 }
    //             } else {

    //                 $this->response([

    //                     'status' => true,

    //                     'message' => 'Booking Not Found',

    //                 ], REST_Controller::HTTP_OK);
    //             }

    //             // }

    //         }
    //     }
    // }


    public function get_booking_details_post()
    {
        $user_id = $this->input->post('user_id');
        $this->db->where('assigned_for', $user_id)->where('assigned_for != ', 0)->where('booking_type != ', 'Point To Point')->where('accept_reject != ', '3')->where('accept_reject != ', '5')->where('accept_reject != ', '4')->where('accept_reject != ', '5')->where('status', 'Pending');
        $response = $this->db->get('bookingdetails')->result_array();

        // $this->db->where('user_id', $user_id)->where('assigned_for != ', NULL )->where('booking_type != ', 'Intercity' )->where('accept_reject != ', '3' )->where('pickup_date >=', date('Y-m-d'))->where('status', 'Pending');
        // $response = $this->db->get('bookingdetails')->result_array();

        $this->response([
            'status' => true,
            'message' => 'Get Booking detail',
            'data' => $response,
        ], REST_Controller::HTTP_OK);
    }

    public function get_user_booking_details_post()
    {
        $user_id = $this->input->post('user_id');
        $this->db->where('sharing_rides.user_id', $user_id)->where('ride_status != ', '3')->where('accept_reject != ', '3')->where('accept_reject != ', '5')->where('accept_reject !=', '4');
        $response = $this->db->join('sharing_rides', 'sharing_rides.booking_id=bookingdetails.id')->get('bookingdetails')->result_array();
        if (empty($response)) {
            $this->db->where('user_id', $user_id)
                // ->where('assigned_for !=', '0')->where('accept_reject != ', '3')->where('accept_reject != ', '1')->where('accept_reject != ', '5')->where('cancel_ride !=', '1')->where('accept_reject != ', '4')
                ->where('status', 'Pending');
            $response = $this->db->get('bookingdetails')->result_array();
        }

        $this->response([
            'status' => true,
            'message' => 'Get Booking detail',
            'data' => $response,
        ], REST_Controller::HTTP_OK);
    }

    // public function complete_ride_driver_post()
    // {
    //     $booking_id = $this->post('booking_id');
    //     $accept_reject = $this->post('accept_reject');
    //     $driver_id = $this->post('driver_id');
    //     if (empty($booking_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Booking Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($accept_reject)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Accept Reject Status Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($driver_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Driver Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else {

    //         $sql = "Select * from bookingdetails where id=$booking_id";
    //         $query = $this->db->query($sql);
    //         $data = $query->row();

    //         date_default_timezone_set("Asia/Calcutta");

    //         $date_added=(date("Y-m-d H:i:s"));

    //         if (!empty($data)) {

    //             if ($accept_reject == '3' || $accept_reject == 3) {
    //                 $start_time = date('h:i:s');

    //                 $sql_accept = $this->db->query(
    //                     "UPDATE bookingdetails SET accept_reject='$accept_reject',assigned_for='$driver_id',end_time='$start_time',date_added='$date_added' WHERE id = " . $booking_id
    //                 );

    //                 $admin_seller = "Select * from adminlogin where id=1";
    //                 $query_bal = $this->db->query($admin_seller);
    //                 $admin_bal = $query_bal->row_array();

    //                 $balance = $admin_bal['balance'];

    //                 $bool_det = "Select * from bookingdetails where id=$booking_id";
    //                 $query_book = $this->db->query($bool_det);
    //                 $admin_com = $query_book->row_array();

    //                 $setting = "Select * from settings ";
    //                 $setting_book = $this->db->query($setting);
    //                 $setting_com = $setting_book->row_array();

    //                 $commision = $setting_com['commision'];
    //                 $amo = $admin_com['paid_amount'] * $commision / 100;
    //                 $driver_amo = $admin_com['paid_amount'];

    //                 $amo_bal = $amo + $balance;

    //                 // $sql_accept1 = $this->db->query("UPDATE adminlogin SET balance='$amo_bal' WHERE id = 1");

    //                 $data = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                 $car_type = $data[0]['car_type'];

    //                 $date = date("Y-m-d");
    //                 $sql = "Select * from incentive_add where  vehicle_type='$car_type' and  FIND_IN_SET($driver_id,driver_id)  and '$date' between start_date and end_date  order by id desc";
    //                 $query = $this->db->query($sql);
    //                 $incentive_add = $query->row_array();

    //                 $user_id = @$admin_com['user_id'];

    //                 $userData1 = array(
    //                     'user_id' => $user_id,
    //                     'driver_id' => $driver_id,
    //                     'booking_id' => $booking_id,
    //                     'ride_status' => 'Complete',

    //                 );

    //                 $insert = $this->db->insert("rides_complete", $userData1);

    //                 $sql_user1 = "Select count(id) as count from rides_complete where user_id=$user_id and complete_status=0";
    //                 $query_user1 = $this->db->query($sql_user1);
    //                 $count_data1 = $query_user1->result_array();

    //                 $total_trip = $count_data1[0]['count'];

    //                 $reffer_earn1 = "Select * from refferal_setting where type='User' ";
    //                 $query_reffer_earn1 = $this->db->query($reffer_earn1);
    //                 $setting_reffer_earn1 = $query_reffer_earn1->row();

    //                 $refferal_amount1 = $setting_reffer_earn1->refferal_amount;

    //                 $no_person = $setting_reffer_earn1->no_person;

    //                 $reffer_amount1 = $setting_reffer_earn1->reffer_amount;
    //                 $minimum_booking_reffer1 = $setting_reffer_earn1->minimum_booking_reffer;

    //                 if ($total_trip == $minimum_booking_reffer1) {

    //                     date_default_timezone_set("Asia/Calcutta");

    //                     $time=(date("H:i:A"));
    //                     $date=date("Y-m-d");

    //                     $userData_reffer1 = array(
    //                         'user_id' => $user_id,
    //                         'balance' => $reffer_amount1,
    //                         'Note' => 'Reffer And Earn Bonus',
    //                         'refferal_status' => '2',
    //                         'time'=>$time,
    //                         'date_added'=>$date
    //                      );

    //                      $insert = $this->db->insert("wallet_transaction", $userData_reffer1);

    //                     $user_wallet_transactions = array(
    //                         'user_id' => $user_id,
    //                         'amount' => $reffer_amount1,
    //                         'transaction_id' => 'Reffer And Earn Bonus credited to your wallet',
    //                     );
    //                     $insert = $this->db->insert("user_wallet_transactions", $user_wallet_transactions);

    //                     $this->db->set('wallet_amount', 'wallet_amount + ' . $reffer_amount1, false)->where('id', $user_id)->update('userdetails');

    //                 }

    //               // $userData_reffer1 = array(
    //                     //     'user_id' => $user_id,
    //                     //     'balance' => $reffer_amount1,
    //                     //     'Note' => 'Reffer And Earn Bonus',
    //                     //     'refferal_status' => '2',
    //                     //     'total_balance'=>$total_ref_bal
    //                     // );

    //                     // $insert = $this->db->insert("wallet_transaction", $userData_reffer1);

    //                 if (!empty($incentive_add)) {

    //                     $las_inc_id = $incentive_add['id'];
    //                     $userData = array(
    //                         'driver_id' => $driver_id,
    //                         'booking_id' => $booking_id,
    //                         'ride_status' => 'Complete',
    //                         'incentive_id' => $las_inc_id,
    //                     );

    //                     $insert = $this->db->insert("rides_complete", $userData);

    //                     $sql_user = "Select count(id) as count from rides_complete  where driver_id=$driver_id and complete_status=0";
    //                     $query_user = $this->db->query($sql_user);
    //                     $count_data = $query_user->result_array();

    //                     $count = $count_data[0]['count'];

    //                     $sql_user1 = "Select count(id) as count from rides_complete where user_id=$user_id and complete_status=0";
    //                     $query_user1 = $this->db->query($sql_user1);
    //                     $count_data1 = $query_user1->result_array();

    //                     $count1 = $count_data1[0]['count'];

    //                     $sql_user = "Select * from incentive_add where FIND_IN_SET('$driver_id',driver_id) and '$date' between start_date and end_date and is_active=1 and type=0  and vehicle_type='$car_type'";
    //                     $query_user1 = $this->db->query($sql_user);
    //                     $setting_data = $query_user1->row();

    //                     if (!empty($setting_data)) {
    //                         $max_day = $setting_data->end_date;
    //                         $inc_id = $setting_data->id;

    //                         $amount = $setting_data->amount;
    //                         $no_trips = $setting_data->trips;

    //                         $incentive_date = $data[0]['incentive_date'];

    //                         $query_wallet_inc = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");

    //                         $wallet_inc_total = $query_wallet_inc->row_array();
    //                         $total_balance_inc = 0;
    //                         if (!empty($wallet_inc_total)) {
    //                             $total_balance_inc = $wallet_inc_total['total_balance'];
    //                         }
    //                         $total_inc = (float) $total_balance_inc + (float) $amount;

    //                         $data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                         $wallet_amount = $data1[0]['wallet_amount'];
    //                         $total = $amount;
    //                         $date1 = date("Y-m-d");
    //                         if ($count <= $no_trips) {
    //                             $query_check_inc = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id and  incentive_id=$inc_id order by wallet_id desc limit 1");
    //                             $check_inc = $query_check_inc->result_array();
    //                         }

    //                         date_default_timezone_set("Asia/Calcutta");

    //                         $time=(date("H:i:s"));

    //                         $date=date("Y-m-d");

    //                         if ($count == $no_trips) {
    //                             $userData = array(
    //                                 'driver_id' => $driver_id,
    //                                 'balance' => $total,
    //                                 'Note' => 'Incentive Bonus',
    //                                 'incentive_status' => 1,
    //                                 'number_trips' => $no_trips,
    //                                 'from_date' => $incentive_date,
    //                                 'to_date' => $max_day,
    //                                 'incentive_id' => $inc_id,
    //                                 'total_balance' => $total_inc,
    //                                 'time'=>$time,
    //                                 'date_added'=>$date
    //                             );

    //                             $query_check_inc = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id and       incentive_id=$inc_id order by wallet_id desc limit 1");
    //                             $check_inc = $query_check_inc->result_array();
    //                             if (empty($check_inc)) {
    //                                 $insert = $this->db->insert("wallet_transaction", $userData);
    //                             }

    //                             $this->db->query("UPDATE rides_complete SET complete_status='1' WHERE driver_id = " . $driver_id);

    //                             $this->db->set('wallet_amount', 'wallet_amount + ' . $total)->where('id', $driver_id)->update('driver_details');

    //                         }

    //                         $query = $this->db->query("INSERT INTO complete_incentive_ride (driver_id, incentive_id,date_added) VALUES ($driver_id, $inc_id,'$date1')");
    //                     }

    //                     $get_dri = "Select * from driver_details where id='$driver_id'";
    //                     $query_get_dri = $this->db->query($get_dri);
    //                     $setting_dri = $query_get_dri->row();
    //                     $driver_date = date("Y-m-d", strtotime($setting_dri->created_at));
    //                     $sql_user = "Select * from joining_bonus where is_active=1 and vehicle_type='$car_type'";
    //                     $query_user = $this->db->query($sql_user);
    //                     $setting_data = $query_user->row();
    //                     $days = $setting_data->start_date;
    //                     $date_cur_plus = date($driver_date, strtotime("+$days days"));

    //                     $new_date = date("Y-m-d");
    //                     if ($date_cur_plus <= $new_date) {
    //                         $max_day = $setting_data->end_date;
    //                         $inc_id = $setting_data->id;

    //                         $amount = $setting_data->amount;
    //                         $no_trips = $setting_data->trips;

    //                         $incentive_date = $data[0]['incentive_date'];

    //                         $data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                         $wallet_amount = $data1[0]['wallet_amount'];

    //                         $query_wallet_bou = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");

    //                         $wallet_bou_total = $query_wallet_bou->row_array();

    //                         $total_balance_bou = 0;
    //                         if (!empty($wallet_bou_total)) {
    //                             $total_balance_bou = $wallet_bou_total['total_balance'];
    //                         }

    //                         $total_bou = (float) $total_balance_bou + (float) $amount;
    //                         $bounus_status = "Select * from wallet_transaction where driver_id=$driver_id and incentive_bounus_status=1";
    //                         $query_bounus_status = $this->db->query($bounus_status);
    //                         $bounus_status_true = $query_bounus_status->result_array();
    //                         $car_type = $data1[0]['car_type'];

    //                         $query = $this->db->query("SELECT * FROM incentive_add WHERE FIND_IN_SET('$driver_id', driver_id) and type = 1 AND vehicle_type='$car_type' order by id Desc");

    //                         $cou_id = $query->row_array();

    //                         $new_cou_id = @$cou_id['id'];
    //                         if (empty($bounus_status_true)) {
    //                             if ($count <= $no_trips) {
    //                                 $date1 = date("Y-m-d");
    //                                 $query = $this->db->query("INSERT INTO complete_incentive_ride (driver_id, incentive_id,date_added) VALUES ($driver_id, $new_cou_id,'$date1')");
    //                             }

    //                             date_default_timezone_set("Asia/Calcutta");

    //                             $time=(date("H:i:A"));
    //                             $date=date("Y-m-d");
    //                             if ($count == $no_trips) {
    //                                 $userData = array(
    //                                     'driver_id' => $driver_id,
    //                                     'balance' => $amount,
    //                                     'Note' => 'Joining Bonus',
    //                                     'incentive_bounus_status' => 1,
    //                                     'number_trips' => $no_trips,
    //                                     'from_date' => $incentive_date,
    //                                     'to_date' => $max_day,
    //                                     'incentive_id' => $inc_id,
    //                                     'total_balance' => $total_bou,
    //                                     'time'=>$time,
    //                                     'date_added'=>$date
    //                                 );
    //                                 $insert = $this->db->insert("wallet_transaction", $userData);

    //                                // print_r($this->db->last_query());die;
    //                                 $this->db->query("UPDATE rides_complete SET complete_status='1' WHERE driver_id = " . $driver_id);
    //                             }
    //                         }
    //                     }

    //                     $reffer_earn = "Select * from refferal_setting where type='Driver' ";
    //                     $query_reffer_earn = $this->db->query($reffer_earn);
    //                     $setting_reffer_earn = $query_reffer_earn->row();
    //                     $refferal_amount = $setting_reffer_earn->refferal_amount;

    //                     $reffer_amount = $setting_reffer_earn->reffer_amount;
    //                     $minimum_booking_reffer = $setting_reffer_earn->minimum_booking_reffer;

    //                     $user_id = @$admin_com['user_id'];

    //                     $reffer_earn1 = "Select * from refferal_setting where type='User' ";
    //                     $query_reffer_earn1 = $this->db->query($reffer_earn1);
    //                     $setting_reffer_earn1 = $query_reffer_earn1->row();

    //                     $refferal_amount1 = $setting_reffer_earn1->refferal_amount;

    //                     $no_person = $setting_reffer_earn1->no_person;

    //                     $reffer_amount1 = $setting_reffer_earn1->reffer_amount;
    //                     $minimum_booking_reffer1 = $setting_reffer_earn1->minimum_booking_reffer;

    //                     $reffer_earn13 = "Select count(wallet_id) as count  from wallet_transaction where refferal_status='1' ";
    //                     $query_reffer_earn3 = $this->db->query($reffer_earn13);
    //                     $setting_reffer_earn3 = $query_reffer_earn3->row_array();

    //                     $total_count = $setting_reffer_earn3['count'];

    //                     // $userData_reffer1 = array(
    //                     //     'user_id' => $user_id,
    //                     //     'balance' => $reffer_amount1,
    //                     //     'Note' => 'Reffer And Earn Bonus',
    //                     //     'refferal_status' => '2',
    //                     //     'total_balance'=>$total_ref_bal
    //                     // );

    //                     // $insert = $this->db->insert("wallet_transaction", $userData_reffer1);

    //                     if ($no_person != $total_count) {

    //                         if ($minimum_booking_reffer1 == $count1) {
    //                             $reffer_data1 = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

    //                             if (!empty($reffer_data1[0]['friends_code'])) {
    //                                 $friend_code_check = $this->dynamic_model->getdatafromtable('userdetails', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                                 if (!empty($friend_code_check)) {
    //                                     $wallet_amount = $reffer_data1[0]['wallet_amount'];
    //                                     $total_reffer = $wallet_amount + $reffer_amount1;

    //                                     date_default_timezone_set("Asia/Calcutta");

    //                                     $date=date("Y-m-d");

    //                                     $time=(date("H:i:A"));

    //                                     $userData_reffer1 = array(
    //                                         'user_id' => $user_id,
    //                                         'balance' => $reffer_amount1,
    //                                         'Note' => 'Reffer And Earn Bonus',
    //                                         'refferal_status' => '1',
    //                                         'date_added'=>$date,
    //                                         'time'=>$time
    //                                     );

    //                                     /*$insert = $this->db->insert("wallet_transaction", $userData_reffer1);
    //                                     $sql_accept1 = $this->db->query(
    //                                     "UPDATE driver_details SET wallet_amount='$total_reffer' WHERE id = " . $driver_id
    //                                     );*/

    //                                     $reffer_data2 = $this->dynamic_model->getdatafromtable('userdetails', array("referral_code" => $reffer_data1[0]['friends_code']));

    //                                     $wallet_amount1 = $reffer_data2[0]['wallet_amount'];
    //                                     $user_id = $reffer_data2[0]['id'];
    //                                     $total_reffer1 = $wallet_amount1 + $reffer_amount1;

    //                                     $query_wallet_ref = $this->db->query("SELECT * FROM wallet_transaction WHERE user_id= $user_id order by wallet_id desc limit 1");

    //                                     $wallet_ref_total = $query_wallet_ref->row_array();

    //                                     $total_ref_bal = $total_reffer;

    //                                     // $userData_reffer1 = array(
    //                                     //     'user_id' => $user_id,
    //                                     //     'balance' => $reffer_amount1,
    //                                     //     'Note' => 'Reffer And Earn Bonus',
    //                                     //     'refferal_status' => '2',
    //                                     //     'total_balance'=>$total_ref_bal
    //                                     // );

    //                                     $insert = $this->db->insert("wallet_transaction", $userData_reffer1);

    //                                     $sql_accept = $this->db->query(
    //                                         "UPDATE userdetails SET wallet_amount='$total_reffer1' WHERE id = " . $user_id
    //                                     );
    //                                 }
    //                             }
    //                         }
    //                     }

    //                     if ($count == $minimum_booking_reffer) {
    //                         $reffer_data1 = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));
    //                         if (!empty($reffer_data1[0]['friends_code'])) {
    //                             $friend_code_check = $this->dynamic_model->getdatafromtable('driver_details', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                             if (!empty($friend_code_check)) {
    //                                 $wallet_amount = $data1[0]['wallet_amount'];
    //                                 $total_reffer = $wallet_amount + $reffer_amount;

    //                                 $userData_reffer1 = array(
    //                                     'driver_id' => $driver_id,
    //                                     'balance' => $reffer_amount,
    //                                     'Note' => 'Reffer And Earn Bonus',
    //                                     'refferal_status' => '1',
    //                                 );

    //                                 /*$insert = $this->db->insert("wallet_transaction", $userData_reffer1);
    //                                 $sql_accept1 = $this->db->query(
    //                                 "UPDATE driver_details SET wallet_amount='$total_reffer' WHERE id = " . $driver_id
    //                                 );*/

    //                                 $reffer_data2 = $this->dynamic_model->getdatafromtable('driver_details', array("referral_code" => $reffer_data1[0]['friends_code']));
    //                                 $wallet_amount1 = @$reffer_data2[0]['wallet_amount'];
    //                                 $driver_id1 = @$reffer_data2[0]['id'];
    //                                 $total_reffer1 = @$wallet_amount1 + $reffer_amount;

    //                                 $query_wallet_ref = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id1 order by wallet_id desc limit 1");

    //                                 $wallet_ref_total = $query_wallet_ref->row_array();

    //                                 $total_ref_bal = $wallet_ref_total['total_balance'];

    //                                 date_default_timezone_set("Asia/Calcutta");

    //                                 $time=(date("H:i:A"));
    //                                 $date=date("Y-m-d");
    //                                 $userData_reffer = array(
    //                                     'driver_id' => $reffer_data2[0]['id'],
    //                                     'balance' => $reffer_amount,
    //                                     'Note' => 'Reffer And Earn Bonus',
    //                                     'refferal_status' => '2',
    //                                     'total_balance' => $total_ref_bal,
    //                                     'time'=>$time,
    //                                     'date_added'=>$date
    //                                 );

    //                                 $insert = $this->db->insert("wallet_transaction", $userData_reffer);

    //                                 $sql_accept = $this->db->query(
    //                                     "UPDATE driver_details SET wallet_amount='$total_reffer1' WHERE id = " . $reffer_data2[0]['id']
    //                                 );
    //                             }
    //                         }
    //                     }
    //                 }
    //                 $sql = "SELECT * FROM `settings` `s` ";
    //                 $query = $this->db->query($sql);
    //                 $setting_data = $query->result_array();

    //                 $final_commision = 0;

    //                 if (!empty($setting_data)) {

    //                     $commision = $setting_data[0]['commision'];

    //                     $final_commision = $amo;

    //                     $driver_wallet = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $driver_id));

    //                     $wallet_amount1_dri = $driver_wallet[0]['wallet_amount'];

    //                     $deduct_amount = $wallet_amount1_dri - $final_commision;

    //                     date_default_timezone_set("Asia/Calcutta");

    //                     $time = date("H:i:A");

    //                     $date = date("Y-m-d");

    //                     $userData_reffer = array(
    //                         'driver_id' => $driver_id,
    //                         'balance' => $final_commision,
    //                         'Note' => 'Deduct Admin Commission',
    //                         'date_added'=>$date,
    //                         'time'=>$time
    //                     );

    //                     $insert = $this->db->insert("wallet_transaction", $userData_reffer);
    //                     $sql_accept = $this->db->query("UPDATE driver_details SET wallet_amount='$deduct_amount' WHERE id = " . $driver_id);
    //                 }

    //                 date_default_timezone_set("Asia/Calcutta");

    //                 $date_added=(date("Y-m-d H:i:s"));

    //                 $this->db->query("UPDATE bookingdetails SET admin_commision='$final_commision',date_added='$date_added' WHERE id = " . $booking_id);

    //                 $query_wallet_book = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $driver_id order by wallet_id desc limit 1");

    //                 $wallet_book_total = $query_wallet_book->row_array();
    //                 $total_balance_book = 0;
    //                 if (!empty($wallet_book_total)) {
    //                     $total_balance_book = $wallet_book_total['total_balance'];
    //                 }

    //                 $transaction = $admin_com['transaction'];
    //                 $total_book_amo = $total_balance_book;
    //                 if ($transaction != 'Cash') {
    //                     $total_book_amo = (float) $total_balance_book + (float) $driver_amo;
    //                 }
    //                 $book_id = $admin_com['id'];

    //                 date_default_timezone_set("Asia/Calcutta");
    //                 $time=(date("H:i:A"));
    //                 $date=date("Y-m-d");
    //                 $userData = array(
    //                     'driver_id' => $driver_id,
    //                     'balance' => $driver_amo,
    //                     'Note' => "You Have Complete Ride Booking id $book_id Amount $driver_amo",
    //                     'total_balance' => $total_book_amo,
    //                     'booking_trip' => 1,
    //                     'date_added'=>$date,
    //                     'time'=>$time
    //                 );
    //                 $insert = $this->db->insert("wallet_transaction", $userData);

    //                 $sql = "Select * from bookingdetails where  id=$booking_id";
    //                 $query = $this->db->query($sql);
    //                 $data = $query->row();

    //                 $data_user = $data->user_id;
    //                 $sql_user = "Select * from userdetails where id=$data_user";
    //                 $query_user = $this->db->query($sql_user);
    //                 $user_data = $query_user->row();
    //                 $user_name = $user_data->username;

    //                 $sql_driver = "Select * from driver_details where id=$driver_id";
    //                 $query_driver = $this->db->query($sql_driver);
    //                 $driver_data = $query_driver->row();
    //                 $query = $this->db->query("SELECT * FROM bookingdetails where id = " . $booking_id);
    //                 $book = $query->result_array();

    //                 $book_id = $book[0]['id'];

    //                 $name = $driver_data->name;
    //                 $phone = $driver_data->phone;

    //                 $fcm_ids = $user_data->device_id;

    //                 $msg = "Your ride completed";
    //                 $fcmMsg = array(
    //                     'title' => $msg,
    //                     'body' => $book_id,
    //                     'android' => array(
    //                         'channelId' => 'high_importance_channel',
    //                         'importance' => 'high',
    //                         'priority' => 'high',
    //                     ),
    //                 );
    //                 $this->send_notification($fcmMsg, $fcm_ids, $data);
    //                 if ($sql_accept) {

    //                     $this->response([

    //                         'status' => true,

    //                         'message' => 'You Have Complete Ride',

    //                     ], REST_Controller::HTTP_OK);
    //                 } else {

    //                     $this->response([

    //                         'status' => true,

    //                         'message' => 'Server Error',

    //                     ], REST_Controller::HTTP_OK);
    //                 }
    //             } else {

    //                 $this->response([

    //                     'status' => true,

    //                     'message' => 'status not correct',

    //                 ], REST_Controller::HTTP_OK);

    //             }
    //         } else {

    //             $this->response([

    //                 'status' => true,

    //                 'message' => 'Booking Not Found',

    //             ], REST_Controller::HTTP_OK);
    //         }

    //     }
    // }

    public function send_notification($fcmMsg, $registrationIDs_chunks, $data_book = '')
    {

        $fcmFields = [];
        //$registrationIDs_chunks1= json_encode($registrationIDs_chunks);
        //print_r($registrationIDs_chunks);
        $registrationIDs[] = $registrationIDs_chunks;

        $fcmFields = array(
            'registration_ids' => $registrationIDs, // expects an array of ids
            'priority' => 'high',
            'notification' => $fcmMsg,
            'data' => $data_book,
            //   'data' => $fcmMsg,
        );

        send_notification($fcmMsg, $registrationIDs, $data_book);
        return false;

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



    public function send_notification2($fcmMsg, $registrationIDs_chunks, $data_book = [])
    {
        $fcmFields = [];
        //$registrationIDs_chunks1= json_encode($registrationIDs_chunks);
        //print_r($registrationIDs_chunks);
        $registrationIDs[] = $registrationIDs_chunks;

        $fcmFields = array(
            'registration_ids' => $registrationIDs, // expects an array of ids
            'priority' => 'high',
            'notification' => $fcmMsg,

            //   'data' => $fcmMsg,
        );

        send_notification($fcmMsg, $registrationIDs, $data_book);
        return false;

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


    public function get_driver_booking_ride_post()
    {

        $assigned_for = $this->post('driver_id');
        if (empty($assigned_for)) {

            $this->response([

                'status' => false,

                'message' => 'Driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "SELECT bookingdetails.*,bookingdetails.latitude as  book_latitude,bookingdetails.longitude as  book_longitude,trip_types.type as trip_type, trip_types.image as trip_image, bookingdetails.id as booking_id,userdetails.* ,userdetails.user_image as user_image1,userdetails.username as user_name1,driver_details.*
                FROM bookingdetails JOIN userdetails ON userdetails.id =bookingdetails.user_id
                JOIN driver_details ON driver_details.id =bookingdetails.assigned_for
                LEFT JOIN trip_types ON trip_types.id = bookingdetails.trip_id
                WHERE (bookingdetails.status != 'Cancelled' AND bookingdetails.status != 'complete') AND bookingdetails.assigned_for=$assigned_for ORDER BY bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
// print_r($data);die;

            $admin_settings = $this->db->select('commision')->get('settings')->row_array();

            for ($i = 0; $i < count($data); $i++) {
                $base_url = base_url();
                // $data[$i]['admin_commision'] = isset($admin_settings['commision']) ? $admin_settings['commision'] : 0;
                $data[$i]['pan_card'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['pan_card']);
                $data[$i]['trip_image'] = ($data[$i]['trip_image']) ? base_url() . $data[$i]['trip_image'] : $data[$i]['trip_image'];
                $data[$i]['aadhar_card'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['aadhar_card']);
                $data[$i]['vehical_imege'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['vehical_imege']);
                $data[$i]['driving_licence_photo'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['driving_licence_photo']);
                $data[$i]['insurance'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['insurance']);
                $data[$i]['user_image'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['user_image']);
                $data[$i]['user_image1'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['user_image1']);
            }
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get Booking detail',
                    'data' => $data,
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function get_driver_schedule_booking_ride_post()
    {
        $assigned_for = $this->post('driver_id');
        $id = $this->post('id');
        if (empty($assigned_for)) {

            $this->response([

                'status' => false,

                'message' => 'Driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "SELECT bookingdetails.*,bookingdetails.latitude as  book_latitude,bookingdetails.longitude as  book_longitude, bookingdetails.id as booking_id,userdetails.* ,userdetails.user_image as user_image1,userdetails.username as user_name1,driver_details.* FROM bookingdetails JOIN userdetails ON userdetails.id =bookingdetails.user_id
                JOIN driver_details ON driver_details.id =bookingdetails.assigned_for
                WHERE bookingdetails.assigned_for=$assigned_for AND bookingdetails.id=$id ORDER BY bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();

            $admin_settings = $this->db->select('commision')->get('settings')->row_array();

            for ($i = 0; $i < count($data); $i++) {
                $base_url = base_url();
                // $data[$i]['admin_commision'] = isset($admin_settings['commision']) ? $admin_settings['commision'] : 0;
                $data[$i]['pan_card'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['pan_card']);
                $data[$i]['aadhar_card'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['aadhar_card']);
                $data[$i]['vehical_imege'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['vehical_imege']);
                $data[$i]['driving_licence_photo'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['driving_licence_photo']);
                $data[$i]['insurance'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['insurance']);
                $data[$i]['user_image'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['user_image']);
                $data[$i]['user_image1'] = (base_url() . '/upload/customer_profiles/' . $data[$i]['user_image1']);
            }
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get Booking detail',
                    'data' => $data,
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function get_rental_driver_booking_ride_post()
    {

        $assigned_for = $this->post('driver_id');
        if (empty($assigned_for)) {

            $this->response([

                'status' => false,

                'message' => 'Driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "SELECT bookingdetails.*, bookingdetails.latitude as  book_latitude, bookingdetails.longitude as book_longitude, bookingdetails.id as booking_id,userdetails.* ,userdetails.user_image as user_image1,userdetails.username as user_name1,driver_details.*
                FROM bookingdetails JOIN userdetails ON userdetails.id =bookingdetails.user_id
                JOIN driver_details ON driver_details.id =bookingdetails.assigned_for
                WHERE (bookingdetails.accept_reject=1 OR bookingdetails.accept_reject=6) AND bookingdetails.assigned_for=$assigned_for  AND booking_type = 'Rental Booking' ORDER BY bookingdetails.id DESC";
            $query = $this->db->query($sql);
            $data = $query->result_array();

            $admin_settings = $this->db->select('commision')->get('settings')->row_array();

            for ($i = 0; $i < count($data); $i++) {
                $base_url = base_url();
                // $data[$i]['admin_commision'] = isset($admin_settings['commision']) ? $admin_settings['commision'] : 0;
                $data[$i]['pan_card'] = ('https://developmentalphawizz.com/taxi/upload/customer_profiles/' . $data[$i]['pan_card']);
                $data[$i]['aadhar_card'] = ('https://developmentalphawizz.com/taxi//upload/customer_profiles/' . $data[$i]['aadhar_card']);
                $data[$i]['vehical_imege'] = ('https://developmentalphawizz.com/taxi//upload/customer_profiles/' . $data[$i]['vehical_imege']);
                $data[$i]['driving_licence_photo'] = ('https://developmentalphawizz.com/taxi/upload/customer_profiles/' . $data[$i]['driving_licence_photo']);
                $data[$i]['insurance'] = ('https://developmentalphawizz.com/taxi/upload/customer_profiles/' . $data[$i]['insurance']);
                $data[$i]['user_image'] = ('https://developmentalphawizz.com/taxi/upload/customer_profiles/' . $data[$i]['user_image']);
                $data[$i]['user_image1'] = ('https://developmentalphawizz.com/taxi/upload/customer_profiles/' . $data[$i]['user_image1']);
            }
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get Booking detail',
                    'data' => $data,
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function get_todayride_post()
    {

        // $current_date=date("t");
        $type = $this->post('type');

        $assigned_for = $this->post('driver_id');
        $whr = "";
        if ($type == 'today') {
            $date = date('Y-m-d');
            $whr = "and  bookingdetails.pickup_date='$date' ";
        } else {
            $date = date("Y-m-d", strtotime("+7 day"));
            $whr = "and  bookingdetails.pickup_date<='$date' ";
        }
        $sql = "Select *,driver_details.user_image as driver_image,userdetails.user_image as user_image from  bookingdetails  bookingdetails left join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.assigned_for='$assigned_for' AND bookingdetails.status='complete' $whr";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails left join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.assigned_for='$assigned_for' AND bookingdetails.status='complete' and bookingdetails.created_date<='$date' $whr";
        $query = $this->db->query($sql);

        $data1 = $query->row();

        $total_amount = $data1->total_amount;
        $total_ride = $data1->total_ride;
        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'total_amount' => $total_amount,
                'total_ride' => $total_ride,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_single_booking_post()
    {

        $booking_id = $this->post('booking_id');

        $sql = "SELECT CONCAT(bookingdetails.pickup_date, ' ', bookingdetails.pickup_time) as dtime, bookingdetails.*,driver_details.user_image AS driver_image,bookingdetails.latitude AS  book_latitude,bookingdetails.longitude AS  book_longitude,userdetails.user_image AS user_image1 ,bookingdetails.id AS booking_id,userdetails.*,driver_details.* 
        FROM bookingdetails 
        LEFT JOIN vehicles ON vehicles.id = bookingdetails.vehicle_id
        LEFT JOIN userdetails ON userdetails.id =bookingdetails.user_id
        LEFT JOIN driver_details ON driver_details.id = bookingdetails.assigned_for
        WHERE `booking_type` = 'schedule' AND `bookingdetails`.`id`='$booking_id' ORDER BY bookingdetails.id DESC";

        $query = $this->db->query($sql);
        $data = $query->result_array();

        $result = $this->db->where_in('title', ['start_meter', 'end_meter'])->where('booking_id', $booking_id)->get('booking_images')->result_array();

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'data' => $data,
                'odhometer' => $result
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
                'data' => [],
                'odho_meter' => []
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_all_complete_post()
    {
        $type = $this->post('type');
        $assigned_for = $this->post('driver_id');

        if ($type == 1) {

            $date = date('Y-m-d H:i:s');

            // car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,
            // LEFT JOIN car_categories ON car_categories.id = vehicles.vehicle_cat	
            // LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
            // CONCAT(bookingdetails.pickup_date, ' ', bookingdetails.pickup_time) <= '$date'  AND
            $sql = "SELECT car_model.car_model as vehicle_model,trip_types.type as trip_type,CONCAT(bookingdetails.pickup_date, ' ', bookingdetails.pickup_time) as dtime, bookingdetails.*,driver_details.user_image AS driver_image,bookingdetails.latitude AS  book_latitude,bookingdetails.longitude AS  book_longitude,userdetails.user_image AS user_image1 ,bookingdetails.id AS booking_id,userdetails.*, bookingdetails.username as username, driver_details.* 
            FROM bookingdetails 
            LEFT JOIN car_model ON car_model.id = bookingdetails.vehicle_id
            LEFT JOIN trip_types ON trip_types.id = bookingdetails.trip_id
            LEFT JOIN userdetails ON userdetails.id =bookingdetails.user_id
            LEFT JOIN driver_details ON driver_details.id = bookingdetails.assigned_for
            WHERE  (`bookingdetails`.`assigned_for`='$assigned_for') AND (bookingdetails.status !='Cancelled' AND bookingdetails.status !='complete' ) ORDER BY bookingdetails.id DESC";


            $query = $this->db->query($sql);
            $data = $query->result_array();

            $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='$type'  and  bookingdetails.booking_type != 'Rental Booking' and bookingdetails.assigned_for='$assigned_for'";
            $query = $this->db->query($sql);
            $data1 = $query->row();
        } else {

            $type = $this->post('type'); // 1 = pending, 3 complete, 4 = cancelled

            if ($type == 3) {
                $sql = "SELECT car_model.car_model as vehicle_model,trip_types.type as trip_type, bookingdetails.*,driver_details.user_image as driver_image,bookingdetails.latitude as  book_latitude,bookingdetails.longitude as  book_longitude,userdetails.user_image as user_image1, bookingdetails.username as username ,bookingdetails.id as booking_id,userdetails.*,driver_details.*
                from bookingdetails
                LEFT JOIN car_model ON car_model.id = bookingdetails.vehicle_id
                LEFT JOIN trip_types ON trip_types.id = bookingdetails.trip_id
                LEFT join userdetails on userdetails.id =bookingdetails.user_id
                LEFT join driver_details on driver_details.id =bookingdetails.assigned_for  
                where (bookingdetails.assigned_for='$assigned_for') AND bookingdetails.status = 'complete' order by bookingdetails.id desc";
                $query = $this->db->query($sql);
                $data = $query->result_array();
            } else if ($type == 4) {

                $sql = "SELECT car_model.car_model as vehicle_model,trip_types.type as trip_type, bookingdetails.*,driver_details.user_image as driver_image,bookingdetails.latitude as  book_latitude,bookingdetails.longitude as  book_longitude,userdetails.user_image as user_image1, bookingdetails.username as username ,bookingdetails.id as booking_id,userdetails.*,driver_details.*
                from bookingdetails
                LEFT JOIN car_model ON car_model.id = bookingdetails.vehicle_id
                LEFT JOIN trip_types ON trip_types.id = bookingdetails.trip_id
                LEFT join userdetails on userdetails.id =bookingdetails.user_id
                LEFT join driver_details on driver_details.id =bookingdetails.assigned_for 
                where ( bookingdetails.assigned_for='$assigned_for')  AND bookingdetails.status = 'Cancelled' order by bookingdetails.id desc";
                $query = $this->db->query($sql);
                $data = $query->result_array();
            }


            $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for   where bookingdetails.accept_reject='$type' and  bookingdetails.booking_type != 'Rental Booking' and   bookingdetails.assigned_for='$assigned_for'";
            $query = $this->db->query($sql);
            $data1 = $query->row();
        }
        // print_r($data);exit;

        $admin_settings = $this->db->select('commision')->get('settings')->row_array();

        $total_amount = $data1->total_amount;
        $total_ride = $data1->total_ride;
        if (!empty($data)) {

            // $results[$ikey]['pickup_date_time'] = date('d M, Y h:i A', strtotime($result['pickup_date_time']));

            foreach ($data as $rkey => $res) {
                $data[$rkey]['pickup_date'] = date('d M, Y', strtotime($res['pickup_date']));
                $data[$rkey]['pickup_time'] = date('h:i A', strtotime($res['pickup_time']));
                $data[$rkey]['return_date'] = $res['return_date'] != '' ? date('d M, Y h:i A', strtotime($res['return_date'])) : '';

            }

            // foreach ($data as $rkey => $res) {

            //     // ===== FORMAT DATES =====
            //     $data[$rkey]['pickup_date'] = date('d M, Y', strtotime($res['pickup_date']));
            //     $data[$rkey]['pickup_time'] = date('h:i A', strtotime($res['pickup_time']));
            //     $data[$rkey]['return_date'] = $res['return_date'] != '' 
            //         ? date('d M, Y h:i A', strtotime($res['return_date'])) 
            //         : '';

            //     // ===== CALCULATION START =====

            //     // Datetime
            //     $from = new DateTime($res['pickup_date'] . ' ' . $res['pickup_time']);
            //     $to = !empty($res['return_date']) 
            //         ? new DateTime($res['return_date']) 
            //         : new DateTime();

            //     $interval = $from->diff($to);
            //     $total_hours = ($interval->days * 24) + $interval->h + ($interval->i / 60);

            //     // Settings (you can move this outside loop for optimization)
            //     $setting = $this->db->get('settings')->row();
            //     $night_start = $setting->night_start_time;
            //     $night_end = $setting->night_end_time;

            //     // Car data
            //     $car = $this->db->where('id', $res['vehicle_id'])->get('car_model')->row();

            //     $per_hour = (float) ($car->per_hour_charges ?? 0);
            //     $night_per_hour = (float) ($car->per_hour_night_charges ?? $setting->night_incentive_amount);

            //     // Night hours
            //     $night_hours = 0;
            //     $period = new DatePeriod($from, new DateInterval('PT1H'), $to);

            //     foreach ($period as $hour) {
            //         $current_time = $hour->format('H:i:s');

            //         if ($night_start > $night_end) {
            //             if ($current_time >= $night_start || $current_time < $night_end) $night_hours++;
            //         } else {
            //             if ($current_time >= $night_start && $current_time < $night_end) $night_hours++;
            //         }
            //     }

            //     $day_hours = $total_hours - $night_hours;

            //     // Amounts
            //     $day_amount = $day_hours * $per_hour;
            //     $night_amount = $night_hours * $night_per_hour;

            //     // Distance
            //     $distance_km = $res['distance'] ?? 0;
            //     $per_km_charge = $setting->per_km_charge ?? 0;
            //     $distance_amount = $distance_km * $per_km_charge;

            //     // Base amount
            //     $base_amount = $day_amount + $night_amount + $distance_amount;

            //     // ===== ASSIGN TO RESPONSE =====

            //     $data[$rkey]['total_hours'] = round($total_hours, 2);
            //     $data[$rkey]['day_hours'] = round($day_hours, 2);
            //     $data[$rkey]['night_hours'] = $night_hours;

            //     $data[$rkey]['distance_km'] = $distance_km;
            //     $data[$rkey]['per_km_charge'] = $per_km_charge;
            //     $data[$rkey]['distance_amount'] = round($distance_amount, 2);

            //     $data[$rkey]['day_amount'] = round($day_amount, 2);
            //     $data[$rkey]['night_charge'] = round($night_amount, 2);

            //     $data[$rkey]['base_amount'] = round($base_amount, 2);
            // }

            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'total_amount' => $total_amount,
                'total_ride' => $total_ride,
                'admin_commision' => isset($admin_settings['commision']) ? $admin_settings['commision'] : 0,
                'data' => $data
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }
    
    // public function get_all_complete_post() {
    //     $type = $this->post('type');

    //     $assigned_for = $this->post('driver_id');

    //     if ($type == '1') {

    //         $date = date('Y-m-d H:i:s');

    //         // car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,
    //         // LEFT JOIN car_categories ON car_categories.id = vehicles.vehicle_cat	
    //         // LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
    //         // CONCAT(bookingdetails.pickup_date, ' ', bookingdetails.pickup_time) <= '$date'  AND
    //         $sql = "SELECT car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,CONCAT(bookingdetails.pickup_date, ' ', bookingdetails.pickup_time) as dtime, car_categories.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no, car_categories.luggage_capacity as luggage_carrier, bookingdetails.*,driver_details.user_image AS driver_image,bookingdetails.latitude AS  book_latitude,bookingdetails.longitude AS  book_longitude,userdetails.user_image AS user_image1 ,bookingdetails.id AS booking_id,userdetails.*, bookingdetails.username as username, driver_details.* 
    //         FROM bookingdetails 
    //         LEFT JOIN vehicles ON vehicles.id = bookingdetails.vehicle_id
    //         LEFT JOIN car_categories ON car_categories.id = bookingdetails.taxi_id
    //         LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
    //         LEFT JOIN userdetails ON userdetails.id =bookingdetails.user_id
    //         LEFT JOIN driver_details ON driver_details.id = bookingdetails.assigned_for
    //         WHERE  (`bookingdetails`.`assigned_for`='$assigned_for' AND `booking_type` = 'schedule') AND (bookingdetails.status !='Cancelled' AND bookingdetails.status !='complete' ) ORDER BY bookingdetails.id DESC";

    //         $query = $this->db->query($sql);
    //         $data = $query->result_array();

    //         $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='$type'  and  bookingdetails.booking_type != 'Rental Booking' and bookingdetails.assigned_for='$assigned_for'";
    //         $query = $this->db->query($sql);
    //         $data1 = $query->row();

    //     } else {

    //         $type = $this->post('type'); // 2 = pending, 3 complete, 4 = cancelled

    //         if($type == 3) {
    //             $sql = "SELECT car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model, car_categories.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no,  car_categories.luggage_capacity as luggage_carrier, bookingdetails.*,driver_details.user_image as driver_image,bookingdetails.latitude as  book_latitude,bookingdetails.longitude as  book_longitude,userdetails.user_image as user_image1, bookingdetails.username as username ,bookingdetails.id as booking_id,userdetails.*,driver_details.*
    //             from bookingdetails
    //             LEFT join vehicles on vehicles.id = bookingdetails.taxi_id
    //             LEFT JOIN car_categories ON car_categories.id = vehicles.vehicle_cat
    //             LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
    //             LEFT join userdetails on userdetails.id =bookingdetails.user_id
    //             LEFT join driver_details on driver_details.id =bookingdetails.assigned_for 
    //             where (bookingdetails.assigned_for='$assigned_for') AND bookingdetails.status = 'complete' order by bookingdetails.id desc";
    //             $query = $this->db->query($sql);
    //             $data = $query->result_array();
    //         } else if($type == 4) {

    //             $sql = "SELECT car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,vehicles.fuel_type, vehicles.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no, vehicles.luggage_carrier, bookingdetails.*,driver_details.user_image as driver_image,bookingdetails.latitude as  book_latitude,bookingdetails.longitude as  book_longitude,userdetails.user_image as user_image1, bookingdetails.username as username ,bookingdetails.id as booking_id,userdetails.*,driver_details.*
    //             from bookingdetails
    //             LEFT join vehicles on vehicles.id = bookingdetails.taxi_id
    //             LEFT JOIN car_categories ON car_categories.id = vehicles.vehicle_cat	
    //             LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
    //             LEFT join userdetails on userdetails.id =bookingdetails.user_id
    //             LEFT join driver_details on driver_details.id =bookingdetails.assigned_for 
    //             where ( bookingdetails.assigned_for='$assigned_for')  AND bookingdetails.status = 'Cancelled' order by bookingdetails.id desc";
    //             $query = $this->db->query($sql);
    //             $data = $query->result_array();
    //         }


    //         $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for   where bookingdetails.accept_reject='$type' and  bookingdetails.booking_type != 'Rental Booking' and   bookingdetails.assigned_for='$assigned_for'";
    //         $query = $this->db->query($sql);
    //         $data1 = $query->row();
    //     }

    //     $admin_settings = $this->db->select('commision')->get('settings')->row_array();

    //     $total_amount = $data1->total_amount;
    //     $total_ride = $data1->total_ride;
    //     if (!empty($data)) {

    //         // $results[$ikey]['pickup_date_time'] = date('d M, Y h:i A', strtotime($result['pickup_date_time']));

    //         foreach ($data as $rkey => $res) {
    //             $data[$rkey]['pickup_date'] = date('d M, Y', strtotime($res['pickup_date']));
    //             $data[$rkey]['pickup_time'] = date('h:i A', strtotime($res['pickup_time']));
    //             $data[$rkey]['return_date'] = $res['return_date']!='' ? date('d M, Y h:i A', strtotime($res['return_date'])) : '';
    //         }

    //         $this->response([
    //             'status' => true,
    //             'message' => 'Get Booking detail',
    //             'total_amount' => $total_amount,
    //             'total_ride' => $total_ride,
    //             'admin_commision' => isset($admin_settings['commision']) ? $admin_settings['commision'] : 0,
    //             'data' => $data
    //         ], REST_Controller::HTTP_OK);
    //     } else {
    //         $this->response([
    //             'status' => false,
    //             'message' => 'Not found',
    //         ], REST_Controller::HTTP_OK);
    //     }
    // }

    public function get_all_complete_single_post()
    {
        $type = $this->post('type');

        $assigned_for = $this->post('driver_id');
        $booking_id = $this->post('booking_id');

        // car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,
        // LEFT JOIN car_categories ON car_categories.id = vehicles.vehicle_cat	
        // LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model



        $sql = "SELECT car_model.car_model as vehicle_model,trip_types.type as trip_type,bookingdetails.*,driver_details.user_image AS driver_image,bookingdetails.latitude AS  book_latitude,bookingdetails.longitude AS  book_longitude,userdetails.user_image AS user_image1 ,bookingdetails.id AS booking_id,userdetails.*, bookingdetails.username as username,driver_details.* 
        FROM bookingdetails 
        LEFT JOIN car_model ON car_model.id = bookingdetails.vehicle_id
        LEFT JOIN trip_types ON trip_types.id = bookingdetails.trip_id 	
        LEFT JOIN userdetails ON userdetails.id =bookingdetails.user_id
        LEFT JOIN driver_details ON driver_details.id = bookingdetails.assigned_for
        WHERE bookingdetails.id = $booking_id ORDER BY bookingdetails.id DESC";

        $query = $this->db->query($sql);
        $data = $query->result_array();

        $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='$type'  and  bookingdetails.booking_type != 'Rental Booking' and bookingdetails.assigned_for='$assigned_for'";
        $query = $this->db->query($sql);
        $data1 = $query->row();

        $admin_settings = $this->db->select('commision')->get('settings')->row_array();

        $total_amount = $data1->total_amount;
        $total_ride = $data1->total_ride;
        if (!empty($data)) {

            foreach ($data as $rkey => $res) {
                $data[$rkey]['pickup_date'] = date('d M, Y', strtotime($res['pickup_date']));
                $data[$rkey]['pickup_time'] = date('h:i A', strtotime($res['pickup_time']));
                $data[$rkey]['return_date'] = $res['return_date'] != '' ? date('d M, Y h:i A', strtotime($res['return_date'])) : '';
                $data[$rkey]['user_image1'] = ($res['user_image1']) ? base_url() . 'upload/customer_profiles/' . $res['user_image1'] : $res['user_image1'];
                $data[$rkey]['user_image'] = ($res['user_image']) ? base_url() . 'upload/customer_profiles/' . $res['user_image'] : $res['user_image'];
            }

            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'total_amount' => $total_amount,
                'total_ride' => $total_ride,
                'admin_commision' => isset($admin_settings['commision']) ? $admin_settings['commision'] : 0,
                'data' => $data
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function update_booking_status_images_post()
    {
        $booking_id = $this->input->post('booking_id');
        $type = $this->input->post('type');
        $text = $this->input->post('text') ?? '';

        $is_exists = $this->db->where(['booking_id' => $booking_id, 'title' => $type])->get('booking_images')->row_array();
        $postArr = [];
        $postArr['value'] = $text;
        $postArr['title'] = $type;
        $postArr['booking_id'] = $booking_id;
        if (!empty($_FILES["image"]["size"]) > 0) {
            $config["upload_path"] = "./../upload/bookings/";

            $config["allowed_types"] = "gif|jpg|png|jpeg";

            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("image")) {
                $error = ["error" => $this->upload->display_errors()];
            } else {
                $image = $this->upload->data()["file_name"];

                $postArr["image"] = 'upload/bookings/' . $image;
            }
        }

        if (!empty($is_exists)) {
            $this->db->where(['booking_id' => $booking_id, 'title' => $type])->update('booking_images', $postArr);
        } else {
            $this->db->insert('booking_images', $postArr);
        }

        $this->response([
            'status' => true,
            'message' => 'Booking images updated successfully',
        ], REST_Controller::HTTP_OK);
    }

    public function update_driver_booking_status_post()
    {
        $booking_id = $this->input->post('booking_id');
        $driver_status = $this->input->post('driver_status'); // 1 = Started from Garage, 2 = Reached Location, 3 = Start Odhometer, 4 = End Odhometer

        switch ($driver_status) {
            case '1':
                $message = 'Started from Garage';
                break;
            case '2':
                $message = 'Reached Location';
                break;
            case '3':
                $message = 'Start Ride';
                break;
            case '4':
                $message = 'Complete Ride';
                break;
            default:
                $message = 'Complete Ride';
                break;
        }

        $this->db->insert('booking_driver_status', ['type' => $message, 'booking_id' => $booking_id]);

        $this->db->where('id', $booking_id)->update('bookingdetails', ['driver_status' => $driver_status]);
        $this->response([
            'status' => true,
            'message' => 'Driver Status updated successfully',
        ], REST_Controller::HTTP_OK);
    }

    public function get_all_complete_user_post()
    {
        $type = $this->post('type');

        $user_id = $this->post('user_id');
        $status = $this->post('status') ?? 'pending';

        if ($type == '1') {
            // $sql = "Select bookingdetails.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.user_id='$user_id' and  bookingdetails.accept_reject='$type' and booking_type != 'Rental Booking'  or bookingdetails.accept_reject='0' and bookingdetails.user_id=$user_id and booking_type != 'Rental Booking' order by bookingdetails.id desc ";
            // $query = $this->db->query($sql);
            // $data = $query->result_array(); left join vehicles on vehicles.id = bookingdetails.vehicle_id vehicles.image as v_img 

            $this->db->select('bookingdetails.fuel_type, car_categories.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no,vehicles.luggage_carrier, car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,vehicles.name as vehicle_name, car_categories.car_image as vehicle_image, bookingdetails.*, bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.car_no as car_no,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact, car_categories.car_image as v_img');

            $this->db->join('userdetails', 'userdetails.id =bookingdetails.user_id', 'LEFT');
            $this->db->join('driver_details', 'driver_details.id =bookingdetails.assigned_for ', 'LEFT');
            $this->db->join('vehicles', 'vehicles.id = bookingdetails.taxi_id', 'LEFT');
            $this->db->join('car_categories', 'car_categories.id = bookingdetails.taxi_id', 'LEFT');
            $this->db->join('car_model', 'car_model.id = vehicles.vehicle_model', 'LEFT');

            $this->db->where('bookingdetails.user_id', $user_id);
            if ($status == 'upcoming' || $status == 'pending') {
                $this->db->where('bookingdetails.status', 'pending');
            } else if ($status == 'accept') {
                $this->db->where('bookingdetails.status', 'pending')->where('assigned_for >', 0);
            } else if ($status == 'complete') {
                $this->db->where('bookingdetails.status', 'complete');
            } else if ($status == 'cancel') {
                $this->db->where('bookingdetails.status', 'Cancelled');
            }
            $data = $this->db->order_by('bookingdetails.pickup_date ASC')->get('bookingdetails')->result_array();

            // $sql = "SELECT bookingdetails.fuel_type, car_categories.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no,vehicles.luggage_carrier, car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,vehicles.name as vehicle_name, vehicles.image as vehicle_image, bookingdetails.*, bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.car_no as car_no,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact,car_categories.car_image as v_img from bookingdetails 
            //         LEFT join userdetails on userdetails.id =bookingdetails.user_id
            //         left join driver_details on driver_details.id =bookingdetails.assigned_for  
            //         LEFT JOIN vehicles ON vehicles.id = bookingdetails.taxi_id 
            //         LEFT JOIN car_categories ON car_categories.id = bookingdetails.taxi_id	
            //         LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
            //         WHERE bookingdetails.user_id='$user_id' and bookingdetails.status = '$status' order by bookingdetails.id desc ";

            // if($status == 'pending') {
            //     $sql = "SELECT bookingdetails.fuel_type, car_categories.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no,vehicles.luggage_carrier, car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,vehicles.name as vehicle_name, vehicles.image as vehicle_image, bookingdetails.*, bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.car_no as car_no,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact,car_categories.car_image as v_img from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for  
            //         LEFT JOIN vehicles ON vehicles.id = bookingdetails.taxi_id 
            //         LEFT JOIN car_categories ON car_categories.id = bookingdetails.taxi_id	
            //         LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
            //         WHERE bookingdetails.user_id='$user_id' and (bookingdetails.status = 'accept' OR bookingdetails.status = 'pending') and bookingdetails.booking_type = 'schedule' order by bookingdetails.id desc ";
            // }
            // $query = $this->db->query($sql);
            // $data = $query->result_array();


            $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  left join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.user_id='$user_id' order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data1 = $query->row();
        } else {
            // $sql = "Select bookingdetails.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.user_id='$user_id' and  bookingdetails.accept_reject='$type'  and booking_type != 'Rental Booking' or bookingdetails.accept_reject='0' and bookingdetails.user_id=$user_id and booking_type != 'Rental Booking' order by bookingdetails.id desc ";
            // $query = $this->db->query($sql);
            // $data = $query->result_array();


            $sql = "SELECT vehicles.fuel_type, vehicles.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no,vehicles.luggage_carrier,car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model, vehicles.name as vehicle_name, car_categories.car_image as vehicle_image, bookingdetails.* ,bookingdetails.latitude as book_latitude,driver_details.car_no as car_no,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact,vehicles.image as v_img 
            FROM bookingdetails JOIN userdetails on userdetails.id =bookingdetails.user_id 
            LEFT JOIN driver_details on driver_details.id =bookingdetails.assigned_for 
            LEFT JOIN vehicles on vehicles.id = bookingdetails.taxi_id 
            LEFT JOIN car_categories ON car_categories.id = vehicles.vehicle_cat	
            LEFT JOIN car_model ON car_model.id = vehicles.vehicle_model
            WHERE bookingdetails.user_id='$user_id' 
            AND  bookingdetails.accept_reject='$type' AND booking_type != 'Rental Booking' AND booking_type != 'Intercity' or bookingdetails.user_id='$user_id' and  bookingdetails.accept_reject='6' and booking_type != 'Rental Booking'  and booking_type != 'Intercity'    order by bookingdetails.id desc ";
            $query = $this->db->query($sql);
            $data = $query->result_array();

            // $this->db->select('bookingdetails.fuel_type, car_categories.seating_capacity, vehicles.insurance_expiry, vehicles.pollution_expiry, vehicles.vehicle_no,vehicles.luggage_carrier, car_categories.car_type as vehicle_category, car_model.car_model as vehicle_model,vehicles.name as vehicle_name, vehicles.image as vehicle_image, bookingdetails.*, bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.car_no as car_no,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact,car_categories.car_image as v_img');

            // $this->db->join('userdetails', 'userdetails.id =bookingdetails.user_id', 'LEFT');
            // $this->db->join('driver_details', 'driver_details.id =bookingdetails.assigned_for ', 'LEFT');
            // $this->db->join('vehicles', 'vehicles.id = bookingdetails.taxi_id', 'LEFT');
            // $this->db->join('car_categories', 'car_categories.id = bookingdetails.taxi_id', 'LEFT');
            // $this->db->join('car_model', 'car_model.id = vehicles.vehicle_model', 'LEFT');

            // $this->db->where('bookingdetails.user_id', $user_id);
            // if($status == 'upcoming') {
            //     $this->db->where('bookingdetails.pickup_date >=', date('Y-m-d'))->where('status', 'pending');
            // } else if($status == 'accept') {
            //     $this->db->where('bookingdetails.status', 'accept');
            // } else if($status == 'complete') {
            //     $this->db->where('bookingdetails.status', 'complete');
            // } else if($status == 'cancel') {
            //     $this->db->where('bookingdetails.status', 'Cancelled');
            // }
            // $data = $this->db->order_by('bookingdetails.pickup_date DESC')->get('bookingdetails')->result_array();



            $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  left join driver_details on driver_details.id =bookingdetails.assigned_for   where bookingdetails.accept_reject='$type' and  bookingdetails.user_id='$user_id' order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data1 = $query->row();
        }
        $total_amount = $data1->total_amount;
        $total_ride = $data1->total_ride;
        if (!empty($data)) {
            foreach ($data as $key => $value) {

                $vehicle_detail = $this->db->select('vehicles.name,vehicles.vehicle_no, car_categories.car_type')->where('vehicles.id', $value['vehicle_id'])->join('car_categories', 'car_categories.id = vehicles.vehicle_type', 'LEFT')->get('vehicles')->row_array();

                $data[$key]['vehicle_category'] = $vehicle_detail['car_type'] ?? '';
                $data[$key]['vehicle_no'] = $vehicle_detail['vehicle_no'] ?? '';
                $data[$key]['car_no'] = $vehicle_detail['vehicle_no'] ?? '';
                $data[$key]['vehicle_name'] = $vehicle_detail['name'] ?? '';
                $data[$key]['vehicle_image'] = $value['vehicle_image'] != '' ? base_url($value['vehicle_image']) : '';
                $data[$key]['driver_image'] = $value['driver_image'] != '' ? base_url('upload/customer_profiles/' . $value['driver_image']) : '';

                $data[$key]['remaining_balance'] = ($value['final_total']);

                $data[$key]['v_img'] = ($value['vehicle_image']) ? base_url($value['vehicle_image']) : '';
                $data[$key]['total_time'] = strval($value['total_time'] != 'null' ? $value['total_time'] : 0);
                $data[$key]['pickup_date'] = date('d M, Y', strtotime($value['pickup_date']));
                $data[$key]['pickup_time'] = date('h:i A', strtotime($value['pickup_time']));
                $data[$key]['return_date'] = $value['return_date'] != '' && $value['return_date'] != 'null' && $value['return_date'] != 'false' ? date('d M, Y h:i A', strtotime($value['return_date'])) : '';
            }
            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'total_amount' => $total_amount,
                'total_ride' => $total_ride,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function AddReviews_post()
    {

        // if(!empty($this->session->userdata('user_id'))){

        $driver_id = $this->post('driver_id');

        $user_id = $this->post('user_id');

        $rating = $this->post('rating') ?? '0';

        $comment = $this->post('comments') ?? '-';
        $payment_type = (isset($_POST['payment_type']) && !empty($_POST['payment_type'])) ? $_POST['payment_type'] : "";


        $booking_id = $this->post('booking_id');
        $amount = $this->post('amount');

        $review_data = array('driver_id' => $driver_id, 'user_id' => $user_id, 'rating' => $rating, 'comment' => $comment, 'booking_id' => $payment_type, 'payment_type' => $payment_type);

        if (!empty($payment_type)) {
            if ($payment_type == 'Wallet') {

                $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

                $paid_amount = $booking_details[0]['paid_amount'];
                $uneaque_id = $booking_details[0]['uneaque_id'];

                $sql = "SELECT * FROM `userdetails` where id= $user_id ";
                $query = $this->db->query($sql);
                $user_data = $query->row_array();

                if ($user_data['wallet_amount'] > $amount) {
                    $wallet = $user_data['wallet_amount'] - $amount;
                    $data = array(
                        'wallet_amount' => $wallet,
                    );

                    $this->db->where('id', $user_id);
                    $this->db->update('userdetails', $data);

                    date_default_timezone_set("Asia/Calcutta");
                    $date_added = date("Y-m-d H:i:s");

                    $data_book = array(
                        'transaction' => $payment_type,
                        'date_added' => $date_added
                    );
                    $this->db->where('id', $booking_id);
                    $this->db->update("bookingdetails", $data_book);
                    $time = (date("H:i:A"));
                    $date = date('Y-m-d H:i:s');
                    $userData_reffer = array(
                        'user_id' => $user_id,
                        'booking_id' => $uneaque_id,
                        'amount' => $amount,
                        'transaction_id' => 'Booking Done Trip-id- ' . $uneaque_id . '',
                        'sign' => 'debit',
                        'created_at' => $date,
                    );
                    $this->db->insert("user_wallet_transactions", $userData_reffer);
                } else {
                    $this->response([

                        'status' => false,

                        'message' => 'insufficient wallet balance.',

                    ], REST_Controller::HTTP_OK);
                }
            } else {
                date_default_timezone_set("Asia/Calcutta");
                $date_added = date("Y-m-d H:i:s");
                $data_book = array(
                    'transaction' => $payment_type,
                    'date_added' => $date_added
                );
                $this->db->where('id', $booking_id);
                $this->db->update("bookingdetails", $data_book);
            }

            $this->db->where('id', $booking_id);
            $amount = $this->db->get("bookingdetails")->row()->final_total ?? 0;

            $adjust_cancel_charge = $this->db->where('id', $booking_id)->get("bookingdetails")->row()->last_cancel_charge ?? 0;

            $point_value = $this->db->where('id', $booking_id)->get("bookingdetails")->row()->point_used ?? 0;

            $this->db->set('cancel_charge', 'cancel_charge - ' . $adjust_cancel_charge, FALSE)->where('id', $user_id)->update('userdetails');
            $this->db->set('point_value', 'point_value - ' . $point_value, FALSE)->where('id', $user_id)->update('userdetails');

            $sql_driver = "Select * from driver_details where id=$driver_id";
            $query_driver = $this->db->query($sql_driver);
            $driver_data = $query_driver->row();

            $user_name = $driver_data->user_name;
            $phone = $driver_data->phone;
            $fcm_ids[0][] = $driver_data->device_id;
            $msg = "Payment is successfull By User $payment_type For Booking Id $booking_id";
            $title = "Hello $user_name";
            $fcmMsg = array(
                'title' => $title,
                'body' => $msg,
                'android' => array(
                    'channelId' => 'high_importance_channel',
                    'importance' => 'high',
                    'priority' => 'high',
                ),

            );
            send_notification($fcmMsg, $fcm_ids, []);

            $this->db->set('paid_amount', 'paid_amount + ' . $amount, FALSE)->where('id', $booking_id)->update('bookingdetails');
            $postArr = [
                'user_id' => $user_id,
                'booking_id' => $booking_id,
                'amount' => $amount,
                'payment_mode' => $payment_type,
                'payment_type' => 'Final Payment',
                'transaction_id' => time(),
            ];
            $this->db->insert('user_transactions', $postArr);

            $postArr = [
                'booking_id' => $booking_id,
                'amount' => $amount,
                'payment_mode' => strtolower($payment_type),
                'payment_gateway' => 'Final Payment',
                'transaction_id' => time(),
                'driver_id' => $driver_id,
                'status' => 'success'
            ];
            $this->db->insert('booking_transactions', $postArr);

            if (strtolower($payment_type) == 'cash') {
                $this->db->where('id', $driver_id)->set('cash_collected', 'cash_collected + ' . $amount, FALSE)->update('driver_details');
            }

            $this->Products_Model->Post_User_Reviews($review_data);


            $this->response([

                'status' => true,

                'message' => 'Review Updated.',

            ], REST_Controller::HTTP_OK);
        } else {

            // if ($driver_id != '' && $user_id != '' && $rating != '' && $comment != '' && $booking_id != '') {

            if ($this->Products_Model->Post_User_Reviews($review_data) == 1) {

                $sql_driver = "Select * from driver_details where id=$driver_id";
                $query_driver = $this->db->query($sql_driver);
                $driver_data = $query_driver->row();

                $user_name = $driver_data->user_name;
                $phone = $driver_data->phone;
                $fcm_ids[0][] = $driver_data->device_id;
                $msg = "Hello $user_name You Have New Review Message";
                $fcmMsg = array(
                    'title' => $msg,
                    'body' => $review_data,
                    'android' => array(
                        'channelId' => 'high_importance_channel',
                        'importance' => 'high',
                        'priority' => 'high',
                    ),

                );
                send_notification($fcmMsg, $fcm_ids, $review_data);

                $this->response([

                    'status' => true,

                    'message' => 'Review Inserted.',

                ], REST_Controller::HTTP_OK);
            } else if ($this->Products_Model->Post_User_Reviews($review_data) == 2) {

                $this->response([

                    'status' => true,

                    'message' => 'Review Updated.',

                ], REST_Controller::HTTP_OK);
            } else {

                $this->response([

                    'status' => false,

                    'message' => 'Unable To Add Reviews',

                ], REST_Controller::HTTP_BAD_REQUEST);
            }
            // } else {

            //     $this->response([

            //         'status' => false,

            //         'message' => 'Provide Proper information',

            //     ], REST_Controller::HTTP_OK);
            // }
        }
    }

    public function get_review_post()
    {

        $driver_id = $this->post('driver_id');
        $type = $this->post('type');

        if ($type == '1') {
            $sql = "Select driver_review.*,userdetails.username,userdetails.user_image from driver_review inner join userdetails on driver_review.user_id=userdetails.id where driver_id=$driver_id order by driver_review.id desc ";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        } else {

            $sql = "Select driver_review.*,driver_details.user_name,driver_details.user_image from driver_review inner join driver_details on driver_review.user_id=driver_details.id where user_id=$driver_id order by driver_review.id desc ";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        }
        if (!empty($data)) {

            $sql = "Select avg(rating) as rating from driver_review where driver_id=$driver_id";
            $query = $this->db->query($sql);
            $rating = $query->row_array();
            $rat = 0;
            if (!empty($rating)) {
                if (!empty($rating['rating'])) {
                    $rat = $rating['rating'];
                }
            }
            $url = base_url('upload/customer_profiles/');
            $this->response([
                'status' => true,
                'message' => 'Get Review detail',
                'rating' => $rat,
                'data' => $data,
                'image_path' => $url,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_incentive_driver_post()
    {
        $driver_id = $this->post('driver_id');
        $type = $this->post('type'); // join == 1 , incentive == 0
        $wheretype = $type == 'join' ? 1 : 0;
        $sql = "SELECT * FROM incentive_add WHERE FIND_IN_SET('$driver_id',driver_id ) AND `type` = $wheretype AND is_active=1";

        $query = $this->db->query($sql);
        $data = $query->result_array();


        for ($i = 0; $i < count($data); $i++) {
            $start_date = $data[$i]['start_date'];
            $id = $data[$i]['id'];
            $trips = $data[$i]['trips'];
            $end_date = $data[$i]['end_date'];
            $sql_ride = "SELECT count(id) as cou FROM complete_incentive_ride WHERE DATE(complete_incentive_ride.date_added) BETWEEN '$start_date' AND '$end_date' AND driver_id=$driver_id AND incentive_id =$id";
            $query_cou = $this->db->query($sql_ride);
            $cou = $query_cou->row_array();


            if (!empty($cou)) {
                if ($data[$i]['trips'] == $cou['cou']) {
                    $data[$i]['count'] = $cou['cou'];
                    $data[$i]['complte_sta'] = "complete";
                    $data[$i]['complete_ride'] = "1";
                } else {
                    $data[$i]['count'] = $cou['cou'];
                    $data[$i]['complte_sta'] = "pending";
                }
            } else {
                $data[$i]['count'] = $cou['cou'];
                $data[$i]['complte_sta'] = "pending";
            }

            $Total_earning_bouns = "0";
            $Total_joi_bouns = "0";
            /* Earning Query */
            $sql = "Select sum(balance) as balance from wallet_transaction where (incentive_status = 1)and driver_id=$driver_id";
            $query = $this->db->query($sql);
            $data1 = $query->result_array();
            if (empty($data1)) {
                $Total_earning_bouns = "0";
            } else {
                if ($data1[0]['balance'] != null) {
                    $Total_earning_bouns = $data1[0]['balance'];
                }
            }
            /* Joining Bonus */
            $sql_joi = "Select sum(balance) as balance from wallet_transaction where ( incentive_bounus_status=1 )and driver_id=$driver_id";
            $query_joi = $this->db->query($sql_joi);
            $data_joi = $query_joi->result_array();
            if (empty($data_joi)) {
                $Total_joi_bouns = "0";
            } else {
                $Total_joi_bouns = @$data_joi[0]['balance'];
            }
        }

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Incentive detail',
                'Total_earning_bouns' => $Total_earning_bouns,
                'Total_joi_bouns' => $Total_joi_bouns,
                'data' => $data,
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_incentive_by_type_post()
    {
        $driver_id = $this->post('driver_id');
        $incentive = $this->post('incentive');

        $sql = "Select * from incentive_add where FIND_IN_SET('$driver_id',driver_id ) and is_active=1";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        for ($i = 0; $i < count($data); $i++) {
            $start_date = $data[$i]['start_date'];
            $id = $data[$i]['id'];
            $trips = $data[$i]['trips'];
            $end_date = $data[$i]['end_date'];
            $sql_ride = "Select count(id) as cou from complete_incentive_ride where DATE(complete_incentive_ride.date_added) between '$start_date' And '$end_date' and driver_id=$driver_id and incentive_id= $id   ";
            $query_cou = $this->db->query($sql_ride);
            $cou = $query_cou->row_array();

            if (!empty($cou)) {
                if ($data[$i]['trips'] == $cou['cou']) {
                    $data[$i]['count'] = $cou['cou'];
                    $data[$i]['complte_sta'] = "complete";
                } else {
                    $data[$i]['count'] = $cou['cou'];
                    $data[$i]['complte_sta'] = "pending";
                }
            } else {
                $data[$i]['count'] = $cou['cou'];
                $data[$i]['complte_sta'] = "pending";
            }

            if ($incentive == '1') {
                $sql = "Select sum(balance) as balance from wallet_transaction where (incentive_status=1   )and driver_id=$driver_id";
                $query = $this->db->query($sql);
                $data1 = $query->result_array();
                $Total_earning_bouns = "0";
                if (empty($data1)) {
                    $Total_earning_bouns = "0";
                } else {

                    if ($data1[0]['balance'] != null) {

                        $Total_earning_bouns = $data1[0]['balance'];
                    }
                }
            } else {

                $sql_joi = "Select sum(balance) as balance from wallet_transaction where ( incentive_bounus_status=1 )and driver_id=$driver_id";
                $query_joi = $this->db->query($sql_joi);
                $data_joi = $query_joi->result_array();
                $Total_joi_bouns = "0";
                if (empty($data_joi)) {
                    $Total_joi_bouns = "0";
                } else {

                    $Total_joi_bouns = @$data_joi[0]['balance'];
                }
            }
        }

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Incentive detail',
                'Total_earning_bouns' => @$Total_earning_bouns,
                'Total_joi_bouns' => @$Total_joi_bouns,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_user_ride_post()
    {

        $user_id = $this->post('user_id');
        if (empty($user_id)) {

            $this->response([

                'status' => false,

                'message' => 'user Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "Select * from  bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject=1 and bookingdetails.user_id=$user_id";
            $query = $this->db->query($sql);
            $data = $query->row();
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get Booking detail',
                    'data' => $data,
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function get_eligile_incetive_post()
    {

        $driver_id = $this->post('driver_id');
        if (empty($driver_id)) {

            $this->response([

                'status' => false,

                'message' => 'driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "select sum(balance)as total from wallet_transaction  where   wallet_transaction.driver_id=$driver_id and (wallet_transaction.incentive_status=1 OR wallet_transaction.incentive_bounus_status=1)";
            $query = $this->db->query($sql);
            $data1 = $query->result_array();
            $total = $data1[0]['total'];

            $sql = "select * from wallet_transaction join driver_details on driver_details.id=wallet_transaction.driver_id where  wallet_transaction.driver_id=$driver_id and (wallet_transaction.incentive_status=1 OR wallet_transaction.incentive_bounus_status=1)";
            $query1 = $this->db->query($sql);
            $data = $query1->result_array();
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get  detail',
                    'total' => $total,
                    'data' => $data,

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function cancel_ride_reason_post()
    {

        $type = $this->post('type');
        if (empty($type)) {

            $this->response([

                'status' => false,

                'message' => 'User Type Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "select * from  ride_cancel_reason where user_type='$type'";
            $query = $this->db->query($sql);
            $data = $query->result_array();
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get  detail',

                    'data' => $data,

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function cancel_ride_user_driver1_post()
    {
        $booking_id = $this->post('booking_id');
        $reason = $this->post('reason');

        $this->db->where('id', $booking_id)->update('bookingdetails', ['status' => 'Cancelled', 'reason' => $reason]);

        $booking_details = $this->db->where('id', $booking_id)->get('bookingdetails')->row_array();


        $data_book = array(
            'Booking_id' => $booking_details['id'],
            'user_id' => $booking_details['user_id'],
            'username' => $booking_details['username'],
            'pickup_address' => $booking_details['pickup_address'],
            'drop_address' => $booking_details['drop_address'],
            'taxi_type' => $booking_details['vehicle_id'],
            'amount' => $booking_details['amount'],
            'paid_amount' => $booking_details['paid_amount'],
            'transaction' => $booking_details['transaction'],
            'km' => $booking_details['km'] ?? 0,
            'latitude' => $booking_details['latitude'],
            'longitude' => $booking_details['longitude'],
            'drop_latitude' => $booking_details['drop_latitude'] ?? '',
            'drop_longitude' => $booking_details['drop_longitude']  ?? '',
            'rate_per_km' => $booking_details['rate_per_km']  ?? 0,
            'base_fare' => $booking_details['base_fare'] ?? 0,
            'time_amount' => $booking_details['time_amount'] ?? 0,

            // 'actionButtons' => array(
            //     'key' => 'REPLY',
            //     'label' => 'Reply',
            //     'autoCancel' => 'true',
            //     'buttonType' => 'InputField',
            // ),
        );

        $latitude = $booking_details['latitude'];
        $longitude = $booking_details['longitude'];

        date_default_timezone_set("Asia/Calcutta");

        $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance FROM `driver_details` `u` join   `ride_cancel_ride` on  `ride_cancel_ride`.`driver_id`=`u`.`id` WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`='2'
                        HAVING `distance` <= 5 ORDER BY `u`.`id` DESC";
        $query = $this->db->query($sql);
        $user_Data = $query->result_array();

        foreach ($user_Data as $user_val) {


            $driver_data = $this->dynamic_model->getdatafromtable('ride_cancel_ride', array("driver_id" => $user_val['id'], 'booking_id' => $booking_id));

            //   print_r($this->db->last_query());

            if (empty($driver_data)) {
                $fcm_ids[0][] = $user_val['device_id'];

                $name = $user_val['name'];

                $title = 'Ride Request';
                $msg = "Hello $name You Have New Ride Request";
                $fcmMsg = array(
                    'title' => $title,
                    'body' => $msg,
                    "sound" => "test.mp3",

                    // 'android' => array(
                    //     'channelId' => 'high_importance_channel',
                    //     'importance' => 'high',
                    //     'priority' => 'high',
                    // ),

                );
                date_default_timezone_set("Asia/Calcutta");
                $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $last_id ?? 0, 'added_notify_date' => date("Y-m-d H:i:s"));
                $this->db->insert("notification_message", $noti);
                send_notification($fcmMsg, $fcm_ids, $data_book);
            }
        }


        $this->response([
            'status' => true,
            'message' => 'Ride cancelled',
        ], REST_Controller::HTTP_OK);
    }

    // public function cancel_ride_user_driver1_post()
    // {

    //     $booking_id = $this->post('booking_id');
    //     $accept_reject = $this->post('accept_reject');
    //     $reason = $this->post('reason');
    //     $type = $this->post('type');
    //     $user_id = $this->post('user_id');

    //     if (empty($booking_id)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Booking Id Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($accept_reject)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Accept Reject Status Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else if (empty($reason)) {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Reason Required',

    //         ], REST_Controller::HTTP_OK);
    //     } else {

    //         $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

    //         $taxi_type = $booking_details['taxi_type'];

    //         $booking_type = $booking_details['booking_type'];

    //         $payment_method = $booking_details[0]['transaction'] ?? '';

    //         $driver_id = $booking_details[0]['assigned_for'] ?? '';

    //         $paid_amount = $booking_details[0]['paid_amount'] ?? '';

    //         $user_id = $booking_details[0]['user_id'] ?? '';


    //         if (!empty($booking_details)) {

    //             $cancel_charge = $booking_details[0]['cancel_charge'];


    //             $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

    //             $user_wallet = $user_data[0]['wallet_amount'];

    //             $total = $user_wallet + $paid_amount;

    //             date_default_timezone_set("Asia/Calcutta");
    //             $date = date('Y-m-d H:i:s');

    //             $setting = $this->db->query("select * from settings where id=1")->row();
    //             $ride_cancellation_time = $setting->ride_cancellation_time;

    //             $addingFiveMinutes = strtotime($booking_details[0]['booking_time'] . ' + ' . $ride_cancellation_time . ' minute');

    //             $booking_time = $booking_details[0]['booking_time'] + $ride_cancellation_time;

    //             if ($accept_reject == '5') {

    //                 $addingFiveMinutes = date('H:i', $addingFiveMinutes);

    //                 date_default_timezone_set("Asia/Calcutta");

    //                 $current_time = date('H:i');

    //                 if ($current_time >= $addingFiveMinutes) {


    //                     if (isset($driver_id) && !empty($driver_id)) {

    //                         $this->db->insert('wallet_transaction', [
    //                             'driver_id' => $driver_id,
    //                             'balance' => $cancel_charge,
    //                             'Note' => 'cancel_ride_charge' . date('Ymd'),
    //                             'time' => $current_time,
    //                             'date_added' => $date,
    //                             'incentive_status' => 0,
    //                             'incentive_bounus_status' => 0,
    //                             'booking_trip' => 0,
    //                             'sign' => '-'
    //                         ]);

    //                         $this->db->where('id', $driver_id)->set('wallet_amount', 'wallet_amount -' . ($cancel_charge), false)->update('driver_details');
    //                     }
    //                 }

    //                 $driver_data = array(
    //                     'driver_id' => $driver_id,
    //                     'booking_id' => $booking_id,
    //                 );
    //                 $this->db->insert('ride_cancel_ride', $driver_data);
    //                 $sql_accept = $this->db->query("UPDATE bookingdetails SET assigned_for='0',accept_reject=$accept_reject WHERE id = " . $booking_id);

    //                 $cancel_charge = $booking_details[0]['cancel_charge'];
    //                 $latitude = $booking_details[0]['latitude'];
    //                 $longitude = $booking_details[0]['longitude'];
    //                 $delivery_type = $booking_details[0]['delivery_type'];
    //                 $sql = "SELECT * FROM `settings`";
    //                 $query = $this->db->query($sql);
    //                 $setting = $query->row_array();
    //                 $wallet_amount = $setting['wallet_amount'];

    //                 $setting = $this->db->query("select * from settings where id=1")->row();

    //                 if ($booking_type == 'Intercity') {
    //                     $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance FROM `driver_details` `u` join   `ride_cancel_ride` on  `ride_cancel_ride`.`driver_id`=`u`.`id` WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`='2' and `u`.wallet_amount >=$wallet_amount
    //                 HAVING `distance` <= $setting->radius ORDER BY `u`.`id` DESC";
    //                     $query = $this->db->query($sql);
    //                     $user_Data = $query->result_array();
    //                 } elseif ($booking_type != 'Intercity' && $taxi_type == 'Bike') {
    //                     $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance FROM `driver_details` `u` join   `ride_cancel_ride` on  `ride_cancel_ride`.`driver_id`=`u`.`id` WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`='1' and `u`.wallet_amount >=$wallet_amount
    //                 HAVING `distance` <= $setting->radius ORDER BY `u`.`id` DESC";
    //                     $query = $this->db->query($sql);
    //                     $user_Data = $query->result_array();
    //                 } else {
    //                     $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance FROM `driver_details` `u` join   `ride_cancel_ride` on  `ride_cancel_ride`.`driver_id`=`u`.`id` WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`='2' and `u`.wallet_amount >=$wallet_amount
    //                     HAVING `distance` <= $setting->radius ORDER BY `u`.`id` DESC";
    //                     $query = $this->db->query($sql);
    //                     $user_Data = $query->result_array();
    //                 }

    //                 $data_book = array(
    //                     'Booking_id' => $booking_details[0]['id'],
    //                     'user_id' => $booking_details[0]['user_id'],
    //                     'username' => $booking_details[0]['username'],
    //                     'pickup_address' => $booking_details[0]['pickup_address'],
    //                     'drop_address' => $booking_details[0]['drop_address'],
    //                     'taxi_type' => $booking_details[0]['taxi_type'],
    //                     'amount' => $booking_details[0]['amount'],
    //                     'paid_amount' => $booking_details[0]['paid_amount'],
    //                     'transaction' => $booking_details[0]['transaction'],
    //                     'km' => $booking_details[0]['km'],
    //                     'latitude' => $booking_details[0]['latitude'],
    //                     'longitude' => $booking_details[0]['longitude'],
    //                     'drop_latitude' => $booking_details[0]['drop_latitude'],
    //                     'drop_longitude' => $booking_details[0]['drop_longitude'],
    //                     'rate_per_km' => $booking_details[0]['rate_per_km'],
    //                     'base_fare' => $booking_details[0]['base_fare'],
    //                     'time_amount' => $booking_details[0]['time_amount'],
    //                     // 'actionButtons' => array(
    //                     //     'key' => 'REPLY',
    //                     //     'label' => 'Reply',
    //                     //     'autoCancel' => 'true',
    //                     //     'buttonType' => 'InputField',
    //                     // ),
    //                 );
    //                 date_default_timezone_set("Asia/Calcutta");
    //                 foreach ($user_Data as $user_val) {


    //                     $driver_data = $this->dynamic_model->getdatafromtable('ride_cancel_ride', array("driver_id" => $user_val['id'], 'booking_id' => $booking_id));

    //                     //   print_r($this->db->last_query());

    //                     if (empty($driver_data)) {
    //                         $fcm_ids[0][] = $user_val['device_id'];

    //                         $name = $user_val['name'];

    //                         $title = 'Ride Request';
    //                         $msg = "Hello $name You Have New Ride Request";
    //                         $fcmMsg = array(
    //                             'title' => $title,
    //                             'body' => $msg,
    //                             "sound" => "test.mp3",

    //                             // 'android' => array(
    //                             //     'channelId' => 'high_importance_channel',
    //                             //     'importance' => 'high',
    //                             //     'priority' => 'high',
    //                             // ),

    //                         );
    //                         date_default_timezone_set("Asia/Calcutta");
    //                         $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $last_id ?? 0, 'added_notify_date' => date("Y-m-d H:i:s"));
    //                         $this->db->insert("notification_message", $noti);
    //                         send_notification($fcmMsg, $fcm_ids, $data_book);
    //                         unset($fcm_ids);
    //                     }
    //                 }


    //                 $user_id = $booking_details[0]['user_id'];
    //                 $user_data = $this->db->select('*')->where(['id' => $user_id])->get('userdetails')->row();

    //                 $userId = $user_data->id;
    //                 $user_name = $user_data->username;
    //                 $phone = $user_data->mobile;
    //                 $fcm_ids[0][] = $user_data->device_id;
    //                 $message = 'Booking cancelled by Driver';
    //                 $msg = "Hello $user_name ! $message";
    //                 $fcmMsg = array(
    //                     'title' => $msg,
    //                     'body' => $msg,

    //                     // 'android' => array(
    //                     //     'channelId' => 'high_importance_channel',
    //                     // ),
    //                 );
    //                 send_notification($fcmMsg, $fcm_ids, $user_data);
    //                 $notify_data = array(
    //                     'title' => 'Booking cancelled',
    //                     'message' => $message,
    //                     'user_id' => $userId,
    //                 );
    //                 $this->db->insert('notification_message', $notify_data);
    //             } else {

    //                 $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

    //                 $booking_data = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

    //                 $driver_id = $booking_data[0]['assigned_for'];
    //                 $accept_reject1 = $booking_data[0]['accept_reject'];
    //                 $paid_amount = $booking_data[0]['paid_amount'];


    //                 $initial_amount = $booking_data[0]['initial_amount'];
    //                 $transaction = $booking_data[0]['transaction'];
    //                 $user_id1 = $booking_data[0]['user_id'];
    //                 $uneaque_id = $booking_data[0]['uneaque_id'];



    //                 if ($transaction == 'Wallet') {

    //                     $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id1));

    //                     $user_wallet = $user_data[0]['wallet_amount'];

    //                     //$total = $user_wallet- $cancel_charge;

    //                     $total = $user_wallet + $paid_amount;


    //                     //   $this->db->where('user_id', $user_id);
    //                     date_default_timezone_set("Asia/Calcutta");
    //                     $date = date('Y-m-d H:i:s');

    //                     $this->db->insert('user_wallet_transactions', [
    //                         'user_id' => $user_id,
    //                         'booking_id' => $uneaque_id,
    //                         'amount' => $paid_amount,
    //                         'transaction_id' => 'cancel_ride Trip-id-' . $uneaque_id,
    //                         'sign' => 'credit',
    //                         'created_at' => $date
    //                     ]);


    //                     // $sql_accept = $this->db->query("UPDATE userdetails SET wallet_amount='$total' WHERE id = " . $user_id);
    //                 } else {


    //                     if (empty($driver_id) && $accept_reject1 == '0') {


    //                         $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

    //                         $sql_accept = $this->db->query("UPDATE bookingdetails SET accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);


    //                         $user_data = $this->db->select('*')->where(['id' => $user_id1])->get('userdetails')->row();


    //                         $userId = $user_data->id;
    //                         $user_name = $user_data->username;
    //                         $phone = $user_data->mobile;
    //                         $fcm_ids[0][] = $user_data->device_id;
    //                         $message = 'Booking cancelled by Driver';
    //                         $msg = "Hello $user_name ! $message";
    //                         $fcmMsg = array(
    //                             'title' => $msg,
    //                             'body' => $msg,

    //                             // 'android' => array(
    //                             //     'channelId' => 'high_importance_channel',
    //                             // ),
    //                         );
    //                         send_notification($fcmMsg, $fcm_ids, $user_data);
    //                         $notify_data = array(
    //                             'title' => 'Booking cancelled',
    //                             'message' => $message,
    //                             'user_id' => $userId,
    //                         );
    //                         $this->db->insert('notification_message', $notify_data);
    //                     } else {

    //                         $setting = $this->db->query("select * from settings where id=1")->row();
    //                         $ride_cancellation_time = $setting->ride_cancellation_time;

    //                         $addingFiveMinutes = strtotime($booking_data[0]['booking_time'] . ' + ' . $ride_cancellation_time . ' minute');
    //                         //echo date('H:i:s', $addingFiveMinutes);die;

    //                         $booking_time = $booking_data[0]['booking_time'] + $ride_cancellation_time;

    //                         $addingFiveMinutes = date('H:i', $addingFiveMinutes);


    //                         date_default_timezone_set("Asia/Calcutta");
    //                         $current_time = date('H:i');


    //                         if ($current_time >= $addingFiveMinutes) {



    //                             //  print_r($booking_data[0]['booking_time']);die;

    //                             $user_wallet = $user_data[0]['wallet_amount'] - $cancel_charge;

    //                             $total = $user_wallet;

    //                             $this->db->insert('user_wallet_transactions', [
    //                                 'user_id' => $user_id,
    //                                 'booking_id' => $booking_data[0]['uneaque_id'] ?? '-',
    //                                 'amount' => $cancel_charge,
    //                                 'transaction_id' => 'cancel_ride_charge' . date('Ymd'),
    //                                 'sign' => 'debit',
    //                                 'created_at' => $date,
    //                             ]);

    //                             if (!empty($_POST['user_id']) && $_POST['type'] == 'intercity') {

    //                                 $sql_accept = $this->db->query("UPDATE userdetails SET wallet_amount='$total' WHERE id = " . $_POST['user_id']);

    //                                 $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

    //                                 $sql_accept1 = $this->db->query("UPDATE bookingdetails SET cancel_ride ='1' WHERE id = " . $booking_id . " and user_id=" . $_POST['user_id']);


    //                                 $sql_accept = $this->db->query("UPDATE sharing_rides SET ride_status ='4',reason='$reason' WHERE booking_id = " . $booking_id . " and user_id=" . $_POST['user_id']);

    //                                 $this->db->where('booking_id', $booking_id);
    //                                 $this->db->where('user_id', $_POST['user_id']);
    //                                 $this->db->delete('sharing_rides');
    //                                 $booking_details = $this->dynamic_model->countdata('sharing_rides', array("booking_id" => $booking_id, "ride_status !=" => '4'));


    //                                 $count = $booking_details[0]['counting'];

    //                                 $book_data = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));
    //                                 $tax_percentage = $book_data[0]['tax_percentage'];


    //                                 $sharing_charge = $this->dynamic_model->getdatafromtable('sharing_charge', array("sheet" => $count));

    //                                 $percentage = $sharing_charge[0]['amount'];

    //                                 $devided_amount = ($percentage / 100) * $initial_amount;

    //                                 $gst_amount = ($tax_percentage / 100) * $devided_amount;



    //                                 $data_array = array(
    //                                     'total_amount' => $devided_amount + $gst_amount,
    //                                     'tax' => $gst_amount,
    //                                 );
    //                                 //print_r($data_array);die;
    //                                 $this->db->where('booking_id', $booking_id);
    //                                 $this->db->update('sharing_rides', $data_array);

    //                                 //     $data_array = array(
    //                                 //         'total_amount' => $devided_amount,
    //                                 //     );
    //                                 //     $this->db->where('booking_id', $booking_id);
    //                                 //    // $this->db->where('user_id', $_POST['user_id']);
    //                                 //     $this->db->update('sharing_rides', $data_array);

    //                                 $sharing_charge_sum = $this->dynamic_model->get_sum_data('sharing_rides', $booking_id);

    //                                 $final_amount = $sharing_charge_sum[0]->final_total;
    //                                 $gst_amount = $sharing_charge_sum[0]->total_tax;
    //                                 $admin_percentage = $sharing_charge_sum[0]->admin_percentage;


    //                                 $sum_array = array(
    //                                     'amount' => $final_amount,
    //                                     'paid_amount' => $final_amount,
    //                                     'gst_amount' => $gst_amount,
    //                                     'admin_commision' => $admin_percentage
    //                                 );

    //                                 $this->db->where('id', $booking_id);
    //                                 $this->db->update('bookingdetails', $sum_array);

    //                                 $user_id = $_POST['user_id'];
    //                                 $user_data = $this->db->select('*')->where(['id' => $driver_id])->get('driver_details')->row();
    //                                 // print_r($user_data);die;


    //                                 $userId = $user_data->id;
    //                                 $user_name = $user_data->user_name;
    //                                 $phone = $user_data->phone;
    //                                 $fcm_ids[0][] = $user_data->device_id;
    //                                 $message = 'Booking cancelled by User';
    //                                 $msg = "Hello $user_name ! $message";
    //                                 $fcmMsg = array(
    //                                     'title' => $msg,
    //                                     'body' => $msg,

    //                                     // 'android' => array(
    //                                     //     'channelId' => 'high_importance_channel',
    //                                     // ),
    //                                 );
    //                                 send_notification($fcmMsg, $fcm_ids, $user_data);
    //                                 $notify_data = array(
    //                                     'title' => 'Booking cancelled',
    //                                     'message' => $message,
    //                                     'user_id' => $userId,
    //                                 );
    //                                 $this->db->insert('notification_message', $notify_data);



    //                                 if (empty($count)) {
    //                                     $sql_accept = $this->db->query("UPDATE bookingdetails SET status = 'Cancelled', accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);
    //                                 }
    //                                 //    $sql_accept = $this->db->query("UPDATE bookingdetails SET status = 'Cancelled', accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);


    //                             } else {

    //                                 $sql_accept = $this->db->query("UPDATE userdetails SET wallet_amount='$total' WHERE id = " . $user_id);

    //                                 $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

    //                                 $sql_accept = $this->db->query("UPDATE bookingdetails SET status = 'Cancelled', accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);
    //                             }
    //                         } else {

    //                             $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

    //                             $sql_accept = $this->db->query("UPDATE bookingdetails SET status = 'Cancelled', accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);
    //                         }
    //                     }
    //                 }

    //                 date_default_timezone_set("Asia/Calcutta");

    //                 $date = date('Y-m-d H:i:s');

    //                 if ($_POST['type'] != 'intercity' || !empty($_POST['type'])) {

    //                     if (isset($booking_details[0]['user_id']) && $booking_details[0]['user_id'] > 0) {
    //                         $user_id = $booking_details[0]['user_id'];
    //                         $driver_id = $booking_details[0]['assigned_for'];
    //                         $user_data = $this->db->select('*')->where(['id' => $driver_id])->get('driver_details')->row();

    //                         $userId = $user_data->id;
    //                         $user_name = $user_data->user_name;
    //                         $phone = $user_data->phone;
    //                         $fcm_ids[0][] = $user_data->device_id;
    //                         $message = 'Booking cancelled by User';
    //                         $msg = "Hello $user_name ! $message";
    //                         $fcmMsg = array(
    //                             'title' => $msg,
    //                             'body' => $msg,

    //                             // 'android' => array(
    //                             //     'channelId' => 'high_importance_channel',
    //                             // ),
    //                         );

    //                         send_notification($fcmMsg, $fcm_ids, $user_data);
    //                         $notify_data = array(
    //                             'title' => 'Booking cancelled',
    //                             'message' => $message,
    //                             'user_id' => $userId,
    //                             'added_notify_date' => $date,
    //                         );
    //                         $this->db->insert('notification_message', $notify_data);
    //                     }
    //                 }
    //             }

    //             // if($payment_method!='Cash')
    //             // {
    //             //     $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

    //             //     $user_wallet = $user_data[0]['wallet_amount'];

    //             //     $total = $user_wallet - $cancel_charge+$paid_amount;

    //             //   //  $paid_amount=$user_wallet+$total

    //             //  //   $this->db->where('user_id', $user_id);

    //             //  date_default_timezone_set("Asia/Calcutta");
    //             //  $date=date('Y-m-d H:i:s');

    //             //     $this->db->insert('user_wallet_transactions', [
    //             //         'user_id' => $user_id,
    //             //         'amount' => $paid_amount,
    //             //         'transaction_id' => 'refund amount' . date('Ymd'),
    //             //         'created_at' => $date
    //             //     ]);

    //             //     $sql_accept = $this->db->query("UPDATE userdetails SET wallet_amount='$total' WHERE id = " . $user_id);

    //             //     $sql_accept = $this->db->query("UPDATE bookingdetails SET payment_status='refund',reason='$reason' WHERE id = " . $booking_id);

    //             // }

    //             // if(isset($booking_details[0]['assigned_for']) && $booking_details[0]['assigned_for'] > 0) {
    //             //     $assigned_for = $booking_details[0]['assigned_for'];
    //             //     $driver_data = $this->db->select('*')->where(['id' => $assigned_for])->get('driver_details')->row();

    //             //     $userId = $driver_data->id;
    //             //     $user_name = $driver_data->user_name;
    //             //     $phone = $driver_data->phone;
    //             //     $fcm_ids = $driver_data->device_id;
    //             //     $message = 'Booking cancelled by user';
    //             //     $msg = "Hello $user_name ! $message";
    //             //     $fcmMsg = array(
    //             //         'title' => $msg,
    //             //         'body' => $msg,
    //             //         'android' => array(
    //             //             'channelId' => 'high_importance_channel',
    //             //         ),
    //             //     );
    //             //     $this->send_notification_new($fcmMsg, $fcm_ids, $driver_data);
    //             //     $notify_data = array(
    //             //         'title' => 'Change Location',
    //             //         'message' => $message,
    //             //         'driver_id' => $userId,
    //             //     );
    //             //     $this->db->insert('notification_message', $notify_data);
    //             // }



    //         }

    //         if ($sql_accept) {
    //             $this->response([
    //                 'status' => true,
    //                 'message' => 'Cancel Ride Successfully',

    //             ], REST_Controller::HTTP_OK);
    //         } else {
    //             $this->response([
    //                 'status' => false,
    //                 'message' => 'Ride No cancel',
    //             ], REST_Controller::HTTP_OK);
    //         }
    //     }
    // }


    public function cancel_ride_user_driver_post()
    {
        $booking_id    = $this->post('booking_id');
        $accept_reject = $this->post('accept_reject');
        $reason        = $this->post('reason');

        if (empty($booking_id)) {
            $this->response(['status' => false, 'message' => 'Booking Id Required'], REST_Controller::HTTP_OK);
        } elseif (empty($accept_reject)) {
            $this->response(['status' => false, 'message' => 'Accept Reject Status Required'], REST_Controller::HTTP_OK);
        } elseif (empty($reason)) {
            $this->response(['status' => false, 'message' => 'Reason Required'], REST_Controller::HTTP_OK);
        }

        $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', ['id' => $booking_id]);
        if (empty($booking_details)) {
            $this->response(['status' => false, 'message' => 'Booking not found'], REST_Controller::HTTP_OK);
        }

        $booking = $booking_details[0];
        $driver_id = $booking['assigned_for'] ?? 0;
        $user_id_booking = $booking['user_id'] ?? 0;
        $paid_amount = $booking['amount'] ?? 0;

        $this->db->where('id', $booking_id)
            ->update('bookingdetails', [
                'status' => 'Cancelled',
                'accept_reject' => $accept_reject,
                'reason' => preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason)
            ]);

        // $this->db->where('booking_id', $booking_id)
        //     ->update('sharing_rides', [
        //         'ride_status' => '4', 
        //         'reason' => preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason)
        //     ]);

        if ($paid_amount > 0) {
            // $this->db->insert('user_wallet_transactions', [
            //     'user_id' => $user_id_booking,
            //     'booking_id' => $booking_id,
            //     'amount' => $paid_amount,
            //     'transaction_id' => 'refund_trip_' . $booking_id,
            //     'sign' => 'credit',
            //     'created_at' => date('Y-m-d H:i:s')
            // ]);

            $this->db->set('wallet_amount', 'wallet_amount+' . $paid_amount, false)
                ->where('id', $user_id_booking)
                ->update('userdetails');
        }

        if (!empty($driver_id)) {
            $driver_data = $this->db->select('*')->where(['id' => $driver_id])->get('driver_details')->row();
            if ($driver_data) {

                $fcm_ids[0][] = $driver_data->device_id;

                $msg = "Hello {$driver_data->user_name}! Booking has been cancelled by the user.";
                $fcmMsg = ['title' => $msg, 'body' => $msg];
                
                send_notification($fcmMsg, $fcm_ids, (array)$driver_data);

                $this->db->insert('notification_message', [
                    'title' => 'Booking Cancelled',
                    'message' => $msg,
                    'driver_id' => $driver_id,
                    'added_notify_date' => date('Y-m-d H:i:s')
                ]);
            }
        }

        $user_data = $this->db->select('*')->where(['id' => $user_id_booking])->get('userdetails')->row();
        if ($user_data) {

            $fcm_ids[0][] = $user_data->device_id;
            $msg = "Hello {$user_data->username}! Your booking has been cancelled.";
            $fcmMsg = ['title' => $msg, 'body' => $msg];





            send_notification($fcmMsg, $fcm_ids, (array)$user_data);

            $this->db->insert('notification_message', [
                'title' => 'Booking Cancelled',
                'message' => $msg,
                'user_id' => $user_id_booking,
                'added_notify_date' => date('Y-m-d H:i:s')
            ]);
        }

        $this->response(['status' => true, 'message' => 'Booking cancelled successfully'], REST_Controller::HTTP_OK);
    }


    public function schedule_ride_cancel_post()
    {

        $booking_id = $this->post('booking_id');
        $accept_reject = $this->post('accept_reject');
        $reason = $this->post('reason');
        $type = $this->post('type');
        $booking_time = $this->post('booking_time');

        date_default_timezone_set("Asia/Calcutta");
        $cancel_current_time = date("h:i A Y-m-d");

        $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

        $booking_time = $booking_details[0]['pickup_time'];
        $booking_date = $booking_details[0]['pickup_date'];
        $cancel_charge = $booking_details[0]['cancel_charge'];
        $user_id = $booking_details[0]['user_id'];

        $final_time = $booking_date . $booking_time;

        $datetime1 = new DateTime($final_time);
        $datetime2 = new DateTime($cancel_current_time); // change the millenium to see output difference
        $diff = $datetime1->diff($datetime2);

        // this will get you very close, but it will not pad the digits to conform with your expected format
        $check_status = $this->dynamic_model->getdatafromtable('settings');

        $cancel_hour = $check_status[0]['ride_cancellation_time'];
        $hours = $diff->format('%h');

        if ($hours < $cancel_hour) {

            $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

            $user_wallet = $user_data[0]['wallet_amount'];

            $total = $user_wallet - $cancel_charge;

            $sql_accept = $this->db->query("UPDATE userdetails SET wallet_amount='$total' WHERE id = " . $user_id);
        }

        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($accept_reject)) {

            $this->response([

                'status' => false,

                'message' => 'Accept Reject Status Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($reason)) {

            $this->response([

                'status' => false,

                'message' => 'Reason Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

            $sql_accept = $this->db->query("UPDATE bookingdetails SET accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);

            if ($sql_accept) {
                $this->response([
                    'status' => true,
                    'message' => 'Cancel Ride Successfully',

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Ride No cancel',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function cancel_ride_point_to_point_post()
    {

        $booking_id = $this->post('booking_id');

        $accept_reject = $this->post('accept_reject');

        $reason = $this->post('reason');

        $user_id = $this->post('user_id');

        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($accept_reject)) {

            $this->response([

                'status' => false,

                'message' => 'Accept Reject Status Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($reason)) {

            $this->response([

                'status' => false,

                'message' => 'Reason Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id, "accept_reject!=" => 5));

            $paid_amount = $booking_details[0]['paid_amount'];

            if (!empty($booking_details)) {


                $setting = $this->db->query("select * from settings where id=1")->row();
                $ride_cancellation_time = $setting->ride_cancellation_time;

                $addingFiveMinutes = strtotime($booking_details[0]['booking_time'] . ' + ' . $ride_cancellation_time . ' minute');
                //echo date('H:i:s', $addingFiveMinutes);die;

                $booking_time = $booking_details[0]['booking_time'] + $ride_cancellation_time;

                $addingFiveMinutes = date('H:i', $addingFiveMinutes);



                date_default_timezone_set("Asia/Calcutta");
                $current_time = date('H:i');


                // if ($current_time >= $addingFiveMinutes) {



                $cancel_charge = $booking_details[0]['cancel_charge'];

                $user_data = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

                $user_wallet = $user_data[0]['wallet_amount'] + $paid_amount;

                // $total = $user_wallet - $cancel_charge;

                // $this->db->set('cancel_charge', 'cancel_charge + ' . $cancel_charge, FALSE)->where('id', $user_id)->update('userdetails');

                date_default_timezone_set("Asia/Calcutta");

                $date = date('Y-m-d H:i:s');

                $this->db->insert('user_wallet_transactions', [
                    'user_id' => $user_id,
                    'booking_id' => $booking_details[0]['uneaque_id'] ?? '-',
                    'amount' => $cancel_charge,
                    'transaction_id' => 'cancel_ride_charge_' . date('Ymd'),
                    'sign' => 'debit',
                    'created_at' => $date,
                ]);


                // $this->db->where('id', $user_id)->set('wallet_amount', 'wallet_amount - ' . ($cancel_charge), false)->update('userdetails');
                $this->db->where('id', $user_id)->set('cancel_charge', 'cancel_charge + ' . ($cancel_charge), false)->update('userdetails');
                $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

                $sql_accept = $this->db->query("UPDATE bookingdetails SET status='Cancelled', accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);

                // } else {
                //     $reason = preg_replace('/[^a-zA-Z0-9_ -]/s', '', $reason);

                //     $sql_accept = $this->db->query("UPDATE bookingdetails SET status='Cancelled', accept_reject='$accept_reject',reason='$reason' WHERE id = " . $booking_id);

                // }

                if (isset($booking_details[0]['assigned_for']) && $booking_details[0]['assigned_for'] > 0) {
                    $assigned_for = $booking_details[0]['assigned_for'];
                    $driver_data = $this->db->select('*')->where(['id' => $assigned_for])->get('driver_details')->row();
                    $userId = $driver_data->id;
                    $user_name = $driver_data->user_name;
                    $phone = $driver_data->phone;
                    $fcm_ids[0][] = $driver_data->device_id;
                    $message = 'Booking cancelled by user';
                    $msg = "Hello $user_name ! $message";
                    $fcmMsg = array(
                        'title' => $msg,
                        'body' => $msg,
                        'android' => array(
                            'channelId' => 'high_importance_channel',
                        ),
                    );
                    send_notification($fcmMsg, $fcm_ids, $driver_data);
                    date_default_timezone_set("Asia/Calcutta");
                    $added_notify_date = date("Y-m-d H:i:s");
                    $notify_data = array(
                        'title' => 'Change Location',
                        'message' => $message,
                        'driver_id' => $userId,
                        'added_notify_date' => $added_notify_date,
                    );
                    $this->db->insert('notification_message', $notify_data);
                }
            }

            if (isset($sql_accept)) {
                $this->response([
                    'status' => true,
                    'message' => 'Cancel Ride Successfully',

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Booking not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function get_eligile_refferal_post()
    {

        $driver_id = $this->post('driver_id');
        if (empty($driver_id)) {

            $this->response([

                'status' => false,

                'message' => 'driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql = "select sum(balance)as total from wallet_transaction  where wallet_transaction.refferal_status=1 and wallet_transaction.driver_id=$driver_id";
            $query = $this->db->query($sql);
            $data1 = $query->result_array();
            $total = $data1[0]['total'];

            $sql = "select * from wallet_transaction join driver_details on driver_details.id=wallet_transaction.driver_id where wallet_transaction.refferal_status=1 and wallet_transaction.driver_id=$driver_id";
            $query = $this->db->query($sql);

            $data = $query->row();
            if (!empty($data)) {
                $this->response([
                    'status' => true,
                    'message' => 'Get  detail',
                    'total' => $total,
                    'data' => $data,

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function get_Pending_refferal_post()
    {

        $driver_id = $this->post('driver_id');
        if (empty($driver_id)) {

            $this->response([

                'status' => false,

                'message' => 'driver Id Required',

            ], REST_Controller::HTTP_OK);
        } else {
            $sql_user = "Select * from refferal_setting where type='Driver'";
            $query_user = $this->db->query($sql_user);

            $places2 = $query_user->row_array();

            $no_trips = $places2['minimum_booking_reffer'];

            $query1 = $this->db->query("SELECT count(id) as total,driver_id,id  FROM  rides_complete where driver_id= $driver_id having total< $no_trips");

            $data = $query1->row_array();

            if (!empty($data)) {

                $this->response([
                    'status' => true,
                    'message' => 'Get  detail',
                    'no_trips' => $no_trips,
                    'data' => $data,

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Not found',
                ], REST_Controller::HTTP_OK);
            }
        }
    }

    /*    public function get_account_summary_by_cash_post()
    {

        $sql="Select admin_commision from settings where 1";
        $query = $this->db->query($sql);
        $comm= $query->row_array();
        $admin_commision=0;
        if(!empty($comm)){
        if($comm['admin_commision']!=0){
        $admin_commision=   $comm['admin_commision']; }

        }

        // $current_date=date("t");
        $type = $this->post('type');

        $assigned_for = $this->post('driver_id');

        if ($type == 'today') {
        $date = date('Y-m-d');
        } else {
        $date = date("Y-m-d", strtotime("+7 day"));
        }
        $sql = "Select *,IFNULL(FORMAT((bookingdetails.amount*$admin_commision/100) ,2),0)as admin_commi from  bookingdetails  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where     bookingdetails.accept_reject='3' and  bookingdetails.assigned_for='$assigned_for' and  bookingdetails.created_date<='$date'";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        $sql = "Select count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='3'  and bookingdetails.assigned_for='$assigned_for' and  bookingdetails.created_date<='$date'";
        $query = $this->db->query($sql);
        $data1 = $query->row();

        $total_amount1 = $data1->total_amount;
        $total_ride = $data1->total_ride;
        $admin_commi_all=0;
        if (!empty($data)) {
        for($i=0;$i< count($data);$i++){
        $admin_commi_all += $data[$i]['admin_commi'];

        }
        $total_amount= $total_amount1- $admin_commi_all;
        $this->response([
        'status' => TRUE,
        'message' => 'Get Booking detail',
        'total_amount' => $total_amount,
        'total_ride' => $total_ride,
        'admin_commi' => $admin_commi_all,
        'data' => $data,

        ], REST_Controller::HTTP_OK);
        } else {
        $this->response([
        'status' => False,
        'message' => 'Not found'
        ], REST_Controller::HTTP_OK);
        }
    }

    */

    public function get_account_summary_by_cash_post()
    {

        $sql = "Select commision from settings where 1";
        $query = $this->db->query($sql);
        $comm = $query->row_array();
        $admin_commision = 0;
        if (!empty($comm)) {
            if ($comm['commision'] != 0) {
                $admin_commision = $comm['commision'];
            }
        }

        // $current_date=date("t");
        $type = $this->post('type');

        $assigned_for = $this->post('driver_id');
        $whr = "";
        if ($type == 'today') {
            $date = date("Y-m-d");
            $whr = "and  date(bookingdetails.created_date)='$date'";
            $date = date('Y-m-d');
        } elseif (($type == 'monthly')) {
            $date = date("Y-m-d", strtotime("+30 day"));
            $whr = "and  date(bookingdetails.created_date)<='$date'";
        } else {
            $date = date("Y-m-d", strtotime("+7 day"));
            $whr = "and  date(bookingdetails.created_date)<='$date'";
        }
        $sql = "Select *,userdetails.user_image as user_image1,userdetails.username as user_name1 from  bookingdetails  bookingdetails
              join userdetails on userdetails.id =bookingdetails.user_id
           join driver_details on driver_details.id =bookingdetails.assigned_for where   bookingdetails.accept_reject='3' and  bookingdetails.assigned_for='$assigned_for'  $whr and bookingdetails.transaction='Cash' order by bookingdetails.id desc";
        $query = $this->db->query($sql);
        $data = $query->result_array();


        $sql1 = "Select sum(bookingdetails.admin_commision) as admin_commi,count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails  join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='3'  and bookingdetails.assigned_for='$assigned_for' $whr  and bookingdetails.transaction='Cash'";
        $query1 = $this->db->query($sql1);
        $data1 = $query1->row();

        $sql4 = "Select sum(promo_discount) as total_balance from  bookingdetails   where   accept_reject='3'  and bookingdetails.transaction='Cash'    $whr  and assigned_for=" . $assigned_for . "";

        $query3 = $this->db->query($sql4);
        $data9 = $query3->row();
        $total_bonus = $data9->total_balance;

        $sql4 = "Select sum(promo_discount) as total_balance from  bookingdetails   where   accept_reject='3'      $whr  and assigned_for=" . $assigned_for . "";

        $query3 = $this->db->query($sql4);
        $data9 = $query3->row();
        $total_bonus1 = $data9->total_balance;

        $sql2 = "SELECT sum(balance) as balance FROM `wallet_transaction` where driver_id=$assigned_for and txn_id='' ORDER BY `wallet_id`  DESC ";
        $query2 = $this->db->query($sql2);
        $data3 = $query2->row_array();



        $total_amount1 = $data1->total_amount;
        $total_ride = $data1->total_ride;
        $admin_commi_all = 0;
        if (!empty($data1)) {

            $admin_commi_all = $data1->admin_commi;

            $total_amount = $total_amount1 - $admin_commi_all;

            // $sql_all = "Select sum(bookingdetails.admin_commision) as admin_commi,count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='3'  and bookingdetails.assigned_for='$assigned_for' and bookingdetails.transaction='CASH'  $whr";

            // $query2_all = $this->db->query($sql_all);
            // $data_all_amo = $query2_all->row();
            // //print_r($this->db->last_query());die;

            // $total_amount_All = $data_all_amo->total_amount;
            // $total_commision_All = $data_all_amo->admin_commi;

            // // $total_amount_all = ($total_amount_All) - $total_commision_All;


            // $total_amount_all = ($total_amount_All) ;



            $sql_all = "Select sum(bookingdetails.admin_commision) as admin_commi,count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='3'  and bookingdetails.assigned_for='$assigned_for' $whr ";

            $query2_all = $this->db->query($sql_all);
            $data_all_amo = $query2_all->row();

            $total_amount_All = $data_all_amo->total_amount;
            $total_commision_All = $data_all_amo->admin_commi;



            $total_amount_all = ($total_amount_All) - $total_commision_All;


            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'balance' => $total_amount,
                // 'balance_all' => $total_amount_all  + $total_bonus1,
                'balance_all' => "" . $total_amount_all + $total_bonus1 . "",
                'total_amount' => $total_amount + $total_bonus,
                'total_ride' => $total_ride,
                'admin_commi' => $admin_commi_all,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_account_summary_by_online_post()
    {

        $sql = "Select admin_commision from settings where 1";
        $query = $this->db->query($sql);
        $comm = $query->row_array();
        $admin_commision = 0;
        if (!empty($comm)) {
            if ($comm['admin_commision'] != 0) {
                $admin_commision = $comm['admin_commision'];
            }
        }

        // $current_date=date("t");
        $type = $this->post('type');

        $assigned_for = $this->post('driver_id');

        $whr = "";
        if ($type == 'today') {
            $date = date("Y-m-d");
            $whr = "and  date(bookingdetails.created_date)='$date'";
            $date = date('Y-m-d');
        } else if ($type == 'monthly') {
            $date = date("Y-m-d", strtotime("+30 day"));
            $whr = "and  date(bookingdetails.created_date)<='$date'";
        } else {
            $date = date("Y-m-d", strtotime("+7 day"));
            $whr = "and  date(bookingdetails.created_date)<='$date'";
        }
        $sql = "Select *,userdetails.username as user_name1,userdetails.user_image as user_image1  from  bookingdetails  bookingdetails
             join userdetails on userdetails.id =bookingdetails.user_id
         join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.transaction='Wallet' and bookingdetails.accept_reject='3'  and  bookingdetails.assigned_for='$assigned_for' $whr order by bookingdetails.id desc";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        $sql = "Select driver_details.user_name as driver_name, sum(bookingdetails.admin_commision) as admin_commi,count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.transaction!='CASH' and bookingdetails.accept_reject='3'   and bookingdetails.assigned_for='$assigned_for' $whr";
        $query = $this->db->query($sql);
        $data1 = $query->row();

        $query_wallet_inc = $this->db->query("SELECT * FROM wallet_transaction WHERE driver_id= $assigned_for order by wallet_id desc limit 1");

        $wallet_inc_total = $query_wallet_inc->row_array();
        $total_balance_inc = 0;
        if (!empty($wallet_inc_total)) {
            $total_balance_inc = $wallet_inc_total['total_balance'];
        }

        $sql_comm = "Select sum(bookingdetails.admin_commision) as admin_commi  from bookingdetails where bookingdetails.assigned_for='$assigned_for' and  bookingdetails.created_date<='$date'";
        $query_comm = $this->db->query($sql_comm);
        $data_comm = $query_comm->row();

        $query_wallet_all = $this->db->query("SELECT sum(balance) as balance FROM wallet_transaction WHERE driver_id= $assigned_for and booking_trip=1");

        $wallet_all_total = $query_wallet_all->row_array();
        $total_balance_all = 0;

        $query_wallet_inc = $this->db->query("SELECT sum(balance) as balance FROM wallet_transaction WHERE driver_id= $assigned_for and (incentive_bounus_status=1 or incentive_status=1)");
        $wallet_inc_total = $query_wallet_inc->row_array();

        $total_ride = $data1->total_ride;
        $admin_commi_all = 0;
        if (!empty($data)) {
            $admin_commi_all = $data1->admin_commi;
            $driver_name = $data1->driver_name;
            $total_amount_all = $total_balance_inc;
            $total_amount_all1 = $data1->total_amount - $admin_commi_all;
            $wallet_inc_total1 = $wallet_inc_total['balance'];

            if (!empty($wallet_all_total)) {
                $total_balance_all = $wallet_all_total['balance'] - $data_comm->admin_commi;
            }

            $sql_all = "Select sum(bookingdetails.admin_commision) as admin_commi,count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='3'  and bookingdetails.assigned_for='$assigned_for' $whr ";

            $query2_all = $this->db->query($sql_all);
            $data_all_amo = $query2_all->row();

            $total_amount_All = $data_all_amo->total_amount;
            $total_commision_All = $data_all_amo->admin_commi;



            $total_amount_all = ($total_amount_All) - $total_commision_All;

            $sql4 = "Select sum(promo_discount) as total_balance from  bookingdetails   where   accept_reject='3'      $whr  and assigned_for=" . $assigned_for . "";

            $query3 = $this->db->query($sql4);
            $data9 = $query3->row();
            $total_bonus = $data9->total_balance;

            $total_amount = $data1->total_amount;

            $sql4 = "Select sum(promo_discount) as total_balance from  bookingdetails   where   accept_reject='3'  and bookingdetails.transaction!='Cash'    $whr  and assigned_for=" . $assigned_for . "";

            $query3 = $this->db->query($sql4);
            $data9 = $query3->row();
            $total_bonus = $data9->total_balance;

            $sql4 = "Select sum(promo_discount) as total_balance from  bookingdetails   where   accept_reject='3'      $whr  and assigned_for=" . $assigned_for . "";

            $query3 = $this->db->query($sql4);
            $data9 = $query3->row();
            $total_bonus1 = $data9->total_balance;



            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'total_amount' => $total_amount_all1 + $total_bonus,
                'total_ride' => $total_ride,
                'balance_all' => $total_amount_all + @$total_bonus1,
                'wallet_inc_total1' => $wallet_inc_total1,
                'admin_commi' => $admin_commi_all,
                'total_amount_all' => $total_amount_all1,
                'total_amount_all1' => $total_amount_all1,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_total_account_sumarry_post()
    {

        // $current_date=date("t");
        $type = $this->post('type');

        $assigned_for = $this->post('driver_id');

        if ($type == 'today') {
            $date = date('Y-m-d');
        } else {
            $date = date("Y-m-d", strtotime("+7 day"));
        }
        $sql = "Select *,driver_details.user_name as driver_name from  bookingdetails  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where  bookingdetails.accept_reject='3'  and  bookingdetails.assigned_for='$assigned_for' ";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        $sql = "Select driver_details.user_name as driver_name,count(bookingdetails.id) as total_ride,sum(amount) as total_amount from  bookingdetails join driver_details on driver_details.id =bookingdetails.assigned_for where bookingdetails.accept_reject='3'   and bookingdetails.assigned_for='$assigned_for'";
        $query = $this->db->query($sql);
        $data1 = $query->row();

        $total_amount = $data1->total_amount;
        $total_ride = $data1->total_ride;
        $driver_name = $data1->driver_name;
        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'user_name' => $driver_name,
                'total_amount' => $total_amount,
                'total_ride' => $total_ride,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function gst_service_charge_get()
    {
        $sql = "SELECT * FROM `settings` where service_gst_charge !='0'";

        $query = $this->db->query($sql);
        $data = $query->row();

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'service_gst_charge' => $data->service_gst_charge
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found'
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_current_boooking_post()
    {
        $user_id = $this->post('user_id');
        $sql = "SELECT bookingdetails.*, driver_review.*, driver_details.*, bookingdetails.latitude AS book_latitude,bookingdetails.longitude AS book_longitude, bookingdetails.id AS booking_id, userdetails.*,driver_details.user_name AS driver_name, driver_details.id AS driver_id, driver_details.user_image AS driver_image,driver_details.phone AS driver_contact, vehicles.vehicle_no as car_no
            FROM bookingdetails 
            JOIN userdetails ON userdetails.id =bookingdetails.user_id
            LEFT JOIN driver_details ON driver_details.id =bookingdetails.assigned_for
            LEFT JOIN vehicles ON vehicles.id =bookingdetails.vehicle_id
            LEFT JOIN driver_review ON driver_review.driver_id = bookingdetails.assigned_for
            WHERE bookingdetails.user_id='$user_id' AND bookingdetails.order_type ='current' AND bookingdetails.assigned_for > 0 AND (bookingdetails.status != 'complete' AND bookingdetails.status!='Cancelled')
            ORDER BY  bookingdetails.id DESC ";

        $query = $this->db->query($sql);
        $data = $query->row_array();

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Booking detail',
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_driver_details_post()
    {
        $driver_id = $this->post('driver_id');

        // $sql = "Select bookingdetails.*,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,driver_details.*,driver_details.id as driver_ids,driver_review.*,driver_details.latitude as driverlatitude,driver_details.longitude as driverlongitude from  bookingdetails    join driver_details on driver_details.id =bookingdetails.assigned_for left join driver_review on driver_review.driver_id =bookingdetails.assigned_for where bookingdetails.user_id='$user_id' ORDER BY bookingdetails.id desc ";

        $sql = "Select * from driver_details where id='$driver_id' ";

        $query = $this->db->query($sql);
        $data = $query->row_array();

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get driver detail',
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_reffer_amount_get()
    {

        $sql = "Select * from refferal_setting where type='Driver' ";

        $query = $this->db->query($sql);
        $data = $query->row_array();

        $refferal_amount = $data['refferal_amount'];
        $minimum_booking_reffer = $data['minimum_booking_reffer'];
        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => "Complete Ride $minimum_booking_reffer get Refferal And Amount  $refferal_amount",
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function weekly_pay_out_driver_post()
    {

        $driver_id = $this->post('driver_id');

        // $today_date = $date = date("Y-m-d");

        // $date = date("Y-m-d", strtotime("+7 day"));


        $today_date = date("Y-m-d", strtotime('sunday last week'));
        $date = date("Y-m-d", strtotime("saturday this week"));

        $sql = "Select * from wallet_transaction where driver_id=$driver_id and admin_pay=1   and   date_added BETWEEN '" . $today_date . "' AND '" . $date . "' or driver_id=$driver_id and refferal_status =1    and   date_added BETWEEN '" . $today_date . "' AND '" . $date . "'  order by wallet_transaction.wallet_id desc";

        $query = $this->db->query($sql);
        $data = $query->result_array();
        $sql1 = "Select sum(balance) as total_balance from wallet_transaction where driver_id=$driver_id and admin_pay=1 and  date_added  BETWEEN '" . $today_date . "' AND '" . $date . "'";

        $query = $this->db->query($sql1);
        $data1 = $query->row_array();

        $total_amount = $data1['total_balance'];

        $sql3 = "Select sum(balance) as incentive_bonus from wallet_transaction where driver_id=$driver_id and admin_pay=1 and incentive_status=1   and  date_added   BETWEEN '" . $today_date . "' AND '" . $date . "'";

        $query = $this->db->query($sql3);
        $data2 = $query->row_array();

        //print_r($data1);die;

        $incentive_bonus = $data2['incentive_bonus'];

        $sql4 = "Select sum(balance) as incentive_bounus_status from wallet_transaction where driver_id=$driver_id and admin_pay=1 and incentive_bounus_status=1   and  date_added   BETWEEN '" . $today_date . "' AND '" . $date . "'";

        $query = $this->db->query($sql4);
        $data3 = $query->row_array();

        $sql4 = "Select sum(promo_discount) as total_balance from  bookingdetails   where  accept_reject='3' and assigned_for=" . $driver_id . "";

        $query3 = $this->db->query($sql4);
        $data9 = $query3->row();

        //print_r($data1);die;

        $incentive_bounus_status = $data3['incentive_bounus_status'];

        // for($i=0;$i<$data;$i++)
        // {

        //     $data['incentive_bonus']=$data[$i]['incentive_bonus'];
        // }
        // $data[0]['end_date']=$today_date;

        // $data[0]['start_date']=$date;
        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => "List Successfully",
                'end_date' => $today_date,
                'start_date' => $date,
                'total_amount' => $total_amount,
                'incentive_bonus' => $incentive_bonus,
                'join_bonus' => $incentive_bounus_status,
                'bonus' => $data9->total_balance,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    /*public function weekly_pay_out_driver_post(){

    $driver_id = $this->post('driver_id');

    $sql = "Select * from wallet_transaction where driver_id=$driver_id and admin_pay=1 ";

    $query = $this->db->query($sql);
    $data = $query->row_array();
    if (!empty($data)) {
    $this->response([
    'status' => TRUE,
    'message' => "List Successfully",
    'data' => $data,

    ], REST_Controller::HTTP_OK);
    } else {
    $this->response([
    'status' => False,
    'message' => 'Not found'
    ], REST_Controller::HTTP_OK);
    }

    }*/

    public function all_amount_driver_post()
    {

        $driver_id = $this->post('driver_id');

        $first_date = date("Y-m-d", strtotime('sunday last week'));
        $last_date = date("Y-m-d", strtotime("saturday this week"));


        $query = $this->db->query("Select sum(balance) as incentive_amount from wallet_transaction where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  driver_id=$driver_id and incentive_status=1 ");
        $inc_amo_d = $query->row_array();

        $incentive_amount = 0;
        if (!empty($inc_amo_d)) {

            $incentive_amount = $inc_amo_d['incentive_amount'];
        }

        $query_bou = $this->db->query("Select sum(balance) as incentive_bounus from wallet_transaction where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  driver_id=$driver_id and incentive_bounus_status=1 ");
        $inc_bou = $query_bou->row_array();

        $incentive_bounus = 0;
        if (!empty($inc_bou)) {

            $incentive_bounus = $inc_bou['incentive_bounus'];
        }

        $query_refferal = $this->db->query("Select sum(balance) as refferal_amount from wallet_transaction where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   driver_id=$driver_id and refferal_status=1 ");

        $inc_refferal = $query_refferal->row_array();

        $refferal_amount = 0;
        if (!empty($inc_refferal) && isset($inc_refferal)) {
            if ($inc_refferal['refferal_amount'] != null) {
                $refferal_amount = $inc_refferal['refferal_amount'];
            }
        }

        $admin_commision_cash = $this->db->query("Select   sum(admin_commision) as total_balance from  bookingdetails   where transaction='Cash' and   accept_reject='3' and assigned_for=$driver_id ");
        $admin_commision_cash1 = $admin_commision_cash->row_array();

        $admin_commision_cash_new = 0;
        if (!empty($admin_commision_cash1)) {

            $admin_commision_cash_new = $admin_commision_cash1['total_balance'];
        }

        $admin_commision_online = $this->db->query("Select   sum(admin_commision) as total_balance from  bookingdetails   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   transaction !='Cash' and   accept_reject='3' and assigned_for=$driver_id ");
        $admin_commision_online1 = $admin_commision_online->row_array();

        $admin_commision_online_new = 0;
        if (!empty($admin_commision_online1)) {

            $admin_commision_online_new = $admin_commision_online1['total_balance'];
        }

        $promo_code_amount = $this->db->query("Select   sum(promo_discount) as total_promo_code_amount from  bookingdetails   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   accept_reject='3' and assigned_for=$driver_id ");
        $promo_code_amount = $promo_code_amount->row_array();

        $promo_amount = 0;
        if (!empty($promo_code_amount)) {

            $promo_amount = $promo_code_amount['total_promo_code_amount'];
        }

        $cash_amo_sql = $this->db->query("Select   sum(paid_amount) as total_balance from  bookingdetails   where transaction='Cash' and   date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   accept_reject='3' and assigned_for=$driver_id ");
        $paid_amo_qur = $cash_amo_sql->row_array();

        $paid_amo = 0;
        if (!empty($paid_amo_qur)) {

            $paid_amo = $paid_amo_qur['total_balance'];
        }

        $online_amo_sql = $this->db->query("Select   sum(paid_amount) as total_balance from  bookingdetails   where   date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction !='Cash' and   accept_reject='3' and assigned_for=$driver_id ");
        $online_amo_qur = $online_amo_sql->row_array();
        //print_r($this->db->last_query());die;

        $online_amo = 0;
        if (!empty($online_amo_qur)) {

            $online_amo = $online_amo_qur['total_balance'];
        }

        $query_wallet_book = $this->db->query("SELECT sum(balance) as total_balance FROM wallet_transaction WHERE  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  driver_id= $driver_id and admin_pay=1 order by wallet_id  ");
        //echo $this->db->last_query();
        $wallet_book_total = $query_wallet_book->row_array();
        $total_balance_book = 0;
        if (!empty($wallet_book_total)) {
            $total_balance_book = $wallet_book_total['total_balance'];
        }

        $total_balance = $online_amo + $incentive_bounus + $incentive_amount;

        $final_earing = $total_balance - $total_balance_book + $refferal_amount + $promo_amount;

        $data = array(
            "online_amo" => round($online_amo),
            "cash_amo" => $paid_amo,
            "admin_comm_online" => $admin_commision_online_new,
            "admin_comm_cash" => $admin_commision_cash_new,
            "refferal_amount" => $refferal_amount,
            "incentive_bounus" => $incentive_bounus,
            "incentive_amount" => $incentive_amount,
            "promo_amount" => $promo_amount,
            "weekly_pay" => $final_earing,

        );
        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => "List Successfully",
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function noti_driver_list_post()
    {

        $driver_id = $this->post('driver_id');

        // $sql = "SELECT title, message, booking_id, added_notify_date FROM notification_message where FIND_IN_SET($driver_id,driver_id)    order by id desc";

        // $query = $this->db->query($sql);
        // $data = $query->result_array();

        $this->db->select('id,title, message, booking_id, added_notify_date');
        $this->db->from('notification_message');
        // $this->db->where("FIND_IN_SET($driver_id, driver_id) !=", 0); // Check if driver_id is in the list
        $this->db->where("driver_id", $driver_id); // Check if driver_id is in the list
        $this->db->order_by('id', 'desc');
        $query = $this->db->get();
        $data = $query->result_array();

        // print_r($data);die;

        if (!empty($data)) {
            $sql_upd = "UPDATE notification_message SET read_unread=1 WHERE driver_id='$driver_id'";
            $this->db->query($sql_upd);
            $this->response([
                'status' => true,
                'message' => "List Successfully",
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }
    public function clear_all_noti_post()
    {
        $driver_id = $this->post('driver_id');
        $sql_upd = "Delete From notification_message  WHERE driver_id='$driver_id'";
        $upd = $this->db->query($sql_upd);
        if ($upd) {

            $this->response([
                'status' => true,
                'message' => "noti Clear Successfully",

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([
                'status' => false,
                'message' => 'Server error',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function count_noti_driver_post()
    {

        $driver_id = $this->post('driver_id');
        $noti_count = 0;
        $sql = "Select count(id) as noti_count from notification_message where  FIND_IN_SET($driver_id,driver_id) and read_unread=0 and delete_status=0";

        $query = $this->db->query($sql);
        $data = $query->row_array();
        if (!empty($data)) {
            $noti_count = $data['noti_count'];
            $this->response([
                'status' => true,
                'message' => "count Successfully",
                'noti_count' => $noti_count,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
                'noti_count' => $noti_count,
            ], REST_Controller::HTTP_OK);
        }
    }

    public function update_change_location_post()
    {
        $drop_address = $this->post('drop_address');
        $booking_id = $this->post('booking_id');
        $distance = $this->post('distance');
        $update_kilometer = $this->post('update_kilometer');
        $drop_latitude = $this->post('drop_latitude');
        $drop_longitude = $this->post('drop_longitude');
        $taxi_id = $this->post('taxi_id');
        $time1 = $this->post('time');
        $surge_amount = $this->post('surge_amount');
        // $surge_percentage = $this->post('surge_percentage');
        $surge_percentage = (isset($_POST['surge_percentage']) && !empty($_POST['surge_percentage'])) ? $_POST['surge_percentage'] : "";


        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Bokking Id  Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $query = $this->db->query("SELECT cabdetails.*,car_categories.car_type,car_model.car_model FROM cabdetails left join car_categories on
        cabdetails.car_categories=car_categories.id left join car_model on
        cabdetails.cartype=car_model.id  where cabdetails.id=" . $taxi_id . "
          order by cabdetails.id desc ");
            $data1 = $query->result_array();

            if ($distance >= 1) {
                $ride_min_amo = @$time1 * @$data1[0]['ride_min_amo'];

                $rate_per_km = $data1[0]['rate_per_km'] * $distance;
                //   print_r($rate_per_km);die;

                // print_r($rate_per_km);die;

                $rate_per_km1 = round($rate_per_km) + $update_kilometer * $data1[0]['rate_per_km'];

                // print_r($rate_per_km);die;
            } else {
                // print_r($time1);die;
                $ride_min_amo = @$time1 * @$data1[0]['ride_min_amo'];

                //print_r($ride_min_amo);die;
                // $rate_per_km1 = $data1[0]['min_fare'] + $ride_min_amo;

                $rate_per_km1 = round($ride_min_amo) + $update_kilometer * $data1[0]['rate_per_km'];
            }



            $tax_percentage = $data1[0]['taxes'];

            $this->db->select('*');
            $this->db->from('settings');
            $data_amount = $this->db->get()->row();

            $booking_details1 = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));


            $delivery_type = $booking_details1[0]['delivery_type'];
            $promo_code = $booking_details1[0]['promo_code'];
            $promo_discount = $booking_details1[0]['promo_discount'];




            $promo_codes = $this->dynamic_model->getdatafromtable('promocode', array("promocode" => $promo_code));

            $type = $promo_codes[0]['type'];
            $promo_amount = $promo_codes[0]['amount'];






            $admin_charges = $this->dynamic_model->getdatafromtable('cabdetails', array("car_categories" => $delivery_type));
            // print_r($admin_charges);die;

            $admin_commission = $admin_charges[0]['admin_commission'];





            // $this->db->select('commision');
            // $this->db->from('settings');
            // $data_amount1 = $this->db->get()->row();

            $admin_commision = $admin_commission;

            //  print_r($admin_commision);die;

            $gst_amount = $tax_percentage;


            $gst_tax = $gst_amount * $rate_per_km1 / 100;
            //
            //  $subtotal = $rate_per_km1 + $data1[0]['base_fare'] + $time1;

            // $final_amount = $rate_per_km1 + $data1[0]['base_fare'] + $ride_min_amo + $surge_amount + $gst_tax;
            $final_amount = $rate_per_km + $data1[0]['base_fare'] + $ride_min_amo;




            $final_amount2 = $tax_percentage / 100 * $final_amount;



            $final_amount1 = $final_amount + $final_amount2;
            $total_surge = $final_amount1 / 100 * $surge_percentage;




            //  $admin_commision=0;
            $admin_commision2 = 0;
            if (!empty($data_amount)) {
                if ($admin_commision != 0) {
                    $admin_commision = $admin_commision;

                    $final_amount = round($final_amount1 + $total_surge);

                    $admin_commission1 = ($admin_commision / 100) * $final_amount;

                    //  print_r($admin_commission1);die;

                    $admin_commision2 = round($admin_commission1);
                }
            }


            if (!empty($type)) {
                if ($type == 'Percentage') {

                    $price = $final_amount1 + $total_surge;
                    $promo_discount = $promo_amount / 100 * $price;
                } else {
                    $promo_discount = $promo_amount;
                }
            } else {
                $promo_discount = $promo_discount;
            }

            $data_book = array(
                'drop_address' => $drop_address,
                'amount' => $final_amount1 - $promo_discount + $total_surge,
                'paid_amount' => $final_amount1 - $promo_discount + $total_surge,
                'promo_discount' => round($promo_discount),
                'km' => $distance,
                'total_time' => $time1,
                'drop_latitude' => $drop_latitude,
                'drop_longitude' => $drop_longitude,
                'gst_amount' => $final_amount2,
                'time_amount' => $ride_min_amo,
                'surge_amount' => $total_surge,
                'rate_per_km' => $rate_per_km,
                'base_fare' => $data1[0]['base_fare'],
                'created_date' => date("Y-m-d H:i:s"),
                'admin_commision' => $admin_commision2,
            );

            //  $this->db->update("bookingdetails", $data_book);

            $update = $this->dynamic_model->updatedata('bookingdetails', $data_book, $booking_id);



            $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

            $assigned_for = @$booking_details[0]['assigned_for'];

            // $driver_data = $this->dynamic_model->getdatafromtable('driver_details', array("id" => $assigned_for));

            $sql_driver = "Select * from driver_details where id=$assigned_for";
            $query_driver = $this->db->query($sql_driver);
            $driver_data = $query_driver->row();
            $userId = $driver_data->id;
            $user_name = $driver_data->user_name;
            $phone = $driver_data->phone;
            $fcm_ids[0][] = $driver_data->device_id;
            $message = 'Customer update his location';
            $msg = "Hello $user_name ! $message";
            $fcmMsg = array(
                'title' => $msg,
                'body' => $msg,
                'android' => array(
                    'channelId' => 'high_importance_channel',
                ),
            );
            send_notification($fcmMsg, $fcm_ids, $driver_data);

            date_default_timezone_set("Asia/Calcutta");
            $added_notify_date = date("Y-m-d H:i:s");

            $notify_data = array(
                'title' => 'Change Location',
                'message' => $message,
                'driver_id' => $userId,
                'added_notify_date' => $added_notify_date,
            );
            $this->db->insert('notification_message', $notify_data);

            if (empty($update)) {
                $this->response([

                    'status' => true,

                    'message' => 'Update successfully',

                ], REST_Controller::HTTP_OK);
            } else {

                $this->response([

                    'status' => false,

                    'message' => 'Server Error',

                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function start_ride_post()
    {

        $booking_id = $this->post('booking_id');
        $accept_reject = $this->post('accept_reject');
        $driver_id = $this->post('driver_id');
        $otp = $this->post('otp');
        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            // $sql_driver = "SELECT * FROM bookingdetails WHERE `id` = '$booking_id' AND `booking_otp` = '$otp'";
            $sql_driver = "SELECT * FROM bookingdetails WHERE `id` = '$booking_id' AND `start_otp` = '$otp'";
            $query_driver = $this->db->query($sql_driver);
            $booking_data = $query_driver->row();

            $booking_otp = $booking_data->start_otp;


            if ($booking_otp != $otp) {

                $this->response([

                    'status' => false,

                    'message' => 'OTP invalid',

                ], REST_Controller::HTTP_OK);
            } else {

                date_default_timezone_set("Asia/Calcutta");
                $start_time = date('H:i:s');

                // $date_added = (date("Y-m-d H:i:s"));

                $otp = mt_rand(1000, 9999);

                $sql_accept = $this->db->query(
                    "UPDATE bookingdetails SET accept_reject='$accept_reject',assigned_for='$driver_id',start_time='$start_time',start_otp='$otp',otp_status='1' WHERE id = " . $booking_id
                );

                $uploaded_images = [];

                if (!empty($_FILES['ride_start_images']['name'][0])) {
// print_r("FCPATH: " . FCPATH);
// print_r("UPLOAD DIR: " . FCPATH . 'upload/ride_images/');die;
                    $uploads_dir = FCPATH . 'upload/ride_images/';

                    // Validate directory exists and is writable
                    if (!is_dir($uploads_dir)) {
                        if (!@mkdir($uploads_dir, 0777, true)) {
                            error_log("[UPLOAD_ERROR] Failed to create directory: $uploads_dir for booking $booking_id");
                            $uploads_dir = null;
                        }
                    }
                    
                    if (!is_writable($uploads_dir)) {
                        error_log("[UPLOAD_ERROR] Directory is not writable: $uploads_dir for booking $booking_id");
                        $uploads_dir = null;
                    }

                    if ($uploads_dir) {
                        foreach ($_FILES['ride_start_images']['tmp_name'] as $key => $tmp_name) {

                            $filename = $_FILES['ride_start_images']['name'][$key];
                            $ext = pathinfo($filename, PATHINFO_EXTENSION);

                            $new_filename = 'ride_' . $booking_id . '_' . time() . '_' . $key . '.' . $ext;
                            $full_path = $uploads_dir . $new_filename;

                            if (move_uploaded_file($tmp_name, $full_path)) {
                                $uploaded_images[] = 'api/upload/ride_images/' . $new_filename;
                                error_log("[UPLOAD_SUCCESS] Ride start image uploaded: $full_path for booking $booking_id");
                            } else {
                                error_log("[UPLOAD_FAILED] Could not move uploaded file from $tmp_name to $full_path for booking $booking_id");
                            }
                        }
                    }
                } else {
                    error_log("[UPLOAD_WARNING] No ride start images provided for booking $booking_id");
                }

                // Only update database if images were successfully uploaded
                if (!empty($uploaded_images)) {
                    $ride_images_string = implode(',', $uploaded_images);
                    $update_images = $this->db->where('id', $booking_id)
                                ->update('bookingdetails', ['ride_start_images' => $ride_images_string]);
                    error_log("[DB_UPDATE] Updated booking $booking_id with ride start images: $ride_images_string");
                } else {
                    error_log("[UPLOAD_SKIPPED] No images uploaded for booking $booking_id - database not updated");
                }
                

                $sql_driver = "Select * from bookingdetails where id=$booking_id";
                $query_driver = $this->db->query($sql_driver);
                $booking_data = $query_driver->row();

                $user_id = $booking_data->user_id;

                $sql_driver = "Select * from userdetails where id=$user_id";
                $query_driver = $this->db->query($sql_driver);
                $driver_data = $query_driver->row_array();
                $userId = $driver_data['id'];
                $user_name = $driver_data['username'];
                $phone = $driver_data['mobile'];
                $fcm_ids[0][] = $driver_data['device_id'];
                $message = 'Your Ride Is Start';
                $msg = "Hello $user_name ! $message";
                $fcmMsg = array(
                    'title' => $msg,
                    'body' => $msg,

                    // 'android' => array(
                    //     'channelId' => 'high_importance_channel',
                    // ),
                );
                send_notification($fcmMsg, $fcm_ids, $driver_data);
                date_default_timezone_set("Asia/Calcutta");
                $added_notify_date = date("Y-m-d H:i:s");

                $notify_data = array(
                    'title' => 'Start Ride',
                    'message' => $message,
                    'user_id' => $userId,
                    'added_notify_date' => $added_notify_date,
                );
                $this->db->insert('notification_message', $notify_data);

                // print_r($this->db->last_query());die;

                if ($sql_accept) {

                    $this->response([

                        'status' => true,

                        'message' => 'Start Ride Successfully',

                    ], REST_Controller::HTTP_OK);
                } else {

                    $this->response([

                        'status' => false,

                        'message' => 'Already Start Ride',

                    ], REST_Controller::HTTP_OK);
                }
            }
        }
    }

    public function noti_user_list_post()
    {

        $user_id = $this->post('user_id');

        $sql = "SELECT title, message, booking_id, added_notify_date FROM notification_message where FIND_IN_SET($user_id, user_id)   order by id desc";

        $query = $this->db->query($sql);
        $data = $query->result_array();
        if (!empty($data)) {
            $sql_upd = "UPDATE notification_message SET read_unread=1 WHERE user_id='$user_id'";
            $this->db->query($sql_upd);
            $this->response([
                'status' => true,
                'message' => "List Successfully",
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_promo_code_post()
    {
        // $this->db->where('status', 1);
        // $response = $this->db->select('*')->get('promocode')->result_array();

        $vehicle_type = $this->post('vehicle_type');
        $user_id = $this->post('user_id');

        $today_date = date("Y-m-d");
        $this->db->select('*');

        $this->db->from('promocode');

        // $this->db->where('vehicle_type', $vehicle_type);
        // $this->db->where('find_in_set("' . $user_id . '", promocode.user_id) <> 0');
        // $this->db->or_where('find_in_set("all", promocode.user_id) <> 0');
        // $this->db->where("(FIND_IN_SET('$user_id', promocode.user_id) <> 0 OR FIND_IN_SET('all', promocode.user_id) <> 0)", NULL, FALSE);
        $this->db->where('status', 1);

        $this->db->where("promocode.enddate >=", $today_date);
        $data = $this->db->get()->result_array();

        //    print_r($data);die;
        $promo_code = [];
        if (!empty($data)) {
            for ($i = 0; $i < count($data); $i++) {
                $respon = $this->db->select('pc.*,count(o.id) as promo_used_counter ,( SELECT count(user_id) from bookingdetails where   promo_code ="' . $data[$i]['promocode'] . '") 
                as user_promo_usage_counter ')
                    ->join('bookingdetails o', 'o.promo_code=pc.promocode', 'left')
                    ->where(['pc.promocode' => $data[$i]['promocode'], 'pc.status' => '1', ' startdate <= ' => date('Y-m-d'), '  enddate >= ' => date('Y-m-d')])
                    // ->where('find_in_set("' . $user_id . '", pc.user_id) <> 0')
                    // ->where("(FIND_IN_SET('$user_id', pc.user_id) <> 0 OR FIND_IN_SET('all', pc.user_id) <> 0)", NULL, FALSE)
                    ->having('user_promo_usage_counter < pc.no_users')
                    ->get('promocode pc')->row_array();


                if (!empty($respon)) {
                    $promo_code[] = $respon;
                }
            }
            if (!empty($promo_code)) {


                $this->response([
                    'status' => true,
                    'message' => 'Promo code lists',
                    'data' => $promo_code,

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => true,
                    'message' => 'No promo code found',
                    'data' => [],

                ], REST_Controller::HTTP_OK);
            }
        } else {
            $this->response([
                'status' => true,
                'message' => 'No promo code found',
                'data' => [],

            ], REST_Controller::HTTP_OK);
        }




        // if (!empty($data1)) {
        //     $this->response([

        //         'status' => true,

        //         'message' => 'Promo code lists',

        //         'data' => $data1,

        //     ], REST_Controller::HTTP_OK);
        // } else {
        //     $this->response([

        //         'status' => false,

        //         'message' => 'No promo code found',

        //         'data' => [],

        //     ], REST_Controller::HTTP_OK);
        // }

    }

    public function send_notification_new($fcmMsg, $registrationIDs_chunks, $data_book = [])
    {


        $fcmFields = [];
        $registrationIDs[0][] = $registrationIDs_chunks;
        // return send_notification($fcmMsg, $registrationIDs, $fcmMsg);
        $fcmFields = array(
            'registration_ids' => $registrationIDs, // expects an array of ids
            'priority' => 'high',
            'notification' => $fcmMsg,
            'data' => $data_book,
        );
        $server_key = "YOUR_FCM_SERVER_KEY";
        $headers = array(
            'Authorization: key=' . $server_key,
            'Content-Type: application/json',
        );
        send_notification($fcmMsg, $registrationIDs, $data_book);
        return false;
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

    // public function joining_incentive_list_post(){

    //     $type = $this->post('type');

    //     $driver_id = $this->post('driver_id');

    //     // $sql = "SELECT title, message, booking_id, added_notify_date FROM notification_message where FIND_IN_SET($user_id, user_id)  and delete_status=0  order by id desc";

    //     // $query = $this->db->query($sql);
    //     // $data = $query->result_array();

    //     if($type==1)
    //     {
    //         $query1 = $this->db->query("SELECT * FROM  wallet_transaction join driver_details on driver_details.id=wallet_transaction.driver_id where wallet_transaction.incentive_status='1' and wallet_transaction.driver_id=$driver_id");
    //         $data  = $query1->result_array('places');

    //     }
    //     else
    //     {
    //         $query1 = $this->db->query("SELECT * FROM  wallet_transaction
    //         join driver_details on driver_details.id=wallet_transaction.driver_id
    //         left join  car_categories on driver_details.car_type=car_categories.id
    //         where wallet_transaction.incentive_bounus_status='1' and wallet_transaction.driver_id=$driver_id ORDER BY wallet_transaction.date_added DESC");
    //         $data  = $query1->result_array('places');

    //     }

    //     if (!empty($data)) {
    //             $this->response([
    //                 'status' => TRUE,
    //                 'message' => "List Successfully",
    //                 'data' => $data,

    //             ], REST_Controller::HTTP_OK);
    //         } else {
    //             $this->response([
    //                 'status' => False,
    //                 'message' => 'Not found'
    //             ], REST_Controller::HTTP_OK);
    //         }
    // }

    public function joining_incentive_list_post()
    {

        $type = $this->post('type');

        $driver_id = $this->post('driver_id');

        $sql = "Select * from incentive_add where type=$type and FIND_IN_SET('$driver_id',driver_id )";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        for ($i = 0; $i < count($data); $i++) {
            $start_date = $data[$i]['start_date'];
            $id = $data[$i]['id'];
            $trips = $data[$i]['trips'];
            $end_date = $data[$i]['end_date'];
            $sql_ride = "Select count(id) as cou from complete_incentive_ride where DATE(complete_incentive_ride.date_added) between '$start_date' And '$end_date' and driver_id=$driver_id and incentive_id= $id   ";
            $query_cou = $this->db->query($sql_ride);
            $cou = $query_cou->row_array();

            if (!empty($cou)) {
                if ($data[$i]['trips'] == $cou['cou']) {
                    $data[$i]['count'] = $cou['cou'];
                    $data[$i]['complte_sta'] = "complete";
                } else {
                    $data[$i]['count'] = $cou['cou'];
                    $data[$i]['complte_sta'] = "pending";
                }
            } else {
                $data[$i]['count'] = $cou['cou'];
                $data[$i]['complte_sta'] = "pending";
            }

            $sql = "Select sum(balance) as balance from wallet_transaction where (incentive_status=1   )and driver_id=$driver_id";
            $query = $this->db->query($sql);
            $data1 = $query->result_array();
            $Total_earning_bouns = "0";
            if (empty($data1)) {
                $Total_earning_bouns = "0";
            } else {

                if ($data1[0]['balance'] != null) {

                    $Total_earning_bouns = $data1[0]['balance'];
                }
            }

            $sql_joi = "Select sum(balance) as balance from wallet_transaction where ( incentive_bounus_status=1 )and driver_id=$driver_id";
            $query_joi = $this->db->query($sql_joi);
            $data_joi = $query_joi->result_array();
            $Total_joi_bouns = "0";
            if (empty($data_joi)) {
                $Total_joi_bouns = "0";
            } else {

                $Total_joi_bouns = @$data_joi[0]['balance'];
            }
        }

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => 'Get Incentive detail',
                'Total_earning_bouns' => $Total_earning_bouns,
                'Total_joi_bouns' => $Total_joi_bouns,
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function getrental_taxi_get()
    {
        // $this->db->where('status', 1);
        // $response = $this->db->select('*')->get('promocode')->result_array();

        $query1 = $this->db->query("SELECT *,houly_setup.id as cab_id ,car_model.car_model as car_name FROM houly_setup left join car_model on houly_setup.cartype=car_model.id");
        $response = $query1->result_array('driver_details');

        if (!empty($response)) {
            $this->response([

                'status' => true,

                'message' => 'Rental List',

                'data' => $response,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                'status' => false,

                'message' => 'Not found',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        }
    }

    public function rental_booking_trip_post()
    {

        // $paymenttype = $this->post('paymenttype');

        $username = $this->post('username');

        $pickup_address = $this->post('pickup_address');
        $user_id = $this->post('user_id');
        $latitude = $this->post('latitude');
        $longitude = $this->post('longitude');
        $amount = $this->post('amount');
        $paid_amount = $this->post('paid_amount');
        // $gst_amount = $this->post('gst_amount');
        // $surge_amount = $this->post('surge_amount');
        // $paymenttype = $this->post('paymenttype');
        $taxi_id = $this->post('taxi_id');
        $taxi_type = $this->post('taxi_type');
        // $hours = $this->post('hours');


        $start_time = $this->post('start_time');
        $pickup_date = $this->post('pickup_date');
        $end_time = $this->post('end_time');
        $cancel_charge = $this->post('cancel_charge');

        // $promo_discount = (isset($_POST['promo_discount']) && $_POST['promo_discount'] != 0 && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : 0;
        $promo_code = (isset($_POST['promo_code']) && !empty($_POST['promo_code'])) ? $_POST['promo_code'] : "";
        $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : "";
        $extra_km_charge = (isset($_POST['extra_km_charge']) && !empty($_POST['extra_km_charge'])) ? $_POST['extra_km_charge'] : "";

        $extra_time_charge = (isset($_POST['extra_time_charge']) && !empty($_POST['extra_time_charge'])) ? $_POST['extra_time_charge'] : "";

        // if (empty($paymenttype)) {

        //     $this->response([

        //         'status' => false,

        //         'message' => 'Payment Type Required',

        //     ], REST_Controller::HTTP_OK);
        // } else {

        $paymenttype = $this->post('paymenttype');
        $username = $this->post('username');
        $pickup_address = $this->post('pickup_address');
        $user_id = $this->post('user_id');
        $longitude = $this->post('longitude');
        $latitude = $this->post('latitude');
        $amount = $this->post('amount');
        $paid_amount = $this->post('paid_amount');
        // $gst_amount = $this->post('gst_amount');
        // $surge_amount = $this->post('surge_amount');

        $cancel_charge = $this->post('cancel_charge');
        $taxi_id = $this->post('taxi_id');
        $hours = $this->post('hours');
        $start_time = $this->post('start_time');
        $end_time = $this->post('end_time');
        $admin_commision = $this->post('admin_commission');

        $distance = $this->post('distance');

        $delivery_type = $this->post('delivery_type');

        $promo_discount = (isset($_POST['promo_discount']) && $_POST['promo_discount'] != 0 && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : 0;

        $result = $this->db->query('SELECT uneaque_id FROM `bookingdetails` order by id desc')->result_array();
        // print_r($result);die;

        if (empty($result[0]['uneaque_id'])) {
            $unique_id = '001';
        } else {
            //print_r($result);die;

            $unique_id = $result[0]['uneaque_id'] + 1;
            //   print_r($unique_id);die;
        }

        //  print_r($new);die;

        // print_r($unique_id);die;
        $sql = "Select commision from settings where 1";
        $query = $this->db->query($sql);
        $comm = $query->row_array();

        if ($admin_commision != 0) {
            $admin_commision = $admin_commision;

            $final_amount = round($paid_amount);

            $admin_commission1 = ($admin_commision / 100) * $final_amount;

            $admin_commission = round($admin_commission1);
        }


        date_default_timezone_set("Asia/Calcutta");

        $created_date = date("Y-m-d");

        $booking_time = date("H:i");

        $otp = mt_rand(1000, 9999);

        $data_book = array(
            'user_id' => $user_id,
            'username' => $username,
            'pickup_address' => $pickup_address,
            'amount' => $amount,
            'paid_amount' => $paid_amount,
            // 'transaction' => $paymenttype,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'booking_type' => "Rental Booking",
            'pickup_date' => $pickup_date,
            'taxi_type' => $taxi_type,

            'status' => "Pending",
            // 'gst_amount' => $gst_amount,
            // 'surge_amount' => $surge_amount,
            'hours' => $hours,
            'km' => $distance,
            'start_time' => $start_time,
            'end_time' => $end_time,
            'cancel_charge' => $cancel_charge,
            'taxi_id' => $taxi_id,
            'promo_discount' => @$promo_discount,
            'created_date' => $created_date,
            'uneaque_id' => $unique_id,
            'booking_time' => $booking_time,
            'admin_commision' => $admin_commission,
            "promo_code" => $promo_code,
            "promo_discount" => $promo_discount,
            "booking_otp" => $otp,
            "extra_time_charge" => $extra_time_charge,
            "extra_km_charge" => $extra_km_charge,
            "delivery_type" => $delivery_type,

        );
        if ($paymenttype == 'Wallet') {

            $sql = "SELECT *
                         FROM `userdetails` where id= $user_id ";
            $query = $this->db->query($sql);
            $user_data = $query->row_array();

            $wallet = $user_data['wallet_amount'] - $paid_amount;

            $data = array(
                'wallet_amount' => $wallet,
            );

            $this->db->where('id', $user_id);
            $this->db->update('userdetails', $data);

            $this->db->insert("bookingdetails", $data_book);
            //      print_r($this->db->last_query());die;

            $last_id = $this->db->insert_id();


            $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $last_id));

            $uneaque_id = $booking_details[0]['uneaque_id'];

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');
            $userData_reffer = array(
                'user_id' => $user_id,
                'booking_id' => $booking_details[0]['uneaque_id'],
                'amount' => $paid_amount,
                'transaction_id' => 'Booking Done Trip-id-' . $uneaque_id . '',
                'sign' => 'debit',
                'created_at' => $date,
            );

            $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);
        } else {

            $this->db->insert("bookingdetails", $data_book);

            $last_id = $this->db->insert_id();
        }

        $sql = "SELECT * FROM `settings`";
        $query = $this->db->query($sql);
        $setting = $query->row_array();
        $wallet_amount = $setting['wallet_amount'];

        $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
        FROM `driver_details` `u`WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`reject`=0 and  `u`.`car_type`=$delivery_type and `u`.wallet_amount >=$wallet_amount
        HAVING `distance` <= '5'
        ORDER BY `u`.`id` DESC";
        $query = $this->db->query($sql);
        $user_Data = $query->result_array();

        //print_r($this->db->last_query());die;

        $data_book = array(
            'Booking_id' => $last_id,
            'user_id' => $user_id,
            'username' => $username,
            'pickup_address' => $pickup_address,

            'amount' => $amount,
            'paid_amount' => $paid_amount,
            'transaction' => $paymenttype,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'actionButtons' => array(
                'key' => 'REPLY',
                'label' => 'Reply',
                'autoCancel' => 'true',
                'buttonType' => 'InputField',
            ),
        );

        foreach ($user_Data as $user_val) {

            $fcm_ids[0][] = $user_val['device_id'];

            $name = $user_val['name'];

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
            date_default_timezone_set("Asia/Calcutta");
            $added_notify_date = date("Y-m-d H:i:s");

            $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $last_id, 'added_notify_date' => $added_notify_date);

            $this->db->insert("notification_message", $noti);
            send_notification($fcmMsg, $fcm_ids, $data_book);

            unset($fcm_ids);
        }

        if (!empty($last_id)) {
            $this->response([

                'status' => true,

                'message' => 'Ride Booking successfully',

                'booking_id' => $unique_id,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Server Error',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function rental_Bookint_by_user_id_post()
    {
        // $this->db->where('status', 1);
        // $response = $this->db->select('*')->get('promocode')->result_array();

        $user_id = $this->post('user_id');
        $type = $this->post('type');

        if ($type == '1') {

            $sql = "Select bookingdetails.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where  bookingdetails.accept_reject !='0' and    bookingdetails.accept_reject !='3'  and  bookingdetails.accept_reject !='4'  and  bookingdetails.booking_type = 'Rental Booking' and  bookingdetails.user_id=$user_id    order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        } else {

            $sql = "Select bookingdetails.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where    bookingdetails.accept_reject='$type'  and  bookingdetails.user_id=$user_id   and  bookingdetails.booking_type = 'Rental Booking' order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();

            // $sql = "Select bookingdetails.*,driver_details.user_image as driver_image,bookingdetails.latitude as  book_latitude,bookingdetails.longitude as  book_longitude,userdetails.user_image as user_image1 ,bookingdetails.id as booking_id,userdetails.*,driver_details.*   from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id  join driver_details on driver_details.id =bookingdetails.assigned_for where   bookingdetails.accept_reject='$type' and  bookingdetails.user_id=$user_id   and  booking_type = 'Rental Booking' order by bookingdetails.id desc";
            // $query = $this->db->query($sql);
            // $data = $query->result_array();

        }

        if (!empty($data)) {
            $this->response([

                'status' => true,

                'message' => 'Rental List',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                'status' => false,

                'message' => 'Not found',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        }
    }

    public function rental_Bookint_by_driver_id_post()
    {
        // $this->db->where('status', 1);
        // $response = $this->db->select('*')->get('promocode')->result_array();

        $driver_id = $this->post('driver_id');
        $type = $this->post('type');

        if ($type == '1') {
            $sql = "   Select bookingdetails.* ,userdetails.user_image as user_image1,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where  bookingdetails.accept_reject='1' and   bookingdetails.assigned_for=$driver_id   and  bookingdetails.booking_type = 'Rental Booking' or bookingdetails.accept_reject='6' and   bookingdetails.assigned_for=$driver_id   and  bookingdetails.booking_type = 'Rental Booking' order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        } else {
            $sql = "   Select bookingdetails.* ,userdetails.user_image as user_image1,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where  bookingdetails.accept_reject='3' and   bookingdetails.assigned_for=$driver_id   and  bookingdetails.booking_type = 'Rental Booking'  order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        }

        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['created_date'] = $data[$i]['created_date'] . ' ' . $data[$i]['booking_time'];
        }
        if (!empty($data)) {
            $this->response([

                'status' => true,

                'message' => 'Rental List',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                'status' => false,

                'message' => 'Not found',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        }
    }

    public function intercity_booking_post1()
    {

        // $paymenttype = $this->post('paymenttype');

        $username = $this->post('username');

        $pickup_address = $this->post('pickup_address');
        $user_id = $this->post('user_id');
        $latitude = $this->post('latitude');
        $longitude = $this->post('longitude');
        $amount = $this->post('amount');
        $paid_amount = $this->post('paid_amount');
        $gst_amount = $this->post('gst_amount');
        $surge_amount = $this->post('surge_amount');
        $paymenttype = $this->post('paymenttype');
        $taxi_id = $this->post('taxi_id');
        $hours = $this->post('hours');

        $start_time = $this->post('start_time');
        $end_time = $this->post('end_time');
        $cancel_charge = $this->post('cancel_charge');

        //   $promo_discount = $this->post('promo_discount');
        $promo_code = (isset($_POST['promo_code']) && !empty($_POST['promo_code'])) ? $_POST['promo_code'] : "";
        $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : "";

        if (empty($paymenttype)) {

            $this->response([

                'status' => false,

                'message' => 'Payment Type Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $paymenttype = $this->post('paymenttype');
            $username = $this->post('username');
            $pickup_address = $this->post('pickup_address');
            $user_id = $this->post('user_id');
            $longitude = $this->post('longitude');
            $latitude = $this->post('latitude');
            $amount = $this->post('amount');
            $paid_amount = $this->post('paid_amount');
            $gst_amount = $this->post('gst_amount');
            $surge_amount = $this->post('surge_amount');

            $cancel_charge = $this->post('cancel_charge');
            $taxi_id = $this->post('taxi_id');
            $hours = $this->post('hours');
            $start_time = $this->post('start_time');
            $end_time = $this->post('end_time');
            $promo_discount = $this->post('promo_discount');

            $delivery_type = $this->post('delivery_type');

            $result = $this->db->query('SELECT uneaque_id FROM `bookingdetails` order by id desc')->result_array();
            // print_r($result);die;

            if (empty($result[0]['uneaque_id'])) {
                $unique_id = '001';
            } else {
                //print_r($result);die;

                $unique_id = $result[0]['uneaque_id'] + 1;
                //   print_r($unique_id);die;
            }

            //  print_r($new);die;

            // print_r($unique_id);die;

            $sql = "Select commision from settings where 1";
            $query = $this->db->query($sql);
            $comm = $query->row_array();
            $admin_commision = 0;
            if (!empty($comm)) {
                if ($comm['commision'] != 0) {
                    $admin_commision = $comm['commision'];

                    $final_amount = round($paid_amount);

                    $admin_commission1 = ($admin_commision / 100) * $final_amount;

                    $admin_commission = round($admin_commission1);
                }
            }

            $data_book = array(
                'user_id' => $user_id,
                'username' => $username,
                'pickup_address' => $pickup_address,
                'amount' => $amount,
                'paid_amount' => $paid_amount,
                'transaction' => $paymenttype,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'booking_type' => "Intercity",
                'status' => "Pending",
                'gst_amount' => $gst_amount,
                'surge_amount' => $surge_amount,
                'hours' => $hours,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'cancel_charge' => $cancel_charge,
                'taxi_id' => $taxi_id,
                'promo_discount' => @$promo_discount,

                'uneaque_id' => $unique_id,
                'admin_commision' => $admin_commission,
                'promo_code' => $promo_code,
                'promo_discount' => $promo_discount,

            );
            if ($paymenttype == 'Wallet') {

                $sql = "SELECT *
                         FROM `userdetails` where id= $user_id ";
                $query = $this->db->query($sql);
                $user_data = $query->row_array();

                $wallet = $user_data['wallet_amount'] - $paid_amount;

                $data = array(
                    'wallet_amount' => $wallet,
                );

                $this->db->where('id', $user_id);
                $this->db->update('userdetails', $data);

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();

                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $userData_reffer = array(
                    'user_id' => $user_id,
                    // 'booking_id' => $booking_details[0]['uneaque_id'],

                    'amount' => $paid_amount,
                    'transaction_id' => 'Booking Done ' . $last_id . '',
                    'sign' => 'debit',
                    'created_at' => $date,
                );

                $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);
            } else {

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();
            }

            $sql = "SELECT * FROM `settings`";
            $query = $this->db->query($sql);
            $setting = $query->row_array();
            $wallet_amount = $setting['wallet_amount'];

            $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
            FROM `driver_details` `u`WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`=$delivery_type and `u`.wallet_amount >=$wallet_amount
            HAVING `distance` <= '5'
            ORDER BY `u`.`id` DESC";
            $query = $this->db->query($sql);
            $user_Data = $query->result_array();

            $data_book = array(
                'Booking_id' => $last_id,
                'user_id' => $user_id,
                'username' => $username,
                'pickup_address' => $pickup_address,
                'amount' => $amount,
                'paid_amount' => $paid_amount,
                'transaction' => $paymenttype,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'actionButtons' => array(
                    'key' => 'REPLY',
                    'label' => 'Reply',
                    'autoCancel' => 'true',
                    'buttonType' => 'InputField',
                ),
            );

            foreach ($user_Data as $user_val) {

                $fcm_ids[0][] = $user_val['device_id'];

                $name = $user_val['name'];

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
                date_default_timezone_set("Asia/Calcutta");
                $added_notify_date = date("Y-m-d H:i:s");

                $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $last_id, "added_notify_date" => $added_notify_date);
                $this->db->insert("notification_message", $noti);
                send_notification($fcmMsg, $fcm_ids, $data_book);
                unset($fcm_ids);
            }
        }

        if (!empty($last_id)) {
            $this->response([

                'status' => true,

                'message' => 'Ride Booking successfully',

                'booking_id' => $unique_id,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Server Error',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function intercity_booking_post()
    {

        //echo "hi";die;
        $paymenttype = $this->post('paymenttype');

        $username = $this->post('username');

        $pickup_address = $this->post('pickup_address');

        $drop_address = $this->post('drop_address');
        $taxi_type = $this->post('taxi_type');
        $distance = $this->post('distance');
        $amount = $this->post('amount');
        $paid_amount = $this->post('paid_amount');
        $transaction = $this->post('transaction');
        $km = $this->post('km');
        $user_id = $this->post('user_id');
        $latitude = $this->post('latitude');
        $longitude = $this->post('longitude');
        $drop_latitude = $this->post('drop_latitude');
        $drop_longitude = $this->post('drop_longitude');
        $drop_longitude = $this->post('drop_longitude');
        $pickup_date = $this->post('pickup_date');
        $pickup_time = $this->post('pickup_time');
        $base_fare = $this->post('base_fare');
        $time_amount = $this->post('time_amount');
        $rate_per_km = $this->post('rate_per_km');
        $total_time = $this->post('total_time');
        $cancel_charge = $this->post('cancel_charge');
        $gst_amount = $this->post('gst_amount');
        $taxi_id = $this->post('taxi_id');
        $sharing_type = $this->post('sharing_type');

        $pickup_city = $this->post('pickup_city');
        $drop_city = $this->post('drop_city');
        $delivery_type = $this->post('delivery_type');

        $admin_commision = $this->post('admin_commission');

        // $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : "";

        $promo_code = (isset($_POST['promo_code']) && !empty($_POST['promo_code'])) ? $_POST['promo_code'] : "";
        $tax_percentage = (isset($_POST['tax_percentage']) && !empty($_POST['tax_percentage'])) ? $_POST['tax_percentage'] : "0";
        $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : "";

        //        print_r($tax_percentage);die;
        if (empty($paymenttype)) {

            $this->response([

                'status' => false,

                'message' => 'Payment Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($username)) {

            $this->response([

                'status' => false,

                'message' => 'User Name Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($user_id)) {

            $this->response([

                'status' => false,

                'message' => 'User Id Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($pickup_address)) {

            $this->response([

                'status' => false,

                'message' => 'Pick Up  Address Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($drop_address)) {

            $this->response([

                'status' => false,

                'message' => 'Drop  Address Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($taxi_type)) {

            $this->response([

                'status' => false,

                'message' => 'Vehical Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($distance)) {

            $this->response([

                'status' => false,

                'message' => 'Distance Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($amount)) {

            $this->response([

                'status' => false,

                'message' => 'Amount Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($paid_amount)) {

            $this->response([

                'status' => false,

                'message' => 'Paid Amount Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($transaction)) {

            $this->response([

                'status' => false,

                'message' => 'Transaction Type Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($km)) {

            $this->response([

                'status' => false,

                'message' => 'Kilo Meter Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($latitude)) {

            $this->response([

                'status' => false,

                'message' => 'Pick up  latitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($longitude)) {

            $this->response([

                'status' => false,

                'message' => 'Pick up longitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($drop_latitude)) {

            $this->response([

                'status' => false,

                'message' => 'Drop latitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($longitude)) {

            $this->response([

                'status' => false,

                'message' => 'drop longitude Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($pickup_time)) {

            $this->response([

                'status' => false,

                'message' => 'Pick Up Time Required',

            ], REST_Controller::HTTP_OK);
        } else if (empty($pickup_date)) {

            $this->response([

                'status' => false,

                'message' => 'Pick Up Date Required',

            ], REST_Controller::HTTP_OK);
        } else {

            // $unique= mt_rand(1111,9999);

            // $unique_id='#'.$unique;

            $result = $this->db->query('SELECT uneaque_id FROM `bookingdetails` order by id desc')->result_array();
            // print_r($result);die;

            if (empty($result[0]['uneaque_id'])) {
                $unique_id = '001';
            } else {
                //print_r($result);die;

                $unique_id = $result[0]['uneaque_id'] + 1;
                //   print_r($unique_id);die;
            }

            $sql = "Select commision from settings where 1";
            $query = $this->db->query($sql);
            $comm = $query->row_array();

            if ($admin_commision != 0) {
                $admin_commision = $admin_commision;

                $final_amount = round($paid_amount + $promo_discount);

                $admin_commission1 = ($admin_commision / 100) * $final_amount;

                $admin_commision = round($admin_commission1);
            }

            date_default_timezone_set("Asia/Calcutta");

            $created_date = date("Y-m-d");

            $booking_time = date("H:i");

            $otp = mt_rand(1000, 9999);

            $data_book = array(

                'user_id' => $user_id,
                'username' => $username,
                'pickup_address' => $pickup_address,
                'drop_address' => $drop_address,
                'taxi_type' => $taxi_type,
                'amount' => $amount,
                'paid_amount' => $paid_amount,
                'transaction' => $paymenttype,
                'km' => $km,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'drop_latitude' => $drop_latitude,
                'drop_longitude' => $drop_longitude,
                'pickup_time' => $pickup_time,
                'pickup_date' => $pickup_date,
                'total_time' => $total_time,
                'booking_type' => "Intercity",
                'status' => "Pending",
                'gst_amount' => $gst_amount,
                'rate_per_km' => $rate_per_km,
                'base_fare' => $base_fare,
                'cancel_charge' => $cancel_charge,
                'shareing_type' => $sharing_type,

                'promo_discount' => @$promo_discount,
                'promo_code' => $promo_code,

                'time_amount' => $time_amount,
                'taxi_id' => $taxi_id,
                'created_date' => $created_date,
                'booking_time' => $booking_time,
                'booking_otp' => $otp,
                'initial_amount' => $paid_amount - $gst_amount + $promo_discount,

                'uneaque_id' => $unique_id,
                'admin_commision' => $admin_commision,
                'pickup_city' => $pickup_city,
                'drop_city' => $drop_city,
                "delivery_type" => $delivery_type,
                "tax_percentage" => $tax_percentage,
                'admin_percentage' => $this->post('admin_commission')
            );
            if ($paymenttype == 'Wallet') {

                $sql = "SELECT *
                         FROM `userdetails` where id= $user_id ";
                $query = $this->db->query($sql);
                $user_data = $query->row_array();

                $wallet = $user_data['wallet_amount'] - $paid_amount + $promo_discount;

                $data = array(
                    'wallet_amount' => $wallet,
                );

                $this->db->where('id', $user_id);
                $this->db->update('userdetails', $data);

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();

                $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $last_id));

                $uneaque_id = $booking_details[0]['uneaque_id'];
                $otp = mt_rand(1000, 9999);

                $user_data = array(
                    'user_id' => $user_id,
                    'tax' => $gst_amount,
                    'promo_discount' => $promo_discount,
                    'total_amount' => $paid_amount,
                    'booking_id' => $last_id,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'pickup_address' => $pickup_address,
                    'drop_address' => $drop_address,
                    'drop_latitude' => $drop_latitude,
                    'otp',
                    $otp,
                    'drop_longitude' => $drop_longitude
                );
                $this->db->insert("sharing_rides", $user_data);


                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');
                $userData_reffer = array(
                    'user_id' => $user_id,
                    'amount' => $paid_amount,
                    'transaction_id' => 'Booking Done Trip-id- ' . $uneaque_id . '',
                    'created_at' => $date,
                );

                $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);
            } else {

                $this->db->insert("bookingdetails", $data_book);

                $last_id = $this->db->insert_id();



                $otp = mt_rand(1000, 9999);

                $user_data = array(
                    'user_id' => $user_id,
                    'tax' => $gst_amount,
                    'promo_discount' => $promo_discount,
                    'total_amount' => $paid_amount,
                    'booking_id' => $last_id,
                    'latitude' => $latitude,
                    'otp' => $otp,
                    'ride_status' => '1',
                    'longitude' => $longitude,
                    'pickup_address' => $pickup_address,
                    'drop_address' => $drop_address,
                    'drop_latitude' => $drop_latitude,
                    'drop_longitude' => $drop_longitude,
                    'ride_status' => '0'
                );
                $this->db->insert("sharing_rides", $user_data);
            }

            if (!empty($last_id)) {
                $sql = "SELECT * FROM `settings`";
                $query = $this->db->query($sql);
                $setting = $query->row_array();
                $wallet_amount = $setting['wallet_amount'];

                $sql = "SELECT *
                FROM `driver_details` `u`WHERE `u`.`is_active` = 1 and   `u`.`reject`=0 and `u`.`online_ofline`=1  and  `u`.`car_type`=$delivery_type and `u`.wallet_amount >$wallet_amount
                ORDER BY `u`.`id` DESC";
                $query = $this->db->query($sql);
                $user_Data = $query->result_array();

                $data_book = array(
                    'Booking_id' => $last_id,
                    'user_id' => $user_id,
                    'username' => $username,
                    'pickup_address' => $pickup_address,
                    'drop_address' => $drop_address,
                    'taxi_type' => $taxi_type,
                    'amount' => $amount,
                    'paid_amount' => $paid_amount,
                    'transaction' => $paymenttype,
                    'km' => $km,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'drop_latitude' => $drop_latitude,
                    'drop_longitude' => $drop_longitude,
                    'pickup_time' => $pickup_time,
                    'pickup_date' => $pickup_date,
                    'rate_per_km' => $rate_per_km,
                    'base_fare' => $base_fare,
                    'time_amount' => $time_amount,
                    'booking_type' => "Shedual",
                    'status' => "Pending",
                    'actionButtons' => array(
                        'key' => 'REPLY',
                        'label' => 'Reply',
                        'autoCancel' => 'true',
                        'buttonType' => 'InputField',
                    ),
                );

                foreach ($user_Data as $user_val) {

                    $fcm_ids[0][] = $user_val['device_id'];

                    $name = $user_val['name'];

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

                    date_default_timezone_set("Asia/Calcutta");
                    $added_notify_date = date("Y-m-d H:i:s");

                    $noti = array("title" => $title, "message" => $msg, "booking_id" => $last_id, "driver_id" => $user_val['id'], "added_notify_date" => $added_notify_date);
                    $this->db->insert("notification_message", $noti);

                    // print_r($data_book);
                    send_notification($fcmMsg, $fcm_ids, $data_book);
                    unset($fcm_ids);
                }

                $this->response([

                    'status' => true,

                    'message' => 'Ride Booking successfully',

                ], REST_Controller::HTTP_OK);
            } else {

                $this->response([

                    'status' => false,

                    'message' => 'Server Error',

                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function apply_promo_code_post()
    {
        // $this->db->where('status', 1);
        // $response = $this->db->select('*')->get('promocode')->result_array();

        $promo_code = $this->post('promo_code');
        $user_id = $this->post('user_id');
        $final_total = $this->post('final_total');
        $promo_code = $this->db->select('*')
            ->where(['pc.promocode' => $promo_code, '  enddate >= ' => date('Y-m-d')])
            ->get('promocode pc')->result_array();

        $min_order_amount = $promo_code[0]['min_order_amount'];

        $amount = $promo_code[0]['amount'];

        $max_order_amount = $promo_code[0]['max_order_amount'];

        if ($min_order_amount > $final_total) {
            $this->response([

                'status' => false,

                'message' => 'Not Apply Promo Code Because Min Order Amount ' . $min_order_amount . '',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        } elseif ($amount > $final_total) {
            $this->response([

                'status' => false,

                'message' => 'Not Apply Promo Code Because  Order Amount ' . $amount . '',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        } else {

            if ($promo_code[0]['type'] == 'Percentage') {

                if ($max_order_amount < $final_total) {
                    $this->response([

                        'status' => false,

                        'message' => 'Not Apply Promo Code Because Max Order Amount ' . $max_order_amount . '',

                    ], REST_Controller::HTTP_OK);
                } else {

                    $promo_code_discount = floatval($final_total * $promo_code[0]['amount'] / 100);
                }
            } else {
                $promo_code_discount = $promo_code[0]['amount'];
            }

            $total = floatval($final_total) - @$promo_code_discount;

            if (!empty($promo_code_discount)) {
                $this->response([

                    'status' => true,

                    'message' => 'Promo code lists',

                    'final_total' => $total,
                    'Discount' => @$promo_code_discount,

                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([

                    'status' => false,

                    'message' => 'No promo code found your Promo Code Max Amount Is ' . $max_order_amount . '',

                    'data' => [],

                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function validate_promo_code5_post()
    {

        $promo_code1 = $this->post('promo_code');
        $user_id = $this->post('user_id');
        $final_total = $this->post('final_total');

        if (isset($promo_code1) && !empty($promo_code1)) {
            $t = &get_instance();


            // $promo_code = $t->db->select('pc.*,count(o.id) as promo_used_counter ,( SELECT count(user_id) from bookingdetails where user_id =' . $user_id . ' and promo_code ="' .$promo_code1 . '") as user_promo_usage_counter ')
            //     ->join('bookingdetails o', 'o.promo_code=pc.promocode', 'left')
            //     ->where(['o.accept_reject' => '3', 'pc.promocode' => $promo_code1, 'pc.status' => '1', ' startdate <= ' => date('Y-m-d'), '  enddate >= ' => date('Y-m-d')])
            //     ->where('find_in_set("' . $user_id . '", pc.user_id) <> 0')
            //     ->get('promocode pc')->result_array();

            //Fetch Promo Code Details
            $promo_code = $t->db->select('pc.*,count(o.id) as promo_used_counter ,( SELECT count(user_id) from bookingdetails where user_id =' . $user_id . ' and promo_code ="' . $promo_code1 . '") as user_promo_usage_counter ')
                ->join('bookingdetails o', 'o.promo_code=pc.promocode', 'left')
                ->where(['pc.promocode' => $promo_code1, 'pc.status' => '1', ' startdate <= ' => date('Y-m-d'), '  enddate >= ' => date('Y-m-d')])->where('total_coupon >', 0)
                // ->where('find_in_set("' . $user_id . '", pc.user_id) <> 0')
                ->get('promocode pc')->result_array();
            if (!empty($promo_code[0]['id'])) {
                if ($final_total >= intval($promo_code[0]['min_order_amount'])) {

                    if (($promo_code[0]['user_promo_usage_counter'] < $promo_code[0]['limit'])) {
                        if (intval($promo_code[0]['user_promo_usage_counter']) <= intval($promo_code[0]['limit'])) {

                            $response['error'] = false;
                            $response['message'] = 'The promo code is valid';

                            if ($promo_code[0]['type'] == 'Percentage') {

                                $promo_code_discount = $final_total * $promo_code[0]['amount'] / 100;
                            } else {
                                $promo_code_discount = $promo_code[0]['amount'];
                            }


                            // if ($promo_code_discount <= $promo_code[0]['max_discount_amount']) {
                            //     $total = floatval($final_total) - $promo_code_discount;
                            // } else {
                            //     $total = floatval($final_total) - $promo_code[0]['max_discount_amount'];
                            //     $promo_code_discount = $promo_code[0]['max_discount_amount'];
                            // }
                            $promo_code[0]['final_total'] = strval(floatval($final_total));
                            $promo_code[0]['final_discount'] = strval(floatval($promo_code_discount));
                            $response['data'] = $promo_code;

                            $this->response([
                                'status' => true,
                                'message' => 'Promo Code Applied',
                                'data' => $promo_code,

                            ], REST_Controller::HTTP_OK);
                        } else {

                            $response['error'] = true;
                            $response['message'] = 'This promo code cannot be redeemed as it exceeds the usage limit';
                            $response['data']['final_total'] = strval(floatval($final_total));
                            $this->response([
                                'status' => true,
                                'message' => 'This promo code cannot be redeemed as it exceeds the usage limit',
                                'final_total' => strval(floatval($final_total)),

                            ], REST_Controller::HTTP_OK);
                        }
                    } else if ($promo_code[0]['user_promo_usage_counter'] <= 0) {
                        if (intval($promo_code[0]['user_promo_usage_counter']) <= intval($promo_code[0]['no_users'])) {

                            $response['error'] = false;
                            $response['message'] = 'The promo code is valid';

                            if ($promo_code[0]['type'] == 'Percentage') {
                                $promo_code_discount = floatval($final_total * $promo_code[0]['discount'] / 100);
                            } else {
                                $promo_code_discount = floatval($final_total - $promo_code[0]['discount']);
                            }
                            // if ($promo_code_discount <= $promo_code[0]['max_discount_amount']) {
                            //     $total = floatval($final_total) - $promo_code_discount;
                            // } else {
                            //     $total = floatval($final_total) - $promo_code[0]['max_discount_amount'];
                            //     $promo_code_discount = $promo_code[0]['max_discount_amount'];
                            // }
                            $promo_code[0]['final_total'] = strval(floatval($final_total));
                            $promo_code[0]['final_discount'] = strval(floatval($promo_code_discount));
                            $response['data'] = $promo_code;

                            $this->response([
                                'status' => true,
                                'message' => 'This promo code cannot be redeemed as it exceeds the usage limit',
                                'data' => $promo_code,

                            ], REST_Controller::HTTP_OK);
                        } else {

                            $response['error'] = true;
                            $response['message'] = 'This promo code cannot be redeemed as it exceeds the usage limit';
                            $response['data']['final_total'] = strval(floatval($final_total));
                            //                            return $response;
                            $this->response([
                                'status' => true,
                                'message' => 'This promo code cannot be redeemed as it exceeds the usage limit',
                                'data' => strval(floatval($final_total)),

                            ], REST_Controller::HTTP_OK);
                        }
                    } else {
                        $response['error'] = true;
                        $response['message'] = 'The promo has already been redeemed. cannot be reused';
                        $response['data']['final_total'] = strval(floatval($final_total));
                        // return $response;
                        $this->response([
                            'status' => true,
                            'message' => 'This promo code cannot be redeemed as it exceeds the usage limit',
                            'data' => strval(floatval($final_total)),

                        ], REST_Controller::HTTP_OK);
                    }
                } else {

                    $response['error'] = true;
                    $response['message'] = 'This promo code is applicable only for amount greater than or equal to ' . intval($promo_code[0]['minimum_order_amount']);
                    $response['data']['final_total'] = strval(floatval($final_total));
                    //  return $response;
                    $this->response([
                        'status' => true,
                        'message' => 'This promo code is applicable only for amount greater than or equal to ' . intval($promo_code[0]['minimum_order_amount']),
                        'data' => strval(floatval($final_total))
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                $response['error'] = true;
                $response['message'] = 'The promo code is not available or expired';
                $response['data']['final_total'] = strval(floatval($final_total));
                // return $response;
                $this->response([
                    'status' => true,
                    'message' => 'This promo code cannot be redeemed as it exceeds the usage limit',
                    'data' => strval(floatval($final_total)),

                ], REST_Controller::HTTP_OK);
            }
        }
    }

    public function get_user_review_post()
    {

        $user_id = $this->post('user_id');
        // $booking_id = $this->post('booking_id');

        $sql = "Select driver_review.*,driver_details.user_name as username,driver_details.user_image from driver_review inner join driver_details on driver_review.driver_id=driver_details.id where driver_review.user_id=$user_id  order by driver_review.id desc ";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        if (!empty($data)) {
            $url = base_url('upload/customer_profiles/');
            $this->response([
                'status' => true,
                'message' => 'Get Review detail',
                'data' => $data,
                'image_path' => $url,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function joining_bonus_user_get()
    {

        $sql = "Select * from joining_bonus_user ";
        $query = $this->db->query($sql);
        $data = $query->row();

        if (!empty($data)) {

            $this->response([
                'status' => true,
                'message' => 'Get Joining Bonus',
                'data' => $data,
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }

    // public function complete_rental_ride_post()
    // {

    //     // $paymenttype = $this->post('paymenttype');

    //     $username = $this->post('username');

    //     $pickup_address = $this->post('pickup_address');
    //     $user_id = $this->post('user_id');
    //     $latitude = $this->post('latitude');
    //     $longitude = $this->post('longitude');
    //     $amount = $this->post('amount');
    //     $paid_amount = $this->post('paid_amount');
    //     $gst_amount = $this->post('gst_amount');
    //     $surge_amount = $this->post('surge_amount');
    //     $paymenttype = $this->post('paymenttype');
    //     $taxi_id = $this->post('taxi_id');
    //     $hours = $this->post('hours');

    //     $start_time = $this->post('start_time');
    //     $end_time = $this->post('end_time');
    //     $cancel_charge = $this->post('cancel_charge');

    //    // $promo_discount = (isset($_POST['promo_discount']) && $_POST['promo_discount'] != 0 && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : 0;
    //     $promo_code = (isset($_POST['promo_code']) && !empty($_POST['promo_code'])) ?  $_POST['promo_code'] : "";
    //     $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ?  $_POST['promo_discount'] : "";

    //         $paymenttype = $this->post('paymenttype');
    //         $username = $this->post('username');
    //         $pickup_address = $this->post('pickup_address');
    //         $user_id = $this->post('user_id');
    //         $longitude = $this->post('longitude');
    //         $latitude = $this->post('latitude');
    //         $amount = $this->post('amount');
    //         $paid_amount = $this->post('paid_amount');
    //         $gst_amount = $this->post('gst_amount');
    //         $surge_amount = $this->post('surge_amount');

    //         $cancel_charge = $this->post('cancel_charge');
    //         $taxi_id = $this->post('taxi_id');
    //         $hours = $this->post('hours');
    //         $start_time = $this->post('start_time');
    //         $end_time = $this->post('end_time');

    //         $delivery_type = $this->post('delivery_type');
    //         $booking_id = $this->post('booking_id');
    //         $distance = $this->post('distance');

    //         $promo_discount = (isset($_POST['promo_discount']) && $_POST['promo_discount'] != 0 && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : 0;

    //         $result = $this->db->query('SELECT uneaque_id FROM `bookingdetails` order by id desc')->result_array();
    //         // print_r($result);die;

    //         if (empty($result[0]['uneaque_id'])) {
    //             $unique_id = '001';
    //         } else {
    //             //print_r($result);die;

    //             $unique_id = $result[0]['uneaque_id'] + 1;
    //             //   print_r($unique_id);die;
    //         }

    //         //  print_r($new);die;

    //         // print_r($unique_id);die;
    //         $sql="Select commision from settings where 1";
    //         $query = $this->db->query($sql);
    //         $comm= $query->row_array();
    //         $admin_commision=0;
    //         if(!empty($comm)){
    //         if($comm['commision']!=0){
    //         $admin_commision=   $comm['commision'];

    //         $final_amount=round($paid_amount);

    //         $admin_commission1 = ($admin_commision / 100) * $final_amount;

    //         $admin_commission = round($admin_commission1);
    //         }
    //         }

    //         date_default_timezone_set("Asia/Calcutta");

    //         $created_date=date("Y-m-d");

    //         $booking_time=date("H:i");

    //         $otp = mt_rand(100000,999999);

    //         $data_book = array(
    //             'user_id' => $user_id,
    //             'username' => $username,
    //             'pickup_address' => $pickup_address,
    //              'amount' => $amount,
    //              'paid_amount' => $paid_amount,
    //             // 'transaction' => $paymenttype,
    //             'latitude' => $latitude,
    //             'longitude' => $longitude,
    //             'booking_type' => "Rental Booking",
    //             'status' => "Pending",
    //              'km' => $distance,
    //             // 'gst_amount' => $gst_amount,

    //             // 'surge_amount' => $surge_amount,
    //             'hours' => $hours,
    //             'start_time' => $start_time,
    //             'end_time' => $end_time,
    //             'cancel_charge' => $cancel_charge,
    //             'taxi_id' => $taxi_id,
    //             'promo_discount'=>@$promo_discount,
    //             'created_date'=>$created_date,
    //             'uneaque_id' => $unique_id,
    //             'booking_time'=>$booking_time,
    //             // 'admin_commision' => $admin_commission,
    //             "promo_code"=>$promo_code,
    //             "promo_discount"=>$promo_discount,
    //             "booking_otp"=>$otp,

    //         );
    //         if($paymenttype=='Wallet')
    //         {

    //             $sql = "SELECT *
    //                      FROM `userdetails` where id= $user_id ";
    //                 $query = $this->db->query($sql);
    //                 $user_data = $query->row_array();

    //                 $wallet=$user_data['wallet_amount']-$paid_amount;

    //                 $data=array(
    //                     'wallet_amount'=>$wallet
    //                 );

    //                 $this->db->where('id',$user_id);
    //                 $this->db->update('userdetails',$data);

    //                 $this->db->where('id',$booking_id);

    //              $this->db->update("bookingdetails", $data_book);
    //        //      print_r($this->db->last_query());die;

    //             $last_id = $booking_id;

    //             date_default_timezone_set("Asia/Calcutta");
    //             $date=date('Y-m-d H:i:s');
    //             $userData_reffer = array(
    //                 'user_id' => $user_id,
    //                 'amount' => $paid_amount,
    //                 'transaction_id' => 'Booking Done '.$last_id.'',
    //                 'created_at'=>$date
    //             );

    //             $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);
    //         }
    //         else
    //         {

    //             $this->db->where('id',$booking_id);

    //             $this->db->update("bookingdetails", $data_book);

    //             $last_id = $booking_id;

    //         }

    //         $sql = "SELECT *
    // FROM `settings`";
    //         $query = $this->db->query($sql);
    //         $setting = $query->row_array();
    //         $wallet_amount = $setting['wallet_amount'];

    //         $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
    // FROM `driver_details` `u`WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`=$delivery_type and `u`.wallet_amount >=$wallet_amount
    // HAVING `distance` <= '5'
    // ORDER BY `u`.`id` DESC";
    //         $query = $this->db->query($sql);
    //         $user_Data = $query->result_array();

    //         //print_r($this->db->last_query());die;

    //         $data_book = array(
    //             'Booking_id' => $last_id,
    //             'user_id' => $user_id,
    //             'username' => $username,
    //             'pickup_address' => $pickup_address,

    //             'amount' => $amount,
    //             'paid_amount' => $paid_amount,
    //             'transaction' => $paymenttype,
    //             'latitude' => $latitude,
    //             'longitude' => $longitude,
    //             'actionButtons' => array(
    //                 'key' => 'REPLY',
    //                 'label' => 'Reply',
    //                 'autoCancel' => 'true',
    //                 'buttonType' => 'InputField',
    //             ),
    //         );

    //         foreach ($user_Data as $user_val) {

    //             $fcm_ids = $user_val['device_id'];

    //             $name = $user_val['name'];

    //             $title = 'Ride Request';
    //             $msg = "Hello $name You Have New Ride Request";
    //             $fcmMsg = array(
    //                 'title' => $title,
    //                 'body' => $msg,
    //                 "sound" => "test.mp3",

    //                 'android' => array(
    //                     'channelId' => 'high_importance_channel',
    //                     'importance' => 'high',
    //                     'priority' => 'high',
    //                 ),

    //             );
    //             date_default_timezone_set("Asia/Calcutta");
    //             $added_notify_date = date("Y-m-d H:i:s");

    //             $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $last_id ,'added_notify_date'=>$added_notify_date);
    //             $this->db->insert("notification_message", $noti);
    //             $this->send_notification($fcmMsg, $fcm_ids, $data_book);
    //         }

    //     if (!empty($last_id)) {
    //         $this->response([

    //             'status' => true,

    //             'message' => 'Ride Update successfully',

    //             'booking_id' => $unique_id,

    //         ], REST_Controller::HTTP_OK);
    //     } else {

    //         $this->response([

    //             'status' => false,

    //             'message' => 'Server Error',

    //         ], REST_Controller::HTTP_OK);
    //     }
    // }

    public function driver_last_lat_lang_post()
    {

        $driver_id = $this->post('driver_id');
        $booking_id = $this->post('booking_id');
        $lat = $this->post('lat');
        $lang = $this->post('lang');

        $data = array('driver_id' => $driver_id, 'booking_id' => $booking_id, 'lat' => $lat, 'lang' => $lang);
        $this->db->insert('driver_last_lat_lang', $data);
        $id = $this->db->insert_id();

        $sql = "SELECT * FROM `driver_last_lat_lang` `u` WHERE `u`.`id` = $id ORDER BY `u`.`id` DESC";
        $query = $this->db->query($sql);
        $user_Data = $query->result_array();

        if (!empty($user_Data)) {
            $this->response([

                'status' => true,

                'message' => 'Location Update Succesfully',

                'booking_id' => $user_Data,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Server Error',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function driver_latitude_logitude_post()
    {

        $booking_id = $this->post('booking_id');

        $booking_details = $this->dynamic_model->getdatafromtable('driver_last_lat_lang', array("booking_id" => $booking_id));

        if (!empty($booking_details)) {
            $this->response([

                'status' => true,

                'message' => 'Location List Succesfully',

                'booking_id' => $booking_details,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Server Error',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function ride_check_booking_post()
    {

        $pic_city = $this->post('pic_city');
        $drop_city = $this->post('drop_city');

        $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("pickup_city" => $pic_city, "drop_city" => $drop_city, "accept_reject=" => 1, "shareing_type" => '1', "pickup_date>=" => date('Y-m-d')), '*', null, null, 'id', 'desc');


        // $paid_amount = $booking_details[0]['paid_amount'] - $booking_details[0]['gst_amount'] - $booking_details[0]['surge_amount'];
        $paid_amount = $booking_details[0]['initial_amount'];
        $tax_percentage = $booking_details[0]['tax_percentage'];



        if (!empty($booking_details)) {
            for ($i = 0; $i < count($booking_details); $i++) {
                $booking_id = $booking_details[$i]['id'];

                $total_count = $this->dynamic_model->countdata('sharing_rides', array("booking_id" => $booking_id, "ride_status !=" => '4'));



                $total = $total_count[0]['counting'];

                $total_user = $total + 1;


                $sharing_charge = $this->dynamic_model->getdatafromtable('sharing_charge', array("sheet" => $total_user));

                $percentage = $sharing_charge[0]['amount'];


                $devided_amount = ($percentage / 100) * $paid_amount;


                $gst_amount = ($tax_percentage / 100) * $devided_amount;




                $booking_details[$i]['gst_amount'] = "" . $gst_amount . "";

                $booking_details[$i]['paid_amount'] = "" . $devided_amount . "";

                $booking_details[$i]['amount'] = "" . $devided_amount . "";
            }
        }

        if (!empty($booking_details)) {
            $this->response([

                'status' => true,

                'message' => 'Booking_Details',

                'booking_id' => $booking_details,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Server Error',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function share_ride_user_post()
    {

        $user_id = $this->post('user_id');
        $booking_id = $this->post('booking_id');
        $pickup_address = $this->post('pickup_address');
        $drop_address = $this->post('drop_address');
        $promo_discount = (isset($_POST['promo_discount']) && !empty($_POST['promo_discount'])) ? $_POST['promo_discount'] : "";
        $drop_latitude = $this->post('drop_latitude');
        $drop_longitude = $this->post('drop_longitude');
        $latitude = $this->post('latitude');
        $longitude = $this->post('longitude');

        $booking_details1 = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

        $users = $this->dynamic_model->getdatafromtable('userdetails', array("id" => $user_id));

        $username = $users[0]['username'];


        $paid_amount = $booking_details1[0]['paid_amount'];

        $tax_percentage = $booking_details1[0]['tax_percentage'];

        $initial_amount = $booking_details1[0]['initial_amount'];

        $admin_percentage = $booking_details1[0]['admin_percentage'];


        // $promo_discount= $this->post('promo_discount');
        // $total_amount= $this->post('total_amount');

        $otp = mt_rand(1000, 9999);

        $user_data = array(
            'user_id' => $user_id,
            'promo_discount' => $promo_discount,
            'total_amount' => $paid_amount,
            'booking_id' => $booking_id,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'pickup_address' => $pickup_address,
            'ride_status' => '1',
            'drop_address' => $drop_address,
            'drop_latitude' => $drop_latitude,
            'otp' => $otp,
            'drop_longitude' => $drop_longitude
        );

        $this->db->insert('sharing_rides', $user_data);

        $booking_details = $this->dynamic_model->countdata('sharing_rides', array("booking_id" => $booking_id, "ride_status!=" => '4'));

        $count = $booking_details[0]['counting'];



        $sharing_charge = $this->dynamic_model->getdatafromtable('sharing_charge', array("sheet" => $count));


        $percentage = $sharing_charge[0]['amount'];

        $devided_amount = ($percentage / 100) * $initial_amount;

        $gst_amount = ($tax_percentage / 100) * $devided_amount;

        $tex1 = $devided_amount + $gst_amount;

        $admin_percentage = ($admin_percentage / 100) * $tex1;






        // foreach ($sharing_data as $key => $value) {

        //     print_r($value);die;
        //     # code...
        // }
        $data_array = array(
            'total_amount' => $devided_amount + $gst_amount,
            'tax' => $gst_amount,
            'admin_percentage' => $admin_percentage,
        );
        $this->db->where('booking_id', $booking_id);
        $this->db->update('sharing_rides', $data_array);


        $sharing_data = $this->dynamic_model->getdatafromtable('sharing_rides', array("booking_id" => $booking_id, "ride_status!=" => '4'));

        $promo_discount1 = 0;
        foreach ($sharing_data as $key => $value) {

            $booking_id = $value['booking_id'];
            $promo_discount = $value['promo_discount'];
            $promo_discount1 += $value['promo_discount'];

            $user_id = $value['user_id'];
            $total_amount = $value['total_amount'];



            $data_array1 = array(
                'total_amount' => $total_amount - $promo_discount,
            );
            $this->db->where('booking_id', $booking_id);
            $this->db->where('user_id', $user_id);
            $this->db->update('sharing_rides', $data_array1);
        }

        $sharing_charge_sum = $this->dynamic_model->get_sum_data('sharing_rides', $booking_id);

        $final_amount = $sharing_charge_sum[0]->final_total;
        $tax = $sharing_charge_sum[0]->total_tax;
        $admin_percentage = $sharing_charge_sum[0]->admin_percentage;




        $sum_array = array(
            'amount' => $final_amount,
            'paid_amount' => $final_amount,
            'promo_discount' => $promo_discount1,
            'gst_amount' => $tax,
            'admin_commision' => $admin_percentage
        );

        $this->db->where('id', $booking_id);
        $this->db->update('bookingdetails', $sum_array);



        $driver_id = $booking_details1[0]['assigned_for'];
        $driver_data = $this->db->select('*')->where(['id' => $driver_id])->get('driver_details')->row();

        $userId = $driver_data->id;
        $user_name = $driver_data->user_name;
        $phone = $driver_data->phone;
        $fcm_ids[0][] = $driver_data->device_id;
        $title = 'New User  Join This Ride' . $username;
        $msg = "Hello $user_name ! $title ";
        $fcmMsg = array(
            'title' => $title,
            'body' => $msg,
            'android' => array(
                'channelId' => 'high_importance_channel',
            ),
        );
        send_notification($fcmMsg, $fcm_ids, $driver_data);
        unset($fcm_ids);
        date_default_timezone_set("Asia/Calcutta");
        $added_notify_date = date("Y-m-d H:i:s");
        // $notify_data = array(
        //     'title' => 'Change Location',
        //     'message' => $title,
        //     'driver_id' => $userId,
        //     'added_notify_date' => $added_notify_date,
        // );
        // $this->db->insert('notification_message', $notify_data);

        if (!empty($booking_details1)) {
            $this->response([

                'status' => true,

                'message' => 'Ride Share Successfully',

                'booking_id' => $booking_details1,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Server Error',

            ], REST_Controller::HTTP_OK);
        }
    }

    public function get_shareing_ride_post()
    {
        // $this->db->where('status', 1);
        // $response = $this->db->select('*')->get('promocode')->result_array();

        $user_id = $this->post('user_id');
        $type = $this->post('type');

        if ($type == '1') {

            $sql = "Select bookingdetails.id as booking_id,bookingdetails.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact ,driver_details.car_no as vehicle_number from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for join sharing_rides on sharing_rides.booking_id=bookingdetails.id where    bookingdetails.accept_reject !='3'  and  bookingdetails.accept_reject !='4'  and  bookingdetails.booking_type = 'Intercity' and  bookingdetails.user_id=$user_id  or  bookingdetails.accept_reject !='3'  and  bookingdetails.accept_reject !='4'  and  bookingdetails.booking_type = 'Intercity' and  sharing_rides.user_id=$user_id  group by sharing_rides.booking_id  order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        } else {

            $sql = "Select bookingdetails.id as booking_id,bookingdetails.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact,driver_details.car_no as vehicle_number  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for  join sharing_rides on sharing_rides.booking_id=bookingdetails.id where    bookingdetails.accept_reject !='3'  and  bookingdetails.accept_reject !='4'  and  bookingdetails.booking_type = 'Intercity' and  bookingdetails.user_id=$user_id and  sharing_rides.ride_status ='3'   or  bookingdetails.accept_reject ='3'  and  bookingdetails.accept_reject ='3' and  sharing_rides.ride_status ='3'  and  bookingdetails.booking_type = 'Intercity' and  sharing_rides.user_id=$user_id  group by sharing_rides.booking_id   order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        }


        for ($i = 0; $i < count($data); $i++) {


            $booking_id = $data[$i]['booking_id'];

            $sql = "Select sharing_rides.otp as share_otp,sharing_rides.latitude as pickuplatitude,sharing_rides.longitude as pickuplongitude,sharing_rides.*,sharing_rides.otp as rideotp ,userdetails.*  from sharing_rides  join userdetails on userdetails.id =sharing_rides.user_id where   sharing_rides.booking_id='$booking_id' and  sharing_rides.ride_status!='4' order by sharing_rides.id desc";
            $query = $this->db->query($sql);
            $data[$i]['share_user_data'] = $query->result_array();

            $data[$i]['remaining_balance'] = ($data[$i]['final_total'] - ($data[$i]['promo_discount'] + $data[$i]['paid_amount']));
        }

        if (!empty($data)) {
            $this->response([

                'status' => true,

                'message' => 'Shareing Ride List',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                'status' => false,

                'message' => 'Not found',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        }
    }

    public function paid_status_post()
    {
        $user_id = $this->post('user_id');
        $booking_id = $this->post('booking_id');
        $paymenttype = $this->post('paymenttype');
        $order_id = $this->post('order_id');

        if ($paymenttype == 'Wallet') {

            $sql = "SELECT *
                 FROM `userdetails` where id= $user_id ";
            $query = $this->db->query($sql);
            $user_data = $query->row_array();

            $sql = "Select bookingdetails.* from bookingdetails where   bookingdetails.user_id='$user_id' order by id desc";
            $query = $this->db->query($sql);
            $booking_data = $query->result_array();

            $paid_amount = $booking_data[0]['paid_amount'];

            $wallet = $user_data['wallet_amount'] - $paid_amount;

            $data = array(
                'wallet_amount' => $wallet,
            );

            $this->db->where('id', $user_id);
            $this->db->update('userdetails', $data);

            $data_book = array('transaction' => $paymenttype, 'payment_status' => '0');
            $this->db->where('id', $booking_id);
            $update = $this->db->update("bookingdetails", $data_book);
            //   print_r($this->db->last_query());die;

            // $last_id = $this->db->insert_id();

            date_default_timezone_set("Asia/Calcutta");

            $time = (date("H:i:A"));

            $date = date('Y-m-d H:i:s');
            $userData_reffer = array(
                'user_id' => $user_id,
                'amount' => $paid_amount,
                'transaction_id' => 'Booking Done ' . $last_id . '',
                'created_at' => $date,
            );

            $insert = $this->db->insert("user_wallet_transactions", $userData_reffer);
        } else {
            $data_book = array('transaction' => $paymenttype, 'payment_status' => '0');
            $this->db->where('id', $booking_id);
            $update = $this->db->update("bookingdetails", $data_book);
        }

        if (!empty($update)) {

            $booking_details = $this->dynamic_model->getdatafromtable('bookingdetails', array("id" => $booking_id));

            $driver_id = $booking_details[0]['assigned_for'];
            $driver_data = $this->db->select('*')->where(['id' => $driver_id])->get('driver_details')->row();

            $userId = $driver_data->id;
            $user_name = $driver_data->user_name;
            $phone = $driver_data->phone;
            $fcm_ids[0][] = $driver_data->device_id;
            $message = 'Payment Complete By User';
            $msg = "Hello $user_name ! $message By $paymenttype";
            $fcmMsg = array(
                'title' => $msg,
                'body' => $msg,
                'android' => array(
                    'channelId' => 'high_importance_channel',
                ),
            );
            send_notification($fcmMsg, $fcm_ids, $driver_data);
            unset($fcm_ids);
            date_default_timezone_set("Asia/Calcutta");
            $added_notify_date = date("Y-m-d H:i:s");
            $notify_data = array(
                'title' => 'Change Location',
                'message' => $message,
                'driver_id' => $userId,
                'added_notify_date' => $added_notify_date,
            );
            $this->db->insert('notification_message', $notify_data);

            $this->response([

                'status' => true,

                'message' => 'Payment Process Done',

                'data' => $update,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                'status' => false,

                'message' => 'Not found',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        }
    }

    public function rental_ride_payment_check_post()
    {
        $user_id = $this->post('user_id');

        $sql = " Select bookingdetails.* ,userdetails.user_image as user_image1,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where  bookingdetails.accept_reject='3'  and payment_status='1' and   bookingdetails.user_id=$user_id   and  bookingdetails.booking_type = 'Rental Booking' order by bookingdetails.id desc";
        $query = $this->db->query($sql);
        $booking_details = $query->result_array();

        if (!empty($booking_details)) {
            $this->response([

                'status' => true,

                'message' => 'Booking Details',

                'data' => $booking_details,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                'status' => false,

                'message' => 'Not found',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        }
    }

    public function intercity_booking_driver_post()
    {
        // $this->db->where('status', 1);
        // $response = $this->db->select('*')->get('promocode')->result_array();

        $driver_id = $this->post('driver_id');
        $type = $this->post('type');

        if ($type == '1') {
            $sql = "   Select bookingdetails.id as booking_id,bookingdetails.* ,userdetails.user_image as user_image1,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where  bookingdetails.accept_reject='1' and   bookingdetails.assigned_for=$driver_id   and  bookingdetails.booking_type = 'Intercity' or bookingdetails.accept_reject='6' and   bookingdetails.assigned_for=$driver_id   and  bookingdetails.booking_type = 'Intercity' order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        } else {
            $sql = "   Select bookingdetails.id as booking_id,bookingdetails.* ,userdetails.user_image as user_image1,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact  from bookingdetails join userdetails on userdetails.id =bookingdetails.user_id left join driver_details on driver_details.id =bookingdetails.assigned_for where  bookingdetails.accept_reject='3' and   bookingdetails.assigned_for=$driver_id   and  bookingdetails.booking_type = 'Intercity'  order by bookingdetails.id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();
        }

        for ($i = 0; $i < count($data); $i++) {
            $booking_id = $data[$i]['booking_id'];

            $sql = "Select sharing_rides.latitude as pickuplatitude,sharing_rides.longitude as pickuplongitude,sharing_rides.*,sharing_rides.otp as rideotp ,userdetails.*  from sharing_rides join userdetails on userdetails.id =sharing_rides.user_id where    sharing_rides.booking_id='$booking_id' and  sharing_rides.ride_status!='4'order by sharing_rides.id desc";
            $query = $this->db->query($sql);
            $data[$i]['share_user_data'] = $query->result_array();
        }
        if (!empty($data)) {
            $this->response([

                'status' => true,

                'message' => 'Intercity Ride List',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([

                'status' => false,

                'message' => 'Not found',

                'data' => [],

            ], REST_Controller::HTTP_OK);
        }
    }

    public function pickup_user_post()
    {

        $booking_id = $this->post('booking_id');
        $accept_reject = $this->post('accept_reject');
        $driver_id = $this->post('driver_id');
        $user_id = $this->post('user_id');
        $otp = $this->post('otp');
        if (empty($booking_id)) {

            $this->response([

                'status' => false,

                'message' => 'Booking Id Required',

            ], REST_Controller::HTTP_OK);
        } else {

            $sql_driver = "Select * from sharing_rides where booking_id=$booking_id and user_id=$user_id";
            $query_driver = $this->db->query($sql_driver);
            $booking_data = $query_driver->row();

            $booking_otp = $booking_data->otp;

            //     if($booking_otp!=$otp)
            //     {

            //         $this->response([

            //             'status' => false,

            //             'message' => 'OTP invalid',

            //         ], REST_Controller::HTTP_OK);

            //     }
            //    else
            //    {

            date_default_timezone_set("Asia/Calcutta");
            $start_time = date('H:i:s');

            $date_added = (date("Y-m-d H:i:s"));

            $otp = mt_rand(1000, 99999);

            $sql_accept = $this->db->query(
                "UPDATE sharing_rides SET pickup_status='1',driver_id='$driver_id' WHERE booking_id = " . $booking_id . "  and user_id=" . $user_id
            );

            $sql_driver = "Select * from sharing_rides where booking_id=$booking_id";
            $query_driver = $this->db->query($sql_driver);
            $booking_data = $query_driver->row();

            // $user_id = $booking_data->user_id;

            $sql_driver = "Select * from userdetails where id=$user_id";
            $query_driver = $this->db->query($sql_driver);
            $driver_data = $query_driver->row();
            $userId = $driver_data->id;
            $user_name = $driver_data->username;
            $phone = $driver_data->mobile;
            $fcm_ids[0][] = $driver_data->device_id;
            $message = 'Pickup Driver';
            $msg = "Hello $user_name ! $message";
            $fcmMsg = array(
                'title' => $msg,
                'body' => $msg,
                'android' => array(
                    'channelId' => 'high_importance_channel',
                ),
            );
            send_notification($fcmMsg, $fcm_ids, $driver_data);
            unset($fcm_ids);
            date_default_timezone_set("Asia/Calcutta");
            $added_notify_date = date("Y-m-d H:i:s");

            $notify_data = array(
                'title' => 'Pickup Driver',
                'message' => $message,
                'user_id' => $userId,
                'added_notify_date' => $added_notify_date,
            );
            $this->db->insert('notification_message', $notify_data);

            // print_r($this->db->last_query());die;

            if ($sql_accept) {

                $this->response([

                    'status' => true,

                    'message' => 'Pickup Driver Successfully',

                ], REST_Controller::HTTP_OK);
            } else {

                $this->response([

                    'status' => false,

                    'message' => 'Alerady Start Ride',

                ], REST_Controller::HTTP_OK);
            }
        }
    }
    // }


    public function all_amount_pending_driver_post()
    {

        $driver_id = $this->post('driver_id');
        $type = $this->post('type');

        if ($type == 'pending') {
            $sql = "Select last_transation.id as t_id ,last_transation.*,driver_details.id as driver_id from  last_transation  join driver_details on driver_details.id =last_transation.driver_id where last_transation.payment_status='0' and driver_details.id=$driver_id order by last_transation.id desc";
            $q = $this->db->query($sql);
            $data = $q->result();
        } else {
            $sql = "Select last_transation.id as t_id ,last_transation.*,driver_details.id as driver_id from  last_transation  join driver_details on driver_details.id =last_transation.driver_id where last_transation.payment_status='1' and driver_details.id=$driver_id order by last_transation.id desc";
            $q = $this->db->query($sql);
            $data = $q->result();
        }

        if (!empty($data)) {
            $this->response([
                'status' => true,
                'message' => "List Successfully",
                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Not found',
            ], REST_Controller::HTTP_OK);
        }
    }


    //cronn job functtion
    public function one_hour_check_get()
    {
        $sql = "SELECT bookingdetails.*,driver_review.*,driver_details.* ,bookingdetails.latitude as book_latitude,bookingdetails.longitude as book_longitude,bookingdetails.id as booking_id,userdetails.*,driver_details.user_name as driver_name, driver_details.id as driver_id,driver_details.user_image as driver_image,driver_details.phone as driver_contact, bookingdetails.id as id
    FROM bookingdetails join userdetails on userdetails.id =bookingdetails.user_id
    LEFT JOIN driver_details on driver_details.id =bookingdetails.assigned_for
    LEFT JOIN driver_review on driver_review.driver_id = bookingdetails.assigned_for
    WHERE  bookingdetails.assigned_for IS NULL or bookingdetails.assigned_for='' and bookingdetails.accept_reject =0
   AND bookingdetails.booking_time >= DATE_SUB(NOW(), INTERVAL 1 HOUR)  order by  bookingdetails.id desc ";
        $query = $this->db->query($sql);
        $data = $query->result_array();

        foreach ($data as $dat) {

            $this->db->where('id', $dat['id']);
            $this->db->update('bookingdetails', array('accept_reject' => '4'));
        }
    }

    public function send_notification_post()
    {

        $fcm_ids = $this->input->post('fcm_ids');

        $fcmMsg = array(
            'title' => 'Hello World',
            'body' => 'Hello Driver',
            'android' => array(
                'channelId' => 'high_importance_channel',
            ),
        );

        $data_book = array(
            'Booking_id' => 32,
            'user_id' => 1,
            'username' => 'Sawan',
            'pickup_address' => 'Indore',
            'drop_address' => 'Bhopal',
            'taxi_type' => '',
            'amount' => 1,
            'paid_amount' => '',
            'transaction' => '',
            'km' => '1',
            'latitude' => '22.4978987',
            'longitude' => '75.2247897',
            'drop_latitude' => '25.549878',
            'drop_longitude' => '72.254789',
            'rate_per_km' => '10',
            'base_fare' => '20',
            'time_amount' => '5',
            'actionButtons' => array(
                'key' => 'REPLY',
                'label' => 'Reply',
                'autoCancel' => 'true',
                'buttonType' => 'InputField',
            ),
        );

        echo send_notification($fcmMsg, $fcm_ids, $data_book);
    }

    public function send_payment_notification_get()
    {

        $booking_id = $_GET['booking_id'];

        $sql = "Select * from bookingdetails where  id=" . $_GET['booking_id'];
        $query = $this->db->query($sql);
        $data = $query->row();

        $data_user = $data->user_id;
        $sql_user = "Select * from userdetails where id=$data_user";
        $query_user = $this->db->query($sql_user);
        $user_data = $query_user->row();
        $user_name = $user_data->username;

        $fcm_ids[0][] = $user_data->device_id;
        $msg = "Your ride completed";
        $fcmMsg = array(
            'title' => 'Complete',
            'body' => $msg,
            'android' => array(
                'channelId' => 'high_importance_channel',
                'importance' => 'high',
                'priority' => 'high',
            ),
        );
        // send_notification($fcmMsg, $fcm_ids, $data);
        echo send_notification($fcmMsg, $fcm_ids, $data);
    }

    public function send_driver_notification_get()
    {
        $radius = 5; // $setting['radius'];


        $pickup_date = date('Y-m-d');
        $latitude = '22.7239727';
        $longitude = '75.8638499';
        //and `u`.wallet_amount >=$wallet_amount

        // $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance,u.id as driver_id
        // FROM `driver_details` `u` left join `bookingdetails` on `bookingdetails`.`assigned_for`=`u`.`id` WHERE `u`.`is_active` = 1  and  `u`.`online_ofline`=1   and  `u`.`reject`=0  and  `u`.`car_type`=$delivery_type 
        // HAVING `distance` <= $radius
        // ORDER BY `u`.`id` DESC";

        $this->db->select('*, ( 6371 * acos ( cos ( radians(' . $latitude . ') ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians(' . $longitude . ') )+ sin ( radians(' . $latitude . ') ) * sin( radians(u.latitude) )) ) AS distance, u.id as driver_id');
        $this->db->from('driver_details u');
        $this->db->join('bookingdetails', 'bookingdetails.assigned_for = u.id', 'left');
        $this->db->where('u.is_active', 1);
        $this->db->where('u.online_ofline', 1);
        // $this->db->where('u.reject', 0);
        // $this->db->where('u.end_date >=', $pickup_date);
        $this->db->having('distance <=', $radius);
        $this->db->order_by('u.id', 'DESC');

        $query = $this->db->get();
        $user_Data = $query->result_array();


        $user_Data = $this->db->get('driver_details')->result_array();

        // print_r($user_Data);die;

        // $query = $this->db->query($sql);
        // $user_Data = $query->result_array();
        // print_r($this->db->last_query());die;
        $data_book = array(
            'Booking_id' => $last_id ?? 655,
            'user_id' => $user_id ?? '',
            'username' => $username ?? 'Sawan',
            'pickup_address' => $pickup_address ?? '',
            'drop_address' => $drop_address ?? '',
            'taxi_type' => $taxi_type ?? '',
            'amount' => $amount ?? '0',
            'paid_amount' => $paid_amount ?? '0',
            'transaction' => $paymenttype ?? 'cash',
            'km' => $km ?? '10',
            'latitude' => $latitude ?? '',
            'longitude' => $longitude ?? '',
            'drop_latitude' => $drop_latitude ?? '',
            'drop_longitude' => $drop_longitude ?? '',
            'pickup_time' => $pickup_time ?? date('H:i:s'),
            'pickup_date' => $pickup_date ?? date('Y-m-d'),
            'rate_per_km' => $rate_per_km ?? '0',
            'base_fare' => $base_fare ?? '0',
            'time_amount' => $time_amount ?? '0',
            'promo_discount' => $promo_discount ?? '0',
            'booking_type' => "Shedual",
            'status' => "Pending",
            'actionButtons' => array(
                'key' => 'REPLY',
                'label' => 'Reply',
                'autoCancel' => 'true',
                'buttonType' => 'InputField',
            ),
        );


        $fcm_ids = [];
        foreach ($user_Data as $user_val) {

            $title = 'New Booking';
            $msg = 'Received New Booking';
            // $noti = array("title" => $title, "message" => $msg, "booking_id" => $last_id, "driver_id" => $user_val['driver_id'], 'added_notify_date' => date("Y-m-d H:i:s"));

            // $this->db->insert("notification_message", $noti);
            if ($user_val['device_id'] != '') {
                $fcm_ids[] = $user_val['device_id'];
            }
        }

        // print_r($user_Data);
        print_r($fcm_ids);

        $name = $user_val['name'];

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
        echo send_notification($fcmMsg, $fcm_ids, $data_book);
        // echo $this->send_notification($fcmMsg, $fcm_ids, $data_book);
    }

    public function driver_sos_contact_post()
    {

        $user_id = $this->post('user_id');
        $lat = $this->post('lat');
        $long = $this->post('long');
        $address = $this->post('address');



        $this->response([
            'status' => true,
            'message' => "SOS message sent",
            'data' => [],
        ], REST_Controller::HTTP_OK);
    }

    public function user_sos_contact_post()
    {
        $user_id = $this->post('user_id');
        $lat = $this->post('lat');
        $long = $this->post('long');
        $address = $this->post('address');
        $this->response([
            'status' => true,
            'message' => "SOS message sent",
            'data' => [],
        ], REST_Controller::HTTP_OK);
    }
    public function update_driver_location_post()
    {
        $booking_id = $this->post('booking_id');
        $user_id = $this->post('user_id');
        $lat = $this->post('lat');
        $long = $this->post('long');
        $address = $this->post('address');
        $this->response([
            'status' => true,
            'message' => "Driver location updated success",
            'data' => [],
        ], REST_Controller::HTTP_OK);
    }

    public function fetch_estimated_time_and_distance_post()
    {
        $booking_id = $this->post('booking_id');

        $this->response([
            'status' => true,
            'message' => "SOS message sent",
            'data' => [],
        ], REST_Controller::HTTP_OK);
    }
    public function download_invoice_get()
    {
        $booking_id = $this->get('booking_id');

        $_GET['id'] = $booking_id;
        $bookingdetails = $this->db->query("select b.*,b.id as book_id,d.user_name as driver_name,d.phone as driver_mob,d.email as driver_email,u.username as cust_username,u.mobile as user_mob ,u.email as user_mail from bookingdetails b LEFT JOIN userdetails u on u.id = b.user_id LEFT JOIN driver_details d on d.id = b.assigned_for LEFT JOIN cabdetails cd on cd.cartype = b.taxi_type where b.id='" . $booking_id . "'");
        $data['booking_details'] = $bookingdetails->row_array();

        $data['company_data'] = $this->db->get('settings')->result_array();

        $data['transactions'] = $this->db->where(['booking_id' => $booking_id])->get('user_transactions')->result_array();

        $html = $this->load->view('bookings/invoice', $data, true);
        // $html = $this->output->get_output();

        $this->load->library('pdf');
        $this->pdf->loadHtml($html);

        // $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->render();
        $this->pdf->stream(time() . ".pdf", array("Attachment" => 0));

        // $this->response([
        //     'status' => true,
        //     'message' => "SOS message sent",
        //     'data' => [],
        // ], REST_Controller::HTTP_OK);
    }

    public function page_get($page_slug = 'privacy-policy')
    {

        $response = $this->db->where('key', $page_slug)->get('business_settings')->row_array();

        $this->response([
            'status' => true,
            'message' => "",
            'data' => $response
        ], REST_Controller::HTTP_OK);
    }

    public function send_cancel_notification_get()
    {

        $latitude = '22.45697874';
        $longitude = '75.3698754';

        $fcm_ids = [];
        $sql = "SELECT * FROM `settings`";
        $query = $this->db->query($sql);
        $setting = $query->row_array();
        $wallet_amount = $setting['wallet_amount'];

        $setting = $this->db->query("select * from settings where id=1")->row();

        //     $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
        // FROM `driver_details` `u` left join `bookingdetails` on `bookingdetails`.`assigned_for`=`u`.`id` WHERE `u`.`is_active` = 1 and `bookingdetails`.`booking_time` !='$booking_time' and `bookingdetails`.`accept_reject`!='1' and  `u`.`online_ofline`=1   and  `u`.`reject`=0  and  `u`.`car_type`=$delivery_type and `u`.wallet_amount >=$wallet_amount
        // HAVING `distance` <= $setting->radius
        // ORDER BY `u`.`id` DESC"; 

        // and `u`.wallet_amount >=$wallet_amount


        // $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
        // FROM `driver_details` `u`  WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1   and  `u`.`reject`=0  and  `u`.`car_type`=$delivery_type 
        // HAVING `distance` <= $setting->radius
        // ORDER BY `u`.`id` DESC";
        // $query = $this->db->query($sql);
        // $user_Data = $query->result_array();
        date_default_timezone_set('Asia/Kolkata');
        $current_date = date('Y-m-d');

        $this->db->select('*, ( 6371 * acos ( cos ( radians(' . $latitude . ') ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians(' . $longitude . ') )+ sin ( radians(' . $latitude . ') ) * sin( radians(u.latitude) )) ) AS distance');
        $this->db->from('driver_details u');
        $this->db->where('u.is_active', 1);
        $this->db->where('u.online_ofline', 1);
        $this->db->where('u.reject', 0);
        // $this->db->where('u.car_type', $delivery_type);
        $this->db->where('u.end_date >=', $current_date);
        // $this->db->having('distance <=', $setting->radius);
        $this->db->order_by('u.id', 'DESC');
        $query = $this->db->get();
        $user_Data = $query->result_array();
        $fcm_ids = [];
        foreach ($user_Data as $user_val) {

            $fcm_ids[0][] = $user_val['device_id'];

            $name = $user_val['name'];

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
            // $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $last_id, 'added_notify_date' => date("Y-m-d H:i:s"));
            // $this->db->insert("notification_message", $noti);

            send_notification($fcmMsg, $fcm_ids, []);
            unset($fcm_ids);
            // $this->send_notification($fcmMsg, registrationIDs_chunks: $fcm_ids, $data_book);
        }
    }
}

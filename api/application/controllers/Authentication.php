<?php

if (!defined("BASEPATH")) {
    exit("No direct script access allowed");
}

// Load the Rest Controller library

require APPPATH . "/libraries/REST_Controller.php";

class Authentication extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model("user");

        $this->load->model("CategoryModel");

        $this->load->model("AddressModel");

        $this->load->model("NotificationApiModel");

        $this->load->model("LoginApiModel");

        $this->load->model("dynamic_model");
        $this->load->model("TermsApiModel");

        $this->load->library("email");

        $this->load->library("session");

        ini_set("upload_max_filesize", "10M");
        ini_set("post_max_size", "10M");
        ini_set("max_input_time", 300);
        ini_set("max_execution_time", 300);
    }

    public function check_user_status_post()
    {
        $user_id = $this->post("user_id");

        if (!empty($user_id)) {
            $con = [
                "user_id" => $user_id,
            ];

            $user = $this->dynamic_model->getdatafromtable("registers", $con);

            if ($user) {
                if ($user[0]["status"] == "1") {
                    $this->response(
                        [
                            "status" => true,

                            "error_code" => 0,

                            "message" => "Valid user",

                            "data" => [],
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,

                            "error_code" => 0,

                            "message" =>
                            "Your account has been deactivated.PLease contact to administrator",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                $this->response(
                    [
                        "status" => false,

                        "error_code" => 0,

                        "message" => "User not exist",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            // Set the response and exit

            $this->response(
                [
                    "status" => false,

                    "message" => "Provide User Id",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function home_address_post()
    {
        $home_address = $this->post("home_address");
        $user_id = $this->post("user_id");
        $longitude = $this->post("longitude");
        $latitude = $this->post("latitude");
        $data = [
            "home_address" => $home_address,
            "latitude" => $latitude,
            "longitude" => $longitude,
        ];
        $where_data = [
            "id" => $user_id,
        ];
        $res = $this->user->updateData("driver_details", $data, $where_data);
        if ($res) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Address  successfully updated",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            // echo $Link;
            $this->response(
                [
                    "status" => false,
                    "message" => "Unable to verify otp ",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //Registration API
    public function registration_post()
    {
        $user_fullname = strip_tags($this->post("user_fullname"));
        $user_email = strip_tags($this->post("user_email"));
        $user_phone = strip_tags($this->post("user_phone"));
        $gender = strip_tags($this->post("gender"));
        $password = strip_tags($this->post("password"));
        $rc_number = strip_tags($this->post("rc_number"));
        $city_id = strip_tags($this->post("city_id"));
        $address = strip_tags($this->post("address"));
        $license_number = strip_tags($this->post("rc_number"));
        $firebaseToken = $this->post("firebaseToken");
        $dob = $this->post("dob");

        $friends_code = strip_tags($this->post("friends_code"));
        $referral_code = strtoupper(substr($user_fullname, 0, 3)) . rand(1000, 9999);

        if($friends_code!='' && $friends_code != null){
            $friends_code_check = $this->db->get_where("userdetails", ["referral_code" => $friends_code])->num_rows();
            if($friends_code_check <= 0){
                $this->response([
                    "status" => false,
                    "message" => "Invalid referral code.",
                ], REST_Controller::HTTP_OK);
                return;
            }
        }

        $otp = mt_rand(1000, 9999);

        $uploads_dir = './../upload/customer_profiles/';
        if (!is_dir($uploads_dir)) {
            mkdir($uploads_dir, 0755, true);
        }

        $this->load->library('upload');

        $config['upload_path']   = $uploads_dir;
        $config['allowed_types'] = 'gif|jpg|png|jpeg';

        $userData = [
            "username" => $user_fullname,
            "email" => $user_email ?? "",
            "mobile" => $user_phone,
            "rc_number" => $rc_number,
            "city_id" => $city_id,
            "otp" => $otp,
            "dob" => $dob,
            "user_gcm_code" => $firebaseToken,
            "address" => $address ?? "",
            "license_number" => $license_number ?? "",
            "gender" => $gender,
            "password" => md5($password),
            "new_password" => $password,
            "first_order" => "0",
            "wallet_amount" => "0",
            "referral_code" => $referral_code,
            "friends_code" => $friends_code,
        ];


        // Function to upload image using CI upload lib
        function doUpload($field, $CI, $config)
        {
            if (!empty($_FILES[$field]['size']) && $_FILES[$field]['error'] == 0) {
                $config['file_name'] = $field . '_' . uniqid(); // Optional: Unique name
                $CI->upload->initialize($config);

                if ($CI->upload->do_upload($field)) {
                    return $CI->upload->data('file_name');
                } else {
                    log_message('error', 'Upload failed: ' . $CI->upload->display_errors());
                }
            }
            return '';
        }

        // Uploading all images
        $userData['user_image'] = doUpload('user_image', $this, $config);
        $userData['license_front_image'] = doUpload('license_front_image', $this, $config);
        $userData['license_back_image'] = doUpload('license_back_image', $this, $config);

        // Proceed with saving data
        if (!empty($user_fullname) && !empty($user_phone)) {
            $con1 = ["user_phone" => $user_phone];
            $userCount1 = $this->user->checkPhone($con1);

            if ($userCount1 > 0) {
                $this->response([
                    "status" => false,
                    "message" => "The given phone number already exists.",
                ], REST_Controller::HTTP_OK);
            } else {
                $this->user->insert($userData);
                $id = $this->db->insert_id();

                $this->db->select("*");
                $this->db->from("userdetails");
                $this->db->where("id", $id);
                $data = $this->db->get()->row();


                if (!empty($friends_code)) {
                    $this->db->select('id');
                    $this->db->from('userdetails');
                    $this->db->where('referral_code', $friends_code);
                    $referral_user = $this->db->get()->row();

                    if ($referral_user) {
                        $referral_history_data = [
                            'referral_id' => $referral_user->id,
                            'friend_id' => $id,
                            'type' => 'User',
                            'ride_id' => null,
                            'referral_bonus' => 0,
                            'friend_bonus' => 0,
                            'status' => 'pending',
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                        $this->db->insert('referral_history', $referral_history_data);
                    }
                }

                $this->response([
                    "status" => true,
                    "message" => "User Registered Successfully",
                    "data" => $data,
                ], REST_Controller::HTTP_OK);
            }
        } else {
            $this->response([
                "status" => false,
                "message" => "Required Field missing.",
            ], REST_Controller::HTTP_OK);
        }
    }

    public function user_referral_history_post()
    {
        $user_id = $this->post("user_id");

        if (empty($user_id)) {
            $this->response([
                "status" => false,
                "message" => "User ID is required.",
            ], REST_Controller::HTTP_OK);
            return;
        }

        // Fetch referral history
        $this->db->select("rh.*, 
                       ref_user.username as referrer_name, 
                       friend_user.username as friend_name,
                       'referral' as transaction_type");
        $this->db->from("referral_history rh");
        $this->db->join("userdetails ref_user", "ref_user.id = rh.referral_id", "left");
        $this->db->join("userdetails friend_user", "friend_user.id = rh.friend_id", "left");
        $this->db->where("(rh.referral_id = $user_id OR rh.friend_id = $user_id)");
        $this->db->order_by("rh.created_at", "DESC");

        $query = $this->db->get();
        $referral_history = $query->result_array();

        // Fetch wallet refunds (from cancelled rides)
        $this->db->select("
            id,
            user_id,
            transaction_type,
            amount,
            description,
            wallet_balance_before,
            wallet_balance_after,
            created_at,
            'refund' as transaction_type
        ");
        $this->db->from("wallet_transactions_log");
        $this->db->where("user_id", $user_id);
        $this->db->where("transaction_type", "credit");
        $this->db->where("description LIKE", "%Cancel%");
        $this->db->order_by("created_at", "DESC");

        $query_refunds = $this->db->get();
        $wallet_refunds = $query_refunds->result_array();

        // Format wallet refunds to match referral history structure
        $formatted_refunds = [];
        foreach ($wallet_refunds as $refund) {
            $formatted_refunds[] = [
                'id' => $refund['id'],
                'user_id' => $refund['user_id'],
                'amount' => $refund['amount'],
                'description' => $refund['description'],
                'wallet_balance_before' => $refund['wallet_balance_before'],
                'wallet_balance_after' => $refund['wallet_balance_after'],
                'created_at' => $refund['created_at'],
                'transaction_type' => 'refund'
            ];
        }

        // Combine both arrays
        $all_transactions = array_merge($referral_history, $formatted_refunds);

        // Sort by created_at in descending order
        usort($all_transactions, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        if (!empty($all_transactions)) {
            $this->response([
                "status" => true,
                "message" => "Referral and refund history fetched successfully.",
                "data" => $all_transactions
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                "status" => false,
                "message" => "No referral or refund history found.",
            ], REST_Controller::HTTP_OK);
        }
    }

    // public function user_referral_history_post()
    // {
    //     $user_id = $this->post("user_id");

    //     if (empty($user_id)) {
    //         $this->response([
    //             "status" => false,
    //             "message" => "User ID is required.",
    //         ], REST_Controller::HTTP_OK);
    //         return;
    //     }

    //     $this->db->select("rh.*, 
    //                    ref_user.username as referrer_name, 
    //                    friend_user.username as friend_name");
    //     $this->db->from("referral_history rh");
    //     $this->db->join("userdetails ref_user", "ref_user.id = rh.referral_id", "left");
    //     $this->db->join("userdetails friend_user", "friend_user.id = rh.friend_id", "left");
    //     $this->db->where("(rh.referral_id = $user_id OR rh.friend_id = $user_id)");
    //     $this->db->order_by("rh.created_at", "DESC");

    //     $query = $this->db->get();
    //     $referral_history = $query->result_array();

    //     if (!empty($referral_history)) {
    //         $this->response([
    //             "status" => true,
    //             "message" => "Referral history fetched successfully.",
    //             "data" => $referral_history
    //         ], REST_Controller::HTTP_OK);
    //     } else {
    //         $this->response([
    //             "status" => false,
    //             "message" => "No referral history found.",
    //         ], REST_Controller::HTTP_OK);
    //     }
    // }



    // public function registration_post()
    // {
    //     $user_fullname = strip_tags($this->post("user_fullname"));
    //     $user_email = strip_tags($this->post("user_email"));
    //     $user_phone = strip_tags($this->post("user_phone"));
    //     $gender = strip_tags($this->post("gender"));
    //     $password = strip_tags($this->post("password"));
    //     $rc_number = strip_tags($this->post("rc_number"));
    //     $address = strip_tags($this->post('address'));
    //     $license_number = strip_tags($this->post('rc_number'));

    //     $firebaseToken = $this->post("firebaseToken");
    //     // if(!$user_fullname || !$user_email || !$user_phone || !$gender || !$password || !$rc_number){
    //     //     $this->response(
    //     //         [
    //     //             "status" => false,

    //     //             "message" => "Required Field Missing.",
    //     //         ],
    //     //         REST_Controller::HTTP_OK
    //     //     );
    //     // }
    //     $otp = mt_rand(1000, 9999);

    //     if (!empty($user_fullname) && !empty($user_phone)) {
    //         $con1 = [
    //             "user_phone" => $user_phone,
    //         ];

    //         $userCount1 = $this->user->checkPhone($con1);

    //         if ($userCount1 > 0) {
    //             $this->response(
    //                 [
    //                     "status" => false,

    //                     "message" => "The given phone number already exists.",
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         } else {
    //             $otp = mt_rand(1000, 9999);
    //             $referral_code = mt_rand(1000, 9999);

    //             $userData = [
    //                 "username" => $user_fullname,
    //                 "email" =>
    //                 isset($user_email) && !empty($user_email)
    //                     ? $user_email
    //                     : "",

    //                 "mobile" => $user_phone,
    //                 "rc_number" => $rc_number,
    //                 "otp" => $otp,
    //                 "user_gcm_code" => $firebaseToken,
    //                 // "referral_code" => $referral_code,
    //                 // "friends_code" => $friends_code,

    //                 "address" => $address ?? "",
    //                 "license_number" => $license_number ?? "",

    //                 "gender" => $gender,
    //                 "password" => md5($password),
    //                 "new_password" => $password,
    //                 // "dob" => $dob,
    //                 "first_order" => "0",
    //                 "wallet_amount" => "0",
    //             ];

    //             if (!empty($_FILES["user_image"]["size"]) > 0) {
    //                 $config["upload_path"] = "./../upload/customer_profiles/";

    //                 $config["allowed_types"] = "gif|jpg|png|jpeg";

    //                 $this->load->library("upload", $config);

    //                 if (!$this->upload->do_upload("user_image")) {
    //                     $error = ["error" => $this->upload->display_errors()];

    //                     $image = "";
    //                 } else {
    //                     $image = $this->upload->data()["file_name"];

    //                     $userData["user_image"] = $image;
    //                 }
    //             }
    //             if (!empty($_FILES["license_front_image"]["size"]) > 0) {
    //                 $config["upload_path"] = "./../upload/customer_profiles/";

    //                 $config["allowed_types"] = "gif|jpg|png|jpeg";

    //                 $this->load->library("upload", $config);

    //                 if (!$this->upload->do_upload("license_front_image")) {
    //                     $error = ["error" => $this->upload->display_errors()];

    //                     $image = "";
    //                 } else {
    //                     $image = $this->upload->data()["file_name"];

    //                     $userData["license_front_image"] = $image;
    //                 }
    //             }
    //             if (!empty($_FILES["license_back_image"]["size"]) > 0) {
    //                 $config["upload_path"] = "./../upload/customer_profiles/";

    //                 $config["allowed_types"] = "gif|jpg|png|jpeg";

    //                 $this->load->library("upload", $config);

    //                 if (!$this->upload->do_upload("license_back_image")) {
    //                     $error = ["error" => $this->upload->display_errors()];

    //                     $image = "";
    //                 } else {
    //                     $image = $this->upload->data()["file_name"];

    //                     $userData["license_back_image"] = $image;
    //                 }
    //             }

    //             $insert = $this->user->insert($userData);

    //             $id = $this->db->insert_id();

    //             //$this->session->set_userdata('users',$id);

    //             $this->db->select("*");

    //             $this->db->from("userdetails");

    //             $this->db->where("id", $id);

    //             $data = $this->db->get()->row();
    //             // Check if the user data is inserted

    //             $this->response(
    //                 [
    //                     "status" => true,

    //                     "message" => "User Added Successfully ",

    //                     "data" => $data,
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         }
    //     } else {
    //         // Set the response and exit

    //         $this->response(
    //             [
    //                 "status" => false,

    //                 "message" => "Required Field missing.",
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     }
    // }

    public function verify_otp_driver_post()
    {
        $user_phone = trim(strip_tags($this->post("user_phone")));
        $otp1 = trim(strip_tags($this->post("otp")));
        $device_id = $this->post("fcm_id") ?? null;

        if (empty($user_phone)) {
            $this->response([
                "status" => false,
                "message" => "Mobile No. Required",
            ], REST_Controller::HTTP_OK);
            return;
        }

        if (empty($otp1)) {
            $this->response([
                "status" => false,
                "message" => "Otp Required",
            ], REST_Controller::HTTP_OK);
            return;
        }

        $data = $this->db
            ->where("phone", $user_phone)
            ->get("driver_details")
            ->row();

        if (!empty($data)) {
            if ($data->otp != $otp1) {
                $this->response([
                    "status" => false,
                    "message" => "Wrong Otp Enter",
                ], REST_Controller::HTTP_OK);
                return;
            }

            if ($data->is_active != 1) {
                $this->response([
                    "status" => false,
                    "message" => "Driver Not Approve ! Contact For Admin",
                ], REST_Controller::HTTP_OK);
                return;
            }

            $this->db->where("phone", $user_phone)->update("driver_details", [
                "online_ofline" => "1",
                "device_id" => $device_id,
            ]);

            $updated_driver = $this->db
                ->where("phone", $user_phone)
                ->get("driver_details")
                ->row();

            $this->response([
                "status" => true,
                "message" => "Login OTP verified successfully",
                "data" => $updated_driver,
                "is_new_registration" => false,
            ], REST_Controller::HTTP_OK);
            return;
        }

        $otp_row = $this->db
            ->where("phone", $user_phone)
            ->where("otp", $otp1)
            ->where("expires_at >=", date("Y-m-d H:i:s"))
            ->order_by("id", "DESC")
            ->get("driver_registration_otps")
            ->row();

        if (empty($otp_row)) {
            $this->response([
                "status" => false,
                "message" => "Invalid or expired OTP",
            ], REST_Controller::HTTP_OK);
            return;
        }

        $this->db->where("id", $otp_row->id)->update("driver_registration_otps", [
            "is_verified" => 1,
            "verified_at" => date("Y-m-d H:i:s"),
            "fcm_id" => $device_id,
        ]);

        $this->response([
            "status" => true,
            "message" => "OTP verified successfully. Please complete signup.",
            "data" => [
                "user_phone" => $user_phone,
                "otp_verified" => 1,
            ],
            "is_new_registration" => true,
        ], REST_Controller::HTTP_OK);
    }

    public function send_otp_driver_post()
    {
        $user_phone = strip_tags($this->post("user_phone"));

        if (empty($user_phone)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Mobile No. Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "Select * from driver_details where phone=$user_phone";
            $query = $this->db->query($sql);
            $data = $query->row();

            if (!empty($data)) {
                $is_active = $data->is_active;

                if ($is_active == 1) {
                    $otp = mt_rand(1000, 9999);
                    $data_otp = [
                        "otp" => $otp,
                    ];

                    $this->db->where("phone", $user_phone);
                    $this->db->update("driver_details", $data_otp);

                    $this->response(
                        [
                            "status" => true,

                            "message" => "Otp Verify Succesfully",

                            "otp" => $otp,
                            "user_phone" => $user_phone,
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,

                            "message" => "Driver Not Approve ! Contact For Admin",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Not Register Mobile No",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function driver_registration_post()
    {
        $user_fullname = strip_tags($this->post("user_fullname"));

        $user_email = strip_tags($this->post("user_email"));

        $user_phone = strip_tags($this->post("user_phone"));
        $car_no = strip_tags($this->post("car_no"));
        $car_type = strip_tags($this->post("trip_type"));
        $car_model = strip_tags($this->post("car_model"));
        $friends_code = strip_tags($this->post("friends_code"));

        $referral_code = mt_rand(1000, 9999);
        $firebaseToken = $this->post("firebaseToken");
        $bank_name = $this->post("bank_name");
        $account_number = $this->post("account_number");
        $ifsc_code = $this->post("ifsc_code");
        $gender = $this->post("gender");
        $dob = $this->post("dob");

        // $otp = mt_rand(1000, 9999);

        if (!empty($user_phone)) {
            $con1 = [
                "user_phone" => $user_phone,
            ];

            $userCount1 = $this->user->checkPhone_driver($con1);

            if ($userCount1 > 0) {
                $this->response(
                    [
                        "status" => false,

                        "message" => "The given phone number already exists.",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $otp = mt_rand(1000, 9999);

                $userData = [
                    "user_name" => $user_fullname,
                    "email" =>
                    isset($user_email) && !empty($user_email)
                        ? $user_email
                        : "",
                    "phone" => $user_phone,
                    "car_type" => $car_type,
                    "car_model" =>
                    isset($car_model) &&
                        $car_model != 0 &&
                        !empty($car_model)
                        ? $car_model
                        : "",
                    "car_no" => $car_no,
                    "otp" => $otp,
                    "bank_name" => $bank_name,
                    "gender" => $gender,
                    "dob" => $dob,
                    "account_number" => $account_number,
                    "ifsc_code" => $ifsc_code,
                    "referral_code" => $referral_code,
                    "friends_code" => $friends_code,
                    "device_id" => $firebaseToken,
                    "profile_status" => "0",
                    "new_driver" => "1",
                    "reject" => "0",
                ];

                if (!empty($_FILES["insurance"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";

                    $config["allowed_types"] = "gif|jpg|png|jpeg";

                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("insurance")) {
                        $error = ["error" => $this->upload->display_errors()];
                        //print_r( $error);die;
                        $image = "";
                    } else {
                        $image = $this->upload->data()["file_name"];

                        $userData["insurance"] = $image;
                    }
                }
                if (!empty($_FILES["user_image"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";

                    $config["allowed_types"] = "gif|jpg|png|jpeg";

                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("user_image")) {
                        $error = ["error" => $this->upload->display_errors()];
                        //print_r( $error);die;
                        $image = "";
                    } else {
                        $image = $this->upload->data()["file_name"];

                        $userData["user_image"] = $image;
                    }
                }

                if (!empty($_FILES["bank_chaque"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";

                    $config["allowed_types"] = "gif|jpg|png|jpeg";

                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("bank_chaque")) {
                        $error = ["error" => $this->upload->display_errors()];
                        //print_r( $error);die;
                        $image = "";
                    } else {
                        $image = $this->upload->data()["file_name"];

                        $userData["bank_chaque"] = $image;
                    }
                }

                if (!empty($_FILES["driving_licence_photo"]["name"])) {
                    $config["upload_path"] = "upload/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $config["max_size"] = 6000000;
                    $config["max_width"] = 45000;
                    $config["max_height"] = 45000;
                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("driving_licence_photo")) {
                        //$error = array('error' => $this->upload->display_errors());
                        $userData["driving_licence_photo"] = "";
                    } else {
                        $driving_licence_photo = $this->upload->data()["file_name"];
                        $userData["driving_licence_photo"] = $driving_licence_photo;
                    }
                }

                if (!empty($_FILES["pan_card"]["name"])) {
                    $config["upload_path"] = "uploads/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $config["max_size"] = 6000000;
                    $config["max_width"] = 45000;
                    $config["max_height"] = 45000;
                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("pan_card")) {
                        //$error = array('error' => $this->upload->display_errors());
                        $userData["pan_card"] = "";
                    } else {
                        $driving_licence_photo = $this->upload->data()["file_name"];
                        $userData["pan_card"] = $driving_licence_photo;
                    }
                }
                if (!empty($_FILES["aadhar_card"]["name"])) {
                    $config["upload_path"] = "uploads/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $config["max_size"] = 6000000;
                    $config["max_width"] = 45000;
                    $config["max_height"] = 45000;
                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("aadhar_card")) {
                        //$error = array('error' => $this->upload->display_errors());
                        $userData["aadhar_card"] = "";
                    } else {
                        $driving_licence_photo = $this->upload->data()["file_name"];
                        $userData["aadhar_card"] = $driving_licence_photo;
                    }
                }
                if (!empty($_FILES["vehical_imege"]["name"])) {
                    $config["upload_path"] = "uploads/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $config["max_size"] = 6000000;
                    $config["max_width"] = 45000;
                    $config["max_height"] = 45000;
                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("vehical_imege")) {
                        //$error = array('error' => $this->upload->display_errors());
                        $userData["vehical_imege"] = "";
                    } else {
                        $driving_licence_photo = $this->upload->data()["file_name"];
                        $userData["vehical_imege"] = $driving_licence_photo;
                    }
                }

                $insert = $this->db->insert("driver_details", $userData);

                $id = $this->db->insert_id();

                $this->db->select("*");

                $this->db->from("driver_details");

                $this->db->where("id", $id);

                $data = $this->db->get()->row();
                // Check if the user data is inserted

                $this->response(
                    [
                        "status" => true,

                        "message" => "Driver Registered Successfully ",

                        "data" => $data,
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            // Set the response and exit

            $this->response(
                [
                    "status" => false,

                    "message" => "Provide complete user info to add.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //get Profile

    public function get_profile_post()
    {
        $user_id = $this->post("user_id");

        $user_Data = $this->user->get_profile($user_id);

        if (!$user_Data) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User not found",
                ],
                REST_Controller::HTTP_OK
            );
            return;
        }

        $user_Data->image_path = base_url() . 'upload/customer_profiles/' . $user_Data->user_image;

        if ($user_Data->user_image) {
            $user_Data->user_image = base_url('upload/customer_profiles/' . $user_Data->user_image);
        } else {
            $user_Data->user_image = base_url('upload/customer_profiles/11452727.png');
            $user_Data->license_front_image = base_url('upload/customer_profiles/11452727.png');
            $user_Data->license_back_image =  base_url('upload/customer_profiles/11452727.png');
        }




        //print_r($this->db->last_query());die;
        if ($user_Data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get profile detail",
                    "data" => $user_Data,
                    // "image_path" =>"https://developmentalphawizz.com/taxi/upload/customer_profiles/",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }





    public function get_profile_driver_post()
    {
        $user_id = $this->post("user_id");

        $user_Data = $this->user->get_profile_driver($user_id);

        $sql = "Select avg(rating) as rating from driver_review where driver_id=$user_id";
        $query = $this->db->query($sql);
        $rating = $query->row_array();

        $sql = "Select * from notification_message where driver_id='$user_id' and noti_id='1'  order by id desc ";
        $query = $this->db->query($sql);
        $notification = $query->row_array();

        $rat = 0;
        if (!empty($rating)) {
            if (!empty($rating["rating"])) {
                $rat = $rating["rating"];
            }
        }
        //print_r($this->db->last_query());die;
        if ($user_Data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get profile detail",
                    "rating" => $rat,
                    "data" => $user_Data,
                    "notification" => $notification["message"],
                    "image_path" => base_url() . 'upload/customer_profiles/',
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }



    public function earnings_summary_post()
    {
        $driver_id = $this->post("driver_id");
        $period = $this->post("period"); // today, week, month
        $date = $this->post("date");

        if (empty($driver_id)) {
            $this->response([
                "status" => false,
                "message" => "Driver ID is required"
            ], REST_Controller::HTTP_OK);
        }

        $driver = $this->db->get_where("driver_details", ["id" => $driver_id])->row();
        if (!$driver) {
            $this->response([
                "status" => false,
                "message" => "Driver not found"
            ], REST_Controller::HTTP_OK);
        }

        $earnings_data = $this->get_earnings_data($driver_id, $period, $date);

        $this->response([
            "status" => true,
            "message" => "Earnings data fetched successfully",
            "data" => $earnings_data
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Get Driver Ride History
     * Method: POST
     */
    public function ride_history_post()
    {
        $driver_id = $this->post("driver_id");
        $limit = $this->post("limit") ?: 10;
        $offset = $this->post("offset") ?: 0;

        if (empty($driver_id)) {
            $this->response([
                "status" => false,
                "message" => "Driver ID is required"
            ], REST_Controller::HTTP_OK);
        }

        $ride_history = $this->get_ride_history($driver_id, $limit, $offset);

        $this->response([
            "status" => true,
            "message" => "Ride history fetched successfully",
            "data" => $ride_history
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Download Earnings Report
     * Method: POST
     */
    public function download_report_post()
    {
        $driver_id = $this->post("driver_id");
        $start_date = $this->post("start_date");
        $end_date = $this->post("end_date");

        if (empty($driver_id)) {
            $this->response([
                "status" => false,
                "message" => "Driver ID is required"
            ], REST_Controller::HTTP_OK);
        }

        $report_data = $this->generate_earnings_report($driver_id, $start_date, $end_date);

        $this->response([
            "status" => true,
            "message" => "Report generated successfully",
            "data" => $report_data
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Get Payment History
     * Method: POST
     */
    public function payment_history_post()
    {
        $driver_id = $this->post("driver_id");
        $limit = $this->post("limit") ?: 10;
        $offset = $this->post("offset") ?: 0;

        if (empty($driver_id)) {
            $this->response([
                "status" => false,
                "message" => "Driver ID is required"
            ], REST_Controller::HTTP_OK);
        }

        $payment_history = $this->get_payment_history($driver_id, $limit, $offset);

        $this->response([
            "status" => true,
            "message" => "Payment history fetched successfully",
            "data" => $payment_history
        ], REST_Controller::HTTP_OK);
    }


    private function get_earnings_data($driver_id, $period, $date)
    {
        $date_filter = $this->get_date_filter($period, $date);

        $settings = $this->db->get("settings")->row();
        $default_admin_commission = $settings->admin_commision ?? 10;
        $default_gst_rate = $settings->service_gst_charge ?? 18;

        $this->db->select("amount, admin_percentage, gst_charge");
        $this->db->from("bookingdetails");
        $this->db->where("driver_id", $driver_id);
        $this->db->where("accept_reject", 3);
        $this->db->where($date_filter, null, false);


        $bookings = $this->db->get()->result();


        $total_rides = count($bookings);
        $total_fare = 0;
        $total_commission = 0;
        $total_gst = 0;

        // foreach ($bookings as $booking) {
        //     $amount = (float)($booking->amount ?? 0);
        //     $total_fare += $amount;

        //     $commission_rate = (float)($booking->admin_percentage ?? 0);
        //     if ($commission_rate <= 0) {
        //         $commission_rate = $default_admin_commission;
        //     }

        //     $gst_rate = (float)($booking->gst_charge ?? 0);
        //     if ($gst_rate <= 0) {
        //         $gst_rate = $default_gst_rate;
        //     }

        //     $commission_for_ride = ($amount * $commission_rate) / 100;
        //     $gst_for_ride = ($commission_for_ride * $gst_rate) / 100;

        //     $total_commission += $commission_for_ride;
        //     $total_gst += $gst_for_ride;
        // }


        foreach ($bookings as $booking) {

            // Base Charge
            $base_charge = (float)($booking->amount ?? 0);
            $total_fare += $base_charge;

            // Commission %
            $commission_rate = (float)($booking->admin_percentage ?? 0);
            if ($commission_rate <= 0) {
                $commission_rate = $default_admin_commission;
            }

            // GST %
            $gst_rate = (float)($booking->gst_charge ?? 0);
            if ($gst_rate <= 0) {
                $gst_rate = $default_gst_rate;
            }

            // Admin Commission
            $commission_for_ride = ($base_charge * $commission_rate) / 100;

            // GST on (Base Charge + Commission)
            $gst_for_ride = (($base_charge + $commission_for_ride) * $gst_rate) / 100;

            $total_commission += $commission_for_ride;
            $total_gst += $gst_for_ride;
        }

        $net_earnings = $total_fare - $total_commission - $total_gst;

        $total_fare = round($total_fare, 2);
        $total_commission = round($total_commission, 2);
        $total_gst = round($total_gst, 2);
        $net_earnings = round($net_earnings, 2);

        $this->db->select("
        SUM(base_fare) as total_base_fare,
        SUM(gst_amount) as total_gst_amount,
        SUM(platfarm_charge) as total_platform_fee,
        SUM(night_charge) as total_night_charge
        ");
        $this->db->from("bookingdetails");
        $this->db->where("driver_id", $driver_id);
        $this->db->where("accept_reject", 3);
        $this->db->where($date_filter);
        $rides_data = $this->db->get()->row();

        return [
            "driver_info" => [
                "driver_name" => $this->get_driver_name($driver_id),
                "period" => $period,
                "date" => $date
            ],
            "summary" => [
                "total_rides" => (int)$total_rides,
                "total_fare_collected" => number_format((float)($total_fare ?? 0), 2),
                "admin_commission" => [
                    "default_rate" => number_format((float)($default_admin_commission ?? 0), 2),
                    "amount" => number_format((float)($total_commission ?? 0), 2)
                ],
                "gst" => [
                    "default_rate" => number_format((float)($default_gst_rate ?? 0), 2),
                    "amount" => number_format((float)($total_gst ?? 0), 2)
                ],
                "net_earnings" => number_format((float)($net_earnings ?? 0), 2)
            ],
            "breakdown" => [
                "base_fare" => number_format((float)($rides_data->total_base_fare ?? 0), 2),
                "gst_amount" => number_format((float)($rides_data->total_gst_amount ?? 0), 2),
                "platform_fee" => number_format((float)($rides_data->total_platform_fee ?? 0), 2),
                "night_charge" => number_format((float)($rides_data->total_night_charge ?? 0), 2)
            ]
        ];
    }






    private function get_ride_history($driver_id, $limit, $offset)
    {
        $this->db->select("
            b.uneaque_id,
            b.pickup_address,
            b.drop_address,
            b.amount,
            b.base_fare,
            b.gst_amount,
            b.platfarm_charge,
            b.night_charge,
            b.created_date,
            b.booking_time,
            u.username as customer_name,
            cm.car_model,
            cm.transmission_type,
            tt.type as trip_type
        ");
        $this->db->from("bookingdetails b");
        $this->db->join("userdetails u", "u.id = b.user_id", "left");
        $this->db->join("car_model cm", "cm.id = b.vehicle_id", "left");
        $this->db->join("trip_types tt", "tt.id = b.trip_id", "left");
        $this->db->where("b.driver_id", $driver_id);
        $this->db->where("b.accept_reject", 3);
        $this->db->order_by("b.uneaque_id", "DESC");
        $this->db->limit($limit, $offset);

        $rides = $this->db->get()->result();

        $formatted_rides = [];
        foreach ($rides as $ride) {
            $formatted_rides[] = [
                "trip_id" => $ride->uneaque_id,
                "customer_name" => $ride->customer_name,
                "pickup_address" => $ride->pickup_address,
                "drop_address" => $ride->drop_address,
                "total_amount" => (float)$ride->amount,
                "breakdown" => [
                    "base_fare" => (float)$ride->base_fare,
                    "gst" => (float)$ride->gst_amount,
                    "platform_fee" => (float)$ride->platfarm_charge,
                    "night_charge" => (float)$ride->night_charge
                ],
                "vehicle" => $ride->car_model,
                "transmission_type" => $ride->transmission_type,
                "trip_type" => $ride->trip_type,
                "booking_date" => date("d M Y", strtotime($ride->created_date)),
                "booking_time" => $ride->booking_time
            ];
        }

        return $formatted_rides;
    }

    private function get_payment_history($driver_id, $limit, $offset)
    {
        $this->db->select("
            ph.*,
            b.uneaque_id
        ");
        $this->db->from("payment_history ph");
        $this->db->join("bookingdetails b", "b.id = ph.booking_id", "left");
        $this->db->where("ph.driver_id", $driver_id);
        $this->db->order_by("ph.payment_date", "DESC");
        $this->db->limit($limit, $offset);

        return $this->db->get()->result();
    }

    private function generate_earnings_report($driver_id, $start_date, $end_date)
    {
        $this->db->select("
            b.uneaque_id,
            b.pickup_address,
            b.drop_address,
            b.amount,
            b.base_fare,
            b.gst_amount,
            b.platfarm_charge,
            b.night_charge,
            b.created_date,
            u.username as customer_names,
            cm.transmission_type,
            cm.car_model
        ");
        $this->db->from("bookingdetails b");
        $this->db->join("userdetails u", "u.id = b.user_id", "left");
        $this->db->join("car_model cm", "cm.id = b.vehicle_id", "left");
        $this->db->where("b.driver_id", $driver_id);
        $this->db->where("b.accept_reject", 3);

        if ($start_date && $end_date) {
            $this->db->where("DATE(b.created_date) >=", $start_date);
            $this->db->where("DATE(b.created_date) <=", $end_date);
        }

        $this->db->order_by("b.created_date", "DESC");

        $report_data = $this->db->get()->result();

        $totals = [
            'total_rides' => count($report_data),
            'total_earnings' => 0,
            'total_base_fare' => 0,
            'total_gst' => 0,
            'total_platform_fee' => 0,
            'total_night_charge' => 0
        ];

        foreach ($report_data as $ride) {
            $totals['total_earnings'] += $ride->amount;
            $totals['total_base_fare'] += $ride->base_fare;
            $totals['total_gst'] += $ride->gst_amount;
            $totals['total_platform_fee'] += $ride->platfarm_charge;
            $totals['total_night_charge'] += $ride->night_charge;
        }

        return [
            'report_period' => [
                'start_date' => $start_date,
                'end_date' => $end_date
            ],
            'totals' => $totals,
            'rides' => $report_data
        ];
    }

    private function get_date_filter($period = null, $date = null)
    {
        $column = "created_date";
        $filters = [];

        if (!empty($period)) {
            switch ($period) {
                case 'today':
                    $filters[] = "DATE($column) = CURDATE()";
                    break;
                case 'week':
                    $filters[] = "YEARWEEK($column, 1) = YEARWEEK(CURDATE(), 1)";
                    break;
                case 'month':
                    $filters[] = "MONTH($column) = MONTH(CURDATE()) AND YEAR($column) = YEAR(CURDATE())";
                    break;
            }
        }

        if (!empty($date)) {
            $safe_date = $this->db->escape($date);
            $filters[] = "DATE($column) = {$safe_date}";
        }

        if (empty($filters)) {
            $filters[] = "DATE($column) = CURDATE()";
        }

        return implode(' AND ', $filters);
    }

    private function get_driver_name($driver_id)
    {
        $driver = $this->db->select("user_name")->from("driver_details")->where("id", $driver_id)->get()->row();
        return $driver->user_name ?? "Unknown Driver";
    }



    //Otp Verify
    public function otp_varify_post()
    {
        $user_phone = $this->post("user_phone");
        $otp = $this->post("otp");
        $device_id = $this->post("firebaseToken");
        $available = $this->user->checkotp_new($otp, $user_phone);

        // $otp = rand(1111, 9999);
        if (!$available) {
            // Set the response and exit
            $this->response(
                [
                    "status" => false,
                    "message" => "Invaild otp.",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $data = ["otp" => $otp, 'device_id' => $device_id];
            $where_data = array('mobile' => $user_phone);
            $show_info = $this->user->updateData(
                "userdetails",
                $data,
                $where_data
            );


            $this->db->select("*");

            $this->db->from("userdetails");

            $this->db->where("mobile", $user_phone);

            $res = $this->db->get()->row();


            if ($res) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "Login successfully",
                        "data" => $res,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                // echo $Link;
                $this->response(
                    [
                        "status" => false,
                        "message" => "Unable to verify otp ",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function driver_otp_verify_post()
    {
        $user_id = $this->post("user_id");
        $otp = $this->post("otp");
        $available = $this->user->checkotp($otp, $user_id);

        if (!$available) {
            // Set the response and exit
            $this->response(
                [
                    "status" => false,
                    "message" => "Otp not verify ",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "otp verify",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function send_otp_post()
    {
        $mobile = $this->post("mobile_number");

        $user_phone = $this->user->checkotp1($mobile);

        if (!empty($user_phone)) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Otp Send successfully",
                    "otp" => $user_phone["otp"],
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            // echo $Link;
            $this->response(
                [
                    "status" => false,
                    "message" => "Unable to verify otp ",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function check_mobile_post()
    {
        $mobile = $this->post("mobile");



        if ($this->user->is_user_registered($mobile)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User already registered",
                ],
                REST_Controller::HTTP_OK
            );
            return;
        }

        $otp = rand(1000, 9999);


        $this->response(
            [
                "status" => true,
                "message" => "Otp sent successfully",
                "otp" => $otp,
            ],
            REST_Controller::HTTP_OK
        );
    }


    //Login API

    // public function login_post()
    // {
    //     $user_phone = $this->post("user_phone");
    //     $email = $this->post("email");
    //     $password = $this->post("password");

    //     $firebaseToken = $this->input->post("firebaseToken");

    //     $otp = rand(1111, 9999);

    //     if (!empty($user_phone)) {
    //         $where_data = ["mobile" => $user_phone];
    //         $data = ["user_gcm_code" => $firebaseToken, 'otp' => $otp];
    //         $show_info = $this->user->updateData("userdetails", $data, $where_data);

    //         $this->db->select("*");
    //         $this->db->from("userdetails");
    //         $this->db->where("mobile", $user_phone);
    //         $user = $this->db->get()->row();

    //         if ($user) {
    //             if ($user->is_active == 1) {

    //                 $user_id = $user->id;
    //                 $updateToken = $this->user->updateFirebaseForCustomer($user_id,   $firebaseToken);
    //                 $this->db->select("*");
    //                 $this->db->from("userdetails");
    //                 $this->db->where("id", $user_id);
    //                 $query = $this->db->get()->row();

    //                 $this->response(
    //                     [
    //                         "status" => true,
    //                         "message" => "OTP Send Successfully",
    //                         "data" => $otp,
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             } else {
    //                 $this->response(
    //                     [
    //                         "status" => false,
    //                         "message" => "Inactive User, Please wait for at least 2 hours, it will be activated by administrator.",
    //                         "data" => "",
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             }
    //         } else {
    //             $this->response(
    //                 [
    //                     "status" => false,
    //                     "message" => "Mobile Number Is Not Registered",
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         }
    //     } else {
    //         if (!empty($email)) {
    //             $data =  $this->user->checkUserlogin($email);
    //             //   if (!empty($data['id])) {
    //             //     $where_data = ["id" => $data['id]];
    //             //     $data = ["user_gcm_code" => $firebaseToken];
    //             //     $show_info = $this->user->updateData(
    //             //         "userdetails",
    //             //         $data,
    //             //         $where_data
    //             //     );
    //             // }
    //             // print_r($data['password']);echo'<br>';
    //             // print_r(md5($password));die;
    //             if (!empty($data)) {
    //                 if ($data['is_active'] == 1) {

    //                     if ($data['password'] == md5($password)) {
    //                         $updateToken = $this->user->updateFirebaseForCustomer(
    //                             $data['id'],
    //                             $firebaseToken
    //                         );
    //                         $this->response(
    //                             [
    //                                 "status" => true,
    //                                 "message" => "Login Successfully",
    //                                 "data" => $data,
    //                             ],
    //                             REST_Controller::HTTP_OK
    //                         );
    //                     } else {
    //                         $this->response(
    //                             [
    //                                 "status" => false,
    //                                 "message" => "The Password Is Wrong",
    //                             ],
    //                             REST_Controller::HTTP_OK
    //                         );
    //                     }
    //                 } else {
    //                     $this->response(
    //                         [
    //                             "status" => false,
    //                             "message" => "Inactive User ,Please wait for at least 2 hours, it will be activated by administrator.",
    //                             "data" => "",
    //                         ],
    //                         REST_Controller::HTTP_OK
    //                     );
    //                 }
    //             } else {
    //                 $this->response(
    //                     [
    //                         "status" => false,
    //                         "message" => "User Not Exits",
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             }
    //         } else {
    //             $this->response(
    //                 [
    //                     "status" => false,
    //                     "message" => "Not Send Data",

    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         }
    //     }
    // }

    // public function login_post()
    // {
    //     $user_phone = $this->post("user_phone");
    //     $email = $this->post("email");
    //     $password = $this->post("password");
    //     $firebaseToken = $this->input->post("firebaseToken");

    //     $otp = rand(1111, 9999);

    //     if (!empty($user_phone)) {
    //         $where_data = ["mobile" => $user_phone];
    //         $data = ["user_gcm_code" => $firebaseToken, 'otp' => $otp];

    //         // Check if the user with this phone number already exists
    //         $this->db->select("*");
    //         $this->db->from("userdetails");
    //         $this->db->where("mobile", $user_phone);
    //         $user = $this->db->get()->row();

    //         if ($user) {
    //             if ($user->is_active == 1) {
    //                 $user_id = $user->id;
    //                 $updateToken = $this->user->updateFirebaseForCustomer($user_id, $firebaseToken, $otp);
    //                 $this->db->select("*");
    //                 $this->db->from("userdetails");
    //                 $this->db->where("id", $user_id);
    //                 $query = $this->db->get()->row();

    //                 $this->response(
    //                     [
    //                         "status" => true,
    //                         "message" => "OTP Send Successfully",
    //                         "data" => $otp,
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             } else {
    //                 $this->response(
    //                     [
    //                         "status" => false,
    //                         "message" => "Inactive User, Please wait for at least 2 hours, it will be activated by administrator.",
    //                         "data" => "",
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             }
    //         } else {
    //             $password_hash = md5($password);

    //             $new_user_data = [
    //                 "mobile" => $user_phone,
    //                 // "email" => $email,
    //                 // "password" => $password_hash,
    //                 "user_gcm_code" => $firebaseToken,
    //                 "otp" => $otp,
    //                 // "is_active" => 1, 
    //             ];

    //             $insert_id = $this->db->insert("userdetails", $new_user_data);

    //             if ($insert_id) {
    //                 $this->response(
    //                     [
    //                         "status" => true,
    //                         "message" => " OTP sent to your phone",
    //                         "data" => $otp,
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             } else {
    //                 $this->response(
    //                     [
    //                         "status" => false,
    //                         "message" => "Registration Failed, Please try again later.",
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             }
    //         }
    //     } elseif (!empty($email)) {
    //         $data = $this->user->checkUserlogin($email);

    //         if (!empty($data)) {
    //             if ($data['is_active'] == 1) {
    //                 if ($data['password'] == md5($password)) {
    //                     $updateToken = $this->user->updateFirebaseForCustomer($data['id'], $firebaseToken);
    //                     $this->response(
    //                         [
    //                             "status" => true,
    //                             "message" => "Login Successfully",
    //                             "data" => $data,
    //                         ],
    //                         REST_Controller::HTTP_OK
    //                     );
    //                 } else {
    //                     $this->response(
    //                         [
    //                             "status" => false,
    //                             "message" => "The Password Is Wrong",
    //                         ],
    //                         REST_Controller::HTTP_OK
    //                     );
    //                 }
    //             } else {
    //                 $this->response(
    //                     [
    //                         "status" => false,
    //                         "message" => "Inactive User, Please wait for at least 2 hours, it will be activated by administrator.",
    //                         "data" => "",
    //                     ],
    //                     REST_Controller::HTTP_OK
    //                 );
    //             }
    //         } else {
    //             $this->response(
    //                 [
    //                     "status" => false,
    //                     "message" => "User Does Not Exist",
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         }
    //     } else {
    //         $this->response(
    //             [
    //                 "status" => false,
    //                 "message" => "No Data Provided",
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     }
    // }


    public function login_post()
    {
        $user_phone = $this->post("user_phone");
        $email = $this->post("email");
        $password = $this->post("password");
        $firebaseToken = $this->input->post("firebaseToken");

        $otp = rand(1111, 9999);

        if (!empty($user_phone)) {
            $this->db->select("*");
            $this->db->from("userdetails");
            $this->db->where("mobile", $user_phone);
            $user = $this->db->get()->row();

            if ($user) {
                if ($user->is_active == 1) {
                    $user_id = $user->id;

                    $this->user->updateFirebaseForCustomer($user_id, $firebaseToken, $otp);

                    $this->response(
                        [
                            "status" => true,
                            "message" => "OTP sent successfully.",
                            "data" => $otp,
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,
                            "message" => "Inactive user. Please wait for at least 2 hours. It will be activated by the administrator.",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "User not found. Please register.",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } elseif (!empty($email)) {
            $data = $this->user->checkUserlogin($email);

            if (!empty($data)) {
                if ($data['is_active'] == 1) {
                    if ($data['password'] == md5($password)) {
                        $this->user->updateFirebaseForCustomer($data['id'], $firebaseToken);

                        $this->response(
                            [
                                "status" => true,
                                "message" => "Login successful.",
                                "data" => $data,
                            ],
                            REST_Controller::HTTP_OK
                        );
                    } else {
                        $this->response(
                            [
                                "status" => false,
                                "message" => "Incorrect password.",
                            ],
                            REST_Controller::HTTP_OK
                        );
                    }
                } else {
                    $this->response(
                        [
                            "status" => false,
                            "message" => "Inactive user. Please wait for at least 2 hours. It will be activated by the administrator.",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "User not found. Please register.",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "No data provided.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }





    public function forgotPassword_post()
    {
        $email = $this->post("user_email");

        $available = $this->user->checkEmailAvailable($email);

        if (!$available) {
            // Set the response and exit

            $this->response(
                [
                    "status" => false,

                    "message" => "Unknown Email Address.",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $from_email = "info@alphawizztest.tk";
            $password = generateRandomString(8);
            $userdata = $this->dynamic_model->getdatafromtable("userdetails", [
                "email" => $email,
            ]);
            $user_fullname = !empty($userdata[0]["username"])
                ? $userdata[0]["username"]
                : "";

            $user_email = $userdata[0]["email"];

            $user_fullname = $userdata[0]["username"];

            $user_phone = $userdata[0]["mobile"];

            $to = $user_email;
            $subject = "Your Profile Updated";
            $msg = "Changes your Profile";
            // $headers = "From: $from_email" . "\r\n" .
            // "CC: info@dreamshelters.co.in";
            //Load email library

            $txt =
                '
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
                                              <h1 style="color:#1e1e2d; font-weight:400; margin:0;font-size:32px;font-family:"Rubik",sans-serif;">Your Password Change Succesfully</h1>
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
                                                              User Fullname:</td>
                                                          <td
                                                              style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                             ' .
                $user_fullname .
                '</td>
                                                      </tr>
                                                      <tr>
                                                          <td
                                                              style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                              User Email:</td>
                                                          <td
                                                              style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                              ' .
                $user_email .
                '</td>
                                                      </tr>

                                                      <tr>
                                                      <td
                                                          style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                          User Phone:</td>
                                                      <td
                                                          style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                          ' .
                $user_phone .
                '</td>
                                                  </tr>


                                                  <tr>
                                                  <td
                                                      style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                      User Password:</td>
                                                  <td
                                                      style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                      ' .
                $password .
                '</td>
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
            $headers .=
                "From: $from_email" . "\r\n" . "CC: info@dreamshelters.co.in";

            if (mail($to, $subject, $txt, $headers)) {
                $upWhere = ["email" => $email];

                $updateData = ["password" => md5($password)];

                $this->dynamic_model->updateRowWhere(
                    "userdetails",
                    $upWhere,
                    $updateData
                );

                $this->response(
                    [
                        "status" => true,

                        "message" =>
                        "New Password  has been sent in your email.please check!",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "Unable To Send Email ",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function generateOtp_post()
    {
        $user_phone = $this->post("user_phone");

        $user = $this->LoginApiModel->checkPhoneNumber($user_phone);

        if (!$user) {
            $this->response(
                [
                    "status" => false,

                    "message" => "Phone number not Exist.",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            // $this->session->set_userdata('mob',$phone_number);

            $otp = rand(1000, 9999);

            // $ch = curl_init();

            // curl_setopt($ch, CURLOPT_URL, "http://trans.smsfresh.co/api/sendmsg.php?user=Live7update&pass=123456&sender=LIVUPD&phone=".$phone_number."&text=".$otp."&priority=ndnd&stype=normal");

            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

            // $output = curl_exec($ch);

            // curl_close($ch);

            // $id = "YOUR_TWILIO_ACCOUNT_SID";

            // $token = "816246d89725a9d89fe40c71aede2337";

            $id = "YOUR_TWILIO_ACCOUNT_SID";

            $token = "213499a8a22c87d6eb43fd132778cde9";

            $url = "https://api.twilio.com/2010-04-01/Accounts/$id/SMS/Messages";

            $from = "+56964590221";

            // $from = "2058096158";

            $to = $user_phone; // twilio trial verified number

            $body =
                "Hi, you otp code is " .
                $otp .
                " Please don't share with any one";

            $data = [
                "From" => $from,

                "To" => $to,

                "Body" => $body,
            ];

            $post = http_build_query($data);

            $x = curl_init($url);

            curl_setopt($x, CURLOPT_POST, true);

            curl_setopt($x, CURLOPT_RETURNTRANSFER, true);

            curl_setopt($x, CURLOPT_SSL_VERIFYPEER, false);

            curl_setopt($x, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

            curl_setopt($x, CURLOPT_USERPWD, "$id:$token");

            curl_setopt($x, CURLOPT_POSTFIELDS, $post);

            $y = curl_exec($x);

            //print_r($y); die();

            curl_close($x);

            $array_data = ["otp" => $otp, "user_phone" => $user_phone];

            $this->LoginApiModel->UpdateOtp($array_data);

            $this->response(
                [
                    "status" => true,

                    "message" => "Your Otp is Valid for 60 seconds",

                    "otp" => $otp,

                    "phone_number" => $user_phone,
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // resend otp

    public function resendOtp_post()
    {
        $user_phone = $this->post("user_phone");

        $user = $this->LoginApiModel->checkPhoneNumber($user_phone);

        if (!$user) {
            $this->response(
                [
                    "status" => false,

                    "message" => "Phone Number Not Exist.",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            // $this->session->set_userdata('mob',$phone_number);

            $otp = rand(1000, 9999);

            $userdata = $this->dynamic_model->getdatafromtable("registers", [
                "user_phone" => $user_phone,
            ]);
            $user_fullname = !empty($userdata[0]["user_fullname"])
                ? $userdata[0]["user_fullname"]
                : "";

            $user_email = !empty($userdata[0]["user_email"])
                ? $userdata[0]["user_email"]
                : "";
            header("Content-Type: text/html");

            $subject = " Resend OTP Verification Code";

            $outlook_email = explode("@", $user_email);
            if (
                !empty($outlook_email[1] && $outlook_email[1] == "outlook.com")
            ) {
                $body =
                    'Welcome to MainMenu!
              Dear,' .
                    $user_fullname .
                    '
              Your OTP Code is ' .
                    $otp .
                    " Please dont share with any one";
            } else {
                $body =
                    "Welcome to MainMenu <br>Dear," .
                    $user_fullname .
                    " <br>Your OTP Code is " .
                    $otp .
                    " Please dont share with any one";
            }

            $where = ["user_phone" => $user_phone];
            $update_data = ["otp" => $otp];
            $this->dynamic_model->updateRowWhere(
                "registers",
                $where,
                $update_data
            );
            sendEmailCI($user_email, "", $subject, $body);

            $this->response(
                [
                    "status" => true,

                    "message" => "Your Otp is Valid for 60 seconds",

                    "otp" => $otp,

                    "phone_number" => $user_phone,
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function otpVarification_post()
    {
        $otp1 = $this->post("otp");

        $phone_number = $this->post("user_phone");

        $query = $this->db->query(
            "SELECT * FROM registers where user_phone='" . $phone_number . "'"
        );

        $row = $query->row();

        // print_r($row->phone_number); die();

        // $checkPhone = $row[0]->phone_number;

        //print_r($checkPhone); die();

        if ($row) {
            $this->response(
                [
                    "status" => true,

                    "data" => $row,

                    "message" => "Correct phone number",
                ],
                REST_Controller::HTTP_OK
            );

            $session = $this->session->userdata("session_" . $otp1);

            if (!empty($row->otp)) {
                if ($otp1 != "1234") {
                    if ($row->otp == $otp1) {
                        $where = ["user_phone" => $phone_number];

                        $update_data = ["otp_status" => 1];

                        $this->dynamic_model->updateRowWhere(
                            "registers",
                            $where,
                            $update_data
                        );

                        $this->response(
                            [
                                "status" => true,

                                "data" => $row,

                                "message" => "Correct Otp",
                            ],
                            REST_Controller::HTTP_OK
                        );

                        $this->session->unset_userdata(
                            "session_" . $phone_number
                        );
                    } else {
                        $this->response(
                            [
                                "status" => false,

                                "message" => "Incorrect otp",
                                "data" => json_decode("{}"),
                            ],
                            REST_Controller::HTTP_OK
                        );
                    }
                } else {
                    $where = ["user_phone" => $phone_number];

                    $update_data = ["otp_status" => 1];

                    $this->dynamic_model->updateRowWhere(
                        "registers",
                        $where,
                        $update_data
                    );

                    $this->response(
                        [
                            "status" => true,

                            "data" => $row,

                            "message" => "Correct Otp",
                        ],
                        REST_Controller::HTTP_OK
                    );

                    $this->session->unset_userdata("session_" . $phone_number);
                }
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "Incorrect otp",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Incorrect otp or phone number",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //Change password Api

    //Profile Update Api

    public function editProfile_post()
    {

        $user_id = $this->post("user_id");
        $user_fullname = $this->post("user_fullname");

        $user_phone = $this->post("user_phone");

        $user_email = $this->post("user_email");

        $address = $this->post("address");

        $city = $this->post("city");

        $state = $this->post("state");

        $country = $this->post("country");

        $pincode = $this->post("pincode");

        $rc_number = $this->post("rc_number");

        $editProfile = [
            "user_id" => $user_id,
            "user_fullname" => $user_fullname,
            "user_email" => $user_email,
            "user_phone" => $user_phone,
            "address" => $address,
            "city" => $city,
            "state" => $state,
            "country" => $country,
            "rc_number" => $rc_number,
            "pincode" => $pincode,
        ];

        if (!empty($_FILES["user_image"]["size"]) > 0) {
            $config["upload_path"] = "./uploads";

            $config["allowed_types"] = "gif|jpg|png|jpeg";

            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("user_image")) {
                $error = ["error" => $this->upload->display_errors()];

                $image = "";
            } else {
                $image = $this->upload->data()["file_name"];

                $editProfile["user_image"] = $image;
            }
        }

        $con = [
            "user_email" => $user_email,
        ];

        $con1 = [
            "user_phone" => $user_phone,
        ];

        $userCount = $this->user->checkEmail($con);

        $userCount1 = $this->user->checkPhone($con1);

        $where = ["user_id" => $user_id];

        $this->user->updateProfile("registers", $editProfile, $where);

        $query = $this->db->query(
            "SELECT * FROM registers where user_id='" . $user_id . "'"
        );

        $data = $query->row();

        if ($data) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Updated Profile Successfully",

                    "data" => $data,

                    "image_path" => "/AlphaGroceryGold/api/uploads",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Something Went Wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //All Category API

    public function array_unique_deep($array, $key)
    {
        $values = [];

        foreach ($array as $k1 => $row) {
            foreach ($row as $k2 => $v) {
                if ($k2 == $key) {
                    $values[$k1] = $v;

                    continue;
                }
            }
        }

        return array_unique($values);
    }

    // all products

    public function allProducts_post()
    {
        $farmer_id = $this->post("farmer_id");

        $product_name = $this->post("product_name");

        $availability = $this->post("availability");

        $user_id = $this->post("user_id");

        $where = [
            "farmer_id" => $farmer_id,
            "product_name" => $product_name,
            "availability" => $availability,
        ];

        $getProducts = $this->CategoryModel->getAllProducts($where);

        if (!empty($getProducts)) {
            foreach ($getProducts as $key) {
                $checkWishlistSt = $this->db
                    ->query(
                        'SELECT * FROM wishlists WHERE user_id ="' .
                            $user_id .
                            '" AND product_id ="' .
                            $key["product_id"] .
                            '"'
                    )
                    ->row();

                if ($checkWishlistSt) {
                    $wishStatus = $checkWishlistSt->wishlist_status;
                } else {
                    $wishStatus = "0";
                }

                if (!empty($key["thumbnails_image"])) {
                    $thumb = $key["thumbnails_image"];
                } else {
                    $thumb = "";
                }

                $product_data[] = [
                    "product_id" => $key["product_id"],

                    "product_name" => $key["product_name"],

                    "product_description" => $key["product_description"],

                    "product_image" => $key["product_image"],

                    "thumb_image" => $thumb,

                    // 'thumb_image'=> ($key['thumbnails_image'])?$key['thumbnails_image']:"",

                    "in_stock" => $key["in_stock"],

                    "discount_price" => $key["discount_price"],

                    "off_percentage" => $key["off_percentage"],

                    "price" => $key["price"],

                    "volume" => $key["volume"],

                    "quantity" => $key["quantity"],

                    "net_weight" => $key["net_weight"],

                    "wishlist_status" => $wishStatus,
                ];
            }

            $this->response(
                [
                    "status" => true,

                    "message" => "get productslist successfully",

                    "data" => $product_data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function review_cou($pro_id)
    {
        $query = $this->db->query(
            "select count(`products_id`) as pro_count from product_rating where products_id=$pro_id"
        );

        $cou = $query->row();

        return $cou->pro_count;
    }

    //get product by category

    public function getProductByCategory_post()
    {
        $category_id = $this->post("category_id");

        //$category_id = $this->post('category_id');

        $productResult = $this->CategoryModel->getProductByCategory(
            $category_id
        );
        // print_r($this->db->last_query());die;

        //$productResult = $this->CategoryModel->getByCategorybanner($category_id);

        if (!empty($productResult)) {
            foreach ($productResult as $key) {
                $checkWishlistSt = $this->db
                    ->query(
                        'SELECT * FROM wishlists  WHERE product_id ="' .
                            $key["product_id"] .
                            '"'
                    )
                    ->row();

                if ($checkWishlistSt) {
                    $wishStatus = $checkWishlistSt->wishlist_status;
                } else {
                    $wishStatus = "0";
                }

                $product_price = !empty($key["price"]) ? $key["price"] : "0";
                $discount_price = !empty($key["discount_price"])
                    ? $key["discount_price"]
                    : "0";
                $discount_type = $key["discount_type"];
                //print_r($discount_type);die;

                if (empty($discount_price)) {
                    $new_price = $product_price;
                } else {
                    if ($discount_type == "percent") {
                        $f_save_price =
                            ($product_price * $discount_price) / 100;
                        $new_price = $product_price - $f_save_price;
                    } else {
                        $new_price = $product_price - $discount_price;
                    }
                }

                $product_id = $key["product_id"];

                if ($product_id) {
                    $review_data = $this->CategoryModel->get_ReviewProduct(
                        $product_id
                    );
                }

                $product_description = $key["product_description"];

                $pro_cat_banner_img = $key["pro_cat_banner"];
                $data[] = [
                    "product_id" => $key["product_id"],

                    "product_name" => $key["product_name"],

                    "product_description" => $product_description,

                    "product_image" => $key["product_image"],

                    "in_stock" => $key["in_stock"],

                    "price" => $key["price"],

                    "discount_price" => $key["discount_price"],

                    "discount_type" => $key["discount_type"],

                    "off_percentage" => $key["off_percentage"],

                    "quantity" => $key["quantity"],

                    "volume" => $key["volume"],

                    "net_weight" => $key["net_weight"],

                    "unit_name" => $key["unit_name"],

                    "unit_size" => $key["unit_size"],

                    "rating" => $key["rating"],

                    "comment" => $key["comment"],

                    "new_price" => $new_price,

                    /*'review_data'=> $review_data,*/

                    "wishlist_status" => $wishStatus,
                    "rating" => $this->review_cou($key["product_id"]),
                ];
            }
            if ($pro_cat_banner_img != "") {
                $pro_cat_banner_img = $pro_cat_banner_img;
            } else {
                $pro_cat_banner_img = "upload-default.jpg";
            }
            $this->response(
                [
                    "status" => true,

                    "message" => "get products successfully",
                    "product_benner" => $pro_cat_banner_img,
                    "product_benner_path" => "/uploads/category",
                    "data" => $data,

                    "image_path" => "/uploads",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //single product description

    public function singleProductDescription_old_post()
    {
        $product_id = $this->post("product_id");

        $user_id = $this->post("user_id");

        $singleProductDesc = $this->CategoryModel->singleProductDescription(
            $product_id
        );

        if (!empty($singleProductDesc)) {
            foreach ($singleProductDesc as $key) {
                $checkWishlistSt = $this->db
                    ->query(
                        'SELECT * FROM wishlists WHERE user_id ="' .
                            $user_id .
                            '" AND product_id ="' .
                            $key["product_id"] .
                            '"'
                    )
                    ->row();

                if ($checkWishlistSt) {
                    $wishStatus = $checkWishlistSt->wishlist_status;
                } else {
                    $wishStatus = "0";
                }

                $avg_rating = $key["ROUND(AVG(rating))"];

                $userdata = $this->dynamic_model->getdatafromtable(
                    "registers",
                    ["user_id" => $key["uid"]]
                );

                $user_name = !empty($userdata[0]["user_fullname"])
                    ? $userdata[0]["user_fullname"]
                    : "";

                $user_image = !empty($userdata[0]["user_image"])
                    ? $userdata[0]["user_image"]
                    : "";

                $address = !empty($userdata[0]["address"])
                    ? $userdata[0]["address"]
                    : "";

                $review = !empty($key["review"]) ? $key["review"] : "";

                $rating = !empty($key["rating"]) ? $key["rating"] : "";

                $date = !empty($key["date"]) ? $key["date"] : "";

                $p_ave_rating = get_avg_rating($key["product_id"], 2);

                $data[] = [
                    "product_id" => $key["product_id"],

                    "product_name" => $key["product_name"],

                    "availability_date" => $key["availability"],

                    "restaurant_id" => $key["farmer_id"],

                    "seller_name" => $key["user_name"],

                    "Review_details" => [
                        [
                            "review" => $review,
                            "rating" => $rating,
                            "username" => $user_name,
                            "date" => $date,
                            "user_image" => $user_image,
                            "address" => $address,
                        ],
                    ],

                    "product_description" => $key["product_description"],

                    "product_image" => $key["product_image"],

                    "in_stock" => $key["in_stock"],

                    "price" => $key["price"],

                    "discount_price" => $key["discount_price"],

                    "off_percentage" => $key["off_percentage"],

                    "quantity" => $key["quantity"],

                    "net_weight" => $key["net_weight"],

                    "volume" => $key["volume"],

                    "wishlist_status" => $wishStatus,

                    "average_rating" => "$p_ave_rating",

                    "review_count" => $key["COUNT(review)"],
                ];
            }

            $this->response(
                [
                    "status" => true,

                    "message" => "get single product data successfully",

                    "Product" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function singleProductDescription_post()
    {
        $product_id = $this->post("product_id");

        $user_id = $this->post("user_id");

        $singleProductDesc = $this->CategoryModel->singleProductDescription(
            $product_id
        );

        // print_r($singleProductDesc);die;

        if (!empty($singleProductDesc)) {
            foreach ($singleProductDesc as $key) {
                $checkWishlistSt = $this->db
                    ->query(
                        'SELECT * FROM wishlists WHERE user_id ="' .
                            $user_id .
                            '" AND product_id ="' .
                            $key["product_id"] .
                            '"'
                    )
                    ->row();

                if ($checkWishlistSt) {
                    $wishStatus = $checkWishlistSt->wishlist_status;
                } else {
                    $wishStatus = "0";
                }

                $rating_details = [];

                $review_count = "0";

                $product_rating = $this->dynamic_model->getdatafromtable(
                    "product_rating",
                    ["product_id" => $key["product_id"]]
                );

                if (!empty($product_rating)) {
                    $review_count = count($product_rating);

                    foreach ($product_rating as $value) {
                        $userdata = $this->dynamic_model->getdatafromtable(
                            "registers",
                            ["user_id" => $value["user_id"]]
                        );

                        $user_name = !empty($userdata[0]["user_fullname"])
                            ? $userdata[0]["user_fullname"]
                            : "";

                        $user_image = !empty($userdata[0]["user_image"])
                            ? $userdata[0]["user_image"]
                            : "";

                        $address = !empty($userdata[0]["address"])
                            ? $userdata[0]["address"]
                            : "";

                        $rating_details[] = [
                            "review" => $value["comment"],
                            "rating" => $value["rating"],
                            "username" => $user_name,
                            "date" => $value["created"],
                            "user_image" => $user_image,
                            "address" => $address,
                        ];
                    }
                }

                $p_rating = get_avg_rating($key["product_id"], 2);

                $avg_rating = "$p_rating";

                $data[] = [
                    "product_id" => $key["product_id"],

                    "product_name" => $key["product_name"],

                    "availability_date" => $key["availability"],

                    "restaurant_id" => $key["farmer_id"],

                    "seller_name" => $key["user_name"],

                    "Review_details" => $rating_details,

                    "product_description" => $key["product_description"],

                    "product_image" => $key["product_image"],

                    "in_stock" => $key["in_stock"],

                    "price" => $key["price"],

                    "discount_price" => $key["discount_price"],

                    "off_percentage" => $key["off_percentage"],

                    "quantity" => $key["quantity"],

                    "net_weight" => $key["net_weight"],

                    "volume" => $key["volume"],

                    "wishlist_status" => $wishStatus,

                    "average_rating" => "$p_rating",

                    "review_count" => $review_count,
                ];
            }

            $this->response(
                [
                    "status" => true,

                    "message" => "get single product data successfully",

                    "Product" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // contact form

    //need help start\\

    public function needhelp_get()
    {
        $need_help = $this->dynamic_model->get_all("need_help");

        if (!empty($need_help)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get Need Help list Successfully",

                    "need_help" => $need_help,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }



    public function trip_type_get()
    {
        $trip_types = $this->dynamic_model->get_all("trip_types");

        if (!empty($trip_types)) {

            foreach ($trip_types as &$item) {
                if (!empty($item->image)) {
                    $item->image = base_url('/' . $item->image);
                } else {
                    $item->image = base_url();
                }
            }


            $this->response(
                [
                    "status" => true,

                    "message" => "Trip Type Get Successfully",

                    "need_help" => $trip_types,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function return_order_question_get()
    {
        $need_help = $this->dynamic_model->get_all("return_order_question");

        if (!empty($need_help)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get Return Order list Successfully",

                    "need_help" => $need_help,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //need help end

    public function contactForm12_post()
    {
        $name = $this->post("name");

        $email = $this->post("email");

        $mobile = $this->post("mobile");

        $message = $this->post("message");

        $contactFormData = [
            "name" => $name,
            "email" => $email,
            "mobile" => $mobile,
            "message" => $message,
        ];

        $id = $this->CategoryModel->contactFormData($contactFormData);

        $finalContactData = [
            "contact_id" => $id,
            "name" => $name,
            "email" => $email,
            "mobile" => $mobile,
            "message" => $message,
        ];

        if (!empty($finalContactData)) {
            $this->response(
                [
                    "status" => true,

                    "message" =>
                    "Thanks for contacting us,we will message you soon.",

                    "contactData" => $finalContactData,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function contactForm_post()
    {
        $name = $this->post("name");
        $email = $this->post("email");
        $mobile = $this->post("mobile");
        $message = $this->post("message");
        $contactFormData = [
            "name" => $name,
            "email" => $email,
            "mobile" => $mobile,
            "message" => $message,
        ];
        $id = $this->CategoryModel->contactFormData($contactFormData);
        $finalContactData = [
            "contact_id" => $id,
            "name" => $name,
            "email" => $email,
            "mobile" => $mobile,
            "message" => $message,
        ];

        if ($finalContactData) {
            $send_email = "donotreply@mainmenu.com";
            $subject = "Contacting us";

            //   $html='Welcome to MainMenu!
            //   Dear,'.$email.'
            //   Meassge: '.$message;

            $outlook_email = explode("@", $email);
            if (
                !empty($outlook_email[1] && $outlook_email[1] == "outlook.com")
            ) {
                $html =
                    'Welcome to MainMenu!
              Dear,' .
                    $email .
                    '
              Meassge: ' .
                    $message;
            } else {
                $html =
                    "Welcome to MainMenu <br>Dear," .
                    $email .
                    " <br>" .
                    " Meassge: " .
                    $message;
            }
            $config["protocol"] = "sendmail";
            $config["smtp_host"] = "ssl://smtp.googlemail.com";
            $config["smtp_port"] = 465;
            $config["smtp_user"] = "saakshi1121@gmail.com";
            $config["smtp_pass"] = "saakshi@123";
            $config["mailtype"] = "html";
            $this->email->set_header("Content-Type", "text/html");
            $this->load->library("email", $config);
            $this->email->from($send_email, "MainMenu");
            $this->email->to($email);
            $this->email->subject($subject);
            $this->email->message($html);
            if ($this->email->send()) {
                $this->response(
                    [
                        "status" => true,
                        "message" =>
                        "Thanks for contacting us,we will message you soon.",
                        "contactData" => $finalContactData,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "unable to send Email ",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // add wishlist

    public function addWishlist_post()
    {
        $user_id = $this->post("user_id");

        $product_id = $this->post("product_id");

        $where = ["user_id" => $user_id, "product_id" => $product_id];

        $result = $this->CategoryModel->singleRowdata($where, "wishlists");

        if ($result) {
            $wishlist = ["user_id" => $user_id, "product_id" => $product_id];

            $wishlist_id = $this->CategoryModel->update(
                "wishlists",
                $wishlist,
                $where
            );

            $addWishlist = [
                "wishlist_id" => $wishlist_id,
                "user_id" => $user_id,
                "product_id" => $product_id,
            ];

            if (!empty($addWishlist)) {
                $this->response(
                    [
                        "status" => true,

                        "message" => "product is successfully add to wishlist",

                        "addWishlistData" => $addWishlist,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "unable to add the product",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $wishlist = ["user_id" => $user_id, "product_id" => $product_id];

            $wishlist_id = $this->CategoryModel->addWishlist($wishlist);

            $addWishlist = [
                "wishlist_id" => $wishlist_id,
                "user_id" => $user_id,
                "product_id" => $product_id,
            ];

            if (!empty($addWishlist)) {
                $this->response(
                    [
                        "status" => true,

                        "message" => "product is successfully add to wishlist",

                        "addWishlistData" => $addWishlist,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "unable to add the product",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    //get wishlist

    public function getWishlist_post()
    {
        $user_id = $this->post("user_id");

        print_r($user_id);
        die();

        $getWishlist = $this->CategoryModel->getWishlist($user_id);
        //print_r($getWishlist);die;

        if (!empty($getWishlist)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get wishlist successfully",

                    "getWishlistData" => $getWishlist,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //All store Address
    public function getstore_byaddress_get()
    {
        $getstore = $this->CategoryModel->getstore_address();

        if (!empty($getstore)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get store list successfully",

                    "getstore" => $getstore,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //delete from wishlists

    public function deleteWishlists_post()
    {
        $product_id = $this->post("product_id");

        $user_id = $this->post("user_id");

        $delwishlist = $this->CategoryModel->deleteWishlist(
            $product_id,
            $user_id
        );

        if (!empty($delwishlist)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "delete product from wishlist successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Unable to delete the product from wishlist",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //add delivery address

    public function addDeliveryAddress_post()
    {
        $delivery_address = $this->post("delivery_address");

        $user_fullname = $this->post("user_fullname");

        $user_email = $this->post("user_email");

        $user_id = $this->post("user_id");

        //$landmark = $this->post('landmark');

        // $area = $this->post('area');

        $city = $this->post("city");

        $country = $this->post("country");

        //$state = $this->post('state');

        $pincode = $this->post("zipcode");

        $mobile = $this->post("mobile");

        $addDeliveryAdd = [
            "user_id" => $user_id,
            "delivery_address" => $delivery_address,
            "user_fullname" => $user_fullname,
            "user_email" => $user_email,
            "city" => $city,
            "country" => $country,
            "pincode" => $pincode,
            "mobile" => $mobile,
        ];

        $del_id = $this->AddressModel->addAddress($addDeliveryAdd);

        //$finalAddress = array('delivery_id'=>$del_id,'user_id'=>$user_id,'delivery_address'=>$delivery_address,'landmark'=>$landmark,'area'=>$area,'city'=>$city,'state'=>$state,'pincode'=>$pincode,'mobile'=>$mobile);

        if (!empty($del_id)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "add address successfully",

                    "addAddress" => $del_id,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "unable to add the address",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //edit delivery address

    public function editDeliveryAddress_post()
    {
        $delivery_id = $this->post("delivery_id");

        $delivery_address = $this->post("delivery_address");

        $user_id = $this->post("user_id");

        $landmark = $this->post("landmark");

        $area = $this->post("area");

        $city = $this->post("city");

        $state = $this->post("state");

        $pincode = $this->post("pincode");

        $mobile = $this->post("mobile");

        $editDeliveryAdd = [
            "delivery_id" => $delivery_id,
            "user_id" => $user_id,
            "delivery_address" => $delivery_address,
            "landmark" => $landmark,
            "area" => $area,
            "city" => $city,
            "state" => $state,
            "pincode" => $pincode,
            "mobile" => $mobile,
        ];

        $del_id = $this->AddressModel->editAddress(
            $delivery_id,
            $editDeliveryAdd
        );

        // $finalAddress = array('delivery_id'=>$del_id,'user_id'=>$user_id,'delivery_address'=>$delivery_address,'landmark'=>$landmark,'area'=>$area,'city'=>$city,'state'=>$state,'pincode'=>$pincode,'mobile'=>$mobile);

        if (!empty($del_id)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "edit address successfully",

                    "editAddress" => $del_id,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "unable to edit the address",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // get delivery address

    public function getDeliveryAddress_post()
    {
        $user_id = $this->post("user_id");

        $del_id = $this->AddressModel->getAddressList($user_id);

        if (!empty($del_id)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get address list successfully",

                    "addressList" => $del_id,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // delete Address

    public function deleteAddress_post()
    {
        $delivery_id = $this->post("delivery_id");

        $user_id = $this->post("user_id");

        $deleteAddress = $this->AddressModel->deleteAddress(
            $delivery_id,
            $user_id
        );

        if (!empty($deleteAddress)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "delete address successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Unable to delete the address",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //delete account

    public function deleteAccount_post()
    {
        $user_id = $this->post("user_id");

        $data = $this->AddressModel->deleteUser($user_id);

        if (!empty($data)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "User deleted Successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "user not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //get Pickup outlets

    public function getPickupOutlets_get()
    {
        $outlets = $this->AddressModel->outlets();

        if (!empty($outlets)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get Outlets list Successfully",

                    "OutletsList" => $outlets,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //most viewed

    public function mostViewedProducts_post()
    {
        $user_id = $this->post("user_id");

        $mostViewedProducts = $this->CategoryModel->mostView();

        if (!empty($mostViewedProducts)) {
            foreach ($mostViewedProducts as $key) {
                $checkWishlistSt = $this->db
                    ->query(
                        'SELECT * FROM wishlists WHERE user_id ="' .
                            $user_id .
                            '" AND product_id ="' .
                            $key["product_id"] .
                            '"'
                    )
                    ->row();

                if ($checkWishlistSt) {
                    $wishStatus = $checkWishlistSt->wishlist_status;
                } else {
                    $wishStatus = "0";
                }

                $product_data[] = [
                    "product_id" => $key["product_id"],

                    "product_name" => $key["product_name"],

                    "product_description" => $key["product_description"],

                    "product_image" => $key["product_image"],

                    "in_stock" => $key["in_stock"],

                    "price" => $key["price"],

                    "discount_price" => $key["discount_price"],

                    "off_percentage" => $key["off_percentage"],

                    "quantity" => $key["quantity"],

                    "net_weight" => $key["net_weight"],

                    "wishlist_status" => $wishStatus,

                    "count_status" => $key["count_status"],
                ];
            }

            $this->response(
                [
                    "status" => true,

                    "message" => "get recent viewed list Successfully",

                    "MostViewList" => $product_data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // coupon listing

    public function couponListing_get()
    {
        $couponListing = $this->CategoryModel->couponListing();

        if (!empty($couponListing)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get coupon listing Successfully",

                    "MostViewList" => $couponListing,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // settings

    public function settings_post()
    {
        $user_id = $this->post("user_id");

        $night_mode = $this->post("night_mode");

        $notification_sound = $this->post("notification_sound");

        $settings_data = [
            "user_id" => $user_id,
            "night_mode" => $night_mode,
            "notification_sound" => $notification_sound,
        ];

        $id = $this->CategoryModel->settings($settings_data);

        $final_settings_data = [
            "id" => $id,
            "user_id" => $user_id,
            "night_mode" => $night_mode,
            "notification_sound" => $notification_sound,
        ];

        if (!empty($id)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "save settings Successfully",

                    "settings" => $final_settings_data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Unable to save settings",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function checkout_post()
    {
        $post = file_get_contents("php://input");

        $val = json_decode($post);

        $delivery_charge = $val->delivery_charge;

        $coupon_code = $val->coupon_code;

        $user_id = $val->user_id;

        $total_amount = $val->total_amount;

        $address = $val->address;

        $payment_method = $val->payment_method;

        $ordertime = $val->ordertime;

        $products = $val->product;

        $rand = mt_rand(100, 999);

        $order_id = "INV-" . $rand . $user_id;

        $checkout_data = [
            "user_id" => $user_id,

            "delivery_charge" => $delivery_charge,

            "add_coupon" => $coupon_code,

            "total_amount" => $total_amount,

            "delivery_address" => $address,

            "payment_method" => $payment_method,

            "order_id" => $order_id,

            "delivery_time" => $ordertime,
        ];

        $checkout_order = $this->user->insertData($checkout_data, "sale");
        //print_r($this->db->last_query());die;

        if ($checkout_order) {
            foreach ($products as $key) {
                $data = [
                    "sale_id" => $checkout_order,

                    "product_id" => $key->product_id,

                    "product_name" => $key->product_name,

                    "quantity" => $key->quantity,

                    "product_image" => $key->product_image_url,

                    "price" => $key->single_product_price,

                    "single_product_price" => $key->single_product_price,

                    "total_product_price" => $key->total_product_price,

                    "vendor_id" => $key->vendor_id,

                    "datetime" => date("Y-m-d H:i:s"),
                ];

                $result = $this->user->insertData($data, "sale_items");

                if ($result) {
                    $lastId[] = $this->db->insert_id();
                }
            }

            $created_by_user = $this->NotificationApiModel->getUser($user_id);

            $device_id = $created_by_user->firebaseToken;

            $notification =
                $created_by_user->user_fullname .
                " " .
                "your order has been placed Successfully.";

            $this->push_notification_android(
                $device_id,
                $user_id,
                $notification,
                $order_id
            );

            if (!empty($checkout_order)) {
                date_default_timezone_set("Asia/Calcutta");

                $datetime = date("Y-m-d H:i");

                $date = date("Y-m-d");

                $data = [
                    "user_id" => $user_id,
                    "device_id" => $device_id,
                    "notification" => $notification,
                    "invoice_id" => $order_id,
                    "date_time" => $datetime,
                    "date" => $date,
                ];

                $this->NotificationApiModel->addNotification($data);

                $this->response(
                    [
                        "status" => true,

                        "message" => "order place successfully",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "Order place unsuccessful",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //my order

    public function myOrder_post()
    {
        $user_id = $this->post("user_id");

        $myOrder = $this->CategoryModel->myOrder($user_id);
        //print_r($this->db->last_query());die;

        if ($myOrder) {
            foreach ($myOrder as $key) {
                //print_r($key);die;

                $fatchAmt = $this->db
                    ->query(
                        'SELECT sale_items.* ,sale_items.price as item_price,sale_items.quantity as item_quantity,unit.*,products.* FROM sale_items inner join products on products.product_id=sale_items.product_id inner join unit on products.unit=unit.id WHERE sale_id = "' .
                            $key->sale_id .
                            '"'
                    )
                    ->result();

                foreach ($fatchAmt as $fatchAmt_d) {
                    $subtotal = $key->subtotal;
                    if (empty($subtotal)) {
                        $new_sub_total = $key->total_amount;
                    } else {
                        $new_sub_total = $subtotal;
                    }

                    $new_price = $fatchAmt_d->price;
                }
                $orders[] = [
                    "order_id" => $key->sale_id,

                    "order_invoice_id" => $key->order_id,

                    "order_time" => $key->date,

                    "payment_method" => $key->payment_method,

                    "total_final_amount" => $key->total_final_amount,

                    "delivery_address" => $key->delivery_address,

                    "sub_total_amount" => $new_sub_total,

                    "coupon_discount" => $key->coupon_discount,

                    "coupon_type" => $key->coupon_type,

                    "shipping_charge" => $key->shipping_charge,

                    "delivery_type" => $key->delivery_type,

                    "order_status" => $key->status,

                    "restaurant_name" => $key->user_name,

                    "restaurant_id" => $key->user_id,

                    "new_price" => $new_price,

                    "line_item_data" => $fatchAmt,
                ];
            }

            // die;

            $this->response(
                [
                    "status" => true,

                    "message" => "Orders Get Successfully",

                    "myOrder" => $orders,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function orderDetails_post()
    {
        $order_id = $this->post("order_id");

        $OrderDetails = $this->CategoryModel->OrderDetails($order_id);

        if (!empty($OrderDetails)) {
            foreach ($OrderDetails as $key) {
                $fatchAmt = $this->db
                    ->query(
                        'SELECT *  FROM sale_items WHERE sale_id = "' .
                            $key->sale_id .
                            '" '
                    )
                    ->result();
                //print_r($this->db->last_query());die;
                //print_r($fatchAmt);die;

                if ($fatchAmt) {
                    $amt = 0;

                    foreach ($fatchAmt as $key1) {
                        $amt = $key1->total_product_price;
                    }
                }

                $orders = [
                    "order_id" => $key->order_id,

                    "order_time" => $key->delivery_time,

                    "status" => $key->status,

                    "payment_method" => $key->payment_method,

                    "total_amount" => $amt,

                    "delivery_charge" => $key->delivery_charge,

                    "delivery_address" => $key->delivery_address,

                    "line_item_data" => $fatchAmt,
                ];
            }

            $this->response(
                [
                    "status" => true,

                    "message" => "orders Details get successfully",

                    "myOrder" => $orders,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //checkout

    public function checkout1_post()
    {
        $product_id = $this->post("product_id");

        $product_name = $this->post("product_name");

        $product_description = $this->post("product_description");

        //$product_image = $this->post('product_image');

        $in_stock = $this->post("in_stock");

        $price = $this->post("price");

        $discount_price = $this->post("discount_price");

        $off_percentage = $this->post("off_percentage");

        $quantity = $this->post("quantity");

        $net_weight = $this->post("net_weight");

        $wishlist_status = $this->post("wishlist_status");

        $count_status = $this->post("count_status");

        $user_id = $this->post("user_id");

        $total_items = $this->post("total_items");

        $total_amount = $this->post("total_amount");

        $delivery_address = $this->post("delivery_address");

        $payment_method = $this->post("payment_method");

        $add_coupon = $this->post("add_coupon");

        $date = $this->post("date");

        $delivery_time = $this->post("delivery_time");

        $outlets_pickup_location = $this->post("outlets_pickup_location");

        $center_pickup_date = $this->post("center_pickup_date");

        $center_pickup_time = $this->post("center_pickup_time");

        //$status = $this->post('status');

        $data = [
            "product_id" => $product_id,
            "user_id" => $user_id,
            "total_amount" => $total_amount,
            "total_items" => $total_items,
            "delivery_address" => $delivery_address,
            "payment_method" => $payment_method,
            "add_coupon" => $add_coupon,
            "date" => $date,
            "delivery_time" => $delivery_time,
            "center_pickup_time" => $center_pickup_time,
            "center_pickup_date" => $center_pickup_date,
            "outlets_pickup_location" => $outlets_pickup_location,
        ];

        $order_id = $this->AddressModel->checkout($data);

        $checkout = [
            "sale_id" => $order_id,
            "product_id" => $product_id,
            "product_name" => $product_name,
            "product_description" => $product_description,
            "in_stock" => $in_stock,
            "price" => $price,
            "discount_price" => $discount_price,
            "off_percentage" => $off_percentage,
            "quantity" => $quantity,
            "net_weight" => $net_weight,
            "wishlist_status" => $wishlist_status,
            "count_status" => $count_status,
        ];

        $data = [];

        if ($order_id) {
            $checkoutResult = [
                "sale_id" => $order_id,
                "product_id" => $product_id,
                "product_name" => $product_name,
                "product_description" => $product_description,
                "in_stock" => $in_stock,
                "price" => $price,
                "discount_price" => $discount_price,
                "off_percentage" => $off_percentage,
                "quantity" => $quantity,
                "net_weight" => $net_weight,
                "wishlist_status" => $wishlist_status,
                "count_status" => $count_status,
            ];

            $insertOrderItems = $this->AddressModel->insertOrderData(
                $checkoutResult
            );
        }

        $finalResult = [
            "sale_id" => $order_id,
            "product_id" => $product_id,
            "user_id" => $user_id,
            "total_amount" => $total_amount,
            "total_items" => $total_items,
            "delivery_address" => $delivery_address,
            "payment_method" => $payment_method,
            "add_coupon" => $add_coupon,
            "date" => $date,
            "delivery_time" => $delivery_time,
            "product_name" => $product_name,
            "product_description" => $product_description,
            "in_stock" => $in_stock,
            "price" => $price,
            "discount_price" => $discount_price,
            "off_percentage" => $off_percentage,
            "quantity" => $quantity,
            "net_weight" => $net_weight,
            "wishlist_status" => $wishlist_status,
            "count_status" => $count_status,
            "center_pickup_time" => $center_pickup_time,
            "center_pickup_date" => $center_pickup_date,
            "outlets_pickup_location" => $outlets_pickup_location,
        ];

        $created_by_user = $this->NotificationApiModel->getUser($user_id);

        $device_id = $created_by_user->firebaseToken;

        //status 1 for confirm order, 2 for delievered order,3 for pending,4 for cancelled

        $notification =
            $created_by_user->user_fullname .
            " " .
            "your order has been placed Successfully.";

        $this->push_notification_android(
            $device_id,
            $user_id,
            $notification,
            $order_id
        );

        if (!empty($finalResult)) {
            date_default_timezone_set("Asia/Calcutta");

            $datetime = date("Y-m-d H:i");

            $date = date("Y-m-d");

            $data = [
                "user_id" => $user_id,
                "device_id" => $device_id,
                "notification" => $notification,
                "invoice_id" => $order_id,
                "date_time" => $datetime,
                "date" => $date,
            ];

            $this->NotificationApiModel->addNotification($data);

            $this->response(
                [
                    "status" => true,

                    "message" => "order place successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function cancelOrder_post()
    {
        $store_id = $this->post("store_id");

        $order_id = $this->post("order_id");

        $where = ["restaurant_id" => $store_id, "sale_id" => $order_id];

        $data = ["status" => 4];

        $updateOrder = $this->NotificationApiModel->update(
            "sale",
            $data,
            $where
        );

        /*$created_by_user = $this->NotificationApiModel->getUser($store_id);

    $device_id = @$created_by_user['firebaseToken'];
      

    $notification = @$created_by_user['user_fullname'].' '.'your order has been cancelled Successfully.';

    $this->push_notification_android($device_id,$store_id,$notification,$order_id);*/

        if (!empty($updateOrder)) {
            /*
      date_default_timezone_set('Asia/Calcutta');

        $datetime = date('Y-m-d H:i');

        $date = date('Y-m-d');



        $data = array('user_id'=>$store_id,'notification'=>$notification,'invoice_id'=>$order_id,'date_time' =>$datetime,'date' => $date);



        $this->NotificationApiModel->addNotification($data);*/

            $this->response(
                [
                    "status" => true,

                    "message" => "Order Cancel successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // get Notification list

    public function getNotificationList1_post()
    {
        $user_id = $this->post("user_id");

        $getNotification = $this->NotificationApiModel->getNotificationList($user_id);

        if (!empty($getNotification)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get Notification list successfully",

                    "notificationList" => $getNotification,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function getNotificationList_post()
    {
        $user_id = $this->post("user_id");

        $getNotification = $this->NotificationApiModel->getNotificationList(
            $user_id
        );

        if ($getNotification) {
            foreach ($getNotification as $key) {
                if ($getNotification > 0) {
                    $ct = count($getNotification);
                }

                $data[] = [
                    "id" => $key["id"],

                    "user_id" => $key["user_id"],

                    "notification" => $key["notification"],

                    "invoice_id" => $key["invoice_id"],

                    "device_id" => $key["device_id"],

                    "created_date" => $key["created_date"],

                    "date_time" => $key["date_time"],

                    "status" => $key["status"],

                    "watched" => $key["watched"],
                ];
            }

            $res = ["count" => $ct, "data" => $data];

            $this->response(
                [
                    "status" => true,

                    "message" => "get Notification list successfully",

                    "notificationList" => $res,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $ct = [];

            $data = [];

            $res = ["count" => $ct, "data" => $data];

            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",

                    "notificationList" => $res,
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // rating and review

    public function product_review_post()
    {
        $user_id = $this->post("user_id");

        $product_id = $this->post("product_id");

        $rating = $this->post("rating");

        $comment = $this->post("comment");

        $reviewData = [
            "user_id" => $user_id,
            "products_id" => $product_id,
            "rating" => $rating,
            "comment" => $comment,
        ];

        $review_data = $this->NotificationApiModel->get_review_data([
            "products_id" => $product_id,
            "user_id" => $user_id,
        ]);

        //  print_r($review_data);die;
        if (!empty($review_data)) {
            $data = ["rating" => $rating, "comment" => $comment];
            $where_data = [
                "user_id" => $review_data->user_id,
                "products_id" => $review_data->products_id,
            ];
            $review_update = $this->NotificationApiModel->update(
                "product_rating",
                $data,
                $where_data
            );

            //print_r($this->db->last_query());die;

            if ($review_update) {
                $this->response(
                    [
                        "status" => true,

                        "message" => "Review Update  successfully",

                        "reviews" => $review_update,
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $id = $this->NotificationApiModel->addRating($reviewData);

            $reviewFData = [
                "rating_id" => $id,
                "user_id" => $user_id,
                "products_id" => $product_id,
                "rating" => $rating,
                "comment" => $comment,
            ];

            if (!empty($reviewFData)) {
                $this->response(
                    [
                        "status" => true,

                        "message" => "Review submitted successfully",

                        "reviews" => $reviewFData,
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function product_by_review_post()
    {
        $products_id = $this->post("products_id");

        //print_r($product_id)
        $data = $this->NotificationApiModel->product_rating($products_id);

        if (!empty($data)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Review Show successfully",

                    "reviews" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "unable to add rating",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function ratingReviewShop_post()
    {
        $user_id = $this->post("user_id");

        $shop_id = $this->post("shop_id");

        $rating = $this->post("rating");

        $review = $this->post("review");

        $reviewer_name = $this->post("reviewer_name");

        $reviewData = [
            "user_id" => $user_id,
            "shop_id" => $shop_id,
            "rating" => $rating,
            "review" => $review,
            "reviewer_name" => $reviewer_name,
        ];

        //print_r($reviewData); die();

        $id = $this->NotificationApiModel->addShopRating($reviewData);

        $reviewFData = [
            "rating_id" => $id,
            "user_id" => $user_id,
            "shop_id" => $shop_id,
            "rating" => $rating,
            "review" => $review,
            "reviewer_name" => $reviewer_name,
        ];

        if (!empty($reviewFData)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Review submitted successfully",

                    "reviews" => $reviewFData,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "unable to add rating",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // Review listing api

    public function reviewListing_post()
    {
        $user_id = $this->post("user_id");

        $product_id = $this->post("product_id");

        $Reviewdata = $this->NotificationApiModel->reviewListing(
            $user_id,
            $product_id
        );

        if (!empty($Reviewdata)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get review list successfully",

                    "reviews" => $Reviewdata,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "unable to add rating",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // firebase notification

    public function push_notification_android(
        $device_id,
        $user_id,
        $notification,
        $order_id,
        $message_info = "",
        $type = ""
    ) {
        //API URL of FCM

        $url = "https://fcm.googleapis.com/fcm/send";

        $api_key =
            "YOUR_FCM_SERVER_KEY";

        $fields = [
            "registration_ids" => [$device_id],

            "data" => [
                "notification" => $notification,

                "message_info" => $message_info,
            ],

            "priority" => "high",

            "notification" => [
                "title" => "Notification",

                "body" => $notification,
            ],
        ];

        $fields = json_encode($fields);

        //header includes Content type and api key

        $headers = [
            "Content-Type:application/json",

            "Authorization:key=" . $api_key,
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);

        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

        $result = curl_exec($ch);

        //echo "<pre>";print_r(json_decode($result));die;

        if ($result === false) {
            die("FCM Send Error: " . curl_error($ch));
        } else {
            curl_close($ch);

            return json_decode($result);
        }
    }

    /*Firebase Notification*/

    // farmer list api

    public function farmerList_get()
    {
        $FarmerData = $this->user->farmerList();

        if (!empty($FarmerData)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get farmer list successfully",

                    "farmerList" => $FarmerData,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => true,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // farmer list api

    public function cityList_get()
    {
        $cityData = $this->db->query("SELECT * FROM city ")->result_array();

        if (!empty($cityData)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "get city list successfully",

                    "farmerList" => $cityData,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => true,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function vendorList_get()
    {
        $where = ["user_login_status" => 0];

        $vendorData = $this->user->selectdata("users", $where);

        foreach ($vendorData as $key) {
            $data[] = [
                "user_id" => $key["user_id"],

                "user_name" => $key["user_name"],

                "user_email" => $key["user_email"],

                "user_phone" => $key["user_phone"],

                "user_fullname" => $key["user_fullname"],

                "user_image" =>
                "http://" .
                    $_SERVER["SERVER_NAME"] .
                    "/sit-and-eat/uploads/profile/" .
                    $key["user_image"],

                "user_city" => $key["user_city"],

                "pincode" => $key["pincode"],

                "state" => $key["state"],

                "street_address" => $key["street_address"],

                "location" => $key["location"],

                "latitude" => $key["latitude"],

                "longnitute" => $key["longnitute"],

                "user_login_status" => $key["user_login_status"],
            ];
        }

        // Check if the user data exists

        if (!empty($vendorData)) {
            $this->response(
                [
                    "status" => true,

                    "data" => $data,

                    "message" => "Vendor List",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            // Set the response and exit

            //NOT_FOUND (404) being the HTTP response code

            $this->response(
                [
                    "status" => false,

                    "message" => "No vendor was found.",
                ],
                REST_Controller::HTTP_NOT_FOUND
            );
        }
    }

    public function vendorListByLocation_post()
    {
        // $where   = array('user_login_status' => 0);

        // $vendorData = $this->user->selectdata('users',$where);

        $city_name = $this->post("city_name");

        $vendorData = $this->db
            ->query(
                "SELECT * FROM users WHERE 'user_login_status' = 0 AND user_city LIKE '%" .
                    $city_name .
                    "%'"
            )
            ->result_array();

        foreach ($vendorData as $key) {
            $data[] = [
                "user_id" => $key["user_id"],

                "user_name" => $key["user_name"],

                "user_email" => $key["user_email"],

                "user_phone" => $key["user_phone"],

                "user_fullname" => $key["user_fullname"],

                "user_image" =>
                "http://" .
                    $_SERVER["SERVER_NAME"] .
                    "/Riggis/uploads/profile/" .
                    $key["user_image"],

                "user_city" => $key["user_city"],

                "pincode" => $key["pincode"],

                "state" => $key["state"],

                "location" => $key["street_address"],

                //'location' => $key['location'],

                "latitude" => $key["latitude"],

                "longnitute" => $key["longnitute"],

                "user_login_status" => $key["user_login_status"],
            ];
        }

        // Check if the user data exists

        if (!empty($vendorData)) {
            $this->response(
                [
                    "status" => true,

                    "data" => $data,

                    "message" => "Vendor List",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            // Set the response and exit

            //NOT_FOUND (404) being the HTTP response code

            $this->response(
                [
                    "status" => false,

                    "message" => "No vendor was found.",
                ],
                REST_Controller::HTTP_NOT_FOUND
            );
        }
    }

    public function locationSearch_post()
    {
        // $where   = array('user_login_status' => 0);

        // $vendorData = $this->user->selectdata('users',$where);

        $location = $this->post("location");

        $vendorData = $this->db
            ->query(
                "SELECT * FROM users WHERE 'user_login_status' = 0 AND street_address LIKE '%" .
                    $location .
                    "%'"
            )
            ->result_array();

        foreach ($vendorData as $key) {
            $data[] = [
                "user_id" => $key["user_id"],

                "user_name" => $key["user_name"],

                "user_email" => $key["user_email"],

                "user_phone" => $key["user_phone"],

                "user_fullname" => $key["user_fullname"],

                "user_image" =>
                "http://" .
                    $_SERVER["SERVER_NAME"] .
                    "/Riggis/uploads/profile/" .
                    $key["user_image"],

                "user_city" => $key["user_city"],

                "pincode" => $key["pincode"],

                "state" => $key["state"],

                "location" => $key["street_address"],

                // 'location' => $key['location'],

                "latitude" => $key["latitude"],

                "longnitute" => $key["longnitute"],

                "user_login_status" => $key["user_login_status"],
            ];
        }

        // Check if the user data exists

        if (!empty($vendorData)) {
            $this->response(
                [
                    "status" => true,

                    "data" => $data,

                    "message" => "Vendor List",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            // Set the response and exit

            //NOT_FOUND (404) being the HTTP response code

            $this->response(
                [
                    "status" => false,

                    "message" => "No vendor was found.",
                ],
                REST_Controller::HTTP_NOT_FOUND
            );
        }
    }

    public function clearNotification_post()
    {
        $user_id = $this->post("user_id");

        date_default_timezone_set("Asia/Calcutta");

        $currdate = date("Y-m-d");

        // $resultData = $this->db->query(
        //     "DELETE FROM notification_list WHERE user_id = '" . $user_id . "'"
        // );
        $this->db->where("user_id", $user_id);
        $resultData = $this->db->delete('notification_message');
        if (!empty($resultData)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Notification clear Successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // farmer list api

    public function zipLocation_post()
    {
        $vendor_id = $this->post("vendor_id");

        $zipcode = $this->post("zipcode");

        $cityData = $this->db
            ->query(
                "SELECT * FROM users where  user_id =  '" .
                    $vendor_id .
                    "' AND pincode =  '" .
                    $zipcode .
                    "' "
            )
            ->result_array();

        if (!empty($cityData)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Driver available",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "We do not deliver on this address",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // get all Menus

    public function allMenus_get()
    {
        $menus = $this->CategoryModel->allMenus();

        if (!empty($menus)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "All menu list",

                    "data" => $menus,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "unable to find any menu",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    // get menu product list

    public function menuProducts_post()
    {
        $shop_menu_id = $this->post("shop_menu_id");

        $menuProd = $this->CategoryModel->menuProducts($shop_menu_id);

        if (!empty($menuProd)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Menu Products list",

                    "data" => $menuProd,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "unable to find any products",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    ///////Delivery boy APIs//////
    public function DeliveryLogin_post()
    {
        // Get the post data
        $email = $this->post("user_email");
        $password = $this->post("user_password");
        $firebaseToken = $this->post("firebaseToken");

        // Validate the post data
        if (!empty($email) && !empty($password)) {
            // Check if any user exists with the given credentials
            // $con['returnType'] = 'single';
            $con = [
                "user_email" => $email,
                "user_password" => md5($password),
            ];
            $user = $this->user->getRows($con);

            if (!empty($user)) {
                $status = !empty($user["status"]) ? $user["status"] : "";
                if ($user["user_type"] != "1") {
                    $this->response(
                        [
                            "status" => false,
                            "message" => "Please wait for at least 2 hours, it will be activated by administrator",
                        ],
                        REST_Controller::HTTP_OK
                    );
                } elseif ($status == 1) {
                    // Set the response and exit
                    $user_id = $user["user_id"];
                    $updateToken = $this->user->updateFirebase(
                        $user_id,
                        $firebaseToken
                    );
                    $password = md5($password);

                    $this->response(
                        [
                            "status" => true,
                            "message" => "User login successful.",
                            "data" => $user,
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,
                            "message" => "Please wait for at least 2 hours, it will be activated by administrator",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                // Set the response and exit
                //BAD_REQUEST (400) being the HTTP response code
                $this->response(
                    [
                        "status" => false,
                        "message" => "Wrong email or password.",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            // Set the response and exit
            $this->response(
                [
                    "status" => false,
                    "message" => "Provide email and password.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function deliveryBoyRegistration_post()
    {
        $user_fullname = strip_tags($this->post("user_fullname"));
        $user_email = strip_tags($this->post("user_email"));
        $user_phone = strip_tags($this->post("user_phone"));
        $firebaseToken = $this->post("firebaseToken");
        $car_type = $this->post("car_type");
        $car_model = strip_tags($this->post("car_model"));
        $car_no = strip_tags($this->post("car_no"));
        $driving_licence_photo = $this->post("driving_licence_photo");
        //$set = '123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        //$code = substr(str_shuffle($set), 0, 12);

        if (
            !empty($user_fullname) &&
            !empty($user_email) &&
            !empty($user_phone)
        ) {
            // Check if the given email already exists
            $con = [
                "email" => $user_email,
            ];
            $check_email = $this->user->checkEmail($con);
            $con1 = [
                "mobile" => $user_phone,
            ];
            $check_mobile = $this->user->checkMobile($con1);

            if ($check_email) {
                // Set the response and exit
                $this->response(
                    [
                        "status" => false,
                        "message" => "The given email already exists.",
                    ],
                    REST_Controller::HTTP_OK
                );
            } elseif ($check_mobile) {
                // Set the response and exit
                $this->response(
                    [
                        "status" => false,
                        "message" => "The given Mobile NO. already exists.",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $driving_licence_photo = $user_image = "";

                if (!empty($_FILES["driving_licence_photo"]["name"])) {
                    $config["upload_path"] = "./uploads/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $config["max_size"] = 6000000;
                    $config["max_width"] = 45000;
                    $config["max_height"] = 45000;
                    $this->load->library("upload", $config);

                    if (!$this->upload->do_upload("driving_licence_photo")) {
                        //$error = array('error' => $this->upload->display_errors());
                        $driving_licence_photo = "";
                    } else {
                        $driving_licence_photo = $this->upload->data()["file_name"];
                    }
                }

                $otp = mt_rand(1000, 9999);
                // Insert user data
                $userData = [
                    "user_name" => $user_fullname,
                    "email" => $user_email,
                    "phone" => $user_phone,
                    "car_type" => $car_type,
                    "car_model" => $car_model,
                    "car_no" => $car_no,
                    "driving_licence_no" => $driving_licence_photo,
                    "otp" => $otp,
                ];

                // Insert user data
                $insert = $this->user->insert1($userData);
                $id = $this->db->insert_id();
                //$this->session->set_userdata('users',$id);

                $this->db->select("*");
                $this->db->from("driver_details");
                $this->db->where("id", $id);
                $data = $this->db->get()->row();

                // Check if the user data is inserted
                if ($insert) {
                    $this->response(
                        [
                            "status" => true,
                            "message" => "Delivery Boy Registered Successfully",
                            "data" => $data,
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            }
        } else {
            // Set the response and exit
            $this->response(
                [
                    "status" => false,
                    "message" => "Provide complete user info to add.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function driver_newregistration_post()
    {
        $mobile = $this->post("mobile");

        if (!empty($mobile)) {
            // Check if the given email already exists

            $con1 = [
                "mobile" => $mobile,
            ];
            $check_mobile = $this->user->checkMobile($con1);

            $this->db->select("phone,otp,id");
            $this->db->from("driver_details");
            $this->db->where("phone", $mobile);
            $data = $this->db->get()->row();

            if ($check_mobile) {
                // Set the response and exit
                $this->response(
                    [
                        "status" => true,
                        "message" => "Login",
                        "data" => $data->id,
                        "otp" => $data->otp,
                        "phone" => $data->phone,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $otp = mt_rand(1000, 9999);
                // Insert user data
                $userData = [
                    "phone" => $mobile,

                    "otp" => $otp,
                ];

                // Insert user data
                $insert = $this->user->insert1($userData);
                $id = $this->db->insert_id();

                if ($insert) {
                    $this->response(
                        [
                            "status" => true,
                            "message" => "User added successfully",
                            "data" => "" . $id . "",
                            "otp" => "" . $otp . "",
                            "phone" => "" . $mobile . "",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            }
        } else {
            // Set the response and exit
            $this->response(
                [
                    "status" => false,
                    "message" => "Provide complete user info to add.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    // Forgot Password
    public function DeliveryforgotPassword_post()
    {
        $email = $this->post("user_email");
        $available = $this->user->checkEmailAvailable($email);
        if (!$available) {
            // Set the response and exit
            $this->response(
                [
                    "status" => false,
                    "message" => "Unknown Email address.",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            //config
            $res = $this->db
                ->query(
                    'SELECT * FROM registers WHERE user_email ="' .
                        $email .
                        '" '
                )
                ->row();
            //config
            $config["protocol"] = "sendmail";
            $config["smtp_host"] = "ssl://smtp.googlemail.com";
            $config["smtp_port"] = 465;
            $config["smtp_user"] = "ganguramonline@gmail.com";
            $config["smtp_pass"] = "ganguram@123";
            $config["mailtype"] = "html";

            $this->email->set_header("Content-Type", "text/html");
            $this->load->library("email", $config);

            $this->email->from(FROM_MAIL, "Identification");
            $this->email->to($email);
            $this->email->subject("Reset Password Link");
            //$Otp = mt_rand(100000, 999999);
            $Link =
                "http://eOnlineGroceryHome.club/admin/reset_password/" .
                $res->user_id .
                "";
            $this->email->message(
                '<html>
          <head>
            <title>Reset Password Link</title>
          </head>
          <body>          
            <p>Your Account:</p>
            <p>Email: ' .
                    $email .
                    '</p>          
            <p>Please click the link below to reset your password.</p>
            <h4><a href=' .
                    $Link .
                    '>Reset password</a></h4>
          </body>
          </html>'
            );

            if ($this->email->send()) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "Varification link has sent to your email",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                // echo $Link;
                $this->response(
                    [
                        "status" => false,
                        "message" => "unable to send Email ",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }
    public function editDeliveryProfile_post()
    {
        $user_id = $this->post("user_id");
        $user_fullname = $this->post("user_fullname");
        $vehicle_type = $this->post("vehicle_type");
        $vehicle_no = $this->post("vehicle_no");
        $driving_licence_no = $this->post("driving_licence_no");
        $user_email = $this->post("user_email");
        $editProfile = [
            "user_id" => $user_id,
            "user_fullname" => $user_fullname,
            "user_email" => $user_email,
            "vehicle_type" => $vehicle_type,
            "vehicle_no" => $vehicle_no,
            "driving_licence_no" => $driving_licence_no,
        ];

        if (!empty($_FILES["user_image"]["name"])) {
            $config["upload_path"] = "./uploads/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("user_image")) {
                $error = ["error" => $this->upload->display_errors()];
                $image = "";
            } else {
                $image = $this->upload->data()["file_name"];
                $editProfile["user_image"] = $image;
            }
        }
        if (!empty($_FILES["driving_licence_photo"]["name"])) {
            $config["upload_path"] = "./uploads/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("driving_licence_photo")) {
                //$error = array('error' => $this->upload->display_errors());
                $driving_licence_photo = "";
            } else {
                $driving_licence_photo = $this->upload->data()["file_name"];
                $editProfile["driving_licence_photo"] = $driving_licence_photo;
            }
        }

        $where = ["user_id" => $user_id];

        if ($this->user->updateProfile("registers", $editProfile, $where)) {
            //if($this->user->updateDoctorProfile($editProfile,$user_id))
            $this->response(
                [
                    "status" => true,
                    "message" => "updated profile successfully",
                    "data" => $editProfile,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function update_bank_details_post()
    {
        $user_id = $this->post("user_id");
        $bank_name = $this->post("bank_name");
        $account_number = $this->post("account_number");
        $bank_code = $this->post("bank_code");

        if (!empty($_FILES["driving_licence_photo"]["name"])) {
            $config["upload_path"] = "./uploads/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("driving_licence_photo")) {
                //$error = array('error' => $this->upload->display_errors());
                $driving_licence_photo = "";
            } else {
                $driving_licence_photo = $this->upload->data()["file_name"];
                $editProfile["driving_licence_photo"] = $driving_licence_photo;
            }
        }

        $editProfile = [
            "bank_name" => $bank_name,
            "account_number" => $account_number,
            "bank_code" => $bank_code,
        ];

        $where = ["id" => $user_id];

        if (
            $this->user->updateProfile("driver_details", $editProfile, $where)
        ) {
            $this->response(
                [
                    "status" => true,
                    "message" => "updated bank Details successfully",
                    "data" => $editProfile,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function update_profile_post()
    {
        $user_id = $this->post("user_id");
        $user_fullname = strip_tags($this->post("user_fullname"));
        $user_email = strip_tags($this->post("user_email"));
        $user_phone = strip_tags($this->post("user_phone"));
        $firebaseToken = $this->post("firebaseToken");
        $car_type = $this->post("car_type");
        $car_model = strip_tags($this->post("car_model"));
        $car_no = strip_tags($this->post("car_no"));

        if (!empty($_FILES["driving_licence_photo"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("driving_licence_photo")) {
                //$error = array('error' => $this->upload->display_errors());
                $driving_licence_photo = "";
            } else {
                $driving_licence_photo = $this->upload->data()["file_name"];
                $editProfile["driving_licence_photo"] = $driving_licence_photo;
            }
        }

        $editProfile = [
            "user_name" => $user_fullname,
            "email" => $user_email,
            "phone" => $user_phone,
            "car_type" => $car_type,
            "car_model" => $car_model,
            "car_no" => $car_no,
        ];

        $where = ["id" => $user_id];

        if (
            $this->user->updateProfile("driver_details", $editProfile, $where)
        ) {
            $this->response(
                [
                    "status" => true,
                    "message" => "updated bank Details successfully",
                    "data" => $editProfile,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function update_userprofile_post()
    {
        $user_id = $this->post("user_id");
        $city_id = $this->post("city_id");
        $user_fullname = strip_tags($this->post("user_fullname"));
        $user_email = strip_tags($this->post("user_email"));
        // $user_phone = strip_tags($this->post("user_phone"));
        $gender = strip_tags($this->post("gender"));
        $license_number = strip_tags($this->post("rc_number"));
        $dob = strip_tags($this->post("dob"));
        // $password = strip_tags($this->post("password"));

        $editProfile = [
            "username" => $user_fullname,
            "email" => $user_email,
            "city_id" => $city_id,
            // "mobile" => $user_phone,
            "gender" => $gender,
            "license_number" => $license_number,
            "dob" => $dob,
            // "password" => md5($password),
            // "new_password" => $password,
        ];

        if (!empty($_FILES["user_image"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("user_image")) {
                $error = ["error" => $this->upload->display_errors()];
                $user_image = "";
                print_r($error);
            } else {
                $user_image = $this->upload->data()["file_name"];
                $editProfile["user_image"] = $user_image;
            }
        }
        if (!empty($_FILES["license_front_image"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("license_front_image")) {
                $error = ["error" => $this->upload->display_errors()];
                $license_front_image = "";
                print_r($error);
            } else {
                $license_front_image = $this->upload->data()["file_name"];
                $editProfile["license_front_image"] = $license_front_image;
            }
        }
        if (!empty($_FILES["license_back_image"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("license_back_image")) {
                $error = ["error" => $this->upload->display_errors()];
                $license_back_image = "";
                print_r($error);
            } else {
                $license_back_image = $this->upload->data()["file_name"];
                $editProfile["license_back_image"] = $license_back_image;
            }
        }

        $where = ["id" => $user_id];

        if ($this->user->updateProfile("userdetails", $editProfile, $where)) {
            $this->response(
                [
                    "status" => true,
                    "message" => "updated  Details successfully",
                    "data" => $editProfile,
                    "img_path" =>
                    "https://alphawizztest.tk/eco_rider/upload/customer_profiles/",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function latestOrderOfDeliveryBoy_post()
    {
        $user_id = $this->post("user_id");
        $latestOrder = $this->user->latestOrder($user_id);
        if ($latestOrder) {
            $this->response(
                [
                    "status" => true,
                    "message" => "get all latest Order",
                    "data" => $latestOrder,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "unable to find latest order ",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function deliverBoyOrderStatus_post()
    {
        $userid = $this->post("user_id");
        $sale_id = $this->post("sale_id");
        $deliveryboy_order_status = $this->post("deliveryboy_order_status");
        $delivery_time = $this->post("delivery_time");
        $order = $this->db
            ->query(
                "Select user_id,order_id from sale where sale_id = '" .
                    $sale_id .
                    "'"
            )
            ->row();
        if (!empty($order)) {
            $OrderSt = $this->user->deliverBoyOrderStatus(
                $deliveryboy_order_status,
                $sale_id,
                $delivery_time
            );
            //3=Order Pickuped  4=Order Delivered 5=Order Complete

            $q = $this->db->query(
                "Select * from registers where user_id = '" .
                    $order->user_id .
                    "'"
            );
            $user = $q->row();
            //3=Order Pickuped  4=Order Delivered 5=Order Complete
            if ($deliveryboy_order_status == 3) {
                $sender_notification =
                    "Order has been Pickuped successfully and your order id is " .
                    $order->order_id .
                    " ";
            } elseif ($deliveryboy_order_status == 4) {
                $sender_notification =
                    "Order has been delivered successfully your order id is " .
                    $order->order_id .
                    " ";

                //update in register table
                $where1 = ["user_id" => $userid];
                $udata = ["is_avaible" => 0];
                $this->dynamic_model->updateRowWhere(
                    "registers",
                    $where1,
                    $udata
                );
            } elseif ($deliveryboy_order_status == 5) {
                $sender_notification =
                    "Order has been Complete successfully your order id is " .
                    $order->order_id .
                    " ";
            } else {
                $sender_notification = "";
            }

            $notification_type = 1;
            $sender_notification_data = [
                "user_id" => $order->user_id,
                "types" => $notification_type,
                "notification" => $sender_notification,
                "status" => 1,
            ];
            $this->dynamic_model->insertdata(
                "notification_list",
                $sender_notification_data
            );
            $push_notification = push_notification_android(
                $sender_notification,
                $notification_type,
                "",
                $order->user_id,
                $order->order_id
            );

            if ($OrderSt) {
                if ($deliveryboy_order_status == "3") {
                    $message = "Order has been Pickuped successfully";
                } elseif ($deliveryboy_order_status == "4") {
                    $message = "Order has been Delivered successfully";
                } elseif ($deliveryboy_order_status == "5") {
                    $message = "Order has been complete successfully";
                } else {
                    $message = "Unable to find order";
                }

                $this->response(
                    [
                        "status" => true,
                        "data" => [],
                        "meassge" => $message,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "data" => "unable to find",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "data" => "unable to find",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function orderDetailsDeliveryBoy_post()
    {
        $response = [];
        $sale_id = $this->post("sale_id");
        $delivery_boy_id = $this->post("delivery_boy_id");
        $sale = $this->user->orderDeliveryDetails($sale_id, $delivery_boy_id);
        // print_r($sale);die();
        if (!empty($sale)) {
            foreach ($sale as $key => $value) {
                $saleData = $value;
                $restaurant_id = $value["vendor_id"];
                $farmer_data = $this->dynamic_model->getdatafromtable("users", [
                    "user_id" => $restaurant_id,
                ]);
                $pick_address = !empty($farmer_data[0]["street_address"])
                    ? $farmer_data[0]["street_address"]
                    : "";
                $pick_latitude = !empty($farmer_data[0]["latitude"])
                    ? $farmer_data[0]["latitude"]
                    : "";
                $pick_longnitute = !empty($farmer_data[0]["longnitute"])
                    ? $farmer_data[0]["longnitute"]
                    : "";
                $user_fullname = !empty($farmer_data[0]["user_fullname"])
                    ? $farmer_data[0]["user_fullname"]
                    : "";
                $user_phone = !empty($farmer_data[0]["user_phone"])
                    ? $farmer_data[0]["user_phone"]
                    : "";

                $saleData["date_time"] =
                    $value["date"] . " " . $value["delivery_time"];
                $saleData["pick_address"] = $pick_address;
                $saleData["pick_latitude"] = $pick_latitude;
                $saleData["pick_longitude"] = $pick_longnitute;
                $saleData["invoice_id"] = $value["order_id"];
                $response[] = $saleData;
            }
            $customer = $this->user->customerData(
                $sale[0]["user_id"],
                $sale_id
            );
            $total_amount = $this->user->orderDetailsSum($sale_id);
            $vendor_data = [
                "user_fullname" => $user_fullname,
                "user_phone" => $user_phone,
                "address" => $pick_address,
            ];
            $finalData = [
                "orderDetail" => $response,
                "customer" => $customer,
                "total_amount" => $total_amount,
                "vendor_data" => $vendor_data,
            ];
            $this->response(
                [
                    "status" => true,
                    "message" => "get Order Detail",
                    "data" => $finalData,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function deliverBoyOrderHistory_post()
    {
        $response = [];
        $delivery_boy_id = $this->post("delivery_boy_id");
        $history = $this->user->deliverBoyOrderHistory($delivery_boy_id);

        if ($history) {
            foreach ($history as $value) {
                $historyData = $value;
                $sale_id = $value->sale_id;
                $driver_id = $value->delivery_boy_id;
                $cond = ["sale_id" => $sale_id, "driver_id" => $driver_id];
                $cancel_data = $this->dynamic_model->getdatafromtable(
                    "driver_cancel_booking",
                    $cond
                );
                $historyData->is_status = !empty($cancel_data)
                    ? "3"
                    : $value->is_status;
                $historyData->invoice_id = $historyData->order_id;
                $response[] = $historyData;
            }
            $this->response(
                [
                    "status" => true,
                    "message" => "get all Order history ",
                    "data" => $response,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function DeliveryView_post()
    {
        $user_id = $this->post("user_id");
        $delivery = $this->user->delivery_view($user_id);
        if ($delivery) {
            $this->response(
                [
                    "status" => true,
                    "message" => "get Order Detail",
                    "data" => $delivery,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function updateLoginStatusDeleiveryBoy_post()
    {
        $arg = [];
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules(
                "user_id",
                "User Id",
                "required",
                [
                    "required" => $this->lang->line("user_id"),
                ]
            );
            if ($this->form_validation->run() == false) {
                $arg["status"] = 0;
                $arg["message"] = get_form_error(
                    $this->form_validation->error_array()
                );
            } else {
                $time = time();
                $user_id = $this->input->post("user_id");
                $login_status = $this->input->post("login_status");
                $data2 = ["login_status" => $login_status];
                $where = ["user_id" => $user_id];
                $updateData = $this->dynamic_model->updateRowWhere(
                    "registers",
                    $where,
                    $data2
                );

                // if($updateData){
                $arg["status"] = 1;
                $arg["error_code"] = REST_Controller::HTTP_OK;
                $arg["error_line"] = __LINE__;
                $arg["message"] =
                    $login_status == 1
                    ? " Online successfully"
                    : " Offline successfully";
                $arg["data"] = [];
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
    public function logout_POST()
    {
        $user_id = $this->post("driver_id");
        if (!empty($user_id)) {
            $user_data = ["device_id" => ""];
            $update_id = $this->dynamic_model->updateRowWhere(
                "driver_details",
                ["id" => $user_id],
                $user_data
            );
            $arg["status"] = true;
            $arg["error_code"] = REST_Controller::HTTP_OK;
            $arg["error_line"] = __LINE__;
            $arg["message"] = "Logout successfully";
            $arg["data"] = [];
            $this->response($arg, REST_Controller::HTTP_OK);
        } else {
            $arg["status"] = false;
            $arg["error_code"] = REST_Controller::HTTP_OK;
            $arg["error_line"] = __LINE__;
            $arg["message"] = "PLease send User Id";
            $arg["data"] = [];
        }
    }

    //App Review
    public function appreview_post()
    {
        $user_id = $this->post("user_id");

        $app_rating = $this->post("app_rating");

        $rating_comment = $this->post("rating_comment");

        $addrating = [
            "user_id" => $user_id,
            "app_rating" => $app_rating,
            "rating_comment" => $rating_comment,
        ];

        $review_id = $this->CategoryModel->add_review($addrating);

        if (!empty($review_id)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Add rating successfully",

                    "addRating" => $review_id,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Unable to add the rating",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function color_setup_get()
    {
        $color = $this->CategoryModel->get_color();
        if ($color) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get color Successfully",
                    "data" => $color,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Unable To find color ",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function splash_screen_get()
    {
        $data = $this->CategoryModel->get_screen();
        // print_r($this->db->last_query());die;

        if ($data) {
            $this->response(
                [
                    "status" => true,

                    "message" => "List successfully",

                    "data" => $data,

                    "image_path" => "./uploads/screen/",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //Coutry List
    public function country_get()
    {
        $data = $this->CategoryModel->get_country();
        // print_r($this->db->last_query());die;

        if ($data) {
            $this->response(
                [
                    "status" => true,

                    "message" => "List successfully",

                    "data" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Currently we not uvailable in this country",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    //State
    public function state_post()
    {
        $country_id = $this->post("country_id");
        $data = $this->CategoryModel->get_states($country_id);
        // print_r($this->db->last_query());die;

        if ($data) {
            $this->response(
                [
                    "status" => true,

                    "message" => "List successfully",

                    "data" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Currently we not uvailable in this state",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function city_post()
    {
        $state_id = $this->post("state_id");
        $data = $this->CategoryModel->get_states($state_id);

        if ($data) {
            $this->response(
                [
                    "status" => true,

                    "message" => "List successfully",

                    "data" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Currently we not uvailable in this city",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    //App Review

    public function app_review_get()
    {
        $productresult = $this->CategoryModel->get_app_review();

        foreach ($productresult as $key) {
            $product_id = $key->product_id;

            $product_price = !empty($key->price) ? $key->price : "0";

            $discount_price = !empty($key->discount_price)
                ? $key->discount_price
                : "0";

            $discount_type = $key->discount_type;

            if (empty($discount_price)) {
                $new_price = $product_price;
            } else {
                if ($discount_type == "percent") {
                    $f_save_price = ($product_price * $discount_price) / 100;
                    $new_price = $product_price - $f_save_price;
                } else {
                    $new_price = $product_price - $discount_price;
                }
            }

            $latest_price = $new_price;

            $data[] = [
                "product_id" => $key->product_id,

                "product_name" => $key->product_name,

                "product_description" => $key->product_description,

                "product_image" => $key->product_image,

                "in_stock" => $key->in_stock,

                "price" => $key->price,

                "discount_price" => $key->discount_price,

                "discount_type" => $key->discount_type,

                "off_percentage" => $key->off_percentage,

                "quantity" => $key->quantity,

                "volume" => $key->volume,

                "net_weight" => $key->net_weight,

                "unit_name" => $key->unit_name,

                "unit_size" => $key->unit_size,

                "new_price" => $latest_price,

                "user_fullname" => $key->user_fullname,

                "user_image" => $key->user_image,

                "total_rating" => $key->rating,

                "comment" => $key->comment,

                "rating" => $this->review_cou($product_id),
            ];

            if (!empty($data)) {
                $this->response(
                    [
                        "status" => true,

                        "message" => "Review show successfully",

                        "reviews" => $data,

                        "image_path" => "/api/uploads/",

                        "avatar_imag" =>
                        "/api/uploads/customer_profiles/avtar.png",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "Unable to Add Rating",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    // Store Review

    public function store_review_post()
    {
        $user_id = $this->post("user_id");

        $store_name = $this->post("store_name");

        $store_id = $this->post("store_id");

        $staff_name = $this->post("staff_name");

        $date = $this->post("date");

        $gender = $this->post("gender");

        $comment = $this->post("comment");

        $store_review = [
            "user_id" => $user_id,
            "store_name" => $store_name,
            "staff_name" => $staff_name,
            "date" => $date,
            "gender" => $gender,
            "comment" => $comment,
        ];

        $review_id = $this->CategoryModel->store_review($store_review);

        if (!empty($review_id)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Store feedback successfully",

                    "addRating" => $review_id,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Unable to add the Rating",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //store Login

    public function store_login_post()
    {
        $email = $this->post("user_email");
        $user_phone = $this->post("user_phone");
        $password = $this->post("user_password");
        $firebaseToken = $this->post("firebaseToken");

        //print_r($user_phone);die;

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $where_data = [
                "user_email" => $email,
                "user_password" => md5($password),
            ];
        } else {
            $where_data = [
                "user_phone" => $user_phone,
                "user_password" => md5($password),
            ];
        }

        if (!empty($user_phone)) {
            $otp = mt_rand(1000, 9999);
            $where_data = [
                "user_phone" => $user_phone,
                "user_password" => md5($password),
            ];
            $data = ["otp" => 1, "firebaseToken" => $firebaseToken];
            $show_info = $this->user->updateData("users", $data, $where_data);
            //print_r($this->db->last_query());die;
            $con["returnType"] = "single";
            $con["conditions"] = [
                "user_phone" => $user_phone,
                "user_password" => md5($password),
            ];
            $user = $this->user->get_login($con);
            //print_r($this->db->last_query());die;
            if ($user) {
                //print_r($user);die;
                $user_id = $user["user_id"];
                //$updateToken = $this->user->updateFirebaseForCustomer($user_id,$firebaseToken);
                $this->db->select("*");
                $this->db->from("users");
                $this->db->where("user_id", $user_id);
                $query = $this->db->get()->row();
                //print_r($query);die;
                if ($query->user_status == 0) {
                    $this->response(
                        [
                            "status" => false,
                            "message" =>
                            "User account has been deactivated,please contact to admin for activate the account.",
                        ],
                        REST_Controller::HTTP_OK
                    );
                } elseif ($query->user_status != "1") {
                    $this->response(
                        [
                            "status" => true,
                            "message" => "User login successful.",
                            "data" => $query,
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => true,
                            "message" => "User login successful.",
                            "data" => $query,
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Credentials incorrect",
                    ],
                    REST_Controller::HTTP_BAD_REQUEST
                );
            }
        } elseif (!empty($email) && !empty($password)) {
            // Validate the post data
            if (!empty($email) && !empty($password)) {
                $where_data = ["user_email" => $email];
                $data = ["firebaseToken" => $firebaseToken];
                $show_info = $this->user->updateData(
                    "users",
                    $data,
                    $where_data
                );
                // Check if any user exists with the given credentials
                $con["returnType"] = "single";
                $con["conditions"] = [
                    "user_email" => $email,
                    "user_password" => md5($password),
                ];
                $user = $this->user->get_login($con);

                if ($user) {
                    $user_id = $user["user_id"];
                    //$updateToken = $this->user->updateFirebaseForCustomer($user_id,$firebaseToken);
                    $this->db->select("*");
                    $this->db->from("users");
                    $this->db->where("user_id", $user_id);
                    $query = $this->db->get()->row();
                    //print_r($query);die;
                    if ($query->user_status == 0) {
                        $this->response(
                            [
                                "status" => false,
                                "message" =>
                                "User account has been deactivated,please contact to admin for activate the account.",
                            ],
                            REST_Controller::HTTP_OK
                        );
                    } elseif ($query->user_status != "1") {
                        $this->response(
                            [
                                "status" => true,
                                "message" => "User login successful.",
                                "data" => $query,
                            ],
                            REST_Controller::HTTP_OK
                        );
                    } else {
                        $this->response(
                            [
                                "status" => true,
                                "message" => "User login successful.",
                                "data" => $query,
                            ],
                            REST_Controller::HTTP_OK
                        );
                    }
                } else {
                    // Set the response and exit
                    //BAD_REQUEST (400) being the HTTP response code
                    $this->response(
                        [
                            "status" => false,
                            "message" => "Wrong email or password.",
                            "data" => [
                                "user_id" => "",
                                "user_email" => "",
                                "user_password" => "",
                                "user_fullname" => "",
                                "firebaseToken" => "",
                            ],
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            }
        }
    }

    //Store Order

    public function storeorder_post()
    {
        $store_id = $this->post("store_id");

        $myOrder = $this->CategoryModel->store_order($store_id);
        //echo $this->db->last_query();die;
        if ($myOrder) {
            foreach ($myOrder as $key) {
                $fatchAmt = $this->db
                    ->query(
                        'SELECT sale_items.* ,sale_items.price as item_price,sale_items.quantity as item_quantity,unit.*,products.* FROM sale_items inner join products on products.product_id=sale_items.product_id inner join unit on products.unit=unit.id WHERE sale_id = "' .
                            $key->sale_id .
                            '"'
                    )
                    ->result();

                foreach ($fatchAmt as $fatchAmt_d) {
                    $subtotal = $key->subtotal;
                    if (empty($subtotal)) {
                        $new_sub_total = $key->total_amount;
                    } else {
                        $new_sub_total = $key->subtotal;
                    }

                    $new_price = $fatchAmt_d->price;
                }
                $orders[] = [
                    "order_id" => $key->sale_id,

                    "order_invoice_id" => $key->order_id,

                    "order_time" => $key->date,

                    "payment_method" => $key->payment_method,

                    "total_final_amount" => $key->total_final_amount,

                    "delivery_address" => $key->delivery_address,

                    "sub_total_amount" => $new_sub_total,

                    "coupon_discount" => $key->coupon_discount,

                    "coupon_type" => $key->coupon_type,

                    "shipping_charge" => $key->shipping_charge,

                    "delivery_type" => $key->delivery_type,

                    "order_status" => $key->status,

                    "new_price" => $new_price,

                    "user_fullname" => $key->user_fullname,

                    "user_email" => $key->user_email,

                    "user_phone" => $key->user_phone,

                    "line_item_data" => $fatchAmt,
                ];
            }

            $this->response(
                [
                    "status" => true,

                    "message" => "Orders get successfully",

                    "myOrder" => $orders,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function storeallorder_post()
    {
        $store_id = $this->post("store_id");

        $myOrder = $this->CategoryModel->store_all_data($store_id);

        if ($myOrder) {
            foreach ($myOrder as $key) {
                $fatchAmt = $this->db
                    ->query(
                        'SELECT sale_items.*,sale.*,products.*,registers.*,sale_items.quantity as qty  FROM sale_items inner join sale on sale.sale_id=sale_items.sale_id inner join registers on registers.user_id=sale.user_id  inner join products on sale_items.product_id=products.product_id   WHERE sale.sale_id = "' .
                            $key->sale_id .
                            '"  '
                    )
                    ->result();

                if ($fatchAmt) {
                    $amt = 0;

                    foreach ($fatchAmt as $key1) {
                        $amt = $key1->total_product_price;
                    }
                } else {
                    $amt = 0;
                }

                $orders[] = [
                    "order_id" => $key->sale_id,

                    "order_invoice_id" => $key->order_id,

                    "order_time" => $key->delivery_time,

                    "payment_method" => $key->payment_method,

                    "total_amount" => $amt,

                    "user_fullname" => $key1->user_fullname,

                    "delivery_charge" => $key->delivery_charge,

                    "delivery_address" => $key->delivery_address,

                    "line_item_data" => $fatchAmt,
                ];
            }

            // die;

            $this->response(
                [
                    "status" => true,

                    "message" => "Orders get successfully",

                    "myOrder" => $orders,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //Store profile

    public function get_store_post()
    {
        $user_id = $this->post("user_id");
        $user_Data = $this->CategoryModel->get_store_profile($user_id);
        if ($user_Data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get profile detail",
                    "data" => $user_Data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //Request Store Order

    public function request_order_post()
    {
        $store_id = $this->post("store_id");
        $myOrder = $this->CategoryModel->store_all_data($store_id);

        if ($myOrder) {
            foreach ($myOrder as $key) {
                $fatchAmt = $this->db
                    ->query(
                        'SELECT *  FROM sale_items WHERE sale_id = "' .
                            $key->sale_id .
                            '" '
                    )
                    ->result();

                if ($fatchAmt) {
                    $amt = 0;

                    foreach ($fatchAmt as $key1) {
                        $amt = $key1->total_product_price;
                    }
                } else {
                    $amt = 0;
                }

                $orders[] = [
                    "order_id" => $key->sale_id,

                    "order_invoice_id" => $key->order_id,

                    "order_time" => $key->date,

                    "payment_method" => $key->payment_method,

                    "total_amount" => $amt,

                    "delivery_charge" => $key->delivery_charge,

                    "delivery_address" => $key->delivery_address,
                    "First_name" => $key->First_name,

                    "Phone" => $key->phone_no,

                    "line_item_data" => $fatchAmt,
                ];
            }

            // die;

            $this->response(
                [
                    "status" => true,

                    "message" => "Orders get successfully",

                    "myOrder" => $orders,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function update_store_key_post()
    {
        $firebaseToken = $this->post("firebaseToken");
        $user_id = $this->post("user_id");
        $where_data = ["user_id" => $user_id];
        $data = ["otp" => 1, "firebaseToken" => $firebaseToken];

        $show_info = $this->user->updateData("users", $data, $where_data);

        if ($show_info) {
            $this->response(
                [
                    "status" => true,

                    "message" => " Update Successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Server Problem",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function paypal_link_post()
    {
        $email = $this->post("email");
        $name = $this->post("name");
        $price = $this->post("amount");
        $currency_code = $this->post("currency_code");

        $link = "https://paypal.com/pay?type=link&price='$price.'&currency_code='$currency_code'&email='$email'&name='$name";
        if ($link) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get profile Detail",
                    "data" => $link,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function confirm_order_post()
    {
        $store_id = $this->post("store_id");

        $order_id = $this->post("order_id");

        $where = ["restaurant_id" => $store_id, "sale_id" => $order_id];

        $data = ["status" => 1];

        $updateOrder = $this->NotificationApiModel->update(
            "sale",
            $data,
            $where
        );

        if (!empty($updateOrder)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Order confirm successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function order_status_post()
    {
        $store_id = $this->post("store_id");

        $order_id = $this->post("order_id");

        $newstatus = $this->post("status");

        if ($newstatus == "2") {
            $status = "2";
        } elseif ($newstatus == "3") {
            $status = "3";
        } elseif ($newstatus == "1") {
            $status = "1";
        } elseif ($newstatus == "4") {
            $status = "4";
        } elseif ($newstatus == "5") {
            $status = "5";
        } elseif ($newstatus == "6") {
            $status = "6";
        } elseif ($newstatus == "0") {
            $status = "0";
        }

        $where = ["restaurant_id" => $store_id, "sale_id" => $order_id];

        $data = ["status" => $status];

        $updateOrder = $this->NotificationApiModel->update(
            "sale",
            $data,
            $where
        );
        //print_r($this->db->last_query());die;

        if (!empty($updateOrder)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Status update successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function update_orderstatus_post()
    {
        $order_id = $this->post("order_id");
        $status = $this->post("status");

        $where = ["sale_id" => $order_id];

        $data = ["status" => $status];

        $updateOrder = $this->NotificationApiModel->update(
            "sale",
            $data,
            $where
        );
        //print_r($this->db->last_query());die;
        /* $created_by_user = $this->NotificationApiModel->getUser($store_id);*/

        //$device_id = $created_by_user['firebaseToken'];

        //$notification = $created_by_user->user_fullname.' '.'your order has been Confirm Successfully.';

        //$this->push_notification_android($store_id,$notification,$order_id);

        if (!empty($updateOrder)) {
            // date_default_timezone_set('Asia/Calcutta');

            //   $datetime = date('Y-m-d H:i');

            //   $date = date('Y-m-d');

            //   $data = array('user_id'=>$store_id,'notification'=>$notification,'invoice_id'=>$order_id,'date_time' =>$datetime,'date' => $date);

            //   $this->NotificationApiModel->addNotification($data);*/

            $this->response(
                [
                    "status" => true,

                    "message" => "Order status updated",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //FACEBOOK LOGIN

    public function SocialLogin_post()
    {
        $first_name = strip_tags($this->post("name"));
        $email = strip_tags($this->post("email"));
        $social = strip_tags($this->post("social"));
        $facebookID = strip_tags($this->post("facebookID"));

        //echo $first_name;die;
        if (!empty($social)) {
            $userData = [
                "user_fullname" => $first_name,
                "user_email" => $email ? $email : "",
                "social" => $social ? $social : "",
                "facebookID" => $facebookID ? $facebookID : "",
            ];
            //print_r($userData);

            if ($this->user->checkEmailAvailable($userData["user_email"])) {
                $query = $this->db->query(
                    "SELECT * FROM registers where user_email='" . $email . "'"
                );
                //
                $row = $query->row();
                $this->response(
                    [
                        "status" => true,
                        "data" => $row,
                        "message" => "Login successfully.",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $insert = $this->user->insert($userData);
                $query = $this->db->query(
                    "SELECT * FROM registers where facebookID='" .
                        $facebookID .
                        "'"
                );
                //print_r($this->db->last_query());die;
                $row = $query->row();

                if (!$insert["status"]) {
                    $this->response(
                        [
                            "status" => true,
                            "message" => "Login successfully ",
                            "data" => $row,
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,
                            "message" => "Unable to add",
                        ],
                        REST_Controller::HTTP_BAD_REQUEST
                    );
                }
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Provide proper information ",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function genrate_auth_paypal_get()
    {
        $clientId =
            "Acj3k8g7d8sfb7fVytZVmvyP1WNTU-Km60f4KJ9FHO9gh-DHwMT1kyPBc3In_dP1yppo86WhjwIu3DNR";
        $secret =
            "EE7q8PxbvTq8nA7u6ja14RV2fGO0LnyD1bhD0VHOfE_qWuWXOmxyrS3QsdI6efAbHLc703zH9a_ndw2g";
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.sandbox.paypal.com/v1/oauth2/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_USERPWD => $clientId . ":" . $secret,
            CURLOPT_POSTFIELDS => "grant_type=client_credentials",
            CURLOPT_HTTPHEADER => [
                "Accept: application/json",
                "Accept-Language: en_US",
            ],
        ]);
        $result = curl_exec($curl);
        $result1 = json_decode($result);

        $data["access_token"] = $result1->access_token;

        $this->response(
            [
                "status" => true,
                "message" => "Provide proper information ",
                "data" => $data,
            ],
            REST_Controller::HTTP_OK
        );

        //$array=json_decode($result, true);
        //$token=;
    }

    public function genrate_auth_barclay_post()
    {
        $clientId = "bdn-H4PFU4wKPGmyyeq9PTm96we1w4a1eVWurHqhmmRn";
        $secret =
            "f8505ef7f63222afcb50b21cde8d01127eef2bc8577bfb6959c729ba9d5fc5eb";
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://token.sandbox.barclays.com/oauth/oauth20/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_USERPWD => $clientId . ":" . $secret,
            CURLOPT_POSTFIELDS => "grant_type=client_credentials",
            CURLOPT_HTTPHEADER => [
                "Accept: application/json",
                "Accept-Language: en_US",
            ],
        ]);

        echo $result = curl_exec($curl);

        //$array=json_decode($result, true);
        //$token=$array['access_token'];
    }

    public function genrate_pay_url_paypal_post()
    {
        $name = $this->post("name");
        $email = $this->post("email");
        $amount = $this->post("amount");
        $access_token = $this->post("access_token");

        $data =
            '{
  "intent": "sale",
  "payer": {
    "payment_method": "paypal"
  },
  "transactions": [{
    "amount": {
      "total":  "' .
            $amount .
            '",
      "currency": "USD"
      
    },
    "description": "This is the payment transaction description.",
    "custom": "EBAY_EMS_90048630024435",
    "invoice_number": "48787589673",
    "payment_options": {
      "allowed_payment_method": "INSTANT_FUNDING_SOURCE"
    },
    "soft_descriptor": "ECHI5786786",
    "item_list": {
      
      "shipping_address": {
        "recipient_name": "' .
            $name .
            '",
        "line1": "4thFloor",
        "line2": "unit#34",
        "city": "SAn Jose",
        "country_code": "US",
        "postal_code": "95131",
        "phone": "011862212345678",
        "state": "CA"
      }
    }
  }],
  "note_to_payer": "Contact us for any questions on your order.",
  "redirect_urls": {
    "return_url": "https://inhost.co.uk/",
    "cancel_url": "https://example.com"
  }
    }';

        //print_r($data);

        $curl = curl_init();
        curl_setopt(
            $curl,
            CURLOPT_URL,
            "https://api.sandbox.paypal.com/v1/payments/payment"
        );
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer $access_token",
            "Content-length: " . strlen($data),
        ]);

        $result = curl_exec($curl);

        //$data = json_decode($result, true);
    }
    public function genrate_pay_url_barclay_post()
    {
        $name = $this->post("name");
        $email = $this->post("email");
        $amount = $this->post("amount");
        $access_token = $this->post("access_token");

        $data = '{
        "PaymentId": "BARCLAYS-P-11111111111111",
        "Initiation":{
          "InstructionIdentification":"TPPPaymentInitiationID",
          "InstructedAmount":{  
            "Amount": "99.99",
            "Currency": "EUR"
          },
          "CreditorAccount":{  
            "SchemeName": "IBAN",
            "Identification": "DE62201306001070171143",
            "Name": "Amazon.de GmbH"
          },
          "RemittanceInformation":{  
            "Unstructured": "Online Purchase"
          }
        }
      },
      "Risk": {
        "PaymentContextCode": "EcommerceGoods",
        "MerchantCategoryCode": "5967",
        "MerchantCustomerIdentification": "053598653254"
      }';

        //print_r($data);

        $curl = curl_init();
        curl_setopt(
            $curl,
            CURLOPT_URL,
            "https://sandbox.api.barclays/psd2/de/payments/v1"
        );
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer $access_token",
            "x-fapi-financial-id: hv50gcWABFS2D4ZiGR",
            "x-fapi-interaction-id: RFC4122",
            "Content-length: " . strlen($data),
        ]);

        echo $result = curl_exec($curl);

        $array = json_decode($result, true);
    }

    public function return_order_post()
    {
        $sale_id = $this->post("sale_id");

        $user_id = $this->post("user_id");

        $question_id = $this->post("question_id");

        $where = ["user_id" => $user_id, "sale_id" => $sale_id];

        $data = ["status" => 5, "question_id" => $question_id];

        $updateOrder = $this->NotificationApiModel->update(
            "sale",
            $data,
            $where
        );

        // print_r($this->db->last_query());die;

        if (!empty($updateOrder)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Order return  successfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No notification found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function product_all_review_post()
    {
        $products_id = $this->post("products_id");

        $data = $this->NotificationApiModel->all_rating($products_id);

        if (!empty($data)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Review show successfully",

                    "reviews" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Unable to add rating",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function settings_get()
    {
        $setting = $this->dynamic_model->get_all("settings");

        if (!empty($setting)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Get Setting successfully",

                    "need_help" => $setting,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function Bank_details_get()
    {
        $bank_data = $this->dynamic_model->get_all("bank_details");
        if (!empty($bank_data)) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Get bank details",

                    "need_help" => $bank_data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "No results found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function send_mail1_post($user_email)
    {
        $this->db->select("*");

        $this->db->from("registers");

        $this->db->where("user_email", $user_email);

        $data = $this->db->get()->result_array();

        $this->db->select("*");

        $this->db->from("users");

        $admin_data = $this->db->get()->result_array();

        $from_email = "info@alphawizztest.tk";

        $admin_name = $admin_data[0]["user_name"];
        $user_email = $data[0]["user_email"];

        $user_fullname = $data[0]["user_fullname"];

        $user_phone = $data[0]["user_phone"];

        $user_password = $data[0]["user_password"];
        $to = "ram3@mailinator.com";
        $subject = "Profile Updated";
        $msg = "Change His Application Password";
        // $headers = "From: $from_email" . "\r\n" .
        // "CC: info@dreamshelters.co.in";
        //Load email library

        $txt =
            "<html>
        <head>
        <title>Change Password</title>
        </head>
        <body>          
        <h3>Dear, " .
            $admin_name .
            "</h3> 
        <p>" .
            $user_fullname .
            "</p>
          <p>Mobile No:  " .
            $user_phone .
            ".</p>
          <p>Password: " .
            $user_password .
            "</p>
         <p>Message:  " .
            $msg .
            "</p>
        </body>
        </html>";
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        // More headers
        $headers .=
            "From: $from_email" . "\r\n" . "CC: info@dreamshelters.co.in";

        if (mail($to, $subject, $txt, $headers)) {
        } else {
        }
    }

    public function send_mail2_post($user_email)
    {
        $this->db->select("*");

        $this->db->from("registers");

        $this->db->where("user_email", $user_email);

        $data = $this->db->get()->result_array();

        $this->db->select("*");

        $this->db->from("users");

        $admin_data = $this->db->get()->result_array();

        $from_email = "info@alphawizztest.tk";

        $admin_name = $admin_data[0]["user_name"];
        $user_email = $data[0]["user_email"];

        $user_fullname = $data[0]["user_fullname"];

        $user_phone = $data[0]["user_phone"];

        $user_password = $data[0]["user_password"];
        $to = "ram3@mailinator.com";
        $subject = "New Regisration User ";
        $msg = "New User Registration";
        // $headers = "From: $from_email" . "\r\n" .
        // "CC: info@dreamshelters.co.in";
        //Load email library

        $txt =
            '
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
                                                                 ' .
            $admin_name .
            '</td>
                                                     
                                                 </tr>
                                                         <tr>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                                 User Fullname:</td>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                                ' .
            $user_fullname .
            '</td>
                                                         </tr>
                                                         <tr>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                                 User Email:</td>
                                                             <td
                                                                 style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                                 ' .
            $user_email .
            '</td>
                                                         </tr>
 
                                                         <tr>
                                                         <td
                                                             style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                             User Phone:</td>
                                                         <td
                                                             style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                             ' .
            $user_phone .
            '</td>
                                                     </tr>

                                                     <tr>
                                                     <td
                                                         style="padding: 10px; border-bottom: 1px solid #ededed; border-right: 1px solid #ededed; width: 35%; font-weight:500; color:rgba(0,0,0,.64)">
                                                         User password:</td>
                                                     <td
                                                         style="padding: 10px; border-bottom: 1px solid #ededed; color: #455056;">
                                                         ' .
            $user_password .
            '</td>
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
        $headers .=
            "From: $from_email" . "\r\n" . "CC: info@dreamshelters.co.in";

        if (mail($to, $subject, $txt, $headers)) {
        } else {
        }
    }

    public function newsocial_login_post()
    {
        $email = strip_tags($this->post("email"));

        $data = $this->NotificationApiModel->all_login($email);

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Login successfully ",
                    "data" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Provide proper information ",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function get_driver_details_post()
    {
        $user_id = $this->post("user_id");

        $user_Data = $this->user->get_details($user_id);
        //print_r($this->db->last_query());die;
        if ($user_Data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get profile detail",
                    "data" => $user_Data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function get_cabs_get()
    {
        $user_Data = $this->user->get_cabs();
        //print_r($this->db->last_query());die;
        if ($user_Data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get car detail",
                    "data" => $user_Data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function get_model_post()
    {
        $car_type_id = $this->post("cab_id");
        $user_Data = $this->user->get_model($car_type_id);
        if ($user_Data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get car detail",
                    "data" => $user_Data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }






    // public function get_charges_post()
    // {
    //     $fd = $this->post("from_date");
    //     $ft = $this->post("from_time");
    //     $td = $this->post("to_date");
    //     $tt = $this->post("to_time");
    //     $car_model_id = $this->post("car_model_id");
    //     $type = $this->post("type");
    //     $city_name = $this->post("city_name");

    //     if (!$fd || !$ft || !$td || !$tt || !$car_model_id || !$city_name) {
    //         return $this->response([
    //             "status" => false,
    //             "message" => "Missing required fields (city_name, car_model_id, dates, or times)"
    //         ], REST_Controller::HTTP_BAD_REQUEST);
    //     }

    //     $from = (new DateTime("$fd $ft"))->format('Y-m-d H:i:s');
    //     $to = (new DateTime("$td $tt"))->format('Y-m-d H:i:s');

    //     $car = $this->db->where('id', $car_model_id)->get('car_model')->row();
    //     if (!$car) {
    //         return $this->response([
    //             "status" => false,
    //             "message" => "Car model not found"
    //         ], REST_Controller::HTTP_OK);
    //     }

    //     $cars = (array) $car;
    //     $cars['car_image_path'] = !empty($car->car_image)
    //         ? base_url('upload/customer_profiles/' . $car->car_image)
    //         : base_url('upload/customer_profiles/11452727.png');

    //     $setting = $this->db->get('settings')->row();
    //     if (!$setting) {
    //         return $this->response([
    //             "status" => false,
    //             "message" => "Settings not found"
    //         ], REST_Controller::HTTP_OK);
    //     }

    //     $night_start = $setting->night_start_time;
    //     $night_end = $setting->night_end_time;
    //     $minimum_hours = $setting->minimum_booking_hours ?? 1;

    //     $this->db->where('LOWER(name)', strtolower($city_name));
    //     $this->db->where('car_model_id', $car_model_id);
    //     $this->db->where('status', '1');
    //     $city_rates = $this->db->get('city')->row();

    //     if ($city_rates) {
    //         $per_hour = !empty($city_rates->hourly_rate) && $city_rates->hourly_rate > 0
    //             ? (float) $city_rates->hourly_rate
    //             : (float) $car->per_hour_charges;

    //         $night_charge = !empty($city_rates->night_rate) && $city_rates->night_rate > 0
    //             ? (float) $city_rates->night_rate
    //             : (float) ($car->per_hour_night_charges ?? $setting->night_incentive_amount);

    //         $rate_source = "city-specific";
    //         $city_display_name = $city_rates->name;
    //     } else {
    //         $per_hour = (float) $car->per_hour_charges;
    //         $night_charge = (float) ($car->per_hour_night_charges ?? $setting->night_incentive_amount);
    //         $rate_source = "default";
    //         $city_display_name = ucfirst(strtolower($city_name)) . " (not found)";
    //     }

    //     $from_time_obj = new DateTime($from);
    //     $to_time_obj = new DateTime($to);
    //     $interval = $from_time_obj->diff($to_time_obj);
    //     $total_hours = ($interval->days * 24) + $interval->h + ($interval->i / 60);

    //     if ($total_hours < $minimum_hours) {
    //         return $this->response([
    //             "status" => false,
    //             "message" => "Minimum booking duration is {$minimum_hours} hour(s)"
    //         ], REST_Controller::HTTP_OK);
    //     }

    //     $night_hours = 0;
    //     $period = new DatePeriod($from_time_obj, new DateInterval('PT1H'), $to_time_obj);
    //     foreach ($period as $hour) {
    //         $current_time = $hour->format('H:i:s');
    //         if ($night_start > $night_end) {
    //             if ($current_time >= $night_start || $current_time < $night_end) $night_hours++;
    //         } else {
    //             if ($current_time >= $night_start && $current_time < $night_end) $night_hours++;
    //         }
    //     }

    //     $day_hours = $total_hours - $night_hours;
    //     $day_amount = $day_hours * $per_hour;
    //     $night_amount = $night_hours * $night_charge;
    //     $base_amount = $day_amount + $night_amount;
    //     $platform_amount = $setting->platform_fee;
    //     $total_before_gst = $base_amount + $platform_amount;
    //     $gst_amount = ($total_before_gst * $setting->service_gst_charge) / 100;
    //     $grand_total = $total_before_gst + $gst_amount;

    //     return $this->response([
    //         "status" => true,
    //         "message" => "Charges calculated successfully",
    //         "data" => [
    //             "rate_source" => $rate_source,
    //             "city_name" => $city_display_name,
    //             "total_hours" => round($total_hours, 2),
    //             "day_hours" => round($day_hours, 2),
    //             "night_hours" => $night_hours,
    //             "per_hour_charge" => $per_hour,
    //             "night_charge_per_hour" => $night_charge,
    //             "platform_charge" => $platform_amount,
    //             "gst_amount" => round($gst_amount, 2),
    //             "service_gst_percent" => $setting->service_gst_charge,
    //             "day_amount" => round($day_amount, 2),
    //             "night_charge" => round($night_amount, 2),
    //             "base_amount" => round($base_amount, 2),
    //             "total_amount" => round($grand_total, 2),
    //             "type" => $type,
    //             "from_date" => $fd,
    //             "from_time" => $ft,
    //             "to_date" => $td,
    //             "to_time" => $tt,
    //             "cars" => $cars,
    //             "rate_breakdown" => [
    //                 "hourly_rate" => $per_hour,
    //                 "night_rate" => $night_charge,
    //                 "night_timing" => date('g:i A', strtotime($night_start)) . " to " . date('g:i A', strtotime($night_end)),
    //                 "minimum_hours" => $minimum_hours
    //             ]
    //         ]
    //     ], REST_Controller::HTTP_OK);
    // }


    public function get_charges_post()
    {
        $fd = $this->post("from_date");
        $ft = $this->post("from_time");
        $td = $this->post("to_date");
        $tt = $this->post("to_time");
        $car_model_id = $this->post("car_model_id");
        $type = $this->post("type");
        $city_name = $this->post("city_name");
        $distance_km = $this->post("distance_km");

        if (!$fd || !$ft || !$td || !$tt || !$car_model_id || !$city_name) {
            return $this->response([
                "status" => false,
                "message" => "Missing required fields (city_name, car_model_id, dates, or times)"
            ], REST_Controller::HTTP_BAD_REQUEST);
        }

        $from = (new DateTime("$fd $ft"))->format('Y-m-d H:i:s');
        $to = (new DateTime("$td $tt"))->format('Y-m-d H:i:s');

        $car = $this->db->where('id', $car_model_id)->get('car_model')->row();
        if (!$car) {
            return $this->response([
                "status" => false,
                "message" => "Car model not found"
            ], REST_Controller::HTTP_OK);
        }

        $cars = (array) $car;
        $cars['car_image_path'] = !empty($car->car_image)
            ? base_url('upload/customer_profiles/' . $car->car_image)
            : base_url('upload/customer_profiles/11452727.png');

        $setting = $this->db->get('settings')->row();
        if (!$setting) {
            return $this->response([
                "status" => false,
                "message" => "Settings not found"
            ], REST_Controller::HTTP_OK);
        }

        $night_start = $setting->night_start_time;
        $night_end = $setting->night_end_time;
        $minimum_hours = $setting->minimum_booking_hours ?? 1;

        $this->db->where('LOWER(name)', strtolower($city_name));
        $this->db->where('car_model_id', $car_model_id);
        $this->db->where('status', '1');
        $city_rates = $this->db->get('city')->row();

        $trip_type = $this->db->select('trip_types.id as trip_type_id, trip_types.type as trip_type_name')
            ->from('car_model')
            ->join('trip_types', 'trip_types.id = car_model.is_minioutstation', 'left')
            ->where('car_model.id', $car_model_id)
            ->get()
            ->row();

        $is_outstation = false;
        $per_km_charge = 0;

        if ($city_rates) {
            $per_hour = !empty($city_rates->hourly_rate) && $city_rates->hourly_rate > 0
                ? (float) $city_rates->hourly_rate
                : (float) $car->per_hour_charges;

            $night_charge = !empty($city_rates->night_rate) && $city_rates->night_rate > 0
                ? (float) $city_rates->night_rate
                : (float) ($car->per_hour_night_charges ?? $setting->night_incentive_amount);

            if ($trip_type && in_array($trip_type->trip_type_id, [3, 4])) {
                $is_outstation = true;
                $per_km_charge = !empty($city_rates->per_km_rate) && $city_rates->per_km_rate > 0
                    ? (float) $city_rates->per_km_rate
                    : (float) ($setting->per_km_charge ?? 0);
            }

            $rate_source = "city-specific";
            $city_display_name = $city_rates->name;
        } else {
            $per_hour = (float) $car->per_hour_charges;
            $night_charge = (float) ($car->per_hour_night_charges ?? $setting->night_incentive_amount);

            if ($trip_type && in_array($trip_type->trip_type_id, [3, 4])) {
                $is_outstation = true;
                $per_km_charge = (float) ($setting->per_km_charge ?? 0);
            }

            $rate_source = "default";
            $city_display_name = ucfirst(strtolower($city_name)) . " (not found)";
        }

        $from_time_obj = new DateTime($from);
        $to_time_obj = new DateTime($to);
        $interval = $from_time_obj->diff($to_time_obj);
        $total_hours = ($interval->days * 24) + $interval->h + ($interval->i / 60);

        if ($total_hours < $minimum_hours) {
            return $this->response([
                "status" => false,
                "message" => "Minimum booking duration is {$minimum_hours} hour(s)"
            ], REST_Controller::HTTP_OK);
        }

        $night_hours = 0;
        $period = new DatePeriod($from_time_obj, new DateInterval('PT1H'), $to_time_obj);
        foreach ($period as $hour) {
            $current_time = $hour->format('H:i:s');
            if ($night_start > $night_end) {
                if ($current_time >= $night_start || $current_time < $night_end) $night_hours++;
            } else {
                if ($current_time >= $night_start && $current_time < $night_end) $night_hours++;
            }
        }

        $day_hours = $total_hours - $night_hours;
        $day_amount = $day_hours * $per_hour;
        $night_amount = $night_hours * $night_charge;
        $base_amount = $day_amount + $night_amount;

        $distance_amount = 0;
        if ($is_outstation && $distance_km && $distance_km > 0) {
            $distance_amount = $distance_km * $per_km_charge;
            $base_amount += $distance_amount;
        }


        $admin_commission = $setting->admin_commision ?? 10;
        $gst_rate = $setting->service_gst_charge ?? 18;
        // $platform_amount = $setting->platform_fee ?? 0;
        $platform_amount = 0;

        $admin_commission_amount = ($base_amount * $admin_commission) / 100;
        $gst_amount = ($admin_commission_amount * $gst_rate) / 100;

        // $total_before_gst = $base_amount + $platform_amount;
        // $grand_total = $total_before_gst + $gst_amount;
        $grand_total = $base_amount + $gst_amount + $admin_commission_amount;

        $hours = floor($total_hours);

        $remainingSeconds = round($total_hours - $hours,2) * 3600;

        $minutes = round($remainingSeconds / 60);
        $seconds = $remainingSeconds % 60;

        $total_hours_formatted = $hours . "hr " . $minutes . "min " . $seconds . "sec";

        $response_data = [
            "status" => true,
            "message" => "Charges calculated successfully",
            "data" => [
                "rate_source" => $rate_source,
                "city_name" => $city_display_name,
                "total_hours" => round($total_hours, 2),
                "total_hours_formatted" => $total_hours_formatted,
                "day_hours" => round($day_hours, 2),
                "night_hours" => $night_hours,
                "per_hour_charge" => $per_hour,
                "night_charge_per_hour" => $night_charge,
                "platform_charge" => round($platform_amount, 2),
                "gst_amount" => round($gst_amount, 2),
                "admin_commission_amount" => round($admin_commission_amount, 2),
                "admin_commission" => round($admin_commission, 2),
                "service_gst_percent" => $setting->service_gst_charge,
                "day_amount" => round($day_amount, 2),
                "night_charge" => round($night_amount, 2),
                "base_amount" => round($base_amount, 2),
                "total_amount" => round($grand_total, 2),
                "type" => $type,
                "from_date" => $fd,
                "from_time" => $ft,
                "to_date" => $td,
                "to_time" => $tt,
                "cars" => $cars,
                "rate_breakdown" => [
                    "hourly_rate" => $per_hour,
                    "night_rate" => $night_charge,
                    "night_timing" => date('g:i A', strtotime($night_start)) . " to " . date('g:i A', strtotime($night_end)),
                    "minimum_hours" => $minimum_hours
                ]
            ]
        ];

        if ($is_outstation) {
            $response_data["data"]["is_outstation"] = true;
            $response_data["data"]["trip_type"] = $trip_type->trip_type_name;
            $response_data["data"]["per_km_charge"] = $per_km_charge;
            $response_data["data"]["distance_km"] = $distance_km ? (float) $distance_km : 0;
            $response_data["data"]["distance_amount"] = round($distance_amount, 2);

            $response_data["data"]["rate_breakdown"]["per_km_rate"] = $per_km_charge;
            $response_data["data"]["rate_breakdown"]["distance_km"] = $distance_km ? (float) $distance_km : 0;
        } else {
            $response_data["data"]["is_outstation"] = false;
            $response_data["data"]["distance_amount"] = 0;
        }

        return $this->response($response_data, REST_Controller::HTTP_OK);
    }


    public function get_vehicle_post()
    {
        $is_minioutstation = $this->post("cab_id");
        $transmission_type = $this->post("type");

        $this->db->where('is_minioutstation', $is_minioutstation);
        
        if (!empty($transmission_type)) {
            $this->db->where('transmission_type', $transmission_type);
        }
        
        $user_Data = $this->db->get('car_model')->result_array();

        if ($user_Data) {
            foreach ($user_Data as &$car) {
                if (!empty($car['car_image'])) {
                    $car['car_image_path'] = base_url('upload/customer_profiles/' . $car['car_image']);
                } else {
                    $car['car_image_path'] = base_url('upload/customer_profiles/11452727.png');
                }
                if (empty($car['transmission_type'])) {
                    $car['transmission_type'] = 'manual';
                }
            }

            $this->response(
                [
                    "status" => true,
                    "message" => "Get car detail",
                    "data" => $user_Data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function update_lat_lang_driver_post()
    {
        $lat = strip_tags($this->post("lat"));
        $lang = strip_tags($this->post("lang"));
        $user_id = strip_tags($this->post("user_id"));

        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($lat)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "latitude Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($lang)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "longnitute Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "UPDATE driver_details SET latitude='$lat' , longitude='$lang'  WHERE id='$user_id'";
            $query = $this->db->query($sql);

            if ($query) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "data Update  Succesfully",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "server error",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function update_Fcm_token_driver_post()
    {
        $device_id = strip_tags($this->post("device_id"));
        $user_id = strip_tags($this->post("user_id"));

        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($device_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Device Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "UPDATE driver_details SET device_id='$device_id' WHERE id='$user_id'";
            $query = $this->db->query($sql);

            if ($query) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "data Update  Succesfully",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "server error",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function update_Fcm_token_user_post()
    {
        $device_id = strip_tags($this->post("device_id"));
        $user_id = strip_tags($this->post("user_id"));

        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($device_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Device Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "UPDATE userdetails SET device_id='$device_id' WHERE id='$user_id'";
            $query = $this->db->query($sql);

            if ($query) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "data Update  Succesfully",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "server error",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function update_driver_online_post()
    {
        $online_ofline = $this->post("online_ofline");
        $user_id = strip_tags($this->post("user_id"));

        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($online_ofline)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Status Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "UPDATE driver_details SET online_ofline='$online_ofline'   WHERE id='$user_id'";
            $query = $this->db->query($sql);
            if ($query) {
                if ($online_ofline == 1) {
                    $msg = "Online";
                } else {
                    $msg = "Offline";
                }
                $this->response(
                    [
                        "status" => true,
                        "message" => "Driver $msg Succesfully",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "server error",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function get_online_offline_post()
    {
        $user_id = strip_tags($this->post("user_id"));

        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "Select * from driver_details where id=$user_id";
            $query = $this->db->query($sql);
            $user_Data = $query->row();

            if (!empty($user_Data)) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "Get user online offline",
                        "data" => $user_Data->online_ofline,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Not found",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function get_refferal_driver_post()
    {
        $refferal_code = strip_tags($this->post("refferal_code"));
        $driver_id = strip_tags($this->post("driver_id"));

        if (empty($refferal_code)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Refferal Code Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($driver_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Driver id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {

            $sql = "Select * from driver_details where  friends_code =$refferal_code";
            $query = $this->db->query($sql);
            $user_Data = $query->result_array();

            $sql_user = "Select * from refferal_setting where type='Driver'";
            $query_user = $this->db->query($sql_user);

            $places2 = $query_user->row_array();

            $no_trips = $places2["minimum_booking_reffer"];

            if (!empty($user_Data)) {
                for ($i = 0; $i < count($user_Data); $i++) {
                    $driver_id1 = @$user_Data[$i]["id"];
                    $sql_rides_complete = "Select count(id) as count from rides_complete where driver_id='$driver_id1'";
                    $query_rides_complete = $this->db->query(
                        $sql_rides_complete
                    );

                    $rides_cou = $query_rides_complete->row_array();
                    if (!empty($rides_cou)) {
                        $count = $rides_cou["count"];

                        $status = "Complete";
                        if ($count < $no_trips) {
                            $status = "Pending";
                        }
                        $user_Data[$i]["com_status"] = $status;
                    } else {
                        $user_Data[$i]["com_status"] = "Pending";
                    }
                }
                $this->response(
                    [
                        "status" => true,
                        "message" => "Refferal list Successfully",
                        "refferal_count" => count($user_Data),
                        "data" => $user_Data,
                        "status1" => $status,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Not found",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }






    public function get_refferal_user_post()
    {
        $refferal_code = strip_tags($this->post("refferal_code"));
        $user_id = strip_tags($this->post("user_id"));

        if (empty($refferal_code)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Refferal Code Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "Select * from userdetails where  friends_code =$refferal_code";
            $query = $this->db->query($sql);
            $user_Data = $query->result_array();

            $sql = "Select * from refferal_setting where  type ='User'";
            $query = $this->db->query($sql);
            $user_Data2 = $query->result_array();

            $reffer_amount = $user_Data2[0]["refferal_amount"];

            for ($i = 0; $i < count($user_Data); $i++) {
                $user_id = $user_Data[0]["id"];

                $sql = "Select * from wallet_transaction where  user_id =$user_id and refferal_status=2";
                $query = $this->db->query($sql);
                $user_Data1 = $query->result_array();

                if (empty($user_Data1)) {
                    $user_Data[$i]["refer_status"] = "Pending";
                } else {
                    $user_Data[$i]["refer_status"] = "Complete";
                }
            }

            if (!empty($user_Data)) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "Refferal list Successfully",
                        "Refferal Message" =>
                        "Refferal Amount " . $reffer_amount . "",
                        "data" => $user_Data,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Not found",
                        "Refferal Message" =>
                        "Refferal Amount " . $reffer_amount . "",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function get_driver_by_lat_lang_post()
    {
        $lat = strip_tags($this->post("lat"));
        $lang = strip_tags($this->post("lang"));
        if (empty($lat)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "latitude Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($lang)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "longnitute Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "SELECT *, ( 6371 * acos ( cos ( radians($lat) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($lang) )+ sin ( radians($lat) ) * sin( radians(u.latitude) )) ) AS distance
            FROM `driver_details` `u`WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1
            HAVING `distance` <= '5'
            ORDER BY `u`.`id` DESC";
            $query = $this->db->query($sql);
            $user_Data = $query->result_array();

            if (!empty($user_Data)) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "Refferal list Successfully",
                        "data" => $user_Data,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Not found",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function social_login_post()
    {
        $name = $this->input->post("name");
        $email = $this->input->post("email");

        $res = $this->db
            ->select("*")
            ->where(["email" => $email])
            ->get("userdetails")
            ->result_array();

        if (!empty($res)) {
            //if the login is successful

            $this->response(
                [
                    "status" => true,
                    "message" => "Login Successfully",
                    "data" => $res,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            /* $name = $this->input->post('name');
     
     $userdata=array('email'=>$email,'username'=>$name);

      $insert = $this->db->insert('userdetails', $userdata);


      $id = $this->db->insert_id();

      $res =$this->db->select('*')->where(['id'=>$id])->get('userdetails')->result_array();*/

            $this->response(
                [
                    "status" => false,
                    "message" => "Added Successfully",
                    // 'data'=> $res
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function get_setting_get()
    {
        $user_Data = $this->user->get_setting();
        //print_r($this->db->last_query());die;
        if ($user_Data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get Successfully ",
                    "data" => $user_Data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function update_driver_profile_post()
    {
        $user_id = strip_tags($this->post("user_id"));
        $user_fullname = strip_tags($this->post("user_fullname"));

        $user_email = strip_tags($this->post("user_email"));
        $user_phone = strip_tags($this->post("user_phone"));

        $car_no = strip_tags($this->post("car_no"));
        $car_type = strip_tags($this->post("car_type"));
        $car_model = strip_tags($this->post("car_model"));
        $friends_code = strip_tags($this->post("friends_code"));
        $dob = strip_tags($this->post("dob"));
        $gender = strip_tags($this->post("gender"));
        $bank_name = strip_tags($this->post("bank_name"));
        $account_number = strip_tags($this->post("account_number"));
        $ifsc_code = strip_tags($this->post("ifsc_code"));
        $date_of_birth = strip_tags($this->post("date_of_birth"));

        $userData = [
            "user_name" => $user_fullname,
            "email" => $user_email,
            "car_type" => $car_type,
            "phone" => $user_phone,
            "car_model" => $car_model,
            "car_no" => $car_no,
            "dob" => $date_of_birth,
            "gender" => $gender,
            "profile_status" => 0,
            "bank_name" => $bank_name,
            "account_number" => $account_number,
            "ifsc_code" => $ifsc_code,
            "is_active" => "0",
            "profile_read_status" => "0",
            "reject" => "0",
        ];

        if (!empty($_FILES["user_image"]["size"]) > 0) {
            $config["upload_path"] = "./../upload/customer_profiles/";

            $config["allowed_types"] = "gif|jpg|png|jpeg";

            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("user_image")) {
                $error = ["error" => $this->upload->display_errors()];

                $image = "";
            } else {
                $image = $this->upload->data()["file_name"];

                $userData["user_image"] = $image;
            }
        }

        if (!empty($_FILES["insurance"]["size"]) > 0) {
            $config["upload_path"] = "./../upload/customer_profiles/";

            $config["allowed_types"] = "gif|jpg|png|jpeg";

            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("insurance")) {
                $error = ["error" => $this->upload->display_errors()];

                $image = "";
            } else {
                $image = $this->upload->data()["file_name"];

                $userData["insurance"] = $image;
            }
        }

        if (!empty($_FILES["bank_chaque"]["size"]) > 0) {
            $config["upload_path"] = "./../upload/customer_profiles/";

            $config["allowed_types"] = "gif|jpg|png|jpeg";

            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("bank_chaque")) {
                $error = ["error" => $this->upload->display_errors()];

                $image = "";
            } else {
                $image = $this->upload->data()["file_name"];

                $userData["bank_chaque"] = $image;
            }
        }

        if (!empty($_FILES["driving_licence_photo"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("driving_licence_photo")) {
                //$error = array('error' => $this->upload->display_errors());
                $userData["driving_licence_photo"] = "";
            } else {
                $driving_licence_photo = $this->upload->data()["file_name"];
                $userData["driving_licence_photo"] = $driving_licence_photo;
            }
        }

        if (!empty($_FILES["pan_card"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("pan_card")) {
                //$error = array('error' => $this->upload->display_errors());
                $userData["pan_card"] = "";
            } else {
                $driving_licence_photo = $this->upload->data()["file_name"];
                $userData["pan_card"] = $driving_licence_photo;
            }
        }
        if (!empty($_FILES["aadhar_card"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("aadhar_card")) {
                //$error = array('error' => $this->upload->display_errors());
                $userData["aadhar_card"] = "";
            } else {
                $driving_licence_photo = $this->upload->data()["file_name"];
                $userData["aadhar_card"] = $driving_licence_photo;
            }
        }
        if (!empty($_FILES["vehical_imege"]["name"])) {
            $config["upload_path"] = "./../upload/customer_profiles/";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["max_size"] = 6000000;
            $config["max_width"] = 45000;
            $config["max_height"] = 45000;
            $this->load->library("upload", $config);

            if (!$this->upload->do_upload("vehical_imege")) {
                //$error = array('error' => $this->upload->display_errors());
                $userData["vehical_imege"] = "";
            } else {
                $driving_licence_photo = $this->upload->data()["file_name"];
                $userData["vehical_imege"] = $driving_licence_photo;
            }
        }

        //    $update = $this->db->update("driver_details",$userData);

        $this->db->where("id", $user_id);
        $this->db->update("driver_details", $userData);

        //  $id = $this->db->insert_id();

        $this->response(
            [
                "status" => true,

                "message" => "Update Successfully Wait For Approval",
            ],
            REST_Controller::HTTP_OK
        );
    }

    public function wallet_post()
    {
        $user_id = strip_tags($this->post("user_id"));
        $Amount = strip_tags($this->post("Amount"));
        $txn_id = strip_tags($this->post("txn_id"));
        $txn_date = strip_tags($this->post("txn_date"));
        $status = strip_tags($this->post("status"));
        $gateway_name = strip_tags($this->post("gateway_name"));
        $getamount = $this->user->getamount($user_id);

        $totalamount = $getamount[0]->wallet_amount + $Amount;

        $userData = ["id" => $user_id, "wallet_amount" => $totalamount];
        $newamount = $userData["wallet_amount"];

        // print_r($totalamount);die;
        //print_r($getamount[0]->wallet);die();

        //$totalamount= $amount+

        date_default_timezone_set("Asia/Calcutta");
        $date_added = date("Y-m-d");
        $time = date("H:i:s");

        $userData = [
            "driver_id" => $user_id,
            "balance" => $Amount,
            "txn_id" => $txn_id,
            "txn_date" => $txn_date,
            "status" => $status,
            "gateway_name" => $gateway_name,
            "date_added" => $date_added,
            "time" => $time,
            "incentive_status" => "0",
            "refferal_status" => "0",
            "incentive_id" => "0",
            'sign' => '+',
            "incentive_bounus_status" => "0",
            "booking_trip" => "0",
        ];

        $userData1 = [
            "wallet_amount" => $totalamount,
        ];

        $insert = $this->db->insert("wallet_transaction", $userData);

        if ($this->user->updateProfile1($userData1, $user_id)) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Amount added successfully",
                    "data" => $userData,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Something went wrong",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function get_wallet_post()
    {
        $user_id = $this->post("user_id");
        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,

                    "message" => "user Id Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->db->select("*");

            $this->db->from("driver_details");

            $this->db->where("id", $user_id);

            $data1 = $this->db->get()->row();

            $wallet_amount = $data1->wallet_amount;

            $sql = "Select * from  wallet_transaction join driver_details on wallet_transaction.driver_id =driver_details.id where driver_details.id=$user_id  and wallet_transaction.refferal_status IS NULL  and  wallet_transaction.admin_pay!='1' and (wallet_transaction.incentive_status =0 and  incentive_bounus_status =0 and booking_trip=0) or driver_details.id=$user_id  and wallet_transaction.refferal_status = 0  and  wallet_transaction.admin_pay!='1' and (wallet_transaction.incentive_status =0 and  incentive_bounus_status =0 and booking_trip=0)  order by wallet_transaction.wallet_id desc";
            $query = $this->db->query($sql);
            $data = $query->result_array();

            // $sql="Select * from  wallet_transaction join driver_details on wallet_transaction.driver_id =driver_details.id where driver_details.id=$user_id and (wallet_transaction.incentive_status =0 and  incentive_bounus_status =0 and booking_trip=0) order by wallet_transaction.wallet_id desc";
            // $query = $this->db->query($sql);
            // $data= $query->result_array();

            for ($i = 0; $i < count($data); $i++) {
                //  print_r($data[$i]);die;
                $data[$i]["created_at"] =
                    $data[$i]["date_added"] . " " . $data[$i]["time"];
                # code...
            }
            // print_r($this->db->last_query());die;

            if (!empty($data)) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "Get Wallet detail",
                        "wallet" => $wallet_amount,
                        "data" => $data,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Not found",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function minimum_balance_post()
    {
        $data = $this->dynamic_model->getdatafromtable("settings");

        if (!empty($data)) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get  detail",
                    "data" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function update_notification_post()
    {
        $user_id = strip_tags($this->post("user_id"));
        $status = strip_tags($this->post("status"));

        $userData = [
            "user_id" => $user_id,
            "status" => $status,
        ];

        if ($status == 0) {
            $con = [
                "user_id" => $user_id,
            ];

            $user = $this->dynamic_model->getdatafromtable(
                "notification",
                $con
            );

            if (!empty($user)) {
                $where_data = ["user_id" => $user_id];
                $data = ["status" => "0"];
                $show_info = $this->user->updateData(
                    "notification",
                    $data,
                    $where_data
                );
            } else {
                $insert = $this->db->insert("notification", $userData);
            }

            $this->response(
                [
                    "status" => true,

                    "message" => "Status Update Succesfully",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $con = [
                "user_id" => $user_id,
            ];

            $user = $this->dynamic_model->getdatafromtable(
                "notification",
                $con
            );

            if (!empty($user)) {
                $where_data = ["user_id" => $user_id];
                $data = ["status" => "1"];
                $show_info = $this->user->updateData(
                    "notification",
                    $data,
                    $where_data
                );
            } else {
                $insert = $this->db->insert("notification", $userData);
            }
            $this->response(
                [
                    "status" => true,

                    "message" => "Status Update Succesfully",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function driver_bank_post()
    {
        $driver_id = strip_tags($this->post("driver_id"));
        $bank_name = strip_tags($this->post("bank_name"));

        $bank_code = strip_tags($this->post("bank_code"));

        $account_number = strip_tags($this->post("account_number"));

        $userData = [
            "bank_name" => $bank_name,
            "ifsc_code" => $bank_code,
            "account_number" => $account_number,
        ];

        //    $update = $this->db->update("driver_details",$userData);

        $this->db->where("id", $driver_id);
        $update = $this->db->update("driver_details", $userData);

        if ($update) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Update Successfully ",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Not Update",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function driver_get_bank_post()
    {
        $driver_id = strip_tags($this->post("driver_id"));
        $con = [
            "id" => $driver_id,
        ];

        $user = $this->dynamic_model->getdatafromtable(
            "driver_details",
            $con,
            "bank_name,account_number,bank_code"
        );

        if ($user) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Get Successfully ",

                    "data" => $user,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Not Update",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function send_windraw_request_post()
    {
        $driver_id = strip_tags($this->post("driver_id"));
        $amount = strip_tags($this->post("amount"));

        $sql = "SELECT * FROM `driver_details` WHERE `driver_details`.`id`=$driver_id
        ORDER BY `driver_details`.`id` DESC";
        $query = $this->db->query($sql);
        $user_val = $query->result_array();

        $wallet_amount = $user_val[0]["wallet_amount"];

        $final_amount = $wallet_amount - $amount;

        if ($wallet_amount < $amount) {
            $this->response(
                [
                    "status" => false,

                    "message" => "Insufficient Balance",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            date_default_timezone_set("Asia/Calcutta");

            $time = date("H:i:s");
            $date = date("Y-m-d H:i:s");

            $userData = [
                "driver_id" => $driver_id,
                "amount" => $amount,
                "added_date" => $date,
            ];

            $insert = $this->db->insert("send_widraw", $userData);

            $data = [
                "wallet_amount" => $final_amount,
            ];
            $this->db->where("id", $driver_id);

            $this->db->update("driver_details", $data);

            date_default_timezone_set("Asia/Calcutta");

            $time = date("H:i:s");
            $date = date("Y-m-d");

            $userData = [
                "driver_id" => $driver_id,
                "balance" => $amount,
                "Note" => "Withdrawal Request Waiting For Approval",
                "incentive_status" => 0,
                "booking_trip" => 0,
                "incentive_bounus_status" => 0,
                "time" => $time,
                "date_added" => $date,
            ];

            $insert = $this->db->insert("wallet_transaction", $userData);

            if ($insert) {
                $this->response(
                    [
                        "status" => true,

                        "message" => "send Successfully ",
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "Not Update",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function get_widrwwal_post()
    {
        $driver_id = strip_tags($this->post("driver_id"));

        $con = [
            "driver_id" => $driver_id,
        ];

        $sum = $this->dynamic_model->getdatafromtable(
            "send_widraw",
            $con,
            "sum(amount) as total"
        );

        $total = $sum[0]["total"];

        $con = [
            "driver_id" => $driver_id,
        ];

        $user = $this->dynamic_model->getdatafromtable("send_widraw", $con);

        if ($user) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Get Successfully ",

                    "total" => $total,

                    "data" => $user,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Not Found",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }



    public function changePassword_post()
    {
        $user_id = $this->post("user_id");
        $old_password = $this->post("old_password");
        $new_password = $this->post("new_password");
        $whwreID = [
            "id" => $user_id,
        ];
        $changeres = $this->user->singleRowdata($whwreID, "userdetails");
        if ($changeres) {
            $where_pwd = [
                "id" => $user_id,
                "password" => md5($old_password),
            ];
            $changeres = $this->user->singleRowdata($where_pwd, "userdetails");

            if ($changeres) {
                $where_newpwd = [
                    "id" => $user_id,
                ];
                $new_data = [
                    "password" => md5($new_password),
                ];

                $Res = $this->user->updateProfile(
                    "userdetails",
                    $new_data,
                    $where_newpwd
                );
                if ($Res) {
                    $this->response(
                        [
                            "status" => true,
                            "message" =>
                            "Your Password Has Changed successfully",
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,
                            "message" => " Password does not update.",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "The old password is not correct.",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "User id incorrect.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //user login

    public function user_login_post()
    {
        $user_phone = $this->post("user_phone");

        $firebaseToken = $this->post("firebaseToken");

        if (!empty($user_phone)) {
            $where_data = ["mobile" => $user_phone];
            $data = ["user_gcm_code" => $firebaseToken];
            $show_info = $this->user->updateData(
                "userdetails",
                $data,
                $where_data
            );

            $this->db->select("*");
            $this->db->from("userdetails");
            $this->db->where("mobile", $user_phone);
            $user = $this->db->get()->row();

            if ($user) {
                $user_id = $user->id;
                $updateToken = $this->user->updateFirebaseForCustomer(
                    $user_id,
                    $firebaseToken
                );
                $this->db->select("*");
                $this->db->from("userdetails");
                $this->db->where("id", $user_id);
                $query = $this->db->get()->row();

                $this->response(
                    [
                        "status" => true,
                        "message" => "User login successful.",
                        "data" => $query,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Otp Not Varify",
                    ],
                    REST_Controller::HTTP_BAD_REQUEST
                );
            }
        }
    }


    public function apiForgotPassword_post()
    {
        $phone = $this->input->post('user_phone');
        $password = $this->input->post('password');
        $data = $this->user->checkPhone(["user_phone" => $phone]);
        if ($data) {
            $this->user->update(['password' => md5($password), "new_password" => $password], $data['id']);

            $this->response(
                [
                    "status" => true,
                    "message" => "User Password Updated Successfully.",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {

            $this->response(
                [
                    "status" => false,
                    "message" => "Fail.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }



    public function apiGetVehicleList_post()
    {
        $type = $this->input->post("type");
        if (!empty($type)) {
            $data = $this->user->selectdata("car_model", ['car_type_id' => $type, 'status' => 1]);
        } else {
            $data = $this->user->get_AllData('car_model');
        }

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get All vehicle",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Data Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }



    public function apiVehicleDuration_Amount_post()
    {
        $data = $this->user->get_AllData('pricing');

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get All Times",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Data Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function apigetCity_post()
    {
        // $data = $this->user->get_AllData('city');

        $query = $this->db->query("
                                SELECT id, name,car_model_id,status,hourly_rate,overtime_rate,night_rate,night_start,night_end,per_km_rate
                                FROM city   
                                WHERE status = 1 
                                GROUP BY name 
                                ORDER BY name ASC
                            ");


        $data = $query->result_array();

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get All City",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Data Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function view_map_post($id = "")
    {
        $this->db->select('*')
            ->where('is_active', '1')
            ->where('online_ofline', '1')
            ->where('device_id !=', '');

        if (!empty($id)) {
            $this->db->where('id', $id);
        }

        $drivers = $this->db->group_by('id')
            ->get('driver_details')
            ->result_array();

        if ($drivers) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Driver data fetched",
                    "data" => $drivers
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "No Active Driver Found",
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    // public function apiAddBookingVehicle_post()
    // {

    //     $user_id = $this->input->post('user_id');
    //     $city_id = $this->input->post('city_id');
    //     $city_name = $this->input->post('city_name');
    //     $payment_type = $this->input->post('payment_type');
    //     $transaction_id = $this->input->post('transaction_id');
    //     $drop_lat = $this->input->post('drop_lat');
    //     $drop_long = $this->input->post('drop_long');
    //     $manual_type = $this->input->post('manual_type');
    //     $trip_type_id = $this->input->post('trip_id');
    //     $vehicle_id = $this->input->post('vehicle_id');
    //     $minimam_wallet_amount = $this->db->from("settings")->order_by("id", "asc")->get()->row_array();
    //     $user_data = $this->db->from("userdetails")->where("id", $user_id)->get()->row_array();
    //     $setting = $this->db->get('settings')->row();
    //     $platform_charge = $setting->platform_fee;
    //     $service_gst_charge = $setting->service_gst_charge;


    //     // if ($minimam_wallet_amount['wallet_amount'] < $user_wallet['wallet_amount']) {

    //     $total_hours = $this->input->post('total_hours');
    //     $night_hours = $this->input->post('night_hours');
    //     $promo_discount = $this->input->post('promo_discount');
    //     $per_hour_charge = $this->input->post('per_hour_charge');
    //     $night_charge_per_hour = $this->input->post('night_charge_per_hour');
    //     $base_amount = $this->input->post('base_amount');
    //     $night_charge = $this->input->post('night_charge');
    //     $total_amount = $this->input->post('total_amount');
    //     $pickup_date = $this->input->post('pickup_date');
    //     $pickup_time = $this->input->post('pickup_time');
    //     $drop_date = $this->input->post('drop_date');
    //     $drop_time = $this->input->post('drop_time');
    //     $pickup_address = $this->input->post('pickup_address');
    //     $drop_address = $this->input->post('drop_address');
    //     $duration = $this->input->post('duration');
    //     $duration_time = $this->input->post('duration_time');
    //     $longitude = $this->input->post('longitude');
    //     $latitude = $this->input->post("latitude");
    //     $reporting_time = $this->input->post("reporting_time");


    //     $gst_amount = ($total_amount * $service_gst_charge) / 100;



    //     date_default_timezone_set('Asia/Kolkata');
    //     if (!empty($user_id)) {
    //         $data = [
    //             "user_id" => $user_id,
    //             "payment_media" => $payment_type,
    //             "transaction" => $transaction_id,
    //             "platfarm_charge" => $platform_charge,
    //             "gst_charge" => $service_gst_charge,
    //             "gst_amount" => $gst_amount,
    //             "manual_type" => $manual_type,
    //             "night_hours" => $night_hours,
    //             "trip_id" => $trip_type_id,
    //             "vehicle_id" => $vehicle_id,
    //             "promo_discount" => $promo_discount,
    //             "per_hour_charge" => $per_hour_charge,
    //             "night_charge_per_hour" => $night_charge_per_hour,
    //             "night_charge" => $night_charge,
    //             "drop_date" => $drop_date,
    //             "drop_time" => $drop_time,
    //             "total_hours" => $total_hours,
    //             "city_id" => $city_id,
    //             "city_name" => $city_name,
    //             "base_fare" => $base_amount,
    //             "pickup_address" => $pickup_address,
    //             "drop_address" => $drop_address,
    //             "pickup_date" => $pickup_date,
    //             "pickup_time" => $pickup_time,
    //             "duration" => $duration,
    //             // "booking_times" => $duration_time,
    //             "status" => "Processing",
    //             "accept_reject" => 0,
    //             "booking_otp" => mt_rand(1000, 9999),
    //             "start_otp" => mt_rand(1000, 9999),
    //             "amount" => $total_amount,
    //             'latitude' => $latitude,
    //             'drop_latitude' => $drop_lat,
    //             'drop_longitude' => $drop_long,
    //             "longitude" => $longitude,
    //             'created_date' => date('Y-m-d'),
    //             "booking_time" => date("H:i:s"),
    //             "booking_start_time" => $pickup_time,
    //         ];

    //         $id = $this->user->insertData($data, 'bookingdetails');

    //         $this->user->updateProfile('bookingdetails', ["uneaque_id" => $id], ['id' => $id]);

    //         $postArr = [
    //             'user_id' => $user_id,
    //             'booking_id' => $id,
    //             'amount' => $total_amount,
    //             'payment_mode' => $payment_type,
    //             'transaction_id' => (!empty($transaction_id)) ? $transaction_id : time(),
    //             'created_at' => date('Y-m-d H:i:s')

    //         ];
    //         $transaction  = $this->db->insert('user_transactions', $postArr);

    //         // $this->db->select('*, ( 6371 * acos ( cos ( radians(' . $latitude . ') ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians(' . $longitude . ') )+ sin ( radians(' . $latitude . ') ) * sin( radians(u.latitude) )) ) AS distance');
    //         $this->db->from('driver_details u');
    //         $this->db->where('u.is_active', 1);
    //         $this->db->where('u.online_ofline', 1);
    //         $this->db->where('u.reject', 0);
    //         $this->db->order_by('u.id', 'DESC');
    //         $query = $this->db->get();
    //         $driverData = $query->result_array();

    //         $data_book = array(
    //             'Booking_id' => $id,
    //             'user_id' => $user_id,
    //             'username' => $user_data['username'] ?? '',
    //             'pickup_address' => $pickup_address,
    //             'drop_address' => $drop_address,
    //             'trip_id' => $trip_type_id ?? '',
    //             'amount' => $total_amount,
    //             'paid_amount' => 0, //$paid_amount,
    //             'transaction' => $payment_type ?? 'cash',
    //             'km' => 0,
    //             'city_id' => $city_id,
    //             'city_name' => $city_name,
    //             'latitude' => $latitude,
    //             'longitude' => $longitude,
    //             'drop_latitude' => $drop_lat,
    //             'drop_longitude' => $drop_long,
    //             'rate_per_km' => 0,
    //             'base_fare' => $base_amount,
    //             'time_amount' => $per_hour_charge,

    //         );

    //         foreach ($driverData as $user_val) {

    //             if (!empty($user_val) && ($user_val['device_id'] != '')) {

    //                 $fcm_ids[0][] = $user_val['device_id'];

    //                 $name = $user_val['user_name'];

    //                 $title = 'Ride Request';
    //                 $msg = "Hello $name You Have New Ride Request";
    //                 // $msg = "Hello Driver You Have New Ride Request";
    //                 $fcmMsg = array(
    //                     'title' => $title,
    //                     'body' => $msg,
    //                     "sound" => "test.mp3",
    //                     'android' => array(
    //                         'channelId' => 'high_importance_channel',
    //                         'importance' => 'high',
    //                         'priority' => 'high',
    //                     ),
    //                 );
    //                 $noti = array("title" => $title, "message" => $msg, "driver_id" => @$user_val['id'], "booking_id" => $id, 'added_notify_date' => date("Y-m-d H:i:s"));
    //                 $this->db->insert("notification_message", $noti);


    //                 $result = send_notification($fcmMsg, $fcm_ids, $data_book);

    //                 unset($fcm_ids);
    //             }
    //         }


    //         // $messages = [
    //         //     "title"=>"Ride Request",	
    //         //     "message"=>"Hello,  You Have New Ride Request",	
    //         //     "driver_id"=>"",	
    //         //     "user_id"=>$user_id,	
    //         //     "address"=>"",		
    //         //     "booking_id"=>$id,		
    //         //     "read_unread"	=>"0",	
    //         //     'delete_status'	=>"0",
    //         //     "added_notify_date"	=>date("Y-m-d H:i:s"),	
    //         //     "noti_id"=>"0",
    //         // ];
    //         // $this->user->insertData($messages,'notification_message');
    //         $this->user->driver_notify_post($id, $latitude, $longitude, $user_id);

    //         if ($id) {
    //             $this->response(
    //                 [
    //                     "status" => true,
    //                     "message" => "Booking Added successfully",
    //                     "data" => $id
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         } else {
    //             $this->response(
    //                 [
    //                     "status" => false,
    //                     "message" => "Booking Failed.",
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         }
    //     } else {
    //         $this->response(
    //             [
    //                 "status" => false,
    //                 "message" => "Invalid Data.",
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     }
    //     // } else {
    //     //     $this->response(
    //     //         [
    //     //             "status" => false,
    //     //             "message" => "Minimum Balance " . $minimam_wallet_amount['wallet_amount'],
    //     //             "data" => ""
    //     //         ],
    //     //         REST_Controller::HTTP_OK
    //     //     );
    //     // }
    // }


    public function apiAddBookingVehicle_post()
    {
        $user_id = $this->input->post('user_id');
        $city_id = $this->input->post('city_id');
        $city_name = $this->input->post('city_name');
        $payment_type = $this->input->post('payment_type');
        $transaction_id = $this->input->post('transaction_id');
        $drop_lat = $this->input->post('drop_lat');
        $drop_long = $this->input->post('drop_long');
        $manual_type = $this->input->post('manual_type');
        $trip_type_id = $this->input->post('trip_id');
        $vehicle_id = $this->input->post('vehicle_id');
        $minimam_wallet_amount = $this->db->from("settings")->order_by("id", "asc")->get()->row_array();
        $user_data = $this->db->from("userdetails")->where("id", $user_id)->get()->row_array();
        $setting = $this->db->get('settings')->row();
        $platform_charge = $setting->platform_fee;
        $service_gst_charge = $setting->service_gst_charge;

        $report_buffer_minutes = $setting->report_buffer_minutes ?? 15;  // example: 15 minutes before pickup


        $is_outstation = $this->input->post('is_outstation');
        $distance_km = $this->input->post('distance_km');
        $per_km_charge = $this->input->post('per_km_charge');
        $distance_amount = $this->input->post('distance_amount');
        $trip_type_name = $this->input->post('trip_type_name');

        $gst_amount = $this->input->post('gst_amount');
        $admin_commission_amount = $this->input->post('admin_commission_amount');
        $admin_percentage = $this->input->post('admin_commission');


        $total_hours = $this->input->post('duration');
        $night_hours = $this->input->post('night_hours');
        $promo_discount = $this->input->post('promo_discount');
        $per_hour_charge = $this->input->post('per_hour_charge');
        $night_charge_per_hour = $this->input->post('night_charge_per_hour');
        $base_amount = $this->input->post('base_amount');
        $night_charge = $this->input->post('night_charge');
        $total_amount = $this->input->post('total_amount');
        $pickup_date = $this->input->post('pickup_date');
        $pickup_time = $this->input->post('pickup_time');
        $drop_date = $this->input->post('drop_date');
        $drop_time = $this->input->post('drop_time');
        
        // Convert 12-hour AM/PM format to 24-hour format
        if (!empty($pickup_time)) {
            $pickup_time = date('H:i', strtotime($pickup_time));
        }
        if (!empty($drop_time)) {
            $drop_time = date('H:i', strtotime($drop_time));
        }
        
        $pickup_address = $this->input->post('pickup_address');
        $drop_address = $this->input->post('drop_address');
        $duration = $this->input->post('duration');
        $duration_time = $this->input->post('duration_time');
        $longitude = $this->input->post('longitude');
        $latitude = $this->input->post("latitude");

        $day_amount = $this->input->post("day_amount");
        $day_hours = $this->input->post("day_hours");
        $use_wallet = $this->input->post('use_wallet');

        $pickup_datetime = $pickup_date . ' ' . $pickup_time;

        $reporting_time = date(
            "Y-m-d H:i:s",
            strtotime($pickup_datetime . " -$report_buffer_minutes minutes")
        );

        $is_wallet_used = 0;
        $wallet_bal_used = 0;
        $cash_amount = 0;
        $online_amount = 0;
        $is_partial_wallet_payment = 0;
        $payment_for_cash = 0;
        
        $user_wallet_data = $this->db->from("userdetails")->where("id", $user_id)->get()->row_array();
        $user_wallet_balance = $user_wallet_data['wallet_amount'] ?? 0;

        // if ($use_wallet) {
        //     if ($user_wallet_balance > 0) {
        //         $wallet_amount_to_use = min($user_wallet_balance, $total_amount);
                
        //         $remaining_amount = $total_amount - $wallet_amount_to_use;
                
        //         $new_wallet_balance = $user_wallet_balance - $wallet_amount_to_use;
        //         $this->db->where('id', $user_id)->update('userdetails', ['wallet_amount' => $new_wallet_balance]);
                
        //         $is_wallet_used = 1;
        //         $wallet_bal_used = $wallet_amount_to_use;
                
        //         if ($remaining_amount > 0) {
        //             $is_partial_wallet_payment = 1;
                    
        //             if (strtolower($payment_type) === 'cash') {
        //                 $cash_amount = $remaining_amount;
        //                 $payment_for_cash = 1;
        //             } else {
        //                 $online_amount = $remaining_amount;
        //             }
        //         } else {
        //             $is_partial_wallet_payment = 0;
        //             $payment_type = 'wallet';
        //         }
        //     } else {
        //         $is_wallet_used = 0;
        //         $wallet_bal_used = 0;
        //     }
        // } else if (strtolower($payment_type) === 'wallet' || strtolower($payment_type) === 'wallet_payment') {
        //     if ($user_wallet_balance >= $total_amount) {
        //         $new_wallet_balance = $user_wallet_balance - $total_amount;
        //         $this->db->where('id', $user_id)->update('userdetails', ['wallet_amount' => $new_wallet_balance]);
                
        //         $is_wallet_used = 1;
        //         $wallet_bal_used = $total_amount;
        //     } else {
        //         return $this->response(
        //             [
        //                 "status" => false,
        //                 "message" => "Insufficient wallet balance. Available: Rs. " . number_format($user_wallet_balance, 2) . ", Required: Rs. " . number_format($total_amount, 2),
        //                 "data" => [
        //                     "wallet_balance" => $user_wallet_balance,
        //                     "required_amount" => $total_amount,
        //                     "shortage" => $total_amount - $user_wallet_balance,
        //                     "can_use_partial" => true,
        //                     "available_for_partial" => $user_wallet_balance
        //                 ]
        //             ],
        //             REST_Controller::HTTP_OK
        //         );
        //     }
        // }
        
        $payment_type_lower = strtolower(trim($payment_type));

        if ($use_wallet || $payment_type_lower === 'wallet' || $payment_type_lower === 'wallet_payment') {

            if ($user_wallet_balance >= $total_amount) {

                $wallet_amount_to_use = $total_amount;
                $new_wallet_balance = $user_wallet_balance - $wallet_amount_to_use;

                $this->db->where('id', $user_id)->update('userdetails', [
                    'wallet_amount' => $new_wallet_balance
                ]);

                $is_wallet_used = 1;
                $wallet_bal_used = $wallet_amount_to_use;

                $is_partial_wallet_payment = 0;
                $payment_type = 'wallet';

                $cash_amount = 0;
                $online_amount = 0;
                $payment_for_cash = 0;

                // $this->db->insert('wallet_transaction', [
                //     'user_id' => $user_id,
                //     'amount' => $wallet_amount_to_use,
                //     'type' => 'debit',
                //     'description' => 'Wallet used for ride booking',
                //     'created_at' => date('Y-m-d H:i:s')
                // ]);

            } else {

                return $this->response(
                    [
                        "status" => false,
                        "message" => "Insufficient wallet balance. Available: Rs. " . number_format($user_wallet_balance, 2) . ", Required: Rs. " . number_format($total_amount, 2),
                        "data" => [
                            "wallet_balance" => (float) $user_wallet_balance,
                            "required_amount" => (float) $total_amount,
                            "shortage" => (float) ($total_amount - $user_wallet_balance)
                        ]
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }


        date_default_timezone_set('Asia/Kolkata');
        if (!empty($user_id)) {
            $data = [
                "user_id" => $user_id,
                "payment_media" => $payment_type,
                "transaction" => $transaction_id,
                "platfarm_charge" => $platform_charge,
                "gst_charge" => $service_gst_charge,
                "gst_amount" => $gst_amount,
                "admin_commision" => $admin_commission_amount,
                "admin_percentage" => $admin_percentage,
                "manual_type" => $manual_type,
                "night_hours" => $night_hours,
                "trip_id" => $trip_type_id,
                "vehicle_id" => $vehicle_id,
                "promo_discount" => $promo_discount,
                "per_hour_charge" => $per_hour_charge,
                "night_charge_per_hour" => $night_charge_per_hour,
                "night_charge" => $night_charge,
                "drop_date" => $drop_date,
                "drop_time" => $drop_time,
                "total_hours" => $total_hours,
                "city_id" => $city_id,
                "city_name" => $city_name,
                "base_fare" => $base_amount,
                "pickup_address" => $pickup_address,
                "drop_address" => $drop_address,
                "pickup_date" => $pickup_date,
                "pickup_time" => $pickup_time,
                "duration" => $duration,
                "status" => "Processing",
                "accept_reject" => 0,
                "booking_otp" => mt_rand(1000, 9999),
                "start_otp" => mt_rand(1000, 9999),
                "amount" => $total_amount,
                "day_hours" => $day_hours,
                "day_amount" => $day_amount,
                'latitude' => $latitude,
                'drop_latitude' => $drop_lat,
                'drop_longitude' => $drop_long,
                "longitude" => $longitude,
                'created_date' => date('Y-m-d'),
                "booking_time" => date("H:i:s"),
                "booking_start_time" => $pickup_time,
                "reporting_time" => $reporting_time,

                "is_outstation" => $is_outstation ? 1 : 0,
                "distance_km" => $distance_km ? $distance_km : 0,
                "per_km_charge" => $per_km_charge ? $per_km_charge : 0,
                "distance_amount" => $distance_amount ? $distance_amount : 0,
                "trip_type_name" => $trip_type_name ? $trip_type_name : 'Local',


                "is_wallet_used" => $is_wallet_used,
                "wallet_bal_used" => $wallet_bal_used,
                "wallet_amount_used" => $wallet_bal_used,
                "cash_amount" => $cash_amount,
                "online_amount" => $online_amount,
                "payment_for_cash" => $payment_for_cash,
                "is_partial_wallet_payment" => $is_partial_wallet_payment
            ];

            $id = $this->user->insertData($data, 'bookingdetails');

            if ($id && $is_wallet_used == 1) {

                $wallet_balance_after = $user_wallet_balance - $wallet_bal_used;

                // Wallet transaction log
                $this->db->insert('wallet_transactions_log', [
                    'user_id' => $user_id,
                    'transaction_type' => 'debit',
                    'amount' => $wallet_bal_used,
                    'description' => 'Wallet used for ride booking - Booking ID: ' . $id,
                    'wallet_balance_before' => $user_wallet_balance,
                    'wallet_balance_after' => $wallet_balance_after,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                // User wallet transaction
                $this->db->insert('user_wallet_transactions', [
                    'user_id' => $user_id,
                    'transaction_id' => 'ride_booking_wallet_debit Booking-id-' . $id,
                    'amount' => $wallet_bal_used,
                    'created_at' => date('Y-m-d H:i:s'),
                    'sign' => '-'
                ]);

                // Legacy wallet_transaction table
                $this->db->insert('wallet_transaction', [
                    'driver_id' => 0,
                    'user_id' => $user_id,
                    'booking_id' => $id,
                    'cr_dr' => '-1',
                    'Note' => 'Wallet used for ride booking',
                    'balance' => $wallet_bal_used,
                    'txn_amount' => $wallet_bal_used,
                    'payment_mode' => 'wallet',
                    'payment_method' => 'wallet',
                    'txn_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'total_balance' => $wallet_balance_after,
                    'date_added' => date('Y-m-d'),
                    'time' => date('H:i:s'),
                    'admin_pay' => 0,
                    'sign' => '-',
                    'description' => 'Wallet debit for Booking ID: ' . $id
                ]);
            }

            $this->user->updateProfile('bookingdetails', ["uneaque_id" => $id], ['id' => $id]);

            $postArr = [
                'user_id' => $user_id,
                'booking_id' => $id,
                'amount' => $total_amount,
                'payment_mode' => $payment_type,
                'transaction_id' => (!empty($transaction_id)) ? $transaction_id : time(),
                'created_at' => date('Y-m-d H:i:s'),
                'is_outstation' => $is_outstation ? 1 : 0,
                'distance_km' => $distance_km ? $distance_km : 0,
                'is_wallet_transaction' => $is_wallet_used,
                'wallet_balance_before' => $user_wallet_balance,
                'wallet_balance_after' => $is_wallet_used === 1 ? ($user_wallet_balance - $wallet_bal_used) : $user_wallet_balance,
                'wallet_amount_used' => $wallet_bal_used,
                'remaining_amount' => $cash_amount + $online_amount,
                'is_partial_payment' => $is_partial_wallet_payment
            ];

            $transaction  = $this->db->insert('user_transactions', $postArr);

            $this->db->select('u.*')
                ->from('driver_details u')
                ->where('u.is_active', 1)
                ->where('u.online_ofline', 1)
                ->where('u.reject', 0)
                ->group_by('u.id')
                ->order_by('u.id', 'DESC');

            $query = $this->db->get();
            $driverData = $query->result_array();

            $data_book = array(
                'Booking_id' => $id,
                'user_id' => $user_id,
                'username' => $user_data['username'] ?? '',
                'pickup_address' => $pickup_address,
                'drop_address' => $drop_address,
                'trip_id' => $trip_type_id ?? '',
                'amount' => $total_amount,
                'paid_amount' => 0,
                'transaction' => $payment_type ?? 'cash',
                'km' => $distance_km ? $distance_km : 0,
                'city_id' => $city_id,
                'city_name' => $city_name,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'drop_latitude' => $drop_lat,
                'drop_longitude' => $drop_long,
                'rate_per_km' => $per_km_charge ? $per_km_charge : 0,
                'base_fare' => $base_amount,
                'time_amount' => $per_hour_charge,
                'day_hours' => $day_hours,
                "day_amount" => $day_amount,
                'is_outstation' => $is_outstation ? 1 : 0,
                'distance_km' => $distance_km ? $distance_km : 0,
                'trip_type_name' => $trip_type_name ? $trip_type_name : 'Local',
                'total_distance_amount' => $distance_amount ? $distance_amount : 0
            );

            foreach ($driverData as $user_val) {
                $pendingBooking = $this->db->select('b.status')
                    ->from('bookingdetails b')
                    ->where('b.driver_id', $user_val['id'])
                    ->where_in('b.status', ['Processing', 'Accepted'])
                    ->get()
                    ->row_array();
                if($pendingBooking && in_array($pendingBooking['status'], ['Processing', 'Accepted'])) {
                        continue; 
                }

                if (!empty($user_val) && ($user_val['device_id'] != '')) {
                    $name = $user_val['user_name'];

                    if ($is_outstation) {
                        $title = 'Outstation Ride Request';
                        $msg = "Hello $name! New Outstation Trip - " . ($distance_km ? $distance_km . ' km' : '');
                    } else {
                        $title = 'Ride Request';
                        $msg = "Hello $name! You Have New Ride Request";
                    }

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

                    $noti = array(
                        "title" => $title,
                        "message" => $msg,
                        "driver_id" => @$user_val['id'],
                        "booking_id" => $id,
                        'added_notify_date' => date("Y-m-d H:i:s")
                    );
                    $this->db->insert("notification_message", $noti);

                    // Send notification to individual driver with their device ID
                    $driver_fcm = array(array($user_val['device_id']));
                    $result = send_notification($fcmMsg, $driver_fcm, $data_book);
                }
            }

            $this->user->driver_notify_post($id, $latitude, $longitude, $user_id);

            if ($id) {
                $response_data = [
                    "status" => true,
                    "message" => "Booking Added successfully",
                    "data" => [
                        "booking_id" => $id,
                        "is_outstation" => $is_outstation ? true : false,
                        "trip_type" => $trip_type_name ? $trip_type_name : 'Local',
                        "total_amount" => $total_amount,
                        "is_wallet_used" => $is_wallet_used === 1 ? true : false,
                        "wallet_amount_deducted" => $wallet_bal_used,
                        "remaining_wallet_balance" => $is_wallet_used === 1 ? ($user_wallet_balance - $wallet_bal_used) : $user_wallet_balance
                    ]
                ];

                // Add partial payment details if applicable
                if ($is_partial_wallet_payment === 1) {
                    $response_data["data"]["is_partial_wallet_payment"] = true;
                    $response_data["data"]["payment_breakdown"] = [
                        "wallet_paid" => $wallet_bal_used,
                        "cash_due" => $cash_amount,
                        "online_due" => $online_amount,
                        "remaining_payment_method" => $payment_for_cash === 1 ? "cash" : "online"
                    ];
                } elseif ($is_wallet_used === 1 && $cash_amount === 0 && $online_amount === 0) {
                    // Full wallet payment
                    $response_data["data"]["is_partial_wallet_payment"] = false;
                    $response_data["data"]["payment_method"] = "wallet";
                }

                if ($is_outstation) {
                    $response_data["data"]["distance_km"] = $distance_km;
                    $response_data["data"]["per_km_charge"] = $per_km_charge;
                    $response_data["data"]["distance_amount"] = $distance_amount;
                }

                $this->response($response_data, REST_Controller::HTTP_OK);
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Booking Failed.",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Invalid Data.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function getTransaction_post()
    {
        // $this->form_validation->set_rules('user_id', 'User ID', 'xss_clean');
        // $this->form_validation->set_rules('booking_id', 'Booking ID', 'integer|xss_clean');

        // if ($this->form_validation->run() == false) {
        //     $this->response([
        //         'status' => false,
        //         'message' => strip_tags(validation_errors()),
        //         'data' => []
        //     ], REST_Controller::HTTP_BAD_REQUEST);
        //     return;
        // }

        $user_id = $this->input->post('user_id', true);
        $booking_id = $this->input->post('booking_id', true);

        $this->db->select('ut.*');
        $this->db->from('user_transactions ut');

        $this->db->join('bookingdetails b', 'b.id = ut.booking_id', 'left');    

        if (!empty($user_id)) {
            $this->db->where('ut.user_id', $user_id);
        }

        if (!empty($booking_id)) {
            $this->db->where('ut.booking_id', $booking_id);
        }

        if (empty($booking_id)) {
            $this->db->where('b.status', 'complete');
        }


        $this->db->order_by('ut.id', 'DESC');

        $query = $this->db->get();
        $transactions = $query->result_array();

        if (!empty($transactions)) {
            $this->response([
                'status' => true,
                'message' => 'Transactions fetched successfully.',
                'data' => $transactions
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'No transactions found.',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
    }


    public function apiUserGetAllBooking_post()
    {
        $user_id = $this->input->post("user_id");
        if ($user_id) {

            $data = $this->user->UserBookingList($user_id);

            // $data = $this->db->where('user_id',$user_id)->get('bookingdetails')->result_array();

            $this->db->select('booking_id');
            $this->db->where('user_id', $user_id);
            $user_rated_bookings = $this->db->get('driver_review')->result_array();

            $reviewed_ids = array_column($user_rated_bookings, 'booking_id');

            if ($data['upcomingbooking']) {
                foreach ($data['upcomingbooking'] as $key => $val) {

                    $data['upcomingbooking'][$key]['car_image'] = (($val['car_image']) ? base_url() . "upload/customer_profiles/" . $val['car_image'] : base_url() . "upload/logo.png");
                    $data['upcomingbooking'][$key]['driver_image'] = (($val['driver_image']) ? base_url() . "upload/customer_profiles/" . $val['driver_image'] : base_url() . "upload/logo.png");
                    $data['upcomingbooking'][$key]['trip_image'] = (($val['trip_image']) ? base_url() . "/" . $val['trip_image'] : base_url() . "upload/logo.png");
                    $data['upcomingbooking'][$key]['rating_given'] = in_array($val['booking_id'], $reviewed_ids);
                }
            }

            if ($data['pastbooking']) {

                foreach ($data['pastbooking'] as $key => $val) {
                    $data['pastbooking'][$key]['driver_image'] = (($val['driver_image']) ? base_url() . "upload/customer_profiles/" . $val['driver_image'] : base_url() . "upload/logo.png");
                    $data['pastbooking'][$key]['car_image'] = (($val['car_image']) ? base_url() . "upload/customer_profiles/" . $val['car_image'] : base_url() . "upload/logo.png");
                    $data['pastbooking'][$key]['trip_image'] = (($val['trip_image']) ? base_url() . "/" . $val['trip_image'] : base_url() . "upload/logo.png");

                    $data['pastbooking'][$key]['rating_given'] = in_array($val['booking_id'], $reviewed_ids);
                }
            }




            $this->response(
                [
                    "status" => true,
                    "message" => "Get All Booking List",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }




    // public function create_conversation_post()
    // {
    //     $user_id = $this->input->post('user_id');
    //     $driver_id = $this->input->post('driver_id');
    //     $user_type = strtolower($this->input->post('user_type')); // 'user' or 'driver'
    //     $message = $this->input->post('message');
    //     $name = $this->input->post('name');
    //     $email = $this->input->post('email');
    //     $subject = $this->input->post('subject') ?? 'Ride Chat';
    //     $booking_id = $this->input->post('booking_id');
    //     $contact_id = $this->input->post('contact_id');

    //     if (!$user_id || !$user_type || !$message || !$name || !$booking_id) {
    //         return $this->response(
    //             ["status" => false, "message" => "Missing required fields."],
    //             REST_Controller::HTTP_OK
    //         );
    //     }

    //     try {
    //         $this->db->trans_start();

    //         if (empty($contact_id)) {
    //             $existing_conversation = $this->db
    //                 ->where('booking_id', $booking_id)
    //                 ->where('user_id', $user_id)
    //                 ->where('user_type', $user_type)
    //                 ->get('contact_details')
    //                 ->row_array();

    //             if (!empty($existing_conversation)) {
    //                 $contact_id = $existing_conversation['id'];
    //             }
    //         }

    //         if (empty($contact_id)) {
    //             $contact_data = [
    //                 'name'        => $name,
    //                 'email'       => $email,
    //                 'description' => $message,
    //                 'subject'     => $subject,
    //                 'user_id'     => $user_id,
    //                 'driver_id'   => $driver_id,
    //                 'user_type'   => $user_type,
    //                 'booking_id'  => $booking_id,
    //                 'created_at'  => date('Y-m-d H:i:s'),
    //                 'status'      => '1'
    //             ];
    //             $this->db->insert('contact_details', $contact_data);
    //             $contact_id = $this->db->insert_id();

    //             $action_type = 'new_conversation';
    //             $success_message = 'Conversation started successfully';
    //         } else {
    //             $reply_data = [
    //                 'contact_id'    => $contact_id,
    //                 'reply_message' => $message,
    //                 'replied_by'    => $user_id,
    //                 'user_type'     => $user_type,
    //                 'booking_id'    => $booking_id,
    //                 'created_at'    => date('Y-m-d H:i:s')
    //             ];
    //             $this->db->insert('contact_replies', $reply_data);

    //             $this->db->set('status', '1')
    //                 ->where('id', $contact_id)
    //                 ->update('contact_details');

    //             $action_type = 'reply';
    //             $success_message = 'Reply sent successfully';
    //         }

    //         if ($user_type == 'user') {
    //             $receiver = $this->db->select('d.id, d.user_name as name, d.device_id')
    //                 ->from('bookingdetails b')
    //                 ->join('driver_details d', 'b.driver_id = d.id', 'left')
    //                 ->where('b.id', $booking_id)
    //                 ->get()
    //                 ->row_array();
    //         } else {
    //             $receiver = $this->db->select('u.id, u.username as name, u.device_id')
    //                 ->from('bookingdetails b')
    //                 ->join('userdetails u', 'b.user_id = u.id', 'left')
    //                 ->where('b.id', $booking_id)
    //                 ->get()
    //                 ->row_array();
    //         }

    //         if (!empty($receiver) && !empty($receiver['device_id'])) {
    //             $fcm_ids[0][] = $receiver['device_id'];

    //             $sender_type = ucfirst($user_type);
    //             $fcmMsg = [
    //                 'title' => "$sender_type Message",
    //                 'body'  => "$name sent you a message: $message",
    //             ];

    //             $fcmData = [
    //                 'contact_id'  => $contact_id,
    //                 'sender_id'   => $user_id,
    //                 'sender_type' => $user_type,
    //                 'booking_id'  => $booking_id,
    //                 'message'     => $message,
    //                 'timestamp'   => date('Y-m-d H:i:s')
    //             ];

    //             send_notification($fcmMsg, $fcm_ids, $fcmData);
    //         }

    //         $this->db->trans_complete();

    //         if ($this->db->trans_status() === FALSE) {
    //             throw new Exception('Database transaction failed');
    //         }

    //         return $this->response(
    //             [
    //                 "status" => true,
    //                 "message" => $success_message,
    //                 "data" => [
    //                     "contact_id" => $contact_id,
    //                     "booking_id" => $booking_id,
    //                     "action_type" => $action_type,
    //                     "timestamp" => date('Y-m-d H:i:s')
    //                 ]
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     } catch (Exception $e) {
    //         return $this->response(
    //             ["status" => false, "message" => "Error: " . $e->getMessage()],
    //             REST_Controller::HTTP_OK
    //         );
    //     }
    // }

    public function create_conversation_post()
    {
        $sender_id = $this->input->post('user_id');
        $user_type = strtolower($this->input->post('user_type')); // 'user' or 'driver'
        $message = $this->input->post('message');
        $sender_name = $this->input->post('name');
        $email = $this->input->post('email');
        $subject = $this->input->post('subject') ?? 'Ride Chat';
        $booking_id = $this->input->post('booking_id');
        $contact_id = $this->input->post('contact_id');

        if (!$sender_id || !$user_type || !$message || !$sender_name || !$booking_id) {
            return $this->response(
                ["status" => false, "message" => "Missing required fields."],
                REST_Controller::HTTP_OK
            );
        }

        try {
            $this->db->trans_start();

            // Get booking details to identify both parties
            $booking = $this->db->select('user_id, driver_id')
                ->from('bookingdetails')
                ->where('id', $booking_id)
                ->get()
                ->row_array();

            if (empty($booking)) {
                throw new Exception('Booking not found');
            }

            $user_id = $booking['user_id'];
            $driver_id = $booking['driver_id'];

            // Validate sender is part of this booking
            if ($user_type == 'user' && $sender_id != $user_id) {
                throw new Exception('User not associated with this booking');
            }

            if ($user_type == 'driver' && $sender_id != $driver_id) {
                throw new Exception('Driver not associated with this booking');
            }

            // find conversation for this booking
            if (empty($contact_id)) {
                $existing_conversation = $this->db
                    ->where('booking_id', $booking_id)
                    ->where('user_id', $user_id)
                    ->where('driver_id', $driver_id)
                    ->get('contact_details')
                    ->row_array();

                if (!empty($existing_conversation)) {
                    $contact_id = $existing_conversation['id'];
                }
            }

            if (empty($contact_id)) {
                // Create new conversation
                $contact_data = [
                    'name'        => $sender_name,
                    'email'       => $email,
                    'description' => $message, // Initial message
                    'subject'     => $subject,
                    'user_id'     => $user_id,    // Always the passenger user ID
                    'driver_id'   => $driver_id,  // Always the driver ID
                    'initiated_by' => $user_type,  // Who started conversation
                    'booking_id'  => $booking_id,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'status'      => '1'
                ];

                $this->db->insert('contact_details', $contact_data);
                $contact_id = $this->db->insert_id();

                $action_type = 'new_conversation';
                $success_message = 'Conversation started successfully';
            } else {
                // Add reply to existing conversation
                $reply_data = [
                    'contact_id'    => $contact_id,
                    'reply_message' => $message,
                    'replied_by'     => $sender_id,
                    'user_type'   => $user_type,
                    'booking_id'    => $booking_id,
                    'created_at'    => date('Y-m-d H:i:s')
                ];
                $this->db->insert('contact_replies', $reply_data);

                $this->db->set('updated_at', date('Y-m-d H:i:s'))
                    ->where('id', $contact_id)
                    ->update('contact_details');

                $action_type = 'reply';
                $success_message = 'Message sent successfully';
            }

            // Determine receiver and send notification
            if ($user_type == 'user') {
                // User is sending, so notify driver
                $receiver = $this->db->select('id, user_name as name, device_id')
                    ->from('driver_details')
                    ->where('id', $driver_id)
                    ->get()
                    ->row_array();
            } else {
                // Driver is sending, so notify user
                $receiver = $this->db->select('id, username as name, device_id')
                    ->from('userdetails')
                    ->where('id', $user_id)
                    ->get()
                    ->row_array();
            }

            if (!empty($receiver) && !empty($receiver['device_id'])) {
                $fcm_ids[0][] = $receiver['device_id'];

                $sender_type = ucfirst($user_type);
                $fcmMsg = [
                    'title' => "New Message from $sender_name",
                    'body'  => $message,
                ];

                $fcmData = [
                    'contact_id'  => $contact_id,
                    'sender_id'   => $sender_id,
                    'sender_type' => $user_type,
                    'sender_name' => $sender_name,
                    'booking_id'  => $booking_id,
                    'message'     => $message,
                    'action_type' => $action_type,
                    'timestamp'   => date('Y-m-d H:i:s')
                ];

                send_notification($fcmMsg, $fcm_ids, $fcmData);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed');
            }

            return $this->response(
                [
                    "status" => true,
                    "message" => $success_message,
                    "data" => [
                        "contact_id" => $contact_id,
                        "booking_id" => $booking_id,
                        "action_type" => $action_type,
                        "sender_type" => $user_type,
                        "timestamp" => date('Y-m-d H:i:s')
                    ]
                ],
                REST_Controller::HTTP_OK
            );
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return $this->response(
                ["status" => false, "message" => "Error: " . $e->getMessage()],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function getConversations_post()
    {
        $user_id = $this->input->post('user_id');
        $user_type = $this->input->post('user_type');

        if (!$user_id || !$user_type) {
            return $this->response(
                [
                    "status" => false,
                    "message" => "Missing required fields."
                ],
                REST_Controller::HTTP_OK
            );
        }

        try {
            $conversations = $this->db->where('user_id', $user_id)
                ->where('user_type', $user_type)
                ->order_by('created_at', 'DESC')
                ->get('contact_details')
                ->result_array();

            foreach ($conversations as &$conversation) {
                $latest_reply = $this->db->select('reply_message, created_at')
                    ->where('contact_id', $conversation['id'])
                    ->order_by('created_at', 'DESC')
                    ->limit(1)
                    ->get('contact_replies')
                    ->row_array();

                $reply_count = $this->db->where('contact_id', $conversation['id'])
                    ->from('contact_replies')
                    ->count_all_results();

                $total_messages = 1 + $reply_count;

                $conversation['latest_reply'] = $latest_reply;
                $conversation['total_messages'] = $total_messages;
                $conversation['last_activity'] = $latest_reply ? $latest_reply['created_at'] : $conversation['created_at'];
            }

            return $this->response(
                [
                    "status" => true,
                    "message" => "Conversations retrieved successfully",
                    "data" => [
                        "conversations" => $conversations
                    ]
                ],
                REST_Controller::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->response(
                [
                    "status" => false,
                    "message" => "Error: " . $e->getMessage()
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    // public function getConversation_post()
    // {
    //     $contact_id = $this->input->post('contact_id');
    //     $user_id = $this->input->post('user_id');
    //     $user_type = $this->input->post('user_type');

    //     if (!$contact_id || !$user_id || !$user_type) {
    //         return $this->response(
    //             [
    //                 "status" => false,
    //                 "message" => "Missing required fields."
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     }

    //     try {
    //         $conversation = $this->db->where('id', $contact_id)
    //             ->where('user_id', $user_id)
    //             ->where('user_type', $user_type)
    //             ->get('contact_details')
    //             ->row_array();

    //         if (!$conversation) {
    //             throw new Exception('Conversation not found');
    //         }

    //         $messages = [];

    //         $messages[] = [
    //             'id' => $conversation['id'],
    //             'message' => $conversation['description'],
    //             'sender_type' => $user_type,
    //             'sender_id' => $user_id,
    //             'timestamp' => $conversation['created_at'],
    //             'type' => 'original'
    //         ];

    //         $replies = $this->db->where('contact_id', $contact_id)
    //             ->order_by('created_at', 'ASC')
    //             ->get('contact_replies')
    //             ->result_array();

    //         foreach ($replies as $reply) {
    //             $messages[] = [
    //                 'id' => $reply['id'],
    //                 'message' => $reply['reply_message'],
    //                 'sender_type' => $reply['user_type'],
    //                 'sender_id' => $reply['replied_by'],
    //                 'timestamp' => $reply['created_at'],
    //                 'type' => 'reply'
    //             ];
    //         }

    //         usort($messages, function ($a, $b) {
    //             return strtotime($a['timestamp']) - strtotime($b['timestamp']);
    //         });

    //         return $this->response(
    //             [
    //                 "status" => true,
    //                 "message" => "Conversation retrieved successfully",
    //                 "data" => [
    //                     "conversation" => [
    //                         "id" => $conversation['id'],
    //                         "subject" => $conversation['subject'],
    //                         "status" => $conversation['status'],
    //                         "created_at" => $conversation['created_at']
    //                     ],
    //                     "messages" => $messages
    //                 ]
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     } catch (Exception $e) {
    //         return $this->response(
    //             [
    //                 "status" => false,
    //                 "message" => "Error: " . $e->getMessage()
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     }
    // }



    public function getConversation_post()
    {
        $contact_id = $this->input->post('contact_id');
        $booking_id = $this->input->post('booking_id');
        $user_id = $this->input->post('user_id');
        $user_type = $this->input->post('user_type');

        if ((!$contact_id && !$booking_id) || !$user_id) {
            return $this->response(
                [
                    "status" => false,
                    "message" => "Missing required fields. Provide either contact_id or booking_id."
                ],
                REST_Controller::HTTP_OK
            );
        }

        try {
            if ($contact_id) {
                $conversation = $this->db->where('id', $contact_id)
                    ->get('contact_details')
                    ->row_array();
            } else {
                $conversation = $this->db->where('booking_id', $booking_id)
                    ->get('contact_details')
                    ->row_array();
            }

            if (!$conversation) {
                return $this->response(
                    [
                        "status" => true,
                        "message" => "No conversation found",
                        "data" => [
                            "conversation" => null,
                            "messages" => []
                        ]
                    ],
                    REST_Controller::HTTP_OK
                );
            }

            $has_access = false;
            if ($user_id == $conversation['user_id']) {
                $has_access = true;
            } elseif ($user_id == $conversation['driver_id']) {
                $has_access = true;
            }

            if (!$has_access) {
                throw new Exception('You do not have permission to view this conversation');
            }

            $messages = [];

            $original_sender_type = $conversation['user_type'];
            $original_sender_id = $conversation['user_type'] == 'user' ? $conversation['user_id'] : $conversation['driver_id'];

            $messages[] = [
                'id' => $conversation['id'],
                'message' => $conversation['description'],
                'sender_type' => $original_sender_type,
                'sender_id' => $original_sender_id,
                'sender_name' => $conversation['name'],
                'timestamp' => $conversation['created_at'],
                'type' => 'original'
            ];

            $replies = $this->db->where('contact_id', $conversation['id'])
                ->order_by('created_at', 'ASC')
                ->get('contact_replies')
                ->result_array();

            foreach ($replies as $reply) {
                $messages[] = [
                    'id' => $reply['id'],
                    'message' => $reply['reply_message'],
                    'sender_type' => $reply['user_type'],
                    'sender_id' => $reply['replied_by'],
                    'sender_name' => isset($reply['sender_name']) ? $reply['sender_name'] : '',
                    'timestamp' => $reply['created_at'],
                    'type' => 'reply'
                ];
            }

            usort($messages, function ($a, $b) {
                return strtotime($a['timestamp']) - strtotime($b['timestamp']);
            });

            return $this->response(
                [
                    "status" => true,
                    "message" => "Conversation retrieved successfully",
                    "data" => [
                        "conversation" => [
                            "id" => $conversation['id'],
                            "subject" => $conversation['subject'],
                            "status" => $conversation['status'],
                            "booking_id" => $conversation['booking_id'],
                            "initiated_by" => $conversation['user_type'],
                            "created_at" => $conversation['created_at'],
                            "updated_at" => $conversation['updated_at'] ?? null
                        ],
                        "messages" => $messages
                    ]
                ],
                REST_Controller::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->response(
                [
                    "status" => false,
                    "message" => "Error: " . $e->getMessage()
                ],
                REST_Controller::HTTP_OK
            );
        }
    }




    public function apiUserGetacceptBooking_post()
    {
        $user_id = $this->input->post("user_id");
        if ($user_id) {

            $data = $this->user->UserBookingList1($user_id);
            if ($data) {
                foreach ($data as $key => $val) {
                    $data[$key]['user_image'] = (($val['user_image']) ? base_url() . "upload/customer_profiles/" . $val['user_image'] : base_url() . "upload/logo.png");
                }
            }
            $this->response(
                [
                    "status" => true,
                    "message" => "Get All Notify",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function apiprivacy_policy_post()
    {
        // $data = $this->user->get_AllData('priacy_policy');


        $data = $this->db->where('key', 'privacy-policy')->get('business_settings')->result_array();

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get privacy policy",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function api_driver_privacy_policy_post()
    {
        // $data = $this->user->get_AllData('priacy_policy');


        $data = $this->db->where('key', 'driver-privacy-policy')->get('business_settings')->result_array();

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get Driver privacy policy",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function apiCustomerSupport_post()
    {
        $data = $this->user->get_setting();

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Customer Support",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }



    public function apiterms_and_conditions_post()
    {
        // $data = $this->user->get_AllData('terms');
        $data = $this->db->where('key', 'terms-nd-conditions')->get('business_settings')->result_array();

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get Terms and Conditions",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function api_driver_terms_and_conditions_post()
    {
        // $data = $this->user->get_AllData('terms');
        $data = $this->db->where('key', 'driver-terms-nd-conditions')->get('business_settings')->result_array();

        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get Driver Terms and Conditions",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function apifaqs_post()
    {
        $data = $this->user->get_AllData('need_help');
        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get Need Help",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function apiGetNotification_post()
    {
        $user_id = $this->post("user_id");
        if (!empty($user_id)) {
            $user_Data = $this->user->get_profile_driver($user_id);
            // $sql1 = "Select avg(rating) as rating from driver_review where driver_id=$user_id";
            // $query = $this->db->query($sql1);
            // $rating = $query->row_array();
            // $sql = "Select * from notification_message where driver_id='$user_id' and noti_id='1'  order by id desc ";
            // $sql = "Select * from notification_message where driver_id='$user_id'  order by id desc ";
            $sql = "Select * from notification_message where user_id='$user_id'  order by id desc ";
            $query = $this->db->query($sql);
            $notification = $query->result_array();
        } else {
            $sql = "Select * from notification_message order by id desc";
            $query = $this->db->query($sql);
            $notification = $query->result_array();
        }

        if (!empty($notification)) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get All Notification message",
                    "data" => $notification
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Notification Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function apiUserProfileUpdate_post()
    {
        $data = [];
        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get Terms and Conditions",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function api_bookingDetails_post()
    {
        $booking_id = $this->input->post("booking_id");
        $data = $this->db->select("b.*,ud.mobile,ud.email as user_email,ud.user_image")->from('bookingdetails as b')->join("userdetails as ud", "ud.id = b.user_id", "left")->where(['b.id' => $booking_id])->get()->row();
        if ($data) {
            // foreach($data as $key=>$val){
            $data->user_image = (($data->user_image) ? base_url() . "upload/customer_profiles/" . $data->user_image : base_url() . "upload/logo.png");
            // }
        }
        if ($data) {
            $this->response(
                [
                    "status" => true,
                    "message" => "Get Terms and Conditions",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not Found.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Drivers APi start

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // public function apiUserProfileDelete_post(){

    // }


        /**
     * Step 1: Send OTP for Driver Registration
     * Verifies if phone/email is available and sends OTP
     */
    // public function api_driver_register_send_otp_post()
    // {
    //     $user_phone = strip_tags($this->post("user_phone"));

    //     if (empty($user_phone)) {
    //         $this->response([
    //             "status" => false,
    //             "message" => "Mobile number is required."
    //         ], REST_Controller::HTTP_OK);
    //         return;
    //     }

    //     // Check if phone number already exists
    //     $phone_exists = $this->db->where("phone", $user_phone)->get("driver_details")->row();
    //     if ($phone_exists) {
    //         $this->response([
    //             "status" => false,
    //             "message" => "This mobile number is already registered."
    //         ], REST_Controller::HTTP_OK);
    //         return;
    //     }

    //     $otp = mt_rand(1000, 9999);

    //     $temp_data = [
    //         'phone' => $user_phone,
    //         'otp' => $otp,
    //         'is_verified' => 0,
    //         'created_at' => date('Y-m-d H:i:s')
    //     ];

    //     // Check if temp record exists and delete it (temp records have otp but no user_name)
    //     $this->db->where('phone', $user_phone)
    //              ->where('user_name IS NULL')
    //              ->where('otp IS NOT NULL')
    //              ->delete('driver_details');

    //     // Insert temp registration record
    //     $this->db->insert('driver_details', $temp_data);

    //     $this->response([
    //         "status" => true,
    //         "message" => "OTP sent successfully to your mobile number.",
    //         "data" => ["otp" => $otp] // Remove this in production
    //     ], REST_Controller::HTTP_OK);
    // }

    public function api_driver_register_send_otp_post()
    {
        $phone  = trim(strip_tags($this->post("user_phone")));
        $fcm_id = $this->post("fcm_id") ?? null;

        if (empty($phone)) {
            $this->response([
                "status" => false,
                "message" => "Mobile number is required."
            ], REST_Controller::HTTP_OK);
            return;
        }

        // Only completed drivers should block registration
        $driver = $this->db->where("phone", $phone)->get("driver_details")->row();
        if (!empty($driver)) {
            $this->response([
                "status" => false,
                "message" => "This mobile number is already registered."
            ], REST_Controller::HTTP_OK);
            return;
        }

        $otp = mt_rand(1000, 9999);

        // remove old pending OTPs for same phone
        $this->db->where("phone", $phone)->delete("driver_registration_otps");

        $this->db->insert("driver_registration_otps", [
            "phone"       => $phone,
            "otp"         => $otp,
            "is_verified" => 0,
            "fcm_id"      => $fcm_id,
            "created_at"  => date("Y-m-d H:i:s"),
            "expires_at"  => date("Y-m-d H:i:s", strtotime("+10 minutes")),
        ]);

        $this->response([
            "status" => true,
            "message" => "OTP sent successfully.",
            "otp" => $otp
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Step 2: Verify OTP and Create Basic Driver Account
     * Verifies OTP and creates driver account with basic info
     */
    public function api_driver_register_verify_otp_post()
    {
        $user_phone = strip_tags($this->post("user_phone"));
        $otp = strip_tags($this->post("otp"));
        $user_fullname = strip_tags($this->post("user_fullname"));
        $password = strip_tags($this->post("password"));
        $firebaseToken = $this->post("firebaseToken");

        if (empty($user_phone) || empty($otp) || empty($user_fullname) || empty($password)) {
            $this->response([
                "status" => false,
                "message" => "Phone, OTP, fullname, and password are required."
            ], REST_Controller::HTTP_OK);
            return;
        }

        // Verify OTP from temp registration
        $temp_record = $this->db->where('phone', $user_phone)
            ->where('otp', $otp)
            ->where('is_temp_registration', 1)
            ->get('driver_details')
            ->row();

        if (!$temp_record) {
            $this->response([
                "status" => false,
                "message" => "Invalid OTP. Please try again."
            ], REST_Controller::HTTP_OK);
            return;
        }

        // Generate referral code
        $referral_code = strtoupper(substr($user_fullname, 0, 3)) . rand(1000, 9999);

        // Update the temp record with basic info
        $update_data = [
            'user_name' => $user_fullname,
            'password' => md5($password),
            'referral_code' => $referral_code,
            'is_temp_registration' => 0,
            'is_verified' => 0,
            'is_active' => 0,
            'wallet_amount' => '0',
            'reject' => 0,
            'user_gcm_code' => $firebaseToken,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->db->where('id', $temp_record->id)->update('driver_details', $update_data);

        // Get updated driver data
        $driver_data = $this->db->where('id', $temp_record->id)->get('driver_details')->row();

        $this->response([
            "status" => true,
            "message" => "Registration successful! Please complete your profile.",
            "data" => [
                "driver_id" => $driver_data->id,
                "user_name" => $driver_data->user_name,
                "phone" => $driver_data->phone,
                "email" => $driver_data->email,
                "referral_code" => $driver_data->referral_code
            ]
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Step 3: Complete Driver Profile
     * Updates driver profile with all required documents and information
     */
    public function api_driver_complete_profile_post()
    {
        $driver_id = strip_tags($this->post("driver_id"));
        
        if (empty($driver_id)) {
            $this->response([
                "status" => false,
                "message" => "Driver ID is required."
            ], REST_Controller::HTTP_OK);
            return;
        }

        // Check if driver exists
        $driver = $this->db->where('id', $driver_id)->get('driver_details')->row();
        if (!$driver) {
            $this->response([
                "status" => false,
                "message" => "Driver not found."
            ], REST_Controller::HTTP_OK);
            return;
        }

        // Collect all profile data
        $emergency_contact1 = strip_tags($this->post("emergency_contact1"));
        $emergency_contact2 = strip_tags($this->post("emergency_contact2"));
        $emergency_contact1_email = strip_tags($this->post("emergency_contact1_email"));
        $emergency_contact2_email = strip_tags($this->post("emergency_contact2_email"));
        $gender = strip_tags($this->post("gender"));
        $driving_exp = strip_tags($this->post("driving_exp"));
        $driving_expire = strip_tags($this->post("driving_expire"));
        $license_no = strip_tags($this->post("license_no"));
        $dob = strip_tags($this->post("dob"));
        $driver_console_alcohal = strip_tags($this->post("driver_console_alcohal"));
        $current_address = strip_tags($this->post("current_address"));
        $region = strip_tags($this->post("region"));
        $state = strip_tags($this->post("state"));
        $city = strip_tags($this->post("city"));
        $pin_code = strip_tags($this->post("pin_code"));
        $bank_name = strip_tags($this->post("bank_name")) ?? "";
        $account_number = strip_tags($this->post("account_number")) ?? "";
        $ifsc_code = strip_tags($this->post("ifsc_code")) ?? "";
        $upi_id = strip_tags($this->post("upi_id")) ?? "";
        $longitude = strip_tags($this->post("longitude"));
        $latitude = strip_tags($this->post("latitude"));
        $friends_code = strip_tags($this->post("friends_code"));

        // Prepare update data
        $updateData = [
            "emergency_contact1" => $emergency_contact1,
            "emergency_contact2" => $emergency_contact2,
            "emergency_contact1_email" => $emergency_contact1_email,
            "emergency_contact2_email" => $emergency_contact2_email,
            "gender" => $gender,
            "driving_exp" => $driving_exp,
            "driving_expire" => $driving_expire,
            "license_no" => $license_no,
            "driver_console_alcohal" => $driver_console_alcohal,
            "dob" => $dob,
            "address" => $current_address,
            "region" => $region,
            "state" => $state,
            "city" => $city,
            "pin_code" => $pin_code,
            "longitude" => $longitude,
            "latitude" => $latitude,
            "bank_name" => $bank_name,
            "account_number" => $account_number,
            "ifsc_code" => $ifsc_code,
            "upi_id" => $upi_id,
            "friends_code" => $friends_code,
            "updated_at" => date('Y-m-d H:i:s')
        ];

        // Handle file uploads
        $upload_path = "./../upload/customer_profiles/";
        $allowed_types = "gif|jpg|png|jpeg";

        $file_fields = [
            'user_image',
            'aadhar_card_f',
            'aadhar_card_b',
            'driving_licence_photo',
            'driving_licence_photo_back',
            'police_verification_document',
            'pan_card'
        ];

        foreach ($file_fields as $field) {
            if (!empty($_FILES[$field]["size"]) && $_FILES[$field]["size"] > 0) {
                $config = [
                    "upload_path" => $upload_path,
                    "allowed_types" => $allowed_types
                ];
                $this->load->library("upload", $config);
                
                if ($this->upload->do_upload($field)) {
                    $uploaded_file = $this->upload->data()["file_name"];
                    $updateData[$field] = $uploaded_file;
                }
            }
        }

        // Update driver profile
        $this->db->where('id', $driver_id)->update('driver_details', $updateData);

        // Handle referral code if provided
        if (!empty($friends_code)) {
            $referral_user = $this->db->select('id')
                ->where('referral_code', $friends_code)
                ->get('driver_details')
                ->row();

            if ($referral_user) {
                $referral_history_data = [
                    'referral_id' => $referral_user->id,
                    'friend_id' => $driver_id,
                    'ride_id' => null,
                    'type' => 'Driver',
                    'referral_bonus' => 0,
                    'friend_bonus' => 0,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->db->insert('referral_history', $referral_history_data);
            }
        }

        // Get updated driver data
        $updated_driver = $this->db->where('id', $driver_id)->get('driver_details')->row();

        $this->response([
            "status" => true,
            "message" => "Profile completed successfully! Your account will be activated by the administrator within 2 hours.",
            "data" => $updated_driver
        ], REST_Controller::HTTP_OK);
    }


    public function api_driverlogin_post()
    {

        $user_phone = $this->post("user_phone");
        $user_email = $this->post("user_email");
        $password = $this->post("password");
        $firebaseToken = $this->post("firebaseToken");

        if (!empty($user_email)) {
            $this->db->select("*");
            $this->db->from("driver_details");
            $this->db->where("email", $user_email);
            // $this->db->where("password", md5($password));
            $user = $this->db->get()->row();

            if ($user) {
                if ($user->password === md5($password)) {
                    $checkdata =  $this->db->select("*")->from("driver_details")->where(["email" => $user_email, "password" => md5($password), "is_verified" => 1])->get()->row_array();
                    if ($checkdata) {
                        $where_data = ["email" => $user_email];
                        $data = ["user_gcm_code" => $firebaseToken];
                        $show_info = $this->user->updateData("driver_details", $data, $where_data);

                        $user_id = $user->id;
                        // $updateToken = $this->user->updateFirebaseForCustomer( $user_id,   $firebaseToken);
                        $this->db->select("*");
                        $this->db->from("driver_details");
                        $this->db->where("id", $user_id);
                        $query = $this->db->get()->row();

                        $this->response(
                            [
                                "status" => true,
                                "message" => "User login successful.",
                                "data" => $query,
                            ],
                            REST_Controller::HTTP_OK
                        );
                    } else {
                        $this->response(["status" => false, "message" => "Please wait for at least 2 hours, it will be activated by administrator",], REST_Controller::HTTP_OK);
                    }
                } else {
                    $this->response(["status" => false, "message" => "incorrect password",], REST_Controller::HTTP_OK);
                }
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "User Not Varify",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            if (!empty($user_phone)) {

                $this->db->select("*");
                $this->db->from("driver_details");
                $this->db->where("phone", $user_phone);
                $user = $this->db->get()->row();

                if ($user) {
                    $checkdata =  $this->db->select("*")->from("driver_details")->where(["phone" => $user_phone, "is_verified" => 1])->get()->row_array();
                    if ($checkdata) {
                        $otp = rand(1111, 9999);
                        $where_data = ["phone" => $user_phone];
                        $data = ['otp' => $otp];
                        $show_info = $this->user->updateData("driver_details", $data, $where_data);

                        $user_id = $user->id;
                        // $updateToken = $this->user->updateFirebaseForCustomer( $user_id, $firebaseToken );
                        $this->db->select("*");
                        $this->db->from("driver_details");
                        $this->db->where("id", $user_id);
                        $query = $this->db->get()->row();

                        $this->response(["status" => true, "message" => "OTP Send Successfully", "data" => $otp,],  REST_Controller::HTTP_OK);
                    } else {
                        $this->response(["status" => false, "message" => "Please wait for at least 2 hours, it will be activated by administrator",], REST_Controller::HTTP_OK);
                    }
                } else {
                    $this->response(["status" => false, "message" => "Mobile Number Is Not Registered",],  REST_Controller::HTTP_OK);
                }
            } else {
                $this->response(["status" => false, "message" => "Not Found",],  REST_Controller::HTTP_OK);
            }
        }
    }

    public function api_driverotpVarify_post()
    {
        $otp1 = $this->post("otp");
        $phone_number = $this->post("user_phone");
        $firebaseToken = $this->post("firebaseToken");
        $query = $this->db->query("SELECT * FROM driver_details where phone='" . $phone_number . "'");

        $row = $query->row();
        // print_r($row->otp); die();

        if ($row) {
            if ($row->otp === $otp1) {
                $where = ["phone" => $phone_number];

                $update_data = ["otp" => mt_rand(1111, 9999), 'user_gcm_code' => $firebaseToken];

                $this->user->updateProfile("driver_details", $update_data, $where);

                $this->response(["status" => true, "data" => $row,  "message" => "Login successfully",], REST_Controller::HTTP_OK);
            } else {
                $this->response(["status" => false, "message" => "Incorrect Otp",], REST_Controller::HTTP_OK);
            }
        } else {
            $this->response(
                [
                    "status" => false,

                    "message" => "Invalid User Phone Number",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function api_driverforgotpassword_post()
    {
        $phone = $this->input->post('user_phone');
        $password = $this->input->post('password');
        $data = $this->user->checkPhone_driver(["user_phone" => $phone]);
        if ($data) {
            $this->user->updateProfile("driver_details", ['password' => md5($password)], ['id' => $data['id']]);

            $this->response(
                [
                    "status" => true,
                    "message" => "User Password Updated Successfully.",
                    "data" => $data
                ],
                REST_Controller::HTTP_OK
            );
        } else {

            $this->response(
                [
                    "status" => false,
                    "message" => "Fail.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function api_driversignUp_post()
    {
        // 1
        $user_fullname = strip_tags($this->post("user_fullname"));
        $user_phone = strip_tags($this->post("user_phone"));
        $emergency_contact1 = strip_tags($this->post("emergency_contact1"));
        $emergency_contact2 = strip_tags($this->post("emergency_contact2"));
        $emergency_contact1_email = strip_tags($this->post("emergency_contact1_email"));
        $emergency_contact2_email = strip_tags($this->post("emergency_contact2_email"));
        $gender = strip_tags($this->post("gender"));
        $user_email = strip_tags($this->post("user_email"));
        $password = strip_tags($this->post("password"));
        $driving_exp = strip_tags($this->post("driving_exp"));
        $driving_expire = strip_tags($this->post("driving_expire"));
        $license_no = strip_tags($this->post("license_no"));
        $dob = strip_tags($this->post("dob"));
        $driver_console_alcohal = strip_tags($this->post("driver_console_alcohal"));

        // 2
        $current_address = strip_tags($this->post("current_address"));
        $region = strip_tags($this->post("region"));
        $state = strip_tags($this->post("state"));
        $city = strip_tags($this->post("city"));
        $pin_code = strip_tags($this->post("pin_code"));

        // 3
        $bank_name = strip_tags($this->post("bank_name")) ?? "";
        $account_number = strip_tags($this->post("account_number")) ?? "";
        $ifsc_code = strip_tags($this->post("ifsc_code")) ?? "";
        $upi_id = strip_tags($this->post("upi_id")) ?? "";

        $longitude = strip_tags($this->post("longitude"));
        $latitude = strip_tags($this->post("latitude"));
        $firebaseToken = $this->post("firebaseToken");

        $friends_code = strip_tags($this->post("friends_code"));
        $referral_code = strtoupper(substr($user_fullname, 0, 3)) . rand(1000, 9999);

        $check_referral_code = $this->db->where('referral_code', $friends_code)->get('driver_details')->row();
        if(!$check_referral_code && !empty($friends_code)) {
            $this->response([
                "status" => false,
                "message" => "Invalid referral code."
            ], REST_Controller::HTTP_OK);
            return;
        }

        $otp = mt_rand(1000, 9999);

        if (!empty($user_fullname) && !empty($user_phone) && !empty($user_email)) {
            // $con1 = ["user_phone" => $user_phone];
            // $userCount1 = $this->user->checkPhone_driver($con1);

            $userCount2 = $this->user->checkPhone_driver(["email" => $user_email]);

            if($userCount2 > 0){
                $this->response(["status" => false, "message" => "The given Email Id already exists.",],  REST_Controller::HTTP_OK);
                return;
            }

            // if ($userCount1 > 0 || $userCount2 > 0) {
            //     if ($userCount1 > 0) {
            //         $this->response(["status" => false, "message" => "The given phone number already exists.",],  REST_Controller::HTTP_OK);
            //     } else {
            //         $this->response(["status" => false, "message" => "The given Email Id already exists.",],  REST_Controller::HTTP_OK);
            //     }
            // } else {

                $otp = mt_rand(1000, 9999);
                // $referral_code = mt_rand(1000, 9999);

                $userData = [
                    "user_name" => $user_fullname,
                    "phone" => $user_phone,
                    "gender" => $gender,
                    "email" => $user_email,
                    "password" => md5($password),
                    "driving_exp" => $driving_exp,
                    "driving_expire" => $driving_expire,
                    "license_no" => $license_no,
                    "driver_console_alcohal" => $driver_console_alcohal,
                    "dob" => $dob,
                    "address" => $current_address,
                    "emergency_contact1" => $emergency_contact1,
                    "emergency_contact2" => $emergency_contact2,
                    "emergency_contact1_email" => $emergency_contact1_email,
                    "emergency_contact2_email" => $emergency_contact2_email,
                    "region" => $region,
                    "state" => $state,
                    "city" => $city,
                    "pin_code" => $pin_code,
                    "longitude" => $longitude,
                    "latitude" => $latitude,
                    "bank_name" => $bank_name,
                    "account_number" => $account_number,
                    "ifsc_code" => $ifsc_code,
                    "upi_id" => $upi_id,
                    "wallet_amount" => "0",
                    "reject" => 0,
                    "is_active" => 0,
                    "referral_code" => $referral_code,
                    "friends_code" => $friends_code,
                ];


                // "user_image" => $user_image??"",
                if (!empty($_FILES["user_image"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $this->load->library("upload", $config);
                    if (!$this->upload->do_upload("user_image")) {
                        $error = ["error" => $this->upload->display_errors()];
                        $image = "";
                    } else {
                        $image1 = $this->upload->data()["file_name"];
                        $userData["user_image"] = $image1;
                    }
                }

                // "aadhar_card_f"=>$aadhar_card_f??"",
                if (!empty($_FILES["aadhar_card_f"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $this->load->library("upload", $config);
                    if (!$this->upload->do_upload("aadhar_card_f")) {
                        $error = ["error" => $this->upload->display_errors()];
                        $image = "";
                    } else {
                        $image2 = $this->upload->data()["file_name"];
                        $userData["aadhar_card_f"] = $image2;
                    }
                }

                // "aadhar_card_b"=>$aadhar_card_b??"",
                if (!empty($_FILES["aadhar_card_b"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $this->load->library("upload", $config);
                    if (!$this->upload->do_upload("aadhar_card_b")) {
                        $error = ["error" => $this->upload->display_errors()];
                        $image = "";
                    } else {
                        $image3 = $this->upload->data()["file_name"];
                        $userData["aadhar_card_b"] = $image3;
                    }
                }

                // "driving_licence_photo"=>$driving_licence_photo??"",
                if (!empty($_FILES["driving_licence_photo"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $this->load->library("upload", $config);
                    if (!$this->upload->do_upload("driving_licence_photo")) {
                        $error = ["error" => $this->upload->display_errors()];
                        $image = "";
                    } else {
                        $image4 = $this->upload->data()["file_name"];
                        $userData["driving_licence_photo"] = $image4;
                    }
                }

                if (!empty($_FILES["police_verification_document"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $this->load->library("upload", $config);
                    if (!$this->upload->do_upload("police_verification_document")) {
                        $error = ["error" => $this->upload->display_errors()];
                        $image = "";
                    } else {
                        $image4 = $this->upload->data()["file_name"];
                        $userData["police_verification_document"] = $image4;
                    }
                }

                if (!empty($_FILES["pan_card"]["size"]) > 0) {
                    $config["upload_path"] = "./../upload/customer_profiles/";
                    $config["allowed_types"] = "gif|jpg|png|jpeg";
                    $this->load->library("upload", $config);
                    if (!$this->upload->do_upload("pan_card")) {
                        $error = ["error" => $this->upload->display_errors()];
                        $image = "";
                    } else {
                        $image4 = $this->upload->data()["file_name"];
                        $userData["pan_card"] = $image4;
                    }
                }

                $id = $this->user->insertData($userData, 'driver_details');

                if (!empty($friends_code)) {
                    $this->db->select('id');
                    $this->db->from('driver_details');
                    $this->db->where('referral_code', $friends_code);
                    $referral_user = $this->db->get()->row();

                    if ($referral_user) {
                        $referral_history_data = [
                            'referral_id' => $referral_user->id,
                            'friend_id' => $id,
                            'ride_id' => null,
                            'type' => 'Driver',
                            'referral_bonus' => 0,
                            'friend_bonus' => 0,
                            'status' => 'pending',
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                        $this->db->insert('referral_history', $referral_history_data);
                    }
                }


                //$this->session->set_userdata('users',$id);
                $this->db->select("*");
                $this->db->from("driver_details");
                $this->db->where("id", $id);
                $data = $this->db->get()->row();
                // Check if the user data is inserted
                $this->response(["status" => true, "message" => "Registration Successful ",  "data" => $data,],  REST_Controller::HTTP_OK);
            // }
        } else {
            // Set the response and exit
            $this->response(["status" => false,   "message" => "Required Field missing.",],    REST_Controller::HTTP_OK);
        }
    }


    public function api_drivergetAllNotification_post()
    {
        $user_id =  strip_tags($this->post("user_id"));
        $data = $this->user->AllNotificationsWithdriver($user_id);
        if ($data) {
            foreach ($data as $key => $val) {
                $data[$key]['user_image'] = base_url() . "upload/customer_profiles/" . $val['user_image'];
            }
        }
        // print_r($this->db->last_query());die;
        if ($data) {
            $this->response(["status" => true, "message" => "Get All Notification",  "data" => $data,],  REST_Controller::HTTP_OK);
        } else {
            // Set the response and exit
            $this->response(["status" => false,   "message" => "Data Not Found.",],    REST_Controller::HTTP_OK);
        }
    }

    public function api_driverAcceptBooking_post()
    {
        $booking_id = strip_tags($this->post("booking_id"));
        $driver_id = strip_tags($this->post("driver_id"));
        // $reporting_time = strip_tags($this->post("reporting_time"));       
        $data = [
            'driver_id' => $driver_id,
            "status" =>  "Pending",
            "transaction" => "Cash",
            // "reporting_time"=>$reporting_time,
        ];
        $check_already_use =   $this->db->from('notification_message')->where(['booking_id' => $booking_id, "delete_status" => 1])->where_in("noti_id", [0, 1])->get()->row_array();
        if (!$check_already_use) {
            $listData = $this->db->from('notification_message')->where(['booking_id' => $booking_id, 'driver_id' => $driver_id, "delete_status" => 0])->get()->row_array();
            if ($listData) {
                $this->db->where(['booking_id' => $booking_id, "delete_status" => 0, 'driver_id' => $driver_id])->update('notification_message', ["delete_status" => 1]);
                if ($this->db->where('id', $booking_id)->update('bookingdetails', $data)) {
                    $this->user->updateProfile("bookingdetails", ["accept_reject" => 2], ["id" => $booking_id]);
                    $this->response(["status" => true,   "message" => "Successfully.",],    REST_Controller::HTTP_OK);
                } else {
                    $this->response(["status" => false,   "message" => "Failed.",],    REST_Controller::HTTP_OK);
                }
            } else {
                $this->response(["status" => false,   "message" => "Already Booked.",],    REST_Controller::HTTP_OK);
            }
        } else {
            $this->response(["status" => false,   "message" => "The driver has not closed a single booking.",],    REST_Controller::HTTP_OK);
        }
    }


    public function api_driverRejectBooking_post()
    {
        $booking_id = strip_tags($this->post("booking_id"));
        $data = [
            'driver_id' => "",
            "status" =>  "Processing",
            "transaction" => "",
            "reporting_time" => '',
        ];
        $this->db->where(['booking_id' => $booking_id])->update('notification_message', ["delete_status" => 0, 'driver_id' => '', "noti_id" => ""]);
        if ($this->db->where('id', $booking_id)->update('bookingdetails', $data)) {
            $this->user->updateProfile("bookingdetails", ["accept_reject" => 0], ["id" => $booking_id]);
            $this->response(["status" => true,   "message" => "Successfully.",],    REST_Controller::HTTP_OK);
        } else {
            $this->response(["status" => false,   "message" => "Failed.",],    REST_Controller::HTTP_OK);
        }
    }


    public function api_driverAccessBookingList_post()
    {
        $driver_id = strip_tags($this->post("driver_id"));

        $data =   $this->db->select("n.*,b.driver_amount,b.gst_charge,b.platfarm_charge,b.amount,ud.username,ud.email,ud.mobile,ud.user_image,b.departure_date,b.return_date,ci.name as city_name,b.area,b.transaction,b.pickup_address,b.drop_address,b.in_out_city,b.one_tow_way,b.accept_reject,b.booking_times,b.booking_types,b.pickup_date,b.pickup_time,b.reporting_time")
            ->from('notification_message as n')
            ->join("bookingdetails as b", "b.id = n.booking_id", "left")
            ->join('city as ci', "ci.id = b.pickup_address", "left")
            ->join("userdetails as ud", "ud.id = b.user_id", "left")
            ->where(['n.driver_id' => $driver_id, "n.delete_status" => 1])
            ->get()->result_array();
        if ($data) {
            foreach ($data as $key => $val) {
                $data[$key]['user_image'] = base_url() . "upload/customer_profiles/" . $val['user_image'];
            }
        }
        if ($data) {
            $this->response(["status" => true, "message" => "Get All Notification",  "data" => $data,],  REST_Controller::HTTP_OK);
        } else {
            // Set the response and exit
            $this->response(["status" => false,   "message" => "Required Field missing.",],    REST_Controller::HTTP_OK);
        }
    }


    public function api_driverprofile_post()
    {
        $driver_id = $this->post("driver_id");

        $user_Data = $this->user->singleRowdata(["id" => $driver_id], "driver_details");
        $user_Data->aadhar_card_f1 = base_url() . 'upload/customer_profiles/' . $user_Data->aadhar_card_f;
        $user_Data->aadhar_card_b1 = base_url() . 'upload/customer_profiles/' . $user_Data->aadhar_card_b;
        $user_Data->user_image1 = base_url() . 'upload/customer_profiles/' . $user_Data->user_image;
        $user_Data->driving_licence_photo1 = base_url() . 'upload/customer_profiles/' . $user_Data->driving_licence_photo;

        if ($user_Data) {
            $this->response(["status" => true,  "message" => "Get profile detail", "data" => $user_Data,], REST_Controller::HTTP_OK);
        } else {
            $this->response(["status" => false,  "message" => "User Not found",],   REST_Controller::HTTP_OK);
        }
    }


    public function api_driverupdateprofile_post()
    {
        $driver_id = $this->input->post("driver_id");

        $user_fullname = $this->input->post("user_fullname");
        $user_phone = $this->input->post("user_phone");
        $gender = $this->input->post("gender");
        $user_email = $this->input->post("user_email");
        $dob = strip_tags($this->post("dob"));
        $driving_exp = $this->input->post("driving_exp");
        $driving_expire = $this->input->post("driving_expire");
        $license_no = $this->input->post("license_no");
        $driver_console_alcohal = $this->input->post("driver_console_alcohal");

        $emergency_contact1 = strip_tags($this->post("emergency_contact1"));
        $emergency_contact2 = strip_tags($this->post("emergency_contact2"));
        $emergency_contact1_email = strip_tags($this->post("emergency_contact1_email"));
        $emergency_contact2_email = strip_tags($this->post("emergency_contact2_email"));



        // 2
        $current_address = strip_tags($this->post("current_address"));
        $region = strip_tags($this->post("region"));
        $state = strip_tags($this->post("state"));
        $city = strip_tags($this->post("city"));
        $pin_code = strip_tags($this->post("pin_code"));

        // 3
        $bank_name = strip_tags($this->post("bank_name"));
        $account_number = strip_tags($this->post("account_number"));
        $ifsc_code = strip_tags($this->post("ifsc_code"));
        $upi_id = strip_tags($this->post("upi_id"));
        if ($user_fullname) {
            $user_Data = [
                "user_name" => $user_fullname,
                "phone" => $user_phone,
                "gender" => $gender,
                "email" => $user_email,
                "dob" => $dob,
                "driving_exp" => $driving_exp,
                "driving_expire" => $driving_expire,
                "license_no" => $license_no,
                "emergency_contact1" => $emergency_contact1,
                "emergency_contact2" => $emergency_contact2,
                "emergency_contact1_email" => $emergency_contact1_email,
                "emergency_contact2_email" => $emergency_contact2_email,
            ];
            if ($driver_console_alcohal) {
                $user_Data["driver_console_alcohal"] = $driver_console_alcohal;
            }
            if ($current_address) {
                $user_Data["address"] = $current_address;
            }
            if ($region) {
                $user_Data["region"] = $region;
            }
            if ($state) {
                $user_Data["state"] = $state;
            }
            if ($city) {
                $user_Data["city"] = $city;
            }
            if ($pin_code) {
                $user_Data["pin_code"] = $pin_code;
            }
            if ($bank_name) {
                $user_Data["bank_name"] = $bank_name;
            }

            if ($account_number) {
                $user_Data["account_number"] = $account_number;
            }
            if ($ifsc_code) {
                $user_Data["ifsc_code"] = $ifsc_code;
            }
            if ($upi_id) {
                $user_Data["upi_id"] = $upi_id;
            }

            // "user_image" => $user_image??"",
            if (!empty($_FILES["user_image"]["size"]) > 0) {
                $config["upload_path"] = "./../upload/customer_profiles/";
                $config["allowed_types"] = "gif|jpg|png|jpeg";
                $this->load->library("upload", $config);
                if (!$this->upload->do_upload("user_image")) {
                    $error = ["error" => $this->upload->display_errors()];
                    $image = "";
                } else {
                    $image1 = $this->upload->data()["file_name"];
                    $user_Data["user_image"] = $image1;
                }
            }

            // "aadhar_card_f"=>$aadhar_card_f??"",
            if (!empty($_FILES["aadhar_card_f"]["size"]) > 0) {
                $config["upload_path"] = "./../upload/customer_profiles/";
                $config["allowed_types"] = "gif|jpg|png|jpeg";
                $this->load->library("upload", $config);
                if (!$this->upload->do_upload("aadhar_card_f")) {
                    $error = ["error" => $this->upload->display_errors()];
                    $image = "";
                } else {
                    $image2 = $this->upload->data()["file_name"];
                    $user_Data["aadhar_card_f"] = $image2;
                }
            }

            // "aadhar_card_b"=>$aadhar_card_b??"",
            if (!empty($_FILES["aadhar_card_b"]["size"]) > 0) {
                $config["upload_path"] = "./../upload/customer_profiles/";
                $config["allowed_types"] = "gif|jpg|png|jpeg";
                $this->load->library("upload", $config);
                if (!$this->upload->do_upload("aadhar_card_b")) {
                    $error = ["error" => $this->upload->display_errors()];
                    $image = "";
                } else {
                    $image3 = $this->upload->data()["file_name"];
                    $user_Data["aadhar_card_b"] = $image3;
                }
            }

            // "driving_licence_photo"=>$driving_licence_photo??"",
            if (!empty($_FILES["driving_licence_photo"]["size"]) > 0) {
                $config["upload_path"] = "./../upload/customer_profiles/";
                $config["allowed_types"] = "gif|jpg|png|jpeg";
                $this->load->library("upload", $config);
                if (!$this->upload->do_upload("driving_licence_photo")) {
                    $error = ["error" => $this->upload->display_errors()];
                    $image = "";
                } else {
                    $image4 = $this->upload->data()["file_name"];
                    $user_Data["driving_licence_photo"] = $image4;
                }
            }
            if (!empty($_FILES["driving_licence_photo_back"]["size"]) > 0) {
                $config["upload_path"] = "./../upload/customer_profiles/";
                $config["allowed_types"] = "gif|jpg|png|jpeg";
                $this->load->library("upload", $config);
                if (!$this->upload->do_upload("driving_licence_photo_back")) {
                    $error = ["error" => $this->upload->display_errors()];
                    $image = "";
                } else {
                    $image4 = $this->upload->data()["file_name"];
                    $user_Data["driving_licence_photo_back"] = $image4;
                }
            }

            $where = ["id" => $driver_id];
            $datas =  $this->user->updateProfile("driver_details", $user_Data, $where);
            if ($datas) {
                $this->response(["status" => true,  "message" => "Update profile Successfully", "data" => $user_Data,], REST_Controller::HTTP_OK);
            } else {
                $this->response(["status" => false,  "message" => "User Not found",],   REST_Controller::HTTP_OK);
            }
        } else {
            $this->response(["status" => false,  "message" => "User Name Not found",],   REST_Controller::HTTP_OK);
        }
    }


    public function api_drivercomplete_post()
    {
        $driver_id = $this->input->post("driver_id");
        $otp = $this->input->post("otp");
        $booking_id = $this->input->post("booking_id");
        $data1 = $this->user->singleRowdata(["id" => $booking_id, "delivery_type" => 1, "booking_otp" => $otp], "bookingdetails");

        $data = $this->user->singleRowdata(["driver_id" => $driver_id, "delete_status" => 1, "noti_id" => 0], "notification_message");
        if ($data1) {
            if ($data) {
                $this->user->updateProfile("notification_message", ["noti_id" => 1, "read_unread" => 1], ["driver_id" => $driver_id, "delete_status" => 1, "noti_id" => 0]);
                date_default_timezone_set('Asia/Kolkata');
                $booking_end_time = date("h:i A");
                // $this->user->updateProfile("bookingdetails",["accept_reject"=>6,"delivery_type"=>2,"end_time"=> $booking_end_time,"status"=>"Complete"],["id"=>$data->booking_id]);
                $updateDataBookings = [
                    'accept_reject' => 6,
                    "delivery_type" => 2,
                    "end_time" => $booking_end_time,
                    "status" => "Complete"
                ];
                $this->db->where('id', $booking_id)->update("bookingdetails", $updateDataBookings);
                // here i need to genrate chargers and other charges and update in bookings
                // create charges
                $deliveryData = $this->db->where('id', $booking_id)->get('bookingdetails')->row_array();
                $startBooking = $deliveryData['booking_start_time'];
                $endBooking = $booking_end_time;
                // get time
                $startDateTime = DateTime::createFromFormat('h:i A', $startBooking);
                $endDateTime = DateTime::createFromFormat('h:i A', $endBooking);

                if ($endDateTime < $startDateTime) {
                    $endDateTime->modify('+1 day');
                }

                $interval = $startDateTime->diff($endDateTime);

                $totalHours = $interval->h + $interval->i / 60;

                $totalHours = ceil($totalHours);
                // get time 
                if ($deliveryData['in_out_city'] == "In City") {

                    $prices = $this->db->where('id', 5)->get('pricing')->row_array();
                    $charge = $totalHours * $prices['price'];
                    $settingData = $this->db->get('settings')->row_array();
                    // gst charge amt
                    $gst_percent =  $settingData['night_per_hour_amount'];
                    $gstAmount = ($charge * $gst_percent) / 100;
                    // gst charge amt
                    // platfarm charges amt
                    $platfarm_percent = $settingData['day_per_hour_amount'];
                    $platfarmCharge = ($charge * $platfarm_percent) / 100;
                    // print_r($gstAmount);die();
                    // platfarm charges amt
                    // print_r($charge);die();
                    $totalAmt = $charge + $gstAmount + $platfarmCharge;
                    $update_amt = [
                        'amount' => $totalAmt,
                        'gst_charge' => $gstAmount,
                        'platfarm_charge' => $platfarmCharge,
                        'driver_amount' => $charge,
                    ];
                    $this->db->where('id', $booking_id)->update('bookingdetails', $update_amt);
                }
                // create charges

                $this->response(["status" => true,  "message" => "Booking closed successfully",],   REST_Controller::HTTP_OK);
            } else {
                $this->response(["status" => false,  "message" => "No limit currently booked",],   REST_Controller::HTTP_OK);
            }
        } else {
            $this->response(["status" => false,  "message" => "otp Not Match"],   REST_Controller::HTTP_OK);
        }
    }

    public function start_ride_post()
    {
        $start_otp = $_POST['start_otp'];
        $booking_id = $_POST['booking_id'];
        $driver_id = $_POST['driver_id'];
        date_default_timezone_set('Asia/Kolkata');
        $start_time = date('h:i A');
        $get_where = [

            'id' => $booking_id
        ];
        $booking = $this->db->where($get_where)->get('bookingdetails')->row_array();
        if ($booking['status'] == 'Pending') {
            $checkWhere = [

                'id' => $booking_id
            ];
            $check_otp = $this->db->where($checkWhere)->get('bookingdetails')->row_array();
            if (!empty($check_otp)) {
                $update_data = [
                    'booking_start_time' => $start_time,
                    'status' => 'Start'
                ];
                $update_where = [
                    'id' => $booking_id,

                ];
                $this->db->where($update_where)->update('bookingdetails', $update_data);
                $this->response(["status" => true,  "message" => "Ride Start Successfully",],   REST_Controller::HTTP_OK);
            } else {
                $this->response(["status" => false,  "message" => "otp Not Match"],   REST_Controller::HTTP_OK);
            }
        } else {
            $this->response(["status" => false,  "message" => "No Booking Found"],   REST_Controller::HTTP_OK);
        }
    }
    
    public function complete_ride_post()
    {
        $booking_id = $_POST['booking_id'];
        date_default_timezone_set('Asia/Kolkata');
        $current_time = date('h:i A');
        if (!empty($booking_id)) {
            $updateData = [
                'end_time' => $current_time
            ];
            if ($this->db->where('id', $booking_id)->update('bookingdetails', $updateData)) {
                $this->response(["status" => false,  "message" => "Booking Closed !",],   REST_Controller::HTTP_OK);
            } else {
                $this->response(["status" => false,  "message" => "Booking Not Closed !",],   REST_Controller::HTTP_OK);
            }
        }

        // print_r($current_time);die;
    }


    public function driver_changePassword_post()
    {
        $user_id = $this->post("user_id");
        $old_password = $this->post("old_password");
        $new_password = $this->post("new_password");
        $whwreID = [
            "id" => $user_id,
        ];
        $changeres = $this->user->singleRowdata($whwreID, "driver_details");
        if ($changeres) {
            $where_pwd = [
                "id" => $user_id,
                "password" => md5($old_password),
            ];
            $changeres = $this->user->singleRowdata($where_pwd, "driver_details");

            if ($changeres) {
                $where_newpwd = [
                    "id" => $user_id,
                ];
                $new_data = [
                    "password" => md5($new_password),
                ];

                $Res = $this->user->updateProfile(
                    "driver_details",
                    $new_data,
                    $where_newpwd
                );
                if ($Res) {
                    $this->response(
                        [
                            "status" => true,
                            "message" =>
                            "Your Password Has Changed successfully",
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,
                            "message" => " Password does not update.",
                        ],
                        REST_Controller::HTTP_OK
                    );
                }
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "The old password is not correct.",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "User id incorrect.",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function get_settings_get()
    {
        $this->db->select("*");
        $this->db->from("settings");

        $data = $this->db->get()->row();

        if ($data) {
            $this->response(["status" => true,  "message" => "Get Data", "data" => $data,], REST_Controller::HTTP_OK);
        } else {
            $this->response(["status" => false,  "message" => "Not found",],   REST_Controller::HTTP_OK);
        }
    }

    public function delete_user_post()
    {
        // Get input from POST request
        $user_id = $this->input->post('user_id', TRUE); // XSS filtering enabled

        // Validate input
        if (empty($user_id) || !is_numeric($user_id)) {
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['message' => 'Invalid or missing user_id']));
        }

        // Check if user exists in 'userdetails' table
        $user = $this->db->get_where('userdetails', ['id' => $user_id])->row();

        if ($user) {
            // User exists - delete
            $this->db->where('id', $user_id);
            $this->db->delete('userdetails');

            $response = ['message' => 'User deleted successfully!'];
        } else {
            // User not found
            $response = ['message' => 'User not found!'];
        }

        // Send JSON response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    function test_notification_get()
    {
        // Static test tokens (replace with real ones)
        $tokens  = [
            'e34IAKFZTZGykYthTROaCV:APA91bGaogsPVrSO2HcnTvIgSPPaMqx5sNj6R15tvBl-6JqqDc493MT4t05EW_xFeK5C5EK-qCq3xZMGe41lg-QkkzIWVXqo_mceH2Hw3f-eKrUhVr44ow8',
            // 'e34IAKFZTZGykYthTROaCV:APA91bGaogsPVrSO2HcnTvIgSPPaMqx5sNj6R15tvBl-6JqqDc493MT4t05EW_xFeK5C5EK-qCq3xZMGe41lg-QkkzIWVXqo_mceH2Hw3f-eKrUhVr44ow8',
        ];

        // Break tokens into chunks (max 100 per chunk)
        $registrationIDs_chunks = array_chunk($tokens, 100);

        // Static message data
        $fcmMsg = [
            'title' => 'Test Notification',
            'body' => 'This is a static test notification.',
            'custom_key' => 'custom_value' // optional custom data
        ];

        // echo "<pre>";
        // print_r($registrationIDs_chunks[0]);die;

        // Send the notification
        $data = send_notification($fcmMsg, $tokens, []);

        // Return response
        echo json_encode([
            'status' => 'success',
            'message' => 'Static test notification sent.',
            'data' => $data
        ]);
        exit;
    }

    public function testNotification_get()
    {

        // $this->db->select('users.fcm_id, users.id, users.mobile');
        // $this->db->from('users');
        // $this->db->join('seller_data','users.id=seller_data.user_id');
        // // $this->db->where('seller_data.category_ids !=','');
        // $res_sellers = $this->db->get()->result_array();


        // $dt = [];
        // foreach ($res_sellers as $key => $sl) {
        //     // if (!empty($sl) && ($sl['fcm_id'] != '')) {
        //         $dt[0][] = $sl['mobile'];
        //     // }
        // }

        // echo "<pre>";
        // print_r($dt);
        // echo "</pre>";
        // die;

        $fcmMsg = [
            'title' => "You have new order to deliver",
            'body' => 'Hello Dear you have new order to be deliver order ID ',
            'sound' => 'test.mp3',
            'sound_check' => 'true',
            "android_channel_id" => "channel_sound_test",
            'android' => array(
                'channelId' => 'channel_sound_test',
                'importance' => 'high',
                'priority' => 'high'
            )
        ];

        $test =  [
            'db1msTK9SnGBeqKnkY6vnN:APA91bHTJzsGPIbJvIYzS8Dm2QLn7zL6jW5J-r4HlpkUEKZRYeinIB6YjFQyYPbwuhU7EQzCmaSgy6dTRoSVaQDFk5l3F04trhaCokHXJs3rf5bIrYj43pw',
            'f7MR1LkBQnCP_LkHJ-x2VR:APA91bG5h5lZH_BMgTlFAxXWPD8jVGz3oh4d4NIgiS7tQW7yXw5yv3PhW_nNNmgkOgHnb74ozbaovujMeUW4DUeZmfn2MODkJ4q43YktI50BSi0LqVvV-iU',
            'f7kh8eu-QhKYxJWx0WF-Ll:APA91bEazOSATkN18TuMr5BuL2rwqIum5wiNVscJCEvASXERNfM8G84jQ0ynuaPSXHIygN59nRZwjC2UkDo6jvXO4dqnyGH6vlnl7zMDmKI6Y1V2JJesAgI',
            'fJnap7mvS0CDbJKhjMV3Cx:APA91bENrBKGpa8sK3ojqnBMxY6o_kvn_-JtPd7n5ImYzMk-OkU7DvbyEqnuJ2X2h5Fthn-fe8NzPyjtH5YCuOGMCyaFioLw6f0qFEFC-dvWIn4l4hYMCBA',
            'c9uqxfTDRbWBD7ShKNwZuN:APA91bH6kePagbd0jmZXbCqvyxAP-ynhIpMihsi2Cp9kg7jFLEencHVLS7UZLfpNRt0gCVYn1WlPBRxzPpZBv4ajdp06OJ2Ke6XwmRaC8PekhZ70yS00lW0',
            'c9uqxfTDRbWBD7ShKNwZuN:APA91bH6kePagbd0jmZXbCqvyxAP-ynhIpMihsi2Cp9kg7jFLEencHVLS7UZLfpNRt0gCVYn1WlPBRxzPpZBv4ajdp06OJ2Ke6XwmRaC8PekhZ70yS00lW0',
            'dcO6geLIQJ2GEQeVmyhwLJ:APA91bHTAUX0W7ZCg8QURrG2X6k0hDZ8OcQlK9AW_l7B3vaCcVEzPROP5_2fjIxn0zaVz0D6EQgWn80o942nrZdSyVgx8uJhwiVt2bsUQJX_2-vvh0BLlJI',
            'cVccNT4-TFabv6J_mKFHMj:APA91bHosnF63jOsXmrQnrZJDGrVMjuwJa4qTGw6NnUOf1B2setCXLQ87gB7zy2sRciFRSLcHeisF4kUxjEHOI9iI0NRDnisf8yR3o6DTf-YTv6vUCf12C8',
            'cVccNT4-TFabv6J_mKFHMj:APA91bHosnF63jOsXmrQnrZJDGrVMjuwJa4qTGw6NnUOf1B2setCXLQ87gB7zy2sRciFRSLcHeisF4kUxjEHOI9iI0NRDnisf8yR3o6DTf-YTv6vUCf12C8',
            'eU1zlJqYR3mu2aaW9dszST:APA91bFsP7_Lup3OfC0hDVFBosHxoa-g_aPf4nALSnUhw8VScFTuD6r2X4bhMMxza_PKhjZ26s6jn97fRr4gy1vDOTIsMxKerv40IKL4C7wWLr64IdW5ov4'
        ];


        // $fcm_ids[0][] = 'eU1zlJqYR3mu2aaW9dszST:APA91bFsP7_Lup3OfC0hDVFBosHxoa-g_aPf4nALSnUhw8VScFTuD6r2X4bhMMxza_PKhjZ26s6jn97fRr4gy1vDOTIsMxKerv40IKL4C7wWLr64IdW5ov4';
        $fcm_ids[0] = $test;

        // echo "<pre>";
        // print_r($fcm_ids);
        // die;

        $result = send_notification($fcmMsg, $fcm_ids);

        print_r(json_encode($result));
    }

    public function get_pending_nearby_booking_post()
    {
        $driver_id = $this->post('driver_id');

        if (empty($driver_id)) {
            return $this->response([
                'status' => false,
                'message' => 'Driver ID required',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }

        $driver = $this->db->where('id', $driver_id)
            ->get('driver_details')
            ->row_array();

        if (empty($driver)) {
            return $this->response([
                'status' => false,
                'message' => 'Driver not found',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }

        $setting = $this->db->get('settings')->row_array();
        $radius = !empty($setting['radius']) ? (float)$setting['radius'] : 5;

        $lat = isset($driver['latitude']) ? (float)$driver['latitude'] : 0;
        $lng = isset($driver['longitude']) ? (float)$driver['longitude'] : 0;

        if ($lat == 0 || $lng == 0) {
            return $this->response([
                'status' => false,
                'message' => 'Driver location not found',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }

        $sql = "
            SELECT *,
            (
                6371 * ACOS(
                    LEAST(1, GREATEST(-1,
                        COS(RADIANS(?)) * COS(RADIANS(latitude)) *
                        COS(RADIANS(longitude) - RADIANS(?)) +
                        SIN(RADIANS(?)) * SIN(RADIANS(latitude))
                    ))
                )
            ) AS distance
            FROM bookingdetails
            WHERE status = 'Processing'
            AND accept_reject = 0
            AND latitude IS NOT NULL
            AND longitude IS NOT NULL
            AND latitude != ''
            AND longitude != ''
            HAVING distance <= ?
            ORDER BY id DESC
            LIMIT 5
        ";

        $bookings = $this->db->query($sql, [$lat, $lng, $lat, $radius])->result_array();

        if (!empty($bookings) && !empty($driver['user_gcm_code'])) {
            foreach ($bookings as $booking) {
                $last_noti = $this->db
                    ->where('driver_id', $driver_id)
                    ->where('booking_id', $booking['id'])
                    ->order_by('id', 'DESC')
                    ->get('notification_message')
                    ->row_array();

                $can_send_again = true;

                if (!empty($last_noti['added_notify_date'])) {
                    $last_time = strtotime($last_noti['added_notify_date']);
                    $can_send_again = (time() - $last_time) >= 30;
                }

                if ($can_send_again) {
                    $title = 'Ride Request';
                    $msg = 'You still have a pending ride request';

                    $fcmMsg = [
                        'title' => $title,
                        'body'  => $msg,
                        'sound' => 'test.mp3',
                    ];

                    $noti = [
                        'title' => $title,
                        'message' => $msg,
                        'driver_id' => $driver_id,
                        'booking_id' => $booking['id'],
                        'added_notify_date' => date('Y-m-d H:i:s')
                    ];

                    $this->db->insert('notification_message', $noti);

                    send_notification($fcmMsg, $driver['user_gcm_code'], $booking);
                }
            }
        }

        return $this->response([
            'status' => !empty($bookings),
            'message' => !empty($bookings) ? 'Pending bookings found' : 'No pending booking',
            'data' => !empty($bookings) ? $bookings : []
        ], REST_Controller::HTTP_OK);
    }

    /**
     * Get Referral Amounts API
     * Fetches both user and driver referral amounts from refferal_setting table
     * 
     * @method GET
     * @return {
     *   "status": boolean,
     *   "message": string,
     *   "data": {
     *     "user_referral": {
     *       "user_refferal_amount": float,
     *       "user_reffer_amount": float,
     *       "minimum_booking_reffer": int,
     *       "is_enabled": boolean,
     *       "type": "User"
     *     },
     *     "driver_referral": {
     *       "driver_refferal_amount": float,
     *       "driver_reffer_amount": float,
     *       "minimum_booking_reffer": int,
     *       "is_enabled": boolean,
     *       "type": "Driver"
     *     }
     *   }
     * }
     */
    public function get_referral_amounts_get()
    {
        try {
            $user_referral = $this->db
                ->where('type', 'User')
                ->get('refferal_setting')
                ->row_array();

            $driver_referral = $this->db
                ->where('type', 'Driver')
                ->get('refferal_setting')
                ->row_array();

            $data = [];

            if ($user_referral) {
                $data['user_referral'] = [
                    'refferal_amount' => (float) $user_referral['refferal_amount'],
                    'friend_amount' => (float) $user_referral['reffer_amount'],
                    'minimum_booking_reffer' => (int) $user_referral['minimum_booking_reffer'],
                    'is_enabled' => (bool) $user_referral['is_enabled'],
                    'type' => $user_referral['type']
                ];
            } else {
                $data['user_referral'] = null;
            }

            if ($driver_referral) {
                $data['driver_referral'] = [
                    'refferal_amount' => (float) $driver_referral['refferal_amount'],
                    'friend_amount' => (float) $driver_referral['reffer_amount'],
                    'minimum_booking_reffer' => (int) $driver_referral['minimum_booking_reffer'],
                    'is_enabled' => (bool) $driver_referral['is_enabled'],
                    'type' => $driver_referral['type']
                ];
            } else {
                $data['driver_referral'] = null;
            }

            $this->response([
                "status" => true,
                "message" => "Referral amounts fetched successfully",
                "data" => $data
            ], REST_Controller::HTTP_OK);

        } catch (Exception $e) {
            $this->response([
                "status" => false,
                "message" => "Error fetching referral amounts: " . $e->getMessage()
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

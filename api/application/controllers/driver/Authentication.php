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
                    "message" => "Address  successfully",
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
        $friends_code = strip_tags($this->post("friends_code"));
        $gender = strip_tags($this->post("gender"));
        $password = strip_tags($this->post("password"));
        $dob = strip_tags($this->post("dob"));
        //  $friends_code = strip_tags($this->post('friends_code'));

        $firebaseToken = $this->post("firebaseToken");

        $otp = mt_rand(1000, 9999);

        if (!empty($user_fullname) && !empty($user_phone)) {
            $con1 = [
                "user_phone" => $user_phone,
            ];

            $userCount1 = $this->user->checkPhone($con1);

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
                // $otp = 1234;
                $referral_code = mt_rand(1000, 9999);

                $userData = [
                    "username" => $user_fullname,

                    "email" =>
                    isset($user_email) && !empty($user_email)
                        ? $user_email
                        : "",

                    "mobile" => $user_phone,

                    "otp" => $otp,
                    "user_gcm_code" => $firebaseToken,
                    "referral_code" => $referral_code,
                    "friends_code" => $friends_code,

                    "gender" => $gender,
                    "password" => md5($password),
                    "new_password" => $password,
                    "dob" => $dob,
                    "first_order" => 0,
                    "wallet_amount" => 0,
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

                $insert = $this->user->insert($userData);

                $id = $this->db->insert_id();

                //$this->session->set_userdata('users',$id);

                $this->db->select("*");

                $this->db->from("userdetails");

                $this->db->where("id", $id);

                $data = $this->db->get()->row();
                // Check if the user data is inserted

                $this->response(
                    [
                        "status" => true,
                        "message" => "User Added Successfully ",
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
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function my_referrals_post()
    {
        $referral_code =  $this->post('referral_code');

        $referrals = $this->db->where('friends_code', $referral_code)->get('userdetails')->result_array();

        if (!empty($referrals)) {
            $this->response(
                [
                    "status" => true,
                    "message" => "My Referrals",

                    "data" => $referrals
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => true,
                    "message" => "My Referrals",

                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function verify_otp_driver_post()
    {
        $user_phone = strip_tags($this->post("user_phone"));
        $otp1 = strip_tags($this->post("otp"));
        $device_id = $this->post("device_id");
        if (empty($user_phone)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Mobile No. Required",
                ],
                REST_Controller::HTTP_OK
            );
        } elseif (empty($otp1)) {
            $this->response(
                [
                    "status" => false,

                    "message" => "Otp Required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $sql = "Select * from driver_details where phone=$user_phone";
            $query = $this->db->query($sql);
            $data = $query->row();

            //print_r($data);die;
            if (!empty($data)) {
                $otp = $data->otp;

                if ($otp == $otp1) {
                    // if ($data->joining_inc_bounus == 0) {
                    //     $car_type = $data->car_type;

                    //     $sql_user = "Select * from joining_bonus where is_active=1 and vehicle_type='$car_type' ";
                    //     $query_user = $this->db->query($sql_user);
                    //     $setting_data = $query_user->row();

                    //     if (!empty($setting_data)) {
                    //         $days = $setting_data->start_date;
                    //         $driver_date = date("Y-m-d");
                    //         $date_cur_plus = date(
                    //             "Y-m-d",
                    //             strtotime($driver_date . " + $days days")
                    //         );

                    //         $amount = $setting_data->amount;
                    //         $trips = $setting_data->trips;

                    //         $inc_add = [
                    //             "start_date" => $driver_date,
                    //             "end_date" => $date_cur_plus,
                    //             "amount" => $amount,
                    //             "trips" => $trips,
                    //             "driver_id" => $data->id,
                    //             "type" => 1,
                    //             "vehicle_type" => "$car_type",
                    //             "is_active" => "1",
                    //         ];

                    //         $this->db->insert("incentive_add", $inc_add);

                    //         $driver_date = date("Y-m-d");

                    //         $driver_data = [
                    //             "online_ofline" => "1",
                    //             "bounus_end_date" => $date_cur_plus,
                    //             "bounus_amount" => $amount,
                    //             "joining_inc_bounus" => "1",
                    //             "incentive_date" => $driver_date,
                    //         ];
                    //         $this->db->where("phone", $user_phone);
                    //         $this->db->update("driver_details", $driver_data);
                    //     }
                    // } else {
                    //     $this->db->query(
                    //         "UPDATE driver_details SET online_ofline='1' WHERE phone = " .
                    //             $user_phone
                    //     );
                    // }


                    $this->db->insert('user_sessions', array('device_info' => $device_id, 'user_email' => $user_phone, 'sessionToken' => bin2hex(random_bytes(16))));

                    $this->response(
                        [
                            "status" => true,

                            "message" => "Otp Verify Succesfully",

                            "data" => $data,
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,

                            "message" => "Wrong Otp Enter",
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
    public function delete_user_post()
    {
        $user_id = strip_tags($this->post("user_id"));
        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Id is required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $data = $this->db->where('id', $user_id)->delete('userdetails');
            if (!empty($data)) {

                $this->response(
                    [
                        "status" => true,

                        "message" => "User Delete Succesfully",

                        "data" => $data,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "Something went Wrong",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }
    public function delete_driver_post()
    {
        $user_id = strip_tags($this->post("user_id"));
        if (empty($user_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "User Id is required",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $data = $this->db->where('id', $user_id)->delete('driver_details');
            if (!empty($data)) {

                $this->response(
                    [
                        "status" => true,

                        "message" => "Driver Delete Succesfully",

                        "data" => $data,
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,

                        "message" => "Something went Wrong",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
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

                    if ($user_phone == '8954066033') {
                        $otp = '2507';
                    }

                    $fcm_id = $this->input->post('fcm_id');
                    $data_otp = [
                        "otp" => $otp,
                        "device_id" => $fcm_id,
                        "user_gcm_code" => $fcm_id,
                    ];

                    $this->db->where("phone", $user_phone);
                    $this->db->update("driver_details", $data_otp);

                    $this->response(
                        [
                            "status" => true,

                            "message" => "Otp Sent Succesfully",

                            "otp" => $otp,
                            "user_phone" => $user_phone,
                        ],
                        REST_Controller::HTTP_OK
                    );
                } else {
                    $this->response(
                        [
                            "status" => false,

                            "message" => "User Not Approve ! Contact For Admin",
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

        $vendor_id = strip_tags($this->post("vendor_id"));
        $user_phone = strip_tags($this->post("user_phone"));
        $car_no = strip_tags($this->post("car_no"));
        $car_type = strip_tags($this->post("car_type"));
        $car_model = strip_tags($this->post("car_model"));
        $friends_code = strip_tags($this->post("friends_code"));

        $referral_code = mt_rand(1000, 9999);
        $firebaseToken = $this->post("firebaseToken");
        $bank_name = $this->post("bank_name");
        $account_number = $this->post("account_number");
        $ifsc_code = $this->post("ifsc_code");
        $gender = $this->post("gender");
        $dob = $this->post("dob");

        $otp = mt_rand(1000, 9999);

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
                // $otp = mt_rand(1000, 9999);
                $otp = 1234;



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
                    'vendor_id' => $vendor_id
                ];

                $free_plan = $this->db->where('id', 1)->get('settings')->row()->free_plan;
                $userData['start_date'] = date('Y-m-d');

                $new_date = date('Y-m-d', strtotime($userData['start_date'] . ' + ' . $free_plan . ' days'));
                $userData['end_date'] = $new_date;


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

                        "message" => "User Added Successfully ",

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
        $device_info = $this->post("device_info");

        $user_Data = $this->user->get_profile($user_id);
        if (empty($device_id)) {
            $mobile = $user_Data->mobile;
            $this->db->select("*");
            $this->db->from("user_sessions");
            $this->db->where("user_email", $mobile);
            $this->db->order_by('id', 'DESC');
            $data = $this->db->get()->result();

            if ($user_Data) {
                $url = base_url('upload/customer_profiles/');

                // $user_Data['first_order'] = 0;

                $this->response(
                    [
                        "status" => true,
                        "message" => "Get profile detail",
                        "data" => $user_Data,
                        "image_path" =>
                        $url,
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
        } else {

            $mobile = $user_Data->mobile;



            $this->db->select("*");

            $this->db->from("user_sessions");

            $this->db->where("user_email", $mobile);
            $this->db->order_by('id', 'DESC');

            $data = $this->db->get()->result();


            if ($data[0]->device_info == $device_info) {
                if ($user_Data) {
                    $url = base_url('upload/customer_profiles/');
                    $this->response(
                        [
                            "status" => true,
                            "message" => "Get profile detail",
                            "data" => $user_Data,
                            "image_path" =>
                            $url,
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
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "User Is already login other device",
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function get_profile_driver_post()
    {
        $user_id = $this->post("user_id");
        $device_id = $this->post("device_id");


        $user_Data = $this->user->get_profile_driver($user_id);


        if (empty($device_id)) {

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

            if ($user_Data) {
                $url = base_url('upload/customer_profiles/');
                $this->response(
                    [
                        "status" => true,
                        "message" => "Get profile detail",
                        "rating" => $rat,
                        "data" => $user_Data,
                        "notification" => $notification["message"],
                        "image_path" =>
                        $url,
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
            return;
        }

        $mobile = $user_Data->phone;

        $this->db->select("*");

        $this->db->from("user_sessions");

        $this->db->where("user_email", $mobile);
        $this->db->order_by('id', 'DESC');

        $data = $this->db->get()->result();


        if ($data[0]->device_info == $device_id) {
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
                $url = base_url('upload/customer_profiles/');
                $this->response(
                    [
                        "status" => true,
                        "message" => "Get profile detail",
                        "rating" => $rat,
                        "data" => $user_Data,
                        "notification" => $notification["message"],
                        "image_path" =>
                        $url,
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
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Driver Is Already Login Other Device",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    //Otp Verify
    public function otp_varify_post()
    {
        $user_id = $this->post("user_id");
        $otp = $this->post("otp");
        $available = $this->user->checkotp($otp, $user_id);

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
            $data = ["otp_"];
            $show_info = $this->user->updateData(
                "userdetails",
                $data,
                $where_data
            );
            if ($res) {
                $this->response(
                    [
                        "status" => true,
                        "message" => "Login successfully",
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

    // Login API
    public function login_post()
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
                        "message" => "Please check your credentials",
                    ],
                    REST_Controller::HTTP_BAD_REQUEST
                );
            }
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

        $editProfile = [
            "user_id" => $user_id,
            "user_fullname" => $user_fullname,
            "user_email" => $user_email,
            "user_phone" => $user_phone,
            "address" => $address,
            "city" => $city,
            "state" => $state,
            "country" => $country,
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

  public function needhelpdriver_get()
{
    $need_help = $this->dynamic_model->get_all_where(
        "need_help",
        ["audience" => "driver"]
    );

    if (!empty($need_help)) {
        $this->response(
            [
                "status" => true,
                "message" => "Driver need help list fetched successfully",
                "need_help" => $need_help,
            ],
            REST_Controller::HTTP_OK
        );
    } else {
        $this->response(
            [
                "status" => false,
                "message" => "No driver FAQs found",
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

        $getNotification = $this->NotificationApiModel->getNotificationList(
            $user_id
        );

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
                            "message" => "You cannot login this panel",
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
                            "message" =>
                            "Your account has been deactived.Please contact to administrator",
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
                            "message" => "User added successfully ",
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

        if ($car_type == '1') {
            $car_model = '';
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
        $user_fullname = strip_tags($this->post("user_fullname"));
        $user_email = strip_tags($this->post("user_email"));
        $user_phone = strip_tags($this->post("user_phone"));
        $gender = strip_tags($this->post("gender"));
        $dob = strip_tags($this->post("dob"));
        $password = strip_tags($this->post("password"));

        $emergency_name = strip_tags($this->post("emergency_name"));
        $emergency_mobile = strip_tags($this->post("emergency_mobile"));
        $emergency_gmail = strip_tags($this->post("emergency_gmail"));

        $editProfile = [
            "username" => $user_fullname,
            "email" => $user_email,
            "mobile" => $user_phone,
            "gender" => $gender,
            "dob" => $dob,
            "password" => md5($password),
            "new_password" => $password,
            'emergency_name' => $emergency_name,
            'emergency_mobile' => $emergency_mobile,
            'emergency_gmail' => $emergency_gmail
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

        $where = ["id" => $user_id];

        if ($this->user->updateProfile("userdetails", $editProfile, $where)) {
            $url = base_url('upload/customer_profiles/');
            $this->response(
                [
                    "status" => true,
                    "message" => "updated  Details successfully",
                    "data" => $editProfile,
                    "img_path" =>
                    $url,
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
        $device_id = $this->post("device_id");
        if (!empty($user_id)) {
            $user_data = ["device_id" => ""];
            $update_id = $this->dynamic_model->updateRowWhere(
                "driver_details",
                ["id" => $user_id],
                $user_data
            );

            $user = $this->dynamic_model->getdatafromtable("driver_details", array('id' => $user_id));
            $mobile = $user[0]['phone'];

            $this->db->where('device_info', $device_id);
            $this->db->where('user_email', $mobile);
            $this->db->delete('user_sessions');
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
                    "message" => "Status  Required",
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
                        "message" => "Driver $msg  Succesfully",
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

    // public function get_refferal_driver_post()
    // {
    //     $refferal_code = strip_tags($this->post("refferal_code"));
    //     $driver_id = strip_tags($this->post("driver_id"));

    //     if (empty($refferal_code)) {
    //         $this->response(
    //             [
    //                 "status" => false,
    //                 "message" => "Refferal Code Required",
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     } elseif (empty($driver_id)) {
    //         $this->response(
    //             [
    //                 "status" => false,
    //                 "message" => "Driver id Required",
    //             ],
    //             REST_Controller::HTTP_OK
    //         );
    //     } else {
    //         $sql = "Select * from driver_details where  friends_code =$refferal_code";
    //         $query = $this->db->query($sql);
    //         $user_Data = $query->result_array();

    //         $sql_user = "Select * from refferal_setting where type='Driver'";
    //         $query_user = $this->db->query($sql_user);

    //         $places2 = $query_user->row_array();

    //         $no_trips = $places2["minimum_booking_reffer"];

    //         if (!empty($user_Data)) {
    //             for ($i = 0; $i < count($user_Data); $i++) {
    //                 $driver_id1 = @$user_Data[$i]["id"];
    //                 $sql_rides_complete = "Select count(id) as count from rides_complete where driver_id='$driver_id1'";
    //                 $query_rides_complete = $this->db->query(
    //                     $sql_rides_complete
    //                 );

    //                 $rides_cou = $query_rides_complete->row_array();
    //                 if (!empty($rides_cou)) {
    //                     $count = $rides_cou["count"];

    //                     $status = "Complete";
    //                     if ($count < $no_trips) {
    //                         $status = "Pending";
    //                     }
    //                     $user_Data[$i]["com_status"] = $status;
    //                 } else {
    //                     $user_Data[$i]["com_status"] = "Pending";
    //                 }
    //             }
    //             $this->response(
    //                 [
    //                     "status" => true,
    //                     "message" => "Refferal list Successfully",
    //                     "refferal_count" => count($user_Data),
    //                     "data" => $user_Data,
    //                     "status1" => $status,
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         } else {
    //             $this->response(
    //                 [
    //                     "status" => false,
    //                     "message" => "Not found",
    //                 ],
    //                 REST_Controller::HTTP_OK
    //             );
    //         }
    //     }
    // }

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
            return;
        }

        if (empty($driver_id)) {
            $this->response(
                [
                    "status" => false,
                    "message" => "Driver id Required",
                ],
                REST_Controller::HTTP_OK
            );
            return;
        }

        // Ensure referral code is escaped and properly quoted
        $refferal_code_escaped = $this->db->escape($refferal_code); // adds surrounding quotes

        // Using where with manual condition to avoid issues
        $this->db->where("friends_code = $refferal_code_escaped");
        $query = $this->db->get('driver_details');
        $user_Data = $query->result_array();

        $this->db->where('type', 'Driver');
        $query_user = $this->db->get('refferal_setting');
        $places2 = $query_user->row_array();

        $no_trips = $places2["minimum_booking_reffer"] ?? 0;

        if (!empty($user_Data)) {
            foreach ($user_Data as $key => $driver) {
                $driver_id1 = $driver["id"];

                $this->db->where('driver_id', $driver_id1);
                $this->db->from('rides_complete');
                $count = $this->db->count_all_results();

                $status = ($count >= $no_trips) ? "Complete" : "Pending";
                $user_Data[$key]["com_status"] = $status;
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

        $emergency_name = strip_tags($this->post("emergency_name"));
        $emergency_mobile = strip_tags($this->post("emergency_mobile"));
        $emergency_gmail = strip_tags($this->post("emergency_gmail"));

        $userData = [
            "user_name" => $user_fullname,
            "email" => $user_email,
            "car_type" => $car_type,
            "phone" => $user_phone,
            "car_model" => $car_model,
            "car_no" => $car_no,
            "dob" => $dob,
            "gender" => $gender,
            "profile_status" => 1,
            "bank_name" => $bank_name,
            "account_number" => $account_number,
            "ifsc_code" => $ifsc_code,
            "is_active" => "0",
            "profile_read_status" => "0",
            "reject" => "0",
            'emergency_name' => $emergency_name,
            'emergency_mobile' => $emergency_mobile,
            'emergency_gmail' => $emergency_gmail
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


       public function driver_referral_history_post()
    {
        $user_id = $this->post("driver_id");

        if (empty($user_id)) {
            $this->response([
                "status" => false,
                "message" => "Driver ID is required.",
            ], REST_Controller::HTTP_OK);
            return;
        }

         $this->db->select('rh.*, 
            ref.user_name as referrer_name, 
            ref.phone as referrer_mobile,
            friend.user_name as friend_name,
            friend.phone as friend_mobile');
            $this->db->from("referral_history rh");
                $this->db->join('driver_details ref', 'rh.referral_id = ref.id', 'left');
                $this->db->join('driver_details friend', 'rh.friend_id = friend.id', 'left');
        $this->db->where("(rh.referral_id = $user_id OR rh.friend_id = $user_id)");
        $this->db->order_by("rh.created_at", "DESC");

        $query = $this->db->get();
        $referral_history = $query->result_array();

        if (!empty($referral_history)) {
            $this->response([
                "status" => true,
                "message" => "Referral history fetched successfully.",
                "data" => $referral_history
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                "status" => false,
                "message" => "No referral history found.",
            ], REST_Controller::HTTP_OK);
        }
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

    private function formatBalance($value)
    {
        return round(floatval($value), 2);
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
            

            // $sql = "Select * from  wallet_transaction join driver_details on wallet_transaction.driver_id =driver_details.id where driver_details.id=$user_id  and wallet_transaction.refferal_status IS NULL  and  wallet_transaction.admin_pay!='1' and (wallet_transaction.incentive_status =0 and  incentive_bounus_status =0 and booking_trip=0) or driver_details.id=$user_id  and wallet_transaction.refferal_status = 0  and  wallet_transaction.admin_pay!='1' and (wallet_transaction.incentive_status =0 and  incentive_bounus_status =0 and booking_trip=0)  order by wallet_transaction.wallet_id desc";
            // $query = $this->db->query($sql);
            // $data = $query->result_array();

            $this->db->select('*');
            $this->db->from('wallet_transaction');
            $this->db->join('driver_details', 'wallet_transaction.driver_id = driver_details.id', 'inner');

            $this->db->group_start();
            $this->db->group_start();
            $this->db->where('driver_details.id', $user_id);
            $this->db->where('wallet_transaction.refferal_status IS NULL', null, false); // Use raw for IS NULL
            $this->db->where('wallet_transaction.admin_pay !=', '1');
            // $this->db->where('wallet_transaction.incentive_status', 0);
            // $this->db->where('wallet_transaction.incentive_bounus_status', 0);
            $this->db->group_start();
            $this->db->where('wallet_transaction.booking_trip', 0);
            $this->db->or_where('wallet_transaction.booking_trip IS NULL', null, false);
            $this->db->group_end();
            $this->db->group_end();

            $this->db->or_group_start();
            $this->db->where('driver_details.id', $user_id);
            $this->db->where('wallet_transaction.refferal_status', 0);
            $this->db->where('wallet_transaction.admin_pay !=', '1');
            // $this->db->where('wallet_transaction.incentive_status', 0);
            // $this->db->where('wallet_transaction.incentive_bounus_status', 0);
            $this->db->group_start();
            $this->db->where('wallet_transaction.booking_trip', 0);
            $this->db->or_where('wallet_transaction.booking_trip IS NULL', null, false);
            $this->db->group_end();
            $this->db->group_end();
            $this->db->group_end();

            $this->db->order_by('wallet_transaction.wallet_id', 'DESC');

            $query = $this->db->get();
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

            // if (!empty($data)) {
            //     $this->response(
            //         [
            //             "status" => true,
            //             "message" => "Get Wallet detail",
            //             "wallet" => $wallet_amount,
            //             "data" => $data,
            //         ],
            //         REST_Controller::HTTP_OK
            //     );
            // } else {
            //     $this->response(
            //         [
            //             "status" => false,
            //             "message" => "Not found",
            //         ],
            //         REST_Controller::HTTP_OK
            //     );
            // }

            if (!empty($data)) {
                $stored_balance = $this->formatBalance($wallet_amount);
                
                $calc_query = "
                    SELECT 
                        COALESCE(SUM(CASE WHEN cr_dr='+1' THEN CAST(txn_amount AS DECIMAL(10,2)) ELSE 0 END), 0) as cr,
                        COALESCE(SUM(CASE WHEN cr_dr='-1' THEN CAST(txn_amount AS DECIMAL(10,2)) ELSE 0 END), 0) as dr
                    FROM wallet_transaction 
                    WHERE driver_id=" . intval($user_id) . "
                        AND status IN ('TXN_SUCCESS','completed','success')
                ";
                
                $calc_result = $this->db->query($calc_query)->row();
                $calculated_balance = $this->formatBalance(floatval($calc_result->cr ?? 0) - floatval($calc_result->dr ?? 0));
                
                $needs_recharge = ($calculated_balance < 0);
                $discrepancy = abs($stored_balance - $calculated_balance);
                
                $this->response(
                    [
                        "status" => true,
                        "message" => "Get Wallet detail",
                        "wallet" => $stored_balance,
                        "balance_info" => [
                            "stored" => $stored_balance,
                            "calculated" => $calculated_balance,
                            "discrepancy" => round($discrepancy, 2),
                            "needs_recharge" => $needs_recharge,
                            "recharge_amount_required" => $needs_recharge ? round(abs($calculated_balance) + 500, 2) : 0
                        ],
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

    public function userlogin_post()
    {
        $user_email = $this->post("user_email");

        $password = $this->post("pass");

        $firebaseToken = $this->post("firebaseToken");

        $device_info = $this->post("device_id");

        if (!empty($user_email)) {
            $where_data = ["email" => $user_email];
            $data = ["user_gcm_code" => $firebaseToken];
            $show_info = $this->user->updateData(
                "userdetails",
                $data,
                $where_data
            );

            $this->db->select("*");
            $this->db->from("userdetails");
            $this->db->where("email", $user_email);
            $this->db->where("password", md5($password));
            $user = $this->db->get()->row();
            //   print_r($this->db->last_query());die;   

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
                $this->db->insert('user_sessions', array('device_info' => $device_info, 'user_email' => $user_email, 'sessionToken' => bin2hex(random_bytes(16))));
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
                        "message" => "User Not Varify",
                    ],
                    REST_Controller::HTTP_BAD_REQUEST
                );
            }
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
                        "is_registered" => true
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {

                $otp = rand(1111, 9999);

                $this->response(
                    [
                        "status" => true,
                        "message" => "Please create account",
                        "data" => [
                            'mobile' => $user_phone,
                            'otp' => $otp
                        ],
                        "is_registered" => false
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }


    public function get_contact_data_get()
    {

        $user = $this->dynamic_model->getdatafromtable("settings", array('id' => '1'));

        if ($user) {
            $this->response(
                [
                    "status" => true,

                    "message" => "Get Data Successfuly ",

                    "data" => $user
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

    public function logout_user_post()
    {
        $user_id = $this->post("user_id");
        $device_info = $this->post("device_id");
        $user = $this->dynamic_model->getdatafromtable("userdetails", array('id' => $user_id));

        $this->db->where('device_info', $device_info);
        $this->db->where('user_email', $user[0]['mobile']);
        $delete = $this->db->delete('user_sessions');
        if ($delete) {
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
            $arg["message"] = "PLease send Mobile";
            $arg["data"] = [];
        }
    }
    public function plan_purchase_post()
    {
        $user_type = $this->post("user_type");
        $plan_id = $this->post("plan_id");
        $user_id = $this->post("user_id");

        $current_date = date('Y-m-d');

        $plan_data = $this->db->where('id', $plan_id)->get('plans')->row_array();

        $plans = [];

        if ($plan_data) {
            if ($plan_data['type'] == 'monthly') {
                $days = 30;
            } else if ($plan_data['type'] == '3 months') {
                $days = 90;
            } else if ($plan_data['type'] == '6 months') {
                $days = 180;
            } else if ($plan_data['type'] == '1 year') {
                $days = 365;
            } else {
                $days = 1;
            }

            $new_date = date('Y-m-d', strtotime($current_date . ' + ' . $days . ' days'));


            $plans = [
                'start_date' => $current_date,
                'end_date' => $new_date,
                'plan_id' => $plan_id,
            ];
        }

        $insert = [
            'user_id' => $user_id,
            'plan_id' => $plan_id,
            'transaction_id' => $this->post("transaction_id"),
            'amount' => $this->post("amount"),
            'payment_type' => $this->post("payment_type"),
        ];

        if ($user_type == 'driver') {
            $plan = $this->db->insert('driver_plan_transactions', $insert);

            if (!empty($plans)) {
                $this->db->where('id', $user_id)->update('driver_details', $plans);
            }

            $this->response(
                [
                    "status" => true,
                    "message" => "Plan purchase Successfuly",
                ],
                REST_Controller::HTTP_OK
            );
        } else if ($user_type == 'user') {
            $plan = $this->db->insert('user_plan_transactions', $insert);

            if (!empty($plans)) {
                $this->db->where('id', $user_id)->update('userdetails', $plans);
            }

            $this->response(
                [
                    "status" => true,
                    "message" => "Plan purchase Successfuly",
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "invalid user type",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function wallet_request_post()
    {
        $user_id = $this->post("user_id");
        $transaction_id = $this->post("transaction_id");
        $amount = $this->post("amount");

        $insert = [
            'user_id' => $user_id,
            'amount' => $amount,
            'transaction_id' => time(),
            'sign' => 'credit'
        ];

        if ($this->db->insert('user_wallet_transactions', $insert)) {

            $this->db->set('wallet_amount', 'wallet_amount + ' . $amount, FALSE)->where('id', $user_id)->update('userdetails');

            $this->response(
                [
                    "status" => true,
                    "message" => "Wallet amount updated success",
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
    public function pay_request_amount_post()
    {
        $user_id = $this->post("user_id");
        $request_id = $this->post("request_id");
        $amount = $this->post("amount");
        $transaction_id = $this->post("transaction_id");

        // $setting = $this->db->select('convenience_fee, payble_month')->where('id',1)->get('settings')->row_array();

        // $final_amount = $amount + ($setting['convenience_fee'] / $amount) * 100 ; 

        $insert = [
            // 'user_id' => $user_id,
            // // 'request_id' => $request_id,
            // 'transaction_id' => $transaction_id,
            // 'amount' => $amount,
            'payble_status' => 1,
        ];

        $plan = $this->db->where('id', $request_id)->update('wallet_requests', $insert);

        if ($plan) {

            $this->response(
                [
                    "status" => true,
                    "message" => "Payment Successfuly",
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
    public function get_wallet_request_post()
    {
        $user_id = $this->post("user_id");

        $plan['payble_list'] = $this->db->where('user_id', $user_id)->where('payble_status', 1)->get('wallet_requests')->result_array();
        $plan['wallet_request_list'] = $this->db->where('user_id', $user_id)->where('payble_status', 0)->get('wallet_requests')->result_array();
        $plan['payble_amount'] = $this->db->where('user_id', $user_id)->where('payble_status', 0)->get('wallet_requests')->row()->payble_amount;
        // $plan['total_payble_amount'] = $this->db->where('user_id', $user_id)->where('payble_status', 0)->get('wallet_requests')->result_array();
        $this->db->select_sum('payble_amount');
        $this->db->where('user_id', $user_id);
        $this->db->where('payble_status', 1);
        $result = $this->db->get('wallet_requests')->row_array();
        $plan['total_payble_amount'] = $result['payble_amount'];
        $plan['wallet'] = $this->db->where('id', $user_id)->get('userdetails')->row()->wallet_amount;


        if ($plan) {

            $insert = [
                'user_id' => $user_id
            ];

            $lists = $this->db->where($insert)->order_by('id DESC')->get('user_wallet_transactions')->result_array();
            foreach ($lists as $ikey => $list) {
                $lists[$ikey]['created_at'] = date('d M, Y h:i A', strtotime($list['created_at']));
            }

            $plan['payble_list'] = $lists;

            $this->response(
                [
                    "status" => true,
                    "message" => "Successfull",
                    "data" => $plan,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "No request found",
                    "data" => [],
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function wallet_request_policy_get()
    {
        $this->db->select('wallet_policy.*, settings.convenience_fee, settings.payble_month');
        $this->db->from('wallet_policy');
        $this->db->join('settings', 'wallet_policy.id = settings.id');
        $this->db->where('wallet_policy.id', 1);
        $data = $this->db->get()->row_array();
        if ($data) {

            $this->response(
                [
                    "status" => true,
                    "message" => "Successfull",
                    "data" => $data,
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "No request found",
                    "data" => [],
                ],
                REST_Controller::HTTP_OK
            );
        }
    }


    public function get_subscriptionplans_post()
    {
        $type = $this->post("type");
        $data = $this->db->where('status', 1)->where('user_type', $type)->get('plans')->result_array();

        if ($data) {
            // $url = base_url('upload/plans/');
            // // print_r()
            // // echo $url;
            // // die;
            $this->response(
                [
                    "status" => true,
                    "message" => "Plans Successfully",
                    "data" => $data,

                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "Not plans available",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }
    public function my_current_plan_post()
    {
        $type = $this->post("user_type");
        $user_id = $this->post("user_id");

        if ($type == 'driver') {

            $data = $this->db->select('start_date,end_date, plan_id')->where('id', $user_id)->get('driver_details')->row_array();
            if (empty($data['plan_id']) || $data['plan_id'] == 0) {
                $data['title'] = 'Free Plan';
                $data['days'] = $this->db->where('id', 1)->get('settings')->row()->free_plan;
            } else {

                $this->db->select('driver_details.id as user_id, driver_details.start_date, driver_details.end_date, plans.*');
                $this->db->from('driver_details');
                $this->db->join('plans', 'driver_details.plan_id = plans.id', 'left');
                $this->db->where('driver_details.id', $user_id);
                $data = $this->db->get()->row_array();
            }

            $this->response(
                [
                    "status" => true,
                    "message" => "Plans Successfully",
                    "data" => $data,

                ],
                REST_Controller::HTTP_OK
            );
        } else if ($type == 'user') {

            $data = $this->db->select('start_date,end_date,plan_id')->where('id', $user_id)->get('userdetails')->row_array();
            if (!empty($data['plan_id'])) {
                // $data = $this->db->where('id',$data['plan_id'])->get('plans')->row_array();
                $this->db->select('userdetails.id as user_id, userdetails.start_date, userdetails.end_date, plans.*');
                $this->db->from('userdetails');
                $this->db->join('plans', 'userdetails.plan_id = plans.id', 'left');
                $this->db->where('userdetails.id', $user_id);
                $data = $this->db->get()->row_array();

                $this->response(
                    [
                        "status" => true,
                        "message" => "Plans Successfully",
                        "data" => $data,

                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->response(
                    [
                        "status" => false,
                        "message" => "Not plans available",
                        "data" => [],
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        } else {
            $this->response(
                [
                    "status" => false,
                    "message" => "invalid user type",
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function read_before_book_get()
    {

        $html = '<div class="booking-wrapper">
                        <div class="booking-title">
                            <h6>Read Before book</h6>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <ul>
                                    <li>Driver Details: - Driver details will be shared up to 30 mins prior to departure.</li>
                                    <li>Delays: - Due to traffic or any other unavoidable reason pickup may be delayed by 30 mins.</li>
                                    <li>Inclusions: - Fares includes, One Pickup and One Drop.</li>
                                    <li>Only in One-way Trips Toll Tax and State Taxes Included.</li>
                                    <li>Exclusions: - After extra km running charges will be applicable. Distance will be calculated from point to point.</li>
                                    <li>Extra Pickup/Drop Charge Amount: 500 Rs. /Pickup with extra km charges.</li>
                                    <li>You need to pay toll tax, state tax or other similar taxes directly to the driver if not mentioned in Inclusions/Read before you book.</li>
                                    <li>Receipts: - Parking and Airport charges will be extra wherever applicable. You need to collect receipts from the driver for any extra charges paid directly to the driver during the trip. Urgent Taxis is not liable to provide any invoices for such amount.</li>
                                </ul>

                                <h4>Luggage Capacity: - </h4>
                                <ul>
                                    <li>For Hatchback/Sedan luggage (no. of bags) 2 bags.</li>
                                    <li>For SUV/INNOVA luggage (no. of bags) 4 bags.</li>
                                </ul>

                                <h4>Waiting/Night Charges: - </h4>
                                <ul>
                                    <li>Waiting charges for Hatchback 150/hr. after 30mins. </li>
                                    <li>Waiting charges for Sedan 200/hr. after 30mins. </li>
                                    <li>Waiting charges for SUV 250/hr. after 30mins. </li>
                                    <li>Night charges applicable (between 10:00PM to 05:00AM) For Hatchback/Sedan 250/Night.</li>
                                    <li>Night charges applicable (between 10:00PM to 05:00AM) For SUV/INNOVA 300/Night.</li>
                                    <li>Night charges applicable (between 10:00PM to 05:00AM) For Traveller 500/Night.</li>
                                    <li>AC will remain switch off in Hilly Areas.</li>
                                </ul>
                                <h4>Additional Information:- </h4>
                                <ul>
                                    <li>Cab will be provided on the basis of availability.</li>
                                    <li>We do not commit on particular fuel type vehicle. It will be as per mentioned in name by cab provider.</li>
                                    <li>If a CNG refill has to be done, the turnaround time may be over 30 minutes due to less availability of stations and long queues.</li>
                                    <li>You are not allowed to take pets with you inside the cab.</li>
                                    <li>You are solely responsible for managing your own travel schedule. Urgent Taxis will not be liable for any compensation if you happen to miss your scheduled flight, train or bus due to delay pickup, traffic jam or delay due to any other reason during the trip.</li>
                                    <li>Any grievances or claims related to the cab travel should be reported to Urgent Taxis within 48 hours of travel time. </li>
                                    <li>For cancellation no penalty till 2hrs before departure and 100% penalty beyond that.</li>
                                    <li>Contact Info: - please visit the My Booking Section on the app/website or use the link shared with you in booking confirmation SMS. In case of any issue regarding cancellation, please call our support team at +91-7310651940, +91-9505560685.</li>
                                </ul>
                                <h4>Other: -</h4>
                                <ul>
                                    <li>Urgent Taxis will not be responsible if your valuables are left in the car or you leave them in the vehicle. </li>
                                    <li>Urgent Taxis (UT) will not be held responsible for any cancellation or delay of service in case of any natural calamity, agitation or strike, traffic jam or road blockage, etc.</li>
                                    <li>Urgent Taxis reserves the right to cancel or change the booking of a vehicle at any point</li>
                                    <li>In the event of cancellation of a cab trip, Urgent Taxi’s liability will be limited only to the extent of refunding the sum paid by the passenger for the price of the e-ticket.</li>
                                </ul>
                            </div>
                        </div>
                    </div>';

        // echo $html;
        $this->response(
            [
                "status" => true,
                "message" => "Read before book",
                "html" => $html,

            ],
            REST_Controller::HTTP_OK
        );
    }

    public function get_emergency_contacts_post()
    {
        $user_id = $this->post('user_id');

        $users = $this->db->where('user_id', $user_id)->get('emergency_contacts')->result_array();

        $this->response(
            [
                "status" => true,
                "message" => "Emergency Contact Lists",
                "data" => $users
            ],
            REST_Controller::HTTP_OK
        );
    }

    public function create_emergency_contacts_post()
    {

        $this->form_validation->set_rules("user_id", "User Id", "required");
        $this->form_validation->set_rules("name", "Name", "required");
        $this->form_validation->set_rules("mobile", "Mobile", "required|numeric|min_length[10]|max_length[10]");
        $this->form_validation->set_rules("email", "Email", "required|valid_email");

        if ($this->form_validation->run() == false) {
            $this->response(
                [
                    "status" => false,
                    "message" => validation_errors(),
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $arr = [
                'user_id' => $this->post('user_id'),
                'name' => $this->post('name'),
                'mobile' => $this->post('mobile'),
                'email' => $this->post('email'),
            ];

            $this->db->insert('emergency_contacts', $arr);

            $this->response(
                [
                    "status" => true,
                    "message" => "Emergency Contact Contacts created successfully",
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function delete_emergency_contacts_post()
    {

        $this->form_validation->set_rules("user_id", "User Id", "required");
        $this->form_validation->set_rules("id", "Contact Id", "required");

        if ($this->form_validation->run() == false) {
            $this->response(
                [
                    "status" => false,
                    "message" => validation_errors(),
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $arr = [
                'user_id' => $this->post('user_id'),
                'id' => $this->post('id')
            ];

            $this->db->where($arr)->delete('emergency_contacts');

            $this->response(
                [
                    "status" => true,
                    "message" => "Emergency Contact Contacts deleted successfully",
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function get_favourite_addressess_post()
    {
        $user_id = $this->post('user_id');

        $users = $this->db->where('user_id', $user_id)->get('favourite_addressess')->result_array();

        $this->response(
            [
                "status" => true,
                "message" => "Favourite address Lists",
                "data" => $users
            ],
            REST_Controller::HTTP_OK
        );
    }

    public function create_favourite_addressess_post()
    {

        $this->form_validation->set_rules("user_id", "User Id", "required");
        $this->form_validation->set_rules("address", "address", "required");
        $this->form_validation->set_rules("latitude", "latitude", "required");
        $this->form_validation->set_rules("longitude", "longitude", "required");
        $this->form_validation->set_rules("type", "type", "required");

        if ($this->form_validation->run() == false) {
            $this->response(
                [
                    "status" => false,
                    "message" => validation_errors(),
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $id = $this->post('id');
            $arr = [
                'user_id' => $this->post('user_id'),
                'address' => $this->post('address'),
                'latitude' => $this->post('latitude'),
                'longitude' => $this->post('longitude'),
                'type' => $this->post('type')
            ];

            if ($id != '') {
                $this->db->where('id', $id)->update('favourite_addressess', $arr);
                $this->response(
                    [
                        "status" => true,
                        "message" => "Favourite address updated successfully",
                        "data" => []
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                $this->db->insert('favourite_addressess', $arr);
                $this->response(
                    [
                        "status" => true,
                        "message" => "Favourite address created successfully",
                        "data" => []
                    ],
                    REST_Controller::HTTP_OK
                );
            }
        }
    }

    public function delete_favourite_addressess_post()
    {

        $this->form_validation->set_rules("user_id", "User Id", "required");
        $this->form_validation->set_rules("id", "Contact Id", "required");

        if ($this->form_validation->run() == false) {
            $this->response(
                [
                    "status" => false,
                    "message" => validation_errors(),
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            $arr = [
                'user_id' => $this->post('user_id'),
                'id' => $this->post('id')
            ];

            $this->db->where($arr)->delete('favourite_addressess');

            $this->response(
                [
                    "status" => true,
                    "message" => "Favourite address deleted successfully",
                    "data" => []
                ],
                REST_Controller::HTTP_OK
            );
        }
    }

    public function get_sliders_get()
    {
        $sliders = $this->db->where('status', 1)->get('sliders')->result_array();

        if (!empty($sliders)) {
            foreach ($sliders as $key => $slider) {
                $sliders[$key]['image'] = base_url($slider['image']);
            }
        }

        $this->response(
            [
                "status" => true,
                "message" => "Sliders Lists",
                "data" => $sliders
            ],
            REST_Controller::HTTP_OK
        );
    }
    public function get_locations_get()
    {
        $sliders = $this->db->get('locations')->result_array();
        $this->response(
            [
                "status" => true,
                "message" => "Sliders Lists",
                "data" => $sliders
            ],
            REST_Controller::HTTP_OK
        );
    }
    public function get_premium_sliders_get()
    {
        $sliders = $this->db->where('status', 1)->get('premium_sliders')->result_array();
        if (!empty($sliders)) {
            foreach ($sliders as $key => $slider) {
                $sliders[$key]['image'] = base_url($slider['image']);
            }
        }
        $this->response(
            [
                "status" => true,
                "message" => "Sliders Lists",
                "data" => $sliders
            ],
            REST_Controller::HTTP_OK
        );
    }
}

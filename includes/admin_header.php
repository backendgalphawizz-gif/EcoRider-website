<!DOCTYPE html>
<html lang="en">
<?php
$settings_logo = $this->db->query("SELECT * From settings ")->row();
//echo "<pre>";
//print_r($settings_logo); die();

?>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="GNHUB">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?><?php echo (isset($settings_logo) & $settings_logo != null) ? $settings_logo->favicon : 'assets/images/favicon.png'; ?>">
    <title>Admin <?php echo ucfirst($this->uri->segment(2)); ?></title>
    <!-- Bootstrap Core CSS -->
    <link href="<?php echo base_url(); ?>assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- morris CSS -->
    <link href="<?php echo base_url(); ?>assets/plugins/morrisjs/morris.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo base_url(); ?>assets/css/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
    <link href="<?php echo base_url(); ?>assets/css/colors/blue.css" id="theme" rel="stylesheet">
    <script src="<?php echo base_url(); ?>assets/jquery-3.2.1.js"></script>
    <script src="<?php echo base_url(); ?>assets/jquery.validate.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css ">
    <link href="<?php echo base_url(); ?>/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
    <style>
        .break-row {
            word-wrap: break-word;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body class="fix-header fix-sidebar card-no-border">

    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">
                <!-- ============================================================== -->
                <!-- Logo -->
                <!-- ============================================================== -->
                <div class="navbar-header">

                    <a class="navbar-brand" href="<?php echo base_url(); ?>admin/dashboard">

                        <img class="logo" src="<?php echo base_url(); ?>upload/logo.png" alt="homepage" class="" />

                        <span>
                            <img src="<?php echo base_url(); ?>upload/logo.png" class="light-logo" alt="homepage" style="width:20px" />
                        </span>
                    </a>

                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav mr-auto mt-md-0">
                        <!-- This is  -->
                        <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up text-muted" href="javascript:void(0)"><i class="mdi mdi-menu"></i></a> </li>
                        <li class="nav-item m-l-10"> <a class="nav-link sidebartoggler hidden-sm-down text-muted" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                        <!-- ============================================================== -->
                    </ul>
                    <!-- ============================================================== -->
                    <!-- User profile and search -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav my-lg-0">
                        <!-- Profile -->
                        <!-- ============================================================== -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted " href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo ucfirst($this->session->userdata('role-admin')) ?></a>
                            <div class="dropdown-menu dropdown-menu-right scale-up">
                                <ul class="dropdown-user">
                                    <li><a href="<?php echo base_url(); ?>admin/change_password"><i class="ti-user"></i> Change Password</a></li>
                                    <li><a href="<?php echo base_url(); ?>admin/add_settings"><i class="ti-settings"></i> Setting</a></li>
                                    <li><a href="<?php echo base_url(); ?>admin/logout"><i class="fa fa-power-off"></i> Logout</a></li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- User profile -->

                <!-- End User profile text-->
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <?php
                    $user2 = $this->session->userdata('permission');
                    $id = $user2;
                    $page_name = array();
                    $rows = $this->db->query(" SELECT * FROM `role_permission` WHERE page_id='$id' ")->row();
                    //echo   $this->db->last_query();
                    $page_name = explode(',', $user2);
                    // print_r($page_name );
                    ?>
                    <ul id="sidebarnav">
                        <li class="nav-devider"></li>
                        <li> <a class="" href="<?php echo base_url(); ?>admin/dashboard" aria-expanded="false"><i class="mdi mdi-gauge"></i><span>Dashboard</span></a>
                            <?php /*<li> <a class="has-arrow " href="<?php echo base_url();?>admin/import" aria-expanded="false"><i class="mdi mdi-bullseye"></i>Driver Import/Export</a></li>*/ ?>
                            <?php if (in_array('15', $page_name) || in_array('57', $page_name) || in_array('10', $page_name) || in_array('58', $page_name) || in_array('13', $page_name) || in_array('59', $page_name) || in_array('14', $page_name) || in_array('60', $page_name)) { ?>
                        </li>
                        <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-user-plus"></i><span class="hide-menu">User Management</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <?php if (in_array('9', $page_name)) {  ?>
                                    <li><a href="<?php echo base_url(); ?>admin/adduser"><i class="fa-solid fa-users"></i>Add User</a></li>
                                    <li><a href="<?php echo base_url(); ?>admin/userlist"><i class="fa-solid fa-people-roof"></i> Manage User</a></li>

                                <?php }
                                if (in_array('1', $page_name)) {  ?>
                                    <!-- <li><a href="<?php echo base_url(); ?>admin/adduser"><i class="mdi mdi-autorenew"></i> Add User</a></li> -->

                                <?php } ?>
                                <!-- <li><a href="<?php echo base_url(); ?>admin/user_refferal_detail"><i class="fa-solid fa-users-gear"></i> Users Refferal Detail</a></li>
                                <li><a href="<?php echo base_url(); ?>admin/user_refferal_details_eligible"><i class="fa-solid fa-user-tag"></i> Users Refferal Eligible</a></li>
                                <li><a href="<?php echo base_url(); ?>admin/user_refferal_details_pending"><i class="fa-solid fa-person-circle-question"></i> Users Refferal Pending</a></li> -->
                            </ul>
                        </li>

                        <li> <a class="has-arrow " href="#" aria-expanded="false"><span id="post" class="badge"></span><i class="fa-solid fa-car"></i><span class="hide-menu">Driver Management</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <?php if (in_array('31', $page_name)) {


                                ?>
                                    <li><a href="<?php echo base_url(); ?>admin/add_driver"><i class="fa-solid fa-circle-plus"></i> Add Driver</a></li>
                                    <?php
                                    $query = $this->db->query("SELECT *, driver_details.id as driver_id FROM driver_details
                                       LEFT JOIN car_categories ON driver_details.car_type = car_categories.id
                                       LEFT JOIN car_model ON driver_details.car_model = car_model.id
                                       WHERE driver_details.reject = '0' AND driver_details.online_ofline = 1
                                       ORDER BY driver_details.id DESC");

                                    $data['driver_details'] = $query->result_array();
                                    $driver_count = $query->num_rows();
                                    ?>
                                    <li class="viewstyle"><a href="<?php echo base_url(); ?>admin/view_driver?is_verified=0&is_active=1"><i class="fa-solid fa-list-check"></i>
                                            <div class="taxicount"><span class=""><?php echo $driver_count; ?></span></div>List Driver
                                        </a></li>
                                    <?php
                                    $query = $this->db->query("Select count(reject) as count From `driver_details` where reject=1  ");
                                    $row = $query->row('driver_details');
                                    ?>

                                    <li class="viewstyle"><a href="<?php echo base_url(); ?>admin/view_driver_status?is_verified=0&is_active=1"><i class="fa-solid fa-square-xmark"></i>
                                            <div class="taxicount"><span class=""><?php echo $row->count; ?></span></div>List Driver Rejected Profile
                                        </a></li>
                                    <li> <a href="<?php echo base_url(); ?>admin/view_map" aria-expanded="false"><i class="fa-solid fa-map-location-dot"></i>Live Drivers</a></li>
                                    <!-- <li><a href="<?php echo base_url(); ?>admin/driver_wallet_recharge"><i class="fa fa-money"></i> Driver Wallet Recharge</a></li> -->

                                    <!-- <li><a href="<?php echo base_url(); ?>admin/view_driver?is_verified=1&is_active=1">Verified Driver</a></li>
							   <li><a href="<?php echo base_url(); ?>admin/view_driver?is_verified=0&is_active=1">Active Driver</a></li>
							   <li><a href="<?php echo base_url(); ?>admin/view_driver?is_active=0">Blocked Driver</a></li> -->
                                    <!-- <li><a href="<?php echo base_url(); ?>admin/driver_refferal_detail"><i class="fa-solid fa-retweet"></i> Add Driver Refferal </a></li>
                                <li><a href="<?php echo base_url(); ?>admin/driver_refferal_detail_eligible_list"><i class="fa-solid fa-person-rays"></i> Driver Refferal Eligible</a></li>
                                <li><a href="<?php echo base_url(); ?>admin/driver_refferal_detail_pending_list"><i class="mdi mdi-lan-pending"></i> Driver Refferal Pending</a></li> -->
                                <?php   }
                                if (in_array('3', $page_name)) { ?>
                                <?php   } ?>
                            </ul>
                        </li>

                        <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-bars-progress"></i><span class="hide-menu">Ride Management</span></a>

                            <?php if (in_array('15', $page_name) || in_array('57', $page_name)) { ?>
                                <ul aria-expanded="false" class="collapse">
                                    <?php if (in_array('15', $page_name)) {    ?>
                                        <li><a href="<?php echo base_url(); ?>admin/pointview"><i class="fa-solid fa-arrows-to-eye"></i>Ride Booking</a></li>
                                    <?php }
                                    if (in_array('57', $page_name)) { ?>
                                        <!-- <li><a  href="<?php echo base_url(); ?>admin/pointdriver"><i class="fa-solid fa-arrow-up-wide-short"></i> Schedule Booking</a></li> -->
                                    <?php } ?>
                                    <!-- <li><a  href="<?php echo base_url(); ?>admin/rental_booking"><i class="fa-solid fa-car-side"></i> Rental Booking</a></li>
                                <li><a  href="<?php echo base_url(); ?>admin/intercity_booking"><i class="fa-solid fa-building"></i> Intercity Booking</a></li> -->
                                </ul>
                            <?php }  ?>


                        </li>

                    <?php }
                            if (in_array('61', $page_name)) { ?>
                    <li> <a class="" href="<?php echo base_url(); ?>admin/admin_commission" aria-expanded="false"><i class="fa-solid fa-money-bill-trend-up"></i>
                            Admin Commission</a>
                    </li>
                    <?php }
                            if (in_array('33', $page_name)) { ?>
                    <li class="treeview">
                        <a href="#" class="has-arrow">
                            <i class="fa-solid fa-wallet"></i> <span>Referral Earned</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/view_all_refral_history/User">
                                    <i class="fa fa-user"></i> User Referral
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/view_all_refral_history/Driver">
                                    <i class="fa fa-car"></i> Driver Referral
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li><a href="<?php echo base_url(); ?>admin/payment_request"><i class="fa-solid fa-money-bill"></i> Payment Request</a></li>
                    <li class="d-none"> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-coins"></i><span class="hide-menu">Incentive Management</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo base_url(); ?>admin/incent_list"><i class="fa-solid fa-money-bills"></i> Incentive</a></li>
                            <li><a href="<?php echo base_url(); ?>admin/view_incetive_eligible"><i class="ti ti-new-window"></i>Eligible </a></li>
                            <li><a href="<?php echo base_url(); ?>admin/view_incetive_pending"><i class="mdi mdi-lan-pending"></i>Pending</a></li>
                        </ul>
                    </li>
                    <li class="d-none"> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-money-bill-transfer"></i><span class="hide-menu">joining Incentive Management</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo base_url(); ?>admin/joining_incentive"><i class="mdi mdi-source-commit"></i>joining Incentive</a></li>
                            <li><a href="<?php echo base_url(); ?>admin/view_incetive_eligible_joi"><i class="fa-solid fa-check-double"></i>Eligible </a></li>
                            <li><a href="<?php echo base_url(); ?>admin/view_incetive_pending_joi"><i class="fa-solid fa-square-pen"></i>Pending</a></li>
                        </ul>
                    </li>
                    <li class="d-none"> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-money-bill-wave"></i><span class="hide-menu">joining Incentive User</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo base_url(); ?>admin/joining_incentive_user"><i class="fa-solid fa-users-gear"></i> joining User</a></li>
                        </ul>
                    </li>
                    <?php }
                            if (in_array('61', $page_name)) { ?>
                    <li> <a class="" href="<?php echo base_url(); ?>admin/user_transaction_history" aria-expanded="false"><i class="fa-solid fa-clock-rotate-left"></i>
                            Transaction History</a>
                    </li>
                    <?php }
                            if (in_array('49', $page_name)) { ?>
                    <li><a href="<?php echo base_url(); ?>admin/support_message"><i class="fa-solid fa-message"></i>Chat Support</a></li>
                    <li><a href="<?php echo base_url(); ?>admin/sos_alerts"><i class="fas fa-life-ring"></i>SOS Alerts</a></li>
                    <li class=""> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-square-poll-horizontal"></i><span class="hide-menu">Notifications</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo base_url(); ?>admin/notification"><i class="fa-solid fa-bell"></i> Notification</a></li>
                        </ul>
                    </li>
                    <?php }
                            if (in_array('32', $page_name) || in_array('2', $page_name)) { ?>
                    <li class=""> <a class="has-arrow " href="#" aria-expanded="false"><i class="mdi mdi-chart-bubble"></i><span class="hide-menu">Promotion Management</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <?php if (in_array('32', $page_name)) {  ?>
                                <li><a href="<?php echo base_url(); ?>admin/promocode"><i class="fa-solid fa-square-plus"></i> Add Promo Code</a></li>
                            <?php }
                            if (in_array('2', $page_name)) {  ?>
                                <li><a href="<?php echo base_url(); ?>admin/view_promocode"><i class="fa-solid fa-list-ol"></i> List Promo Code</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                    <?php }
                            if (in_array('33', $page_name)) { ?>
                    <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-paste"></i><span class="hide-menu">Pages</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo base_url(); ?>admin/faq"><i class="fa-solid fa-arrow-down-up-across-line"></i> Faq</a></li>
                            <li><a href="<?php echo base_url(); ?>admin/cancel_reason"><i class="fa-solid fa-arrow-down-up-across-line"></i>Booking Cancel Reasons</a></li>
                            <li><a href="<?php echo base_url(); ?>admin/edit_rules?idp=1"><i class="fa-solid fa-pen-ruler"></i> Rules Regulatation</a></li>
                            <li><a href="<?php echo base_url(); ?>admin/edit_privacy_policy?idp=1"><i class="fa-solid fa-lock"></i> Privacy Policy</a></li>
                            <li><a href="<?php echo base_url(); ?>admin/terms_and_conditions?idp=1"><i class="fa-solid fa-lock"></i>Terms and Conditions</a></li>
                        </ul>
                    </li>
                    <?php }
                            if (in_array('67', $page_name) || in_array('66', $page_name)) { ?>
                    <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-car-side"></i><span class="hide-menu">Vehicle Management</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <?php if (in_array('66', $page_name)) { ?>
                                <li><a href="<?php echo base_url(); ?>admin/add_trip_type"><i class="mdi mdi-car"></i>Trip Type</a></li>
                                <li><a href="<?php echo base_url(); ?>admin/cab_model"><i class="mdi mdi-car"></i> Vehicle Type</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                    <li> <a class="has-arrow d-none " href="#" aria-expanded="false"><i class="fa-solid fa-money"></i><span class="hide-menu">Pricing Management</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <?php if (in_array('66', $page_name)) { ?>
                                <li><a href="<?php echo base_url(); ?>admin/pricing"><i class="fa-solid fa-money"></i> Manage Pricing</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                    <?php }
                            if (in_array('61', $page_name)) { ?>
                    <li> <a class="" href="<?php echo base_url(); ?>admin/review_rating" aria-expanded="false"><i class="fa-solid fa-star-half-stroke"></i>
                            Review Rating</a>
                    </li>
                    <li> <a href="<?php echo base_url(); ?>admin/city" aria-expanded="false"><i class="fa-solid fa-city"></i>
                            City</a>
                    </li>
                    <li><a href="<?php echo base_url(); ?>admin/add_settings"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
                    </li>
                    <?php }
                            if (in_array('28', $page_name) || in_array('27', $page_name) || in_array('29', $page_name) || in_array('30', $page_name)) { ?>
                        <!-- <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="mdi mdi-book-multiple"></i><span class="hide-menu">Taxi Details</span></a>
                            <ul aria-expanded="false" class="collapse">
								<?php if (in_array('28', $page_name)) { ?>
							   <li><a href="<?php echo base_url(); ?>admin/taxi_view"><i class="mdi mdi-access-point"></i> Point To Point Transfer</a></li>
							   <?php    }
                                if (in_array('29', $page_name)) {  ?>
							   <li><a href="<?php echo base_url(); ?>admin/taxi_hourly"><i class="mdi mdi-store-24-hour"></i> Hourly Transfer</a></li>
							   <?php    }
                                if (in_array('30', $page_name)) {  ?>
							   <li><a href="<?php echo base_url(); ?>admin/taxi_outstation"><i class="mdi mdi-transfer"></i> Outstation Transfer</a></li>
							   <?php   }
                                if (in_array('27', $page_name)) {  ?>
							   <li><a href="<?php echo base_url(); ?>admin/add_taxi">Add Taxi</a></li> -->
                    <?php   }   ?>
                    <!--</ul>
                        </li> -->
                <?php  }
                            if (in_array('31', $page_name) || in_array('3', $page_name)) {

                ?>

                <?php  }
                            if (in_array('9', $page_name) || in_array('1', $page_name)) {  ?>

                    <!-- <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa fa-user"></i><span class="hide-menu">User Management</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <?php if (in_array('9', $page_name)) {  ?>
								<li><a href="<?php echo base_url(); ?>admin/userlist"><i class="ti ti-user"></i> Manage User</a></li>
								<?php }
                                if (in_array('1', $page_name)) {  ?>
                                <li><a href="<?php echo base_url(); ?>admin/adduser"><i class="mdi mdi-autorenew"></i> Add User</a></li>

								<?php } ?>
                                <li><a href="<?php echo base_url(); ?>admin/user_refferal_detail"><i class="mdi mdi-details"></i> Users Refferal Detail</a></li>
                            </ul>
                        </li> -->
                <?php }
                            if (in_array('4', $page_name)) { ?>
                    <!-- <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="fa-solid fa-money-bill-1"></i><span class="hide-menu">Fare Management</span></a>
                                <ul aria-expanded="false" class="collapse">
                                    <li><a href="<?php echo base_url(); ?>admin/add_taxi"><i class="fa-solid fa-arrows-to-dot"></i> Point To Point</a></li>
                                    <li><a href="<?php echo base_url('admin/schedule'); ?>"><i class="fa-solid fa-clock"></i> Schedule</a></li>
                                    <li><a href="<?php echo base_url(); ?>admin/fair_hourly_based"><i class="fa-regular fa-clock"></i> Fare Setup Rentals(Hourly Based)</a></li>
                                    <li><a href="<?php echo base_url(); ?>admin/city_to_city"><i class="fa-solid fa-building-circle-check"></i> Inter City</a></li>
                                    <li><a href="<?php echo base_url(); ?>admin/sharing_type"><i class="fa-solid fa-share-from-square"></i> Share Trip charge</a></li>
                                 </ul>
                            </li> -->

                    <!--    <li><a href="<?php echo base_url(); ?>admin/edit_rules?idp=1"><i class="fa fa-wrench"></i><span>Rules  Regulatation</span></a></li> -->

                <?php  }
                            if (in_array('26', $page_name)) { ?>

                    <!-- <li>
							<a href="<?php echo base_url(); ?>admin/role_management"><i class="fa fa-user"></i><span>Role Management</span></a>
						 </li> 
                          -->
                <?php }
                            if (in_array('62', $page_name)) {  ?>
                    <!-- <li> <a class="" href="<?php echo base_url(); ?>admin/callback_list" aria-expanded="false"><i class="fa fa-google-wallet"></i>
							<span>Callback</span></a>
                         </li>						  -->
                <?php  } ?>


                <!-- <li> <a class="has-arrow " href="#" aria-expanded="false"><i class="mdi mdi-brush"></i><span class="hide-menu">Support Message</span></a>
                            <ul aria-expanded="false" class="collapse">
                               <li><a href="<?php echo base_url(); ?>admin/support_message"><i class="ti ti-support"></i> List Support Message</a></li>
                             
                            </ul>
                        </li> -->
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <style type="text/css">
            .taxicount {
                background: #ffffff;
                color: #f33f22;
                width: 20px !important;
                height: 20px !important;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                position: absolute;
                right: 6px;
                top: 6px;
                border: 1px solid #f33f22;
            }

            .sidebar-nav ul li ul li a {
                padding: 7px 20px 7px 5px;
                width: 100%;
                word-break: break-word;
            }

            li.viewstyle {
                position: relative;
            }

            .notification {
                background-color: #555;
                color: white;
                text-decoration: none;
                padding: 15px 26px;
                position: relative;
                display: inline-block;
                border-radius: 2px;
            }

            .notification:hover {
                background: red;
            }

            .notification .badge {
                position: absolute;
                top: -9px;
                right: 4px;
                padding: 5px 10px;
                border-radius: 50%;
                background: red;
                color: white;
                z-index: 999999;
                width: 25px;
                height: 25px;
                line-height: 20px;
            }
        </style>
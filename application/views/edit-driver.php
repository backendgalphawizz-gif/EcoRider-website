<?php include "includes/admin_header.php";  ?>


<style>
    .img-responsive {
        width: 51% !important;
        height: 122px !important;
        display: inline-block;
    }

    .ed_dr input[type="file"] {
        margin-bottom: 10px;
    }
</style>

<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Edit Driver Details</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">DM</li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </div>
        <div class="">
            <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
        </div>
    </div>
    <div class="container-fluid ed_dr">
        <div class="row">
            <div class="box-header with-border">
                <h3 class="box-title"></h3>
                <div class="taxi"></div>
            </div>

            <?php if ($this->session->flashdata('message_name')) { ?>
                <div class="alert alert-danger" id="selector">
                    <strong>Danger!</strong><?= $this->session->flashdata('message_name');
                                            ?>
                </div>
            <?php } ?>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <?php $id = $_GET['iddriver'];
                        $query = $this->db->query("SELECT * FROM  driver_details WHERE  id ='$id'");

                        $row = $query->row('driver_details'); ?>
                        <form role="form" method="post" action="<?php echo base_url(); ?>admin/update_driver" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-4">

                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input id="user_name" name="user_name" type="text" class="form-control regcom " value="<?php echo $row->user_name; ?>" required maxlength="40">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="icon-phone"></i></span>
                                            </div>
                                            <input type="text" class="form-control regcom samples" name="phone" maxlength="10" pattern="\d{10}" value="<?php echo $row->phone; ?>" onkeypress='return event.charCode >= 48 && event.charCode <= 57' title="Please enter exactly 10 digits" require />
                                        </div>
                                        <label id="phone-error" class="error" for="phone"></label>
                                        <!-- /.input group -->
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control " name="email" id="email" value="<?php echo $row->email; ?>" required maxlength="40">
                                    </div>
                                </div>


                                <?php

                                $type = $row->car_type;


                                if ($type !== 1) {
                                    $hideen = 'hidden';
                                } else {
                                    $hidden = '';
                                }

                                ?>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Date of Birth</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control " value="<?php echo $row->dob; ?>" placeholder="mm/dd/yyyy" data-date="" data-date-format="DD/MM/YYYY" name="dob" id="datepicker" required onclick="test1(this);">
                                            <div class="input-group-append">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group d-none">
                                        <label>Driver Wallet</label>
                                        <input id="wallet_amount" name="wallet_amount" type="text" class="form-control regcom " value="<?php echo $row->wallet_amount; ?>">
                                    </div>


                                </div>
                                <div class="col-md-4">

                                    <div class="form-group">
                                        <h5>Gender<span class="text-danger">*</span></h5>
                                        <div class="d-flex">
                                            <fieldset class="controls">
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="male" name="gender" id="styled_radio1" class="custom-control-input" value="male" <?php echo (strtolower($row->gender) == 'male') ? 'checked' : ''; ?>><span class="custom-control-label">Male</span> </label>
                                            </fieldset>
                                            <fieldset>
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="female" name="gender" id="styled_radio2" class="custom-control-input" value="female" <?php echo (strtolower($row->gender) == 'female') ?  'checked' : ''; ?>><span class="custom-control-label">Female</span> </label>
                                            </fieldset>
                                            <fieldset>
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="Other" name="gender" id="styled_radio2" class="custom-control-input" value="other" <?php echo (strtolower($row->gender) == 'other') ?  'checked' : ''; ?>><span class="custom-control-label">Other</span> </label>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Number</label>
                                        <span style="color: red;">*</span>

                                        <input type="text" oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 16);" class="form-control regcom" value="<?php echo $row->license_no; ?>" name="license_no" data-date="" minlength="16" maxlength="16" required min="1">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Expire</label>
                                        <span style="color: red;">*</span>
                                        <input type="date" class="form-control regcom" value="<?php echo $row->driving_expire; ?>" name="driving_expire" id="datepicker"
                                            min="<?= date('Y-m-d') ?>" required onclick="test1(this);">
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Driving Experience</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" class="form-control regcom" value="<?php echo $row->driving_exp; ?>" name="driving_exp" value="" required maxlength="2" pattern="\d{1,2}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2);" title="Please enter 1 or 2 digits">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Driver Consume Alcohol</label> <span style="color: red;">*</span><br>
                                        <div class="d-flex">

                                            <fieldset class="controls">
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="yes" name="driver_console_alcohal"
                                                        class="custom-control-input"
                                                        <?php echo (strtolower($row->driver_console_alcohal) == 'yes') ? 'checked' : ''; ?>>
                                                    <span class="custom-control-label">Yes</span>
                                                </label>
                                            </fieldset>

                                            <fieldset class="controls">
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="no" name="driver_console_alcohal"
                                                        class="custom-control-input"
                                                        <?php echo (strtolower($row->driver_console_alcohal) == 'no') ? 'checked' : ''; ?>>
                                                    <span class="custom-control-label">No</span>
                                                </label>
                                            </fieldset>

                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" class="form-control regcom" value="<?php echo $row->address; ?>" name="address" data-date="" maxlength="140" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Region</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" class="form-control regcom" value="<?php echo $row->region; ?>" name="region" data-date="" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>State</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" class="form-control regcom" value="<?php echo $row->state; ?>" name="state" data-date="" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>City</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" class="form-control regcom" value="<?php echo $row->city; ?>" name="city" data-date="" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Pincode</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" class="form-control regcom" value="<?php echo $row->pin_code; ?>" name="pin_code" data-date="" maxlength="6" pattern="\d{6}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);" title="Please enter exactly 6 digits" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact 1</label>
                                        <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" class="form-control regcom" value="<?php echo $row->emergency_contact1; ?>" name="emergency_contact1" data-date="" maxlength="40">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact 2</label>
                                        <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" class="form-control regcom" value="<?php echo $row->emergency_contact2; ?>" name="emergency_contact2" data-date="" maxlength="40" >
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact Email 1</label>
                                        <input type="email"  class="form-control regcom" value="<?php echo $row->emergency_contact1_email; ?>" name="emergency_contact1_email" data-date="" maxlength="40" >
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact Email 2</label>
                                        <input type="email" class="form-control regcom" value="<?php echo $row->emergency_contact2_email; ?>" name="emergency_contact2_email" data-date="" maxlength="40" >
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Bank Name </label>
                                        <input class="form-control regcom" name="bank_name" id="bank_name" value="<?php echo $row->bank_name; ?>" required>
                                        <input class="form-control regcom" name="id" id="id" value="<?php echo $row->id; ?>" type="hidden">
                                        <input type="hidden" class="form-control regcom" name="profile_status" value="1" id="profile_status" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Account Number</label>
                                        <input class="form-control regcom" name="account_number" id="account_number" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 18);" value="<?php echo $row->account_number; ?>" required>
                                        <input class="form-control regcom" name="id" id="id" value="<?php echo $row->id; ?>" type="hidden">
                                        <input type="hidden" class="form-control regcom" name="profile_status" value="1" id="profile_status" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>IFSC Code</label>
                                        <input class="form-control regcom" oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 11);" name="ifsc_code" id="carno" value="<?php echo $row->ifsc_code; ?>" required>
                                        <input class="form-control regcom" name="id" id="id" value="<?php echo $row->id; ?>" type="hidden">
                                        <input type="hidden" class="form-control regcom" name="profile_status" value="1" id="profile_status" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Upi id</label>
                                        <input class="form-control regcom" name="upi_id" id="upi_id" value="<?php echo $row->upi_id; ?>">

                                    </div>
                                </div>

                                <div class="col-md-4">

                                    <div class="form-group ">
                                        <label>Is Verified</label>
                                        <select id="is_verified" class="form-control select2" style="width: 100%;" name="is_verified" required>
                                            <option value="1" <?php if ($row->is_verified == 1) echo "selected"; ?>>Yes</option>
                                            <option value="0" <?php if ($row->is_verified == 0) echo "selected"; ?>>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group ">
                                        <label>Is Active</label>
                                        <select id="is_active" class="form-control select2" style="width: 100%;" name="is_active" required>
                                            <option value="1" <?php if ($row->is_active == 1) echo "selected"; ?>>Yes</option>
                                            <option value="0" <?php if ($row->is_active == 0) echo "selected"; ?>>No</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group ">
                                        <label>Upload Addhar Card Frant</label>
                                        <input type="file" id="aadhar_card" class="form-control regcom" name="aadhar_card_f" id="carno" value="<?php echo $row->aadhar_card_f; ?>">

                                        <?php
                                        $logo = $row->aadhar_card_f;
                                        if ($logo) {
                                        ?>
                                            <div class="pancard_img">
                                                <img data-enlargable class="" src="<?php echo base_url(); ?>/upload/customer_profiles/<?php echo $row->aadhar_card_f; ?>">
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-4">



                                    <div class="form-group ">
                                        <label>Upload Addhar Card Back</label>
                                        <input type="file" id="vehicle_image" class="form-control regcom" name="aadhar_card_b" value="<?php echo $row->aadhar_card_b; ?>">

                                        <?php
                                        $logo = $row->aadhar_card_b;
                                        if ($logo) {
                                        ?>
                                            <div class="pancard_img">
                                                <img data-enlargable class="" src="<?php echo base_url(); ?>/upload/customer_profiles/<?php echo $row->aadhar_card_b; ?>">
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Upload Driving License (Front)</label>
                                        <input type="file" id="driving_license" class="form-control regcom" name="driving_license" value="<?php echo $row->driving_licence_photo; ?>">
                                        <?php
                                        $logo = $row->driving_licence_photo;
                                        if ($logo) {
                                        ?>
                                            <div class="pancard_img">
                                                <img data-enlargable class="" src="<?php echo base_url(); ?>/upload/customer_profiles/<?php echo $row->driving_licence_photo; ?>">
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-4 d-none">
                                    <div class="form-group">
                                        <label>Upload Driving License (Back) </label>
                                        <input type="file" id="driving_licence_photo_back" class="form-control regcom" name="driving_licence_photo_back" value="<?php echo $row->driving_licence_photo_back; ?>">
                                        <?php
                                        $driving_licence_photo_back = $row->driving_licence_photo_back;
                                        if ($driving_licence_photo_back) {
                                        ?>
                                            <div class="pancard_img">
                                                <img data-enlargable class="" src="<?php echo base_url(); ?>/upload/customer_profiles/<?php echo $row->driving_licence_photo_back; ?>">
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="col-md-4">

                                    <div class="form-group">
                                        <label>Upload Profile Image</label>
                                        <input type="file" id="user_image" class="form-control regcom" name="user_image" id="carno">

                                        <?php
                                        $logo = $row->user_image;
                                        if ($logo) {
                                        ?>
                                            <div class="pancard_img">
                                                <img data-enlargable class="" src="<?php echo base_url(); ?>/upload/customer_profiles/<?php echo $row->user_image; ?>">
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>


                                </div>
                                <div class="col-md-4">

                                    <div class="form-group">
                                        <label>Upload Police Verification Document</label>
                                        <input type="file" id="police_verification_document" class="form-control regcom" name="police_verification_document" id="carno">

                                        <?php
                                        $police_verification_document = $row->police_verification_document;
                                        if ($police_verification_document) {
                                        ?>
                                            <div class="pancard_img">
                                                <img data-enlargable class="" src="<?php echo base_url(); ?>/upload/customer_profiles/<?php echo $row->police_verification_document; ?>">
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>


                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Update" name="Save" id="taxiadd">
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
    <script type="text/javascript">
        $("#taxi_reg").validate({
            rules: {
                name: "required",
                user_name: "required",
                password: "required",
                address: "required",
                phone: {
                    required: true,
                    minlength: 10,
                },
                email: "required",
                license_no: "required",
                car_type: "required",

            },
            submitHandler: function(form) {
                var name = $('#name').val();
                user = $('#user_name').val();
                password = $('#password').val();

                address = $('#address').val();
                phone = $('#phone').val();
                license = $('#license').val();
                cartype = $('#cartype').val();
                carno = $('#carno').val();
                var pattern = /^\d{10}$/;
                // only validate going forward. If current group is invalid, do not go further
                // .parsley().validate() returns validation result AND show errors


                if (!name) {

                    $("#name").addClass('error-admin');
                    $("#name").focus();
                    return false;
                }
                if (!user) {
                    $("#user_name").addClass('error-admin');
                    $("#user_name").focus();
                    return false;
                }
                if (!password) {
                    $("#password").addClass('error-admin');
                    $("#password").focus();
                    return false;
                }

                if (!address) {

                    $("#address").addClass('error-admin');
                    $("#address").focus();
                    return false;
                }
                if (!pattern.test(phone)) {

                    $("#phone").addClass('error-admin');
                    $("#phone").focus();
                    return false;
                }

                if (!license) {

                    $("#license").addClass('error-admin');
                    $("#license").focus();
                    return false;
                }

                if (!cartype) {

                    $("#cartype").addClass('error-admin');
                    $("#cartype").focus();
                    return false;
                }

                if (!carno) {

                    $("#carno").addClass('error-admin');
                    $("#carno").focus();
                    return false;
                }
                var value = $("#taxi_reg").serialize();
                $.ajax({
                    url: '<?php echo base_url(); ?>admin/update_driver',
                    type: 'post',
                    data: value,
                    success: function(res) {
                        $(".taxi").show();
                        console.log(res);
                        if (res == 0) {
                            $(".taxi").html('<p class="error">Error</p>');
                            setTimeout(function() {
                                $(".taxi").hide();
                            }, 3000);
                        } else {
                            $(".taxi").html('<p class="success">Driver Details Saved Successfully</p>');
                            setTimeout(function() {
                                $(".taxi").hide();
                            }, 1500);
                            location.reload();
                        }
                    }
                });
                return false;

            }
        });
        $(document).ready(function() {
            $(".regcom").on("keydown", function(e) {
                return e.which !== 32;
            });

            $('.regcom').keyup(function() {
                var yourInput = $(this).val();
                re = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
                var isSplChar = re.test(yourInput);
                if (isSplChar) {
                    var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
                    $(this).val(no_spl_char);
                }
            });
            $('#intialkm2').on('change', function() {
                var a = $(this).val();
                $('.intrate').html('Intial ' + a + ' Km Rate');
            });
            $('.regcom').on('change', function() {
                var a = $(this).val();
                if (a != '') {
                    $(this).removeClass('error-admin');
                } else {
                    $(this).addClass('error-admin');
                }
            });
            $('#phone').bind('keypress', function(e) {
                return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
            });
            $('#license').bind('keypress', function(e) {
                return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#cartype").on('change', function() {


                var level = $(this).val();
                if (level) {
                    $.ajax({
                        type: 'GET',
                        url: '<?php echo base_url(); ?>admin/getCategory/' + level,
                        success: function(data) {


                            var obj = JSON.parse(data);
                            if (obj.length > 0) {
                                $("#selectmodel option").remove();
                                $('#selectmodel').append("<option value='' >Select Model</option>");
                                for (var i = 0; i < obj.length; i++) {
                                    $('#selectmodel').append("<option value='" + obj[i].id + "' >" + obj[i].car_model + "</option>");
                                }
                            } else {
                                $("#selectmodel option").remove()
                                $('#selectmodel').append("<option value=''>Not available</option>");
                            }
                        }
                    });
                }
            });

        });

        window.test = function(e) {

            if (e.value === '1') {
                var element1 = document.getElementById("vehicle_info");
                element1.classList.add("d-none");
            } else if (e.value === '2') {
                var element1 = document.getElementById("vehicle_info");
                element1.classList.remove("d-none");
            }
        }


        window.test1 = function(e) {


            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();

            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '/' + month + '/' + day;
            $('#datepicker').attr('max', maxDate);
        }
    </script>
    <?php include "includes/admin-footer.php";  ?>
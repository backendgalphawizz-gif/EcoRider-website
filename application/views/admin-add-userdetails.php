<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Add User Details</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">UM</li>
                <li class="breadcrumb-item active">Add New</li>
            </ol>
        </div>
        <div class="">
            <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">



            <?php if ($this->session->flashdata('message_name')) { ?>
                <div class="alert alert-success col-md-12">
                    <center> <?= $this->session->flashdata('message_name') ?> </center>
                </div>
            <?php } ?>
            <?php if ($this->session->flashdata('message_name1')) { ?>
                <div class="alert alert-danger col-md-12">
                    <center> <?= $this->session->flashdata('message_name1') ?> </center>
                </div>
            <?php } ?>
            <div class="box-header with-border">
                <h3 class="box-title"></h3>
                <div class="adminuser1"></div>
            </div><!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">


                        <?php

                        $query = $this->db->query("SELECT * FROM  userdetails");
                        $row = $query->row('userdetails');
                        ?>


                        <form role="form" method="post" id="" action="<?php echo base_url(); ?>index.php/admin/insertuser" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Full Name</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" id="signup-username" name="username" class="form-control  sample" data-parsley-minlength="6" data-parsley-maxlength="15" placeholder="Full Name" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Email Id</label>
                                        <span style="color: red;"></span>
                                        <input type="email" name="email" class="form-control regcom " id="signup-email" placeholder="Email">
                                    </div>

                                    <div class="form-group">
                                        <label>Mobile Number</label>
                                        <span style="color: red;">*</span>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="icon-phone"></i></span>
                                            </div>
                                            <input type="text" class="form-control regcom samples" name="mobile" maxlength="10" pattern="\d{10}" placeholder="Enter Mobile Number" onkeypress='return event.charCode >= 48 && event.charCode <= 57' title="Please enter exactly 10 digits" required />
                                        </div>
                                        <!-- <label id="signup-mobile-error" class="error" for="signup-mobile"></label> -->
                                    </div>



                                    <div class="form-group">
                                        <label>City</label>
                                        <span style="color: red;">*</span>
                                        <select class="form-control select2" style="width: 100%;" name="city_id" required>
                                            <option value="">Select City</option>
                                            <?php if (isset($cities) && !empty($cities)): ?>
                                                <?php foreach ($cities as $city): ?>
                                                    <option value="<?php echo $city['id']; ?>">
                                                        <?php echo htmlspecialchars($city['name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <option value="">No Cities Available</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>


                                    <!-- <div class="form-group d-none">
                                        <label for="exampleInputEmail1">Password</label>
                                        <span style="color: red;">*</span>
                                        <input type="password" name="password" class="form-control regcom " data-parsley-minlength="6" data-parsley-minlength="6" data-parsley-maxlength="15" required="" id="txtPassword" placeholder="Password">
                                    </div> -->

                                    <!-- <div class="col-md-6"> -->


                                    <!-- </div> -->

                                    <!-- <div class="col-md-6"> -->

                                    <!-- <div class="form-group">
                                        <label>Address</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control " placeholder="Full Address" name="address">
                                            <div class="input-group-append">

                                            </div>
                                        </div>
                                    </div> -->

                                    <div class="form-group d-none">
                                        <label>Driving License Number</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control " placeholder="license_number" name="license_number">
                                            <div class="input-group-append">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group d-none">
                                        <label for="image">Driving License Front Image</label>
                                        <input type="file" class="form-control" name="license_front_image">
                                    </div>

                                    <!-- </div> -->

                                    <!-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Vehicle info</label>
                                            <span style="color: red;">*</span>
                                            <select id="cartype" class="form-control select2" style="width: 100%;" name="car_type" required onchange="test(this);">
                                                <option value="">Select Type</option>
                                                <option value="1">Bike</option>
                                                <option value="2">Car</option>
                                            </select>


                                        </div>
                                    </div>



                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group" id="vehicle_info">
                                                <label>Vehicle Model</label>
                                                <span style="color: red;">*</span>
                                                <select class="text-input form-control" name="car_model" id="selectmodel">
                                                    <option disabled="">Select Subcategory</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Vehicle No</label>
                                                <span style="color: red;">*</span>
                                                <input class="form-control regcom" name="car_no" id="carno" required>
                                            </div>
                                        </div>

                                    </div> -->



                                    <!-- /.form group -->
                                    <div class="form-group">
                                        <label>User Status</label>
                                        <!-- <span style="color: red;">*</span> -->
                                        <select id="" class="form-control select2" style="width: 100%;" name="is_active" required>
                                            <option value="0">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>


                                    </div>

                                </div>
                                <!-- /.box-header -->
                                <!-- form start -->
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label>Date of Birth</label>
                                        <span style="color: red;">*</span>
                                        <div class="input-group">
                                            <input type="date" class="form-control " placeholder="mm/dd/yyyy" name="dob" id="datepicker" onclick="test1(this);" required>
                                            <div class="input-group-append">

                                            </div>
                                        </div>
                                    </div>


                                    <!-- /.form group -->
                                    <!--   <div class="form-group">
										 <label>Anniversary Date</label>
									   <div class="input-group">
                                                <input type="date" class="form-control " placeholder="mm/dd/yyyy" name="anniversary_date"  id="result">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="icon-calender"></i></span>
                                                </div>
                                            </div>
									  </div> -->

                                    <!-- /.form group -->

                                    <div class="form-group">
                                        <h5>Gender<span class="text-danger">*</span></h5>
                                        <div class="d-flex">
                                            <fieldset class="controls">
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="Male" name="gender" id="styled_radio1" class="custom-control-input" checked><span class="custom-control-label">Male</span> </label>
                                            </fieldset>
                                            <fieldset>
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="Female" name="gender" id="styled_radio2" class="custom-control-input"><span class="custom-control-label">Female</span> </label>
                                            </fieldset>
                                            <fieldset>
                                                <label class="custom-control custom-radio">
                                                    <input type="radio" value="Other" name="gender" id="styled_radio2" class="custom-control-input"><span class="custom-control-label">Other</span> </label>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <!-- profile image -->
                                    <div class="form-group">
                                        <label for="image">Profile Image</label>
                                        <input type="file" class="form-control" name="user_image">
                                    </div>

                                    <!-- <div class="form-group d-none">
                                        <label for="exampleInputEmail1">Confirm Password</label>
                                        <span style="color: red;">*</span>
                                        <input type="password" name="password" class="form-control regcom " data-parsley-minlength="6" data-parsley-minlength="6" data-parsley-maxlength="15" required="" id="txtConfirmPassword" placeholder="Confirm Password">
                                        <input type="password" name="assword" id="confirm_password"  onkeyup='check();' />
                                    </div> -->

                                    <!-- <h6 id="demo" class="d-none">Password Not Match</h6> -->


                                    <!-- <div class="form-group">
                                        <label>Rc Number</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control " placeholder="RC Number" name="rc_number">
                                            <div class="input-group-append">

                                            </div>
                                        </div>
                                    </div> -->




                                    <div class="form-group d-none">
                                        <label for="image">Driving License Back Image</label>
                                        <input type="file" class="form-control" name="license_back_image">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd2" onclick="return Validate()"> Save </button>
                                        <button type="reset" class="btn btn-primary">Reset</button>
                                    </div>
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
        $("#signupForm").validate({
            rules: {
                firstname: "required",
                lastname: "required",
                username: {
                    required: true,
                    minlength: 2
                },
                password: {
                    required: true,
                    minlength: 5
                },
                // email: {
                //     required: true,
                //     email: true
                // },
                mobile: {
                    required: true,
                    minlength: 10
                }
            },
            submitHandler: function(form) {
                var value = $("#signupForm").serialize();
                console.log(value);
                $.ajax({
                    url: '<?php echo base_url(); ?>index.php/admin/insertuser',
                    method: 'post',
                    data: value,
                    success: function(res) {
                        $(".adminuser1").show();
                        console.log(res);
                        if (res == 3) {
                            $(".adminuser1").html('<p class="error">User Already Exist!!!</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 3000);
                        } else if (res == 0) {
                            $(".adminuser1").html('<p class="error">Sorry Error Occured!!!</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 3000);
                        } else if (res == 4) {
                            $(".adminuser1").html('<p class="error">Email Already Exist!!!</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 3000);
                        } else {

                            $(".adminuser1").html('<p class="success">User Registered Successfully</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 1500);
                            $('#signupForm')[0].reset();
                            window.location.href = "<?php echo base_url(); ?>admin/userlist";
                        }
                    }
                });
                return false;
            }
        });
        $(".regcom").on("keydown", function(e) {
            return e.which !== 32;
        });

        $('.sample').keyup(function() {
            var yourInput = $(this).val();
            re = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
            var isSplChar = re.test(yourInput);
            if (isSplChar) {
                var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
                $(this).val(no_spl_char);
            }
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

            var maxDate = year + '-' + month + '-' + day;
            $('#datepicker').attr('max', maxDate);
        }
    </script>

    <script type="text/javascript">
        function Validate() {
            var password = document.getElementById("txtPassword").value;
            var confirmPassword = document.getElementById("txtConfirmPassword").value;
            if (password != confirmPassword) {
                var element1 = document.getElementById("demo");
                element1.classList.remove("d-none");
                document.getElementById("demo").style.color = "red";
                return false;
            }
            return true;
        }
    </script>

    <!-- password check -->

    <script>
        function matchPassword() {
            var password = document.getElementById("password");
            var password1 = document.getElementById("password1");
            if (password != password1) {

            }
        }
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

            var maxDate = year + '-' + month + '-' + day;
            $('#datepicker').attr('max', maxDate);
        }
    </script>

    <?php include "includes/admin-footer.php";  ?>
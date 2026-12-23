<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
  
  <div class="row page-titles">
    <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor">Driver Details</h3>
    </div>
    <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
        <li class="breadcrumb-item">Driver Details</li>
        <li class="breadcrumb-item active">View</li>
      </ol>
    </div>

  </div>
  <style>
    .myImg {
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    .myImg:hover {
      opacity: 0.7;
    }

   
    .modal-content {
      margin: auto;
      display: block;
    }

    .modal-content,
    #caption {
      -webkit-animation-name: zoom;
      -webkit-animation-duration: 0.6s;
      animation-name: zoom;
      animation-duration: 0.6s;
    }

    @-webkit-keyframes zoom {
      from {
        -webkit-transform: scale(0)
      }

      to {
        -webkit-transform: scale(1)
      }
    }

    @keyframes zoom {
      from {
        transform: scale(0)
      }

      to {
        transform: scale(1)
      }
    }

    .viewmode img {
      height: 150px;
      width: 150px !important;
    }

    .card-body .viewmode .card {
      width: 100% !important;
    }

   
    @media only screen and (max-width: 700px) {
      .modal-content {
        width: 100%;
      }
    }
  </style>
 
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <?php
                    $id = $this->input->get('iddriver', true);

                    $this->db->where('driver_id', $id);
                    $rows = $this->db->get('driver_document')->result_array();

                    $this->db->select('*');
                    $this->db->from('driver_details');
                    $this->db->join('car_model', 'car_model.id = driver_details.car_model', 'left');
                    $this->db->where('driver_details.id', $id);
                    $query = $this->db->get();
                    $driver_details = $query->row();
                    ?>

                    <div class="row viewmode">
                        <div class="col-md-12">
                            <div class="card" style="border: 1px solid #ddd;">
                                <div class="card-header">
                                    <h4>Driver Information</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Personal Information -->
                                        <div class="col-md-6">
                                            <h5>Personal Information</h5>
                                            <table class="table table-bordered table-striped">
                                                <tbody>
                                                    <tr>
                                                        <td><strong><i class="fa fa-user"></i> Full Name</strong></td>
                                                        <td><?php echo $driver_details->user_name; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong><i class="fa fa-phone"></i> Phone Number</strong></td>
                                                        <td><?php echo $driver_details->phone; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong><i class="fa fa-envelope"></i> Email Address</strong></td>
                                                        <td><?php echo $driver_details->email; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong><i class="fa fa-birthday-cake"></i> Date of Birth</strong></td>
                                                       <td><?php echo date("d/m/Y", strtotime($driver_details->dob)); ?></td>

                                                    </tr>
                                                    <tr>
                                                        <td><strong><i class="fa fa-male"></i> Gender</strong></td>
                                                        <td><?php echo $driver_details->gender; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong><i class="fa fa-wallet"></i> Driver Wallet</strong></td>
                                                        <td><?php echo $driver_details->wallet_amount; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Driver Credentials -->
                                        <div class="col-md-6">
                                            <h5>Driver Credentials</h5>
                                            <table class="table table-bordered table-striped">
                                                <tbody>
                                                    <tr>
                                                        <td><strong>License Number</strong></td>
                                                        <td><?php echo $driver_details->license_no; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>License Expire</strong></td>
                                                        <td><?php echo date("d/m/Y", strtotime($driver_details->driving_expire)); ?></td>

                                                    </tr>
                                                    <tr>
                                                        <td><strong>Driving Experience</strong></td>
                                                        <td><?php echo $driver_details->driving_exp; ?> years</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Alcohol Consumption</strong></td>
                                                        <td><?php echo $driver_details->driver_console_alcohal; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Is Verified</strong></td>
                                                        <td><?php echo ($driver_details->is_verified == 1) ? 'Yes' : 'No'; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Is Active</strong></td>
                                                        <td><?php echo ($driver_details->is_active == 1) ? 'Yes' : 'No'; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Address Information -->
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <h5>Address Information</h5>
                                            <table class="table table-bordered table-striped">
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Address</strong></td>
                                                        <td><?php echo $driver_details->address; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Region</strong></td>
                                                        <td><?php echo $driver_details->region; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>State</strong></td>
                                                        <td><?php echo $driver_details->state; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>City</strong></td>
                                                        <td><?php echo $driver_details->city; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Pincode</strong></td>
                                                        <td><?php echo $driver_details->pin_code; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Emergency Contacts -->
                                    <div class="row mt-4">
                                        <div class="col-md-6">
                                            <h5>Emergency Contact 1</h5>
                                            <table class="table table-bordered table-striped">
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Contact Number</strong></td>
                                                        <td><?php echo $driver_details->emergency_contact1; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Email</strong></td>
                                                        <td><?php echo $driver_details->emergency_contact1_email; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <h5>Emergency Contact 2</h5>
                                            <table class="table table-bordered table-striped">
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Contact Number</strong></td>
                                                        <td><?php echo $driver_details->emergency_contact2; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Email</strong></td>
                                                        <td><?php echo $driver_details->emergency_contact2_email; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Banking Information -->
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <h5>Banking Information</h5>
                                            <table class="table table-bordered table-striped">
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Bank Name</strong></td>
                                                        <td><?php echo $driver_details->bank_name; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Account Number</strong></td>
                                                        <td><?php echo $driver_details->account_number; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>IFSC Code</strong></td>
                                                        <td><?php echo $driver_details->ifsc_code; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>UPI ID</strong></td>
                                                        <td><?php echo $driver_details->upi_id; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Documents -->
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <h5>Documents</h5>
                                            <div class="row">
                                                <div class="col-md-3 text-center">
                                                    <strong>Aadhaar Card Front</strong><br>
                                                    <?php
                                                    $aadhaar_front = (isset($driver_details->aadhar_card_f) && !empty($driver_details->aadhar_card_f) && file_exists(FCPATH . 'upload/customer_profiles/' . $driver_details->aadhar_card_f))
                                                        ? base_url('upload/customer_profiles/' . $driver_details->aadhar_card_f)
                                                        : base_url('upload/customer_profiles/images.jpg');
                                                    ?>
                                                    <img data-enlargable src="<?php echo $aadhaar_front; ?>" alt="Aadhaar Front" width="150" class="mt-2">
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <strong>Aadhaar Card Back</strong><br>
                                                    <?php
                                                    $aadhaar_back = (isset($driver_details->aadhar_card_b) && !empty($driver_details->aadhar_card_b) && file_exists(FCPATH . 'upload/customer_profiles/' . $driver_details->aadhar_card_b))
                                                        ? base_url('upload/customer_profiles/' . $driver_details->aadhar_card_b)
                                                        : base_url('upload/customer_profiles/images.jpg');
                                                    ?>
                                                    <img data-enlargable src="<?php echo $aadhaar_back; ?>" alt="Aadhaar Back" width="150" class="mt-2">
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <strong>Profile Image</strong><br>
                                                    <img data-enlargable
                                                        src="<?php echo !empty($driver_details->user_image) && file_exists(FCPATH . 'upload/customer_profiles/' . $driver_details->user_image)
                                                                ? base_url('upload/customer_profiles/' . $driver_details->user_image)
                                                                : base_url('upload/customer_profiles/images.jpg'); ?>"
                                                        alt="Profile Image"
                                                        width="150" class="mt-2">
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <strong>Police Verification</strong><br>
                                                    <img data-enlargable
                                                        src="<?php echo !empty($driver_details->police_verification_document) && file_exists(FCPATH . 'upload/customer_profiles/' . $driver_details->police_verification_document)
                                                                ? base_url('upload/customer_profiles/' . $driver_details->police_verification_document)
                                                                : base_url('upload/customer_profiles/images.jpg'); ?>"
                                                        alt="Police Verification"
                                                        width="150" class="mt-2">
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-md-3 text-center">
                                                    <strong>Driving License Front</strong><br>
                                                    <img data-enlargable
                                                        src="<?php echo !empty($driver_details->driving_licence_photo) && file_exists(FCPATH . 'upload/customer_profiles/' . $driver_details->driving_licence_photo)
                                                                ? base_url('upload/customer_profiles/' . $driver_details->driving_licence_photo)
                                                                : base_url('upload/customer_profiles/images.jpg'); ?>"
                                                        alt="Licence Front"
                                                        width="150" class="mt-2">
                                                </div>
                                                <div class="col-md-3 text-center d-none">
                                                    <strong>Driving License Back</strong><br>
                                                    <img data-enlargable
                                                        src="<?php echo !empty($driver_details->driving_licence_photo_back) && file_exists(FCPATH . 'upload/customer_profiles/' . $driver_details->driving_licence_photo_back)
                                                                ? base_url('upload/customer_profiles/' . $driver_details->driving_licence_photo_back)
                                                                : base_url('upload/customer_profiles/images.jpg'); ?>"
                                                        alt="Licence Back"
                                                        width="150" class="mt-2">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




  <div class="modal fade" id="driverVerifyDoc" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle"></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" name="rejected_form" id="rejected_form">
          <div class="modal-body">
            <div class="update"></div>
            <div class="form-group">
              <label>Rejecttion Reason</label>
              <input type="hidden" id="driver_id" name="driver_id" value="0">
              <input type="hidden" id="driver_document_id" name="driver_document_id" value="0">
              <input type="hidden" id="is_verified" name="is_verified" value="2">
              <textarea name="rejected_reason" id="rejected_reason" class="form-control"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <input type="submit" class="btn btn-primary" name="Save" value="Save">
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="    background: transparent;">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <img data-enlargable class="modal-content2" id="img01">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>

      </div>
    </div>
  </div>
  <script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
  <script>
    $(document).on('click', '.myImg', function() {
     
      var img = $(this);
      var modalImg = document.getElementById("img01");
      modalImg.src = this.src;
      $("#myModal").modal('show');
    });
  </script>
  <script type="text/javascript">
    $(document).on('click', '.unverified', function() {
      var driver_document_id = $(this).attr('driver_document_id');
      var driver_id = $(this).attr('driver_id');
      $("#driverVerifyDoc").modal('show');
      $("#driver_document_id").val(driver_document_id);
      $("#driver_id").val(driver_id);
    });
    $(document).on('click', '.verified', function() {
      var driver_document_id = $(this).attr('driver_document_id');
      var driver_id = $(this).attr('driver_id');
      $.ajax({
        url: '<?php echo base_url(); ?>admin/update_driver_document',
        type: 'post',
        data: {
          is_verified: 1,
          driver_id: driver_id,
          driver_document_id: driver_document_id
        },
        success: function(res) {
          $(".update1").show();
          console.log(res);
          if (res == 0) {
            $(".update1").html('<p class="error">Error</p>');
            setTimeout(function() {
              $(".update1").hide();
            }, 3000);
          } else {
            $(".update1").html('<p class="success">Driver Details Saved Successfully</p>');
            setTimeout(function() {
              $(".update1").hide();
            }, 1500);
            location.reload();
          }
        }
      });
    });
    $("#rejected_form").validate({
      rules: {
        rejected_reason: "required",
      },
      submitHandler: function(form) {
        var value = $("#rejected_form").serialize();
        $.ajax({
          url: '<?php echo base_url(); ?>admin/update_driver_document',
          type: 'post',
          data: value,
          success: function(res) {
            $(".update").show();
            console.log(res);
            if (res == 0) {
              $(".update").html('<p class="error">Error: Something went wrong.</p>');
              setTimeout(function() {
                $(".update").hide();
              }, 3000);
            } else {
              $(".update").html('<p class="success">Driver Details Saved Successfully</p>');
              setTimeout(function() {
                $(".update").hide();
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
  <?php include "includes/admin-footer.php";  ?>
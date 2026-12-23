<style type="text/css">
   .mt-2 {
      margin-top: 4px;
   }

   .d-flex .controls,
   .d-flex fieldset {
      margin-right: 10px;
   }

   .logoimg {
      height: 154px;
      width: 150px;
   }

   .logoimg img {
      position: relative;
      bottom: 0;
      left: 0;
      right: 0;
      top: 0;
      max-width: 100%;
      max-height: 100%;
      width: auto;
      height: auto;
   }

   .mt-10 {
      margin-top: 10%;
   }
</style>
<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
   <!-- ============================================================== -->
   <!-- Bread crumb and right sidebar toggle -->
   <!-- ============================================================== -->
   <div class="row page-titles">
      <div class="col-md-5 align-self-center">
         <h3 class="text-themecolor">Settings</h3>
      </div>
      <div class="col-md-7 align-self-center">
         <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
            <li class="breadcrumb-item active">Settings</li>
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
         <div class="box-header with-border">
            <h3 class="box-title"></h3>
            <div class="promo-add"></div>
         </div>
         <!-- /.box-header -->
         <div class="col-md-12">
            <div class="card">
               <div class="card-body">
                  <!-- -->
                  <?php if (($this->session->flashdata('item'))) {
                     $message = $this->session->flashdata('item');  ?>
                     <div id="mess" class="<?php echo $message['class']; ?>"><?php echo $message['message']; ?></div>
                  <?php   }
                  $query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
                  $row = $query->row('settings'); ?>
                  <?php echo form_open_multipart('admin/upload'); ?>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Site Title</label>
                           <input id="title" name="title" type="text" class="form-control " value="<?php echo $row->title; ?>">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Logo</label>
                           <input class="regcom form-control" name="logo" id="logo" type="file" value="<?php echo $row->logo; ?>">
                           <div class="row">
                              <div class="col-sm-12  text-center mt-2 logoimg">
                                 <?php
                                 $logo = $row->logo;
                                 if ($logo) {
                                 ?>
                                    <div class="pancard_img">
                                       <img class="img-responsive" src="<?php echo base_url(); ?><?php echo $row->logo; ?>">
                                    </div>
                                 <?php
                                 }
                                 ?>
                              </div>
                           </div>

                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Fav Icon </label>
                           <input class="form-control" name="favicon" id="favicon" type="file" value="<?php echo $row->favicon; ?>">
                           Please select an image 15px/15px
                        </div>
                     </div>
                     <!-- <div class="form-group">
                        <label>Places </label>
                        <select class="form-control select2"  style="width: 100%;" name="places" id="places">
                           <option value="google"<?php if ($row->places == 'google') echo 'selected'; ?> >Google Map</option>
                         
                        </select>
                     </div>
                     <div class="form-group">
                        <label>Cancellation Charges </label>
                        <input type="number" class="form-control" value="<?php echo $row->cancellation_charges; ?>"  min="0" style="width: 100%;" name="cancellation_charges" id="cancellation_charges" required>
                     </div>
                     <?php
                     $query11 = $this->db->query("SELECT * FROM  language_set  ");

                     ?>
                     <div class="form-group">
                        <label>Language </label>
                        <select class="form-control select2"  style="width: 100%;" name="languages" id="languages">
                           <?php
                           foreach ($query11->result_array('language_set') as $row11) {
                           ?>
                           <option value="<?php echo $row11['languages']; ?>"<?php if ($row->languages == $row11['languages']) echo 'selected'; ?> ><?php echo $row11['languages']; ?></option>
                           <?php
                           } ?>
                        </select>
                     </div> -->
                     <?php
                     $query1 = $this->db->query("SELECT * FROM  countries  ");

                     ?>
                     <!-- <div class="form-group Country">
                        <label>Country</label>
                        <select class="form-control regcom select2"  style="width: 100%;" name="country"  id="country">
                           <?php
                           foreach ($query1->result_array('countries') as $row1) {
                           ?>
                           <option value="<?php echo $row1['iso_alpha2']; ?>"<?php if ($row->country == $row1['iso_alpha2']) echo 'selected'; ?> ><?php echo $row1['name']; ?></option>
                           <?php
                           } ?>
                        </select>
                     </div> -->

                     <!-- <div class="form-group">
                        <label>Measurements </label>
                        <select class="form-control select2"  style="width: 100%;" name="measurements" id="measurements">
                           <option value="km"<?php if ($row->measurements == 'km') echo 'selected'; ?> >Kilometer</option>
                           <option value="mi" <?php if ($row->measurements == 'mi') echo 'selected'; ?>>Miles</option>
                        </select>
                     </div> -->
                     <!-- <div class="form-group">
                        <label>Payment option</label><br>
                        <?php $paypal_option = explode(",", $row->paypal_option); ?>
                        <div class="d-flex">
                           <div class="controls"><label class="custom-control custom-checkbox"><input type="checkbox" name="paypal_option[]" value="PayPal"  <?php if (in_array("PayPal", $paypal_option)) echo 'checked'; ?> class="custom-control-input"><span class="custom-control-label"> PayPal</span> </label></div>
                           <br>
                           <div class="controls"><label class="custom-control custom-checkbox"><input type="checkbox" name="paypal_option[]" value="Cash" <?php if (in_array("Cash", $paypal_option)) echo 'checked'; ?> class="custom-control-input"><span class="custom-control-label"> Cash</span> </label></div>
                           <br>
                           <div class="controls"><label class="custom-control custom-checkbox"><input type="checkbox" name="paypal_option[]" value="Credit_Card" <?php if (in_array("Credit_Card", $paypal_option)) echo 'checked'; ?> class="custom-control-input"><span class="custom-control-label"> Credit Card</span> </label></div>
                        </div>
                        <br>
                     </div> -->
                     <!-- <div class="form-group " >
                           <label>Braintree merchant id</label>
                           <input class="form-control regcom"  name="braintree_merchant_id"  id="braintree_merchant_id"  value="<?php echo $row->braintree_merchant_id; ?>" >
                        </div>
                     
                     <div class="form-group" id='paypal1'>
                        <label>Paypal </label>
                        <select class="form-control select2"  style="width: 100%;" name="paypal" id="paypal">
                           <option value="https://www.paypal.com/cgi-bin/webscr"<?php if ($row->paypal == 'https://www.paypal.com/cgi-bin/webscr') echo 'selected'; ?> >Live</option>
                           <option value="https://www.sandbox.paypal.com/cgi-bin/webscr" <?php if ($row->paypal == 'https://www.sandbox.paypal.com/cgi-bin/webscr') echo 'selected'; ?>>Sandbox</option>
                        </select>
                     </div>
                     <div class="form-group">
                        <label>Admin :-email</label>
                        <input class="form-control regcom"  name="email"  id="email"  value="<?php echo $row->email; ?>">
                     </div>
                     <div class="form-group">
                        <label>Emergency user number</label>
                        <input class="form-control regcom"  name="user_number"  value="<?php echo $row->user_number; ?>"  >
                     </div> -->

                     <!-- <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" class="form-control regcom"  name="min_day"  value="<?php echo isset($row->min_day) ? $row->min_day : ''; ?>"  >
                     </div>
                     <div class="form-group">
                        <label>End Date</label>
                        <input type="date" class="form-control regcom"  name="max_day"  value="<?php echo isset($row->max_day) ? $row->max_day : ''; ?>"  >
                     </div> -->
                     <!-- 							   
                        <div class="form-group">
                                                     <label>Date To</label>
                                                     <input type="date" class="form-control regcom"  name="date_to"  value="<?php echo isset($row->date_to) ? $row->date_to : ''; ?>"  >
                                             </div> -->
                     <!--   <div class="form-group">
                        <label>No of Trips</label>
                        <input  type="number" class="form-control regcom"  name="no_trips" id="driver_number"  value="<?php echo isset($row->no_trips) ? $row->no_trips : ''; ?>">
                     </div> -->
                     <!-- <div class="form-group">
                        <label>Amount</label>
                        <input  class="form-control regcom"  name="amount" id="driver_number"  value="<?php echo isset($row->amount) ? $row->amount : ''; ?>"  >
                     </div> -->
                     <div class="col-md-6">
                        <div class="form-group ">
                           <label>Admin Commission(%)</label>
                           <input class="form-control regcom" type="number" name="admin_commision" id="admin_commision" value="<?php echo $row->admin_commision; ?>">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group ">
                           <label>Service & Gst Charge</label>
                           <input class="form-control regcom" type="text" name="service_gst_charge" id="service_gst_charge" value="<?php echo $row->service_gst_charge; ?>">
                        </div>
                     </div>
                     <div class="col-md-6 d-none">
                        <div class="form-group ">
                           <label>Commission</label>
                           <input class="form-control regcom" type="text" name="comission" id="service_gst_charge" value="<?php echo @$row->comission; ?>">
                        </div>
                     </div>
                     <div class="col-md-6 d-none">
                        <div class="form-group ">
                           <label>Driver Wallet Amount</label>
                           <input class="form-control regcom" type="number" name="wallet_amount" id="wallet_amount" value="<?php echo $row->wallet_amount; ?>">
                        </div>
                     </div>


                     <div class="col-md-6">
                        <!-- <div class="form-group Communication">
                        <label>Communication</label>
                        <select class="form-control select2"  style="width: 100%;" name="communication" id="communication">
                           <option value="sms"<?php if ($row->communication == 'sms') echo 'selected'; ?> >Sms</option>
                           <option value="email" <?php if ($row->communication == 'email') echo 'selected'; ?>>Email</option>
                        </select>
                     </div>
                     <div id='comu-sms'>
                        <div class="form-group">
                           <label>Sender ID(sms)</label>
                           <input class="form-control regcom"  name="sender_id"  id="sender-id"  value="<?php echo $row->sender_id; ?>">
                        </div>
                        <div class="form-group">
                           <label class="intrate">Sms Username</label>
                           <input class="form-control regcom" name="sms_username" id="sms_username" value="<?php echo $row->sms_username; ?>">
                        </div>
                        <div class="form-group">
                           <label class="intrate">Sms Password</label>
                           <input class="form-control regcom" name="sms_password" id="sms_password" value="<?php echo $row->sms_password; ?>" type="password">
                        </div>
                     </div>
                     <div id='comu-email'>
                        <div class="form-group">
                           <label class="intrate">Smtp Username</label>
                           <input class="form-control regcom" name="smtp_username" id="smtp_username" value="<?php echo $row->smtp_username; ?>">
                        </div>
                        <div class="form-group">
                           <label class="intrate">Smtp Host</label>
                           <input class="form-control regcom" name="smtp_host" id="smtp_host" value="<?php echo $row->smtp_host; ?>" >
                        </div>
                        <div class="form-group">
                           <label class="intrate">Smtp Password</label>
                           <input class="form-control regcom" name="smtp_password" id="smtp_password" value="<?php echo $row->smtp_password; ?>" type="password">
                        </div>
                     </div>
                     
                     <div class="form-group mt-10">
                        <label >App Secret Key</label>
                        <input class="form-control regcom" name="serv_secret_key" id="serv_secret_key" value="<?php echo $row->serv_secret_key; ?>" type="text">
                     </div>
                     <div class="form-group">
                        <label>Google Analytic code</label>
                        <input class="form-control regcom"  name="analatic_code"  id="analatic_code"  value="<?php echo $row->analatic_code; ?>">
                     </div>
                     <div class="form-group ">
                        <label>Automatically  Assigning Driver </label>
                        <select class="form-control select2"  style="width: 100%;" name="mechanic_assigned" id="Verification">
                           <option value="on"<?php if ($row->mechanic_assigned  == 'on') echo 'selected'; ?> >On</option>
                           <option value="off" <?php if ($row->mechanic_assigned  == 'off') echo 'selected'; ?>>Off</option>
                        </select>
                     </div>
                     <div class="form-group" id='Authorize.Net'>
                        <label>Authorize.Net </label>
                        <select class="form-control select2"  style="width: 100%;" name="authorize_net_url" id="Authorize.Net">
                           <option value="https://secure.authorize.net/gateway/transact.dll"<?php if ($row->authorize_net_url == 'https://secure.authorize.net/gateway/transact.dll') echo 'selected'; ?> >Live</option>
                           <option value="https://test.authorize.net/gateway/transact.dll" <?php if ($row->authorize_net_url == 'https://test.authorize.net/gateway/transact.dll') echo 'selected'; ?>>Sandbox</option>
                        </select>
                     </div>
                     <div id="Authorize-lid">
                        <div class="form-group " id=''>
                           <label>Authorize.Net Login ID</label>
                           <input class="form-control regcom"  name="authorize_id"  id="Authorizeid"  value="<?php echo $row->authorize_id; ?>" >
                        </div>
                        <div class="form-group " >
                           <label>Authorize.Net Transaction key</label>
                           <input class="form-control regcom"  name="authorize_key"  id="Authorizekey"  value="<?php echo $row->authorize_key; ?>" >
                        </div>
                       <div class="form-group">
                        <label>Card option</label><br>
                        <div class="d-flex">
                           <fieldset>
                              <label class="custom-control custom-radio">
                              <input type="radio" name="card_option" value="Authorize" <?php if ($row->card_option == 'Authorize') echo 'checked'; ?> class="custom-control-input"><span class="custom-control-label">  Authorize</span><br>
                              </label>
                           </fieldset>
                           <fieldset>
                              <label class="custom-control custom-radio">
                              <input type="radio" name="card_option" value="BrainTree" <?php if ($row->card_option == 'BrainTree') echo 'checked'; ?> class="custom-control-input"> <span class="custom-control-label">Brain Tree</span><br>
                              </label>
                           </fieldset>
                        </div>
                     </div><br>
                        <div class="form-group " >
                           <label>Braintree Public key</label>
                           <input class="form-control regcom"  name="braintree_public_key"  id="braintree_public_key"  value="<?php echo $row->braintree_public_key; ?>" >
                        </div>
                        <div class="form-group " >
                           <label>Braintree Private key</label>
                           <input class="form-control regcom"  name="braintree_private_key"  id="braintree_private_key"  value="<?php echo $row->braintree_private_key; ?>" >
                        </div>
                        <div class="form-group " id='pay-id'>
                           <label>Paypal ID</label>
                           <input class="form-control regcom"  name="paypalid"  id="paypalid"  value="<?php echo $row->paypalid; ?>" >
                        </div>
                        <div class="form-group ">
                           <label>Verification </label>
                           <select class="form-control select2"  style="width: 100%;" name="verification" id="Verification">
                              <option value="on"<?php if ($row->verification  == 'on') echo 'selected'; ?> >On</option>
                              <option value="off" <?php if ($row->verification  == 'off') echo 'selected'; ?>>Off</option>
                           </select>
                        </div> -->
                        <div class="form-group">
                           <label>Emergency driver number</label>

                           <input type="text" class="form-control regcom samples" name="driver_number" maxlength="10" pattern="\d{10}" value="<?php echo $row->driver_number; ?>" onkeypress='return event.charCode >= 48 && event.charCode <= 57' title="Please enter exactly 10 digits" require />

                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Emergency user number</label>
                           <!-- <input class="form-control regcom"  name="user_number"  value="<?php echo $row->user_number; ?>" maxlength="10" pattern="\d{10}"  > -->


                           <input type="text" class="form-control regcom samples" name="user_number" maxlength="10" pattern="\d{10}" value="<?php echo $row->user_number; ?>" onkeypress='return event.charCode >= 48 && event.charCode <= 57' title="Please enter exactly 10 digits" require />


                        </div>
                     </div>
                     <div class="col-md-6 d-none">
                        <div class="form-group">
                           <label>Radius</label>
                           <input class="form-control regcom" name="radius" id="radius" value="<?php echo $row->radius; ?>">
                        </div>
                     </div>
                     <div class="col-md-6 d-none">
                        <div class="form-group">
                           <label>Cancellation Time (In Minute)</label>
                           <input type="number" class="form-control regcom" placeholder="Cancellation Time (In Minit)" name="ride_cancellation_time" id="ride_cancellation_time" value="<?php echo $row->ride_cancellation_time; ?>" min="0" step="1">
                        </div>
                     </div>

                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Night Charge</label>
                           <input type="number" class="form-control regcom" placeholder="Night Incentive Amount" name="night_incentive_amount" id="ride_cancellation_time" value="<?php echo $row->night_incentive_amount; ?>" min="0" step="1">
                        </div>
                     </div>

                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Over Time Amount</label>
                           <input type="number" class="form-control regcom" placeholder="Over Time Amount" name="over_time_amount" id="over_time_amount" value="<?php echo $row->over_time_amount; ?>" min="0" step="1">
                        </div>
                     </div>

                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Report Buffer Minutes</label>
                           <input type="number" class="form-control regcom" placeholder="Report Buffer Minutes" name="report_buffer_minutes" id="report_buffer_minutes" value="<?php echo $row->report_buffer_minutes; ?>" min="0" step="1">
                        </div>
                     </div>

                     <div class="col-md-6 d-none">
                        <div class="form-group">
                           <label>GST (%)</label>
                           <input type="number" class="form-control regcom" placeholder="GST (%)" name="night_per_hour_amount" id="ride_cancellation_time" value="<?php echo $row->night_per_hour_amount; ?>" min="0" step="1">
                        </div>
                     </div>


                     
                         <div class="col-md-12">
                     <div class="row w-100">

                        <div class="col-md-6">
                           <p>Day Start or End Time (In Hours)</p>
                          <div class="d-flex">
                          <div class="col-md-6">
                              <div class="form-group">
                                 <label>Start Time</label>
                                 <input type="time" class="form-control" placeholder="Start Time" name="day_start_time" value="<?php echo $row->day_start_time; ?>">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>End Time</label>
                                 <input type="time" class="form-control" placeholder="End Time" name="day_end_time" value="<?php echo $row->day_end_time; ?>">
                              </div>
                           </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                           <p>Night Start or End Time (In Hours)</p>
                          <div class="d-flex">
                          <div class="col-md-6">
                              <div class="form-group">
                                 <label>Start Time</label>
                                 <input type="time" class="form-control" placeholder="Start Time" name="night_start_time" value="<?php echo $row->night_start_time; ?>">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>End Time</label>
                                 <input type="time" class="form-control" placeholder="End Time" name="night_end_time" value="<?php echo $row->night_end_time; ?>">
                              </div>
                           </div>
                          </div>
                        </div>

                     </div>
                     </div>



                     <div class="col-md-12">
                        <input class="form-control regcom" name="id" id='id' value="<?php echo $row->id; ?>" type="hidden">
                     </div>

                     <div class="col-md-12">
                        <div class="form-group">
                           <input type="submit" class="btn btn-primary" value="Save" id="taxiadd">
                           <button type="reset" class="btn btn-primary">Reset </button>
                        </div>

                     </div>
                  </div>
                  </form>
                  <!-- -->
               </div>
            </div>
         </div>
      </div>
   </div>
   <script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
   <script type="text/javascript">
      $(document).ready(function() {

         var values = "<?php echo $row->paypal_option; ?>";
         $.each(values.split(","), function(i, e) {
            $("#payment_op option[value='" + e + "']").prop("selected", true);


         });

         $('#payment_op').on('change', function() {
            var a = $(this).val();
            $("#option-pay").val(a);


         });
         setTimeout(function() {
            $("#mess").hide();
         }, 3000);
         var a = $('#Verification').val();
         if (a == 'on') {
            $('.Communication').show();
            $('#comu-email').hide();
         } else {
            $('.Communication').hide();
            $('#comu-email').hide();
         }
         $(".regcom").on("keydown", function(e) {
            return e.which !== 32;
         });


         $('#Verification').on('change', function() {
            var a = $(this).val();

            if (a == 'on') {
               $('.Communication').show();
               $('#comu-email').hide();
            } else {
               $('.Communication').hide();
               $('#comu-email').hide();
            }
         });


         $('.regcom').on('change', function() {
            var a = $(this).val();
            if (a != '') {
               $(this).removeClass('error-admin');
            } else {
               $(this).addClass('error-admin');
            }
         });
         $('#places').on('change', function() {
            var a = $(this).val();
            if (a == 'google') {
               $('.Country').show();
            } else {
               $('.Country').hide();
            }


         });
         var a = $('#communication').val();
         if (a == 'sms') {
            $('#comu-sms').show();
            $('#comu-email').hide();
         } else if (a == 'email') {
            $('#comu-email').show();
            $('#comu-sms').hide();
         } else {
            $('#comu-sms').hide();
            $('#comu-email').hide();
         }

         $('#communication').on('change', function() {
            var a = $(this).val();
            if (a == 'sms') {
               $('#comu-sms').show();
               $('#comu-email').hide();
            } else if (a == 'email') {
               $('#comu-email').show();
               $('#comu-sms').hide();
            } else {
               $('#comu-sms').hide();
               $('#comu-email').hide();
            }

         });

         function ValidateEmail(email) {
            var expr = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
            return expr.test(email);
         };


         $("#taxiadd").click(function() {

            var title = $('#title').val();
            logo = $('#logo').val();
            favicon = $('#favicon').val();
            user = $('#smtp_username').val();
            pass = $('#smtp_password').val();
            host = $('#smtp_host').val();
            paypal = $('#paypalid').val();
            email = $('#email').val();
            var pattern = /^\d{10}$/;
            senderid = $('#sender-id').val();
            smspass = $('#sms_password').val();
            smsuser = $('#sms_username').val();
            country = $('#country').val().length;
            var regex = new RegExp("^[a-zA-Z]+$");
            // only validate going forward. If current group is invalid, do not go further
            // .parsley().validate() returns validation result AND show errors


            if (!title) {

               $("#title").addClass('error-admin');
               $("#title").focus();
               return false;
            }
            if (!user) {
               $("#smtp_username").addClass('error-admin');
               $("#smtp_username").focus();
               return false;
            }
            if (!host) {

               $("#smtp_host").addClass('error-admin');
               $("#smtp_host").focus();
               return false;
            }
            if (!pass) {

               $("#smtp_password").addClass('error-admin');
               $("#smtp_password").focus();
               return false;
            }

            if (!paypal) {

               $("#paypalid").addClass('error-admin');
               $("#paypalid").focus();
               return false;
            }

            if (!ValidateEmail(email)) {

               $("#email").addClass('error-admin');
               $("#email").focus();
               return false;
            }
            if (!senderid) {

               $("#sender-id").addClass('error-admin');
               $("#sender-id").focus();
               return false;
            }

            if (!smsuser) {

               $("#sms_username").addClass('error-admin');
               $("#sms_username").focus();
               return false;
            }
            if (!smspass) {

               $("#sms_password").addClass('error-admin');
               $("#sms_password").focus();
               return false;
            }

            if (country != '2' && !regex.test(country)) {

               $("#country").addClass('error-admin');
               $("#country").focus();
               return false;
            }

         });
      });
   </script>
   <?php include "includes/admin-footer.php";  ?>
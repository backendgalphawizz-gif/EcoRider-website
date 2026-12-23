<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor">Add New Role</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">RM</li>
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
      <div class="box-header with-border">
         <h3 class="box-title"></h3>
          <div class="result-role"></div>
      </div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
			    <div class="result-role"></div>
                
					<div class="adminuser1"></div>
				
						<div class="row btn-group" style="clear:both">
						   <input type="hidden" value="<?php if(isset($_GET['role'])){ echo $_GET['role'];} ?>" id="get_role_id"/>
						   <?php  $roles =  $this->db->query("SELECT * FROM  role");
							  foreach($roles->result_array('role') as $role) { ?> 
						   <button class="btn btn-default <?php if(isset($_GET['role'])) { if($_GET['role']== $role['r_id']) { echo "active";}} ?>" type="button" style="text-transform:capitalize" onClick="location.href='<?php echo base_url();?>admin/role_management?role=<?php echo  $role['r_id'];?>'"><?php echo  $role['rolename'];?></button>  
						   &nbsp;&nbsp;<?php }  ?> 
						</div>
						 <div class="row ">
							<div style="margin:16px; margin-bottom:0; clear:both;">
							   <!--<a href="#"  data-toggle="modal" data-target="#myModal">Add Role</a>-->
							   <input href="#"  data-toggle="modal" data-target="#myModal" type="button" class="btn btn-primary" value="Add Role" id="promoedit">
							   <input href="#"  data-toggle="modal" data-target="#myModal1" style="margin-left:6px;" type="button" class="btn btn-primary" value="Delete Role" id="promoedit">
							   <!--<a href="#"  data-toggle="modal" data-target="#myModal1" style="margin-left:25px;">Delete Role</a>--> 
							</div>
						 </div>
						<hr>
               <form role="form" method="post" id="taxi_reg" name="taxi_reg">
                  
					<div style="width:100%; float:left; clear:both; margin-bottom:25px">
					
					 <?php
						// role based displayed
						if(!isset($_GET['role']) || ($_GET['role']== "1") ) {
						/*if(isset($_GET['role'])) {
							if($_GET['role'] == "1") {*/
								?>
					 <div class="col-sm-12">
						<div class="jumbotron admin-page role_style">
						   <p> All page are accessible </p>
						</div>
					 </div>
					 <?php
						} else {
						
						$d = $_GET['role'];
						$check_role = $this->db->query("select * from role where r_id ='$d' ");
						if($check_role->num_rows == 0) {
						$this->load->view('role-management');
						}
						$d = $_GET['role'];
						
						$role_id= $this->db->query("select * from role_permission where role_id ='$d' ");
						if($role_id->num_rows == 1) {
						foreach($role_id->result_array() as $result){
						
						$str = rtrim($result['page_id'],',');
						$p = explode(',', $str);
						
						?>
					<div  class="">
					 <div class="row admin-roleman role_dropbox role_dropbox-scroll">
						<!--<label>Default</label>
						   -->
						<!--<div class="checkbox controls"><label class="custom-control custom-checkbox"><input  class="role_checkbox" type="checkbox" checked disabled value="1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21">Basic User Needs</label></div>-->
						<div class="col-sm-4">
						   <label>Booking Details <br>Point to Point Transfer</label>

						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("15", $p)) { echo "checked";} ?> type="checkbox" value="15"><span class="custom-control-label">  Assign Driver</span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("15", $p)) { echo "checked";} ?> type="checkbox" value="57"><span class="custom-control-label">  Assigned Driver</span></label></div>
						   <label>Airport Transfer</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("10", $p)) { echo "checked";} ?> type="checkbox" value="10"><span class="custom-control-label">  Assign Driver</span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("10", $p)) { echo "checked";} ?> type="checkbox" value="58"><span class="custom-control-label">  Assigned Driver</span></label></div>
						   <label>Hourly Rental Transfer</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("13", $p)) { echo "checked";} ?> type="checkbox" value="13"><span class="custom-control-label"> Assign Driver</span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("13", $p)) { echo "checked";} ?> type="checkbox" value="59"><span class="custom-control-label">  Assigned Driver</span></label></div>
						   <label>Outstation Transfer </label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("14", $p)) { echo "checked";} ?> type="checkbox" value="14"><span class="custom-control-label"> Assign Driver</span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("14", $p)) { echo "checked";} ?> type="checkbox" value="60"><span class="custom-control-label"> Assigned Driver</span></label></div>
						   <label>Promocode Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("32", $p)) { echo "checked";} ?> type="checkbox" value="32"><span class="custom-control-label"> View Promocode Details</span>  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("2", $p)) { echo "checked";} ?> type="checkbox" value="2"><span class="custom-control-label"> Add Promocode </span></label></div>
						   <label>Taxi Details</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("28", $p)) { echo "checked";} ?> type="checkbox" value="28"><span class="custom-control-label"> Point to Point Transfer  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("27", $p)) { echo "checked";} ?> type="checkbox" value="27"><span class="custom-control-label"> Airport Transfer </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("29", $p)) { echo "checked";} ?> type="checkbox" value="29"><span class="custom-control-label"> Hourly Rental Transfer </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("30", $p)) { echo "checked";} ?> type="checkbox" value="30"><span class="custom-control-label"> Outstation Transfer</span> </label></div>
						   <label>Front end</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("52", $p)) { echo "checked";} ?> type="checkbox" value="52"><span class="custom-control-label"> View All </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("53", $p)) { echo "checked";} ?> type="checkbox" value="53"><span class="custom-control-label"> Edit Front end </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("54", $p)) { echo "checked";} ?> type="checkbox" value="54"><span class="custom-control-label"> Add Banner Images</span> </label></div>
						   <label>Pages</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("55", $p)) { echo "checked";} ?> type="checkbox" value="55"><span class="custom-control-label"> View All</span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("56", $p)) { echo "checked";} ?> type="checkbox" value="56"><span class="custom-control-label"> Edit Pages</span> </label></div>
						</div>
						<div class="col-sm-4">
						   <label>Driver Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("31", $p)) { echo "checked";} ?> type="checkbox" value="31"><span class="custom-control-label">View Driver Details</span>  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("3", $p)) { echo "checked";} ?> type="checkbox" value="3"><span class="custom-control-label">Add Driver Details </span></label></div>
						   <label>Settings</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("4", $p)) { echo "checked";} ?> type="checkbox" value="4"><span class="custom-control-label">Add Settings  </span></label></div>
						   <label>Role Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("26", $p)) { echo "checked";} ?> type="checkbox" value="26"><span class="custom-control-label">Add Role Permission </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("26", $p)) { echo "checked";} ?> type="checkbox" value="26"><span class="custom-control-label">Add Role Permission  </span></label></div>
						   <label>Add Booking</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("36", $p)) { echo "checked";} ?> type="checkbox" value="36"><span class="custom-control-label">Point to Point Transfer </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("37", $p)) { echo "checked";} ?> type="checkbox" value="37"><span class="custom-control-label">Airport Transfer </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("38", $p)) { echo "checked";} ?> type="checkbox" value="38"><span class="custom-control-label">Hourly Rental Transfer </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("39", $p)) { echo "checked";} ?> type="checkbox" value="39"><span class="custom-control-label">Outstation Transfer </span></label></div>
						   <label>Languages</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("49", $p)) { echo "checked";} ?>  type="checkbox" value="49"><span class="custom-control-label">view Languages Details </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("50", $p)) { echo "checked";} ?> type="checkbox" value="50"><span class="custom-control-label">Add Language Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("51", $p)) { echo "checked";} ?> type="checkbox" value="51"><span class="custom-control-label">Edit Language Details </span> </label></div>
						   <label>Wallet</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("61", $p)) { echo "checked";} ?>  type="checkbox" value="49"><span class="custom-control-label">Wallet Details </span> </label></div>
						   <label>Car</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("66", $p)) { echo "checked";} ?>  type="checkbox" value="66"><span class="custom-control-label">View Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("67", $p)) { echo "checked";} ?>  type="checkbox" value="67"><span class="custom-control-label">Add Car Details </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("68", $p)) { echo "checked";} ?>  type="checkbox" value="68"><span class="custom-control-label">Edit Car Details  </span></label></div>
						   <label>Outstation Package</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("63", $p)) { echo "checked";} ?>  type="checkbox" value="63"><span class="custom-control-label">View Package </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("64", $p)) { echo "checked";} ?>  type="checkbox" value="64"><span class="custom-control-label">Add Package </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("65", $p)) { echo "checked";} ?>  type="checkbox" value="65"><span class="custom-control-label">Edit Package </span> </label></div>
						</div>
						<div class="col-sm-4">
						   <label>Backend User</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("33", $p)) { echo "checked";} ?> type="checkbox" value="33"><span class="custom-control-label">view User Details </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("34", $p)) { echo "checked";} ?> type="checkbox" value="34"><span class="custom-control-label">Add User Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("35", $p)) { echo "checked";} ?> type="checkbox" value="35"><span class="custom-control-label">Edit User Details </span> </label></div>
						   <label>User lists</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("9", $p)) { echo "checked";} ?> type="checkbox" value="33"><span class="custom-control-label">view User Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("1", $p)) { echo "checked";} ?> type="checkbox" value="34"><span class="custom-control-label">Add User Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("12", $p)) { echo "checked";} ?> type="checkbox" value="35"><span class="custom-control-label">Edit User Details  </span></label></div>
						   <label>Airport Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("40", $p)) { echo "checked";} ?> type="checkbox" value="40"><span class="custom-control-label">view Airport Details </span> </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("41", $p)) { echo "checked";} ?> type="checkbox" value="41"><span class="custom-control-label">Add Airport Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("42", $p)) { echo "checked";} ?> type="checkbox" value="42"><span class="custom-control-label">Edit Airport Details </span> </label></div>
						   <label>Package Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("43", $p)) { echo "checked";} ?>  type="checkbox" value="43"><span class="custom-control-label">view Package Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("44", $p)) { echo "checked";} ?> type="checkbox" value="44"><span class="custom-control-label">Add Package Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("45", $p)) { echo "checked";} ?> type="checkbox" value="45"><span class="custom-control-label">Edit Package Details </span> </label></div>
						   <label>Places</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("46", $p)) { echo "checked";} ?>  type="checkbox" value="46"><span class="custom-control-label">view Places Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("47", $p)) { echo "checked";} ?> type="checkbox" value="47"><span class="custom-control-label">Add Places Details  </span></label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" <?php if(in_array("48", $p)) { echo "checked";} ?> type="checkbox" value="48"><span class="custom-control-label">Edit Places Details </span> </label></div>
						</div>
						<div class="col-sm-12">
						   <input type="hidden" name="role_permission" class="role_permission1" id="role_permission" value="<?php echo $result['page_id']; ?>"/>
						   <input class="btn btn-primary btn-secondary role-sub role_submit"  type="button" name="role" id="submit" value="Submit"/>
						</div>
					 </div>
					 </div>
					 <?php
						} } else {
						?>
					<div class="">
					 <div class="row role_dropbox">
						<!--<label>Default</label>-->
						<!--  <div class="checkbox controls"><label class="custom-control custom-checkbox"><input  class="role_checkbox" type="checkbox" checked disabled value="1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21">Basic User Needs</label></div>-->
						<div class="col-sm-4">
						   <label>
							  <h4>Booking Details</h4>
							  <br>Point to Point Transfer
						   </label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="15">Assign Driver  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="57">Assigned Driver  </label></div>
						   <label>Airport Transfer</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="10">Assign Driver</label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="58">Assigned Driver </label></div>
						   <label>Hourly Rental Transfer</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="13">Assign Driver  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="59">Assign Driver  </label></div>
						   <label>Outstation Transfer </label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="14">Assign Driver</label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="60">Assign Driver</label></div>
						   <label>Promocode Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="32">View Promocode Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="2">Add Promocode </label></div>
						   <label>Taxi Details</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="28">Point to Point Transfer  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="27">Airport Transfer </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="29">Hourly Rental Transfer </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="30">Outstation Transfer </label></div>
						   <label>Front end</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="52">View All </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="53">Edit Front end </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="54">Add Banner Images </label></div>
						   <label>Pages</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="55">View All </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="56">Edit Pages </label></div>
						</div>
						<div class="col-sm-4">
						   <label>Driver Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="31">View Driver Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="3">Add Driver Details </label></div>
						   <label>Settings</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="4">Add Settings  </label>
						   </div>
						   <label>Role Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="26">Add Role Permission  </label></div>
						   <label>Places</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"   type="checkbox" value="46">view Places Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="47">Add Places Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="48">Edit Places Details  </label></div>
						   <label>Languages</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"   type="checkbox" value="49">view Languages Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="50">Add Language Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="51">Edit Language Details  </label></div>
						   <label>Wallet</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="61">Wallet Details  </label></div>
						</div>
						<div class="col-sm-4">
						   <label>Add Booking</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="36">Point to Point Transfer  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="37">Airport Transfer </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="38">Hourly Rental Transfer </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="39">Outstation Transfer </label></div>
						   <label>Backend User</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="33">view User Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="34">Add User Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="35">Edit User Details  </label></div>
						   <label> User lists</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="9">view User Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input" type="checkbox" value="1">Add User Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="12">Edit User Details  </label></div>
						   <label>Airport Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="40">view Airport Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="41">Add Airport Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="42">Edit Airport Details  </label></div>
						   <label>Package Management</label>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="43">view Package Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="44">Add Package Details  </label></div>
						   <div class="checkbox controls"><label class="custom-control custom-checkbox"><input class="role_checkbox custom-control-input"  type="checkbox" value="45">Edit Package Details  </label></div>
						</div>
						<div class="col-sm-12">
						   <div class="col-sm-4">
							  <input type="hidden" name="role_permission" class="role_permission1" id="role_permissionc" value="1,2"/>
							  <input class="btn  btn-primary  btn-secondary role-sub role_submit"  type="button" name="role" id="submit" value="Submit"/>
						   </div>
						</div>
					 </div>
					 </div>
					 <?php }
						?>
					 <div class="col-sm-4">
					 </div>
					 <?php } ?>
                     </div>
							
				  
               </form>
               <!-- -->
            </div>
         </div>
      </div>
   </div>
</div>
<script src="<?php echo base_url();?>assets/js/validation.js"></script>
<script type="text/javascript">
$(document).ready(function () {
	var t = '';
	/* Get the checkboxes values based on the class attached to each check box */
	$(".role_checkbox").click(function () {
		$(".role_checkbox:checked").each(function () {
			t += $(this).val() + ',';
			//$('.role_permission').val($(this).val());
		});
		var input = $('.role_permission1');
		input.val(t);
		//alert(t);
		t = '';
	});

	$('#addrole').click(function () {
		if ($('#rolename').val().length == 0) {
			$('#emptyerr').slideToggle(500);
			$('#emptyerr').fadeOut(5000);
		} else {
			var rolename = $('#rolename').val();
			$.ajax({
				type: "POST",
				url: '<?php echo base_url();?>admin/add_role',
				data: {
					'rolename': rolename
				},
				success: function (result) {

					console.log(result);

					$("#rolerply").html(result);
					$('#rolerply').slideToggle(500);
					$('#rolerply').fadeOut(5000);

					setTimeout(function () {
						$('#myModal').modal('hide');
					}, 3000);
				}


			});
		}
	});


	$('#deleterole').click(function () {
		if ($('#deleterolename').val().length == 0) {
			$('#emptyerr1').slideToggle(500);
			$('#emptyerr1').fadeOut(5000);
		} else {
			var rolename = $('#deleterolename').val();
			$.ajax({
				type: "POST",
				url: "<?php echo base_url();?>admin/role_delete",
				data: {
					'rolename': rolename
				},
				cache: false,
				success: function (result) {
					console.log(result);
					$("#drolerply").html(result);
					$('#drolerply').slideToggle(500);
					$('#drolerply').fadeOut(5000);
					setTimeout(function () {
						$('#myModal').modal('hide');
					}, 3000);
					//location.reload();
				}
			});
		}
	});
	$('.rload').click(function () {
		window.location.href = "role_management";
	});


	$('.role-sub').click(function () {
		var role_id = $('#get_role_id').val();
		page_id = $('.role_permission1').val();
		// salert(page_id);
		$.ajax({
			url: '<?php echo base_url();?>admin/update_role',
			type: 'post',
			data: {
				'role_id': role_id,
				'page_id': page_id
			},
			success: function (book) {
				$(".result-role").show();
				console.log(book);
				if (book == 2 || book == 4) {
					$(".result-role").html('<p class="error">Error</p>');
					//setTimeout(function(){$(".result-role").hide(); }, 3000);
				} else if (book == 1) {
					$(".result-role").html('<p class="success">Role Permission Added successfully</p>');
					//setTimeout(function(){$(".result-role").hide(); }, 1500);

				} else {
					$(".result-role").html('<p class="success">Role Permission Changes successfully</p>');
					//setTimeout(function(){$(".result-role").hide(); }, 1500);

				}

			}
		});
	});
});       
</script>
<?php  include"includes/admin-footer.php";  ?>
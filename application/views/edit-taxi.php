<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<style>
.ui-timepicker-wrapper {
    height: 160px !important;
}  
.timepicker{
    width: 450px;
}   
</style>
<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Edit Taxi</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">ABD</li>
                        <li class="breadcrumb-item active">Taxi</li>
                    </ol>
                </div>
            </div>
			 <?php $query=$this->db->query(" SELECT * FROM `settings` order by id DESC "); $row = $query->row('settings'); 
			if($row->places =='google'){ ?>


<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAzWKOX71IubaSG0BhDPsPermCzIuZaOHs&libraries=places&callback=initAutocomplete&sensor=false"async defer>
           </script>

            <script type="text/javascript">
                /******* get google places ********/
                function initialize(id) {
                    //alert(id);
                    var cntry = document.getElementById('countryin').value;
                    var options = {
                        types: ['(cities)'],
                        componentRestrictions: {
                            country: cntry
                        }
                    };
                    var input = document.getElementById(id);
                    var autocomplete = new google.maps.places.Autocomplete(input, options);
                    //var autocomplete1 = new google.maps.places.Autocomplete(input, options);

                    /******* get lat and longitude ********/

                    google.maps.event.addListener(autocomplete, 'place_changed', function() {

                        var placeA = autocomplete.getPlace();
                        var latLong = autocomplete.getPlace().geometry.location;
                        var js = JSON.stringify(latLong);
                        var par = JSON.parse(js);
                        if (id == "autocomplete") {
                            document.getElementById('pickup_lat').value = par.lat;
                            document.getElementById('pickup_lng').value = par.lng;
                            getDistance();
                        } else if (id == "autocomp") {

                            document.getElementById('drop_lat').value = par.lat;
                            document.getElementById('drop_lng').value = par.lng;
                            getDistance();
                        } else {

                        }
                    });


                }
                 //  google.maps.event.addDomListener(window, 'load', initialize);

                /*****GET DISTANCE BASED ON LAT AND LONG*****/
                function getDistance() {

                    var pickup_lat = document.getElementById('pickup_lat').value;
                    var pickup_lng = document.getElementById('pickup_lng').value;
                    var drop_lat = document.getElementById('drop_lat').value;
                    var drop_lng = document.getElementById('drop_lng').value;

                    if (pickup_lat != '' && pickup_lng != '' && drop_lat != '' && drop_lng != '') {
                        //alert(pickup_lat+pickup_lng+drop_lat+drop_lng);
                        $.ajax({
                            url: '<?php echo base_url();?>admin/getDistance',
                            method: 'post',
                            data: {
                                pickup_lat: pickup_lat,
                                pickup_lng: pickup_lng,
                                drop_lat: drop_lat,
                                drop_lng: drop_lng
                            },
                            success: function(res) {
                                console.log(res);
                                $('#dist').val(res);
                            }
                        });
                    }

                }
            </script>

            <?php }else{ ?>

            <script type="text/javascript">
                $(document).ready(function() {
					$(".auto-place").autocomplete({
                        source: '<?php echo base_url();?>admin/auto_places',
                        minLength: 1
                    });
                });
            </script>
            <?php } ?>
			 <input type='hidden' value='<?php echo $row->country;?>' id='countryin'>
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
        <div class="alert alert-success col-md-12"><center> <?= $this->session->flashdata('message_name') ?> </center></div>
    <?php } ?>
    <?php if ($this->session->flashdata('message_name1')) { ?>
    <div class="alert alert-danger col-md-12"><center> <?= $this->session->flashdata('message_name1') ?> </center></div>
<?php } ?>
				<div class="box-header with-border">
                  <h3 class="box-title"></h3>
				   <div class="adminuser1"></div>
                </div><!-- /.box-header -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
								<!-- -->
								<form role="form" method="post" action="<?php echo site_url('admin/add_cab_details');?>">
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Vehicle</label>

											<select id="cartype" class="form-control select2 " style="width: 100%;" name="car_categories" required>
												<option value=''>Select Vehicle</option>
											
                                                <option value='1'>Bike</option>
                                                <option value='2'>Car</option>
									
											</select>
										</div>
<!-- 									
                                        <div class="form-group">
											<label>Initial Rate</label>
											<input  type="number" class="form-control regcom sample" placeholder="intailrate" name='intailrate' required>
										</div> -->


                                        <div class="form-group">
											<label>Fare</label>
                                            <select id="signup-username" class="form-control select2 " style="width: 100%;" name="transfertype" required>
											<option value=''>Select Fare</option>
											
                                                <option value='Rate Per KM'>Rate Per KM</option>
                                                <option value='Rate Per Hour'>Rate Per Hour</option>
                                                <option value='Fixed Rate'>Fixed Rate</option>
                                          </select>
										</div>
										
										<!-- /.form group -->
										
										
                                        <div class="form-group">
										 <label>Initial Km</label>
											<div class="input-group">
                                               	<input type="number" class="form-control pull-right regcom" id="datepickerp2" name='intialkm' >
											
                                            </div>

										</div>


                                        <div class="form-group">
										 <label>Standard Km</label>
											<div class="input-group">
                                               	<input type="number" class="form-control pull-right regcom" id="datepickerp2" name='standrd_km' >
											
                                            </div>

										</div>
									
									</div>	


                                    <div class="col-md-6">
                                  
                                        

                                         
										<div class="form-group">
											<label>Vehicle Model</label>
                                          
                                       
                                       <select class="text-input form-control" name="cartype" id="selectmodel">
                                    <option disabled="">Select Model</option>     
                                  </select>
										</div>

                                        


                                    <div class="form-group">
											<label>Initial  Rate</label>
											<input  type="number" class="form-control regcom sample" placeholder="Intialrate" name='intailrate'  required>
										</div>


                                        <div class="form-group">
											<label>Standard Rate(Above KM)</label>
											<input  type="number" class="form-control regcom sample" placeholder="standardrate" name='standardrate'  required>
										</div>

                                       
										


									
									
										
									<!-- <div class="form-group">
										<label>Pickup Address</label>
										<input  type="text" class="form-control regcom sample" placeholder="Pickup Destination" name='pickup_address' id="pickup_address" required>
									</div>
									<div class="form-group">
										<label>Drop Address</label>
										<input  type="text" class="form-control regcom sample" placeholder="Drop Destination" name='drop_address' id="drop_address" required>
									</div> -->

								
									
								
										
										
									
									</div>
                                 
                                            <div class="form-group">

                                            <input type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd">
                                            <button type="reset" class="btn btn-primary">Reset</button>
                                        </div>
                                    </div>
								</div>
								</form>	
								<!-- -->
							</div>
                        </div>
                    </div>
<!-- 
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Id</th>
												<th>Vehical Type </th>
                                                <th>Vehical Model </th>
                                                <th>Initail Km</th>
                                                <th>Initial Rate</th>
                                                <th>Standard Rate</th>
												<th>Status</th>
									
												
                                            </tr>
                                        </thead>
                                        <?php $userdetails =array();
										$query1 = $this->db->query("SELECT * FROM cabdetails");
										$userdetails  = $query1->result_array('driver_details');
										?>
										<tbody>
										<?php  $i=0;
										if(isset($userdetails) && $userdetails!=null){
										foreach($userdetails as $car_dtls){ 

                                        
										
										
											$i++; ?>
										<tr class="odd gradeX" >
											<td class="center"> <?php echo $car_dtls['id'];?></td>

                                            <?php 
                                            
                                            if($car_dtls['car_categories']=='1'){?>
                                            
                                        
                                            
											<td class="center">Bike</td>

                                            <?php } else {?>
                                                <td class="center">Car</td>
                                                <?php } ?>

                                                <td class="center"> <?php echo $car_dtls['cartype'];?></td>


                                                <td class="center"> <?php echo $car_dtls['intialkm'];?></td>

                                                <td class="center"> <?php echo $car_dtls['intailrate'];?></td>

                                                <td class="center"> <?php echo $car_dtls['standardrate'];?></td>

										
											 <td class="center"><a href="<?php echo base_url();?>admin/edit_model/<?php echo $car_dtls['id'];?>">
											<i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $car_dtls['id'];?>" class="delete">
											<i class="fa fa-trash-o "></i></a>
											</td> 
										</tr>
										 <?php } 
										}else{ ?>
										<tr class="odd gradeX"> 
											<td class="center" colspan="6">No data available. </td>
										</tr>		
										<?php  	} ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
					</div> -->
				</div>
			</div>			

<script src="<?php echo base_url();?>assets/js/validation.js"></script>
              
<script type="text/javascript">
$(document).on('change','#signup-username',function() {
    if($(this).val() == 'add_new') {
        $('.add_user').show();
    } else {
        $('.add_user').hide();
    }
})
$("#user_reg").validate({
	rules: {
		username: "required",
		pickup_area: "required",
		drop_area: "required", 
		drop_area: "required", 
		pickup_area: "required", 
		drop_area: "required", 
		distance: "required", 
		pickup_date: "required", 
		pickup_time: "required", 
		taxi_type: "required", 
		amount: "required", 
		area: "required", 
		landmark: "required", 
		pickup_address: "required", 
		assigned_for: "required",
	},submitHandler: function (form) {
		
                var username = $('#signup-username').val();
                parea = $('#autocomplete').val();
                darea = $('#autocomp').val();
                pdate = $('#datepickerp2').val();
                ptime = $('.times').val().match(/^([012]?\d):([0-6]?\d)\s*(a|p)m$/i);
                paddress = $('#pickupadd').val();
                car = $('#car').val();
                driver = $('#assigned').val();
                if (!username) {

                    $("#signup-username").addClass('error-admin');
                    $("#signup-username").focus();
                    return false;
                }
                if (username == "") {

                    alert("Please Select user");
                    return false;
                }

                if (!parea) {

                    $('#autocomplete').addClass('error-admin');
                    $('#autocomplete').focus();
                    return false;
                }
                if (!darea) {

                    $("#autocomp").addClass('error-admin');
                    $("#autocomp").focus();
                    return false;
                }

                if (!pdate) {

                    $("#datepickerp2").addClass('error-admin');
                    $("#datepickerp2").focus();
                    return false;
                }


                if (!ptime) {

                    $(".times").addClass('error-admin');
                    $(".times").focus();
                    return false;
                }
                if (car == "0") {

                    alert("Please Select car");
                    return false;
                }
                if (driver == "") {
                    alert("Please Select driver");
                    return false;
                }
                //var value =$("#user_reg").serialize() ;
                var pickup_area = $("#autocomplete").val();
                var drop_area = $("#autocomp").val();
                var username = $('#signup-username').val();
                var pickup_date = $("#datepickerp2").val();
                var purpose = "Point to Point Transfer";
                var taxi_type = $("#car").val();
                var area = $("#area").val();
                var landmark = $("#landmark").val();
                var pickup_address = $("#pickup_address").val();
                var drop_address   = $('#drop_address').val();
                var assigned_for = $("#assigned").val();
                var pickup_time = $(".times").val();
                var amount = $('#amnt').val();
                var distance = $('#dist').val();

                $.ajax({
                    url: '<?php echo base_url();?>admin/admin_book',
                    method: 'post',
                    data: {
                        'cust_username': $('#cust_username').val(),
                        'cust_email': $('#cust_email').val(),
                        'cust_mobile_no': $('#cust_mobile_no').val(),
                        'amount': amount,
                        'distance': distance,
                        'username': username,
                        'taxi_type': taxi_type,
                        'purpose': purpose,
                        'assigned_for': assigned_for,
                        'pickup_area': pickup_area,
                        'pickup_date': pickup_date,
                        'drop_area': drop_area,
                        'pickup_time': pickup_time,
                        'area': area,
                        'landmark': landmark,
                        'taxi_type': taxi_type,
                        'drop_address':drop_address,  
                        'pickup_address': pickup_address
                    },
                    success: function(res) {
                        $(".adminuser1").show();
                        var id = res;
                        console.log("Res: " +res);
                        if (res == 1) {
                            $(".adminuser1").focus();
                            $(".adminuser1").html('<p class="error">Error!!!</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 3000);
                        } else if (res == 2) {
                            $(".adminuser1").focus();
                            $(".adminuser1").html('<p class="error">Email already registered!!!</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 3000);
                        } else if (res == 3) {
                            $(".adminuser1").focus();
                            $(".adminuser1").html('<p class="error">Mobileno already registered!!!</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 3000);
                        }  else if (res == 4) {
                            $(".adminuser1").focus();
                            $(".adminuser1").html('<p class="error">Username already registered!!!</p>');
                            setTimeout(function() {
                                $(".adminuser1").hide();
                            }, 3000);
                        }  else {
                            $(".adminuser1").focus();
                            $(".adminuser1").html('<p class="success">Added Successfully...</p>');
                            
                            setTimeout(function() {
                                $(".adminuser1").hide();
                                
                            }, 3500);
                            $('#user_reg')[0].reset();
                            console.log('<?php echo base_url('admin/invoice'); ?>' + '?id='+id);
                         //   window.location.href = '<?php echo base_url('admin/invoice'); ?>' + '?id='+id;
                        }
                    }
                });
		return false;
		}
});
 $('#car').on('change', function() {
            var car_type = $('#car').val();
            var total_km = $('#dist').val();

          
            $.ajax({
                url: '<?php echo base_url();?>admin/calcTotalAmount',
                data: {
                    'car_type': car_type,
                    'total_km': total_km
                },
                type: 'post',
                success: function(result) {
                    var res = jQuery.parseJSON(result);
                    $('#amnt').val(res.amount);


                    $.each(res.driver, function(i, value) {

                        var test = $('<option value="' + value['id'] + '">' + value['name'] + '</option>').appendTo('#assigned')
                    })
                }
            });

        });

        function Converttimeformat(time) {
            var hrs = Number(time.match(/^(\d+)/)[1]);
            var mnts = Number(time.match(/:(\d+)/)[1]);
            var format = time.substr(time.length - 2);;
            if (format == "pm" && hrs < 12) hrs = hrs + 12;
            if (format == "am" && hrs == 12) hrs = hrs - 12;
            var hours = hrs.toString();
            var minutes = mnts.toString();
            if (hrs < 10) hours = "0" + hours;
            if (mnts < 10) minutes = "0" + minutes;
            return hours;
        }

        $(document).ready(function() {

            /*$("#datepickerp2").attr("placeholder", "mm-dd-yyyy").datepicker({

                minDate: 0 //this option for allowing user to select from year range
            });*/
            $("#datepickerp2").change(function() {
                var date = $(this).val();
                $.ajax({
                    url: '<?php echo base_url();?>callmycab/timepickera',
                    data: {
                        'date': date
                    },
                    type: 'post',
                    success: function(result) {

                        $(".time_div").html(result);
                    }
                });
            });

            $('.regcom').on('change', function() {
                var a = $(this).val();
                if (a != '') {
                    $(this).removeClass('error-admin');
                } else {
                    $(this).addClass('error-admin');
                }
            });
            


            $("#useradd").click(function() {
            });
        });
</script>

<script type="text/javascript">
      $(document).ready(function() {  
         $("#cartype").on('change', function() {

	
        var level = $(this).val();
        if(level){
            $.ajax ({                
                type: 'GET',
                url: '<?php echo base_url(); ?>admin/getCategory/'+level,
                success: function(data){

                
                var obj = JSON.parse(data); 
                    if(obj.length>0){
                        $("#selectmodel option").remove();
                        $('#selectmodel').append("<option value='' >Select Model</option>");
                        for(var i=0; i<obj.length; i++){
                        $('#selectmodel').append("<option value='"+obj[i].car_model +"' >"+obj[i].    car_model+"</option>");
                        }
                    }else{
                        $("#selectmodel option").remove()
                      $('#selectmodel').append("<option value=''>Not available</option>");  
                    }
              }
            });
        }
    });

         });
  </script>
<?php  include"includes/admin-footer.php";  ?>

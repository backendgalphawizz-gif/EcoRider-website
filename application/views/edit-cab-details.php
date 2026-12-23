	<?php 




	include "includes/admin_header.php";  ?>
<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor"> Edit Point to Point Transfer</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">TD</li>
                        <li class="breadcrumb-item active">Edit </li>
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
				   <div class="taxi"></div>
                </div><!-- /.box-header -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
								<!-- -->
						   <?php   $query1 = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
                           $row11 = $query1->row('settings');
                           $mesr = $row11->measurements;
                           //$id = $_GET['idtaxi'];
                             $id	 = $this->uri->segment(3);
                           $query = $this->db->query("SELECT * FROM  cabdetails WHERE  id ='$id'");

                           $row = $query->row('cabdetails'); 
                        //  echo $this->db->last_query();
                           ?>
							        <form method="post" action="<?php echo site_url('admin/update_taxi'); ?>">
                            <div class="row">
                                <div class="col-md-6">
                                 <?php  
                                    $req="required";
                                    $styl="display:block"; 
                                    if($row->id==1){ 
                                        $styl="display:none";
                                     $req="";
                                 } ?>

                                    <div class="form-group" style="<?= $styl; ?>" <?= $req ?>>
                                        <label>Vehicle</label>

                                        <select id="cartype" class="form-control select2 " style="width: 100%; " name="car_categories" >
                                            <option value=''>Select Vehicle</option>

                                            <option value='1' <?php if($row->car_categories==1) echo 'selected="selected"'; ?>>Bike</option>
                                            <option value='2' <?php if($row->car_categories==2) echo 'selected="selected"'; ?>>Car</option>

                                        </select>


                                    </div>

                                    <div class="form-group ">
                                        <label>BASE FARE </label>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" name='base_fare' value="<?= $row->base_fare ?>">
                                              <input type="hidden" class="form-control pull-right regcom" id="" name='id' value="<?= $row->id ?>">

                                        </div>

                                    </div>


                                    <div class="form-group">
                                        <label>MINIMUM FARE</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" name='min_fare' value="<?= $row->min_fare ?>">

                                        </div>
                                    </div>

                                    <div class="form-group add_user1">
                                        <label>Cancel Charges</label>
                                        <input type="text" class="form-control regcom " oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  placeholder="Cancel Charges" name='cancellation_charges' id="cancellation_charges" value="<?= $row->cancellation_charges ?>" required  >
                                    </div>


                                    <div class="form-group add_user1">
                                        <label>Tax</label>
                                        <input type="text" class="form-control regcom " oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  placeholder="Cancel Charges" name='taxes' id="taxes" value="<?= $row->taxes ?>" required  >
                                    </div>


                                </div>


                                <div class="col-md-6">




                                    <div class="form-group" id="divShow" style="<?= $styl; ?>">
                                        <label>Vehicle Model</label>


                                        <select class="text-input form-control" name="cartype" id="selectmodel"  required >
                                            <option >Select Model</option>
                                            <?php
                                            
                                     $result = $this->db->query('SELECT * FROM `car_model` WHERE car_type_id =2')->result_array();
                                     if(!empty( $result)){
                                         foreach($result as $val){
                                            ?>
                                     <option value="<?= $val['id'] ?>" <?php if($row->cartype==$val['id']) echo 'selected="selected"'; ?>><?= $val['car_model'] ?></option>

                                        <?php } }?>
                                        </select>
                                    </div>




                                    <div class="form-group add_user1">
                                        <label>RATE PER KM</label>
                                        <input type="number" class="form-control regcom sample" placeholder="Intialrate" name='rate_per_km' required value="<?= $row->rate_per_km ?>">
                                    </div>


                                    <div class="form-group add_user1">
                                        <label>RIDE TIME (2/min)</label>
                                        <input type="number" class="form-control regcom sample" placeholder="standardrate" name='ride_min_amo' required value="<?= $row->ride_min_amo ?>">
                                    </div>


                                    <div class="form-group add_user1">
                                        <label>Admin Commision</label>
                                        <input type="text" class="form-control regcom " oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  placeholder="Admin Commision" name='admin_commission' id="cancellation_charges" value="<?= $row->admin_commission ?>" required  >
                                    </div>

                                    <!-- <div class="form-group add_user1" style="display:none;">
                                        <label>TAXES</label>
                                        <input type="number" class="form-control regcom sample" id="num" placeholder="standardrate" name='taxes' required value="<?= $row->taxes ?>">
                                    </div> -->

                          </div>
                          <div class="col-md-6">
                                <div class="form-group">

                                    <input type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd">
                                    <button type="reset" class="btn btn-primary">Reset</button>
                                </div>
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
$("#signupForm").validate({
	submitHandler: function (form) {
	var intialkm2 = $('#intialkm2').val();
	intailrate = $('#intailrate').val();
	standardrate = $('#standardrate').val();
	if (!intialkm2) {

		$("#intialkm2").addClass('error-admin');
		$("#intialkm2").focus();
		return false;
	}
	if (!intailrate) {
		$("#intailrate").addClass('error-admin');
		$("#intailrate").focus();
		return false;
	}
	if (!standardrate) {
		$("#standardrate").addClass('error-admin');
		$("#standardrate").focus();
		return false;
	}
	var value = $("#signupForm").serialize();
	$.ajax({
		url: '<?php echo base_url();?>admin/update_taxi',
		type: 'post',
		data: value,
		success: function (res) {
			$(".taxi").show();
			console.log(res);
			if (res == 1) {
				$(".taxi").html('<p class="success">Update Successfully</p>');
				setTimeout(function () {
					$(".taxi").hide();
				}, 1500);
				window.location.href = "<?php echo base_url();?>index.php/admin/taxi_view";
			} else if (res == 2) {
				$(".taxi").html('<p class="error">Car Type Exists</p>');
				setTimeout(function () {
					$(".taxi").hide();
				}, 1500);
			} else {
				$(".taxi").html('<p class="error">Errorr </p>');
				setTimeout(function () {
					$(".taxi").hide();
				}, 1500);
			}
		}
	});		
	}
});
$(document).ready(function () {
	$('#intialkm2').on('change', function () {
		var a = $(this).val();

		var km = "<?php echo $row11->measurements; ?>";
		$('.intrate').html('Intial ' + a + km + ' Rate');
	});
	$('.regcom').on('change', function () {
		var a = $(this).val();
		if (a != '') {
			$(this).removeClass('error-admin');
		} else {
			$(this).addClass('error-admin');
		}
	});
	$(".regcom").on("keydown", function (e) {
		return e.which !== 32;
	});

	$('.regcome').keyup(function () {
		var yourInput = $(this).val();
		re = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
		var isSplChar = re.test(yourInput);
		if (isSplChar) {
			var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
			$(this).val(no_spl_char);
		}
	});
	$('#intialkm2').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#intailrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#standardrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
});


 
    $(document).ready(function() {
        $("#cartype").on('change', function() {


            var level = $(this).val();

                 if(level==2){
                        $('#divShow').show(); 
                 }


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
     function codeAddress() {
     	var level=  $('#cartype').val();

            if(level==2){
                        $('#divShow').show(); 
                 }
        }
        window.onload = codeAddress;

</script>
<script>
    $(document).on('input', "#num", function () {
        
     if ($(this).val().length > 2) {
         $(this).val($(this).val().slice(0, 2));
     }
});
</script>
<?php  include"includes/admin-footer.php";  ?>

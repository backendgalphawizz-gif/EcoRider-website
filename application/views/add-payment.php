<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
<style>
    .ui-timepicker-wrapper {
        height: 160px !important;
    }

    .timepicker {
        width: 450px;
    }
    .form-group.add_user1 {
    display: inline-block;
    width: 100%;
}
</style>
<div class="page-wrapper">

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Add Payement Transcation</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">ABD</li>
                <li class="breadcrumb-item active">Taxi</li>
            </ol>
        </div>
    </div>
    <?php $query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
    $row = $query->row('settings');
    if ($row->places == 'google') { ?>


        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAzWKOX71IubaSG0BhDPsPermCzIuZaOHs&libraries=places&callback=initAutocomplete&sensor=false" async defer>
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
                        url: '<?php echo base_url(); ?>admin/getDistance',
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

    <?php } else { ?>

        <script type="text/javascript">
            $(document).ready(function() {
                $(".auto-place").autocomplete({
                    source: '<?php echo base_url(); ?>admin/auto_places',
                    minLength: 1
                });
            });
        </script>
    <?php } ?>
    <input type='hidden' value='<?php echo $row->country; ?>' id='countryin'>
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
                    <div class="card-body Payable_amt">
                        <!-- -->
               
                        <form method="post" action="<?php echo site_url('admin/send_payment'); ?>">
                <?php if(isset($pending) && $pending=='1'){ ?>
                    <input type="hidden" class="form-control pull-right regcom" id=""  name='pending' value="<?php echo $pending;?>">
                    <input type="hidden" class="form-control pull-right regcom" id=""  name='tid' value="<?php echo $this->uri->segment(4);?>">
            

                    <?php } ?>
                     
                <!--         <p><?php echo $_GET['amount']?></p> -->
                            <div class="row">
                             
                              
                            <div class="col-md-6 ">
                                    <div class="form-group add_user1">
                                        <label>Driver Name</label>

                                        <!-- <select id="cartype" class="form-control select2 " style="width: 100%;" name="car_categories" required>
                                            <option value=''>Select Vehicle</option>

                                         
                                            <option value='2'>Car</option>

                                        </select> -->

                                        <input type="tesxt" class="form-control pull-right regcom" id=""  name='driver_name' value="<?php echo $res[0]->user_name;?>">

                                    </div>
                                    <input type="hidden" class="form-control pull-right regcom" id=""  name='driver_id' value="<?php echo $res[0]->id;?>">


                                    <input type="hidden" class="form-control regcom sample" placeholder="Account Number" name='account_number' value="<?php echo $res[0]->account_number?>">


                                    <div class="form-group ">
                                        <label>Driver Phone </label>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" placeholder="Driver Phone" name='driver_phone' value="<?php echo $res[0]->phone;?>" required>

                                        </div>

                                    </div>


                                    <div class="form-group">
                                        <label>Bank Name</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control pull-right regcom" id="" name='bank_name' value="<?php echo $res[0]->bank_name;?>" required>

                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="form-group add_user1">
                                        <label>Account Number</label>
                                        <input type="text" class="form-control regcom sample" placeholder="Account Number" name='account_number' value="<?php echo $res[0]->account_number?>" required>
                                    </div>

                                    <div class="form-group add_user1">
                                        <label>IFSC Code </label>
                                        <input type="text" class="form-control regcom sample" placeholder="IFSC" name='ifsc_code' value="<?php echo $res[0]->ifsc_code?>" required>
                                        <input type="hidden" class="form-control regcom sample" placeholder="IFSC" name='driver_id' value="<?php echo $res[0]->id?>">

                                    </div>


                                    <div class="form-group add_user1">
                                        <label>Total Amount</label>
                                        <input type="text" class="form-control regcom sample" placeholder="amount" name='amount' value="<?php echo $_GET['amount']?>" id="myTextbox1" readonly>
                                    </div>


                                    <div class="form-group add_user1">
                                        <label>Payable Amount</label>
                                        <input type="number" id="num1" class="form-control regcom sample" placeholder="Amount" name='t_amount'  >
                                    </div>

                                        

                                        
                                 















                                </div>

                                <div class="form-group">

                                    <input type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd">
                                    <button type="reset" class="btn btn-primary">Reset</button>
                                </div>

                        </form>
                    </div>
                </div>
                <!-- -->
            </div>
        </div>
    </div>

   <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive m-t-40">
                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Driver Name </th>
                                <th>Account Number </th>
                                <th>Bank Name</th>
                                <th>Driver Phone</th>
                                <th>IFSC Code</th>
                                <th>Transfer Amount</th>
                                <th>Status</th>
                                <th>Date</th>


                            </tr>
                        </thead>
                        <?php $userdetails = array();
                        $query1 = $this->db->query("SELECT * FROM transaction where driver_id='".$res[0]->id."' ");
                        $userdetails  = $query1->result_array('transaction');
                        ?>
                        <tbody>
                            <?php $i = 1;
                            if (isset($userdetails) && $userdetails != null) {
                               
                                foreach ($userdetails as $car_dtls) {

                                      


                                   ?>
                                    <tr class="odd gradeX">
                                        <td class="center"> <?php echo $i; ?></td>

                                     

                                        <td class="center"> <?php echo $car_dtls['driver_name']; ?></td>


                                        <td class="center"> <?php echo $car_dtls['account_number']; ?></td>

                                        <td class="center"> <?php echo $car_dtls['bank_name']; ?></td>

                                        <td class="center"> <?php echo $car_dtls['driver_phone']; ?></td>
                                        <td class="center"> <?php echo $car_dtls['ifsc_code']; ?></td>
                                        <td class="center"> <?php echo $car_dtls['t_amount']; ?></td>
                                        <td class="center"><span> Transfer</span></td>
                                        <td class="center"> <?php echo $car_dtls['transfer_data']; ?></td>


                                     
                                    </tr>
                                <?php $i++; }
                            } else { ?>
                                <tr class="odd gradeX">
                                    <td class="center" colspan="6">No data available. </td>
                                </tr>
                            <?php      } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> 
</div>
</div>

<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>

<script type="text/javascript">
    $(document).on('change', '#signup-username', function() {


        if ($(this).val() == 'Rate_Per_Hour') {
            $('.add_user').show();
        } else {
            $('.add_user').hide();
        }

        if ($(this).val() == 'Fixed_Rate') {

            $('.add_user1').hide();
        } else {
            $('.add_user1').show();
        }
    })
</script>


<script type="text/javascript">
 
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


    var initialValue = $("#myTextbox1").val()
$("#myTextbox1").on("input", function() {
    if($("#myTextbox1").val() > initialValue) {
        $("#myTextbox1").val(initialValue);
    }
});
</script>
<script>
    $(document).on('input', "#num", function () {
        
     if ($(this).val().length > 2) {
         $(this).val($(this).val().slice(0, 2));
     }
});
  /*  $(document).on('input', "#num1", function () {
        
     if ($(this).val().length > 2) {
         $(this).val($(this).val().slice(0, 2));
     }
});*/


    $('#num1').keyup(function(){
        var amo= "<?php echo $_GET['amount']?>";
  if ($(this).val() > <?php echo $_GET['amount']?>){
    // alert("No numbers above "+amo);
    $(this).val('<?php echo $_GET['amount']?>');
  }
});
</script>
<?php include "includes/admin-footer.php";  ?>
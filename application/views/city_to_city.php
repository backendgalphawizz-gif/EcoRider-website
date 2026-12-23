    <?php include "includes/admin_header.php";  ?>
    <script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
    <style>
    .ui-timepicker-wrapper {
        height: 160px !important;
    }

    .timepicker {
        width: 450px;
    }
    </style>
    <div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Inter City</h3>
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
                    <div class="card-body">
                        <!-- -->
                        <form method="post" action="<?php echo site_url('admin/add_city_setup'); ?>">
                            <div class="row">
                                <div class="col-md-6">
                             
                                    <div class="form-group">
                                        <label>Pickup City</label>
                                        <select class="form-control select2 " style="width: 100%;" name="pick_city" required>
                                            <option value=''>Select City</option>
                                            <?php foreach ($city as $key => $value) { ?>
 
                                            <option value='<?php echo $value['name'];?>'><?php echo $value['name'];?></option>
                                            <?php  }?>
                                        </select>
                                    </div>

                            


                                          <div class="form-group">
                                    <label>TAXES(%)</label>
                                        <div class="input-group">
                                        <input type="number" class="form-control regcom sample" placeholder="TAXES" name='taxes' id="num" value="0" min="0">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Admin Commission</label>
                                        <div class="input-group">
                                            <input type="number" placeholder="Admin Commission" class="form-control pull-right regcom" id="" name='admin_commission' min="0" >
                                        </div>
                                    </div>
                               
                                </div>
                                
                            


                                <div class="col-md-6">
                                <div class="form-group">
                                        <label>Drop City</label>
                                        <select class="form-control select2 " style="width: 100%;" name="drop_city" required>
                                            <option value=''>Select City</option>
                                            <?php foreach ($city as $key => $value) { ?>
 
                                            <option value='<?php echo $value['name'];?>'><?php echo $value['name'];?></option>
                                            <?php  }?>
                                        </select>
                                </div>

                                    <div class="form-group">
                                        <label> Cancel charges</label>
                                        <div class="input-group">
                                            <input type="number" placeholder="Cancel charges" class="form-control pull-right regcom" id="" name='cancellation_charges' min="0" >
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Fixed Amount</label>
                                        <div class="input-group">
                                            <input type="number" placeholder="Fixed Amount" class="form-control pull-right regcom" id="" name='fixed_amount' min="0" require >
                                        </div>
                                    </div>
                               

                              


                          

                                <div class="col-6">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd">
                                        <button type="reset" class="btn btn-primary">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- -->
            </div>
        </div>
    </div>

    <div class="col-12 bottom_pagination">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive m-t-40">
                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Pick City</th>
                                <th>Drop City</th>
                                <th>Fixed Amount</th>
                                <th>Taxes</th>
                                <th>Cancel charges</th>
                                <th>Admin Commision</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <?php $userdetails = array();
                        $query1 = $this->db->query("SELECT * FROM city_setup ");
                        $userdetails  = $query1->result_array('driver_details');
         
                        ?>
                        <tbody>
                            <?php $i = 1;
                            if (isset($userdetails) && $userdetails != null) {
                               
                                foreach ($userdetails as $car_dtls) {

                                   ?>
                                    <tr class="odd gradeX">
                                        <td class="center"> <?php echo $i; ?></td>

                                  

                                        <td class="center"> <?php echo $car_dtls['pic_location']; ?></td>

                                        <td class="center"> <?php echo $car_dtls['drop_location']; ?></td>

                                        <td class="center"> <?php echo $car_dtls['fixed_amount']; ?></td> 
                                         <td class="center"> <?php echo $car_dtls['taxes']; ?></td>

                                        <td class="center"> <?php echo $car_dtls['cancellation_charges']; ?></td>
                                        <td class="center"> <?php echo $car_dtls['admin_commission']; ?></td>
                                        <td class="center"><a href="<?php echo base_url(); ?>admin/edit_city_setup/<?php echo $car_dtls['id']; ?>">
                                                <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;
                                                <?php if($car_dtls['id'] != 1) : ?>
                                                    <a href="<?php echo base_url(); ?>admin/delete_city_setup/<?php echo $car_dtls['id']; ?>" title="delete" class="delete"  onclick="return confirm('Are you sure delete?')">
                                                    <i class="fa fa-trash-o "></i></a>
                                                <?php endif; ?>
                                        </td>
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
    </script>
    <script>
    $(document).on('input', "#num", function () {
        
     if ($(this).val().length > 2) {
         $(this).val($(this).val().slice(0, 2));
     }
    });
    </script>

    <script src="https://maps.google.com/maps/api/js?libraries=places&amp;key=AIzaSyCHFEe9xv9B5LZRW4JME4T68fyQgIm2hII"></script>

    <script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
    <script>
        function initialize() {
          var input = document.getElementById('searchTextField');
          var autocomplete = new google.maps.places.Autocomplete(input);
            google.maps.event.addListener(autocomplete, 'place_changed', function () {
                var place = autocomplete.getPlace();
             //   alert(place.geometry.location.lat());
                //document.getElementById('city2').value = place.name;
                 $("#cityLat").val(place.geometry.location.lat());
              $("#cityLng").val(place.geometry.location.lng());
            });
        }
        google.maps.event.addDomListener(window, 'load', initialize);
    </script>
    <script>
    $(document).on('input', "#number", function () {
        
     if ($(this).val().length > 2) {
         $(this).val($(this).val().slice(0, 2));
     }
    });
    </script>

    <script src="https://maps.google.com/maps/api/js?libraries=places&amp;key=AIzaSyCHFEe9xv9B5LZRW4JME4T68fyQgIm2hII"></script>

    <script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
    <script>
        function initialize() {
          var input = document.getElementById('searchTextField1');
          var autocomplete = new google.maps.places.Autocomplete(input);
            google.maps.event.addListener(autocomplete, 'place_changed', function () {
                var place = autocomplete.getPlace();
             //   alert(place.geometry.location.lat());
                //document.getElementById('city2').value = place.name;
                 $("#cityLat1").val(place.geometry.location.lat());
              $("#cityLng1").val(place.geometry.location.lng());
            });
        }
        google.maps.event.addDomListener(window, 'load', initialize);
    </script>
    <script>
    $(document).on('input', "#number", function () {
        
     if ($(this).val().length > 2) {
         $(this).val($(this).val().slice(0, 2));
     }
    });
    </script>
    <?php include "includes/admin-footer.php";  ?>
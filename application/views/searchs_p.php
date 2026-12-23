<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>

<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor"> Add Surge</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">Cabs</li>
                <li class="breadcrumb-item active">Add Surge</li>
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
            <div class="panel-heading">




                <!-- /.box-header -->
                <?php
                if (($this->session->flashdata('item'))) {
                    $message = $this->session->flashdata('item');
                ?>
                    <div id="mess" class="<?php echo $message['class']; ?>"><?php echo $message['message']; ?></div>
                <?php
                } else {
                }

                date_default_timezone_set("Asia/Calcutta");

                
                $current_date=date("Y-m-d");

                $current_time=date("H:i:s");
              //  print_r($current_time);die;
         
                $sql_clos = $this->db->query("SELECT *, CASE WHEN ('".$current_time."' BETWEEN rest.start_time AND rest.end_time AND rest.`tue_status` = 'Open') THEN 'Open' ELSE 'CLOSED' END as final_status FROM surge_charge as rest");
                $clo =    $sql_clos->result_array();

              
    
                
                foreach ($clo as $row_up) {
                  
                    if ($row_up['date'] == date("Y-m-d")) {
                      
                 
                        if ($row_up['final_status'] == "CLOSED") {

                            $sta = array("is_active" => 0);
                            $whr = array("id" => $row_up['id']);
                            $this->db->where($whr);
                            $this->db->update("surge_charge", $sta);
                            
                            
          

                        }
                        if ($row_up['final_status'] == "Open") {

                            $sta = array("is_active" => 1);
                            $whr = array("id" => $row_up['id']);
                            $this->db->where($whr);
                            $this->db->update("surge_charge", $sta);


                            $q = $this->db
                                ->select('*')
                                ->where('id', $row_up['id'])
                                ->get('surge_charge')->result_array();

                            $latitude = $q[0]['lat'];
                            $longitude = $q[0]['lang'];
                            $location = $q[0]['location'];
                            $radius = $q[0]['radius'];
                            $delivery_type = $q[0]['vehicle_type'];
                            $notify_all = $q[0]['notify_all'];

                            if ($notify_all == '1') {
                                $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
  FROM `driver_details` `u`WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`=$delivery_type
  
  ORDER BY `u`.`id` DESC";
                                $query = $this->db->query($sql);
                                $user_Data = $query->result_array();



                                foreach ($user_Data as $user_val) {


                                    $fcm_ids = $user_val['device_id'];

                                    $id = $user_val['id'];


                                    $name = $user_val['name'];

                                    $title = 'Surge Activate';
                                    $msg = "Hello $name Surge Is Activate";
                                    $fcmMsg = array(
                                        'title' => $title,
                                        'body' => $msg,
                                        "sound" => "test.mp3",

                                        'android' => array(
                                            'channelId' => 'high_importance_channel',
                                            'importance' => 'high',
                                            'priority' => 'high',
                                        ),


                                    );
                                    $noti = array("title" => $title, "message" => $msg, "driver_id" =>$id, 'address' =>$location,"user_id"=>'0',"booking_id"=>'0',"read_unread"=>'0',"delete_status"=>'0');
                                    $this->db->insert("notification_message", $noti);
                                    $this->load->model('Model_admin', 'home');
                                    // print_r($data_book);
                                    $this->home->send_notification_new($fcmMsg, $fcm_ids, $user_val);
                                }
                            } else {
                                $sql = "SELECT *, ( 6371 * acos ( cos ( radians($latitude) ) * cos( radians(u.latitude) ) * cos( radians(u.longitude ) - radians($longitude) )+ sin ( radians($latitude) ) * sin( radians(u.latitude) )) ) AS distance
FROM `driver_details` `u`WHERE `u`.`is_active` = 1 and  `u`.`online_ofline`=1  and  `u`.`car_type`=$delivery_type
HAVING `distance` <= $radius
ORDER BY `u`.`id` DESC";


                                $query = $this->db->query($sql);
                                $user_Data = $query->result_array();

                                   // print_r($this->db->last_query());die;
                                foreach ($user_Data as $user_val) {


                                    $fcm_ids = $user_val['device_id'];

                                    $id = $user_val['id'];


                                    $name = $user_val['name'];

                                    $title = 'Surge Activate';
                                    $msg = "Hello $name Surge Is Activate";
                                    $fcmMsg = array(
                                        'title' => $title,
                                        'body' => $msg,
                                        "sound" => "test.mp3",

                                        'android' => array(
                                            'channelId' => 'high_importance_channel',
                                            'importance' => 'high',
                                            'priority' => 'high',
                                        ),


                                    );
                                    $noti = array("title" => $title, "message" => $msg, "driver_id" => $id, 'address' => $location);
                                    $this->db->insert("notification_message", $noti);
                                    $this->load->model('Model_admin', 'home');
                                    // print_r($data_book);
                                    $this->home->send_notification_new($fcmMsg, $fcm_ids, $user_val);
                                }
                            }
                        }
                    }
                    else{

                    $sta=array("is_active"=>0);
                    $whr=array("id"=>$row_up['id']);
                    $this->db->where($whr);
                    $this->db->update("surge_charge",$sta);


                    }

                }




                ?>
            </div>
            <!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <!-- -->
                        <?php if ($this->session->flashdata('message_name')) { ?>
                            <div class="alert alert-danger" id="selector">
                                <?= $this->session->flashdata('message_name');
                                                        ?>
                            </div>
                        <?php } ?>
                         <?php if ($this->session->flashdata('message_name1')) { ?>
                            <div class="alert alert-success" id="selector">
                                <?= $this->session->flashdata('message_name1');
                                                        ?>
                            </div>
                        <?php } ?>
                        <form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/insert_search'); ?>" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group ">
                                        <label>Select Vehicle</label>
                                        <select class="form-control" style="width: 100%;" name="vehicle_type">
                                            <option value='1'>Bike</option>
                                            <option value='2'>Car</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Location</label>
                                        <textarea type="text" class="form-control" id="searchTextField" autocomplete="on" placeholder="Enter Address" name="location" required></textarea>
                                        <input name="lat" type="hidden" class="form-control" id="cityLat" required>
                                        <input name="lang" type="hidden" class="form-control" required id="cityLng">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Date</label>
                                        <input type="date" id="minDate" class="form-control " name="date" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Start Time</label>
                                        <input name="start_time" type="time" id="txtStartTime" class="form-control " required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>End Time</label>
                                        <input name="end_time" type="time" id="txtEndTime" class="form-control " required>
                                        <p id="demo" style="color: red;"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Percent(%)</label>
                                        <input name="amount" type="number" id="number" class="form-control " required min="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Radius (KM)</label>
                                        <input name="radius" type="number" class="form-control " required min="1">
                                    </div>
                                </div>






                                <div class="col-md-6">
                                    <div class="form-group">

                                        <input name="notify_all" type="checkbox" class="form-control " value="1">
                                        <label>Notify All Drivers</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                    <!-- -->
                </div>
            </div>
        </div>

        <script type="text/javascript">
            $("#number").on('click', function(event) {
                var strStartTime = document.getElementById("txtStartTime").value;
                var strEndTime = document.getElementById("txtEndTime").value;
                var startTime = new Date().setHours(GetHours(strStartTime), GetMinutes(strStartTime), 0);
                var endTime = new Date(startTime)
                endTime = endTime.setHours(GetHours(strEndTime), GetMinutes(strEndTime), 0);
                if (startTime > endTime) {
                    document.getElementById("demo").innerHTML = "Start Time is greater than end time";
                }

            });

            function GetHours(d) {
                var h = parseInt(d.split(':')[0]);
                if (d.split(':')[1].split(' ')[1] == "PM") {
                    h = h + 12;
                }
                return h;
            }

            function GetMinutes(d) {
                return parseInt(d.split(':')[1].split(' ')[0]);
            }
        </script>
        <div class="row">
            <div class="col-md-12">
                <div class="card searge_tbl">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table id="example233" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>Vehicle Type</th>
                                        <th>Location</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Radius</th>
                                        <th>Percent(%)</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>


                                    </tr>
                                </thead>
                                <?php $query1 = $this->db->query("SELECT * FROM  surge_charge order by id desc");




                                ?>

                                <tbody>
                                    <?php $i = 1;
                                    foreach ($query1->result_array('search ') as $row1) {

                                       // print_r($this->db->last_query());die;


                                    ?>
                                        <tr class="odd gradeX">
                                            <td class="center"> <?php echo $i; ?></td>
                                            <td class="center"> <?= $row1['vehicle_type'] == 1 ? 'Bike' : 'Car'; ?></td>
                                            <td class="center"> <?php echo $row1['location']; ?></td>
                                            <td class="center"> <?php echo $row1['start_time']; ?></td>
                                            <td class="center"> <?php echo $row1['end_time']; ?></td>
                                            <td class="center"> <?php echo $row1['radius']; ?></td>
                                            <td class="center"> <?php echo $row1['amount']; ?></td>
                                            <td class="center"> <?php if (date('d-m-Y', strtotime($row1['created_date'])) != "30-11--0001") {
                                                                    echo  date('d-m-Y', strtotime($row1['date']));
                                                                } ?></td>

                                            <td class="center">
                                                <?php
                                                $table = 'surge_charge';
                                                $field = 'is_active';
                                                $idField = 'id';
                                                $urls = base_url('admin/updateStatus12');

                                                if ($row1['is_active'] == '1') {
                                                    $succ_msg = "Deactivated";
                                                ?>
                                                    <a class="btn btn-primary waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['id'] ?>','<?= $row1['is_active'] ?>','<?= $urls ?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Active">Active</a>
                                                <?php   } else {
                                                    $succ_msg = 'Activated';
                                                ?>

                                                    <a class="btn btn-danger waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['id'] ?>','<?= $row1['is_active'] ?>','<?= $urls ?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Deactive">Deactive</a>
                                                <?php   }
                                                ?>
                                            </td>


                                            <!-- <td class="center"><a href="<?php echo base_url(); ?><?php echo $row1->id; ?>">
                                               <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="" title="<?php echo $$row1->id; ?>" class="">
                                               <i class="fa fa-trash-o "></i></a>
                                               </td>

    -->

                                            <td class="center"><a href="<?php echo base_url(); ?>admin/edit_search?id2=<?php echo $row1['id']; ?>"><i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;
                                                <!-- <a href="" title="Delete" class="delete" onclick="return confirm('Are you sure delete?')"><i class="fa fa-trash-o "></i></a> -->
                                                <a href="<?php echo base_url(); ?>admin/search_delete/<?php echo $row1['id']; ?>" title="Delete" onclick="return confirm('Are you sure delete?')"><i class="fa fa-trash-o "></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php $i++;
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
<script>
    $("#SignupForm").validate({
        rules: {
            car_type: "required",
            name: "required",
        }
    });


    $(document).on('click', " .delete", function() {
        var r = confirm("Are you sure want to delete the surge details ");
        if (r == true) {
            var th = $(this);
            var id = $(this).attr('title');
            $.ajax({
                url: '<?php echo base_url(); ?>admin/search_delete',
                type: 'post',
                data: {
                    'id': id
                },
                success: function(cancel) {
                    console.log(cancel);
                    if (cancel == 1) {
                        th.hide();
                        location.reload();
                    } else {
                        alert("Error: Record Not Deleted.");
                    }
                }
            });
        }
    });
</script>
<script src="https://maps.google.com/maps/api/js?libraries=places&amp;key=AIzaSyBRnd5Bpqec-SYN-wAYFECRw3OHd4vkfSA"></script>

<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
<script>
    function initialize() {
        var input = document.getElementById('searchTextField');
        var autocomplete = new google.maps.places.Autocomplete(input);
        google.maps.event.addListener(autocomplete, 'place_changed', function() {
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
    $(document).on('input', "#number", function() {

        if ($(this).val().length > 2) {
            $(this).val($(this).val().slice(0, 2));
        }
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script type="text/javascript">
    function sweetalert(ids, status, urls, table, field, suc_msg, idField = '') {
        var suc_msg = (suc_msg != '') ? suc_msg : '';

        swal({
            title: "Do you want to change status?",
            type: "warning",
            showCancelButton: true,
            cancelButtonText: "Cancel",
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes change it",
            closeOnConfirm: false,
        }, function() {
            if (status == '1') {
                swal("Deactive!", "Surge status has been inactivated.", "success");
            } else {
                swal("Active!", "Surge status has been activated.", "success");
            }
            // swal(suc_msg, 'Status change success', 'Success');
            var formData = {
                'ids': ids,
                'status': status,
                'idField': idField,
                'table': table,
                'field': field,
            };
            $.ajax({
                type: 'POST',
                url: urls,
                dataType: 'json',
                async: false,
                data: formData,
                success: function(data) {
                    if (data.isSuccess == true) {
                        window.location.href = window.location.href;
                    } else {
                        // failed condition code here
                    }
                },
            });
        });
    }
    $(document).ready(function() {
        var today = new Date().toISOString().split('T')[0];
        $("#minDate").attr('min', today);
    });

    var timeto = $('#timeto').val();
    var timefrom = $('#timefrom').val();
</script>
<?php include "includes/admin-footer.php";  ?>
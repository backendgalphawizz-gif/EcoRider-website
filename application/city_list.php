<?php include "includes/admin_header.php"; ?>

<?php 

date_default_timezone_set("Asia/Calcutta");

                
$current_date=date("Y-m-d");

$current_time=date("H:i:s");
//  print_r($current_time);die;

$sql_clos = $this->db->query("SELECT *, CASE WHEN ('".$current_date."' BETWEEN rest.start_date AND rest.end_date AND rest.`is_active` = '1') THEN '1' ELSE '0' END as final_status FROM incentive_add as rest");
$clo =    $sql_clos->result_array();


foreach ($clo as $row_up) {
                  

    if ($row_up['end_date'] >= date("Y-m-d")) {
 
     
        if ($row_up['final_status'] == "0") {

            $sta = array("is_active" => 0);
            $whr = array("id" => $row_up['id']);
            $this->db->where($whr);
            $this->db->update("incentive_add", $sta);
            
            


        }
        if ($row_up['final_status'] == "1") {

            $sta = array("is_active" => 1);
            $whr = array("id" => $row_up['id']);
            $this->db->where($whr);
            $this->db->update("incentive_add", $sta);

    }
}
else{

    $sta=array("is_active"=>0);
    $whr=array("id"=>$row_up['id']);
    $this->db->where($whr);
    $this->db->update("incentive_add",$sta);


    }
}
?>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
<style>
    .btn-group label {
        color: #000000 !important;
        margin-bottom: 0px;
    }

    .select_view .btn-group,
    .select_view .btn-group-vertical {
        position: relative;
        display: inline-block;
        vertical-align: middle;
        width: 100% !important;
    }

    .select_view button.multiselect.dropdown-toggle.btn.btn-default {
        width: 100% !important;
        margin-bottom: 15px;
        height: 42px;
    }

    .select_view span.multiselect-selected-text {
        float: left;
    }

    .select_view .dropdown-toggle::after {
        display: inline-block;
        width: 0;
        height: 0;
        margin-left: 0.255em;
        vertical-align: 0.255em;
        content: "";
        border-top: 0.3em solid;
        border-right: 0.3em solid transparent;
        border-bottom: 0;
        border-left: 0.3em solid transparent;
        float: right;
        margin-top: 8px;
    }

    ul.multiselect-container.dropdown-menu.show {
        transform: translate3d(0px, 32px, 0px) !important;
    }

    .dropdown-menu>.active>a,
    .dropdown-menu>.active>a:focus,
    .dropdown-menu>.active>a:hover {
        color: #fff;
        text-decoration: none;
        background-color: #ffe900;
        outline: 0;
    }

    .btn .caret {
        margin-left: 0;
        display: none;
    }
</style>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor"> Add Incentive & List</h3>
            </div>
            <div class="col-md-7 align-self-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                    <li class="breadcrumb-item">Cabs</li>
                    <li class="breadcrumb-item active">Add Incentive & List</li>
                </ol>
            </div>
            <div class="">
                <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
            </div>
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
            
                        <!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <!-- -->
                        <form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/add_incentive'); ?>" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group ">
                                        <label>Select Vehicle</label>
                                        <select class="form-control" style="width: 100%;" name="vehicle_type" id="vehicleType" required>
                                            <option value=''>-- Select Vehicle --</option>
                                            <option value='1'>Bike</option>
                                            <option value='2'>Car</option>
                                        </select>
                                    </div>
                                </div>

                                 <input name="is_active"  type="number" value="1" hidden>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input name="start_date" id="datepicker" type="date" class="form-control" onclick="test1(this);" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input name="end_date" type="date" id="datepicker1" class="form-control" onclick="test12(this);" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Trips</label>
                                        <input name="trips" type="number" class="form-control " required min="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Amount</label>
                                        <input name="amount" type="number" class="form-control " required min="0">
                                    </div>
                                </div>
                                <div class="col-md-6 select_view">
                                    <div class="form-group">
                                        <label style="width: 100%;">Driver</label>
                                        <?php
                                        $date = date("d-m-y");
                                        $query1 = $this->db->query("SELECT *,driver_details.id as driver_id FROM  wallet_transaction join driver_details on driver_details.id=wallet_transaction.driver_id where wallet_transaction.incentive_bounus_status='1' group by wallet_transaction.driver_id ");
                                        $driver_details  = $query1->result_array('driver_details');
                                        ?>
                                        <select name="driver_id[]" class=" des form-control" data-show-subtext="false" data-live-search="true" style="-webkit-appearance: none;" id="multiselect" multiple="multiple" required>
                                        </select>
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
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table id="example231" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th> Id </th>
                                        <th>Incentive Start Date</th>
                                        <th>Incentive End Date</th>
                                        <th>Trips</th>
                                        <th>Amount</th>
                                        <th>Vehicle Type</th>

                                        <th>Assign Driver</th>
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <?php
                                $car_details = array();
                                $query1 = $this->db->query("SELECT * FROM incentive_add where type=0 order by id DESC");
                                $car_details  = $query1->result();

                                // $this->db->select('*');
                                // $this->db->from('incentive_add');
                                // $this->db->where('type', 0);
                                // $query = $this->db->get();
                                // $car_details = $query->result_array();
                                //echo $this->db->last_query();
                                 //print_r($car_details);
                                ?>
                                <tbody>
                                    <?php $i = 0;
                                    if (isset($car_details) && $car_details != null) {
                                        foreach ($car_details as $car_dtls) {

                                           //  print_r($car_dtls);die;

                                            $type = $car_dtls->vehicle_type;
                                            if ($type == 1) {
                                                $t = 'Bike';
                                            } else {
                                                $t = 'Car';
                                            }

                                            $i++; ?>
                                            <tr class="odd gradeX">
                                                <td class="center"> <?php echo $i; ?></td>
                                                <td class="center"> <?php echo $car_dtls->start_date; ?></td>
                                                <td class="center"> <?php echo $car_dtls->end_date; ?></td>
                                                <td class="center"> <?php echo $car_dtls->trips; ?></td>

                                                <td class="center"> <?php echo $car_dtls->amount; ?></td>
                                                <td class="center"> <?php echo $t; ?></td>

                                                <?php $driver1 = explode(",", $car_dtls->driver_id);
                                                $driver = "'" . implode("', '", $driver1) . "'";

                                                ?>
                                                <?php if ($car_dtls->driver_id == '0') { ?>

                                                    <td class="center"> All</td>

                                                <?php } else {
                                                    $query1 = $this->db->query("SELECT  GROUP_CONCAT(user_name) user_name  FROM driver_details where id in($driver) ");
                                                    $userdetails  = $query1->row();

                                                ?>
                                                    <td class="center"> <?php if (!empty($userdetails)) {
                                                                            echo $userdetails->user_name;
                                                                        } ?></td>

                                                <?php } ?>
                                                <td class="center">
                                                    <?php
                                                    $table = 'incentive_add';
                                                    $field = 'is_active';
                                                    $idField = 'id';
                                                    $urls = base_url('admin/updateStatus_ins');

                                                    if ($car_dtls->is_active == '1') {
                                                        $succ_msg = "Deactivated";
                                                    ?>
                                                        <a class="btn btn-primary waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $car_dtls->id ?>','<?= $car_dtls->is_active ?>','<?= $urls ?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Active">Active</a>
                                                    <?php   } else {
                                                        $succ_msg = 'Activated';
                                                    ?>

                                                        <a class="btn btn-danger waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $car_dtls->id ?>','<?= $car_dtls->is_active ?>','<?= $urls ?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Deactive">Deactive</a>
                                                    <?php   }
                                                    ?>
                                                </td>
                                                <td class="center">
                                                    <?php
                                                    $end_date = $car_dtls->end_date;
                                                    //  print_r($end_date);die;
                                                    $todate = date('d-m-y');

                                                    if ($end_date > $todate) { ?>
                                                        <a title="Edit" href="<?php echo base_url(); ?>admin/edits_inc/<?php echo $car_dtls->id; ?>">
                                                            <i class="fa fa-pencil-square-o"></i></a>
                                                    <?php } ?>
                                                    <a href="<?php echo base_url(); ?>admin/delete_inc/<?php echo $car_dtls->id; ?>" title="Delete"><i class="fa fa-trash-o "></i>
                                                    </a>

                                                    <!--  <a href="" title="<?php echo $car_dtls->id; ?>" class="deleteqq"><i class="fa fa-trash-o "></i>
                                                    </a>   -->
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="6">No data available. </td>
                                        </tr>
                                    <?php   } ?>
                                </tbody>
                            </table>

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

    $(document).on('change', '#vehicleType', function() {
        let selectedOption = $(this, 'option:selected').val();
        $.ajax({
            url: '<?= base_url('admin/get_driver_lists') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                vehicle_type: selectedOption
            },
            success: function(response) {
                let data = [];
                $.each(response, function(index, resp) {
                    
                    console.log(resp);
                    data.push({

                        label: resp.user_name + (resp.phone),
                        value: resp.id
                    })
                });
                $("#multiselect").multiselect('dataprovider', data);
            }
        });
    });

    $(document).on('click', ".deleteqq", function() {
        var r = confirm("Are you sure want to delete the Incentive details ");
        if (r == true) {
            var th = $(this);
            var id = $(this).attr('title');
            $.ajax({
                url: '<?php echo base_url(); ?>admin/delete_inc',
                type: 'post',
                data: {
                    'id': id
                },
                success: function(cancel) {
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

<?php include "includes/admin-footer.php"; ?>

<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
<!-- <script src="https://code.jquery.com/jquery-1.9.1.min.js"></script> -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#multiselect').multiselect({
            buttonWidth: '160px',
            includeSelectAllOption: true,
            nonSelectedText: 'Select drivers',
            placeholder: "Select drivers"
        });
    });

    function getSelectedValues() {
        var selectedVal = $("#multiselect").val();
        for (var i = 0; i < selectedVal.length; i++) {
            function innerFunc(i) {
                setTimeout(function() {
                    location.href = selectedVal[i];
                }, i * 2000);
            }
            innerFunc(i);
        }
    }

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
                swal("Deactive!", "Incentive status has been inactivated.", "success");
            } else {
                swal("Active!", "Incentive status has been activated.", "success");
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
</script>
<script type="text/javascript">
    $("#promocode_reg").validate({
        rules: {
            promocode: "required",
            type: "required",
            amount: "required",
            startdate: "required",
            enddate: "required",
            status: "required",

        },
        submitHandler: function(form) {
            var promocode = $('#promocode').val();
            amount = $('#amount').val();
            startdate = $('#startdate').val();
            enddate = $('#enddate').val();
            if (!promocode) {

                $("#promocode").addClass('error-admin');
                $("#promocode").focus();
                return false;
            }
            if (!amount) {

                $("#amount").addClass('error-admin');
                $("#amount").focus();
                return false;
            }
            if (!startdate) {

                $("#startdate").addClass('error-admin');
                $("#startdate").focus();
                return false;
            }
            if (!enddate) {

                $("#enddate").addClass('error-admin');
                $("#enddate").focus();
                return false;
            }

            var value = $("#promocode_reg").serialize();

            $.ajax({
                url: '<?php echo base_url(); ?>index.php/admin/insert_promocode',
                type: 'post',
                data: value,
                success: function(res) {
                    $(".promo-add").show();
                    console.log(res);
                    if (res == 1) {
                        $(".promo-add").html('<p class="alert alert-success">Promo Code Entered Successfully</p>');
                        setTimeout(function() {
                            $(".promo-add").hide();
                        }, 1500);
                        $('#promocode_reg')[0].reset();
                    } else {
                        $(".promo-add").html('<p class="error">Errorr </p>');
                        setTimeout(function() {
                            $(".promo-add").hide();
                        }, 1500);
                    }
                }
            });
            return false;
        }
    });
    $(document).ready(function() {

        $('.regcom').on('change', function() {
            var a = $(this).val();
            if (a != '') {
                $(this).removeClass('error-admin');
            } else {
                $(this).addClass('error-admin');
                return false;
            }
        });
    });
</script>
<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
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
                        $('#selectmodel').append("<option value='"+obj[i].id +"' >"+obj[i].    car_model+"</option>");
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

    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var minDate = year + '-' + month + '-' + day;    
    $('#datepicker').attr('min', minDate);
}
window.test12 = function(e) {

    
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();

    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var minDate = year + '-' + month + '-' + day;    
    $('#datepicker1').attr('min', minDate);
}

  </script>

<style>

</style>
<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Review Rating Details </h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">DM</li>
                <li class="breadcrumb-item active">View All</li>
            </ol>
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
            <div class="col-12 bottom_pagination">
                <?php if ($this->session->flashdata('message_name')) { ?>
                    <div class="alert alert-success" id="selector">
                        <strong>Success!</strong><?= $this->session->flashdata('message_name');
                                                    ?>
                    </div>
                <?php } ?>
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table id="example231" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>

                                        <th>User Name</th>
                                        <th>Driver Name</th>
                                        <th>Review</th>
                                        <th>Rating</th>
                                        <th>date</th>

                                        <!--    <th>Action</th> -->
                                        <!-- <th>Status</th> -->


                                    </tr>
                                </thead>
                                <tbody>

                                    <?php

                                    $amount = 0;

                                    $this->db->select('driver_review.*, userdetails.username as cust_name, driver_details.user_name as driver_name');
                                    $this->db->from('driver_review');
                                    $this->db->join('driver_details', 'driver_review.driver_id = driver_details.id', 'left');
                                    $this->db->join('userdetails', 'driver_review.user_id = userdetails.id', 'left');
                                    $this->db->order_by('driver_review.id', 'DESC');
                                    $query = $this->db->get();
                                    $driver_list = $query->result_array();
                                    




                                    if (!empty($driver_list)) {

                                    ?>
                                        <?php $i = 1;
                                        foreach ($driver_list as $row1) {





                                            /*$total_pay=   $data1->total_balance+$data_incentive->total_balance+$data_refferal->total_balance-$data2->total_balance-$data->total_balance;*/


                                        ?>
                                            <tr class="odd gradeX">
                                                <td class="center"> <?php echo $i; ?></td>
                                                <!-- <td class="center"> <?php echo $row1['booking_id'] ?? ''; ?></td> -->
                                                <td class="center"> <?php echo $row1['cust_name']; ?></td>
                                                <td class="center"> <?php echo  $row1['driver_name']; ?></td>
                                                <td class="center"> <?php echo $row1['comment'];; ?></td>
                                                <td class="center"> <?php echo  $row1['rating'];; ?></td>
                                                <td class="center"> <?php echo date("d-m-Y", strtotime($row1['time'])); ?>

                                                </td>
                                                <!-- <td class="center"> <?php //echo date("d-m-Y H:i:s", strtotime($row1['time'])); ?>

                                                </td> -->


                                            </tr>

                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="6">No data available. </td>
                                        </tr>
                                    <?php   } ?>

                                    <!-- <tr>
                                            <td>Final Total</td>    
                                            <td>-</td>  
                                            <td>-</td>  
                                            <td><?php echo $amount ?></td>
                                            <td>-</td>
                                            </tr> -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

<script>
    $(function() {
        $(document).on('click', "#example23 .assess", function() {
            var r = confirm("Are you sure want to Approval");
            if (r == true) {
                var th = $(this);
                var id = $(this).attr('title');
                $.ajax({
                    url: '<?php echo base_url(); ?>admin/approval_driver',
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
                            alert("Error: Status Not Updated.");
                        }
                    }
                });
            }
        });

        $(document).on('click', "#example23 .delete", function() {
            var r = confirm("Are you sure want to delete the driver details ");
            if (r == true) {
                var th = $(this);
                var id = $(this).attr('title');
                $.ajax({
                    url: '<?php echo base_url(); ?>admin/delete_driver',
                    type: 'post',
                    data: {
                        'id': id
                    },
                    success: function(cancel) {
                        console.log(cancel);
                        if (cancel == 1) {
                            th.hide();


                            swal({
                                title: "Good job!",
                                text: "Record Deleted Successful.!",
                                icon: "success",
                            });
                            $('#tr_' + id).remove();

                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'Oops...',
                                text: 'Something went wrong!'
                            });
                        }
                    }
                });
            }
        });

    });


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
                swal("Deactive!", "User status has been inactivated.", "success");
            } else {
                swal("Active!", "User status has been activated.", "success");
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



    function sweetalert_sta(ids, val) {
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

            var status = val.value;

            if (status == '1') {
                swal("Approve!", "User Profile status has been Approve.", "success");
            } else if (status == '2') {
                swal("Active!", "User Profile status has been Disapprove.", "success");
            }
            // swal(suc_msg, 'Status change success', 'Success');
            var formData = {
                'ids': ids,
                'status': status,

            };
            $.ajax({
                type: 'POST',
                url: '<?= base_url('admin/apprve_disapprove_sta'); ?>',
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


    function sweetalert_ins(ids, status, urls, table, field, suc_msg, idField = '') {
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
                swal("Deactive!", "User status has been inactivated.", "success");
            } else {
                swal("Active!", "User status has been activated.", "success");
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
<?php include "includes/admin-footer.php";  ?>
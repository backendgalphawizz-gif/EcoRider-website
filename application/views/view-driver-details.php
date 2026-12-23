<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Driver Details </h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">DM</li>
                <li class="breadcrumb-item active">View All</li>
            </ol>
        </div>

    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <?php if ($this->session->flashdata('message_name')) { ?>
                    <div class="alert alert-success" id="selector">
                        <strong>Success!</strong><?= $this->session->flashdata('message_name');
                                                    ?>
                    </div>
                <?php } ?>
                <div class="panel-heading"> <!-- /.box-header -->
                    <?php
                    if (($this->session->flashdata('item'))) {
                        $message = $this->session->flashdata('item'); ?>
                        <div id="mess" class="<?php echo $message['class']; ?>"><?php echo $message['message']; ?></div>
                    <?php } ?>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div>
                            <button class="customFilterBtn filter-btn" data-status="all">All</button>
                            <button class="customFilterBtn filter-btn" data-status="1">Online</button>
                            <button class="customFilterBtn filter-btn" data-status="2">Offline</button>
                        </div>
                        <div class="table-responsive">
                            <table id="example235123" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Sr.no</th>
                                        <th>Driver Name</th>
                                        <th>Phone</th>
                                        <th>Email Address</th>
                                        <th>Refferal Code</th>
                                        <!-- <th>vehicle Type</th> -->
                                        <!-- <th>Model No</th> -->
                                        <!-- <th>vehicle No</th> -->
                                        <!-- <th>Refferal Code</th> -->
                                        <th>Wallet Balance</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <?php $driver_details = array();

                                $query1 = $this->db->query("SELECT *,driver_details.id as driver_id FROM  driver_details 
                                                left join  car_categories on driver_details.car_type=car_categories.id
                                                left join  car_model on driver_details.car_model=car_model.id where driver_details.reject='0'  


                                            ORDER BY driver_details.id DESC");
                                $driver_details  = $query1->result_array('driver_details')
                                ?>
                                <tbody>
                                    <?php if (isset($driver_details) && $driver_details != null) { ?>
                                        <?php $i = 1;
                                        foreach ($driver_details  as $row1) {    ?>
                                            <!-- <tr class="odd gradeX" id="tr_<?= $row1['driver_id'] ?>" data-status="<?= $row1['online_ofline'] ?>> -->
                                            <tr class="odd gradeX" id="tr_<?= $row1['driver_id'] ?>" data-status="<?= $row1['online_ofline'] ?>">

                                                <td class="center"><!--  <?= $row1['id']; ?> --> <?= $i; ?></td>
                                                <td class="center"> <?php echo $row1['user_name']; ?></td>
                                                <td class="center"> <?php echo $row1['phone']; ?></td>
                                                <td class="center"> <?php echo $row1['email']; ?></td>
                                                <td class="center"> <?php echo $row1['referral_code']; ?></td>
                                                <!-- <td class="center"> <?php echo $row1['car_type']; ?></td> -->
                                                <!-- <td class="center"> <?php echo $row1['car_model']; ?></td> -->
                                                <!-- <td class="center"> <?php echo $row1['car_no']; ?></td> -->
                                                <!-- <td class="center"> <?php echo $row1['referral_code']; ?></td> -->
                                                <td class="center"> <?php echo $row1['wallet_amount']; ?></td>


                                                <!-- <td class="center">
                                                    <?php
                                                    //  print_r($row1['is_active']);die;  
                                                    $table = 'driver_details';
                                                    $field = 'is_active';
                                                    $idField = 'id';
                                                    $urls = base_url('admin/updateStatus2');

                                                    if ($row1['is_active'] == '1') {
                                                        $succ_msg = "Activated";
                                                    ?>
                                                        <a class="btn btn-primary waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['driver_id'] ?>','<?= $row1['is_active'] ?>','<?= $urls ?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Active">Active</a>
                                                    <?php   } else {
                                                        $succ_msg = 'Deactivated';
                                                    ?>

                                                        <a class="btn btn-danger waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['driver_id'] ?>','<?= $row1['is_active'] ?>','<?= $urls ?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Deactive">Deactive</a>
                                                    <?php   }
                                                    ?>
                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row1['driver_id'] ?>" id="comment2">Reject Profile</button>

                                                </td> -->

                                                <td class="center">
                                                    <?php
                                                    $table = 'driver_details';
                                                    $field = 'is_active';
                                                    $idField = 'id';
                                                    $urls = base_url('admin/updateStatus2');
                                                    $succ_msg = ($row1['is_active'] == '1') ? "Activated" : "Deactivated";
                                                    ?>

                                                    <?php if ($row1['is_active'] == '1') { ?>
                                                        <a class="activeBtn" href="javascript:void(0);"
                                                            onclick="sweetalert(
                                                                                '<?= $row1['driver_id'] ?>',
                                                                                '<?= $row1['is_active'] ?>',
                                                                                '<?= $urls ?>',
                                                                                '<?= $table ?>',
                                                                                '<?= $field ?>',
                                                                                '<?= $succ_msg ?>',
                                                                                '<?= $idField ?>')"
                                                            title="Active">Active</a>
                                                    <?php } else { ?>
                                                        <a class="deactiveBtn" href="javascript:void(0);"
                                                            onclick="sweetalert(
                                                                '<?= $row1['driver_id'] ?>',
                                                                '<?= $row1['is_active'] ?>',
                                                                '<?= $urls ?>',
                                                                '<?= $table ?>',
                                                                '<?= $field ?>',
                                                                '<?= $succ_msg ?>',
                                                                '<?= $idField ?>')"
                                                            title="Deactive">Deactive</a>
                                                    <?php } ?>

                                                    <button type="button" class="rejectBtn" data-toggle="modal"
                                                        data-target="#exampleModal" data-id="<?= $row1['driver_id'] ?>"
                                                        id="comment2">Reject Profile</button>
                                                </td>

                                                <td class="center">
                                                    <a class="btn" title="View Notification " href="<?php echo base_url(); ?>admin/view_message?iddriver=<?php echo $row1['driver_id']; ?>"><i class="fa fa-bell"></i>
                                                        <a class="btn" title="View booking" href="<?php echo base_url(); ?>admin/view_driver_id_booking?iddriver=<?php echo $row1['driver_id']; ?>"><i class="fa-solid fa-calendar-days"></i></a>
                                                        <a class="btn" title="View Details" href="<?php echo base_url(); ?>admin/documents?iddriver=<?php echo $row1['driver_id']; ?>"><i class="fa-solid fa-circle-info"></i></a>
                                                        <a title="Update" href="<?php echo base_url(); ?>admin/edit_driver?iddriver=<?php echo $row1['driver_id']; ?>"> <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;

                                                        <a href="<?php echo base_url(); ?>admin/delete_driver/<?php echo $row1['driver_id']; ?>" title="Delete" onclick="return confirm('Are you sure delete?')"><i class="fa fa-trash-o "></i>
                                                        </a>
                                                        <?php if ($row1['user_status'] == 'Inactive') { ?><a class="assess" title="<?php echo $row1['driver_id']; ?>" href="#">
                                                                <i class="fa fa-check-square-o"></i> </a><?php } ?>
                                                </td>
                                            </tr>
                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="13">
                                                <center>No data available. </center>
                                            </td>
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
</div>



<div class="modal fade " id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?php echo site_url('admin/first_reject'); ?>" method="post">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <label>Message</label>
                    <textarea name="message" required></textarea>
                    <input type="hidden" name="driver_id" id="driver_id" value="" />
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>

            </form>
        </div>
    </div>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>


    <script>
        $(document).ready(function() {
            var table = $('#example235123').DataTable({
                 scrollX: true,
                 scrollCollapse: true,
                dom: 'Bfrtip',
                "order": [
                    [0, 'asc']
                ],
                buttons: [],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search records",
                }
            });

            $('.filter-btn').on('click', function() {
                var status = $(this).data('status');

                $('.filter-btn').removeClass('active');
                $(this).addClass('active');

                $.fn.dataTable.ext.search = [];

                if (status !== 'all') {
                    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                        var row = table.row(dataIndex).node();
                        var rowStatus = $(row).data('status');
                        return rowStatus == status;
                    });
                }

                table.draw();
            });
        });
    </script>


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


        // function sweetalert(ids, status, urls, table, field, suc_msg, idField = '') {
        //     var suc_msg = (suc_msg != '') ? suc_msg : '';

        //     swal({
        //         title: "Do you want to change status?",
        //         type: "warning",
        //         showCancelButton: true,
        //         cancelButtonText: "Cancel",
        //         confirmButtonColor: "#DD6B55",
        //         confirmButtonText: "Yes change it",
        //         closeOnConfirm: false,
        //     }, function() {
        //         if (status == '1') {
        //             swal("Deactive!", "User status has been inactivated.", "success");
        //         } else {
        //             swal("Active!", "User status has been activated.", "success");
        //         }
        //         // swal(suc_msg, 'Status change success', 'Success');
        //         var formData = {
        //             'ids': ids,
        //             'status': status,
        //             'idField': idField,
        //             'table': table,
        //             'field': field,
        //         };
        //         $.ajax({
        //             type: 'POST',
        //             url: urls,
        //             dataType: 'json',
        //             async: false,
        //             data: formData,
        //             success: function(data) {
        //                 if (data.isSuccess == true) {
        //                     window.location.href = window.location.href;
        //                 } else {
        //                     // failed condition code here
        //                 }
        //             },
        //         });
        //     });
        // }

        function sweetalert(ids, status, urls, table, field, suc_msg, idField) {
            idField = idField || ''; // Default value fallback

            swal({
                title: "Do you want to change status?",
                type: "warning",
                showCancelButton: true,
                cancelButtonText: "Cancel",
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, change it",
                closeOnConfirm: false
            }, function() {
                var message = (status == '1') ? "User status has been inactivated." : "User status has been activated.";
                var resultTitle = (status == '1') ? "Deactivated!" : "Activated!";

                swal(resultTitle, message, "success");

                $.ajax({
                    type: 'POST',
                    url: urls,
                    dataType: 'json',
                    async: false,
                    data: {
                        'ids': ids,
                        'status': status,
                        'idField': idField,
                        'table': table,
                        'field': field
                    },
                    success: function(data) {
                        if (data.isSuccess === true) {
                            location.reload(); // reloads page without hitting browser cache
                        } else {
                            alert('Something went wrong. Please try again.');
                        }
                    }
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

        $(document).on('click', '#comment2', function(event) {



            event.preventDefault();


            var rev_id = $(this).attr("data-id");


            var commision = $(this).attr("data-commision");



            var commision_type = $(this).attr("data-commision_type");




            var admincomment = $(this).attr("data-admincomment");



            var rev_id1 = $("#driver_id").val(rev_id);



            var commision1 = $("#commision1").val(commision);

            // $('#edit_service_sidebar select[name="salon_id"] option').attr("selected",false);
            // $('#edit_service_sidebar select[name="salon_id"] option[value='+result.data.service.salon_id+']').attr("selected",true);



        });
    </script>


    <?php include "includes/admin-footer.php";  ?>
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
                        <div class="table-responsive m-t-40">
                            <table id="example235" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Sr.no</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <?php $driver_details = array();


                                // $noti=$this->db->query("select * from notification_message where driver_id='".$_GET['iddriver']."' and noti_id=1")->result_array();
                                $noti = $this->db->query("select * from notification_message where driver_id='" . $_GET['iddriver'] . "'")->result_array();

                                ?>
                                <tbody>
                                    <?php if (isset($noti) && $noti != null) { ?>
                                        <?php $i = 1;
                                        foreach ($noti  as $row1) {    ?>
                                            <tr class="odd gradeX" id="tr_<?= $row1['id'] ?>">
                                                <td class="center"><?= $row1['id']; ?></td>
                                                <td class="center"><?= $row1['message']; ?></td>
                                                <td class="center">
    <?= !empty($row1['added_notify_date']) ? date("d/m/Y h:i", strtotime($row1['added_notify_date'])) : "-"; ?>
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
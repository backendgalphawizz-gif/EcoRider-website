<?php include "includes/admin_header.php";  ?>
<!-- <script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script> -->

<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Booking Cancel Reason</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">Booking Cancel Reason</li>
                <li class="breadcrumb-item active">Booking Cancel Reason</li>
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

                ?>
            </div>
            <!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <!-- -->
                        <div class="">
                            <form role="form" id="SignupForm" method="post" action="<?php echo base_url(); ?>admin/insert_reason" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="user_type">User Type</label>
                                            <select id="user_type" name="user_type" class="form-control regcom samples" required>
                                                <option value="">Select User Type</option>
                                                <option value="User">User</option>
                                                <option value="Driver">Driver</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label>Reason</label>
                                        <textarea id="user_name" name="reason" type="text" class="form-control regcom samples" required>
                                </textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="submit" class="btn btn-primary" value="Save" name="Save">
                                    </div>
                                </div>
                        </div>
                        </form>
                    </div>
                    <!-- -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table id="#example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>User Type</th>
                                        <th>Reason</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <?php
                                //$id = $this->uri->segment(3);
                                //$qry = " ORDER BY b.id DESC";
                                //$query1 = $this->db->query($qry);

                                $query = $this->db->query("SELECT * FROM  ride_cancel_reason order by id desc");
                                $row = $query->row('ride_cancel_reason');
                                ?>
                                <tbody>
                                    <?php
                                    $results = $query->result_array();
                                    if (!empty($results)) {
                                        foreach ($results as $row1) { ?>
                                            <tr class="odd gradeX">
                                                <td class="center"><?php echo $row1['id']; ?></td>
                                                <td class="center"><?php echo ucfirst($row1['user_type']); ?></td>
                                                <td class="center"><?php echo $row1['reason']; ?></td>
                                                <td class="center">
                                                    <a href="<?php echo base_url(); ?>admin/edit_reason/<?php echo $row1['id']; ?>">
                                                        <i class="fa fa-pencil-square-o"></i>
                                                    </a>&nbsp;&nbsp;
                                                    <a href="#" title="<?php echo $row1['id']; ?>" class="delete">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No data found.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>


                                <!-- $query1 = $this->db->query($qry); -->
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--   <script src="<?php echo base_url(); ?>assets/js/validation.js"></script> -->
<?php include "includes/admin-footer.php";  ?>
<script src="https://alphawizztest.tk/TAXI_APP/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).on('click', ".delete", function(e) {
    e.preventDefault();
    var th = $(this);
    var id = th.attr('title');

    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>admin/deletereason',
                type: 'POST',
                data: { id: id },
                success: function(cancel) {
                    if (cancel == 1) {
                        Swal.fire(
                            'Deleted!',
                            'The reason has been deleted.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire(
                            'Deleted!',
                            'The reason has been deleted.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                }
            });
        }
    });
});

</script>
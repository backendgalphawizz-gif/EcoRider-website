<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">cash Payment</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">TD</li>
                <li class="breadcrumb-item active">cash Payment</li>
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
            <div class="col-12 ">
                <div class="card">
                    <div class="card-body">

                        <form method="POST" action="<?php echo base_url('admin/cash_payment'); ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="label-control"></label>
                                        <select name="search" class="form-control" id="search" required>
                                            <option value="">-Please select-</option>
                                            <option value="0" <?php if ($search == '0') {
                                                                    echo "selected";
                                                                } ?>>All</option>
                                            <option value="1" <?php if ($search == '1') {
                                                                    echo "selected";
                                                                } ?>>Today</option>
                                            <option value="2" <?php if ($search == '2') {
                                                                    echo "selected";
                                                                } ?>>Current Week</option>
                                            <option value="3" <?php if ($search == '3') {
                                                                    echo "selected";
                                                                } ?>>Current Month</option>
                                            <option value="4" <?php if ($search == '4') {
                                                                    echo "selected";
                                                                } ?>> By date range</option>


                                        </select>


                                        <span class="material-input"></span>
                                    </div>
                                    <?php if ($search == '4') {
                                        $dshow = 'style="display:block;"';
                                    } else {
                                        $dshow = 'style="display:none;"';
                                    }



                                    ?>
                                    <div class="divShow row" <?php echo $dshow ?>>
                                        <div class="col-md-6">
                                            <?php echo form_error('from'); ?>
                                            <h4 class="card-title">Date From</h4>
                                            <div class="form-group">
                                                <label class="label-control"></label>
                                                <input type='date' id='txtDate' name="from" class="form-control datetimepicker" value="<?php echo !empty($from) ? $from : ''; ?>">
                                                <span class="material-input"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <?php echo form_error('from'); ?>
                                            <h4 class="card-title">Date To</h4>
                                            <div class="form-group">
                                                <label class="label-control"></label>
                                                <input type='date' id='txtDate1' name="to" class="form-control datetimepicker" value="<?php echo !empty($to) ? $to : ''; ?>">
                                                <span class="material-input"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <label class="label-control"></label>
                                    <?php $result = $this->db->query('SELECT * FROM `driver_details`')->result_array(); ?>
                                    <select name="driver_id" class="form-control">
                                        <option value="">
                                            Select Driver
                                        </option>
                                        <?php foreach ($result as $key => $value) { ?>
                                            <option value="<?php echo $value['id'] ?>">
                                                <?php echo $value['user_name'] ?>-<?php echo $value['phone'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-3">

                                    <div class="form-group">
                                        <label class="label-control"></label>
                                        <input type='submit' name="submit" class="btn btn-primary mt-2" value="Submit">
                                        <span class="material-input"></span>
                                    </div>
                                </div>
                            </div>
                        </form>


                    </div>
                </div>


            </div>





            <div class="col-12 bottom_pagination">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">

                            <table id="example231" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th class="d-none">Id</th>

                                        <th>Driver Name</th>

                                        <th>Total Booking</th>
                                        <th>Admin Commision</th>
                                        <th>Amount</th>
                                        <!-- 	<th>Date</th>
												<th>Status</th> -->


                                    </tr>
                                </thead>
                                <tbody>

                                    <?php

                                    $amount = 0;
                                    $admin_commision = 0;
                                    if (!empty($list)) {

                                    ?>
                                        <?php $i = 1;
                                        foreach ($list as $row1) {

                                       
                                            $amount += $row1->full_amount;
                                            $admin_commision += $row1->admin_commision_new;
                                            $final_amount1=$row1->full_amount-$row1->admin_commision_new;




                                        ?>

                                       
                                            <tr class="odd gradeX">
                                                <td class="center d-none"> <?php echo $i; ?></td>

                                                <td class="center"> <?php echo $row1->user_name; ?>-<?php echo $row1->phone; ?></td>

                                                <td class="center"> <?php echo $row1->booking_id; ?></td>
                                                <td class="center"> <?php echo number_format($row1->admin_commision_new, 2, '.', ' '); ?></td>
                                                <td class="center"> <?php echo $final_amount1; ?></td>
                                                <!-- 	<td class="center"> <?php echo $row1->created_date; ?></td>
												<td class="center"><a href="<?php echo base_url(); ?>admin/view_cash_details/<?php echo $row1->id; ?>">
												<i class="fa fa-eye"></i></a></td> -->

                                            </tr>

                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="6">No data available. </td>
                                        </tr>
                                    <?php      } ?>

                                    <tr>
                                        <td>Final Total</td>
                                        <td>-</td>
                                        <td>-</td>

                                        <td><?= $admin_commision ?></td>
                                        <td><?php echo $amount ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(function() {
        $(document).on('click', "#example23 .delete", function() {
            var r = confirm("Are you sure want to delete the Taxi details ");
            if (r == true) {
                var th = $(this);
                var id = $(this).attr('title');
                $.ajax({
                    url: '<?php echo base_url(); ?>admin/delete_taxi',
                    type: 'post',
                    data: {
                        'id': id
                    },
                    success: function(cancel) {
                        $(".editbook").show();
                        console.log(cancel);
                        if (cancel == 1) {
                            $(".editbook").html('<p class="success">Delete Successfully</p>');
                            setTimeout(function() {
                                $(".editbook").hide();
                            }, 3000);
                            th.hide();
                            location.reload();
                        } else {
                            $(".editbook").html('<p class="error">Error!! </p>');
                            setTimeout(function() {
                                $(".editbook").hide();
                            }, 3000);
                        }
                    }
                });
            }
        });

    });
</script>
<?php include "includes/admin-footer.php";  ?>
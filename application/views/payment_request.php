<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Payment Request</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">TD</li>
                <li class="breadcrumb-item active">Payment Request</li>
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
          


        <?php
          if(($this->session->flashdata('item'))) {
            $message = $this->session->flashdata('item'); ?>
            <div id="mess" class="<?php echo $message['class'];?>"><?php echo $message['message']; ?></div>
        <?php } ?>


            <div class="col-12 bottom_pagination">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">

                            <table id="example231" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th class="d-none">Id</th>

                                        <th>Type</th>
                                        <th>Name</th>
                                        <th>Bank Account Details</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                  

                                    </tr>
                                </thead>
                                <tbody>

                                    <?php

                                    if (!empty($list)) {

                                    ?>
                                        <?php $i = 1;
                                        foreach ($list as $row1) {

                                       
                                         
                                        ?>

                                       
                                            <tr class="odd gradeX">
                                                <td class="center d-none"> <?php echo $i; ?></td>

                                                <td class="center"> <?php echo (($row1->user_data == 1)?"Driver":"User"); ?></td>
                                                <td class="center"> <?php echo $row1->user_name; ?>-<?php echo $row1->phone; ?></td>

                                                <td class="center">Bank Name:- <?php echo $row1->bank_name; ?><br>
                                                Bank Account Number:- <?php echo $row1->account_number; ?><br>
                                                Bank IFSC:- <?php echo $row1->ifsc_code; ?><br>
                                             

                                            </td>

                                                <td class="center"> <?php echo $row1->amount; ?></td>
                                          
                                                <?php  if($row1->status=='0'){?>

                                                <td class="center">Pending</td>
                                                <?php }elseif($row1->status=='1'){ ?>

                                                <td class="center">Approved</td>
                                                <?php } else{?>
                                                    <td class="center">DisApproved</td>
                                                <?php } ?>
                                              
                                              
                                             <td class="center"> <?php echo $row1->added_date; ?></td>
																						
                                            <td class="center">  
				
                                            <?php 
                                            if($row1->withdrawal_status=='0')
                                            {
                                            ?>
                                            <a class="btn btn-primary waves-effect" href="<?php echo site_url('/admin/payment_request_approved/'.$row1->payment_request_id.'/'.$row1->driver_id.'');?>" otitle="Active">Approved</a>
                                    
                                            
                                            <a class="btn btn-danger waves-effect" href="<?php echo site_url('/admin/payment_request_disapproved/'.$row1->payment_request_id.'/'.$row1->driver_id.'');?>" otitle="Dective">Disapproved</a>
                                    
                                            <?php }else{?>

                                                <?php  if($row1->status=='1'){?>
                                                    Approved
                                                <?php } if($row1->status=='2'){?>
                                                    Disapproved

                                                    <?php  } } ?>
                                            </td>
                                            </tr>

                                        <?php $i++;
                                        }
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<!-- <script src="//ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js" type="text/javascript"></script> -->
<script type="text/javascript">
   //  $(document).ready(function() {
      $('.type11').on("change", function() {
         var vendor_id = $(this).find('option:selected').val();
       
        var order_id =  $(this).attr("data-id");

         console.log(order_id);
         console.log('gfdfgdfg');
            $.ajax({
                url: "<?php echo base_url('admin/payment_request_update'); ?>",
                type: "POST",
                data: {vendor_id:vendor_id,order_id:order_id},
                dataType: "json",
                success: function(response) {
                  console.log(response);
                  if(response.status) {
                  Swal.fire(
                           `${response.message}`,
                           '',
                           'success'
                     );
                     setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                  } else {
                     Swal.fire(
                              `${response.message}`,
                              '',
                              'error'
                        )
                  }

                },
            });
        });
  
</script>
<?php include "includes/admin-footer.php";  ?>
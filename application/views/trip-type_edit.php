<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>

<div class="page-wrapper">
   <!-- ============================================================== -->
   <!-- Bread crumb and right sidebar toggle -->
   <!-- ============================================================== -->
   <div class="row page-titles">
      <div class="col-md-5 align-self-center">
         <h3 class="text-themecolor">Vehicle Type</h3>
      </div>
      <div class="col-md-7 align-self-center">
         <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
            <li class="breadcrumb-item">Cabs</li>
            <li class="breadcrumb-item active">Edit Vehicle Type</li>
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
         <?php if ($this->session->flashdata('message_name')) { ?>
            <div class="alert alert-success col-md-12" id="selector">
               <center> <?= $this->session->flashdata('message_name') ?> </center>
            </div>
         <?php } ?>
         <?php if ($this->session->flashdata('message_name1')) { ?>
            <div class="alert alert-danger col-md-12" id="selector">
               <center> <?= $this->session->flashdata('message_name1') ?> </center>
            </div>
         <?php } ?>
         <div class="panel-heading">
            <!-- /.box-header -->






         </div>
         <!-- /.box-header -->

       


         <?php if (isset($trip_type)) { ?>
            <div class="col-md-12">
               <div class="card">
                  <div class="panel-heading">
                     <?php if ($this->session->flashdata('item')) {
                        $message = $this->session->flashdata('item'); ?>
                        <div id="mess" class="<?php echo $message['class']; ?>">
                           <?php echo $message['message']; ?>
                        </div>
                     <?php } ?>
                  </div>
                  <div class="card-body">
                     <form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/upload_trip_type'); ?>" enctype="multipart/form-data">
                        <div class="row">
                           <input type="hidden" name="id" value="<?php echo isset($trip_type->id) ? $trip_type->id : ''; ?>">

                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Type</label>
                                 <input name="type" type="text" class="form-control" required
                                    value="<?php echo isset($trip_type->type) ? htmlspecialchars($trip_type->type) : ''; ?>">
                              </div>
                           </div>

                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Image</label>
                                 <input name="image" type="file" class="form-control" <?php echo isset($trip_type->image) ? '' : 'required'; ?>>
                                 <?php if (!empty($trip_type->image)) { ?>
                                    <div class="mt-2">
                                       <img src="<?php echo base_url($trip_type->image); ?>" alt="Trip Image" style="max-width: 100px;">
                                    </div>
                                 <?php } ?>
                              </div>
                           </div>

                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="submit" class="btn btn-primary" value="<?php echo isset($trip_type->id) ? 'Update' : 'Save'; ?>">
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         <?php } ?>




      </div>
   </div>
</div>
<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

<script>
   $(document).on('click', "#example23 .delete", function() {
      var r = confirm("Are you sure want to delete the driver details ");
      if (r == true) {
         var th = $(this);
         var id = $(this).attr('title');
         $.ajax({
            url: '<?php echo base_url(); ?>admin/delete_car_model',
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
</script>


<?php include "includes/admin-footer.php";  ?>
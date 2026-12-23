<?php include "includes/admin_header.php";  ?>
<!-- <script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script> -->

<div class="page-wrapper">
   <!-- ============================================================== -->
   <!-- Bread crumb and right sidebar toggle -->
   <!-- ============================================================== -->
   <div class="row page-titles">
      <div class="col-md-5 align-self-center">
         <h3 class="text-themecolor"> Add FAQ</h3>
      </div>
      <div class="col-md-7 align-self-center">
         <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
            <li class="breadcrumb-item">Faq</li>
            <li class="breadcrumb-item active">Add Faq</li>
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
                if(($this->session->flashdata('item'))) {
                    $message = $this->session->flashdata('item');
                    ?>
                <div id="mess" class="<?php echo $message['class'];?>"><?php echo $message['message']; ?></div>
                <?php
                }else{
                }
                    
                ?>                         
            </div>
            <!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                <div class="card-body">
                    <!-- -->
                    <div class="">
                        <form role="form" id="SignupForm" method="post" action="<?php echo base_url();?>admin/insert_faq" enctype="multipart/form-data">
                            <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Title</label>
                                    <input  id="user_name" name="title" type="text" class="form-control regcom samples" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Description</label>
                                <textarea  id="user_name" name="description" type="text" class="form-control regcom samples" required>
                                </textarea>
                            </div>
                            <div class="col-md-6">
                                <input type="submit" class="btn btn-primary" value="Save"  name="Save" >
                            </div>
                            <!-- <button type="reset" class="btn btn-primary">Reset </button> -->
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
                                <th>Title</th>
                                <th>Description</th>
                                <th>Action</th>
                                </tr>
                            </thead>
                            <?php
                                //$id = $this->uri->segment(3);
                                //$qry = " ORDER BY b.id DESC";
                                //$query1 = $this->db->query($qry);
                                
                                $query = $this->db->query("SELECT * FROM  need_help order by id desc");
                                $row = $query->row('need_help');
                                ?>
                            <tbody>
                                <?php foreach($query->result_array('need_help ') as $row1){ ?>
                                <tr class="odd gradeX" >
                                <td class="center"> <?php echo $row1['id'];?></td>
                                <td class="center"> <?php echo $row1['title'];?></td>
                                <td class="center"> <?php echo $row1['description'];?></td>
                                <td class="center"><a href="<?php echo base_url();?>admin/edit_faq/<?php echo $row1['id'];?>">
                                    <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="" title="<?php echo $row1['id'];?>" class="delete">
                                    <i class="fa fa-trash-o "></i></a>
                                </td>
                                </tr>
                                <!-- $row1['id'] edit_faq -->
                                <?php   } ?>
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

<!--   <script src="<?php echo base_url();?>assets/js/validation.js"></script> -->
<?php  include"includes/admin-footer.php";  ?>
    <script src="https://alphawizztest.tk/TAXI_APP/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
<script>

$(document).on('click'," .delete",function(){
var r = confirm("Are you sure want to delete the Faq ");
if (r == true) {
var th=$(this);         
var id = $(this).attr('title');
    $.ajax({
    url:'<?php echo base_url();?>admin/deletefaq',
    type:'post',
    data:{'id':id},
    success:function(cancel){
        console.log(cancel);
        if(cancel==1){
            th.hide();
            location.reload();
        }
        else{
            alert("Error: Record Not Deleted.");
        }
        }
    });                                 
}
});
</script>



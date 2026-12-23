<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Edit FAQ</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">FAQ</li>
                        <li class="breadcrumb-item active">Edit</li>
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
				<div class="box-header with-border">
                  <h3 class="box-title"></h3>
				   <div class="edituser"></div>
                </div><!-- /.box-header -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
								<!-- -->
							<?php
                              $id = $this->uri->segment(3);
                              
                              $query = $this->db->query("SELECT * FROM  need_help WHERE  id ='$id'");
                              $row = $query->row('need_help');
                            ?>
								<form action="<?php echo base_url();?>admin/updatefaq" role="form"  method="post" id="signupForm">
								   <div class="row">
								   <div class="col-md-6">
									  <div class="form-group">
										 <label for="exampleInputEmail1">Title</label>
										 <input id="id" name="id"  class="form-control" type="hidden" value="<?php echo $id; ?>">
										 <input id="signup-username" name="title" value="<?php echo $row->title; ?>"  class="form-control regcom sample" data-parsley-pattern="^[a-zA-Z]+$" data-parsley-minlength="6"  data-parsley-maxlength="15" 	 required="" placeholder="Title">
									  </div>
									
									  <div class="form-group">
										 <label for="exampleInputEmail1">Description</label>
										 <input type="text" name="description" value="<?php echo $row->description; ?>" class="form-control regcom " id="signup-email" placeholder="description" required="" >
									  </div>
									  
									  
									  <!-- /.form group -->	  
									  <div class="form-group">
										 <button type="submit" class="btn btn-primary" value="Submit"  name="Save" > Save </button>
										 					  
									  </div>
								   </div>
								  
                                    </div>
                                </div>
								   </div>
								   </div>
								</form>
								<!-- -->
                            </div>
                        </div>
                    </div>
				</div>
			</div>		



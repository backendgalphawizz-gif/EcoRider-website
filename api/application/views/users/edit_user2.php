<style type="text/css">
   .btn-file {
     border-radius: 23px;
    background-color: #99c83d;
    position: relative;
    overflow: hidden;
    color: white;
    letter-spacing: .5px;
}
.btn-file input[type=file] {
    position: absolute;
    top: 0;
    right: 0;
    min-width: 100%;
    min-height: 100%;
    font-size: 100px;
    text-align: right;
    filter: alpha(opacity=0);
    opacity: 0;
    outline: none;
    
    cursor: inherit;
    display: block;
}

</style>
<div id="content-wrapper" class="d-flex flex-column">
   <div id="content">
      <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top">
         <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
         <i class="fa fa-bars"></i>
         </button>
         <h1 class="h3 mb-0 text-gray-800"> Edit Profile </h1>
         <!-- Topbar Navbar -->
         <ul class="navbar-nav ml-auto">
            <!-- Nav Item - Alerts -->
            <li class="nav-item">
               <a class="nav-link" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               <span><img src="<?php echo base_url($this->config->item("new_theme")."/assets/img/top_menu_icn1.png");?>"></span>
               </a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               <span><img src="<?php echo base_url($this->config->item("new_theme")."/assets/img/top_menu_icn2.png");?>"></span>
               <span class="badge badge-danger badge-counter">3+</span>
               </a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               <span><img src="<?php echo base_url($this->config->item("new_theme")."/assets/img/top_menu_icn3.png");?>"></span>
               </a>
            </li>
            <!-- Nav Item - User Information -->
            <li class="nav-item">
               <a class="nav-link" href="#" id="">
               <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo ""._get_current_user_name($this)."" ; ?>
               </span>
               <?php 
                  $z = _get_current_user_id($this);
                  $img=$this->db->query("SELECT * FROM `users` where user_id='".$z."' ") ;
                  $image= $img->result();
                  //echo $z;
                  foreach($image as $row){
                  ?>
               <img class="img-profile rounded-circle" src="<?php echo $this->config->item('base_url').'/uploads/profile/'.$row->user_image ?>" />
               <?php } ?>
               </a>
            </li>
         </ul>
         <!-- </div> -->
      </nav>
      <div class="container-fluid">
         <?php  if(isset($error)){ echo $error; }
            echo $this->session->flashdata('message'); 
            ?>
         <div class="row">
            <form form action="" method="post" enctype="multipart/form-data" class="form-horizontal" >
               <div class="col-md-12">
                  <div class="main_bg_box">
                     <div class="add_product">
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Name  first</label>
                              <input type="text" name="firstname" class="form-control" value="<?php echo $user->firstname; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Last Name </label>
                              <input type="text" name="lastname" class="form-control"  placeholder="Product Name" value="<?php echo $user->lastname; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Mobile No.</label>
                              <input type="text" name="user_phone" class="form-control" value="<?php echo $user->user_phone; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Email</label>
                              <input type="text" name="user_email" class="form-control" value="<?php echo $user->user_email; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Date of Birth</label>
                              <input type="date" name="user_bdate" class="form-control" value="<?php echo $user->user_bdate; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Gender</label>
                              <input type="text" name="gender" class="form-control" value="<?php echo $user->gender; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <!-- <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Shop Name </label>
                              <input type="text" name="product_name" class="form-control" value="<?php echo $user->shop_name; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Shop Number</label>
                              <input type="text" name="product_name" class="form-control" value="<?php echo $user->shop_number; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div> -->
                        <div class="col-md-12">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Full Address</label>
                              <input type="text" name="street_address" class="form-control" value="<?php echo $user->street_address; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">City</label>
                              <input type="text" name="user_city" class="form-control" value="<?php echo $user->user_city; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">State</label>
                              <input type="text" name="user_state" class="form-control" value="<?php echo $user->user_state; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">ID Card Name</label>
                              <input type="text" name="id_card_name" class="form-control" value="<?php echo $user->id_card_name; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Pan card No.</label>
                              <input type="text" name="pan_card_number" class="form-control" value="<?php echo $user->pan_card_number; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                       <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Bank Account Holder Name</label>
                              <input type="text" name="bankAcoountHolderName" class="form-control" value="<?php echo $user->bankAcoountHolderName; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Bank Name</label>
                              <input type="text" name="bankName" class="form-control" value="<?php echo $user->bankName; ?>" />
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">Account No.</label>
                              <input type="text" name="accountNo" class="form-control" value="<?php echo $user->accountNo; ?>"/>
                              <span class="material-input"></span>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group label-floating is-empty">
                              <label class="label-on-left">IFSC Code</label>
                              <input type="text" name="ifscCode" class="form-control" value="<?php echo $user->ifscCode; ?>" />
                              <span class="material-input"></span>
                           </div>
                        </div>

                        <div class="col-md-6"> 
                           <div class="form-group label-floating is-empty">
                            <label class="label-on-left">Profile Image:</label>  
                            <div>
                                <img src="<?php echo base_url();?>uploads/profile/<?php echo $user->user_image;?>" class="Payment_img " alt="product picture" style="border-radius: 56px;">
                                <span class="btn btn-file" style="margin:5%"><i class="fa fa-plus" aria-hidden="true" ></i>
                                <input type="file" name="pro_pic" value="pro_pic" class="FedCon-upload" >
                            </span> 
                            </div>

                            </div>
                        </div>

                        <div class="col-md-6"> 
                           <div class="form-group label-floating is-empty">
                            <label class="label-on-left">Add Id Proof doc</label>  
                            <div>
                                <img src="<?php echo base_url();?>uploads/profile/<?php echo $user->user_image;?>" class="Payment_img " alt="product picture" style="border-radius: 56px;">
                                <span class="btn btn-file" style="margin:5%"><i class="fa fa-plus" aria-hidden="true" ></i>
                                <input type="file" name="id_proof" value="id_proof" class="FedCon-upload" >
                                
                            </span> 
                            </div>

                            </div>
                        </div>                       


                        <div class="col-md-12">
   
                          <div class="form-group submit_btn">
                              <input type="submit" class="btn btn-fill btn-rose" value="Save And Exit" style="float: right!important;">
                          </div>
                                            
                        </div>
                     </div>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
   <script type="text/javascript">
     var _validFileExtensions = [".pdf", ".doc" , ".docx"];    
      function ValidateSingleInput(oInput) {
         
        if (oInput.type == "file") {
            var sFileName = oInput.value;
             if (sFileName.length > 0) {
                var blnValid = false;
                for (var j = 0; j < _validFileExtensions.length; j++) {
                    var sCurExtension = _validFileExtensions[j];
                    if (sFileName.substr(sFileName.length - sCurExtension.length, sCurExtension.length).toLowerCase() == sCurExtension.toLowerCase()) {
                        blnValid = true;
                        break;
                    }
                }
                 
                if (!blnValid) {
                    oInput.value = "";
                    $('#fileError').html("You can only upload PDF, DOC & Docx files Only.");
                    return false;
                }
            }
        }
        $('#fileError').html("");
        return true;
    }

    

   </script>
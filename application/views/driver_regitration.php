<?php  include getLanguageForsite();  ?> 
<style>
.car-contact {
   
    bottom: -233px;
    
}
</style>
<!--contact-->
<div class="container" >
<div class="" style="background: #e8e8e8;">
    <div class="container-fluid " style="    margin-bottom: 236px;">
       
        <div class="col-lg-12" style="padding: 0;">
            <div class="container-fluid ">
                <div class="col-lg-12 pad-cl-1" >
                    <div class="row">
                        <div class="col-lg-2"></div>
                        <div class="col-lg-8 bac-orange" >
                            <div class="contact-right">
                                <h4>Driver Register</h4>
                                <form name="driver_reg_form" id="contact_form" data-parsley-validate="">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="<?php echo $lang_name; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="<?php echo $lang_phone; ?>" data-parsley-minlength="10" data-parsley-maxlength="12" data-parsley-trigger="keyup" data-parsley-type="digits" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="<?php echo $lang_email; ?>" required>
                                    </div>
									<div class="form-group">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                    </div>
                                    <div class="form-group">
										<select class="form-control" name="car_type" id="car_type" required> 
											<?php foreach($cartypess as $cartyp){ ?>
												<option car_id="<?php echo $cartyp['id']; ?>" value="<?php echo $cartyp['car_type']; ?>" style="    color: black;"> <?php echo $cartyp['car_type']; ?></option>
											<?php } ?> 
										</select>
									</div>
									<div class="form-group">
										<label for="exampleInputCarNo">Car No.</label>
										<input type="text" class="form-control" id="car_no" name="car_no"  value="<?php echo $details->car_no; ?>" placeholder="Car no " required>
									
									</div>
									<div id="error_psw"><?php echo $lang_error_submission; ?></div>
									
                                    <div class="form-group">
                                        <button type="button" id="driver_reg" name="driver_reg" class="btn btn-default btn-cnt-send "><?php echo $lang_send; ?></button>
                                    </div>
									<div class="form-group">
										<span class="test12"></span>
									</div>
                                </form>

                                <div class="clearfix"></div>

                               

                            </div>
                        </div>
                        <div class="col-lg-2"></div>
                    </div>
                </div>

            </div>

             <div class="car-contact animated fadeInRight">
                 <img src="<?php echo base_url();?>assets/img/contact/1.png" class="img-responsive" alt="" />
             </div>
        </div>
    </div>

</div>
</div>
<!--contact-->
 
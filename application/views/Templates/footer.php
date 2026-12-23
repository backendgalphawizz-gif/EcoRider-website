<?php $get_lang=getLanguageForsite();

  include $get_lang; ?>
 
  <footer>
    <div class="container">
        <?php /*
        <div class="row">
            <div class="col-lg-1"></div>
            <div class="col-lg-10">
                <div class="footer-main">
                    <h3><?php echo $lang_our_cities; ?></h3>
                    <div class="row">
                        <div class="col-lg-3 col-xs-6">
                            <div class="footer-inner">
                                <img src="<?php echo base_url();?>assets/img/home/f-1.png" class="img-responsive hvr-grow" alt="" />
                                <div class="br-footer">
                                    <h4><?php echo $lang_bangalore; ?></h4>
                                    <ul>
                                        <li><?php echo $footer_content1; ?></li>
                                        <li><?php echo $footer_content2; ?></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-3 col-xs-6">
                            <div class="footer-inner">
                                <img src="<?php echo base_url();?>assets/img/home/f-2.png" class="img-responsive hvr-grow" alt="" />
                                <div class="br-footer">
                                    <h4><?php echo $lang_chennai; ?></h4>
                                    <ul>
                                        <li><?php echo $footer_content3; ?></li>
                                        <li><?php echo $footer_content4; ?></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-3 col-xs-6">
                            <div class="footer-inner">
                                <img src="<?php echo base_url();?>assets/img/home/f-2.png" class="img-responsive hvr-grow" alt="" />

                                <div class="br-footer">
                                    <h4><?php echo $lang_delhi; ?></h4>
                                    <ul>
                                        <li><?php echo $footer_content5; ?></li>
                                        <li><?php echo $footer_content6; ?></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-3 col-xs-6">
                            <div class="footer-inner">
                                <img src="<?php echo base_url();?>assets/img/home/f-4.png" class="img-responsive hvr-grow" alt="" />
                                <div class="br-footer" style="border-right: none;">
                                    <h4><?php echo $lang_hyderabad; ?></h4>
                                    <ul>
                                        <li><?php echo $footer_content7; ?></li>
                                        <li><?php echo $footer_content8; ?></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-1">
                <div class="social-media-footer">
                    <h5><?php echo $lang_social; ?></h5>
                    <ul>
                        <li><img src="<?php echo base_url();?>assets/img/home/s-1.png"/> </li>
                        <li><img src="<?php echo base_url();?>assets/img/home/s-2.png"/> </li>
                        <li><img src="<?php echo base_url();?>assets/img/home/s-3.png"/> </li>
                        <li><img src="<?php echo base_url();?>assets/img/home/s-4.png"/> </li>
                        <li><img src="<?php echo base_url();?>assets/img/home/s-5.png"/> </li>
                    </ul>
                </div>

            </div>
        </div> */ ?>
        <!-- -->
        <style>
            h3.widget-title {
                color: #fff;
                margin-bottom: 22px;
                text-transform: uppercase;
                font-weight: 400;
                letter-spacing: 0.528px;
                line-height: 1.5;
                position: relative;
                font-family: Arial, Helvetica, sans-serif;
                font-size: 16px;
                padding-bottom: 15px;
            }
            aside#pages {
                padding: 0;
                margin-top: 5px;
                margin-bottom: 28px;
            }
            #page_item_a{
            font-size: 18px;color: white;
            }
            .copy-right h6 {
                    color: #ffffff;
                    font-size: 18px;
                    font-family: 'Lato', sans-serif;
                    margin: 25px 0 30px 0;
                }
        </style>
         <!-- -->
        <section id="footer" class="bg-one">
              <div class="top-footer">
                <div class="container">
                  <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3">
                      <h3>About</h3>
                      <p id="page_item_a">India’s quickest and most amazing and affordable way to book and track a cab is here. Download our free Cab booking app now and make the most convenient and amazing cab service in your pockets, Be taxi ready always.</p>
                    </div>
                    <!-- End of .col-sm-3 -->
            
                    <div class="col-sm-3 col-md-3 col-lg-3">
                      <h3>Our Services</h3>
                      <ul>
                      
                        <li><a href="#"  id="page_item_a">Mumbai to Thane</a></li>
                        <li><a href="#" id="page_item_a">Mumbai to Mumbai Airport</a></li>
                        <li><a href="#" id="page_item_a">Mumbai to  Worli</a></li>
                        <li><a href="#"  id="page_item_a">Mumbai to Borivali</a></li>
                        <li><a href="#" id="page_item_a">Mumbai to Kandivali West</a></li>
                        <li><a href="#" id="page_item_a">Mumbai to  Bhiwandi</a></li>
                      </ul>
                    </div>
                    <!-- End of .col-sm-3 -->
            
                    <div class="col-sm-3 col-md-3 col-lg-3">
                      <h3>Quick Links</h3>
                      <ul>
                       
                        <li ><a href="<?php echo base_url();?>"  id="page_item_a"><?php echo $lang_home; ?></a></li>
                        <li><a href="#"  id="page_item_a"><?php echo $lang_blog; ?></a></li>
                        <li><a href="#"  id="page_item_a"><?php echo $lang_press; ?></a></li>
                        <li><a href="#"  id="page_item_a"><?php echo $lang_partners; ?></a></li>
                        <li><a href="#"  id="page_item_a"><?php echo $lang_sitemap_fares; ?></a></li>
						<?php 	if(!$this->session->userdata('name')){ ?>
						<li><a href="<?php echo base_url();?>callmycab/driver" id="page_item_a">Driver Registration</a></li>
						<?php } ?>	

                      </ul>
                    </div>
                    <!-- End of .col-sm-3 -->
            
                    <div class="col-sm-3 col-md-3 col-lg-3">
                        <h3>Connect with us</h3>
                      <ul>
                        
                        <li><a href="#" id="page_item_a">Facebook</a></li>
                        <li><a href="#" id="page_item_a">Twitter</a></li>
                        <li><a href="#" id="page_item_a">Youtube</a></li>
                        <li><a href="#" id="page_item_a">Pinterest</a></li>
                      </ul>
                    </div>
                    <!-- End of .col-sm-3 -->
                  </div>
                </div> <!-- end container -->
              </div>
             
            </section>
        
        
        <!-- -->
        
        <div class="row">
            <div class="col-md-6">
                <div class="copy-right">
                    <h6>© 2018 Cab Booking Pvt. Ltd Privacy Policy Terms of Service </h6>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="foot-nav">
                    
                </div>
            </div>
        </div>
    </div>
</footer>


<a href="#" id="back-to-top" title="Back to top"><img src="<?php echo base_url();?>assets/img/home/back-to-top.png"></a>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/js/jquery-1.9.1.min.js"></script><script type="text/javascript" src="<?php echo base_url();?>assets/js/js/parsley.js"></script>
<script src="<?php echo base_url();?>assets/js/jquery-ui.js"></script>
<script src="<?php echo base_url();?>assets/js/jquery-timepicker-min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/js/script.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/js/sweetalert.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/js/mains.js"></script>
 
</body>
</html>

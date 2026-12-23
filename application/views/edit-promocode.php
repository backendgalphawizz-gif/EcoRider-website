<?php include "includes/admin_header.php";  ?>
<style type="text/css">
.select2-container--default.select2-container--focus .select2-selection--multiple {
    border: 1px solid #333 !important;
} 
.select2 .select2-container .select2-container--default .select2-container--focus {
    border: 1px solid #333 !important;
}
.select2-container--default .select2-selection--multiple {
    border: 1px solid #c8c8c8 !important;

    min-height: 38px;
    padding-top: 2px;
    overflow: auto;
    padding-left: 5px;
    max-height: 50px;
}
.select2-search__field {
    background-color: white !important;
}
.select2-dropdown .select2-dropdown--below {
    border: 1px solid #333 !important;
}
/*.select2-results {
    background-color: #444;
    height: 100px;
    color: #222;
}*/
.select2-results__options {
    height: 100px;
}

</style>
<!-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css"> -->
<!-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-bootstrap/0.5pre/assets/css/bootstrap.min.css"> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Edit Promo Code</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">PM</li>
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
                <div class="promo-add"></div>
            </div>
            <!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <!-- -->
                        <?php
                        $id = $_GET['idp'];
                        $query = $this->db->query("SELECT * FROM  promocode WHERE  id ='$id'");
                        $row = $query->row(' promocode');
                        ?>
                        <form role="form" method="post"  action="<?php echo site_url('admin/update_promocode');?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Promo Code</label>
                                        <input class="form-control" value="<?php echo $row->id; ?>" name="id" id="id" type="hidden">
                                        <input class="form-control regcom" value="<?php echo $row->promocode; ?>" placeholder="Promo Code" name="promocode" id="promocode">
                                        <label id="promocode-error" class="error" for="promocode"></label>
                                    </div>
                                    </div>
                                                      <div class="col-md-6">
                                                                   <div class="form-group">
                                      <label>User</label>
                                    <div id="clr_cont" class="contains">
                                              <?php
                                            $query1 = $this->db->query("SELECT * FROM userdetails ORDER BY id DESC");
                                            $driver_details  = $query1->result_array('userdetails');
                                               $driver_id = explode(",", $row->user_id);
                                            ?>
                                        <select class="fav_clr form-control" name="user_id[]" multiple="multiple"  >
                                            <option value="all" >all</option>
                                           <?php foreach ($driver_details as $diver) { ?>
                                                                                                   
                                                                                                    ?>  
                                            
                                            <option value="<?php echo $diver['id'] ?>" <?php if (in_array($diver['id'], $driver_id)) echo 'selected="selected"'; ?>><?php echo $diver['username'] ?></option>
                                           <?php } ?>
                                        </select>
                                    </div>

                                    </div>
                                     <!--    <div class="form-group">
                                            <label>User</label>
                                            <?php
                                            $query1 = $this->db->query("SELECT * FROM userdetails ");
                                            $driver_details  = $query1->result_array('userdetails');
                                               $driver_id = explode(",", $row->user_id);
                                            ?>
                                            <select name="user_id[]" class=" des form-control"  id="choices-multiple-remove-button" multiple>


                                                <?php foreach ($driver_details as $diver) { ?>

                                            <option value="<?php echo $diver['id'] ?>" <?php if (in_array($diver['id'], $driver_id)) echo 'selected="selected"'; ?>><?php echo $diver['username'] ?></option>
                                                <?php  } ?>
                                            </select>

                                        </div> -->
                                    </div>


                                    
                                    <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="promo_amount">No Of Uses</label>
                                 
                                        <input class="form-control regcom" placeholder="no of users" type="number" min="0" name="no_users"  value="<?php echo $row->no_users; ?>" >
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Type</label>
                                        <select class="form-control regcom select2" style="width: 100%;" name="type" id="promo_type" onchange="myFunction()">
                                        <option value="">Select Type</option>
                                        <option value="Fixed" <?php if ($row->type == 'Fixed') echo 'selected'; ?>>Fixed</option>
                                            <option value="Percentage" <?php if ($row->type == 'Percentage') echo 'selected'; ?>>Percentage</option>
                                        </select>
                                    </div>
                                </div>

                                

                                                      <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="promo_amount" id="promo_amo">Amount</label>
                                        <p id="demo"></p>
                                        <input class="form-control regcom sample" value="<?php echo $row->amount; ?>" name="amount" id="amount" type="number" min="0">
                                    </div>
                                </div>



                                <div class="col-md-6" id="add_user1">
                                    <div class="form-group">
                                        <label>Min Booking Amount</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <!-- <span class="input-group-text"><i class="icon-calender"></i></span> -->
                                            </div>
                                            <input type="number" class="form-control pull-right datepicker regcom" id="datepicker" placeholder="Min Booking Amount" name="min_order_amount"  value="<?php echo $row->min_order_amount; ?>">
                                        </div>
                                        <label id="startdate-error" class="error" for="startdate"></label>
                                        <!-- /.input group -->
                                    </div>
                                </div>
                                <!-- /.form group -->
                                <div class="col-md-6" id="add_user">
                                    <div class="form-group">
                                        <label>Max Order Amount</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <!-- <span class="input-group-text"><i class="icon-calender"></i></span> -->
                                            </div>
                                            <input type="number" id="datepicker"  class="form-control pull-right datepicker regcom" placeholder="Max Booking Amount" name="max_order_amount"  value="<?php echo $row->max_order_amount; ?>" >
                                        </div>
                                        <label id="enddate-error" class="error" for="enddate"></label>
                                        <!-- /.input group -->
                                    </div>
                                </div>


                                <div class="col-md-6 d-none">
                                    <div class="form-group">
                                        <label>Type</label>
                                        <select class="form-control select2" style="width: 100%;" name="type">
                                            
                                        </select>
                                        <label id="type-error" class="error" for="type"></label>

                                    </div>
                                </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Message</label>
                                            <textarea name="message" class="form-control" rows="3"><?php echo $row->message; ?></textarea>
                                            <!-- <input class="form-control regcom"  placeholder="message" type="text" min="0" name="message" id="amount"> -->
                                        </div>
                                    </div>
                         
                    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="icon-calender"></i></span>
                                            </div>
                                            <input type="date" value="<?php echo date('Y-m-d', strtotime($row->startdate)); ?>" class="form-control pull-right datepicker regcom" placeholder="DD/MM/YYYY" name="startdate" id="startdate">
                                        </div>
                                        <label id="startdate-error" class="error" for="startdate"></label>
                                        <!-- /.input group -->
                                    </div>
                                </div>
                                    <!-- /.form group -->
                                                      <div class="col-md-6">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="icon-calender"></i></span>
                                            </div>
                                            <input type="date" value="<?php echo date('Y-m-d', strtotime($row->enddate)); ?>" class="form-control pull-right datepicker regcom" placeholder="DD/MM/YYYY" name="enddate" id="enddate">
                                        </div>
                                        <label id="enddate-error" class="error" for="enddate"></label>
                                        <!-- /.input group -->
                                    </div>
                                </div>
                                     <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select class="form-control regcom select2" style="width: 100%;" name="status">
                                            <option value="">Select</option>
                                            <option <?php if ($row->status == '1') echo 'selected'; ?> value="1">Active</option>
                                            <option <?php if ($row->status == '0') echo 'selected'; ?> value="0">InActive</option>
                                        </select>
                                    </div>
                                    
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Select Vehicle Type</label>
                                        <select class="form-control regcom select2" style="width: 100%;" name="vehicle_type" required>
                                        <option value="">Select Type</option>
                                            <option <?php if ($row->vehicle_type == '1') echo 'selected'; ?> value="1">Bike</option>
                                            <option <?php if ($row->vehicle_type == '2') echo 'selected'; ?> value="2" >Car</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                	           <div class="form-group">
                                        <input type="submit" class="btn btn-primary " value="Submit " name="Save" >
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
    <script src="<?php echo base_url(); ?>assets/js/validation.js"></script>

    <script>
function myFunction() {
  var x = document.getElementById("promo_type").value;

  if(x=='Fixed')
  {
    var element1 = document.getElementById("promo_amo");
    element1.classList.add("d-none");
  document.getElementById("demo").innerHTML = "Amount";
  }
  else{
    var element1 = document.getElementById("promo_amo");
    element1.classList.add("d-none");
    document.getElementById("demo").innerHTML = "Percentage";
  }
}
</script>
    <script type="text/javascript">
        $("#promocode_reg").validate({
            rules: {
                promocode: "required",
                type: "required",
                amount: "required",
                startdate: "required",
                enddate: "required",
                status: "required",

            },
            submitHandler: function(form) {
                var value = $("#promocode_reg").serialize();

                $.ajax({
                    url: '<?php echo base_url(); ?>admin/update_promocode',
                    type: 'post',
                    data: value,
                    success: function(res) {
                        $(".promo-add").show();
                        console.log(res);
                        if (res == 1) {
                            $(".promo-add").html('<p class="success">Promo Code Updated Successfully</p>');
                            setTimeout(function() {
                                $(".promo-add").hide();
                            }, 1500);
                            //window.location.href="<?php echo base_url(); ?>index.php/admin/pointview";
                        } else {
                            $(".promo-add").html('<p class="error">Errorr </p>');
                            setTimeout(function() {
                                $(".promo-add").hide();
                            }, 1500);
                        }
                    }
                });
                return false;
            }
        });
    </script>
    <?php include "includes/admin-footer.php";  ?>

<!--      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#multiselect').multiselect({
                buttonWidth: '160px',
                includeSelectAllOption: true,
                nonSelectedText: 'Select an Option'
            });
        });

        function getSelectedValues() {
            var selectedVal = $("#multiselect").val();
            for (var i = 0; i < selectedVal.length; i++) {
                function innerFunc(i) {
                    setTimeout(function() {
                        location.href = selectedVal[i];
                    }, i * 2000);
                }
                innerFunc(i);
            }
        }
    </script>

<script type="text/javascript">
    $(document).on('change', '#promo_type', function() {


        if ($(this).val() == 'Fixed') {
            // var element1 = document.getElementById("add_user1");
            //  element1.classList.add("d-none");
            //  var element4 = document.getElementById("add_user");
            //  element4.classList.remove("d-none");

            var element3 = document.getElementById("add_user");
            element3.classList.add("d-none");
        } else {
            var element2 = document.getElementById("add_user");
            element2.classList.remove("d-none");
            
            var element3 = document.getElementById("add_user1");
            element3.classList.remove("d-none");
        }

    
    })
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<!-- <script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script type="text/javascript">
  $(document).ready(function(){
    
     var multipleCancelButton = new Choices('#choices-multiple-remove-button', {
        removeItemButton: true
      }); 
     
     
 });
</script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
    $('.fav_clr').select2({
        placeholder: 'Select User',
        width: '100%',
        border: '1px solid #e4e5e7',
    });
});

$('.fav_clr').on("select2:select", function (e) { 
           var data = e.params.data.text;
           if(data=='all'){
            $(".fav_clr > option").prop("selected","selected");
            $(".fav_clr").trigger("change");
           }
      });


</script>
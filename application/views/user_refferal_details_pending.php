<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor"> User Referral Details Pending</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">UM</li>
                <li class="breadcrumb-item active">View All</li>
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
            <?php if ($this->session->flashdata('error_false')) { ?>
                <div class="alert alert-success col-md-12">
                    <center> <?= $this->session->flashdata('error_false') ?> </center>
                </div>
            <?php } ?>
            <?php if ($this->session->flashdata('error_true')) { ?>
                <div class="alert alert-danger col-md-12">
                    <center> <?= $this->session->flashdata('error_true') ?> </center>
                </div>
            <?php } ?>
            <div class="col-12">

                <div class="card">

                    <div class="card-body">

                        <div class="table-responsive m-t-40">
                            <table id="example239" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Referral Name</th>
                                        <th>Refer Name</th>
                                        <th>Complete Ride</th>
                                        <th>Pending Ride</th>
                                        <th>Total Ride</th>
                                        <th>Transfer Amount</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>
                                <?php $userdetails = array();
                                /*$query1 = $this->db->query("SELECT count(id) as total,driver_id,id  FROM  rides_complete Group By driver_id ");*/
                                $places = $this->db->query("SELECT *  FROM  userdetails where friends_code !=0")->result_array('places');
                                ?>
                                <tbody>
                                    <?php 
                                    // echo "<pre>";
                                    // print_r($places);
                                    // exit;
                                    if (isset($places) && $places != null) {
                                        $i = 1; ?>
                                        <?php foreach ($places  as $row1) {

                                             $friends_code=$row1['friends_code'];
                                            $query = $this->db->query("SELECT * FROM `userdetails` where referral_code=$friends_code"); 
                                                $use_reffer= $query->row_array();
                                            $use_reffer_name="";
                                                if(!empty($use_reffer)){

                                                    $use_reffer_name=$use_reffer['username']."-".$use_reffer['mobile'];


                                                }





                                            $date = date("Y-m-d");
                                            $user_id = $row1['id'];
                                            $sql_user = "Select * from refferal_setting where type='User'";
                                            $query_user = $this->db->query($sql_user);

                                            $places2  = $query_user->result_array('places');

                                            $no_trips = @$places2[0]['minimum_booking_reffer'];

                                            $amount = @$places2[0]['refferal_amount'];

                                            $query1 = $this->db->query("SELECT count(id) as total   FROM  rides_complete  where user_id =$user_id having total < $no_trips");

                                            // echo $this->db->last_query();
                                            // exit;

                                            $row_total  = $query1->row_array();
                                           
                                            if (!empty($places) && !empty( $row_total )) {

                                        ?>
                                                <tr class="odd gradeX">

                                                    <td class="center"> <?php echo $i; ?></td>
                                                      <td class="center"> <?php echo $use_reffer_name; ?></td>
                                                    <td class="center"> <?php echo $row1['username']."-".$row1['mobile']; ?></td>
                                                   
                                                    <td class="center"> <?php echo  $row_total['total']; ?></td>
                                                     <td class="center"> <?php echo $no_trips-$row_total['total']; ?></td>
                                                    <td class="center"> <?php echo $no_trips; ?></td>

                                                    <td class="center"> <?php echo $amount; ?></td>
                                                    <td class="center">Pending</td>


                                                </tr>
                                        <?php }
                                            $i++;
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
    <script>
        $(function() {

            $(document).on('click', "#example1 .delete", function() {
                var r = confirm("Are you sure want to delete the user details ");
                if (r == true) {
                    var th = $(this);
                    var id = $(this).attr('title');
                    $.ajax({
                        url: '<?php echo base_url(); ?>admin/delete',
                        type: 'post',
                        data: {
                            'id': id
                        },
                        success: function(cancel) {
                            console.log(cancel);
                            if (cancel == 1) {
                                th.hide();
                                location.reload();
                            } else {
                                alert("err");
                            }
                        }
                    });
                }

            });
        });
    </script>
    <?php include "includes/admin-footer.php";  ?>
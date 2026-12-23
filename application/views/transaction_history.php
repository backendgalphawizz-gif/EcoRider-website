<?php include "includes/admin_header.php";  ?>
<style>
    .view-info {
        font-size: 14px;
    }

    .dashblock .card {
        margin: 10px 10px 0 0;
    }
</style>

<div class="page-wrapper">


    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Transaction</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item active">Transaction</li>
            </ol>
        </div>

    </div>

    <div class="container-fluid dashblock">


        <div class="row">


            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">

                            <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>

                                        <th>User Name</th>
                                        <th>User Phone</th>
                                        <th>User Email</th>
                                        <th>Booking Id</th>
                                        <th>Amount</th>
                                        <th>Transaction Type</th>
                                        <th>Transaction Id</th>
                                        <th>Date</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $amount = 0;
                                    if (!empty($transactions)) {
                                        $i = 1;
                                        foreach ($transactions as $row1) {
                                    ?>
                                            <tr class="odd gradeX">
                                                <td class="center"><?php echo $i; ?></td>
                                                <td class="center"><?php echo htmlspecialchars($row1['user_name']); ?></td>
                                                <td class="center"><?php echo htmlspecialchars($row1['user_email']); ?></td>
                                                <td class="center"><?php echo htmlspecialchars($row1['user_phone']); ?></td>
                                                <td class="center"><?php echo htmlspecialchars($row1['booking_id']); ?></td>
                                                <td class="center"><?php echo htmlspecialchars($row1['amount']); ?></td>
                                                <td class="center"><?php echo htmlspecialchars($row1['payment_mode']); ?></td>
                                               <td class="center">
  <?php
    $id = $row1['transaction_id'] ?? '-';
    echo htmlspecialchars(($id === null || $id === '' || strtolower($id) === 'null') ? '-' : $id);
  ?>
</td>
                                                <td class="center"><?php echo date('d-m-Y', strtotime($row1['created_at'])); 
                                                                    ?></td>
                                            </tr>
                                        <?php
                                            $i++;
                                        }
                                    } else {
                                        ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="8">No data available.</td>
                                        </tr>
                                    <?php } ?>



                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php include "includes/admin-footer.php";  ?>
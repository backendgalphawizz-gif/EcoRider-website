<?php include "includes/admin_header.php";  ?>
    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Driver Wallet Recharge</h3>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Drivers Wallet Balance</h4>
                            <div class="table-responsive m-t-40">
                                <table id="driverWalletTable" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Driver ID</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Wallet Balance</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($drivers)): ?>
                                            <?php foreach ($drivers as $driver): ?>
                                                <?php
                                                $wallet_balance = floatval($driver->wallet_amount);
                                                $row_class = ($wallet_balance < 0) ? 'table-danger' : '';
                                                $status_badge = ($wallet_balance < 0) ? '<span class="badge badge-danger">Negative Balance</span>' : '<span class="badge badge-success">Positive</span>';
                                                ?>
                                                <tr class="<?php echo $row_class; ?>">
                                                    <td><?php echo $driver->id; ?></td>
                                                    <td><?php echo htmlspecialchars($driver->user_name); ?></td>
                                                    <td><?php echo htmlspecialchars($driver->phone); ?></td>
                                                    <td>
                                                        <strong style="<?php echo ($wallet_balance < 0) ? 'color: red;' : ''; ?>">
                                                            ₹ <?php echo number_format($wallet_balance, 2); ?>
                                                        </strong>
                                                    </td>
                                                    <td><?php echo $status_badge; ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-primary btn-sm" onclick="rechargeWallet(<?php echo $driver->id; ?>, '<?php echo addslashes($driver->user_name); ?>', <?php echo $wallet_balance; ?>)">
                                                            <i class="fa fa-money"></i> Recharge
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center">No drivers found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recharge Modal -->
    <div class="modal fade" id="rechargeModal" tabindex="-1" role="dialog" aria-labelledby="rechargeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" action="<?php echo base_url('admin/driver_wallet_recharge'); ?>">
                    <div class="modal-header">
                        <h4 class="modal-title" id="rechargeModalLabel">Recharge Driver Wallet</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="driver_id" id="driver_id">
                        <div class="form-group">
                            <label>Driver Name:</label>
                            <input type="text" class="form-control" id="driver_name" readonly>
                        </div>
                        <div class="form-group">
                            <label>Current Balance:</label>
                            <input type="text" class="form-control" id="current_balance" readonly>
                        </div>
                        <div class="form-group">
                            <label>Recharge Amount: <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" required min="0.01" step="0.01" placeholder="Enter amount to recharge">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="recharge_wallet" value="1" class="btn btn-success">
                            <i class="fa fa-check"></i> Recharge Wallet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function rechargeWallet(driverId, driverName, currentBalance) {
            $('#driver_id').val(driverId);
            $('#driver_name').val(driverName);
            $('#current_balance').val('₹ ' + parseFloat(currentBalance).toFixed(2));
            $('#rechargeModal').modal('show');
        }

        $(document).ready(function() {
            $('#driverWalletTable').DataTable({
                "order": [
                    [3, "asc"]
                ], 
                "pageLength": 25
            });
        });
    </script>
  <?php include "includes/admin-footer.php";  ?>

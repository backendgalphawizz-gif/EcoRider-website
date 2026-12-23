<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
	<div class="row page-titles">
		<div class="col-md-5 align-self-center">
			<h3><?= ucfirst($type) ?> Referral History</h3> 
		</div>
		<div class="col-md-7 align-self-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
				<li class="breadcrumb-item active"><?= ucfirst($type) ?> Referral History</li>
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


			<div class="col-12">
				<div class="card">
					<div class="card-body">

						<form method="post" action="<?= base_url('admin/refferal_setting_update'); ?>">
							<input type="hidden" name="id" value="<?= $reffer->id ?>">

							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<label for="refferal_amount" class="col-form-label">Referral Amount</label>
										<input id="refferal_amount" name="refferal_amount" type="number" value="<?= $reffer->refferal_amount ?>" class="form-control" required min="1">
									</div>
								</div>

								<div class="col-sm-6">
									<div class="form-group">
										<label for="reffer_amount" class="col-form-label">Referral Amount (Friend)</label>
										<input id="reffer_amount" name="reffer_amount" type="number" value="<?= $reffer->reffer_amount ?>" class="form-control" required min="1">
									</div>
								</div>

								<div class="col-sm-6">
									<div class="form-group">
										<label for="minimum_booking_reffer" class="col-form-label">Minimum Booking Referral</label>
										<input id="minimum_booking_reffer" name="minimum_booking_reffer" type="number" value="<?= $reffer->minimum_booking_reffer ?>" class="form-control" required min="1">
									</div>
								</div>

								<div class="col-sm-6">
									<div class="form-group">
										<label for="no_person" class="col-form-label">No Of Person</label>
										<input id="no_person" name="no_person" type="number" value="<?= $reffer->no_person ?>" class="form-control" required min="1">
									</div>
								</div>

								<div class="col-sm-6">
									<div class="form-group">
										<label for="is_enabled" class="col-form-label">Is Enabled</label>
										<select id="is_enabled" name="is_enabled" class="form-control" required>
											<option value="1" <?= ($reffer->is_enabled == 1) ? 'selected' : '' ?>>Yes</option>
											<option value="0" <?= ($reffer->is_enabled == 0) ? 'selected' : '' ?>>No</option>
										</select>
									</div>
								</div>

								<!-- <input type="hidden" name="type" value="User"> -->

								<div class="col-sm-6">
									<div class="form-group">
										<label for="type" class="mr-2 font-weight-bold">Referral Type:</label>
										<select name="type" id="type" class="form-control mr-3" onchange="this.form.submit()">
											<option value="User" <?= ($type == 'User') ? 'selected' : ''; ?>>User</option>
											<option value="Driver" <?= ($type == 'Driver') ? 'selected' : ''; ?>>Driver</option>
										</select>
									</div>
								</div>

								<div class="col-sm-12">
									<div class="form-group">
										<button name="submit" type="submit" class="btn btn-primary">Submit</button>
									</div>
								</div>
								
							</div>
						</form>



					</div>
				</div>
			</div>

			<div class="col-12 bottom_pagination">
				<div class="card">
					<div class="card-body">
						<div class="table-responsive m-t-40">

							<table id="referralTable" class="table table-bordered display nowrap">

								<thead>
									<tr>
										<th>#</th>
										<th>Referrer Name</th>
										<th>Referrer Mobile</th>
										<th>Friend Name</th>
										<th>Friend Mobile</th>
										<th>Ride ID</th>
										<th>Referrer Bonus</th>
										<th>Friend Bonus</th>
										<th>Status</th>
										<th>Date</th>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($list)) {
										$i = 1;
										foreach ($list as $row) { ?>
											<tr>
												<td><?= $i++; ?></td>
												<td><?= $row['referrer_name'] ?? '-'; ?></td>
												<td><?= $row['referrer_mobile'] ?? '-'; ?></td>
												<td><?= $row['friend_name'] ?? '-'; ?></td>
												<td><?= $row['friend_mobile'] ?? '-'; ?></td>
												<td><?= $row['ride_id'] ?? '-'; ?></td>
												<td><?= $row['referral_bonus'] ?? '0'; ?></td>
												<td><?= $row['friend_bonus'] ?? '0'; ?></td>
												<td><?= $row['status'] ?? 'rewarded'; ?></td>
												<td><?= date('d-m-Y H:i A', strtotime($row['created_at'])); ?></td>
											</tr>
										<?php }
									} else { ?>
										<tr>
											<td colspan="10">No referral history found.</td>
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
</div>






<!-- <script>
	$(function() {
		$(document).on('click', "#example23 .delete", function() {
			var r = confirm("Are you sure want to delete the Taxi details ");
			if (r == true) {
				var th = $(this);
				var id = $(this).attr('title');
				$.ajax({
					url: '<?php echo base_url(); ?>admin/delete_taxi',
					type: 'post',
					data: {
						'id': id
					},
					success: function(cancel) {
						$(".editbook").show();
						console.log(cancel);
						if (cancel == 1) {
							$(".editbook").html('<p class="success">Delete Successfully</p>');
							setTimeout(function() {
								$(".editbook").hide();
							}, 3000);
							th.hide();
							location.reload();
						} else {
							$(".editbook").html('<p class="error">Error!! </p>');
							setTimeout(function() {
								$(".editbook").hide();
							}, 3000);
						}
					}
				});
			}
		});

	});
</script> -->

<script>
$(document).ready(function() {

    var table = $('#referralTable').DataTable({
        scrollX: true,
        scrollCollapse: true,
        autoWidth: false,   
        dom: 'Bfrtip',
        buttons: ['csv', 'excel', 'pdf'],
        responsive: false,  
        pageLength: 10,
        order: [],
        language: {
            searchPlaceholder: "Search referrals...",
            search: ""
        }
    });

    table.columns.adjust().draw();
});
</script>


<?php include "includes/admin-footer.php";  ?>
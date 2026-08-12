<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$status = $_GET['status'] ?? "";

$where = "";
if ($status != "") {
    $safe_status = mysqli_real_escape_string($conn, $status);
    $where = "WHERE maintenance_requests.status='$safe_status'";
}

$total_cost = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(repair_cost),0) total FROM maintenance_requests $where"))['total'];

$requests = mysqli_query($conn, "
SELECT maintenance_requests.*, tenants.full_name, rooms.room_number
FROM maintenance_requests
LEFT JOIN tenants ON maintenance_requests.tenant_id = tenants.id
LEFT JOIN rooms ON maintenance_requests.room_id = rooms.id
$where
ORDER BY maintenance_requests.id DESC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Maintenance Report</h4>
            <small>Total repair cost: KSh <?php echo number_format($total_cost, 2); ?></small>
        </div>
        <button onclick="window.print()" class="quick-btn dark">Print</button>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <select name="status" class="form-control">
                        <option value="">All Requests</option>
                        <option <?php if($status=="Pending") echo "selected"; ?>>Pending</option>
                        <option <?php if($status=="In Progress") echo "selected"; ?>>In Progress</option>
                        <option <?php if($status=="Completed") echo "selected"; ?>>Completed</option>
                        <option <?php if($status=="Cancelled") echo "selected"; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="quick-btn w-100">Filter</button>
                </div>
            </div>
        </form>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Issue</th>
                    <th>Tenant</th>
                    <th>Room</th>
                    <th>Priority</th>
                    <th>Assigned To</th>
                    <th>Cost</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($requests)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['issue_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['room_number'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['priority']); ?></td>
                        <td><?php echo htmlspecialchars($row['assigned_to']); ?></td>
                        <td>KSh <?php echo number_format($row['repair_cost'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "../../includes/footer.php"; ?>
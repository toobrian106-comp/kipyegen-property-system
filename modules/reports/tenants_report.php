<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$status = $_GET['status'] ?? "";

$where = "";
if ($status != "") {
    $safe_status = mysqli_real_escape_string($conn, $status);
    $where = "WHERE tenants.status='$safe_status'";
}

$tenants = mysqli_query($conn, "
SELECT tenants.*, rooms.room_number
FROM tenants
LEFT JOIN rooms ON tenants.room_id = rooms.id
$where
ORDER BY tenants.full_name ASC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Tenants Report</h4>
            <small>Tenant contacts, rooms and status report</small>
        </div>
        <button onclick="window.print()" class="quick-btn dark">Print</button>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <select name="status" class="form-control">
                        <option value="">All Tenants</option>
                        <option <?php if($status=="Active") echo "selected"; ?>>Active</option>
                        <option <?php if($status=="Inactive") echo "selected"; ?>>Inactive</option>
                        <option <?php if($status=="Evicted") echo "selected"; ?>>Evicted</option>
                        <option <?php if($status=="Moved Out") echo "selected"; ?>>Moved Out</option>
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
                    <th>Tenant Code</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>ID No.</th>
                    <th>Room</th>
                    <th>Occupation</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($tenants)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['tenant_code']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['national_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['room_number'] ?? 'None'); ?></td>
                        <td><?php echo htmlspecialchars($row['occupation']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "../../includes/footer.php"; ?>
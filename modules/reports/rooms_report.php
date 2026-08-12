<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$status = $_GET['status'] ?? "";

$where = "";
if ($status != "") {
    $safe_status = mysqli_real_escape_string($conn, $status);
    $where = "WHERE rooms.status='$safe_status'";
}

$rooms = mysqli_query($conn, "
SELECT rooms.*, properties.property_name, room_types.type_name
FROM rooms
LEFT JOIN properties ON rooms.property_id = properties.id
LEFT JOIN room_types ON rooms.room_type_id = room_types.id
$where
ORDER BY rooms.room_number ASC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Rooms Report</h4>
            <small>Room occupancy and rental pricing report</small>
        </div>
        <button onclick="window.print()" class="quick-btn dark">Print</button>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <select name="status" class="form-control">
                        <option value="">All Rooms</option>
                        <option <?php if($status=="Vacant") echo "selected"; ?>>Vacant</option>
                        <option <?php if($status=="Occupied") echo "selected"; ?>>Occupied</option>
                        <option <?php if($status=="Reserved") echo "selected"; ?>>Reserved</option>
                        <option <?php if($status=="Under Maintenance") echo "selected"; ?>>Under Maintenance</option>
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
                    <th>Room</th>
                    <th>Property</th>
                    <th>Type</th>
                    <th>Floor</th>
                    <th>Rent</th>
                    <th>Deposit</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($rooms)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['property_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['type_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['floor']); ?></td>
                        <td>KSh <?php echo number_format($row['monthly_rent'], 2); ?></td>
                        <td>KSh <?php echo number_format($row['deposit'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "../../includes/footer.php"; ?>
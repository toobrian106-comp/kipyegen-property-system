<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

if (!isset($conn) && isset($db)) {
    $conn = $db;
}

if (!isset($conn)) {
    die("Database connection not established.");
}

$message = "";

$tenants = mysqli_query($conn, "
    SELECT tenants.*, rooms.room_number 
    FROM tenants 
    LEFT JOIN rooms ON tenants.room_id = rooms.id
    WHERE tenants.status='Active'
    ORDER BY tenants.full_name ASC
");

$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number ASC");

if (isset($_POST['save_lease'])) {
    $tenant_id = intval($_POST['tenant_id']);
    $room_id = intval($_POST['room_id']);
    $lease_start = $_POST['lease_start'];
    $lease_end = $_POST['lease_end'];
    $rent_amount = $_POST['rent_amount'];
    $deposit_amount = $_POST['deposit_amount'];
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $lease_file = "";

    if (!empty($_FILES['lease_file']['name'])) {
        $target_dir = "../../uploads/leases/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["lease_file"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["lease_file"]["tmp_name"], $target_file)) {
            $lease_file = "uploads/leases/" . $file_name;
        }
    }

    $query = "INSERT INTO leases 
    (tenant_id, room_id, lease_start, lease_end, rent_amount, deposit_amount, lease_file, notes, status)
    VALUES 
    ('$tenant_id', '$room_id', '$lease_start', '$lease_end', '$rent_amount', '$deposit_amount', '$lease_file', '$notes', 'Active')";

    if (isset($conn) && mysqli_query($conn, $query)) {
        mysqli_query($conn, "UPDATE tenants SET room_id='$room_id' WHERE id='$tenant_id'");
        mysqli_query($conn, "UPDATE rooms SET status='Occupied' WHERE id='$room_id'");

        header("Location: manage_leases.php");
        exit();
    } else {
        $message = "Error: " . (isset($conn) ? mysqli_error($conn) : "Database connection not established.");
    }
}
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Create Lease Agreement</h4>
            <small>Assign lease details to a tenant</small>
        </div>

        <a href="manage_leases.php" class="quick-btn dark">Manage Leases</a>
    </div>

    <div class="panel">

        <?php if ($message != "") { ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Tenant</label>
                    <select name="tenant_id" class="form-control" required>
                        <option value="">Select Tenant</option>
                        <?php while ($t = mysqli_fetch_assoc($tenants)) { ?>
                            <option value="<?php echo $t['id']; ?>">
                                <?php echo htmlspecialchars($t['full_name']); ?> 
                                <?php if (!empty($t['room_number'])) echo " - Room " . htmlspecialchars($t['room_number']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Room</label>
                    <select name="room_id" class="form-control" required>
                        <option value="">Select Room</option>
                        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                            <option value="<?php echo $r['id']; ?>">
                                <?php echo htmlspecialchars($r['room_number']); ?> - KSh <?php echo number_format($r['monthly_rent']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Lease Start Date</label>
                    <input type="date" name="lease_start" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Lease End Date</label>
                    <input type="date" name="lease_end" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Monthly Rent</label>
                    <input type="number" name="rent_amount" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Deposit Amount</label>
                    <input type="number" name="deposit_amount" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Upload Lease File</label>
                    <input type="file" name="lease_file" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="4"></textarea>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="save_lease" class="quick-btn">
                        Save Lease
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>
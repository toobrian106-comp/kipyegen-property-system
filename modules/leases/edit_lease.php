<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

if (!isset($conn)) {
    $conn = mysqli_connect("localhost", "root", "", "kipyegen_property_system");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
}

$id = intval($_GET['id'] ?? 0);

$lease = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM leases WHERE id='$id'"));

if (!$lease) {
    header("Location: manage_leases.php");
    exit();
}

$tenants = mysqli_query($conn, "SELECT * FROM tenants WHERE status='Active' ORDER BY full_name ASC");
$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number ASC");

$message = "";

if (isset($_POST['update_lease'])) {
    $tenant_id = intval($_POST['tenant_id']);
    $room_id = intval($_POST['room_id']);
    $lease_start = $_POST['lease_start'];
    $lease_end = $_POST['lease_end'];
    $rent_amount = $_POST['rent_amount'];
    $deposit_amount = $_POST['deposit_amount'];
    $status = $_POST['status'];
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $lease_file = $lease['lease_file'];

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

    $query = "UPDATE leases SET
        tenant_id='$tenant_id',
        room_id='$room_id',
        lease_start='$lease_start',
        lease_end='$lease_end',
        rent_amount='$rent_amount',
        deposit_amount='$deposit_amount',
        lease_file='$lease_file',
        notes='$notes',
        status='$status'
        WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        mysqli_query($conn, "UPDATE tenants SET room_id='$room_id' WHERE id='$tenant_id'");

        if ($status == "Active") {
            mysqli_query($conn, "UPDATE rooms SET status='Occupied' WHERE id='$room_id'");
        }

        header("Location: manage_leases.php");
        exit();
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Edit Lease Agreement</h4>
            <small>Update lease information</small>
        </div>

        <a href="manage_leases.php" class="quick-btn dark">Back</a>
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
                        <?php while ($t = mysqli_fetch_assoc($tenants)) { ?>
                            <option value="<?php echo $t['id']; ?>" <?php if ($t['id'] == $lease['tenant_id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($t['full_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Room</label>
                    <select name="room_id" class="form-control" required>
                        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                            <option value="<?php echo $r['id']; ?>" <?php if ($r['id'] == $lease['room_id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($r['room_number']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Lease Start</label>
                    <input type="date" name="lease_start" class="form-control" value="<?php echo $lease['lease_start']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label>Lease End</label>
                    <input type="date" name="lease_end" class="form-control" value="<?php echo $lease['lease_end']; ?>">
                </div>

                <div class="col-md-6">
                    <label>Monthly Rent</label>
                    <input type="number" name="rent_amount" class="form-control" value="<?php echo $lease['rent_amount']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label>Deposit Amount</label>
                    <input type="number" name="deposit_amount" class="form-control" value="<?php echo $lease['deposit_amount']; ?>">
                </div>

                <div class="col-md-6">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <?php foreach (['Active','Expired','Terminated'] as $s) { ?>
                            <option value="<?php echo $s; ?>" <?php if ($lease['status'] == $s) echo "selected"; ?>>
                                <?php echo $s; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Change Lease File</label>
                    <input type="file" name="lease_file" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="4"><?php echo htmlspecialchars($lease['notes']); ?></textarea>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="update_lease" class="quick-btn">
                        Update Lease
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>
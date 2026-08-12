<?php
include __DIR__ . "/../../config/session.php";
include __DIR__ . "/../../config/auth.php";
include __DIR__ . "/../../config/db.php";

$message = "";

$tenants = mysqli_query($conn, "
    SELECT tenants.id, tenants.full_name, tenants.tenant_code, rooms.room_number
    FROM tenants
    LEFT JOIN rooms ON tenants.room_id = rooms.id
    WHERE tenants.status='Active'
    ORDER BY tenants.full_name ASC
");

$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number ASC");

if (isset($_POST['save_request'])) {
    $tenant_id = intval($_POST['tenant_id']);
    $room_id = intval($_POST['room_id']);
    $issue_title = mysqli_real_escape_string($conn, $_POST['issue_title']);
    $issue_description = mysqli_real_escape_string($conn, $_POST['issue_description']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $assigned_to = mysqli_real_escape_string($conn, $_POST['assigned_to']);
    $repair_cost = floatval($_POST['repair_cost']);

    $request_photo = "";

    if (!empty($_FILES['request_photo']['name'])) {
        $target_dir = "../../uploads/maintenance/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["request_photo"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["request_photo"]["tmp_name"], $target_file)) {
            $request_photo = "uploads/maintenance/" . $file_name;
        }
    }

    $query = "INSERT INTO maintenance_requests 
    (tenant_id, room_id, issue_title, issue_description, priority, assigned_to, repair_cost, request_photo, status)
    VALUES
    ('$tenant_id', '$room_id', '$issue_title', '$issue_description', '$priority', '$assigned_to', '$repair_cost', '$request_photo', 'Pending')";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_requests.php");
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
            <h4>Add Maintenance Request</h4>
            <small>Record tenant or property repair issue</small>
        </div>
        <a href="manage_requests.php" class="quick-btn dark">Manage Requests</a>
    </div>

    <div class="panel">
        <?php if ($message != "") { ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Tenant</label>
                    <select name="tenant_id" class="form-control">
                        <option value="">Select Tenant</option>
                        <?php while ($t = mysqli_fetch_assoc($tenants)) { ?>
                            <option value="<?php echo $t['id']; ?>">
                                <?php echo htmlspecialchars($t['full_name']); ?> 
                                (<?php echo htmlspecialchars($t['tenant_code']); ?>) - Room <?php echo htmlspecialchars($t['room_number']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Room</label>
                    <select name="room_id" class="form-control">
                        <option value="">Select Room</option>
                        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                            <option value="<?php echo $r['id']; ?>">
                                Room <?php echo htmlspecialchars($r['room_number']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Issue Title</label>
                    <input type="text" name="issue_title" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Priority</label>
                    <select name="priority" class="form-control">
                        <option>Low</option>
                        <option selected>Medium</option>
                        <option>High</option>
                        <option>Urgent</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Repair Cost</label>
                    <input type="number" step="0.01" name="repair_cost" class="form-control" value="0">
                </div>

                <div class="col-md-6">
                    <label>Assigned To</label>
                    <input type="text" name="assigned_to" class="form-control" placeholder="Caretaker/Technician name">
                </div>

                <div class="col-md-6">
                    <label>Request Photo</label>
                    <input type="file" name="request_photo" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Description</label>
                    <textarea name="issue_description" class="form-control" rows="4"></textarea>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="save_request" class="quick-btn">
                        Save Request
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
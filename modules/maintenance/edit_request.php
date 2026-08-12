<?php
include __DIR__ . "/../../config/session.php";
include __DIR__ . "/../../config/auth.php";
include __DIR__ . "/../../config/db.php";

$id = intval($_GET['id'] ?? 0);

$request = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM maintenance_requests WHERE id='$id'"));

if (!$request) {
    header("Location: manage_requests.php");
    exit();
}

$tenants = mysqli_query($conn, "SELECT * FROM tenants WHERE status='Active' ORDER BY full_name ASC");
$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number ASC");

$message = "";

if (isset($_POST['update_request'])) {
    $tenant_id = intval($_POST['tenant_id']);
    $room_id = intval($_POST['room_id']);
    $issue_title = mysqli_real_escape_string($conn, $_POST['issue_title']);
    $issue_description = mysqli_real_escape_string($conn, $_POST['issue_description']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $assigned_to = mysqli_real_escape_string($conn, $_POST['assigned_to']);
    $repair_cost = floatval($_POST['repair_cost']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $completion_notes = mysqli_real_escape_string($conn, $_POST['completion_notes']);

    $request_photo = $request['request_photo'];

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

    $query = "UPDATE maintenance_requests SET
        tenant_id='$tenant_id',
        room_id='$room_id',
        issue_title='$issue_title',
        issue_description='$issue_description',
        priority='$priority',
        assigned_to='$assigned_to',
        repair_cost='$repair_cost',
        request_photo='$request_photo',
        status='$status',
        completion_notes='$completion_notes'
        WHERE id='$id'";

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
            <h4>Edit Maintenance Request</h4>
            <small>Update issue, assignment and progress</small>
        </div>
        <a href="manage_requests.php" class="quick-btn dark">Back</a>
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
                        <option value="">None</option>
                        <?php while ($t = mysqli_fetch_assoc($tenants)) { ?>
                            <option value="<?php echo $t['id']; ?>" <?php if ($t['id'] == $request['tenant_id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($t['full_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Room</label>
                    <select name="room_id" class="form-control">
                        <option value="">None</option>
                        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                            <option value="<?php echo $r['id']; ?>" <?php if ($r['id'] == $request['room_id']) echo "selected"; ?>>
                                Room <?php echo htmlspecialchars($r['room_number']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Issue Title</label>
                    <input type="text" name="issue_title" class="form-control" value="<?php echo htmlspecialchars($request['issue_title']); ?>" required>
                </div>

                <div class="col-md-3">
                    <label>Priority</label>
                    <select name="priority" class="form-control">
                        <?php foreach (['Low','Medium','High','Urgent'] as $p) { ?>
                            <option <?php if ($request['priority'] == $p) echo "selected"; ?>><?php echo $p; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <?php foreach (['Pending','In Progress','Completed','Cancelled'] as $s) { ?>
                            <option <?php if ($request['status'] == $s) echo "selected"; ?>><?php echo $s; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Assigned To</label>
                    <input type="text" name="assigned_to" class="form-control" value="<?php echo htmlspecialchars($request['assigned_to']); ?>">
                </div>

                <div class="col-md-6">
                    <label>Repair Cost</label>
                    <input type="number" step="0.01" name="repair_cost" class="form-control" value="<?php echo htmlspecialchars($request['repair_cost']); ?>">
                </div>

                <div class="col-md-12">
                    <label>Description</label>
                    <textarea name="issue_description" class="form-control" rows="4"><?php echo htmlspecialchars($request['issue_description']); ?></textarea>
                </div>

                <div class="col-md-12">
                    <label>Completion Notes</label>
                    <textarea name="completion_notes" class="form-control" rows="4"><?php echo htmlspecialchars($request['completion_notes']); ?></textarea>
                </div>

                <div class="col-md-12">
                    <label>Change Photo</label>
                    <input type="file" name="request_photo" class="form-control">
                </div>

                <?php if (!empty($request['request_photo'])) { ?>
                    <div class="col-md-12">
                        <img src="/kipyegen_property_system/<?php echo $request['request_photo']; ?>" width="160" style="border-radius:12px;">
                    </div>
                <?php } ?>

                <div class="col-md-12">
                    <button type="submit" name="update_request" class="quick-btn">
                        Update Request
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
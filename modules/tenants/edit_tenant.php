<?php
require_once __DIR__ . "/../../config/session.php";
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/db.php";

$id = intval($_GET['id'] ?? 0);
$tenant = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tenants WHERE id='$id'"));

if (!$tenant) {
    header("Location: manage_tenants.php");
    exit();
}

$rooms = mysqli_query($conn, "SELECT * FROM rooms WHERE status='Vacant' OR id='".$tenant['room_id']."' ORDER BY room_number ASC");
$message = "";

if (isset($_POST['update_tenant'])) {
    $old_room_id = $tenant['room_id'];
    $room_id = intval($_POST['room_id']);

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = $_POST['dob'];
    $national_id = mysqli_real_escape_string($conn, $_POST['national_id']);
    $occupation = mysqli_real_escape_string($conn, $_POST['occupation']);
    $emergency_contact = mysqli_real_escape_string($conn, $_POST['emergency_contact']);
    $emergency_phone = mysqli_real_escape_string($conn, $_POST['emergency_phone']);
    $next_of_kin = mysqli_real_escape_string($conn, $_POST['next_of_kin']);
    $next_of_kin_phone = mysqli_real_escape_string($conn, $_POST['next_of_kin_phone']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $photo = $tenant['photo'];

    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "../../uploads/tenants/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo = "uploads/tenants/" . $file_name;
        }
    }

    $query = "UPDATE tenants SET
        room_id='$room_id',
        full_name='$full_name',
        phone='$phone',
        email='$email',
        gender='$gender',
        dob='$dob',
        national_id='$national_id',
        occupation='$occupation',
        emergency_contact='$emergency_contact',
        emergency_phone='$emergency_phone',
        next_of_kin='$next_of_kin',
        next_of_kin_phone='$next_of_kin_phone',
        photo='$photo',
        status='$status'
        WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        if ($old_room_id != $room_id) {
            mysqli_query($conn, "UPDATE rooms SET status='Vacant' WHERE id='$old_room_id'");
            mysqli_query($conn, "UPDATE rooms SET status='Occupied' WHERE id='$room_id'");
        }

        header("Location: manage_tenants.php");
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
            <h4>Edit Tenant</h4>
            <small>Update tenant information</small>
        </div>
        <a href="manage_tenants.php" class="quick-btn dark">Back</a>
    </div>

    <div class="panel">
        <?php if ($message != "") { ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($tenant['full_name']); ?>" required>
                </div>

                <div class="col-md-6">
                    <label>Room</label>
                    <select name="room_id" class="form-control" required>
                        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                            <option value="<?php echo $r['id']; ?>" <?php if ($r['id'] == $tenant['room_id']) echo "selected"; ?>>
                                <?php echo $r['room_number']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($tenant['phone']); ?>" required></div>
                <div class="col-md-4"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($tenant['email']); ?>"></div>
                <div class="col-md-4"><label>National ID</label><input type="text" name="national_id" class="form-control" value="<?php echo htmlspecialchars($tenant['national_id']); ?>"></div>

                <div class="col-md-4">
                    <label>Gender</label>
                    <select name="gender" class="form-control">
                        <option <?php if($tenant['gender']=="Male") echo "selected"; ?>>Male</option>
                        <option <?php if($tenant['gender']=="Female") echo "selected"; ?>>Female</option>
                        <option <?php if($tenant['gender']=="Other") echo "selected"; ?>>Other</option>
                    </select>
                </div>

                <div class="col-md-4"><label>Date of Birth</label><input type="date" name="dob" class="form-control" value="<?php echo $tenant['dob']; ?>"></div>
                <div class="col-md-4"><label>Occupation</label><input type="text" name="occupation" class="form-control" value="<?php echo htmlspecialchars($tenant['occupation']); ?>"></div>

                <div class="col-md-6"><label>Emergency Contact</label><input type="text" name="emergency_contact" class="form-control" value="<?php echo htmlspecialchars($tenant['emergency_contact']); ?>"></div>
                <div class="col-md-6"><label>Emergency Phone</label><input type="text" name="emergency_phone" class="form-control" value="<?php echo htmlspecialchars($tenant['emergency_phone']); ?>"></div>

                <div class="col-md-6"><label>Next of Kin</label><input type="text" name="next_of_kin" class="form-control" value="<?php echo htmlspecialchars($tenant['next_of_kin']); ?>"></div>
                <div class="col-md-6"><label>Next of Kin Phone</label><input type="text" name="next_of_kin_phone" class="form-control" value="<?php echo htmlspecialchars($tenant['next_of_kin_phone']); ?>"></div>

                <div class="col-md-6">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <?php foreach (['Active','Inactive','Evicted','Moved Out'] as $s) { ?>
                            <option <?php if($tenant['status']==$s) echo "selected"; ?>><?php echo $s; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Change Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>

                <div class="col-md-12">
                    <button type="submit" name="update_tenant" class="quick-btn">Update Tenant</button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
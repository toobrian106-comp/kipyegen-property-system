<?php
include __DIR__ . "/../../config/session.php";
include __DIR__ . "/../../config/auth.php";
include __DIR__ . "/../../config/db.php";

$message = "";
$rooms = mysqli_query($conn, "SELECT * FROM rooms WHERE status='Vacant' ORDER BY room_number ASC");

if (isset($_POST['save_tenant'])) {
    $tenant_code = "TEN" . time();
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

    $photo = "";

    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "../../uploads/tenants/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo = "uploads/tenants/" . $file_name;
        }
    }

    $query = "INSERT INTO tenants 
    (tenant_code, room_id, full_name, phone, email, gender, dob, national_id, occupation, emergency_contact, emergency_phone, next_of_kin, next_of_kin_phone, photo, status)
    VALUES
    ('$tenant_code', '$room_id', '$full_name', '$phone', '$email', '$gender', '$dob', '$national_id', '$occupation', '$emergency_contact', '$emergency_phone', '$next_of_kin', '$next_of_kin_phone', '$photo', 'Active')";

    if (mysqli_query($conn, $query)) {
        mysqli_query($conn, "UPDATE rooms SET status='Occupied' WHERE id='$room_id'");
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
            <h4>Register Tenant</h4>
            <small>Add a new tenant and assign a vacant room</small>
        </div>
        <a href="manage_tenants.php" class="quick-btn dark">Manage Tenants</a>
    </div>

    <div class="panel">
        <?php if ($message != "") { ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Assign Room</label>
                    <select name="room_id" class="form-control" required>
                        <option value="">Select Vacant Room</option>
                        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                            <option value="<?php echo $r['id']; ?>">
                                <?php echo $r['room_number']; ?> - KSh <?php echo number_format($r['monthly_rent']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>National ID</label>
                    <input type="text" name="national_id" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Gender</label>
                    <select name="gender" class="form-control">
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Occupation</label>
                    <input type="text" name="occupation" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Emergency Contact</label>
                    <input type="text" name="emergency_contact" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Emergency Phone</label>
                    <input type="text" name="emergency_phone" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Next of Kin</label>
                    <input type="text" name="next_of_kin" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Next of Kin Phone</label>
                    <input type="text" name="next_of_kin_phone" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Tenant Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>

                <div class="col-md-12">
                    <button type="submit" name="save_tenant" class="quick-btn">
                        Save Tenant
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
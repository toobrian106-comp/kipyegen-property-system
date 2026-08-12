<?php
include "../../config/session.php";
include "../../config/auth.php";
require_once "../../config/db.php";

if (!isset($conn)) {
    die("Database connection not available.");
}

if (!isset($_GET['id'])) {
    header("Location: manage_rooms.php");
    exit();
}

$id = intval($_GET['id']);

$room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id='$id'"));

if (!$room) {
    header("Location: manage_rooms.php");
    exit();
}

$properties = mysqli_query($conn, "SELECT * FROM properties WHERE status='Active'");
$room_types = mysqli_query($conn, "SELECT * FROM room_types");

$message = "";

if (isset($_POST['update_room'])) {
    $property_id = $_POST['property_id'];
    $room_type_id = $_POST['room_type_id'];
    $room_number = mysqli_real_escape_string($conn, $_POST['room_number']);
    $floor = mysqli_real_escape_string($conn, $_POST['floor']);
    $monthly_rent = $_POST['monthly_rent'];
    $deposit = $_POST['deposit'];
    $status = $_POST['status'];

    $room_photo = $room['room_photo'];

    if (!empty($_FILES['room_photo']['name'])) {
        $target_dir = "../../uploads/rooms/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["room_photo"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["room_photo"]["tmp_name"], $target_file)) {
            $room_photo = "uploads/rooms/" . $file_name;
        }
    }

    $query = "UPDATE rooms SET
        property_id='$property_id',
        room_type_id='$room_type_id',
        room_number='$room_number',
        floor='$floor',
        monthly_rent='$monthly_rent',
        deposit='$deposit',
        room_photo='$room_photo',
        status='$status'
        WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_rooms.php");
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
            <h4>Edit Room</h4>
            <small>Update rental room details</small>
        </div>
        <a href="manage_rooms.php" class="quick-btn dark">Back</a>
    </div>

    <div class="panel">
        <?php if ($message != "") { ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Property</label>
                    <select name="property_id" class="form-control" required>
                        <?php while ($p = mysqli_fetch_assoc($properties)) { ?>
                            <option value="<?php echo $p['id']; ?>" <?php if ($p['id'] == $room['property_id']) echo "selected"; ?>>
                                <?php echo $p['property_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Room Type</label>
                    <select name="room_type_id" class="form-control" required>
                        <?php while ($t = mysqli_fetch_assoc($room_types)) { ?>
                            <option value="<?php echo $t['id']; ?>" <?php if ($t['id'] == $room['room_type_id']) echo "selected"; ?>>
                                <?php echo $t['type_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Room Number</label>
                    <input type="text" name="room_number" class="form-control" value="<?php echo htmlspecialchars($room['room_number']); ?>" required>
                </div>

                <div class="col-md-4">
                    <label>Floor</label>
                    <input type="text" name="floor" class="form-control" value="<?php echo htmlspecialchars($room['floor']); ?>">
                </div>

                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <?php
                        $statuses = ['Vacant','Occupied','Reserved','Under Maintenance'];
                        foreach ($statuses as $s) {
                            $selected = $room['status'] == $s ? "selected" : "";
                            echo "<option $selected>$s</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Monthly Rent</label>
                    <input type="number" name="monthly_rent" class="form-control" value="<?php echo $room['monthly_rent']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label>Deposit</label>
                    <input type="number" name="deposit" class="form-control" value="<?php echo $room['deposit']; ?>">
                </div>

                <div class="col-md-12">
                    <label>Change Room Photo</label>
                    <input type="file" name="room_photo" class="form-control">
                </div>

                <?php if (!empty($room['room_photo'])) { ?>
                    <div class="col-md-12">
                        <img src="/kipyegen_property_system/<?php echo $room['room_photo']; ?>" width="160" style="border-radius:12px;">
                    </div>
                <?php } ?>

                <div class="col-md-12">
                    <button type="submit" name="update_room" class="quick-btn">
                        Update Room
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
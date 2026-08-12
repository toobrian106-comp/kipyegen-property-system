<?php
require_once __DIR__ . "/../../config/session.php";
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/db.php";

$message = "";

$properties = mysqli_query($conn, "SELECT * FROM properties WHERE status='Active'");
$room_types = mysqli_query($conn, "SELECT * FROM room_types");

if (isset($_POST['save_room'])) {
    $property_id = $_POST['property_id'];
    $room_type_id = $_POST['room_type_id'];
    $room_number = mysqli_real_escape_string($conn, $_POST['room_number']);
    $floor = mysqli_real_escape_string($conn, $_POST['floor']);
    $monthly_rent = $_POST['monthly_rent'];
    $deposit = $_POST['deposit'];
    $status = $_POST['status'];

    $room_photo = "";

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

    $query = "INSERT INTO rooms 
    (property_id, room_type_id, room_number, floor, monthly_rent, deposit, room_photo, status)
    VALUES 
    ('$property_id', '$room_type_id', '$room_number', '$floor', '$monthly_rent', '$deposit', '$room_photo', '$status')";

    if (mysqli_query($conn, $query)) {
        $message = "Room added successfully.";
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
            <h4>Add Room</h4>
            <small>Create a new rental room record</small>
        </div>
        <a href="manage_rooms.php" class="quick-btn dark">Manage Rooms</a>
    </div>

    <div class="panel">
        <?php if ($message != "") { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Property</label>
                    <select name="property_id" class="form-control" required>
                        <option value="">Select Property</option>
                        <?php while ($p = mysqli_fetch_assoc($properties)) { ?>
                            <option value="<?php echo $p['id']; ?>">
                                <?php echo $p['property_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Room Type</label>
                    <select name="room_type_id" class="form-control" required>
                        <option value="">Select Type</option>
                        <?php while ($t = mysqli_fetch_assoc($room_types)) { ?>
                            <option value="<?php echo $t['id']; ?>">
                                <?php echo $t['type_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Room Number</label>
                    <input type="text" name="room_number" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Floor</label>
                    <input type="text" name="floor" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option>Vacant</option>
                        <option>Occupied</option>
                        <option>Reserved</option>
                        <option>Under Maintenance</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Monthly Rent</label>
                    <input type="number" name="monthly_rent" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Deposit</label>
                    <input type="number" name="deposit" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Room Photo</label>
                    <input type="file" name="room_photo" class="form-control">
                </div>

                <div class="col-md-12">
                    <button type="submit" name="save_room" class="quick-btn">
                        Save Room
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
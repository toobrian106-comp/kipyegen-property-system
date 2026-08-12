<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

if (!isset($conn) || !$conn) {
    die("Database connection error.");
}

$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $rooms = mysqli_query($conn, "
        SELECT rooms.*, properties.property_name, room_types.type_name
        FROM rooms
        LEFT JOIN properties ON rooms.property_id = properties.id
        LEFT JOIN room_types ON rooms.room_type_id = room_types.id
        WHERE rooms.room_number LIKE '%$search%'
        OR properties.property_name LIKE '%$search%'
        OR room_types.type_name LIKE '%$search%'
        ORDER BY rooms.id DESC
    ");
} else {
    $rooms = mysqli_query($conn, "
        SELECT rooms.*, properties.property_name, room_types.type_name
        FROM rooms
        LEFT JOIN properties ON rooms.property_id = properties.id
        LEFT JOIN room_types ON rooms.room_type_id = room_types.id
        ORDER BY rooms.id DESC
    ");
}
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Manage Rooms</h4>
            <small>View, search, edit and delete rental rooms</small>
        </div>
        <a href="add_room.php" class="quick-btn">Add Room</a>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search by room number, property, or type"
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <button class="quick-btn w-100">Search</button>
                </div>
            </div>
        </form>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Room</th>
                    <th>Property</th>
                    <th>Type</th>
                    <th>Floor</th>
                    <th>Rent</th>
                    <th>Deposit</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($rooms) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($rooms)) { ?>
                        <tr>
                            <td>
                                <?php if (!empty($row['room_photo'])) { ?>
                                    <img src="/kipyegen_property_system/<?php echo $row['room_photo']; ?>" width="60" height="45" style="object-fit:cover;border-radius:8px;">
                                <?php } else { ?>
                                    <span class="text-muted">No Photo</span>
                                <?php } ?>
                            </td>

                            <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['property_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['type_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['floor']); ?></td>
                            <td>KSh <?php echo number_format($row['monthly_rent'], 2); ?></td>
                            <td>KSh <?php echo number_format($row['deposit'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $row['status'] == 'Vacant' ? 'success' : 
                                    ($row['status'] == 'Occupied' ? 'primary' : 
                                    ($row['status'] == 'Reserved' ? 'warning' : 'danger')); 
                                ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_room.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete_room.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this room?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="9" class="text-center">No rooms found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "../../includes/footer.php"; ?>
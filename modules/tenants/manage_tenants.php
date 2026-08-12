<?php
include "../../config/session.php";
include "../../config/auth.php";
require_once "../../config/db.php";

if (!isset($conn) || !$conn) {
    die("Database connection not established.");
}

$search = $_GET['search'] ?? "";
$safe_search = mysqli_real_escape_string($conn, $search);

$query = "
SELECT tenants.*, rooms.room_number
FROM tenants
LEFT JOIN rooms ON tenants.room_id = rooms.id
WHERE tenants.full_name LIKE '%$safe_search%'
OR tenants.phone LIKE '%$safe_search%'
OR tenants.national_id LIKE '%$safe_search%'
OR rooms.room_number LIKE '%$safe_search%'
ORDER BY tenants.id DESC
";

$tenants = mysqli_query($conn, $query);
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>Manage Tenants</h4>
            <small>View, search, edit and manage tenant records</small>
        </div>
        <a href="add_tenant.php" class="quick-btn">Register Tenant</a>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="Search tenant, phone, ID or room"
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
                    <th>Tenant Code</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Room</th>
                    <th>ID No.</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (mysqli_num_rows($tenants) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($tenants)) { ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['photo'])) { ?>
                                <img src="/kipyegen_property_system/<?php echo $row['photo']; ?>" width="55" height="55" style="object-fit:cover;border-radius:50%;">
                            <?php } else { ?>
                                <span class="text-muted">No Photo</span>
                            <?php } ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['tenant_code']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['room_number'] ?? 'None'); ?></td>
                        <td><?php echo htmlspecialchars($row['national_id']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $row['status'] == 'Active' ? 'success' : 'secondary'; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="view_tenant.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-dark">View</a>
                            <a href="edit_tenant.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete_tenant.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this tenant?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="8" class="text-center">No tenants found.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
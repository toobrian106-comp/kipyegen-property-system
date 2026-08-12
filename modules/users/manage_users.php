<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$search = $_GET['search'] ?? "";
$safe_search = mysqli_real_escape_string($conn, $search);

$users = mysqli_query($conn, "
SELECT * FROM users
WHERE full_name LIKE '%$safe_search%'
OR username LIKE '%$safe_search%'
OR email LIKE '%$safe_search%'
OR phone LIKE '%$safe_search%'
OR role LIKE '%$safe_search%'
ORDER BY id DESC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>System Users</h4>
            <small>Manage staff and system access accounts</small>
        </div>
        <a href="add_user.php" class="quick-btn">Add User</a>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="Search users..."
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
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (mysqli_num_rows($users) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($users)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $row['status'] == 'Active' ? 'success' : 'secondary'; ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>

                            <?php if ($row['id'] != $_SESSION['user_id']) { ?>
                                <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this user?')">Delete</a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="8" class="text-center">No users found.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
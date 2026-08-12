<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$id = intval($_GET['id'] ?? 0);

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id'"));

if (!$user) {
    header("Location: manage_users.php");
    exit();
}

$message = "";

if (isset($_POST['update_user'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $query = "UPDATE users SET 
            full_name='$full_name',
            username='$username',
            email='$email',
            phone='$phone',
            password='$password',
            role='$role',
            status='$status'
            WHERE id='$id'";
    } else {
        $query = "UPDATE users SET 
            full_name='$full_name',
            username='$username',
            email='$email',
            phone='$phone',
            role='$role',
            status='$status'
            WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: manage_users.php");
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
            <h4>Edit User</h4>
            <small>Update user account details</small>
        </div>
        <a href="manage_users.php" class="quick-btn dark">Back</a>
    </div>

    <div class="panel">
        <?php if ($message != "") echo "<div class='alert alert-danger'>$message</div>"; ?>

        <form method="POST">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>

                <div class="col-md-6">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>

                <div class="col-md-6">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>

                <div class="col-md-6">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep old password">
                </div>

                <div class="col-md-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <?php foreach (['Admin','Caretaker','Accountant','Tenant'] as $r) { ?>
                            <option <?php if ($user['role'] == $r) echo "selected"; ?>><?php echo $r; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <?php foreach (['Active','Inactive'] as $s) { ?>
                            <option <?php if ($user['status'] == $s) echo "selected"; ?>><?php echo $s; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="update_user" class="quick-btn">Update User</button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
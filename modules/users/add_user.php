<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$message = "";

if (isset($_POST['save_user'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (full_name, username, email, phone, password, role, status)
              VALUES ('$full_name', '$username', '$email', '$phone', '$password', '$role', '$status')";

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
            <h4>Add User</h4>
            <small>Create a new system user</small>
        </div>
        <a href="manage_users.php" class="quick-btn dark">Back</a>
    </div>

    <div class="panel">
        <?php if ($message != "") echo "<div class='alert alert-danger'>$message</div>"; ?>

        <form method="POST">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option>Admin</option>
                        <option>Caretaker</option>
                        <option>Accountant</option>
                        <option>Tenant</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="save_user" class="quick-btn">Save User</button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
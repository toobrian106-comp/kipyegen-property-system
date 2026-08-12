<?php
session_start();
include "config/db.php";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' AND status='Active' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kipyegen ONE Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body>

<div class="auth-page">

    <div class="auth-card">

        <div class="auth-logo">
            <i class="bi bi-buildings-fill"></i>
        </div>

        <h1>Kipyegen ONE</h1>
        <h4>Enterprise Property Management Suite</h4>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger mt-3">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST" class="mt-4">

            <div class="input-group-custom">
                <label>Username</label>
                <div class="input-wrap">
                    <i class="bi bi-person"></i>
                    <input type="text" name="username" required>
                </div>
            </div>

            <div class="input-group-custom">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" id="passwordInput" required>
                    <button type="button" onclick="togglePassword()">
                        <i id="passwordIcon" class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="auth-options">
                <label>
                    <input type="checkbox"> Remember me
                </label>

                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" name="login" class="auth-btn">
                <i class="bi bi-shield-lock"></i>
                Login Securely
            </button>

        </form>

        <a href="index.php" class="back-home">
            <i class="bi bi-arrow-left"></i> Back to Home
        </a>

        <div class="auth-footer">
            © <?php echo date("Y"); ?> Kipyegen Investment. Version 1.0
        </div>

    </div>

</div>

<script src="assets/js/app.js?v=<?php echo time(); ?>"></script>

</body>
</html>
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kipyegen Investment | Enterprise Property Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">

</head>

<body>

<div class="landing-page">

    <div class="landing-card">

        <div class="landing-logo">
            <i class="bi bi-buildings-fill"></i>
        </div>

        <h1>Kipyegen Investment</h1>

        <h4>Enterprise Property Management System</h4>

        <p>
            Welcome to the Kipyegen Investment Enterprise Property Management System.
            Manage rental rooms, tenants, lease agreements, rent payments,
            M-Pesa collections, maintenance requests and business reports
            from one secure platform.
        </p>

        <div style="margin-top:30px;">

            <a href="login.php" class="landing-btn">
                <i class="bi bi-box-arrow-in-right"></i>
                Access System
            </a>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
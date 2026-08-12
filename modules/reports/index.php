<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$total_rooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM rooms"))['total'];
$total_tenants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM tenants"))['total'];
$total_leases = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM leases"))['total'];
$total_payments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount),0) total FROM payments"))['total'];
$total_maintenance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM maintenance_requests"))['total'];
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Reports Center</h4>
            <small>View system reports and analytics</small>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <a href="rooms_report.php" class="text-decoration-none">
                <div class="stat-card">
                    <div class="icon-box"><i class="bi bi-door-open-fill"></i></div>
                    <h6>Rooms Report</h6>
                    <h2><?php echo $total_rooms; ?></h2>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="tenants_report.php" class="text-decoration-none">
                <div class="stat-card green">
                    <div class="icon-box"><i class="bi bi-people-fill"></i></div>
                    <h6>Tenants Report</h6>
                    <h2><?php echo $total_tenants; ?></h2>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="leases_report.php" class="text-decoration-none">
                <div class="stat-card gold">
                    <div class="icon-box"><i class="bi bi-file-earmark-text-fill"></i></div>
                    <h6>Leases Report</h6>
                    <h2><?php echo $total_leases; ?></h2>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="payments_report.php" class="text-decoration-none">
                <div class="stat-card">
                    <div class="icon-box"><i class="bi bi-cash-stack"></i></div>
                    <h6>Payments Report</h6>
                    <h2>KSh <?php echo number_format($total_payments, 2); ?></h2>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="maintenance_report.php" class="text-decoration-none">
                <div class="stat-card red">
                    <div class="icon-box"><i class="bi bi-tools"></i></div>
                    <h6>Maintenance Report</h6>
                    <h2><?php echo $total_maintenance; ?></h2>
                </div>
            </a>
        </div>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>
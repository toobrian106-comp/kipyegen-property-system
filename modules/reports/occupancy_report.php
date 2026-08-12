<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM rooms"))['total'];
$occupied = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM rooms WHERE status='Occupied'"))['total'];
$vacant = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM rooms WHERE status='Vacant'"))['total'];

$rate = $total > 0 ? round(($occupied / $total) * 100, 2) : 0;
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>Occupancy Report</h4>
            <small>Room occupancy analysis</small>
        </div>
        <button onclick="window.print()" class="quick-btn dark">Print</button>
    </div>

    <div class="row g-4">
        <div class="col-md-3"><div class="stat-card"><h6>Total Rooms</h6><h2><?php echo $total; ?></h2></div></div>
        <div class="col-md-3"><div class="stat-card green"><h6>Occupied</h6><h2><?php echo $occupied; ?></h2></div></div>
        <div class="col-md-3"><div class="stat-card red"><h6>Vacant</h6><h2><?php echo $vacant; ?></h2></div></div>
        <div class="col-md-3"><div class="stat-card gold"><h6>Occupancy Rate</h6><h2><?php echo $rate; ?>%</h2></div></div>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
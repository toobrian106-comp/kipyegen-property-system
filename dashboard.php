<?php
include "config/session.php";
include "config/auth.php";
include "config/db.php";

// Dashboard Statistics
$totalRooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM rooms"))['total'];

$occupiedRooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM rooms WHERE status='Occupied'"))['total'];

$vacantRooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM rooms WHERE status='Vacant'"))['total'];

$totalTenants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM tenants WHERE status='Active'"))['total'];

$totalRevenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount),0) total FROM payments"))['total'];

$maintenance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM maintenance_requests WHERE status='Pending'"))['total'];
?>

<?php include "includes/header.php"; ?>
<?php include "includes/sidebar.php"; ?>

<div class="main-content">

<?php include "includes/navbar.php"; ?>

<div class="container-fluid">

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="icon-box">
                    <i class="bi bi-door-open-fill"></i>
                </div>

                <h6>Total Rooms</h6>

                <h2><?php echo $totalRooms; ?></h2>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card green">
                <div class="icon-box">
                    <i class="bi bi-house-check-fill"></i>
                </div>

                <h6>Occupied Rooms</h6>

                <h2><?php echo $occupiedRooms; ?></h2>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card red">
                <div class="icon-box">
                    <i class="bi bi-house-x-fill"></i>
                </div>

                <h6>Vacant Rooms</h6>

                <h2><?php echo $vacantRooms; ?></h2>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card gold">
                <div class="icon-box">
                    <i class="bi bi-people-fill"></i>
                </div>

                <h6>Active Tenants</h6>

                <h2><?php echo $totalTenants; ?></h2>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="stat-card">
                <div class="icon-box">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <h6>Total Revenue Collected</h6>

                <h2>KSh <?php echo number_format($totalRevenue,2); ?></h2>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="stat-card red">
                <div class="icon-box">
                    <i class="bi bi-tools"></i>
                </div>

                <h6>Pending Maintenance Requests</h6>

                <h2><?php echo $maintenance; ?></h2>
            </div>
        </div>

    </div>

    <div class="panel">

        <h4 class="panel-title">
            Quick Actions
        </h4>

        <a href="#" class="quick-btn">
            <i class="bi bi-plus-circle"></i>
            Add Room
        </a>

        <a href="#" class="quick-btn gold">
            <i class="bi bi-person-plus"></i>
            Register Tenant
        </a>

        <a href="#" class="quick-btn dark">
            <i class="bi bi-cash"></i>
            Record Payment
        </a>

    </div>

    <div class="panel">

        <h4 class="panel-title">
            Recent Payments
        </h4>

        <table class="table table-hover">

            <thead>

                <tr>

                    <th>Tenant</th>

                    <th>Amount</th>

                    <th>Method</th>

                    <th>Date</th>

                </tr>

            </thead>

            <tbody>

<?php

$payments = mysqli_query($conn,"
SELECT
payments.*,
tenants.full_name
FROM payments
LEFT JOIN tenants
ON payments.tenant_id=tenants.id
ORDER BY payments.id DESC
LIMIT 5
");

if(mysqli_num_rows($payments)>0){

while($row=mysqli_fetch_assoc($payments)){

?>

<tr>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td>KSh <?php echo number_format($row['amount'],2); ?></td>

<td><?php echo htmlspecialchars($row['payment_method']); ?></td>

<td><?php echo htmlspecialchars($row['payment_date']); ?></td>

</tr>

<?php
}
}else{
?>

<tr>

<td colspan="4" class="text-center">

No payment records available.

</td>

</tr>

<?php
}
?>

            </tbody>

        </table>

    </div>

</div>

</div>

<?php include "includes/footer.php"; ?>
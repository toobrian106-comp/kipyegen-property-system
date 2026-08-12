<?php
include "../../config/session.php";
include "../../config/auth.php";
require_once "../../config/db.php";

if (!isset($conn)) {
    die("Database connection not established.");
}

$id = intval($_GET['id'] ?? 0);

$tenant = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT tenants.*, rooms.room_number, rooms.monthly_rent
FROM tenants
LEFT JOIN rooms ON tenants.room_id = rooms.id
WHERE tenants.id='$id'
"));

if (!$tenant) {
    header("Location: manage_tenants.php");
    exit();
}
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>Tenant Profile</h4>
            <small><?php echo htmlspecialchars($tenant['full_name']); ?></small>
        </div>
        <a href="manage_tenants.php" class="quick-btn dark">Back</a>
    </div>

    <div class="panel">
        <div class="row">
            <div class="col-md-3 text-center">
                <?php if (!empty($tenant['photo'])) { ?>
                    <img src="/kipyegen_property_system/<?php echo $tenant['photo']; ?>" width="180" height="180" style="object-fit:cover;border-radius:20px;">
                <?php } else { ?>
                    <div class="stat-card">No Photo</div>
                <?php } ?>

                <h4 class="mt-3"><?php echo htmlspecialchars($tenant['full_name']); ?></h4>
                <p><?php echo htmlspecialchars($tenant['tenant_code']); ?></p>
            </div>

            <div class="col-md-9">
                <table class="table">
                    <tr><th>Phone</th><td><?php echo htmlspecialchars($tenant['phone']); ?></td></tr>
                    <tr><th>Email</th><td><?php echo htmlspecialchars($tenant['email']); ?></td></tr>
                    <tr><th>National ID</th><td><?php echo htmlspecialchars($tenant['national_id']); ?></td></tr>
                    <tr><th>Gender</th><td><?php echo htmlspecialchars($tenant['gender']); ?></td></tr>
                    <tr><th>Date of Birth</th><td><?php echo htmlspecialchars($tenant['dob']); ?></td></tr>
                    <tr><th>Occupation</th><td><?php echo htmlspecialchars($tenant['occupation']); ?></td></tr>
                    <tr><th>Room</th><td><?php echo htmlspecialchars($tenant['room_number'] ?? 'None'); ?></td></tr>
                    <tr><th>Monthly Rent</th><td>KSh <?php echo number_format($tenant['monthly_rent'] ?? 0, 2); ?></td></tr>
                    <tr><th>Emergency Contact</th><td><?php echo htmlspecialchars($tenant['emergency_contact']); ?> - <?php echo htmlspecialchars($tenant['emergency_phone']); ?></td></tr>
                    <tr><th>Next of Kin</th><td><?php echo htmlspecialchars($tenant['next_of_kin']); ?> - <?php echo htmlspecialchars($tenant['next_of_kin_phone']); ?></td></tr>
                    <tr><th>Status</th><td><?php echo htmlspecialchars($tenant['status']); ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
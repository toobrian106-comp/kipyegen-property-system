<?php
require_once __DIR__ . "/../../config/session.php";
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/db.php";

$search = $_GET['search'] ?? "";
$safe_search = mysqli_real_escape_string($conn, $search);

$requests = mysqli_query($conn, "
    SELECT maintenance_requests.*, tenants.full_name, tenants.phone, rooms.room_number
    FROM maintenance_requests
    LEFT JOIN tenants ON maintenance_requests.tenant_id = tenants.id
    LEFT JOIN rooms ON maintenance_requests.room_id = rooms.id
    WHERE maintenance_requests.issue_title LIKE '%$safe_search%'
    OR maintenance_requests.priority LIKE '%$safe_search%'
    OR maintenance_requests.status LIKE '%$safe_search%'
    OR maintenance_requests.assigned_to LIKE '%$safe_search%'
    OR tenants.full_name LIKE '%$safe_search%'
    OR rooms.room_number LIKE '%$safe_search%'
    ORDER BY maintenance_requests.id DESC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>Maintenance Requests</h4>
            <small>Track repairs, issues and completion progress</small>
        </div>
        <a href="add_request.php" class="quick-btn">Add Request</a>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search issue, tenant, room, status or technician"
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
                    <th>Issue</th>
                    <th>Tenant</th>
                    <th>Room</th>
                    <th>Priority</th>
                    <th>Assigned</th>
                    <th>Cost</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (mysqli_num_rows($requests) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($requests)) { ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['request_photo'])) { ?>
                                <img src="/kipyegen_property_system/<?php echo $row['request_photo']; ?>" width="60" height="45" style="object-fit:cover;border-radius:8px;">
                            <?php } else { ?>
                                <span class="text-muted">No Photo</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row['issue_title']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars(substr($row['issue_description'], 0, 40)); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['full_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['room_number'] ?? 'N/A'); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $row['priority'] == 'Urgent' ? 'danger' : 
                                ($row['priority'] == 'High' ? 'warning' : 
                                ($row['priority'] == 'Medium' ? 'primary' : 'secondary')); 
                            ?>">
                                <?php echo htmlspecialchars($row['priority']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($row['assigned_to']); ?></td>
                        <td>KSh <?php echo number_format($row['repair_cost'], 2); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $row['status'] == 'Completed' ? 'success' : 
                                ($row['status'] == 'In Progress' ? 'primary' : 
                                ($row['status'] == 'Cancelled' ? 'dark' : 'warning')); 
                            ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_request.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete_request.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this request?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="9" class="text-center">No maintenance requests found.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
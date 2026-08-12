<?php
require_once __DIR__ . "/../../config/session.php";
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/db.php";

$search = $_GET['search'] ?? "";
$safe_search = mysqli_real_escape_string($conn, $search);

$leases = mysqli_query($conn, "
    SELECT leases.*, tenants.full_name, tenants.phone, rooms.room_number
    FROM leases
    LEFT JOIN tenants ON leases.tenant_id = tenants.id
    LEFT JOIN rooms ON leases.room_id = rooms.id
    WHERE tenants.full_name LIKE '%$safe_search%'
    OR tenants.phone LIKE '%$safe_search%'
    OR rooms.room_number LIKE '%$safe_search%'
    OR leases.status LIKE '%$safe_search%'
    ORDER BY leases.id DESC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Lease Agreements</h4>
            <small>Manage tenant lease agreements</small>
        </div>

        <a href="create_lease.php" class="quick-btn">Create Lease</a>
    </div>

    <div class="panel">

        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search tenant, phone, room or status"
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
                    <th>Tenant</th>
                    <th>Phone</th>
                    <th>Room</th>
                    <th>Rent</th>
                    <th>Deposit</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Status</th>
                    <th>File</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($leases) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($leases)) { ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                        <td>KSh <?php echo number_format($row['rent_amount'], 2); ?></td>
                        <td>KSh <?php echo number_format($row['deposit_amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['lease_start']); ?></td>
                        <td><?php echo htmlspecialchars($row['lease_end']); ?></td>

                        <td>
                            <span class="badge bg-<?php echo $row['status'] == 'Active' ? 'success' : ($row['status'] == 'Expired' ? 'warning' : 'danger'); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td>
                            <?php if (!empty($row['lease_file'])) { ?>
                                <a href="/kipyegen_property_system/<?php echo $row['lease_file']; ?>" target="_blank" class="btn btn-sm btn-dark">
                                    Open
                                </a>
                            <?php } else { ?>
                                <span class="text-muted">None</span>
                            <?php } ?>
                        </td>

                        <td>
                            <a href="edit_lease.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>

                            <?php if ($row['status'] == 'Active') { ?>
                                <a href="terminate_lease.php?id=<?php echo $row['id']; ?>" 
                                   onclick="return confirm('Terminate this lease?')"
                                   class="btn btn-sm btn-danger">
                                    Terminate
                                </a>
                            <?php } ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="10" class="text-center">No lease agreements found.</td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>
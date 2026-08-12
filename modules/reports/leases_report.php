<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$query = "
SELECT
    leases.*,
    tenants.full_name,
    tenants.tenant_code,
    tenants.phone,
    rooms.room_number,
    properties.property_name
FROM leases
LEFT JOIN tenants ON leases.tenant_id = tenants.id
LEFT JOIN rooms ON leases.room_id = rooms.id
LEFT JOIN properties ON rooms.property_id = properties.id
WHERE
    tenants.full_name LIKE '%$search%'
    OR tenants.tenant_code LIKE '%$search%'
    OR rooms.room_number LIKE '%$search%'
ORDER BY leases.id DESC
";

$result = mysqli_query($conn, $query);

include "../../includes/header.php";
include "../../includes/sidebar.php";
?>

<div class="main-content">

<div class="topbar">
    <div>
        <h3>Lease Agreements Report</h3>
        <small>View and print all lease agreements.</small>
    </div>

    <div>
        <button onclick="window.print()" class="quick-btn">
            <i class="bi bi-printer"></i>
            Print Report
        </button>
    </div>
</div>

<div class="panel">

<form method="GET">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search tenant, room..."
value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-2">

<button class="quick-btn w-100">

Search

</button>

</div>

</div>

</form>

<br>

<table class="table table-hover table-bordered align-middle">

<thead>

<tr>

<th>#</th>

<th>Tenant</th>

<th>Tenant Code</th>

<th>Phone</th>

<th>Property</th>

<th>Room</th>

<th>Start Date</th>

<th>End Date</th>

<th>Rent</th>

<th>Deposit</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$count = 1;

while($row=mysqli_fetch_assoc($result))

{

?>

<tr>

<td><?php echo $count++; ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['tenant_code']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo htmlspecialchars($row['property_name']); ?></td>

<td><?php echo htmlspecialchars($row['room_number']); ?></td>

<td><?php echo htmlspecialchars($row['lease_start']); ?></td>

<td><?php echo htmlspecialchars($row['lease_end']); ?></td>

<td>KSh <?php echo number_format($row['rent_amount'],2); ?></td>

<td>KSh <?php echo number_format($row['deposit_amount'],2); ?></td>

<td>

<?php

$status = $row['status'];

if($status=="Active")

{

echo "<span class='badge bg-success'>$status</span>";

}

elseif($status=="Expired")

{

echo "<span class='badge bg-warning text-dark'>$status</span>";

}

elseif($status=="Terminated")

{

echo "<span class='badge bg-danger'>$status</span>";

}

else

{

echo "<span class='badge bg-secondary'>$status</span>";

}

?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

<?php include "../../includes/footer.php"; ?>
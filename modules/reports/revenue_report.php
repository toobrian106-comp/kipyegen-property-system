<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$year = $_GET['year'] ?? date("Y");

$data = mysqli_query($conn, "
SELECT payment_month, SUM(amount) AS total
FROM payments
WHERE payment_year='$year'
GROUP BY payment_month
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>Revenue Report</h4>
            <small>Monthly revenue for <?php echo $year; ?></small>
        </div>
        <button onclick="window.print()" class="quick-btn dark">Print</button>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <input type="number" name="year" class="form-control mb-2" value="<?php echo $year; ?>">
            <button class="quick-btn">Filter</button>
        </form>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $row['payment_month']; ?></td>
                        <td>KSh <?php echo number_format($row['total'], 2); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
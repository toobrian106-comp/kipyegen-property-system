<div class="topbar">
    <div>
        <h4>Dashboard</h4>
        <small>Welcome back, <?php echo $_SESSION['full_name']; ?> — <?php echo date("l, d M Y"); ?></small>
    </div>

    <div class="topbar-actions">
        <span class="topbar-badge">
            <i class="bi bi-bell"></i> Notifications
        </span>

        <span class="topbar-badge">
            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['role']; ?>
        </span>
    </div>
</div>
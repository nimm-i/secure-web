<?php
include 'session_config.php';
?>

<nav class='navbar'>
    <ul>
        <li><a href="userdata.php">Home</a></li>
        <?php if (isset($_SESSION['role'])): ?>
            <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'moderator'): ?>
                <li><a href="logs.php">Access Logs</a></li>
            <?php endif; ?>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <li><a href="permissions.php">Manage Roles</a></li>
            <?php endif; ?>
        <?php endif; ?>
        <li><a href="discord.php">Discord Account</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
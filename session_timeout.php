<?php
$timeout_duration = 1800; // 30 minutes timeout

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php?error=Session expired, please log in again.");
    exit();
}

$_SESSION['LAST_ACTIVITY'] = time(); // Update last activity time
?>

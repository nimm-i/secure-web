<?php
include 'dbconn.php';
include 'session_config.php';
date_default_timezone_set('Australia/Hobart');

$permissions = [
    'discord.php' => ['basic', 'admin', 'moderator'],
    'discordLogin.php' => ['basic', 'admin', 'moderator'],
    'logAccess.php' => ['admin', 'moderator'],
    'login.php' => ['basic', 'admin', 'moderator'],
    'logs.php' => ['admin', 'moderator'],
    'permissions.php' => ['admin'],
    'register.php' => ['basic', 'admin', 'moderator'],
    'userdata.php' => ['basic', 'admin', 'moderator'],
];

function checkAccess($page) {
    global $permissions;
    // Ignore login and register pages
    if ($page === 'login.php' || $page === 'register.php') {
        return true;
    }
    if (isset($_SESSION['role'])) {
        return in_array($_SESSION['role'], $permissions[$page] ?? []);
    }
    return false;
}

function logAccess($page) {
    global $conn;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $url = $_SERVER['REQUEST_URI'];
    $username = $_SESSION['username'] ?? NULL;
    $timestamp = date('Y-m-d H:i:s');

    $access_status = checkAccess($page) ? 'allowed' : 'denied';

    $stmt = $conn->prepare("INSERT INTO access_logs (timestamp, ip_address, url, username, access_status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $timestamp, $ip_address, $url, $username, $access_status);
    $stmt->execute();
    $stmt->close();

    if ($access_status === 'denied') {
        header('HTTP/1.0 403 Forbidden');
        echo "403 Forbidden: You do not have permission to access this page.";
        exit();
    }

    return $access_status;
}
?>
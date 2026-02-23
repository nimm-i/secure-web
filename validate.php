<?php
include 'dbconn.php';
include 'session_config.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['id'] = $row['id'];

        header("Location: userdata.php");
        exit();
    } else {
        header("Location: login.php?error=Invalid username or password.");
        exit();
    }
} else {
    header("Location: login.php?error=Invalid username or password.");
    exit();
}

$stmt->close();
$conn->close();
?>
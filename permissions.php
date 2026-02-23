<?php
include 'dbconn.php';
include 'logAccess.php';
include 'session_config.php';
include 'session_timeout.php';

$page = basename(__FILE__);
$access_status = logAccess($page);

if (!isset($_SESSION['username']) || $access_status === 'denied') {
    header("Location: login.php?error=" . (isset($_SESSION['username']) ? "Access denied." : "You must log in first."));
    exit();
}

$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$user_role = $row['role'];

// Update role if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['new_role']) && isset($_POST['user_id'])) {
    $new_role = $_POST['new_role'];
    $user_id = $_POST['user_id'];

    // Ensure the new role is valid and another admin cannot be modified
    if (in_array($new_role, ['basic', 'moderator', 'admin'])) {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("si", $new_role, $user_id);
        $stmt->execute();
    }
}

$stmt = $conn->prepare("SELECT id, username, role FROM users");
$stmt->execute();
$users = $stmt->get_result();
?>

<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Permissions Page</title>
</head>
<body>
    <div class="container">
        <h1>User Permissions</h1>

        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Change Role</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td>
                        <?php if ($user['role'] !== 'admin'): // Admin's role cannot be changed ?>
                            <form action="permissions.php" method="post">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <select name="new_role">
                                    <option value="basic" <?php if ($user['role'] == 'basic') echo 'selected'; ?>>Basic</option>
                                    <option value="moderator" <?php if ($user['role'] == 'moderator') echo 'selected'; ?>>Moderator</option>
                                    <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                                </select>
                                <button type="submit" class="button">Change Role</button>
                            </form>
                        <?php else: ?>
                            Admin
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// Close the database connection
$stmt->close();
$conn->close();
?>
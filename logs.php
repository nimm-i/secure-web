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

$stmt = $conn->prepare("SELECT DISTINCT ip_address FROM access_logs");
$stmt->execute();
$ip_addresses_result = $stmt->get_result();
$ip_addresses = [];
while ($row = $ip_addresses_result->fetch_assoc()) {
    $ip_addresses[] = $row['ip_address'];
}

// IP filtering
$ip_filter = isset($_GET['ip_address']) ? $_GET['ip_address'] : '';

if ($ip_filter) {
    $stmt = $conn->prepare("SELECT * FROM access_logs WHERE ip_address = ?");
    $stmt->bind_param("s", $ip_filter);
} else {
    $stmt = $conn->prepare("SELECT * FROM access_logs");
}

$stmt->execute();
$logs = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Access Log</title>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h1>Access Log</h1>

        <form method="GET">
            <label for="ip_address">Filter by IP Address:</label>
            <select name="ip_address" id="ip_address">
                <option value="">Select an IP address</option>
                <?php foreach ($ip_addresses as $ip): ?>
                    <option value="<?php echo htmlspecialchars($ip); ?>" <?php echo ($ip === $ip_filter) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($ip); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button">Filter</button>
        </form>

        <h2>HTML Table View</h2>
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>IP Address</th>
                    <th>URL</th>
                    <th>Username</th>
                    <th>Access Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($log = $logs->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($log['timestamp']); ?></td>
                    <td><?php echo htmlspecialchars($log['ip_address']); ?></td>
                    <td><?php echo htmlspecialchars($log['url']); ?></td>
                    <td><?php echo htmlspecialchars($log['username'] ?? 'NULL'); ?></td>
                    <td><?php echo htmlspecialchars($log['access_status']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2>List View</h2>
        <ul>
            <?php
            $logs->data_seek(0);
            while ($log = $logs->fetch_assoc()):
            ?>
            <li>
                <?php echo htmlspecialchars($log['timestamp']) . ' - ' . htmlspecialchars($log['ip_address']) . ' - ' . htmlspecialchars($log['url']) . ' - ' . htmlspecialchars($log['username'] ?? 'NULL') . ' - ' . htmlspecialchars($log['access_status']); ?>
            </li>
            <?php endwhile; ?>
        </ul>

        <h2>JSON Format</h2>
        <?php
        $logs->data_seek(0);
        $logs_array = [];
        while ($log = $logs->fetch_assoc()) {
            $log['username'] = $log['username'] ?? 'NULL';
            $logs_array[] = $log;
        }
        echo '<pre>' . json_encode($logs_array, JSON_PRETTY_PRINT) . '</pre>';
        ?>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
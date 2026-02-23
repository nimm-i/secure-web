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
$stmt = $conn->prepare("SELECT username, data, word FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>User Data</title>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <?php
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $encrypted_data = $row['data'];
            $encrypted_data = base64_decode($encrypted_data);

            // Load private key
            $priv_key_raw = trim(file_get_contents('/etc/ssl/private/private.pem'));
            $priv_key_pass = trim(file_get_contents('/etc/key_pass.txt'));
            $priv_key = openssl_get_privatekey($priv_key_raw, $priv_key_pass);

            // Decrypt the custom data
            $decrypted_data = '';
            openssl_private_decrypt($encrypted_data, $decrypted_data, $priv_key);

            // Fetch synonyms for the descriptive word
            $word = $row['word'];
            $synonyms = [];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://wordsapiv1.p.rapidapi.com/words/$word/synonyms");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'x-rapidapi-host: wordsapiv1.p.rapidapi.com',
                'x-rapidapi-key: 6496727410msh77e451e0a955694p14e6dbjsn77ae0dfc1440'
            ]);
            $response = curl_exec($ch);
            curl_close($ch);
            $data = json_decode($response, true);
            if (isset($data['synonyms'])) {
                $synonyms = $data['synonyms'];
            }

            echo "<h1>Welcome, " . htmlspecialchars($row['username']) . "!</h1>";

            $movies = explode(',', $decrypted_data);
            echo "<h3>Favourite Animals:</h3><ul>";
            foreach ($movies as $movie) {
                echo "<li id='list'>" . htmlspecialchars(trim($movie)) . "</li>";
            }
            echo "</ul>";

            echo "<p class='descriptive-word'>Descriptive Word: " . htmlspecialchars($word) . "</p>";

            if (!empty($synonyms)) {
                echo "<h3>Synonyms for '$word':</h3><ul>";
                foreach ($synonyms as $synonym) {
                    echo "<li id='list'>" . htmlspecialchars($synonym) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p>No synonyms found.</p>";
            }
        } else {
            echo "<h2>User not found</h2>";
        }
        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
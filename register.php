<?php
include 'dbconn.php';
include 'logAccess.php';
include 'session_config.php';

$page = basename(__FILE__);
$access_status = logAccess($page);

if (isset($_POST["username"]) && isset($_POST["password"]) && isset($_POST["data"]) && isset($_POST["word"])) {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $data1 = trim($_POST["data1"]);
    $data2 = trim($_POST["data2"]);
    $data3 = trim($_POST["data3"]);
    $word = trim($_POST["word"]);

    if (usernameExists($username)) {
        header("Location: register.php?error=Username already exists. Please choose another.");
        exit();
    } else {
        // Hash and salt the password
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        // Encrypt the concatenated custom data
        $public_key_raw = trim(file_get_contents('/etc/ssl/private/public.pem'));
        $public_key = openssl_get_publickey($public_key_raw);
        
        $data = implode(',', [$data1, $data2, $data3]);
        $encrypted_data = '';
        openssl_public_encrypt($data, $encrypted_data, $public_key);
        $encrypted_data = base64_encode($encrypted_data);

        // Insert the new user into the database
        $stmt = $conn->prepare("INSERT INTO users (username, password, data, word) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $hashed_pass, $encrypted_data, $word);

        if ($stmt->execute()) {
            header("Location: login.php?success=Registration successful! Please log in.");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

function usernameExists($username)
{
    global $conn;

    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    return $result->num_rows > 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <script src="validate.js" defer></script>
    <title>Register</title>
</head>
<body>
    <div class="container">
        <h1>Register</h1>
        
        <?php
        if (isset($_GET['error'])) {
            echo "<p style='color:red;'>" . htmlspecialchars($_GET['error']) . "</p>";
        }
        ?>

        <form id="registration-form" action="register.php" method="post" novalidate onsubmit="concatenateData(event)">
            <input type="text" id="username" name="username" class="form-control" placeholder="Username" required>
            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
            <input type="password" id="confirm-password" class="form-control" placeholder="Confirm Password" required>

            <label class="form-label">List 3 of your favorite animals:</label>
            <input type="text" id="data1" name="data1" class="form-control" placeholder="an animal" required>
            <input type="text" id="data2" name="data2" class="form-control" placeholder="another animal" required>
            <input type="text" id="data3" name="data3" class="form-control" placeholder="one more animal" required>

            <!-- Hidden input to store concatenated data -->
            <input type="hidden" id="data" name="data">

            <label class="form-label">How would you describe yourself?</label>
            <input type="text" id="word" name="word" class="form-control" placeholder="Descriptive Word" required>
            <input type="submit" value="Register">
        </form>

        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>
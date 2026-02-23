<?php
include 'dbconn.php';
include 'logAccess.php';
include 'session_config.php';

$page = basename(__FILE__);
$access_status = logAccess($page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <script src="validate.js" defer></script>
    <title>Login</title>
    <style>
        h1 {
            <?php
                // Generating a random color in hex format
                $random_color = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
                echo "color: $random_color;";
            ?>
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hello!</h1>
        <h2>Login</h2>

        <?php if (isset($_GET['error'])): ?>
            <p style="color:red;"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <form action="validate.php" id="login-form" method="post">
            <input type="text" name="username" id="username" class="form-control" placeholder="Username" required>
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>

        <p>Don't have an account yet? <a href="register.php">Sign up here!</a></p>
    </div>
</body>
</html>

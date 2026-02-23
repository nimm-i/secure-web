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

require 'vendor/autoload.php';
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\BadResponseException;

// Check if the user has already linked their Discord account
$user_id = $_SESSION['id'];
$stmt = $conn->prepare("SELECT discord_access_token FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($access_token);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Discord Account</title>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h1>Discord Account</h1>

        <?php if ($access_token): ?>
            <?php
            $client = new \GuzzleHttp\Client();

            $response = $client->request('GET', 'https://discord.com/api/users/@me', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $access_token
                ]
            ]);
            $user = json_decode($response->getBody(), true);
            $username = $user['username'];
            $profile_picture = "https://cdn.discordapp.com/avatars/{$user['id']}/{$user['avatar']}.png";

            $guildsResponse = $client->request('GET', 'https://discord.com/api/users/@me/guilds', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $access_token
                ]
            ]);
            $guilds = json_decode($guildsResponse->getBody(), true);
            ?>

            <h2>Welcome, <?= htmlspecialchars($username) ?></h2>
            <img src="<?= htmlspecialchars($profile_picture) ?>" alt="Discord Profile Picture">

            <h3>Your Guilds:</h3>
            <?php if (!empty($guilds)): ?>
                <ul>
                    <?php foreach ($guilds as $guild): ?>
                        <li id='list'><?= htmlspecialchars($guild['name']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>You are not in any guilds.</p>
            <?php endif; ?>

        <?php else: ?>
            <p>You haven't connected your Discord account yet.</p>
            <a href="https://discord.com/oauth2/authorize?client_id=1288037770186457189&response_type=code&redirect_uri=https%3A%2F%2Flab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com%3A7053%2FdiscordLogin.php&scope=guilds+identify">Link your Discord account</a>
        <?php endif; ?>
    </div>
</body>
</html>
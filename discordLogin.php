<?php 
include 'dbconn.php';
include 'logAccess.php';
include 'session_config.php';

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

if (isset($_GET['code'])) {
    $code = $_GET['code'];
    
    // Exchange code for access token
    $client = new \GuzzleHttp\Client();
    try {
        $response = $client->request('POST', 'https://discord.com/api/oauth2/token', [
            'form_params' => [
                'client_id' => '1288037770186457189',
                'client_secret' => 'LGMAy6tT3bL1nB2PGD3hopIVNDRw8Vld',
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => 'https://lab-d00a6b41-7f81-4587-a3ab-fa25e5f6d9cf.australiaeast.cloudapp.azure.com:7053/discordLogin.php',
            ]
        ]);
        
        // Check if the response is successful
        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody(), true);
            $access_token = $data['access_token'];

            if (isset($_SESSION['id'])) {
                $user_id = $_SESSION['id'];
                $stmt = $conn->prepare("UPDATE users SET discord_access_token = ? WHERE id = ?");
                $stmt->bind_param('si', $access_token, $user_id);
                $stmt->execute();

                if ($stmt->affected_rows === 1) {
                    header('Location: discord.php');
                    exit;
                } else {
                    die("Failed to add the access token.");
                }
            } else {
                die("User ID not found in session.");
            }
        } else {
            die("Failed to retrieve access token. HTTP Status Code: " . $response->getStatusCode());
        }
    } catch (RequestException $e) {
        die("An error ocurred: " . $e->getMessage());
    }
}
?>
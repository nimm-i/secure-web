<?php
$mysql_user = "assignment1";
$mysql_pass = trim(file_get_contents('/etc/mysql_pass.txt'));
$servername = "localhost";
$dbname = $mysql_user;

$conn = new mysqli($servername, $mysql_user, $mysql_pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
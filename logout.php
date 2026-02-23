<?php
include 'session_config.php';
session_destroy();
header("Location: login.php");
exit;
?>
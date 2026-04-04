<?php
require_once '../config/session.php';
startSession(); 
session_destroy();
header('Location: login.php');
exit;
?>
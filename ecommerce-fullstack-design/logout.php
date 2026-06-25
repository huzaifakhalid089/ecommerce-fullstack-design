<?php
// logout.php
session_start();
require_once 'includes/config.php'; 

$_SESSION = array();

session_destroy();

header('Location: ' . SITE_URL . '/index.php');
exit();
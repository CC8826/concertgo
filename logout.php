<?php
// logout.php
require_once 'includes/auth.php';
session_destroy();
header('Location: /concertgo/login.php');
exit;

<?php
require_once __DIR__ . '/../includes/auth.php';
do_logout();
header('Location: /radio/public/login.php');
exit;

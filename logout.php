<?php
require_once 'config/session.php';
require_once 'config/auth.php';
Session::start();
Auth::logout();
header('Location: login.php');
exit;
?>
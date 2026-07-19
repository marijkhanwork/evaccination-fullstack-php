<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();
$id = $_GET['id'] ?? 0;

$stmt = $db->prepare("UPDATE bookings SET status = 'approved' WHERE id = ?");
$stmt->execute([$id]);

header('Location: bookings.php?approved=1');
exit;
?>
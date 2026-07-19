<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('hospital');

$db = db();
$hospitalId = $_SESSION['hospital_id'] ?? ($_SESSION['user']['hospital_id'] ?? null);
$id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? '';

if (!$hospitalId) {
    $userId = Session::getUserId();
    if ($userId) {
        $stmt = $db->prepare("SELECT id FROM hospitals WHERE user_id = ?");
        $stmt->execute([$userId]);
        $hospitalId = $stmt->fetchColumn();
        if ($hospitalId) {
            $_SESSION['hospital_id'] = $hospitalId;
        }
    }
}

if (!$hospitalId) {
    header('Location: ../login.php');
    exit;
}

if ($status && in_array($status, ['vaccinated', 'not-vaccinated'])) {
    $stmt = $db->prepare("UPDATE bookings SET status = ? WHERE id = ? AND hospital_id = ?");
    $stmt->execute([$status, $id, $hospitalId]);
    
    // If vaccinated, add to vaccination records
    if ($status === 'vaccinated') {
        $booking = $db->prepare("SELECT * FROM bookings WHERE id = ?");
        $booking->execute([$id]);
        $booking = $booking->fetch();
        
        if ($booking) {
            $stmt = $db->prepare("
                INSERT INTO vaccination_records 
                (booking_id, child_id, vaccine_id, hospital_id, administered_by, administered_date, dose_number) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $id,
                $booking['child_id'],
                $booking['vaccine_id'],
                $hospitalId,
                $_SESSION['user']['id'],
                date('Y-m-d'),
                1
            ]);
        }
    }
}

header('Location: appointments.php?updated=1');
exit;
?>
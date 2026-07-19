<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('parent');

$db = db();
$userId = Session::getUserId();

if (!$userId) {
    header('Location: ../login.php');
    exit;
}

$parent = $db->prepare("SELECT * FROM parents WHERE user_id = ?");
$parent->execute([$userId]);
$parent = $parent->fetch();

if (!$parent) {
    header('Location: ../login.php');
    exit;
}

$bookings = $db->prepare("
    SELECT b.*, c.name as child_name, v.name as vaccine_name, h.name as hospital_name
    FROM bookings b
    JOIN children c ON b.child_id = c.id
    JOIN vaccines v ON b.vaccine_id = v.id
    JOIN hospitals h ON b.hospital_id = h.id
    WHERE b.parent_id = ?
    ORDER BY b.booking_date DESC
");
$bookings->execute([$parent['id']]);
$bookings = $bookings->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccination Records - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/parent.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/parent_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Vaccination Records</h2>
            </header>
            
            <div class="panel-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Child</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Certificate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($booking['child_name']) ?></strong></td>
                                <td><?= htmlspecialchars($booking['vaccine_name']) ?></td>
                                <td><?= htmlspecialchars($booking['hospital_name']) ?></td>
                                <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                                <td><?= htmlspecialchars($booking['time_slot']) ?></td>
                                <td><span class="badge <?= $booking['status'] ?>"><?= $booking['status'] ?></span></td>
                                <td>
                                    <?php if ($booking['status'] === 'vaccinated'): ?>
                                    <a href="certificate.php?booking_id=<?= $booking['id'] ?>" class="btn btn-outline btn-sm">View</a>
                                    <?php else: ?>
                                    <span class="text-muted">Not available</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($bookings)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted);">No vaccination records found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
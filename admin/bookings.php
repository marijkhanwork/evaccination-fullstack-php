<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();

// Handle approve/reject
if (isset($_GET['approve'])) {
    $stmt = $db->prepare("UPDATE bookings SET status = 'approved' WHERE id = ?");
    $stmt->execute([$_GET['approve']]);
    $success = "Booking approved successfully";
} elseif (isset($_GET['reject'])) {
    $stmt = $db->prepare("UPDATE bookings SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$_GET['reject']]);
    $success = "Booking rejected";
}

$bookings = $db->query("
    SELECT b.*, c.name as child_name, u.name as parent_name, 
           h.name as hospital_name, v.name as vaccine_name
    FROM bookings b
    JOIN children c ON b.child_id = c.id
    JOIN parents p ON b.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    JOIN hospitals h ON b.hospital_id = h.id
    JOIN vaccines v ON b.vaccine_id = v.id
    ORDER BY b.booking_date DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Management - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Booking Requests & Schedule</h2>
            </header>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <div class="panel-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Child</th>
                                <th>Parent</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($booking['child_name']) ?></strong></td>
                                <td><?= htmlspecialchars($booking['parent_name']) ?></td>
                                <td><?= htmlspecialchars($booking['vaccine_name']) ?></td>
                                <td><?= htmlspecialchars($booking['hospital_name']) ?></td>
                                <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                                <td><?= htmlspecialchars($booking['time_slot']) ?></td>
                                <td><span class="badge <?= $booking['status'] ?>"><?= $booking['status'] ?></span></td>
                                <td>
                                    <?php if ($booking['status'] === 'pending'): ?>
                                    <div class="btn-group">
                                        <a href="?approve=<?= $booking['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                                        <a href="?reject=<?= $booking['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-muted">Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
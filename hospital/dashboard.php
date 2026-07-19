<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('hospital');

$db = db();
$hospitalId = $_SESSION['hospital_id'] ?? ($_SESSION['user']['hospital_id'] ?? null);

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

// Get hospital details
$hospital = $db->prepare("SELECT * FROM hospitals WHERE id = ?");
$hospital->execute([$hospitalId]);
$hospital = $hospital->fetch();

// Get stats
$appointments = $db->prepare("SELECT * FROM bookings WHERE hospital_id = ?");
$appointments->execute([$hospitalId]);
$appointments = $appointments->fetchAll();

$stats = [
    'total' => count($appointments),
    'approved' => count(array_filter($appointments, fn($b) => $b['status'] === 'approved')),
    'vaccinated' => count(array_filter($appointments, fn($b) => $b['status'] === 'vaccinated')),
    'pending' => count(array_filter($appointments, fn($b) => $b['status'] === 'pending')),
];

// Get today's appointments
$today = $db->prepare("
    SELECT b.*, c.name as child_name, v.name as vaccine_name, u.name as parent_name
    FROM bookings b
    JOIN children c ON b.child_id = c.id
    JOIN vaccines v ON b.vaccine_id = v.id
    JOIN parents p ON b.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    WHERE b.hospital_id = ? AND b.booking_date = CURDATE() AND b.status = 'approved'
    ORDER BY b.time_slot
");
$today->execute([$hospitalId]);
$todayBookings = $today->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Dashboard - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/hospital.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/hospital_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></h2>
                <p><?= htmlspecialchars($hospital['address']) ?> | <?= htmlspecialchars($hospital['location']) ?></p>
            </header>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Total Appointments</h3>
                        <div class="stat-value"><?= $stats['total'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Pending</h3>
                        <div class="stat-value"><?= $stats['pending'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Approved</h3>
                        <div class="stat-value"><?= $stats['approved'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><circle cx="12" cy="11" r="3"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Vaccinated</h3>
                        <div class="stat-value"><?= $stats['vaccinated'] ?></div>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($todayBookings)): ?>
            <div class="panel-card">
                <div class="panel-header">
                    <h3 class="panel-title">Today's Appointments</h3>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Child</th>
                                <th>Vaccine</th>
                                <th>Parent</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todayBookings as $booking): ?>
                            <tr>
                                <td><?= htmlspecialchars($booking['time_slot']) ?></td>
                                <td><strong><?= htmlspecialchars($booking['child_name']) ?></strong></td>
                                <td><?= htmlspecialchars($booking['vaccine_name']) ?></td>
                                <td><?= htmlspecialchars($booking['parent_name']) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="update_status.php?id=<?= $booking['id'] ?>&status=vaccinated" class="btn btn-success btn-sm">Vaccinated</a>
                                        <a href="update_status.php?id=<?= $booking['id'] ?>&status=not-vaccinated" class="btn btn-danger btn-sm">Missed</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-info">No appointments scheduled for today.</div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
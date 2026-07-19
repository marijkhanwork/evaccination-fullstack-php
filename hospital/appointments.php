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

// Handle status update
if (isset($_GET['update']) && isset($_GET['status'])) {
    $stmt = $db->prepare("UPDATE bookings SET status = ? WHERE id = ? AND hospital_id = ?");
    $stmt->execute([$_GET['status'], $_GET['update'], $hospitalId]);
    $success = "Appointment status updated!";
}

$appointments = $db->prepare("
    SELECT b.*, c.name as child_name, v.name as vaccine_name, u.name as parent_name
    FROM bookings b
    JOIN children c ON b.child_id = c.id
    JOIN vaccines v ON b.vaccine_id = v.id
    JOIN parents p ON b.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    WHERE b.hospital_id = ?
    ORDER BY b.booking_date DESC, b.time_slot
");
$appointments->execute([$hospitalId]);
$appointments = $appointments->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/hospital.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/hospital_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Appointment Queue</h2>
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
                                <th>Vaccine</th>
                                <th>Parent</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($appointment['child_name']) ?></strong></td>
                                <td><?= htmlspecialchars($appointment['vaccine_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['parent_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['booking_date']) ?></td>
                                <td><?= htmlspecialchars($appointment['time_slot']) ?></td>
                                <td><span class="badge <?= $appointment['status'] ?>"><?= $appointment['status'] ?></span></td>
                                <td>
                                    <?php if ($appointment['status'] === 'approved'): ?>
                                    <div class="btn-group">
                                        <a href="?update=<?= $appointment['id'] ?>&status=vaccinated" class="btn btn-success btn-sm">✅ Vaccinated</a>
                                        <a href="?update=<?= $appointment['id'] ?>&status=not-vaccinated" class="btn btn-danger btn-sm">❌ Missed</a>
                                    </div>
                                    <?php elseif ($appointment['status'] === 'pending'): ?>
                                    <span class="text-muted">Awaiting Admin Approval</span>
                                    <?php else: ?>
                                    <span class="text-muted">Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($appointments)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted);">No appointments found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
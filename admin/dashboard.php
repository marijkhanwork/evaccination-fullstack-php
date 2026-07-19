<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();

// Get statistics
$stats = [
    'children' => $db->query("SELECT COUNT(*) as count FROM children")->fetch()['count'],
    'parents' => $db->query("SELECT COUNT(*) as count FROM parents")->fetch()['count'],
    'hospitals' => $db->query("SELECT COUNT(*) as count FROM hospitals")->fetch()['count'],
    'pending_bookings' => $db->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch()['count'],
    'vaccinated' => $db->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'vaccinated'")->fetch()['count'],
    'total_bookings' => $db->query("SELECT COUNT(*) as count FROM bookings")->fetch()['count'],
];

// Recent pending bookings
$pendingBookings = $db->query("
    SELECT b.*, c.name as child_name, u.name as parent_name, h.name as hospital_name, v.name as vaccine_name
    FROM bookings b
    JOIN children c ON b.child_id = c.id
    JOIN parents p ON b.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    JOIN hospitals h ON b.hospital_id = h.id
    JOIN vaccines v ON b.vaccine_id = v.id
    WHERE b.status = 'pending'
    ORDER BY b.created_at DESC
    LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Dashboard</h2>
                <div class="header-actions">
                    <span class="badge">Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                </div>
            </header>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Children</h3>
                        <div class="stat-value"><?= $stats['children'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon secondary">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Parents</h3>
                        <div class="stat-value"><?= $stats['parents'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3 10h18"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Hospitals</h3>
                        <div class="stat-value"><?= $stats['hospitals'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon danger">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Pending Requests</h3>
                        <div class="stat-value"><?= $stats['pending_bookings'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Vaccinated</h3>
                        <div class="stat-value"><?= $stats['vaccinated'] ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon info">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Total Bookings</h3>
                        <div class="stat-value"><?= $stats['total_bookings'] ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Pending Bookings -->
            <div class="panel-card">
                <div class="panel-header">
                    <h3 class="panel-title">Pending Booking Requests</h3>
                    <a href="bookings.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                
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
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingBookings as $booking): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($booking['child_name']) ?></strong></td>
                                <td><?= htmlspecialchars($booking['parent_name']) ?></td>
                                <td><?= htmlspecialchars($booking['vaccine_name']) ?></td>
                                <td><?= htmlspecialchars($booking['hospital_name']) ?></td>
                                <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                                <td><?= htmlspecialchars($booking['time_slot']) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="approve_booking.php?id=<?= $booking['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                                        <a href="reject_booking.php?id=<?= $booking['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($pendingBookings)): ?>
                            <tr>
                                <td colspan="7" style="text-align:center; padding: 2rem; color: var(--text-muted);">
                                    No pending booking requests.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
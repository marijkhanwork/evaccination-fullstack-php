<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();

$dateFilter = $_GET['date'] ?? 'all';
$childFilter = $_GET['child'] ?? 'all';

$where = [];
$params = [];

if ($dateFilter !== 'all') {
    $where[] = 'b.booking_date = ?';
    $params[] = $dateFilter;
}

if ($childFilter !== 'all') {
    $where[] = 'b.child_id = ?';
    $params[] = $childFilter;
}

$query = "
    SELECT b.*, c.name as child_name, u.name as parent_name, 
           h.name as hospital_name, v.name as vaccine_name,
           p.contact as parent_contact
    FROM bookings b
    JOIN children c ON b.child_id = c.id
    JOIN parents p ON b.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    JOIN hospitals h ON b.hospital_id = h.id
    JOIN vaccines v ON b.vaccine_id = v.id";

if (!empty($where)) {
    $query .= ' WHERE ' . implode(' AND ', $where);
}

$query .= ' ORDER BY b.booking_date DESC';

$stmt = $db->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll();

// Get distinct dates for filter
$dates = $db->query("SELECT DISTINCT booking_date FROM bookings ORDER BY booking_date DESC")->fetchAll();

// Get children for filter
$children = $db->query("SELECT id, name FROM children ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccination Reports - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Vaccination Reports</h2>
            </header>
            
            <div class="panel-card">
                <div class="panel-header">
                    <h3 class="panel-title">Date Wise Report</h3>
                    <form method="GET" class="filter-form">
                        <select name="date" onchange="this.form.submit()">
                            <option value="all">All Dates</option>
                            <?php foreach ($dates as $d): ?>
                            <option value="<?= $d['booking_date'] ?>" <?= $dateFilter === $d['booking_date'] ? 'selected' : '' ?>>
                                <?= $d['booking_date'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="child" onchange="this.form.submit()">
                            <option value="all">All Children</option>
                            <?php foreach ($children as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $childFilter == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
                
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Child</th>
                                <th>Parent</th>
                                <th>Contact</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($report['booking_date']) ?></strong></td>
                                <td><?= htmlspecialchars($report['child_name']) ?></td>
                                <td><?= htmlspecialchars($report['parent_name']) ?></td>
                                <td><?= htmlspecialchars($report['parent_contact']) ?></td>
                                <td><?= htmlspecialchars($report['vaccine_name']) ?></td>
                                <td><?= htmlspecialchars($report['hospital_name']) ?></td>
                                <td><span class="badge <?= $report['status'] ?>"><?= $report['status'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($reports)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted);">No reports found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
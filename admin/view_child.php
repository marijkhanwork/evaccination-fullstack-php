<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();
$id = $_GET['id'] ?? 0;

$child = $db->prepare("
    SELECT c.*, u.name as parent_name, u.email as parent_email, u.contact as parent_contact
    FROM children c
    JOIN parents p ON c.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    WHERE c.id = ?
");
$child->execute([$id]);
$child = $child->fetch();

if (!$child) {
    header('Location: children.php');
    exit;
}

$vaccinations = $db->prepare("
    SELECT b.*, v.name as vaccine_name, h.name as hospital_name
    FROM bookings b
    JOIN vaccines v ON b.vaccine_id = v.id
    JOIN hospitals h ON b.hospital_id = h.id
    WHERE b.child_id = ?
    ORDER BY b.booking_date DESC
");
$vaccinations->execute([$id]);
$vaccinations = $vaccinations->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Child - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Child Profile: <?= htmlspecialchars($child['name']) ?></h2>
                <a href="children.php" class="btn btn-outline btn-sm">← Back</a>
            </header>
            
            <div class="panel-card">
                <div class="child-profile">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                        <div><strong>Name:</strong> <?= htmlspecialchars($child['name']) ?></div>
                        <div><strong>Date of Birth:</strong> <?= htmlspecialchars($child['dob']) ?></div>
                        <div><strong>Gender:</strong> <?= htmlspecialchars($child['gender']) ?></div>
                        <div><strong>Blood Group:</strong> <?= htmlspecialchars($child['blood_group'] ?: 'Unknown') ?></div>
                        <div><strong>Parent:</strong> <?= htmlspecialchars($child['parent_name']) ?></div>
                        <div><strong>Contact:</strong> <?= htmlspecialchars($child['parent_contact']) ?></div>
                        <div><strong>Email:</strong> <?= htmlspecialchars($child['parent_email']) ?></div>
                    </div>
                    
                    <h3>Vaccination History</h3>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Vaccine</th>
                                    <th>Hospital</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($vaccinations as $v): ?>
                                <tr>
                                    <td><?= htmlspecialchars($v['vaccine_name']) ?></td>
                                    <td><?= htmlspecialchars($v['hospital_name']) ?></td>
                                    <td><?= htmlspecialchars($v['booking_date']) ?></td>
                                    <td><span class="badge <?= $v['status'] ?>"><?= $v['status'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($vaccinations)): ?>
                                <tr><td colspan="4" style="text-align:center; padding:2rem;">No vaccination records</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
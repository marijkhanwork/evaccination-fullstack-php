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

// Get parent details
$parent = $db->prepare("SELECT * FROM parents WHERE user_id = ?");
$parent->execute([$userId]);
$parent = $parent->fetch();

if (!$parent) {
    header('Location: ../login.php');
    exit;
}

// Get children
$children = $db->prepare("SELECT * FROM children WHERE parent_id = ?");
$children->execute([$parent['id']]);
$children = $children->fetchAll();

// Get upcoming vaccinations
$upcoming = [];
foreach ($children as $child) {
    $dob = new DateTime($child['dob']);
    $now = new DateTime();
    $ageMonths = $now->diff($dob)->m + ($now->diff($dob)->y * 12);
    
    // Get completed vaccines
    $completed = $db->prepare("
        SELECT v.name FROM bookings b 
        JOIN vaccines v ON b.vaccine_id = v.id 
        WHERE b.child_id = ? AND b.status = 'vaccinated'
    ");
    $completed->execute([$child['id']]);
    $completedVaccines = $completed->fetchAll(PDO::FETCH_COLUMN);
    
    // Get all vaccines
    $allVaccines = $db->query("SELECT * FROM vaccines ORDER BY age_months")->fetchAll();
    
    foreach ($allVaccines as $vaccine) {
        if (!in_array($vaccine['name'], $completedVaccines) && $vaccine['age_months'] <= $ageMonths + 1) {
            $dueDate = (clone $dob)->modify("+{$vaccine['age_months']} months");
            $upcoming[] = [
                'child_name' => $child['name'],
                'vaccine_name' => $vaccine['name'],
                'due_date' => $dueDate->format('Y-m-d'),
                'is_overdue' => $dueDate < $now
            ];
        }
    }
}

// Get recent bookings
$bookings = $db->prepare("
    SELECT b.*, v.name as vaccine_name, h.name as hospital_name
    FROM bookings b
    JOIN vaccines v ON b.vaccine_id = v.id
    JOIN hospitals h ON b.hospital_id = h.id
    WHERE b.parent_id = ?
    ORDER BY b.created_at DESC
    LIMIT 5
");
$bookings->execute([$parent['id']]);
$bookings = $bookings->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parent Dashboard - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/parent.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/parent_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</h2>
                <p>Manage your children's vaccination schedule</p>
            </header>
            
            <?php if (!empty($upcoming)): ?>
            <div class="alert alert-info">
                <strong>Reminder:</strong> You have <?= count($upcoming) ?> upcoming vaccination(s) due for your children.
                <a href="book.php" class="btn btn-primary btn-sm">Schedule Now</a>
            </div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Children</h3>
                        <div class="stat-value"><?= count($children) ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><circle cx="12" cy="11" r="3"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Vaccinations Taken</h3>
                        <div class="stat-value">
                            <?php 
                            $taken = $db->prepare("SELECT COUNT(*) FROM bookings WHERE parent_id = ? AND status = 'vaccinated'");
                            $taken->execute([$parent['id']]);
                            echo $taken->fetchColumn();
                            ?>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    </div>
                    <div class="stat-info">
                        <h3>Pending</h3>
                        <div class="stat-value">
                            <?php 
                            $pending = $db->prepare("SELECT COUNT(*) FROM bookings WHERE parent_id = ? AND status = 'pending'");
                            $pending->execute([$parent['id']]);
                            echo $pending->fetchColumn();
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="panel-grid">
                <div class="panel-card">
                    <div class="panel-header">
                        <h3 class="panel-title">My Children</h3>
                        <a href="children.php" class="btn btn-primary btn-sm">+ Add Child</a>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>DOB</th>
                                    <th>Age</th>
                                    <th>Blood Group</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($children as $child): 
                                    $dob = new DateTime($child['dob']);
                                    $age = $now->diff($dob);
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($child['name']) ?></strong></td>
                                    <td><?= htmlspecialchars($child['dob']) ?></td>
                                    <td><?= $age->y . 'y ' . $age->m . 'm' ?></td>
                                    <td><span class="badge info"><?= htmlspecialchars($child['blood_group'] ?: 'Unknown') ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($children)): ?>
                                <tr><td colspan="4" style="text-align:center; padding:2rem;">No children registered</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="panel-card">
                    <div class="panel-header">
                        <h3 class="panel-title">Upcoming Vaccinations</h3>
                    </div>
                    <div class="upcoming-list">
                        <?php foreach (array_slice($upcoming, 0, 5) as $vacc): ?>
                        <div class="upcoming-item <?= $vacc['is_overdue'] ? 'overdue' : '' ?>">
                            <div class="upcoming-child"><?= htmlspecialchars($vacc['child_name']) ?></div>
                            <div class="upcoming-vaccine"><?= htmlspecialchars($vacc['vaccine_name']) ?></div>
                            <div class="upcoming-date">Due: <?= htmlspecialchars($vacc['due_date']) ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($upcoming)): ?>
                        <div style="text-align:center; padding:2rem; color:var(--text-muted);">
                            All vaccinations are up to date.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
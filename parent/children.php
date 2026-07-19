<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('parent');

$db = db();
$userId = Session::getUserId();
$editingChild = null;

if (!$userId) {
    header('Location: ../login.php');
    exit;
}

// Get parent
$parent = $db->prepare("SELECT * FROM parents WHERE user_id = ?");
$parent->execute([$userId]);
$parent = $parent->fetch();

if (!$parent) {
    header('Location: ../login.php');
    exit;
}

if (!empty($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM children WHERE id = ? AND parent_id = ?");
    $stmt->execute([$_GET['edit'], $parent['id']]);
    $editingChild = $stmt->fetch();
}

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $stmt = $db->prepare("INSERT INTO children (parent_id, name, dob, gender, blood_group) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $parent['id'],
                    $_POST['name'],
                    $_POST['dob'],
                    $_POST['gender'],
                    $_POST['blood_group']
                ]);
                $success = "Child added successfully!";
                break;
            case 'edit':
                $stmt = $db->prepare("UPDATE children SET name = ?, dob = ?, gender = ?, blood_group = ? WHERE id = ? AND parent_id = ?");
                $stmt->execute([
                    $_POST['name'],
                    $_POST['dob'],
                    $_POST['gender'],
                    $_POST['blood_group'],
                    $_POST['id'],
                    $parent['id']
                ]);
                $success = "Child updated successfully!";
                break;
            case 'delete':
                $stmt = $db->prepare("DELETE FROM children WHERE id = ? AND parent_id = ?");
                $stmt->execute([$_POST['id'], $parent['id']]);
                $success = "Child deleted successfully!";
                break;
        }
    }
}

// Get children
$children = $db->prepare("SELECT * FROM children WHERE parent_id = ? ORDER BY created_at DESC");
$children->execute([$parent['id']]);
$children = $children->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Children - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/parent.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/parent_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>My Children</h2>
                <?php if ($editingChild): ?>
                <a href="children.php" class="btn btn-outline btn-sm">Cancel Edit</a>
                <?php endif; ?>
            </header>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="panel-card">
                <form method="POST" class="panel-header" style="display:flex; flex-wrap:wrap; gap:1rem; align-items:flex-end; margin-bottom:1rem;">
                    <input type="hidden" name="action" value="<?= $editingChild ? 'edit' : 'add' ?>">
                    <?php if ($editingChild): ?>
                    <input type="hidden" name="id" value="<?= $editingChild['id'] ?>">
                    <?php endif; ?>
                    <div class="form-group" style="flex:1; min-width:220px;">
                        <label for="child-name">Child Full Name *</label>
                        <input type="text" id="child-name" name="name" value="<?= htmlspecialchars($editingChild['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:180px;">
                        <label for="child-dob">Date of Birth *</label>
                        <input type="date" id="child-dob" name="dob" value="<?= htmlspecialchars($editingChild['dob'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:150px;">
                        <label for="child-gender">Gender *</label>
                        <select id="child-gender" name="gender" required>
                            <option value="">Select</option>
                            <option value="Male" <?= ($editingChild['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($editingChild['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($editingChild['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1; min-width:140px;">
                        <label for="child-blood-group">Blood Group</label>
                        <select id="child-blood-group" name="blood_group">
                            <option value="Unknown" <?= ($editingChild['blood_group'] ?? 'Unknown') === 'Unknown' ? 'selected' : '' ?>>Unknown</option>
                            <option value="A+" <?= ($editingChild['blood_group'] ?? '') === 'A+' ? 'selected' : '' ?>>A+</option>
                            <option value="A-" <?= ($editingChild['blood_group'] ?? '') === 'A-' ? 'selected' : '' ?>>A-</option>
                            <option value="B+" <?= ($editingChild['blood_group'] ?? '') === 'B+' ? 'selected' : '' ?>>B+</option>
                            <option value="B-" <?= ($editingChild['blood_group'] ?? '') === 'B-' ? 'selected' : '' ?>>B-</option>
                            <option value="O+" <?= ($editingChild['blood_group'] ?? '') === 'O+' ? 'selected' : '' ?>>O+</option>
                            <option value="O-" <?= ($editingChild['blood_group'] ?? '') === 'O-' ? 'selected' : '' ?>>O-</option>
                            <option value="AB+" <?= ($editingChild['blood_group'] ?? '') === 'AB+' ? 'selected' : '' ?>>AB+</option>
                            <option value="AB-" <?= ($editingChild['blood_group'] ?? '') === 'AB-' ? 'selected' : '' ?>>AB-</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm"><?= $editingChild ? 'Update' : 'Register' ?></button>
                </form>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Date of Birth</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Blood Group</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $now = new DateTime();
                            foreach ($children as $child): 
                                $dob = new DateTime($child['dob']);
                                $age = $now->diff($dob);
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($child['name']) ?></strong></td>
                                <td><?= htmlspecialchars($child['dob']) ?></td>
                                <td><?= $age->y . 'y ' . $age->m . 'm' ?></td>
                                <td><?= htmlspecialchars($child['gender']) ?></td>
                                <td><span class="badge info"><?= htmlspecialchars($child['blood_group'] ?: 'Unknown') ?></span></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="?edit=<?= $child['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this child profile?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $child['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($children)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center; padding:2rem; color:var(--text-muted);">
                                    No children registered. Click "Register Child" to add one.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Vaccine Schedule for each child -->
            <?php foreach ($children as $child): 
                $dob = new DateTime($child['dob']);
                $now = new DateTime();
                $ageMonths = $now->diff($dob)->m + ($now->diff($dob)->y * 12);
                
                // Get completed vaccines
                $completed = $db->prepare("
                    SELECT v.name, v.id FROM bookings b 
                    JOIN vaccines v ON b.vaccine_id = v.id 
                    WHERE b.child_id = ? AND b.status = 'vaccinated'
                ");
                $completed->execute([$child['id']]);
                $completedVaccines = $completed->fetchAll(PDO::FETCH_KEY_PAIR);
                
                // Get all vaccines
                $allVaccines = $db->query("SELECT * FROM vaccines ORDER BY age_months")->fetchAll();
            ?>
            <div class="panel-card">
                <div class="panel-header">
                    <h3 class="panel-title">Vaccination Schedule: <?= htmlspecialchars($child['name']) ?></h3>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Vaccine</th>
                                <th>Due Age</th>
                                <th>Status</th>
                                <th>Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allVaccines as $vaccine): 
                                $isCompleted = isset($completedVaccines[$vaccine['id']]);
                                $dueDate = (clone $dob)->modify("+{$vaccine['age_months']} months");
                                $isOverdue = $dueDate < $now && !$isCompleted;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($vaccine['name']) ?></td>
                                <td><?= htmlspecialchars($vaccine['target_age']) ?></td>
                                <td>
                                    <?php if ($isCompleted): ?>
                                        <span class="badge vaccinated">Completed</span>
                                    <?php elseif ($isOverdue): ?>
                                        <span class="badge rejected">Overdue</span>
                                    <?php else: ?>
                                        <span class="badge pending">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($isCompleted): ?>
                                        <span class="text-muted">Done</span>
                                    <?php else: ?>
                                        <?= $dueDate->format('Y-m-d') ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        </main>
    </div>
    
</body>
</html>
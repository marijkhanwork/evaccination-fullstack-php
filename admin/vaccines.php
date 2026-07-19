<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();
$editingVaccine = null;

if (!empty($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM vaccines WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editingVaccine = $stmt->fetch();
}

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $stmt = $db->prepare("INSERT INTO vaccines (name, description, target_age, age_months, status) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['name'],
                    $_POST['description'],
                    $_POST['target_age'],
                    $_POST['age_months'],
                    $_POST['status']
                ]);
                $success = "Vaccine added successfully";
                break;
            case 'edit':
                $stmt = $db->prepare("UPDATE vaccines SET name = ?, description = ?, target_age = ?, age_months = ?, status = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['name'],
                    $_POST['description'],
                    $_POST['target_age'],
                    $_POST['age_months'],
                    $_POST['status'],
                    $_POST['id']
                ]);
                $success = "Vaccine updated successfully";
                break;
            case 'delete':
                $stmt = $db->prepare("DELETE FROM vaccines WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $success = "Vaccine deleted successfully";
                break;
            case 'toggle':
                $stmt = $db->prepare("UPDATE vaccines SET status = IF(status = 'Available', 'Unavailable', 'Available') WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $success = "Vaccine status toggled";
                break;
        }
    }
}

$vaccines = $db->query("SELECT * FROM vaccines ORDER BY age_months")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccine Management - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Vaccine Inventory</h2>
                <?php if ($editingVaccine): ?>
                <a href="vaccines.php" class="btn btn-outline btn-sm">Cancel Edit</a>
                <?php endif; ?>
            </header>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="panel-card">
                <form method="POST" class="panel-header" style="display:flex; flex-wrap:wrap; gap:1rem; align-items:flex-end; margin-bottom:1rem;">
                    <input type="hidden" name="action" value="<?= $editingVaccine ? 'edit' : 'add' ?>">
                    <?php if ($editingVaccine): ?>
                    <input type="hidden" name="id" value="<?= $editingVaccine['id'] ?>">
                    <?php endif; ?>
                    <div class="form-group" style="flex:1; min-width:180px;">
                        <label for="vaccine-name">Vaccine Name *</label>
                        <input type="text" id="vaccine-name" name="name" value="<?= htmlspecialchars($editingVaccine['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:220px;">
                        <label for="vaccine-description">Description</label>
                        <textarea id="vaccine-description" name="description" rows="2"><?= htmlspecialchars($editingVaccine['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group" style="flex:1; min-width:140px;">
                        <label for="vaccine-target-age">Recommended Age *</label>
                        <input type="text" id="vaccine-target-age" name="target_age" value="<?= htmlspecialchars($editingVaccine['target_age'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:120px;">
                        <label for="vaccine-age-months">Age in Months</label>
                        <input type="number" id="vaccine-age-months" name="age_months" step="0.1" value="<?= htmlspecialchars($editingVaccine['age_months'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:140px;">
                        <label for="vaccine-status">Status</label>
                        <select id="vaccine-status" name="status">
                            <option value="Available" <?= (($editingVaccine['status'] ?? 'Available') === 'Available') ? 'selected' : '' ?>>Available</option>
                            <option value="Unavailable" <?= (($editingVaccine['status'] ?? 'Available') === 'Unavailable') ? 'selected' : '' ?>>Unavailable</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm"><?= $editingVaccine ? 'Update' : 'Save' ?></button>
                </form>
                <div class="grid-cards">
                    <?php foreach ($vaccines as $vaccine): ?>
                    <div class="vaccine-card">
                        <div class="vaccine-card-header">
                            <h4><?= htmlspecialchars($vaccine['name']) ?></h4>
                            <span class="badge <?= htmlspecialchars($vaccine['status']) ?>">
                                <?= htmlspecialchars($vaccine['status']) ?>
                            </span>
                        </div>
                        <div class="vaccine-card-body">
                            <p><?= htmlspecialchars($vaccine['description'] ?: 'No description') ?></p>
                        </div>
                        <div class="vaccine-meta">
                            <div>Due: <strong><?= htmlspecialchars($vaccine['target_age']) ?></strong></div>
                            <div class="btn-group">
                                <a href="?edit=<?= $vaccine['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= $vaccine['id'] ?>">
                                    <button type="submit" class="btn btn-outline btn-sm">
                                        Toggle Stock
                                    </button>
                                </form>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this vaccine?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $vaccine['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
    
</body>
</html>
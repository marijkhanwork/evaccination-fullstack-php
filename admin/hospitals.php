<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();
$editingHospital = null;

if (!empty($_GET['edit'])) {
    $stmt = $db->prepare("SELECT h.*, u.email, u.name as user_name FROM hospitals h JOIN users u ON h.user_id = u.id WHERE h.id = ?");
    $stmt->execute([$_GET['edit']]);
    $editingHospital = $stmt->fetch();
}

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $result = Auth::register([
                    'role' => 'hospital',
                    'name' => $_POST['name'],
                    'email' => $_POST['email'],
                    'password' => 'hospital123',
                    'contact' => $_POST['contact'],
                    'address' => $_POST['address'],
                    'location' => $_POST['location']
                ]);
                if ($result['success']) {
                    $success = "Hospital added successfully";
                } else {
                    $error = $result['message'];
                }
                break;
            case 'edit':
                $userIdStmt = $db->prepare("SELECT user_id FROM hospitals WHERE id = ?");
                $userIdStmt->execute([$_POST['id']]);
                $userId = $userIdStmt->fetchColumn();
                if ($userId) {
                    $userUpdate = $db->prepare("UPDATE users SET name = ?, email = ?, contact = ?, address = ?, location = ? WHERE id = ?");
                    $userUpdate->execute([
                        $_POST['name'],
                        $_POST['email'],
                        $_POST['contact'],
                        $_POST['address'],
                        $_POST['location'],
                        $userId
                    ]);
                }
                $stmt = $db->prepare("UPDATE hospitals SET name = ?, address = ?, location = ?, contact = ?, email = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['name'],
                    $_POST['address'],
                    $_POST['location'],
                    $_POST['contact'],
                    $_POST['email'],
                    $_POST['id']
                ]);
                $success = "Hospital updated successfully";
                break;
            case 'delete':
                $stmt = $db->prepare("DELETE FROM hospitals WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $success = "Hospital deleted successfully";
                break;
        }
    }
}

$hospitals = $db->query("SELECT h.*, u.email FROM hospitals h JOIN users u ON h.user_id = u.id ORDER BY h.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Management - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Manage Hospitals</h2>
                <?php if ($editingHospital): ?>
                <a href="hospitals.php" class="btn btn-outline btn-sm">Cancel Edit</a>
                <?php else: ?>
                <a href="../register.php?role=hospital" class="btn btn-primary btn-sm">+ Add Hospital</a>
                <?php endif; ?>
            </header>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="panel-card">
                <form method="POST" class="panel-header" style="display:flex; flex-wrap:wrap; gap:1rem; align-items:flex-end;">
                    <input type="hidden" name="action" value="<?= $editingHospital ? 'edit' : 'add' ?>">
                    <?php if ($editingHospital): ?>
                    <input type="hidden" name="id" value="<?= $editingHospital['id'] ?>">
                    <?php endif; ?>
                    <div class="form-group" style="flex:1; min-width:160px;">
                        <label for="hospital-name">Hospital Name *</label>
                        <input type="text" id="hospital-name" name="name" value="<?= htmlspecialchars($editingHospital['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:160px;">
                        <label for="hospital-email">Email *</label>
                        <input type="email" id="hospital-email" name="email" value="<?= htmlspecialchars($editingHospital['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:140px;">
                        <label for="hospital-contact">Contact *</label>
                        <input type="text" id="hospital-contact" name="contact" value="<?= htmlspecialchars($editingHospital['contact'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:140px;">
                        <label for="hospital-location">Location *</label>
                        <input type="text" id="hospital-location" name="location" value="<?= htmlspecialchars($editingHospital['location'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:220px;">
                        <label for="hospital-address">Address *</label>
                        <input type="text" id="hospital-address" name="address" value="<?= htmlspecialchars($editingHospital['address'] ?? '') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm"><?= $editingHospital ? 'Update' : 'Save' ?></button>
                </form>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Hospital Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Location</th>
                                <th>Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hospitals as $hospital): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($hospital['name']) ?></strong></td>
                                <td><?= htmlspecialchars($hospital['email']) ?></td>
                                <td><?= htmlspecialchars($hospital['address']) ?></td>
                                <td><?= htmlspecialchars($hospital['location']) ?></td>
                                <td><?= htmlspecialchars($hospital['contact']) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="?edit=<?= $hospital['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this hospital?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $hospital['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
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
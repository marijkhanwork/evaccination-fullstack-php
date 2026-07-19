<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();
$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("UPDATE children SET name = ?, dob = ?, gender = ?, blood_group = ? WHERE id = ?");
    $stmt->execute([
        $_POST['name'],
        $_POST['dob'],
        $_POST['gender'],
        $_POST['blood_group'],
        $id
    ]);
    header('Location: children.php?updated=1');
    exit;
}

$child = $db->prepare("SELECT * FROM children WHERE id = ?");
$child->execute([$id]);
$child = $child->fetch();

if (!$child) {
    header('Location: children.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Child - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Edit Child: <?= htmlspecialchars($child['name']) ?></h2>
                <a href="children.php" class="btn btn-outline btn-sm">← Back</a>
            </header>
            
            <div class="panel-card" style="max-width: 500px; margin: 0 auto;">
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Child Name *</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($child['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" value="<?= htmlspecialchars($child['dob']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="Male" <?= $child['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= $child['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= $child['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="blood_group">Blood Group</label>
                        <select id="blood_group" name="blood_group">
                            <option value="Unknown" <?= $child['blood_group'] === 'Unknown' ? 'selected' : '' ?>>Unknown</option>
                            <option value="A+" <?= $child['blood_group'] === 'A+' ? 'selected' : '' ?>>A+</option>
                            <option value="A-" <?= $child['blood_group'] === 'A-' ? 'selected' : '' ?>>A-</option>
                            <option value="B+" <?= $child['blood_group'] === 'B+' ? 'selected' : '' ?>>B+</option>
                            <option value="B-" <?= $child['blood_group'] === 'B-' ? 'selected' : '' ?>>B-</option>
                            <option value="O+" <?= $child['blood_group'] === 'O+' ? 'selected' : '' ?>>O+</option>
                            <option value="O-" <?= $child['blood_group'] === 'O-' ? 'selected' : '' ?>>O-</option>
                            <option value="AB+" <?= $child['blood_group'] === 'AB+' ? 'selected' : '' ?>>AB+</option>
                            <option value="AB-" <?= $child['blood_group'] === 'AB-' ? 'selected' : '' ?>>AB-</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Child</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
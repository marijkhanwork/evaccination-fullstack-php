<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();

// Get parents for dropdown
$parents = $db->query("
    SELECT p.id, u.name 
    FROM parents p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY u.name
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("INSERT INTO children (parent_id, name, dob, gender, blood_group) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['parent_id'],
        $_POST['name'],
        $_POST['dob'],
        $_POST['gender'],
        $_POST['blood_group']
    ]);
    header('Location: children.php?added=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Child - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Add Child</h2>
                <a href="children.php" class="btn btn-outline btn-sm">← Back</a>
            </header>
            
            <div class="panel-card" style="max-width: 500px; margin: 0 auto;">
                <form method="POST">
                    <div class="form-group">
                        <label for="parent_id">Parent *</label>
                        <select id="parent_id" name="parent_id" required>
                            <option value="">Select Parent</option>
                            <?php foreach ($parents as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Child Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="blood_group">Blood Group</label>
                        <select id="blood_group" name="blood_group">
                            <option value="Unknown">Unknown</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Add Child</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
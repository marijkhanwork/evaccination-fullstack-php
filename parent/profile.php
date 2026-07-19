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

$user = $db->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$userId]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("UPDATE users SET name = ?, contact = ?, address = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], $_POST['contact'], $_POST['address'], $userId]);
    
    if (!empty($_POST['password'])) {
        $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $userId]);
    }
    
    $success = "Profile updated successfully!";
    
    // Refresh user data
    $user = $db->prepare("SELECT * FROM users WHERE id = ?");
    $user->execute([$userId]);
    $user = $user->fetch();
    $_SESSION['user'] = $user;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/parent.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/parent_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>My Profile</h2>
            </header>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <div class="panel-card" style="max-width: 600px; margin: 0 auto;">
                <form method="POST">
                    <div class="form-group">
                        <label>Email (Cannot be changed)</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact">Contact Number *</label>
                        <input type="text" id="contact" name="contact" value="<?= htmlspecialchars($user['contact']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <input type="text" id="address" name="address" value="<?= htmlspecialchars($user['address']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Change Password (leave empty to keep current)</label>
                        <input type="password" id="password" name="password" placeholder="Enter new password">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
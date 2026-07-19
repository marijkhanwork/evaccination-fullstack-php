<?php
require_once 'config/session.php';
require_once 'config/auth.php';
Session::start();

$role = $_GET['role'] ?? 'parent';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'role' => $_POST['role'],
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'password' => $_POST['password'],
        'contact' => $_POST['contact'],
        'address' => $_POST['address'],
        'location' => $_POST['location'] ?? ''
    ];
    
    $result = Auth::register($data);
    if ($result['success']) {
        header('Location: login.php?registered=1');
        exit;
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box auth-box-lg">
            <div class="auth-header">
                <h2>Create Account</h2>
                <p>Register as a <?= ucfirst($role) ?></p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <div class="role-tabs">
                <a href="?role=parent" class="role-tab <?= $role === 'parent' ? 'active' : '' ?>">Parent</a>
                <a href="?role=hospital" class="role-tab <?= $role === 'hospital' ? 'active' : '' ?>">Hospital</a>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="role" value="<?= $role ?>">
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required placeholder="Min 6 characters">
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact Number *</label>
                        <input type="text" id="contact" name="contact" required placeholder="Phone number">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="address">Address *</label>
                    <input type="text" id="address" name="address" required placeholder="Street address">
                </div>
                
                <?php if ($role === 'hospital'): ?>
                <div class="form-group">
                    <label for="location">City / Location *</label>
                    <input type="text" id="location" name="location" required placeholder="City name">
                </div>
                <?php endif; ?>
                
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
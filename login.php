<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/session.php';
require_once 'config/auth.php';
Session::start();

$error = '';

if (Session::isLoggedIn()) {
    $role = Session::getRole();
    $user = Session::getUser();

    if ($role === 'admin') {
        header('Location: admin/dashboard.php');
        exit;
    }

    if ($role === 'parent') {
        $db = db();
        $stmt = $db->prepare("SELECT id FROM parents WHERE user_id = ?");
        $stmt->execute([Session::getUserId()]);
        if ($stmt->fetchColumn()) {
            header('Location: parent/dashboard.php');
            exit;
        }
    }

    if ($role === 'hospital') {
        $db = db();
        $stmt = $db->prepare("SELECT id FROM hospitals WHERE user_id = ?");
        $stmt->execute([Session::getUserId()]);
        if ($stmt->fetchColumn()) {
            header('Location: hospital/dashboard.php');
            exit;
        }
    }

    Session::destroy();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result = Auth::login($_POST['email'], $_POST['password']);
        if ($result['success']) {
            $role = $result['user']['role'] ?? 'parent';
            $dashboard = match ($role) {
                'admin' => 'admin/dashboard.php',
                'hospital' => 'hospital/dashboard.php',
                'parent' => 'parent/dashboard.php',
                default => 'index.php'
            };
            header('Location: ' . $dashboard);
            exit;
        } else {
            $error = $result['message'];
        }
    } catch (Exception $e) {
        $error = 'Login error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h2>Welcome Back</h2>
                <p>Login to your E-Vaccination account</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>
                <button type="submit" name="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register Now</a></p>
                <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.5rem;">
                    Demo: admin@evaccine.com / admin123
                </p>
            </div>
        </div>
    </div>
</body>
</html>
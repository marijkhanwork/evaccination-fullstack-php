<?php
require_once 'config/session.php';
Session::start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Unauthorized - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div style="display:flex; align-items:center; justify-content:center; min-height:100vh; flex-direction:column; text-align:center; padding:2rem;">
        <div style="font-size:4rem; font-weight:800; color:var(--warning);">!</div>
        <h1 style="font-size:2rem; margin:0;">Unauthorized Access</h1>
        <p style="color:var(--text-muted); max-width:400px;">You need appropriate privileges to access this page.</p>
        <?php if (Session::isLoggedIn()): ?>
            <a href="index.php" class="btn btn-primary" style="margin-top:1rem;">Go to Dashboard</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary" style="margin-top:1rem;">Login</a>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
require_once 'config/session.php';
Session::start();

if (Session::isLoggedIn()) {
    $role = Session::getRole();
    $dashboard = match ($role) {
        'admin' => 'admin/dashboard.php',
        'hospital' => 'hospital/dashboard.php',
        'parent' => 'parent/dashboard.php',
        default => 'login.php'
    };
    header('Location: ' . $dashboard);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Vaccination System</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="landing-container">
        <header class="landing-header">
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
                <h1>E-Vaccination System</h1>
            </div>
            <nav>
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="register.php" class="btn btn-outline">Register</a>
            </nav>
        </header>
        
        <main class="landing-main">
            <section class="hero-section">
                <div class="hero-copy">
                    <span class="hero-badge">Trusted child health platform</span>
                    <h2>Modern vaccination care for every family</h2>
                    <p>Keep your child’s immunization plan organized with digital reminders, appointment booking, and secure health records in one place.</p>
                    <div class="hero-actions">
                        <a href="register.php" class="btn btn-primary btn-lg">Get Started</a>
                        <a href="login.php" class="btn btn-outline btn-lg">Login</a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <strong>24/7</strong>
                            <span>Reminders</span>
                        </div>
                        <div class="hero-stat">
                            <strong>100%</strong>
                            <span>Digital Records</span>
                        </div>
                        <div class="hero-stat">
                            <strong>Fast</strong>
                            <span>Bookings</span>
                        </div>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="hero-image-card">
                        <svg class="hero-illustration" viewBox="0 0 640 480" role="img" aria-label="Vaccination and health tracking illustration">
                            <rect x="40" y="44" width="560" height="360" rx="32" fill="#f8fbff"/>
                            <rect x="86" y="96" width="208" height="152" rx="24" fill="#dbeafe"/>
                            <rect x="324" y="96" width="220" height="152" rx="24" fill="#e0f2fe"/>
                            <rect x="126" y="214" width="128" height="92" rx="18" fill="#ffffff"/>
                            <rect x="352" y="214" width="164" height="92" rx="18" fill="#ffffff"/>
                            <circle cx="164" cy="172" r="46" fill="#4f46e5"/>
                            <rect x="144" y="150" width="40" height="44" rx="10" fill="#fff"/>
                            <path d="M146 186h40" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
                            <path d="M390 160h74" stroke="#0f172a" stroke-width="10" stroke-linecap="round"/>
                            <path d="M428 122v76" stroke="#0f172a" stroke-width="10" stroke-linecap="round"/>
                            <path d="M132 300h92" stroke="#4f46e5" stroke-width="10" stroke-linecap="round"/>
                            <path d="M368 300h90" stroke="#0ea5e9" stroke-width="10" stroke-linecap="round"/>
                            <path d="M222 344c18-28 44-42 78-42 34 0 60 14 78 42" stroke="#10b981" stroke-width="12" fill="none" stroke-linecap="round"/>
                            <circle cx="300" cy="286" r="24" fill="#fbbf24"/>
                            <path d="M290 286h20" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
                            <path d="M300 276v20" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
                        </svg>
                        <div class="hero-floating-card">
                            <h3>Vaccination ready</h3>
                            <p>Appointments and schedules at your fingertips.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="features-grid">
                <article class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 21s-5.5-3.2-7-6.8C3.8 10.8 5.1 7 8.1 6.2c1.3-.3 2.6.1 3.6.8 1-.7 2.3-1.1 3.6-.8 3 .8 4.3 4.6 2.9 8.2-1.5 3.6-7 6.8-7 6.8Z"/>
                            <path d="M9.5 10.5h5"/>
                            <path d="M12 8v5"/>
                        </svg>
                    </div>
                    <h3>Book appointments</h3>
                    <ul>
                        <li>Choose a nearby hospital</li>
                        <li>Pick a convenient slot</li>
                        <li>Track booking progress</li>
                    </ul>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M9 4.5h6"/>
                            <path d="M10.7 7.4v10.2a2.7 2.7 0 0 0 2.7 2.7h.1"/>
                            <path d="M10.7 7.4c0-1.4 1.1-2.5 2.5-2.5s2.5 1.1 2.5 2.5"/>
                            <path d="m8 12.5 4.2 3.1 4.5-6.8"/>
                        </svg>
                    </div>
                    <h3>Track vaccines</h3>
                    <ul>
                        <li>Follow each due vaccine</li>
                        <li>See upcoming milestones</li>
                        <li>Stay on schedule</li>
                    </ul>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="5" y="11" width="14" height="8" rx="2"/>
                            <path d="M8 11V8.5a4 4 0 0 1 8 0V11"/>
                            <path d="M12 14v2"/>
                        </svg>
                    </div>
                    <h3>Secure records</h3>
                    <ul>
                        <li>Save immunization history</li>
                        <li>Access reports anytime</li>
                        <li>Share with hospitals clearly</li>
                    </ul>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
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

// Get parent
$parent = $db->prepare("SELECT * FROM parents WHERE user_id = ?");
$parent->execute([$userId]);
$parent = $parent->fetch();

if (!$parent) {
    header('Location: ../login.php');
    exit;
}

// Get children
$children = $db->prepare("SELECT * FROM children WHERE parent_id = ?");
$children->execute([$parent['id']]);
$children = $children->fetchAll();

// Get hospitals
$hospitals = $db->query("SELECT h.*, u.contact FROM hospitals h JOIN users u ON h.user_id = u.id ORDER BY h.name")->fetchAll();

// Get available vaccines
$vaccines = $db->query("SELECT * FROM vaccines WHERE status = 'Available' ORDER BY name")->fetchAll();

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {
    $stmt = $db->prepare("
        INSERT INTO bookings (child_id, parent_id, hospital_id, vaccine_id, booking_date, time_slot, status)
        VALUES (?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $_POST['child_id'],
        $parent['id'],
        $_POST['hospital_id'],
        $_POST['vaccine_id'],
        $_POST['booking_date'],
        $_POST['time_slot']
    ]);
    
    $success = "Booking request submitted successfully! Waiting for admin approval.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/parent.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/parent_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Book Vaccination Appointment</h2>
            </header>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <?php if (empty($children)): ?>
                <div class="alert alert-warning">
                    Please <a href="children.php">add a child profile</a> before booking an appointment.
                </div>
            <?php endif; ?>
            
            <div class="panel-card" style="max-width: 600px; margin: 0 auto;">
                <form method="POST">
                    <div class="form-group">
                        <label for="child_id">Select Child *</label>
                        <select id="child_id" name="child_id" required>
                            <option value="">Select a child</option>
                            <?php foreach ($children as $child): ?>
                            <option value="<?= $child['id'] ?>"><?= htmlspecialchars($child['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="vaccine_id">Select Vaccine *</label>
                        <select id="vaccine_id" name="vaccine_id" required>
                            <option value="">Select a vaccine</option>
                            <?php foreach ($vaccines as $vaccine): ?>
                            <option value="<?= $vaccine['id'] ?>"><?= htmlspecialchars($vaccine['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="hospital_id">Select Hospital *</label>
                        <select id="hospital_id" name="hospital_id" required>
                            <option value="">Select a hospital</option>
                            <?php foreach ($hospitals as $hospital): ?>
                            <option value="<?= $hospital['id'] ?>"><?= htmlspecialchars($hospital['name']) ?> - <?= htmlspecialchars($hospital['location']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="booking_date">Preferred Date *</label>
                            <input type="date" id="booking_date" name="booking_date" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                        <div class="form-group">
                            <label for="time_slot">Time Slot *</label>
                            <select id="time_slot" name="time_slot" required>
                                <option value="09:00 AM - 10:00 AM">09:00 AM - 10:00 AM</option>
                                <option value="10:00 AM - 11:00 AM">10:00 AM - 11:00 AM</option>
                                <option value="11:00 AM - 12:00 PM">11:00 AM - 12:00 PM</option>
                                <option value="01:00 PM - 02:00 PM">01:00 PM - 02:00 PM</option>
                                <option value="02:00 PM - 03:00 PM">02:00 PM - 03:00 PM</option>
                                <option value="03:00 PM - 04:00 PM">03:00 PM - 04:00 PM</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" name="book" class="btn btn-primary btn-block">Submit Request</button>
                </form>
            </div>
            
            <div class="panel-card" style="margin-top: 2rem;">
                <div class="panel-header">
                    <h3 class="panel-title">Search Hospitals</h3>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Hospital</th>
                                <th>Location</th>
                                <th>Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hospitals as $hospital): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($hospital['name']) ?></strong></td>
                                <td><?= htmlspecialchars($hospital['location']) ?></td>
                                <td><?= htmlspecialchars($hospital['contact']) ?></td>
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
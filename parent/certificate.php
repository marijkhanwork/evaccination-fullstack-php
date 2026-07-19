<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('parent');

$db = db();
$userId = Session::getUserId();
$bookingId = $_GET['booking_id'] ?? 0;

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

// Get booking details
$booking = $db->prepare("
    SELECT b.*, c.name as child_name, c.dob, c.blood_group, c.gender,
           v.name as vaccine_name, h.name as hospital_name,
           u.name as parent_name
    FROM bookings b
    JOIN children c ON b.child_id = c.id
    JOIN vaccines v ON b.vaccine_id = v.id
    JOIN hospitals h ON b.hospital_id = h.id
    JOIN parents p ON b.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    WHERE b.id = ? AND b.parent_id = ?
");
$booking->execute([$bookingId, $parent['id']]);
$booking = $booking->fetch();

if (!$booking || $booking['status'] !== 'vaccinated') {
    header('Location: reports.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccination Certificate - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .certificate-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 3rem;
            border: 8px double #d4af37;
            border-radius: 12px;
            background: #fcfcf9;
        }
        .certificate-header {
            text-align: center;
            border-bottom: 2px solid #d4af37;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .certificate-header h1 {
            font-size: 2rem;
            color: #8c7117;
        }
        .certificate-body {
            text-align: center;
        }
        .certificate-child {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 1rem 0;
        }
        .certificate-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            max-width: 400px;
            margin: 1.5rem auto;
            text-align: left;
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
        }
        .certificate-details .label {
            color: #64748b;
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        .certificate-details .value {
            font-weight: 600;
        }
        .certificate-footer {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
        }
        .certificate-sig {
            text-align: center;
            border-top: 1px solid #64748b;
            padding-top: 0.5rem;
            width: 200px;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .certificate-container { border: 4px double #000; }
        }
    </style>
</head>
<body>
    <div class="certificate-container" id="certificate">
        <div class="certificate-header">
            <h1>Immunization Certificate</h1>
            <p>E-Vaccination System • Official Record</p>
        </div>
        
        <div class="certificate-body">
            <p style="color: #64748b;">This certifies that</p>
            <div class="certificate-child"><?= htmlspecialchars($booking['child_name']) ?></div>
            <p>has received the following vaccination</p>
            
            <div style="font-size: 1.5rem; font-weight: 700; color: #0d9488; margin: 1rem 0;">
                <?= htmlspecialchars($booking['vaccine_name']) ?>
            </div>
            
            <div class="certificate-details">
                <div>
                    <div class="label">Date of Birth</div>
                    <div class="value"><?= htmlspecialchars($booking['dob']) ?></div>
                </div>
                <div>
                    <div class="label">Gender</div>
                    <div class="value"><?= htmlspecialchars($booking['gender']) ?></div>
                </div>
                <div>
                    <div class="label">Blood Group</div>
                    <div class="value"><?= htmlspecialchars($booking['blood_group'] ?: 'Unknown') ?></div>
                </div>
                <div>
                    <div class="label">Administered On</div>
                    <div class="value"><?= htmlspecialchars($booking['booking_date']) ?></div>
                </div>
            </div>
            
            <div style="margin-top: 1rem; font-size: 0.9rem; color: #64748b;">
                Administered at: <strong><?= htmlspecialchars($booking['hospital_name']) ?></strong>
            </div>
        </div>
        
        <div class="certificate-footer">
            <div class="certificate-sig">
                <span style="font-size: 0.75rem; color: #64748b;">Parent/Guardian</span>
                <div style="font-weight: 600;"><?= htmlspecialchars($booking['parent_name']) ?></div>
            </div>
            <div class="certificate-sig">
                <span style="font-size: 0.75rem; color: #64748b;">Issued By</span>
                <div style="font-weight: 600;">E-Vaccination System</div>
                <div style="font-size: 0.75rem; color: #64748b;">Digital Certificate</div>
            </div>
        </div>
    </div>
    
    <div style="text-align: center; margin: 2rem 0;" class="no-print">
        <button onclick="window.print()" class="btn btn-primary">Print Certificate</button>
        <a href="reports.php" class="btn btn-outline">← Back to Records</a>
    </div>
</body>
</html>
<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('admin');

$db = db();

// Get all children with parent info
$children = $db->query("
    SELECT c.*, u.name as parent_name, u.email as parent_email, u.contact as parent_contact
    FROM children c
    JOIN parents p ON c.parent_id = p.id
    JOIN users u ON p.user_id = u.id
    ORDER BY c.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Children Management - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>All Children Details</h2>
                <div class="header-actions">
                    <a href="add_child.php" class="btn btn-primary btn-sm">+ Add Child</a>
                </div>
            </header>
            
            <div class="panel-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>DOB</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Blood Group</th>
                                <th>Parent</th>
                                <th>Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($children as $child): 
                                $dob = new DateTime($child['dob']);
                                $now = new DateTime();
                                $age = $now->diff($dob);
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($child['name']) ?></strong></td>
                                <td><?= htmlspecialchars($child['dob']) ?></td>
                                <td><?= $age->y . 'y ' . $age->m . 'm' ?></td>
                                <td><?= htmlspecialchars($child['gender']) ?></td>
                                <td><span class="badge info"><?= htmlspecialchars($child['blood_group'] ?: 'Unknown') ?></span></td>
                                <td><?= htmlspecialchars($child['parent_name']) ?></td>
                                <td><?= htmlspecialchars($child['parent_contact']) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="view_child.php?id=<?= $child['id'] ?>" class="btn btn-outline btn-sm">View</a>
                                        <a href="edit_child.php?id=<?= $child['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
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
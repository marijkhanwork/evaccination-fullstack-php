<?php
require_once '../config/session.php';
require_once '../config/auth.php';
Session::start();
Auth::requireRole('hospital');

$db = db();
$hospitalId = $_SESSION['hospital_id'] ?? ($_SESSION['user']['hospital_id'] ?? null);

if (!$hospitalId) {
    $userId = Session::getUserId();
    if ($userId) {
        $stmt = $db->prepare("SELECT id FROM hospitals WHERE user_id = ?");
        $stmt->execute([$userId]);
        $hospitalId = $stmt->fetchColumn();
        if ($hospitalId) {
            $_SESSION['hospital_id'] = $hospitalId;
        }
    }
}

if (!$hospitalId) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'delete_inventory') {
        $stmt = $db->prepare("DELETE FROM hospital_vaccines WHERE hospital_id = ? AND vaccine_id = ?");
        $stmt->execute([$hospitalId, $_POST['vaccine_id']]);
        $success = "Inventory entry removed successfully.";
    } elseif (isset($_POST['vaccine_id'])) {
        $status = $_POST['status'] ?? 'Unavailable';
        $stock = max(0, (int) ($_POST['stock_quantity'] ?? 0));
        $existing = $db->prepare("SELECT id FROM hospital_vaccines WHERE hospital_id = ? AND vaccine_id = ?");
        $existing->execute([$hospitalId, $_POST['vaccine_id']]);

        if ($existing->fetch()) {
            $stmt = $db->prepare("UPDATE hospital_vaccines SET status = ?, stock_quantity = ? WHERE hospital_id = ? AND vaccine_id = ?");
            $stmt->execute([$status, $stock, $hospitalId, $_POST['vaccine_id']]);
        } else {
            $stmt = $db->prepare("INSERT INTO hospital_vaccines (hospital_id, vaccine_id, status, stock_quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$hospitalId, $_POST['vaccine_id'], $status, $stock]);
        }

        $success = "Inventory updated successfully!";
    }
}

$inventory = $db->prepare("
    SELECT v.*, hv.status as hospital_status, hv.stock_quantity
    FROM vaccines v
    LEFT JOIN hospital_vaccines hv ON v.id = hv.vaccine_id AND hv.hospital_id = ?
    ORDER BY v.name
");
$inventory->execute([$hospitalId]);
$inventory = $inventory->fetchAll();

$availableCount = count(array_filter($inventory, fn($item) => ($item['hospital_status'] ?? 'Unavailable') === 'Available'));
$unavailableCount = count($inventory) - $availableCount;
$allVaccines = $db->query("SELECT * FROM vaccines ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Vaccine Status - E-Vaccination</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/hospital.css">
</head>
<body>
    <div class="app-layout">
        <?php include '../includes/hospital_sidebar.php'; ?>
        
        <main class="main-content">
            <header class="page-header">
                <h2>Update Vaccine Inventory</h2>
                <p>Manage vaccine availability at your facility</p>
            </header>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="panel-card">
                <div class="panel-header">
                    <h3 class="panel-title">Add Inventory Entry</h3>
                </div>
                <form method="POST" class="panel-header" style="display:flex; flex-wrap:wrap; gap:1rem; align-items:flex-end;">
                    <div class="form-group" style="flex:1; min-width:200px;">
                        <label for="new-vaccine">Select Vaccine *</label>
                        <select id="new-vaccine" name="vaccine_id" required>
                            <option value="">Choose vaccine</option>
                            <?php foreach ($allVaccines as $vaccine): ?>
                            <option value="<?= $vaccine['id'] ?>"><?= htmlspecialchars($vaccine['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1; min-width:140px;">
                        <label for="new-status">Status *</label>
                        <select id="new-status" name="status" required>
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1; min-width:110px;">
                        <label for="new-stock">Stock</label>
                        <input type="number" id="new-stock" name="stock_quantity" value="0" min="0" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Add to Inventory</button>
                </form>
            </div>

            <div class="panel-card">
                <div class="panel-header">
                    <h3 class="panel-title">Inventory Status</h3>
                </div>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon success"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></div>
                        <div class="stat-info">
                            <h3>Available</h3>
                            <div class="stat-value"><?= $availableCount ?></div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon danger"><svg viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></div>
                        <div class="stat-info">
                            <h3>Unavailable</h3>
                            <div class="stat-value"><?= $unavailableCount ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="panel-card">
                <div class="grid-cards">
                    <?php foreach ($inventory as $item): 
                        $status = $item['hospital_status'] ?? 'Unavailable';
                        $stock = $item['stock_quantity'] ?? 0;
                    ?>
                    <div class="vaccine-card">
                        <div class="vaccine-card-header">
                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                            <span class="badge <?= htmlspecialchars($status) ?>">
                                <?= htmlspecialchars($status) ?>
                            </span>
                        </div>
                        <div class="vaccine-card-body">
                            <p><?= htmlspecialchars($item['description'] ?: 'No description') ?></p>
                        </div>
                        <div class="vaccine-meta">
                            <div>Due: <strong><?= htmlspecialchars($item['target_age']) ?></strong></div>
                            <div>Stock: <strong><?= $stock ?></strong></div>
                        </div>
                        <form method="POST" style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <input type="hidden" name="vaccine_id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="stock_quantity" value="<?= $stock ?>">
                            <button type="submit" name="status" value="Available" class="btn btn-success btn-sm" style="flex:1;">Available</button>
                            <button type="submit" name="status" value="Unavailable" class="btn btn-danger btn-sm" style="flex:1;">Unavailable</button>
                        </form>
                        <form method="POST" style="margin-top:0.25rem;">
                            <input type="hidden" name="action" value="delete_inventory">
                            <input type="hidden" name="vaccine_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="btn btn-outline btn-sm" style="width:100%;">Delete Entry</button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
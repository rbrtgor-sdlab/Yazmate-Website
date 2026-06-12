<?php

require_once("../middleware/admin.php");
require_once("../config/database.php");

try{
    $vehicles = $pdo->query(
        "SELECT id, make, model, year, license_plate, status FROM vehicles ORDER BY id DESC"
    )->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Vehicles</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #071a35; color: white; }
        .status-active { color: green; }
        .status-inactive { color: red; }
        .status-maintenance { color: orange; }
    </style>
</head>
<body>
    <h1>Manage Vehicles</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Make</th>
            <th>Model</th>
            <th>Year</th>
            <th>License Plate</th>
            <th>Status</th>
        </tr>
        <?php foreach($vehicles as $v): ?>
        <tr>
            <td><?= htmlspecialchars($v['id'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['make'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['model'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['year'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['license_plate'], ENT_QUOTES, 'UTF-8') ?></td>
            <td class="status-<?= htmlspecialchars($v['status'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($v['status'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

<?php
} catch(PDOException $e){
    http_response_code(500);
    die("Error loading vehicles");
}
?>

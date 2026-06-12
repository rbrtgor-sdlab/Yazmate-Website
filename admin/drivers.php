<?php

require_once("../middleware/admin.php");
require_once("../config/database.php");

try{
    $drivers = $pdo->query(
        "SELECT id, name, phone, license_number, rating, status FROM drivers ORDER BY id DESC"
    )->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Drivers</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #071a35; color: white; }
        .rating { color: #f39c12; font-weight: bold; }
        .status-active { color: green; }
        .status-inactive { color: red; }
    </style>
</head>
<body>
    <h1>Manage Drivers</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>License</th>
            <th>Rating</th>
            <th>Status</th>
        </tr>
        <?php foreach($drivers as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['id'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($d['phone'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($d['license_number'], ENT_QUOTES, 'UTF-8') ?></td>
            <td class="rating"><?= htmlspecialchars($d['rating'] ?? '0', ENT_QUOTES, 'UTF-8') ?>/5</td>
            <td class="status-<?= htmlspecialchars($d['status'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($d['status'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

<?php
} catch(PDOException $e){
    http_response_code(500);
    die("Error loading drivers");
}
?>

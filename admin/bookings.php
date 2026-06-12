<?php

require_once("../middleware/admin.php");
require_once("../config/database.php");

try{
    $bookings = $pdo->query(
        "SELECT id, user_id, vehicle_id, status, booking_date, created_at
         FROM bookings
         ORDER BY id DESC"
    )->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #071a35; color: white; }
    </style>
</head>
<body>
    <h1>Manage Bookings</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Vehicle ID</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php foreach($bookings as $b): ?>
        <tr>
            <td><?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($b['user_id'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($b['vehicle_id'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($b['status'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($b['booking_date'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

<?php
} catch(PDOException $e){
    http_response_code(500);
    die("Error loading bookings");
}
?>
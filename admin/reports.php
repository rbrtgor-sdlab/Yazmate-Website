<?php

require_once("../middleware/admin.php");
require_once("../config/database.php");

try{
    $totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM bookings WHERE status = 'completed'")->fetchColumn() ?: 0;
    $pendingBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
    $completedBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'completed'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .report-container { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin: 20px; }
        .report-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .report-card h3 { color: #071a35; margin-bottom: 10px; }
        .report-card .value { font-size: 28px; font-weight: bold; color: #071a35; }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1>Reports & Analytics</h1>
        
        <div class="report-container">
            <div class="report-card">
                <h3>Total Bookings</h3>
                <div class="value"><?= htmlspecialchars($totalBookings, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            
            <div class="report-card">
                <h3>Total Revenue</h3>
                <div class="value">KES <?= number_format($totalRevenue, 2) ?></div>
            </div>
            
            <div class="report-card">
                <h3>Pending Bookings</h3>
                <div class="value"><?= htmlspecialchars($pendingBookings, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            
            <div class="report-card">
                <h3>Completed Bookings</h3>
                <div class="value"><?= htmlspecialchars($completedBookings, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
} catch(PDOException $e){
    http_response_code(500);
    die("Error loading reports");
}
?>

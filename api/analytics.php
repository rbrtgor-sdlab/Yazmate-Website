<?php

header('Content-Type: application/json');

require_once("../config/database.php");

try{
    $totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $totalVehicles = $pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
    $totalDrivers = $pdo->query("SELECT COUNT(*) FROM drivers")->fetchColumn();
    $pendingBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();

    echo json_encode([
        "bookings" => (int)$totalBookings,
        "vehicles" => (int)$totalVehicles,
        "drivers" => (int)$totalDrivers,
        "pending_bookings" => (int)$pendingBookings
    ]);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["error" => "Failed to fetch analytics"]);
}
?>
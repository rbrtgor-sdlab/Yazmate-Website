<?php

header('Content-Type: text/html; charset=UTF-8');

require_once("../config/database.php");

if(empty($_GET["booking"])){
    http_response_code(400);
    echo "<h1>Error</h1><p>Booking ID required</p>";
    exit();
}

$booking_id = (int)$_GET["booking"];

if($booking_id <= 0){
    http_response_code(400);
    echo "<h1>Error</h1><p>Invalid booking ID</p>";
    exit();
}

try{
    $stmt = $pdo->prepare(
        "SELECT id, user_id, vehicle_id, service_type, booking_date, total_amount
         FROM bookings WHERE id = ?"
    );
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch();

    if(!$booking){
        http_response_code(404);
        echo "<h1>Error</h1><p>Booking not found</p>";
        exit();
    }

    $invoiceNo = "INV-" . str_pad($booking_id, 6, "0", STR_PAD_LEFT) . "-" . date('Ymd');
    $amount = htmlspecialchars($booking['total_amount'] ?? '0', ENT_QUOTES, 'UTF-8');
    $service = htmlspecialchars($booking['service_type'], ENT_QUOTES, 'UTF-8');
    $date = htmlspecialchars($booking['booking_date'], ENT_QUOTES, 'UTF-8');
    
    echo "<!DOCTYPE html>\n<html>\n<head>\n<title>Invoice</title>\n</head>\n<body>\n";
    echo "<h1>Invoice</h1>\n";
    echo "<p><strong>Invoice Number:</strong> " . htmlspecialchars($invoiceNo, ENT_QUOTES, 'UTF-8') . "</p>\n";
    echo "<p><strong>Booking ID:</strong> " . htmlspecialchars($booking_id, ENT_QUOTES, 'UTF-8') . "</p>\n";
    echo "<p><strong>Service:</strong> " . $service . "</p>\n";
    echo "<p><strong>Date:</strong> " . $date . "</p>\n";
    echo "<p><strong>Amount:</strong> KES " . $amount . "</p>\n";
    echo "</body>\n</html>";
} catch(PDOException $e){
    http_response_code(500);
    echo "<h1>Error</h1><p>Failed to generate invoice</p>";
}
?>
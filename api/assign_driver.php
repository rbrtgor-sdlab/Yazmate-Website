<?php

session_start();

header('Content-Type: application/json');

require_once("../config/database.php");
require_once("../middleware/admin.php");

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit();
}

if(empty($_POST["booking_id"]) || empty($_POST["driver_id"])){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "booking_id and driver_id required"]);
    exit();
}

$booking = (int)$_POST["booking_id"];
$driver = (int)$_POST["driver_id"];

if($booking <= 0 || $driver <= 0){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid IDs"]);
    exit();
}

try{
    $stmt = $pdo->prepare(
        "INSERT INTO driver_assignments (booking_id, driver_id, assigned_at)
         VALUES (?, ?, NOW())"
    );

    $stmt->execute([$booking, $driver]);

    $update = $pdo->prepare("UPDATE bookings SET status = 'assigned', updated_at = NOW() WHERE id = ?");
    $update->execute([$booking]);

    echo json_encode(["success" => true, "message" => "Driver assigned"]);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Assignment failed"]);
}
?>
<?php

header('Content-Type: application/json');

require_once("../middleware/auth.php");
require_once("../config/database.php");

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit();
}

$required = ["vehicle_id", "pickup", "destination", "service", "date", "time"];
foreach($required as $field){
    if(empty($_POST[$field])){
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Missing required field: $field"]);
        exit();
    }
}

$user_id = $_SESSION["user_id"];
$vehicle_id = (int)$_POST["vehicle_id"];
$pickup = trim($_POST["pickup"]);
$destination = trim($_POST["destination"]);
$service = trim($_POST["service"]);
$date = $_POST["date"];
$time = $_POST["time"];

if(!DateTime::createFromFormat('Y-m-d', $date)){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid date format"]);
    exit();
}

try{
    $stmt = $pdo->prepare(
        "INSERT INTO bookings (user_id, vehicle_id, pickup_location, destination, service_type, booking_date, booking_time, status, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())"
    );

    $stmt->execute([
        $user_id,
        $vehicle_id,
        $pickup,
        $destination,
        $service,
        $date,
        $time
    ]);

    http_response_code(201);
    echo json_encode(["success" => true, "booking_id" => $pdo->lastInsertId()]);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Booking failed"]);
}
?>
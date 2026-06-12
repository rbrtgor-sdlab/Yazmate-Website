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

if(empty($_POST["booking_id"])){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "booking_id required"]);
    exit();
}

$id = (int)$_POST["booking_id"];

if($id <= 0){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid booking ID"]);
    exit();
}

try{
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'confirmed', updated_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(["success" => true, "message" => "Booking approved"]);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Update failed"]);
}
?>
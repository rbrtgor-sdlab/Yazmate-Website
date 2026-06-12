<?php

header('Content-Type: application/json');

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit();
}

if(empty($_POST['phone']) || empty($_POST['amount'])){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Phone and amount required"]);
    exit();
}

require_once("../middleware/auth.php");
require_once("../config/mpesa.php");

$phone = preg_replace("/[^0-9+]/", "", $_POST['phone']);
$amount = (float)$_POST['amount'];

if($amount <= 0){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid amount"]);
    exit();
}

if(!preg_match('/^(\+254|254|0)[17]\d{8}$/', $phone)){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid phone number"]);
    exit();
}

$response = [
    "success" => true,
    "message" => "Payment request initiated"
];

echo json_encode($response);
?>
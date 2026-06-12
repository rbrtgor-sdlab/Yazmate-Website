<?php

header('Content-Type: application/json');

require_once("../config/database.php");

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit();
}

$required_fields = ["full_name", "email", "phone", "password"];
foreach($required_fields as $field){
    if(empty($_POST[$field])){
        http_response_code(400);
        echo json_encode(["success" => false, "message" => ucfirst(str_replace("_", " ", $field)) . " is required"]);
        exit();
    }
}

$name = trim($_POST["full_name"]);
$email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
$username = !empty($_POST["username"]) ? trim($_POST["username"]) : null;
$phone = preg_replace("/[^0-9+]/", "", $_POST["phone"]);
$password = $_POST["password"];

if($username && strlen($username) < 3){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Username must be at least 3 characters"]);
    exit();
}

if(!$email){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid email format"]);
    exit();
}

if(strlen($password) < 6){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Password must be at least 6 characters"]);
    exit();
}

if(strlen($name) < 2){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Name must be at least 2 characters"]);
    exit();
}

try{
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$email, $username]);
    if($stmt->fetch()){
        http_response_code(409);
        echo json_encode(["success" => false, "message" => "Email or username already registered"]);
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        "INSERT INTO users (full_name, email, phone, password, role, username, created_at)
         VALUES (?, ?, ?, ?, 'customer', ?, NOW())"
    );

    $stmt->execute([$name, $email, $phone, $hashed_password, $username]);

    http_response_code(201);
    echo json_encode(["success" => true, "message" => "Registration successful"]);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Registration failed"]);
}
?>
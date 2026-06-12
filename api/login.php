<?php

session_start();

header('Content-Type: application/json');

require_once("../config/database.php");

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit();
}

if(empty($_POST["email"]) || empty($_POST["password"])){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Email and password required"]);
    exit();
}

$email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
$password = $_POST["password"];

if(!$email){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid email format"]);
    exit();
}

try{
    $stmt = $pdo->prepare("SELECT id, email, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user["password"])){
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        echo json_encode(["success" => true]);
    } else {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Invalid credentials"]);
    }
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database error"]);
}
?>
<?php

session_start();

header('Content-Type: application/json');

require_once("../config/database.php");

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit();
}

if((empty($_POST["email"]) && empty($_POST["username"])) || empty($_POST["password"])){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Email or username and password required"]);
    exit();
}

$email = !empty($_POST["email"]) ? filter_var($_POST["email"], FILTER_VALIDATE_EMAIL) : null;
$username = !empty($_POST["username"]) ? trim($_POST["username"]) : null;
$password = $_POST["password"];

if(!$email && !$username){
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid login identifier"]);
    exit();
}

try{
    if($email){
        $stmt = $pdo->prepare("SELECT id, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
    } else {
        $stmt = $pdo->prepare("SELECT id, email, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
    }
    $user = $stmt->fetch();

    if($user && password_verify($password, $user["password"])){
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        echo json_encode(["success" => true, "role" => $user["role"]]);
    } else {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Invalid credentials"]);
    }
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database error"]);
}
?>
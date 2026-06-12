<?php

session_start();

if(!isset($_SESSION["user_id"])){
    // For API requests, return JSON
    if(strpos($_SERVER['REQUEST_URI'], '/api/') !== false){
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Unauthorized"]);
        exit();
    }
    // For HTML requests, redirect to login
    header("Location: ../login.html");
    exit();
}
?>
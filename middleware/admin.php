<?php

session_start();

$isApiRequest = false;
if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
    $isApiRequest = true;
}
if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
    $isApiRequest = true;
}

if (!isset($_SESSION["user_id"])) {
    if ($isApiRequest) {
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Unauthorized"]);
    } else {
        header("Location: ../login.html");
    }
    exit();
}

if ($_SESSION["role"] !== "admin") {
    if ($isApiRequest) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode(["success" => false, "message" => "Access Denied"]);
    } else {
        header("Location: ../login.html");
    }
    exit();
}
?>
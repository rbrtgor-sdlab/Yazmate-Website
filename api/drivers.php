<?php

header('Content-Type: application/json');

require_once("../config/database.php");

try{
    $stmt = $pdo->query("SELECT id, name, phone, license_number, rating FROM drivers WHERE status = 'active'");
    $drivers = $stmt->fetchAll();
    echo json_encode($drivers);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["error" => "Failed to fetch drivers"]);
}
?>
<?php

header('Content-Type: application/json');

require_once("../config/database.php");

try{
    $stmt = $pdo->query("SELECT id, make, model, year, license_plate, status FROM vehicles WHERE status = 'active'");
    $vehicles = $stmt->fetchAll();
    echo json_encode($vehicles);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["error" => "Failed to fetch vehicles"]);
}
?>
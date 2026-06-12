<?php
$host = "127.0.0.1";
$dbname = "yazmate_db";
$user = "root";
$password = "RootPass123";

try{
$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $user,
    $password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
}catch(PDOException $e){
die(
"Database Connection Failed: ".
$e->getMessage()
);
}
?>

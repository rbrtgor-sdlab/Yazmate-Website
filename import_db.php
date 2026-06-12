<?php
$host = getenv('DB_HOST') ?: 'localhost';
$dbuser = getenv('DB_USER') ?: 'root';
$dbpass = getenv('DB_PASSWORD') ?: '';

try {
    // Connect without specifying database first
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // Read and execute SQL file
    $sqlFile = __DIR__ . '/database/yazmate.sql';
    $sql = file_get_contents($sqlFile);
    
    // Execute each statement
    $pdo->exec($sql);
    
    echo "✅ Database imported successfully!\n";
    echo "Database: yazmate_db\n";
    echo "Admin Username: rbrtgor@gmail.com\n";
    echo "Admin Password: rbrt.yazmate\n";
    
} catch(PDOException $e) {
    die("❌ Import failed: " . $e->getMessage() . "\n");
}
?>

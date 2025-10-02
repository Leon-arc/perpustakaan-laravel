<?php
// Direct database connection to add column
$host = '127.0.0.1';
$dbname = 'perpustakaan_laravel';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM books LIKE 'cover_image'");
    $exists = $stmt->rowCount() > 0;
    
    if ($exists) {
        echo "Column 'cover_image' already exists!\n";
    } else {
        // Add column
        $pdo->exec("ALTER TABLE books ADD COLUMN cover_image VARCHAR(255) NULL AFTER sinopsis");
        echo "Column 'cover_image' added successfully!\n";
    }
    
    // Show all columns
    echo "\nCurrent columns in books table:\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM books");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- {$row['Field']} ({$row['Type']})\n";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

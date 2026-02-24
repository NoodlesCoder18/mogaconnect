<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<!DOCTYPE html>
<html>
<head>
    <title>Force Database Reset</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .success { color: green; font-weight: bold; }
        .error { color: red; }
        .step { background: white; padding: 10px; margin: 5px 0; border-radius: 5px; border-left: 4px solid #FF69B4; }
        .container { max-width: 800px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔄 Force Database Reset</h1>";

try {
    // Step 1: Disable foreign key checks
    echo "<div class='step'>⏳ Step 1: Disabling foreign key checks...";
    $db->query("SET FOREIGN_KEY_CHECKS = 0");
    echo " <span class='success'>✓ Done</span></div>";

    // Step 2: Get all tables
    $tables = $db->query("SHOW TABLES");
    echo "<div class='step'>📊 Step 2: Found " . $tables->num_rows . " tables</div>";

    // Step 3: Drop tables in correct order
    echo "<div class='step'>⏳ Step 3: Dropping tables...<br>";
    
    // First drop users (child table)
    $db->query("DROP TABLE IF EXISTS users");
    echo "✓ Dropped users table<br>";
    
    // Then drop pairs (parent table)
    $db->query("DROP TABLE IF EXISTS pairs");
    echo "✓ Dropped pairs table<br>";
    
    echo "</div>";

    // Step 4: Recreate tables
    echo "<div class='step'>⏳ Step 4: Recreating tables...<br>";
    
    // Create pairs table
    $createPairs = "CREATE TABLE pairs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        pair_code VARCHAR(10) UNIQUE NOT NULL,
        partner1_name VARCHAR(100) NOT NULL,
        partner2_name VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_code (pair_code)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($db->query($createPairs)) {
        echo "✓ Created pairs table<br>";
    } else {
        throw new Exception("Failed to create pairs table: " . $db->error);
    }

    // Create users table
    $createUsers = "CREATE TABLE users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        pair_code VARCHAR(10) NOT NULL,
        is_creator BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (pair_code) REFERENCES pairs(pair_code) ON DELETE CASCADE,
        INDEX idx_pair (pair_code)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($db->query($createUsers)) {
        echo "✓ Created users table<br>";
    } else {
        throw new Exception("Failed to create users table: " . $db->error);
    }
    
    echo "</div>";

    // Step 5: Insert test data
    echo "<div class='step'>⏳ Step 5: Inserting test data...<br>";
    
    $insertPair = "INSERT INTO pairs (pair_code, partner1_name, partner2_name) 
                   VALUES ('LOVE123', 'Mouniga', 'Ganesh')";
    
    if ($db->query($insertPair)) {
        echo "✓ Inserted test pair: LOVE123<br>";
    }

    $insertUsers = "INSERT INTO users (name, pair_code, is_creator) VALUES 
                    ('Mouniga', 'LOVE123', TRUE),
                    ('Ganesh', 'LOVE123', FALSE)";
    
    if ($db->query($insertUsers)) {
        echo "✓ Inserted test users<br>";
    }
    
    echo "</div>";

    // Step 6: Re-enable foreign key checks
    echo "<div class='step'>⏳ Step 6: Re-enabling foreign key checks...";
    $db->query("SET FOREIGN_KEY_CHECKS = 1");
    echo " <span class='success'>✓ Done</span></div>";

    // Step 7: Verify
    echo "<div class='step'>✅ Step 7: Verification<br>";
    
    $checkPairs = $db->query("SELECT COUNT(*) as count FROM pairs");
    $pairCount = $checkPairs->fetch_assoc()['count'];
    echo "✓ Pairs table: $pairCount records<br>";
    
    $checkUsers = $db->query("SELECT COUNT(*) as count FROM users");
    $userCount = $checkUsers->fetch_assoc()['count'];
    echo "✓ Users table: $userCount records<br>";
    
    echo "</div>";

    echo "<div class='step'><span class='success'>✅ Database reset complete!</span></div>";

} catch (Exception $e) {
    echo "<div class='step error'>❌ Error: " . $e->getMessage() . "</div>";
    
    // Always re-enable foreign key checks
    $db->query("SET FOREIGN_KEY_CHECKS = 1");
    echo "<div class='step'>Foreign key checks re-enabled</div>";
}

echo "</div></body></html>";
?>
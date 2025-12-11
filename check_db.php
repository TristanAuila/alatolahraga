<?php
// Simple script to check database contents
try {
    $db = new PDO('sqlite:database/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if users table exists
    $stmt = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
    $tableExists = $stmt->fetch();
    
    if ($tableExists) {
        echo "Users table exists\n";
        
        // Count users
        $stmt = $db->query("SELECT COUNT(*) as count FROM users");
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Number of users: " . $count['count'] . "\n";
        
        // Show users
        if ($count['count'] > 0) {
            $stmt = $db->query("SELECT * FROM users");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "Users:\n";
            foreach ($users as $user) {
                echo "- ID: " . $user['id'] . ", Name: " . $user['name'] . ", Email: " . $user['email'] . "\n";
            }
        } else {
            echo "No users found in the database\n";
        }
    } else {
        echo "Users table does not exist\n";
    }
    
    echo "\n";
    
    // Check if alat_olahragas table exists
    $stmt = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='alat_olahragas'");
    $tableExists = $stmt->fetch();
    
    if ($tableExists) {
        echo "Alat Olahraga table exists\n";
        
        // Count alat olahraga
        $stmt = $db->query("SELECT COUNT(*) as count FROM alat_olahragas");
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Number of alat olahraga: " . $count['count'] . "\n";
        
        // Show alat olahraga
        if ($count['count'] > 0) {
            $stmt = $db->query("SELECT * FROM alat_olahragas");
            $alat = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "Alat Olahraga:\n";
            foreach ($alat as $item) {
                echo "- ID: " . $item['id'] . ", Name: " . $item['nama_barang'] . ", Status: " . $item['status_barang'] . ", Quantity: " . $item['jumlah_barang'] . "\n";
            }
        } else {
            echo "No alat olahraga found in the database\n";
        }
    } else {
        echo "Alat Olahraga table does not exist\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
<?php
// test_connection.php
header("Content-Type: text/html; charset=UTF-8");

echo "<h2>🔍 Testing Database Connection</h2>";

// Include config database
include_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if($db) {
        echo "<p style='color: green;'>✅ Koneksi ke database 'user_erud_api' BERHASIL!</p>";
        
        // Test query untuk mengecek tabel users
        $query = "SHOW TABLES LIKE 'users'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Tabel 'users' ditemukan!</p>";
            
            // Tampilkan struktur tabel
            $structure_query = "DESCRIBE users";
            $structure_stmt = $db->prepare($structure_query);
            $structure_stmt->execute();
            
            echo "<h3>Struktur Tabel Users:</h3>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            
            while ($row = $structure_stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row['Field'] . "</td>";
                echo "<td>" . $row['Type'] . "</td>";
                echo "<td>" . $row['Null'] . "</td>";
                echo "<td>" . $row['Key'] . "</td>";
                echo "<td>" . $row['Default'] . "</td>";
                echo "<td>" . $row['Extra'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Hitung jumlah data
            $count_query = "SELECT COUNT(*) as total FROM users";
            $count_stmt = $db->prepare($count_query);
            $count_stmt->execute();
            $count_result = $count_stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<p>Total data users: <strong>" . $count_result['total'] . "</strong></p>";
            
        } else {
            echo "<p style='color: red;'>❌ Tabel 'users' tidak ditemukan!</p>";
            echo "<p>Silakan buat tabel dengan query berikut:</p>";
            echo "<pre>
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
            </pre>";
        }
    } else {
        echo "<p style='color: red;'>❌ Koneksi ke database GAGAL!</p>";
    }
    
} catch(PDOException $exception) {
    echo "<p style='color: red;'>❌ Error: " . $exception->getMessage() . "</p>";
    echo "<p>Pastikan:</p>";
    echo "<ul>";
    echo "<li>Database 'user_erud_api' sudah dibuat</li>";
    echo "<li>Username dan password MySQL benar</li>";
    echo "<li>MySQL server sedang berjalan</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<h3>📋 Informasi Konfigurasi:</h3>";
echo "<p><strong>Host:</strong> localhost</p>";
echo "<p><strong>Database:</strong> user_erud_api</p>";
echo "<p><strong>Username:</strong> root</p>";
echo "<p><strong>Password:</strong> (kosong)</p>";

echo "<hr>";
echo "<h3>🔗 Test Endpoints:</h3>";
echo "<ul>";
echo "<li><a href='../api/users/read.php' target='_blank'>Test GET All Users</a></li>";
echo "<li><a href='../api/users/read_one.php?id=1' target='_blank'>Test GET Single User (ID=1)</a></li>";
echo "<li><a href='../api/index.php' target='_blank'>API Documentation</a></li>";
echo "</ul>";
?>
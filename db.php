<?php
$host = 'sql412.infinityfree.com';
$dbname = 'if0_41333998_cruddb';          
$username = 'if0_41333998';                    
$password = '3FIbdJlFbV';                       

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
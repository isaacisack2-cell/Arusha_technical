<?php
$host = 'localhost';
$dbname = 'smart_library_db';
$username = 'isaac';
$password = 'isaacisack206';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection imefeli mwanangu: " . $e->getMessage());
}
?>
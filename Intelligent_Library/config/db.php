<?php
$host = 'localhost';
$dbname = 'smart_library_db';
$charset = 'utf8mb4';
$username = 'isaac';
$password = 'isaacisack206';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=$charset", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("
    <body style='min-height:100vh;padding:0;background:radial-gradient(circle at center,white,gray);backdrop-filter:blur(10px);'>
        <h1 style='min-height:90dvh;padding:0;'>
            <marquee behavior='alternate' scrollamount='10' direction='up' style='color:#FF0000;min-height:100%;'>Connection to database failed </marquee>
        </h1>
        <small>
            <marquee direction='left' scrollamount='2' style='color:#A011AA;'>
                {$e->getMessage()}
            </marquee>
        </small>
    </body>");
}
?>
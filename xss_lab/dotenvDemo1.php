<?php
$file = __DIR__."/../vendor/autoload.php";
require $file;

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
$dotenv->required(['PASSWORD','EMAIL']);

echo $_ENV['PASSWORD']."<hr>";
echo $_ENV['EMAIL']."<hr>";
<?php

session_start();

$server = "localhost";
$dbname = "db2";
$user = "root";
$pass = "";

try{
    $pdo = new PDO ("mysql:host=$server;dbname=$dbname", $user, $pass);
}catch (Exception $e) {
    echo "Error" . $e->getMessage();
}
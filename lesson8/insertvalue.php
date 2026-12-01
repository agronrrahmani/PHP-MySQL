<?php
try{
$pdo = new PDO ("mysql:host=localhost;dbname=db", "root", "");

$username = "Jack";

$password = password_hash("mypassword", PASSWORD_DEFAULT);

$sql = "INSERT INTO users(username, password) VALUES ('$user','$password')"

$pdo->exec($sql);
echo "New record created sucesfully";
}
?>
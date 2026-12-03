<?php

try {
    $pdo = new PDO ("mysql:host=localhost;dbname=db", "root", "");

    $sql = "ALTER Table users add city VARCHAR(255)";
    
    $pdo->exec($sql);

    echo "Coulmn created";

}catch (Exception $e) {
    echo $e->getMessage();
}

?>
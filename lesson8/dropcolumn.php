<?php

try {
    $pdo = new PDO ("mysql:host=localhost;dbname=db", "root", "");

    $sql = "ALTER Table users DROP username";
    
    $pdo->exec($sql);

    echo "Coulmn dropped";

}catch (Exception $e) {
    echo $e->getMessage();
}

?>
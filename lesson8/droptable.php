<?php

try {
    $pdo = new PDO ("mysql:host=localhost;dbname=database1", "root", "");

    $sql = "DROP TABLE table1";
    
    $pdo->exec($sql);

    echo "table dropped";

}catch (Exception $e) {
    echo $e->getMessage();
}

?>
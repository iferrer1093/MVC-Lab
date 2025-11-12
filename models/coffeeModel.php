<?php 
include "db.php";
function get_all_drinks(){

    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM beverages");
    $stmt->execute();
    return $stmt->fetchAll();



}




?>
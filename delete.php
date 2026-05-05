<?php

require_once ("conection.php");
//print_r($_POST);
//print_r($_GET);
$id = $_GET["id"];

if($id){
    $query = $conn->prepare("DELETE FROM usuarios WHERE id = :id");
    $query->bindParam(":id", $id);
    $query->execute();

    header("Location: index.php");
    exit();
}

?>
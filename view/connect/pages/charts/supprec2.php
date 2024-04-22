<?php
include_once "C:/xampp/htdocs/PROJET/config.php";
include_once "C:/xampp/htdocs/PROJET/model/evenement.php";
include_once "C:/xampp/htdocs/PROJET/controlle/evenementC(crud).php";

$evenement=new evenementC();
$evenement->supprimerevent($_GET["id"]);
header('Location: chartjs.php');
?>
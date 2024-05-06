<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/user.php';
$userC= new userC();
$userC->load();
$id=$userC->lastId();
      echo $id;
      $userC->updateStatus($id,'pending');
  
  
  header("Location: http://localhost/projet_git/groupeUn/view/user/login.php");
  exit();
 
?>
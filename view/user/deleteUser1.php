<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/user.php';

  // Retrieve the job ID from the URL
  $id = $_GET['id'];
  $userc = new userc();
  
 
    $userc->deleteUser($id);
  
 
  
  header("Location:login.php");
  exit();

?>
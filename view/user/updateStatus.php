<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/user.php';
if (isset($_GET['id']) && isset($_GET['value'])) {
  // Retrieve the job ID from the URL
  $id = $_GET['id'];
  $status=$_GET['value'];
  $userc = new userc();
  if($status=="rejected"){
 
    $userc->deleteUser($id);
  }
  if($status=="admin"){
 
    $userc->updateStatus($id,$status);
  }
  if($status=="user"){
 
    $userc->updateStatus($id,"accepted");
    
  }
  else{
    $userc->updateStatus($id,$status);
  }
  
  header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
} else {
  // Handle the case when no job ID is provided in the URL
  echo "No job ID provided in the URL.";
}
?>
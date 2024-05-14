<?php
require_once '../controller/contratController.php';
require_once '../config.php';
if (isset($_GET['id'])) {
  // Retrieve the job ID from the URL
  $contratid = $_GET['id'];
 

  // Update the job status in the database
  $contratController = new contratController();
  $contratController->deleteContrat($contratid);
  header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
} else {
  // Handle the case when no job ID is provided in the URL
  echo "No job ID provided in the URL.";
}




?>
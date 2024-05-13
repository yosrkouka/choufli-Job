<?php
require_once '../controller/sponsorController.php';
require_once '../config.php';
if (isset($_GET['id'])) {
  // Retrieve the job ID from the URL
  $sponsorid = $_GET['id'];
 

  // Update the job status in the database
  $sponsorController = new sponsorController();
  $sponsorController->deleteSponsor($sponsorid);
  header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
} else {
  // Handle the case when no job ID is provided in the URL
  echo "No job ID provided in the URL.";
}




?>
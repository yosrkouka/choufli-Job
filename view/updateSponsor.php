<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\sponsorController.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';
if (isset($_GET['id']) && isset($_GET['desc'])&& isset($_GET['type'])&& isset($_GET['img'])) {
  // Retrieve the job ID from the URL
  $sponsorid = $_GET['id'];
  $description=$_GET['desc'];
  $type=$_GET['type'];
  $image=$_GET['img'];

  // Update the job status in the database
  $sponsorController = new sponsorController();
  $sponsorController->updateSponsor($sponsorid,$description,$type,$image);
  header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
} else {
  // Handle the case when no job ID is provided in the URL
  echo "No sponsor ID provided in the URL.";
}
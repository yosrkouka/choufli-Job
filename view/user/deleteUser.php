<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\userc.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';
echo "bonjouur";

if (isset($_GET['id'])) {
  // Retrieve the job ID from the URL
  $Id = $_GET['id'];
 

echo"i can see it in your eyes";
  $userc = new userc();
  $userc->deleteUser($Id);
  header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
} else {
  // Handle the case when no job ID is provided in the URL
  echo "No job ID provided in the URL.";
}







?>
<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\jobController.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';
if (isset($_GET['id']) && isset($_GET['value'])) {
  // Retrieve the job ID from the URL
  $jobId = $_GET['id'];
  $status=$_GET['value'];

  // Update the job status in the database
  $jobController = new JobController();
  $jobController->updateJobStatus($jobId,$status);
  header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
} else {
  // Handle the case when no job ID is provided in the URL
  echo "No job ID provided in the URL.";
}
?>
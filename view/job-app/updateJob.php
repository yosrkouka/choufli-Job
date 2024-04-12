<?php
require_once 'C:\xampp\htdocs\projet web\groupeUn\controller\jobController.php';
require_once  'C:\xampp\htdocs\projet web\groupeUn\config.php';
if (isset($_GET['id'])) {
  // Retrieve the job ID from the URL
  $jobId = $_GET['id'];
  $jobController = new JobController();
  $job = $jobController->updateJob($jobId);
} else {
  // Handle the case when no job ID is provided in the URL
  echo "No job ID provided in the URL.";
}




?>
<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\appController.php'; // Adjust the path to the ApplicationController file
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

if (isset($_GET['id']) && isset($_GET['value']) && isset($_GET['job'])) {
    // Retrieve the application ID and status from the URL
    $appId = $_GET['id'];
    $status = $_GET['value'];
    $jobId=$_GET['job'];

    // Update the application status in the database
    $applicationController = new AppController(); // Assuming ApplicationController handles application-related operations
    $applicationController->updateApplicationStatus($appId, $status);

    // Redirect back to the admin page after updating the status
    header("Location: http://localhost/projet_git/groupeUn/view/job-app/myapplications.php?id=".$jobId);
    exit();
} else {
    // Handle the case when no application ID or status is provided in the URL
    echo "No application ID or status provided in the URL.";
}
?>

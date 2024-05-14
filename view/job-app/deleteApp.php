<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\appController.php'; // Adjust the path to the ApplicationController file
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

if (isset($_GET['id']) && isset($_GET['job'])) {
    // Retrieve the application ID from the URL
    $appId = $_GET['id'];
    $jobId = $_GET['job'];
    // Delete the application from the database
    $applicationController = new AppController(); // Assuming ApplicationController handles application-related operations
    $applicationController->deleteApplication($appId);
    

    // Redirect back to the admin page after deleting the application
    header("Location: http://localhost/projet_git/groupeUn/view/job-app/myapplications.php?id=".$jobId);
    exit();
} else {
    // Handle the case when no application ID is provided in the URL
    echo "No application ID provided in the URL.";
}
?>

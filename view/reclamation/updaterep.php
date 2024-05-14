<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\ReturnController.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Retrieve the return ID from the URL
    $returnId = $_GET['id'];

    // Create an instance of ReturnController
    $ReturnsController = new ReturnsController();

    // Update the return with the specified ID
    $ReturnsController->updateReturns($returnId);

    // Redirect back to the admin page after updating
    header("Location: http://localhost/projet_git/groupeUn/view/adminrec.php");
    exit();
} else {
    // Handle the case when no return ID is provided in the URL
    echo "No return ID provided in the URL.";
}
?>

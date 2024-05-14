<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\ReturnController.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Retrieve the return ID from the URL parameter
    $returnId = $_GET['id'];

    // Validate the return ID (assuming it should be a positive integer)
    if (!is_numeric($returnId) || $returnId <= 0) {
        // Invalid return ID provided in the URL
        echo "Invalid return ID provided in the URL.";
        exit();
    }

    try {
        // Create an instance of ReturnController
        $ReturnsController = new ReturnsController();

        // Delete the return with the specified ID
        $ReturnsController->deleteReturns($returnId);

        // Redirect back to the admin page after deletion
        header("Location: http://localhost/projet_git/groupeUn/view/adminrec.php");
        exit();
    } catch (Exception $e) {
        // Handle any exceptions (e.g., database errors)
        echo "Error: " . $e->getMessage();
    }
} else {
    // Handle the case when no return ID is provided in the URL
    echo "No return ID provided in the URL.";
}
?>

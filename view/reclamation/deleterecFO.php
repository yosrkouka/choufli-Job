<?php
require_once 'C:\xampp\htdocs\atelier5\groupeUn\controller\ReclamationController.php';
require_once 'C:\xampp\htdocs\atelier5\groupeUn\config.php';

// Check if the 'idRec' parameter is set in the URL
if (isset($_GET['id'])) {
    // Retrieve the complaint ID from the URL parameter
    $complaintId = $_GET['id'];

    // Create an instance of ComplaintController
    $complaintController = new ComplaintController();

    // Delete the complaint with the specified ID
    
    $complaintController->deleteComplaint($complaintId);

    // Redirect back to the admin page after deletion
    header("Location: http://localhost/atelier5/groupeUn/view/reclamation/contact.php");
    exit();
} else {
    // Handle the case when no complaint ID is provided in the URL
    echo "<p>No complaint ID provided in the URL</p>";
}
?>

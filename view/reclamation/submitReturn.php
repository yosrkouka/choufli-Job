<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\reclamation.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\ReclamationController.php'; // Include ComplaintController
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\ReturnController.php'; // Include ReturnsController
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';
require_once "C:\\xampp\\htdocs\\projet_git\\groupeUn\\view\\sms.php";

// Check if the 'id' parameter is set in the URL
if (isset($_GET['idRec'])) {
    // Retrieve the complaint ID from the URL parameter
    $complaintId = $_GET['idRec'];

    // Create an instance of ComplaintController
    $complaintController = new ComplaintController();

    // Update the status of the complaint
    $complaintController->updateComplaint($complaintId);

    // Redirect back to the admin page after updating
    header("Location: http://localhost/projet_git/groupeUn/view/adminrec.php");
    exit();
} else {
    // Handle the case when no complaint ID is provided in the URL
    echo "No complaint ID provided in the URL.";
}

// The rest of your code for adding a new return
if (isset($_GET['idRec'])) {
    $returnId = $_GET['idRec'];
    $complaintController = new ComplaintController();
    $complaint = $complaintController->getComplaintById($returnId);

    // Check if complaint exists
    if ($complaint) {
        // Assuming you want to get data from POST request to add a new return
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $returnsController = new ReturnsController();

            // Assuming these values come from a form submission
            $userId=''; // Corrected field name
            $status='treated'; // Corrected field name
            $description=""; // Corrected field name
            $date = date("Y-m-d"); // Get current system date
            $rep = isset($_POST['rep']) ? $_POST['rep'] : ''; // Corrected field name and added check for existence

            // Create a new return object
            $return = new Returns(
                '', // Assuming idRep is auto-generated
                $userId,
                $status,
                $description,
                $date,
                $rep,
                $returnId // Assuming idRec is needed to establish the relationship
            );

            // Call the addReturns method to add the return
            $returnsController->addReturns($return);
            echo "Return added successfully!";
            if(!empty($_POST['rep'])){
                $phone = '+21658036944';
                $message = $_POST['rep'];
                $attempt = sendSMS($message, $phone);
                var_dump($attempt); // Use var_dump for debugging
            }
            header("Location: http://localhost/projet_git/groupeUn/view/adminrec.php");
            exit();
        } else {
            echo "Please submit the form to add a new return.";
        }
    } else {
        echo "Complaint not found!";
    }
} else {
    echo "No return ID provided in the URL.";   
}

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Retrieve the complaint ID from the URL
    $complaintId = $_GET['id'];

    // Create an instance of ComplaintController
    $complaintController = new ComplaintController();

    // Delete the complaint with the specified ID
    $complaintController->updateComplaint($complaintId);

    // Redirect back to the admin page after deletion
    header("Location: http://localhost/projet_git/groupeUn/view/adminrec.php");
    exit();
} else {
    // Handle the case when no complaint ID is provided in the URL
    echo "No complaint ID provided in the URL.";
}
?>
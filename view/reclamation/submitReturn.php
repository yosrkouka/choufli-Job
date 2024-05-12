<?php

require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\ReturnController.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\ReclamationController.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';
require_once "C:\\xampp\\htdocs\\projet_git\\groupeUn\\view\\sms.php";
if (isset($_GET['idRec'])) {
    $returnId = $_GET['idRec'];
    $complaintController = new ComplaintController(); // Corrected variable name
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
            $rep = $_POST['rep']; // Corrected field name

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
                dump($attempt);
                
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

?>

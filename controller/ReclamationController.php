<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\reclamation.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';
class ComplaintController
{
    public function addComplaint(Complaint $complaint): void
    {
        $sql = "INSERT INTO complaint (idRec ,userid, subject, description, status, date) 
                VALUES (:idRec,:userd, :subject, :description, :status, :date)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'idRec' => $complaint->getId(),
                'userid' => $complaint->getUserId(),
                'subject' => $complaint->getSubject(),
                'description' => $complaint->getDescription(),
                'status' => $complaint->getStatus(),
                'date' => $complaint->getDate() // Include the date in the query
            ]);
            echo "Complaint added successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    // Other methods...

    public function listComplaints() 
    {
        $sql = "SELECT * FROM complaint"; // Assuming "complaints" is the table name where complaint information is stored
        $db = config::getConnexion();
        try {
            $stmt = $db->query($sql);
            $complaints = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Create a new Complaint object for each row of data retrieved from the database
                $complaint = new Complaint(
                    $row['idRec'],
                    $row['userid'],
                    $row['subject'],
                    $row['description'],
                    $row['status'],
                    $row['date'] // Include the date property
                );
                // Add the Complaint object to the array
                $complaints[] = $complaint;
            }
            return $complaints;
        } catch (Exception $e) {
            die('Error: '.$e->getMessage());
        }
    }
}
?>
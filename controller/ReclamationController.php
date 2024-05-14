<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\reclamation.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

class ComplaintController
{
    // Add complaint to the database
    public function addComplaint(Complaint $complaint): void
    {
        $sql = "INSERT INTO complaint (userId, subject, description, status, date) 
                VALUES (:userId, :subject, :description, :status, :date)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'userId' => $complaint->getUserId(),
                'subject' => $complaint->getSubject(),
                'description' => $complaint->getDescription(),
                'status' => $complaint->getStatus(),
                'date' => $complaint->getDate()
            ]);
            echo "Complaint added successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
    

    // Delete complaint from the database
    public function deleteComplaint($idRec): void
    {
        $sql = "DELETE FROM complaint WHERE idRec = :idRec";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['idRec' => $idRec]);
            echo "Complaint deleted successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
    public function updateComplaint($recId): void
    {
        $sql = "UPDATE complaint SET Status = 'open' WHERE idRec = :idRec";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
              
                'idRec' => $recId
            ]);
            echo "Job status updated successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
    // List all complaints from the database
    public function listComplaints() 
    {
        $sql = "SELECT * FROM complaint";
        $db = config::getConnexion();
        try {
            $stmt = $db->query($sql);
            $complaints = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $complaint = new Complaint(
                    $row['idRec'],
                    $row['userId'],
                    $row['subject'],
                    $row['description'],
                    $row['status'],
                    $row['date']
                );
                $complaints[] = $complaint;
            }
            return $complaints;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    public function getComplaintById($idRec)
    {
        $sql = "SELECT * FROM complaint WHERE idRec = :idRec";
        $db = Config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute(['idRec' => $idRec]);
            $complaint = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($complaint) {
                return new Complaint(
                    $complaint['idRec'],
                    $complaint['userId'],
                    $complaint['subject'],
                    $complaint['description'],
                    $complaint['status'],
                    $complaint['date']
                );
            } else {
                return null; // Return null if complaint not found
            }
        } catch (PDOException $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    // Other methods...
}
?>

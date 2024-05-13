<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\returns.php'; // Update the path to match your file structure
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

class ReturnsController // Update the class name to match the file name and convention
{
    // Add return entry to the database
    public function addReturns($returns): void // Update method name and parameter to match the class name
    {
        $sql = "INSERT INTO returns ( userId , statusR, descriptionR, dateR, rep, idRec) 
                VALUES ( :userId, :statusR , :descriptionR, :dateR, :rep , :idRec)";
        $db = Config::getConnexion(); // Update class name to match the file name and convention
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'userId' => $returns->getUserId(),
                'statusR' => $returns->getStatusR(),
                'descriptionR' => $returns->getDescriptionR(),
                'dateR' => $returns->getDateR(),
                'rep' => $returns->getRep(),
                'idRec' => $returns->getIdRec()
            ]);
            echo "Return entry added successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    } 

    // Delete return entry from the database
    public function deleteReturns($idRep): void // Update method name and parameter to match the class name
    {
        $sql = "DELETE FROM `returns` WHERE idRep = :idRep";
        $db = Config::getConnexion(); // Update class name to match the file name and convention
        try {
            $query = $db->prepare($sql);
            $query->execute(['idRep' => $idRep]);
            echo "Return entry deleted successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    // Update return entry in the database
    public function updateReturns($idRep): void
{
    $status = 'Declined'; // Set the status to 'open'

    $sql = "UPDATE `returns` SET statusR = :status WHERE idRep = :idRep";
    $db = Config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'idRep' => $idRep,
            'status' => $status
        ]);

        echo "Return entry updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

    // List all return entries from the database
    public function listReturns() 
    {
        $sql = "SELECT * FROM `returns`";
        $db = Config::getConnexion(); // Update class name to match the file name and convention
        try {
            $stmt = $db->query($sql);
            $returns = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return = new Returns( // Update class name to match the file name and convention
                    $row['idRep'],
                    $row['userId'],
                    $row['statusR'],
                    $row['descriptionR'],
                    $row['dateR'],
                    $row['rep'],
                    $row['idRec']
                );
                $returns[] = $return;
            }
            return $returns;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Other methods...
}
?>

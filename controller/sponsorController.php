<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\sponsor.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

class sponsorController
{
    public function addSponsor(Sponsor $sponsor): void
    {
        $sql = "INSERT INTO sponsor (nom, img, descrp, type) 
                VALUES (:nom, :img, :descrp, :type)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'nom' => $sponsor->getnom(),
                'img' => $sponsor->getimg(),
                'descrp' => $sponsor->getdescrp(),
                'type' => $sponsor->gettype()
            ]);
            echo "Sponsor added successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    // Other methods...

    public function listsponsor()
    {
        $sql = "SELECT * FROM sponsor"; // Assuming "sponsors" is the table name where sponsor information is stored
        $db = config::getConnexion();
        try {
            $stmt = $db->query($sql);
            $sponsors = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Create a new Sponsor object for each row of data retrieved from the database
                $sponsor = new Sponsor(
                    $row['id'],
                    $row['nom'],
                    $row['img'],
                    $row['descrp'],
                    $row['type']
                );
                // Add the Sponsor object to the array
                $sponsors[] = $sponsor;
            }
            return $sponsors;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Other methods...

    public function getSponsorById($id)
    {
        $sql = "SELECT * FROM sponsor WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]); // Pass parameter as associative array
            $sponsorData = $query->fetch(PDO::FETCH_ASSOC); // Fetch as associative array

            // Check if a sponsor with the given ID exists
            if (!$sponsorData) {
                return null; // Or handle the case accordingly
            }

            // Create a Sponsor object with the retrieved data
            $sponsor = new Sponsor(
                $sponsorData['id'],
                $sponsorData['nom'],
                $sponsorData['img'],
                $sponsorData['descrp'],
                $sponsorData['type']
            );

            return $sponsor;
        } catch (Exception $e) {
            // Handle exceptions (e.g., database errors)
            die('Error: ' . $e->getMessage());
        }
    }
    public function deleteSponsor($id): void
{

        $sql = "DELETE FROM sponsor WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'id' => $id
            ]);
            echo "sponsor deleted successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
}
public function updateSponsor($sponsorId, $newNom, $newDescription,$newtype, $newImg): void
{
    $sql = "UPDATE sponsor SET nom = :nom, type = :type, descrp = :descrp, img = :img WHERE id = :id";
    $db = config::getConnexion(); // Assurez-vous que cette méthode est correctement définie pour obtenir la connexion à votre base de données
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'nom' => $newNom,
            'descrp' => $newDescription,
            'type'=>$newtype,
            'img' => $newImg,
            'id' => $sponsorId
        ]);
        echo "Sponsor updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
    header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
}

public function updateSponsorFo($sponsorId, $newNom, $newDescription,$newtype, $newImg): void
{
    $sql = "UPDATE sponsor SET nom = :nom, type = :type, descrp = :descrp, img = :img WHERE id = :id";
    $db = config::getConnexion(); // Assurez-vous que cette méthode est correctement définie pour obtenir la connexion à votre base de données
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'nom' => $newNom,
            'descrp' => $newDescription,
            'type'=>$newtype,
            'img' => $newImg,
            'id' => $sponsorId
        ]);
        echo "Sponsor updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
    header("Location: http://localhost/projet_git/groupeUn/view/blog.php");
  exit();
}
}

?>

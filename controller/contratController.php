<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\contrat.php'; // Include the contrat entity
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

class contratController
{
    public function addContrat(Contrat $contrat): void
    {
        $sql = "INSERT INTO contrat ( date_debut, date_fin,montant, desc_contrat, id_sponsor) 
                VALUES (:date_debut, :date_fin,:montant,  :desc_contrat, :id_sponsor)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'montant' => $contrat->getmontant(),
                'date_debut' => $contrat->getdate_debut(),
                'date_fin' => $contrat->getdate_fin(),
                'desc_contrat' => $contrat->getdesc_contrat(),
                'id_sponsor'=>$contrat->getid_sponsor()
            ]);
            echo "Contrat added successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    // Other methods...

    public function listContrats()
    {
        $sql = "SELECT * FROM contrat";
        $db = config::getConnexion();
        try {
            $stmt = $db->query($sql);
           // $stmt->execute(['id' => $id_sponsor]);

            $contrats = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Create a new Contrat object for each row of data retrieved from the database
                $contrat = new Contrat(
                    $row['id_contrat'],
                    
                    $row['date_debut'],
                    $row['date_fin'],
                    $row['montant'],
                    $row['desc_contrat'],
                    $row['id_sponsor']

                );
                // Add the Contrat object to the array
                $contrats[] = $contrat;
            }
            return $contrats;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Other methods...

    public function getContratById($id)
    {
        $sql = "SELECT * FROM contrat WHERE id_contrat = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            $contratData = $query->fetch(PDO::FETCH_ASSOC);

            if (!$contratData) {
                return null;
            }

            $contrat = new Contrat(
                $contratData['id_contrat'],
                $contratData['montant'],
                $contratData['date_debut'],
                $contratData['date_fin'],
                $contratData['desc_contrat'],
                $contratData['idSponsor']
            );

            return $contrat;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    public function deleteContrat($id_contrat): void
    {
    
            $sql = "DELETE FROM contrat WHERE id_contrat = :id_contrat";
            $db = config::getConnexion();
            try {
                $query = $db->prepare($sql);
                $query->execute([
                    'id_contrat' => $id_contrat
                ]);
                echo "contrat deleted successfully!";
            } catch (Exception $e) {
                echo 'Error: ' . $e->getMessage();
            }
    }

public function updatecontr(int $contratId, string $newDescContrat,float $newMontant,string $newDateDebut, string $newDateFin ): void
{
    $sql = "UPDATE contrat SET date_debut = :date_debut, date_fin = :date_fin, montant = :montant, desc_contrat = :desc_contrat WHERE id_contrat = :id_contrat";
    $db = config::getConnexion(); // Assurez-vous que cette méthode est correctement définie pour obtenir la connexion à votre base de données
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'date_debut' => $newDateDebut,
            'date_fin' => $newDateFin,
            'montant' => $newMontant,
            'desc_contrat' => $newDescContrat,
            'id_contrat' => $contratId
        ]);
        echo "Contrat updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
}
?>

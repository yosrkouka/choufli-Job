<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/evenement.php';
class evenementC 
{
    public function listerevenement()
    {      
        $sql="SELECT * FROM evenement";
        $db = config::getConnexion();
        try{
            $liste=$db->query($sql);
            return $liste;
            
        } catch(Exception $e){
            die('error:'.$e->getMessage());
        }
    }

function ajouterevenement($evenement)
{
    $sql = "INSERT INTO evenement(id,nom,pays,nbrs,description) 
            VALUES (:id, :nom, :pays, :nbrs, :description)";
    $db = config::getConnexion();

    $query = $db->prepare($sql);
    $success = $query->execute([
        'id' => $evenement->getid(),
        'nom' => $evenement->getnom(),
        'pays' => $evenement->getpays(),
        'nbrs' => $evenement->getnbrs(),
        'description' => $evenement->getdes()
    ]);

    if ($success) {
        echo "<script>alert('event added successfully');</script>";
    } else {
        echo 'Error: Unable to add employee';
    }
}


function supprimerevent($id)
  {
 
  $sql = "DELETE FROM evenement WHERE id= :id";
  $db = config::getConnexion();
  $req = $db->prepare($sql);
  $req->bindValue(':id', $id);
  try {
      $req->execute();
      echo "Supprimees avec succees ! ";

  } 
  catch (Exception $e) {
      die('Erreur: ' . $e->getMessage());
  }
 }


 /*function rechercheemploye($search_value)
        {
			
            $sql="SELECT * FROM employe where  id like '$search_value%'";
                
            $db = config::getConnexion();      
            $query=$db->prepare($sql);
            $query->execute();

            $type=  $query->fetchAll(PDO::FETCH_ASSOC);
            return $type;
        }*/

 function modifierevenement($id,$first1,$first2,$first3,$first4)
        {
           try
           {
               $db = config::getConnexion();
                       $query = $db->prepare(
                           'UPDATE evenement SET 
                               nom = :first1,
                               pays = :first2,
                               nbrs = :first3,
                               description = :first4
                               
                               
                               
                               
                               
                           WHERE id = :id'
                       );
                       $query->execute([
                           'first1' => $first1,
                           'id' => $id,
                           'first2' => $first2,
                           'first3' => $first3,
                           'first4' => $first4
                       ]);
                       echo $query->rowCount() . " records UPDATED successfully <br>";
           } 
           catch (PDOException $e)
            {
               $e->getMessage();
           }
        }

        public function getAgeStatistics()
        {
            $sql = "SELECT nbrs FROM evenement";
            $db = config::getConnexion();
            $stmt = $db->query($sql);
            $nbrs = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
            $nbrRanges = [
                '0-100' => 0,
                '101-300' => 0,
                '301-500' => 0,
            ];
    
            foreach ($nbrs as $nbr) {
                if ($nbr >= 0 && $nbr <= 100) {
                    $nbrRanges['0-100']++;
                } elseif ($nbr >= 101 && $nbr <= 300) {
                    $nbrRanges['101-300']++;
                } elseif ($nbr >= 301 && $nbr <= 500) {
                    $nbrRanges['301-500']++;
                }
            }
    
            return $nbrRanges;
        }

        public function listerrevenement($page = 1, $perPage = 10)
{      
    $offset = ($page - 1) * $perPage;
    $sql = "SELECT * FROM evenement LIMIT :perPage OFFSET :offset";
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->bindParam(':perPage', $perPage, PDO::PARAM_INT);
        $query->bindParam(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        $liste = $query->fetchAll();
        return $liste;
    } catch(Exception $e) {
        die('error:'.$e->getMessage());
    }
}


}
?>

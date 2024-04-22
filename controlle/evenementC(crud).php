<?php
require_once 'C:/xampp/htdocs/PROJET/config.php';
require_once 'C:/xampp/htdocs/PROJET/model/evenement.php';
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




}
?>

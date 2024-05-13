<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\contratController.php'; // Changer le chemin selon votre structure de fichier
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';

if (isset($_GET['id_contrat']) && isset($_GET['desc_contrat'])&& isset($_GET['montant'])&& isset($_GET['date_debut'])&& isset($_GET['date_fin'])) {
  // Récupérer l'ID du contrat à partir de l'URL
  $contratid = $_GET['id_contrat'];
  $description = $_GET['desc_contrat'];
  $date_debut= $_GET['date_debut'];
  $date_fin= $_GET['date_fin'];
  $montant= $_GET['montant'];
  

  // Mettre à jour le contrat dans la base de données
  $contratController = new contratController(); // Assurez-vous que contratController est correctement défini
  $contratController->updatecontr($contratid, $description,$montant,$date_debut,$date_fin);
  header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
  exit();
} else {
  // Gérer le cas où aucun ID de contrat n'est fourni dans l'URL
  echo "Aucun ID de contrat n'a été fourni dans l'URL.";
}
?>

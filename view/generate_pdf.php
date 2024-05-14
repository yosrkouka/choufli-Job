
<?php

require_once('tcpdf/tcpdf.php'); // Include TCPDF library
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/evenement.php';

// Inclure la classe VoyageC depuis le contrôleur
include_once "C:/xampp/htdocs/projet_git/groupeUn/controller/evenementC(crud).php";

ob_end_clean();

// Afficher la liste des voyages en utilisant la méthode listeVoyages() de VoyageC
$voyageController = new evenementC();
$list = $voyageController->listerevenement();
// Create PDF instance
$pdf = new TCPDF();

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Voyage Table PDF');
$pdf->SetSubject('Voyage Table');
$pdf->SetKeywords('Voyage, Table, PDF');

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Table content
$html = '
<h2>liste des evenement</h2>
<br>
<div style="max-height: 500px; overflow-y: auto;">
    <table border="1" align="center" width="70%">
        <tr>
        <th scope="col">id</th>
        <th scope="col">Nom</th>
        <th scope="col">Pays</th>
        <th scope="col">date</th>
        <th scope="col">nbr_perso</th>
        
        <th scope="col">description</th>


        </tr>';

foreach($list as $voyage) { 
    // Assuming $voyage contains the data for each row
    $html .= '<tr>';
    $html .= '<td>'.$voyage['id'].'</td>';
    $html .= '<td>'.$voyage['nom'].'</td>';
    $html .= '<td>'.$voyage['pays'].'</td>';
    $html .= '<td>'.$voyage['date'].'</td>';
    $html .= '<td>'.$voyage['nbrs'].'</td>';
    $html .= '<td>'.$voyage['description'].'</td>';
    
 // You need to calculate average note here

    $html .= '</tr>';
}

$html .= '</table></div>';

// Output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF
$pdf->Output('example.pdf', 'D');

// Redirect back to listevoyages.php
header('Location: listevoyages.php');
exit;
?>
<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\sponsorController.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\sponsor.php';

$sponsor = new sponsorController();
$list = $sponsor->listsponsor();

if (isset($_POST["type"]) && $_POST["type"] === "pdf") {
    require 'vendor/autoload.php';
    require 'vendor/tecnickcom/tcpdf/tcpdf.php';
    error_reporting(0);
    ob_start();

    // Create new PDF instance
    $pdf = new TCPDF();

    // Set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetTitle('Sponsor Table PDF');
    $pdf->SetSubject('Sponsor Table');

    // Add a page
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('dejavusans', '', 12);

    // Output the HTML content with custom design
    $html = '<h1 style="text-align: center; color: #333;">Sponsor Table</h1>';
    $html .= '<table border="1" cellpadding="5" style="width: 100%; border-collapse: collapse;">';
    $html .= '<thead><tr style="background-color: #f2f2f2; font-weight: bold; text-align: center;"><th>ID</th><th>Nom</th><th>Image</th><th>Description</th><th>Type</th></tr></thead>';
    $html .= '<tbody>';

    foreach ($list as $sponsor) {
        $html .= '<tr>';
        $html .= '<td style="text-align: center;">' . $sponsor->getId() . '</td>';
        $html .= '<td style="padding: 10px;">' . $sponsor->getNom() . '</td>';
        // Add image using correct relative path
        $html .= '<td style="text-align: center;">' . $sponsor->getimg() . '</td>';
        $html .= '<td>' . $sponsor->getDescrp() . '</td>';       
        $html .= '<td style="text-align: center;">' . $sponsor->getType() . '</td>';       
        $html .= '</tr>';
    }
    
    $html .= '</tbody></table>';

    $pdf->writeHTML($html, true, false, true, false, '');

    // Output the PDF for download
    ob_end_clean(); // Clean the buffer
    $pdf->Output('sponsor_table.pdf', 'D'); // Send the PDF
    exit;
}
?>

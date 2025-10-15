<?php
ob_clean();
ob_start();

require './vendor/autoload.php';
require './vendor/setasign/fpdf/fpdf.php';
require './vendor/endroid/qr-code/src/QrCode.php';
require './vendor/endroid/qr-code/src/Writer/PngWriter.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

if (!isset($_GET['prenom'], $_GET['nom'], $_GET['email'])) {
     echo "Aucune donnée reçue. Veuillez soumettre le formulaire d'abord.";
     exit;
}

$prenom       = $_GET['prenom'];
$nom          = $_GET['nom'];
$email        = $_GET['email'];
$telephone    = $_GET['telephone'] ?? '';
$organisation = $_GET['organisation'] ?? 'N/A';
$date         = date('d/m/Y');

// === Génération du QR Code ===
$qrData = "Participant : $prenom $nom\nEmail : $email\nOrganisation : $organisation";
$qrCode = new QrCode($qrData);
$qrCode->setSize(120);
$writer = new PngWriter();
$qrResult = $writer->write($qrCode);
$qrPath = __DIR__ . '/qrcodes/invite_' . uniqid() . '.png';
if (!is_dir(__DIR__ . '/qrcodes')) mkdir(__DIR__ . '/qrcodes');
$qrResult->saveToFile($qrPath);

// === Création du PDF ===
$pdf = new FPDF('L', 'mm', 'A5');
$pdf->AddPage();

// === Fond blanc + bordure verte ===
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, 210, 148, 'F');
$pdf->SetDrawColor(0, 153, 0);
$pdf->SetLineWidth(2);
$pdf->Rect(5, 5, 200, 138);

// === En-tête ===
$pdf->SetTextColor(0, 153, 0);
$pdf->SetFont('Arial', 'B', 24);
$pdf->Ln(15);
$pdf->Cell(0, 10, mb_convert_encoding("INVITATION OFFICIELLE", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(0, 8, mb_convert_encoding("CÉRÉMONIE DE CLÔTURE DU PROGRAMME 2FEP", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Ln(10);

// === Informations participant ===
$pdf->SetFont('Arial', '', 13);
$pdf->SetTextColor(40, 40, 40);
$pdf->Cell(0, 8, mb_convert_encoding("$prenom $nom", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Cell(0, 8, mb_convert_encoding("Organisation : $organisation", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Cell(0, 8, mb_convert_encoding("Email : $email", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Ln(8);

// === Détails de l'évènement ===
$pdf->SetFont('Arial', 'I', 12);
$pdf->SetTextColor(60, 60, 60);
$pdf->Cell(0, 8, mb_convert_encoding("Samedi 25 Octobre 2025 — 9H00", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Cell(0, 8, mb_convert_encoding("Hôtel de Ville de Thiès (Mairie)", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Ln(10);

// === Parrainage ===
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 153, 0);
$pdf->Cell(0, 8, mb_convert_encoding("Sous le parrainage de :", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 8, mb_convert_encoding("M. Mamadou Diop — Directeur du Centre de Documentation Nuro Té Wouté", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Ln(10);


// Sortie du PDF
ob_end_clean();
$pdf->Output('D', 'Invitation_2FEP_' . $prenom . '.pdf');

// Supprime le QR après génération
if (file_exists($qrPath)) unlink($qrPath);


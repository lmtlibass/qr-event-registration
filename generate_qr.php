<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

require './vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\JpgWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Color\Color;

// 🔗 URL de la page de validation
$url = "http://localhost:8889/src/index.php";

// ===== CONFIGURATION QR CODE =====
$size = 300; // taille en pixels
$foregroundColor = new Color(27, 174, 112); // #1BAE70
$backgroundColor = new Color(255, 255, 255); // blanc
$format = 'png'; // 'png' ou 'jpg'

// ===== Création du QR code =====
$qr = QrCode::create($url)
     ->setEncoding(new Encoding('UTF-8'))
     ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
     ->setSize($size)
     ->setForegroundColor($foregroundColor)
     ->setBackgroundColor($backgroundColor);

// ===== Choix du Writer =====
if ($format === 'png') {
     $writer = new PngWriter();
     $filePath = __DIR__ . '/qrcode.png';
} else {
     $writer = new JpgWriter();
     $filePath = __DIR__ . '/qrcode.jpg';
}

// ===== Génération et sauvegarde =====
$result = $writer->write($qr);
$result->saveToFile($filePath);

// ===== Affichage =====
echo "<h2>QR Code généré !</h2>";
echo "<img src='" . basename($filePath) . "' alt='QR Code'><br>";
echo "<p>Scannez pour accéder à la page de validation.</p>";
echo "<p>Format : " . strtoupper($format) . "</p>";

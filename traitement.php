<?php
require './vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$file = __DIR__ . '/participants.xlsx';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $prenom        = trim($_POST['prenom']);
     $nom           = trim($_POST['nom']);
     $email         = trim($_POST['email']);
     $telephone     = trim($_POST['telephone']);
     $organisation  = trim($_POST['organisation']);
     $date          = date('Y-m-d H:i:s');
     
     
     if ($prenom && $nom && $email && $telephone) {
          if (file_exists($file)) {
               $spreadsheet = IOFactory::load($file);
               $sheet = $spreadsheet->getActiveSheet();
               $nextRow = $sheet->getHighestRow() + 1;
          } else {
               $spreadsheet = new Spreadsheet();
               $sheet = $spreadsheet->getActiveSheet();
               $sheet->fromArray(['Prénom', 'Nom', 'Email', 'Téléphone', 'Organisation', 'Date Validation'], null, 'A1');
               $nextRow = 2;
          }
          
          $sheet->fromArray([$prenom, $nom, $email, $telephone, $organisation, $date], null, "A$nextRow");
          $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
          $writer->save($file);

          $params = http_build_query([
               'prenom' => $prenom,
               'nom' => $nom,
               'email' => $email,
               'telephone' => $telephone,
               'organisation' => $organisation
          ]);


          header('Location: success.php?' . $params);
          exit;
     } else {
          var_dump($prenom, $nom, $email, $telephone);
          die();
          $message = "<div class='error'><i class='fas fa-exclamation-circle'></i> Veuillez remplir tous les champs requis.</div>";
     }
}
exit;
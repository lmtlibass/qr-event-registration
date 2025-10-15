<?php
require './vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$file = __DIR__ . '/participants.xlsx';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $prenom = trim($_POST['prenom']);
     $nom = trim($_POST['nom']);
     $email = trim($_POST['email']);
     $telephone = trim($_POST['telephone']);
     $organisation = trim($_POST['organisation']);
     $date = date('Y-m-d H:i:s');

     // Vérifie les champs requis
     if ($prenom && $nom && $email && $telephone) {

          // Charge ou crée le fichier Excel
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

          // Ajoute la ligne
          $sheet->fromArray(
               [$prenom, $nom, $email, $telephone, $organisation, $date],
               null,
               "A$nextRow"
          );

          // Sauvegarde le fichier
          $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
          $writer->save($file);

          $message = "<div style='color:yellow;'><strong> Merci $prenom, votre présence a été enregistrée avec succès !</strong></div>";
          echo "<script>showToast('Votre présence a été confirmée !', 'success');</script>";
     } else {
          $message = "<div style='color:red;'>⚠️ Veuillez remplir tous les champs requis.</div>";
     }
     $url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
     $qr_api = "https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=" . urlencode($url);
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Validation de présence - Évènement Santé</title>

     <!-- Font Awesome -->
     <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     <!-- Particles.js -->
     <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

     <!-- Google Font -->
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

     <style>
          /* ===== RESET ===== */
          * {
               box-sizing: border-box;
               margin: 0;
               padding: 0;
          }

          body {
               font-family: 'Poppins', sans-serif;
               height: 100vh;
               /* overflow: hidden; */
               display: flex;
               justify-content: center;
               align-items: center;
               background: linear-gradient(120deg, #0cbaba, #380036);
               color: #333;
          }

          /* ===== Particles Background ===== */
          #particles-js {
               position: fixed;
               top: 0;
               left: 0;
               width: 100%;
               height: 100%;
               z-index: 0;
          }

          /* ===== Container ===== */
          .container {
               position: relative;
               z-index: 1;
               width: 90%;
               max-width: 450px;
               background: rgba(255, 255, 255, 0.15);
               backdrop-filter: blur(20px);
               border-radius: 30px;
               padding: 45px 40px;
               box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
               text-align: center;
               animation: fadeIn 1.2s ease;
          }

          @keyframes fadeIn {
               from {
                    opacity: 0;
                    transform: translateY(20px);
               }

               to {
                    opacity: 1;
                    transform: translateY(0);
               }
          }

          /* ===== Title ===== */
          h1 {
               color: #00c896;
               font-size: 18px;
               font-weight: 700;
               margin-bottom: 10px;
          }

          p.subtitle {
               color: #f2f2f2;
               font-size: 10px;
               margin-bottom: 15px;
          }

          /* ===== Inputs ===== */
          form {
               display: flex;
               flex-direction: column;
               gap: 18px;
          }

          .input-group {
               position: relative;
          }

          .input-group i {
               position: absolute;
               left: 15px;
               top: 50%;
               transform: translateY(-50%);
               color: #00c896;
               font-size: 16px;
          }

          input {
               width: 100%;
               padding: 14px 15px 14px 45px;
               border-radius: 12px;
               border: 1px solid rgba(255, 255, 255, 0.4);
               background: rgba(255, 255, 255, 0.2);
               color: #fff;
               font-size: 15px;
               transition: all 0.3s;
          }

          input::placeholder {
               color: #eee;
          }

          input:focus {
               border-color: #00c896;
               outline: none;
               box-shadow: 0 0 10px rgba(0, 200, 150, 0.4);
               background: rgba(255, 255, 255, 0.3);
          }

          /* ===== Button ===== */
          button {
               background: linear-gradient(135deg, #00c896, #00aaff);
               color: #fff;
               border: none;
               border-radius: 15px;
               padding: 14px;
               font-size: 16px;
               font-weight: 600;
               cursor: pointer;
               transition: all 0.3s ease;
               display: flex;
               align-items: center;
               justify-content: center;
               gap: 10px;
               box-shadow: 0 5px 15px rgba(0, 200, 150, 0.4);
          }

          button:hover {
               transform: translateY(-2px);
               box-shadow: 0 8px 20px rgba(0, 200, 150, 0.6);
          }

          /* ===== Messages ===== */
          .success,
          .error {
               border-radius: 12px;
               padding: 12px;
               font-weight: 600;
               margin-bottom: 20px;
               display: flex;
               align-items: center;
               justify-content: center;
               gap: 10px;
          }

          .success {
               background: rgba(0, 200, 150, 0.2);
               color: #00e6a8;
               border: 1px solid #00c896;
          }

          .error {
               background: rgba(255, 60, 60, 0.2);
               color: #ff6b6b;
               border: 1px solid #ff4b4b;
          }

          /* ===== Responsive ===== */
          @media(max-width: 480px) {
               .container {
                    padding: 35px 25px;
               }

               h1 {
                    font-size: 24px;
               }
          }

          .relative-flex {
               display: flex;
               align-items: center;
               justify-content: space-between;
               margin-bottom: 15px;
          }

          .toast {
               position: fixed;
               top: 20px;
               right: 20px;
               min-width: 250px;
               max-width: 350px;
               padding: 15px 20px;
               border-radius: 12px;
               color: #fff;
               font-weight: 600;
               display: flex;
               align-items: center;
               gap: 10px;
               box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
               opacity: 0;
               transform: translateX(100%);
               pointer-events: none;
               transition: transform 0.5s ease, opacity 0.5s ease;
               z-index: 9999;
          }

          .toast.show {
               opacity: 1;
               transform: translateX(0);
               pointer-events: auto;
          }

          .toast.success {
               background-color: #1BAE70;
          }

          .toast.error {
               background-color: #d93025;
          }

          .toast i {
               font-size: 18px;
          }
     </style>
</head>

<body>
     <div id="particles-js"></div>

     <div class="container">

          <h1>Validation de présence</h1>
          <p class="subtitle">
               Merci de bien vouloir remplir le formulaire ci-dessous pour confirmer votre présence à notre évènement santé.
          </p>
          <img src="https://www.saloumpharma.com/wp-content/uploads/2022/12/cropped-saloumpharma_logo-removebg-preview-150x90.png" alt="Logo Saloum Pharma" style="height: 50px; margin-bottom: 15px;">

          <?= $message ?>

          <form method="POST" action="index.php">
               <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="prenom" placeholder="Prénom" required>
               </div>
               <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nom" placeholder="Nom" required>
               </div>
               <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" required>
               </div>
               <div class="input-group">
                    <i class="fas fa-phone"></i>
                    <input type="tel" name="telephone" placeholder="Téléphone" required>
               </div>
               <div class="input-group">
                    <i class="fas fa-building"></i>
                    <input type="text" name="organisation" placeholder="Organisation (facultatif)">
               </div>
               <button type="submit">
                    <i class="fas fa-check-circle"></i> Valider ma présence
               </button>
          </form>

          
     </div>

     <!-- ===== Particles.js Config ===== -->
     <script>
          particlesJS('particles-js', {
               particles: {
                    number: {
                         value: 60,
                         density: {
                              enable: true,
                              value_area: 800
                         }
                    },
                    color: {
                         value: ["#00c896", "#00aaff", "#ffffff"]
                    },
                    shape: {
                         type: "circle"
                    },
                    opacity: {
                         value: 0.6,
                         random: true
                    },
                    size: {
                         value: 4,
                         random: true
                    },
                    line_linked: {
                         enable: true,
                         distance: 150,
                         color: "#00c896",
                         opacity: 0.3,
                         width: 1
                    },
                    move: {
                         enable: true,
                         speed: 2,
                         direction: "none",
                         out_mode: "out"
                    }
               },
               interactivity: {
                    detect_on: "canvas",
                    events: {
                         onhover: {
                              enable: true,
                              mode: "grab"
                         },
                         onclick: {
                              enable: true,
                              mode: "push"
                         }
                    },
                    modes: {
                         grab: {
                              distance: 140,
                              line_linked: {
                                   opacity: 0.7
                              }
                         }
                    }
               },
               retina_detect: true
          });
     </script>
     <script>
          function showToast(message, type = 'success') {
               const toast = document.getElementById('toast');
               const icon = toast.querySelector('i');
               const msg = document.getElementById('toast-msg');

               msg.textContent = message;
               toast.className = 'toast show ' + type;

               // Choix de l’icône
               if (type === 'success') icon.className = 'fas fa-check-circle';
               else icon.className = 'fas fa-exclamation-circle';

               // Masquer après 3 secondes
               setTimeout(() => {
                    toast.classList.remove('show');
               }, 3000);
          }

     </script>


     <div id="toast" class="toast"><i class="fas fa-check-circle"></i><span id="toast-msg"></span></div>

</body>

</html>
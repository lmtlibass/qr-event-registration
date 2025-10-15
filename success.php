<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Présence confirmée - 2FEP</title>

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

     <style>
          body,
          html {
               margin: 0;
               padding: 0;
               height: 100%;
               font-family: 'Poppins', sans-serif;
               background: #0d0d20;
               color: #fff;
               overflow: hidden;
          }

          #particles-js {
               position: fixed;
               top: 0;
               left: 0;
               width: 100%;
               height: 100%;
               z-index: 0;
          }

          .container {
               position: relative;
               z-index: 1;
               display: flex;
               flex-direction: column;
               align-items: center;
               justify-content: center;
               height: 100vh;
               text-align: center;
               padding: 20px;
          }

          .card {
               background: rgba(10, 10, 30, 0.85);
               backdrop-filter: blur(20px);
               padding: 40px 30px;
               border-radius: 25px;
               box-shadow: 0 0 30px rgba(0, 255, 178, 0.5);
               max-width: 450px;
               animation: fadeIn 1.2s ease;
          }

          .card i {
               font-size: 60px;
               color: #00ffb2;
               margin-bottom: 20px;
               animation: bounce 1.5s infinite;
          }

          .card h1 {
               font-size: 28px;
               margin-bottom: 15px;
               color: #00ffb2;
          }

          .card p {
               font-size: 16px;
               margin-bottom: 25px;
               line-height: 1.5;
          }

          .button {
               background: linear-gradient(135deg, #00ffb2, #00aaff);
               color: #000;
               font-weight: 600;
               width: 200px;
               padding: 14px 40px;
               border-radius: 15px;
               border: none;
               cursor: pointer;
               font-size: 12px;
               text-decoration: none;
               transition: all 0.3s ease;
               display: inline-flex;
               align-items: center;
               gap: 10px;
          }
          
          .button:hover {
               transform: translateY(-3px);
               box-shadow: 0 12px 35px rgba(0, 255, 178, 0.6);
          }

          @keyframes bounce {

               0%,
               100% {
                    transform: translateY(0);
               }

               50% {
                    transform: translateY(-15px);
               }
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
     </style>
</head>

<body>
     <div id="particles-js"></div>
     <?php
     if (isset($_GET['prenom'], $_GET['nom'], $_GET['email'])) {
          $prenom = htmlspecialchars($_GET['prenom']);
          $nom = htmlspecialchars($_GET['nom']);
          $email = htmlspecialchars($_GET['email']);
          $telephone = isset($_GET['telephone']) ? htmlspecialchars($_GET['telephone']) : 'N/A';
          $organisation = isset($_GET['organisation']) ? htmlspecialchars($_GET['organisation']) : 'N/A';
     }
     ?>
     <div class="container">
          <div class="card">
               <i class="fas fa-check-circle"></i>
               <h1>Votre présence est confirmée !</h1>
               <p>Merci d’avoir confirmé votre participation à la <strong>cérémonie de clôture 2FEP</strong>. Nous avons hâte de vous accueillir et de célébrer ensemble la nouvelle génération de leaders africains !</p>
               <a href="generate_invitation.php?prenom=<?= urlencode($prenom) ?>&nom=<?= urlencode($nom) ?>&email=<?= urlencode($email) ?>&telephone=<?= urlencode($telephone) ?>&organisation=<?= urlencode($organisation) ?>" class="button"><i class="fas fa-download"></i> Télécharger mon invitation</a>          
          </div>
     </div>

     <script>
          particlesJS('particles-js', {
               particles: {
                    number: {
                         value: 80,
                         density: {
                              enable: true,
                              value_area: 800
                         }
                    },
                    color: {
                         value: ["#00ffb2", "#00aaff", "#ffffff"]
                    },
                    shape: {
                         type: "circle"
                    },
                    opacity: {
                         value: 0.7,
                         random: true
                    },
                    size: {
                         value: 3,
                         random: true
                    },
                    line_linked: {
                         enable: true,
                         distance: 130,
                         color: "#00ffb2",
                         opacity: 0.2,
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
</body>

</html>
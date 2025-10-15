<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Cérémonie de Clôture 2FEP - Inscription</title>

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
     <link rel="stylesheet" href="./styles.css">
</head>

<body>
     <div id="particles-js"></div>

     <div class="main-container">
          <div class="left-panel">
               <h1><i class="fas fa-star"></i> Invitation officielle 2FEP</h1>
               <p>Le parcours des Futurs Entrepreneurs Panafricains (2FEP) arrive à son apogée. Venez célébrer la nouvelle génération de leaders !</p>
               <ul>
                    <li><i class="fas fa-comments"></i> PANEL : "Jeunesse Africaine : Du diplôme aux compétences"</li>
                    <li><i class="fas fa-gavel"></i> THÈME CONCOURS : "L'école n'est pas une fabrique d'argent"</li>
                    <li><i class="fas fa-calendar-alt"></i> Date : Samedi 25 OCTOBRE 2025</li>
                    <li><i class="fas fa-clock"></i> Heure : 9H (Mise en place)</li>
                    <li><i class="fas fa-map-marker-alt"></i> Lieu : Hôtel de Ville de Thiès (Mairie)</li>
                    <li><i class="fas fa-user-tie"></i> Parrain : M. MAMADOU DIOP</li>
               </ul>
               <p>Votre présence est essentielle pour soutenir ces bâtisseurs du futur !</p>

               <p><strong>Remplissez le formulaire à droite pour confirmer votre présence.</strong></p>
               <p>Pour toute question, contactez-nous au <a href="tel:+221773995447" style="color:#00ffb2;">+221 77 399 54 47</a> ou <a href="mailto:acdaf05@gmail.com" style="color:#00ffb2;">acdaf05@gmail.com</a>.</p>
          </div>

          <div class="right-panel">
               <h2><i class="fas fa-check-circle"></i> Confirmer ma présence</h2>
               <form method="POST" action="./traitement.php">
                    <div class="input-group"><i class="fas fa-user"></i><input type="text" name="prenom" placeholder="Prénom" required></div>
                    <div class="input-group"><i class="fas fa-user"></i><input type="text" name="nom" placeholder="Nom" required></div>
                    <div class="input-group"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="Email" required></div>
                    <div class="input-group"><i class="fas fa-phone"></i><input type="tel" name="telephone" placeholder="Téléphone" required></div>
                    <div class="input-group"><i class="fas fa-building"></i><input type="text" name="organisation" placeholder="Organisation / établissement... (facultatif)"></div>
                    <button type="submit"><i class="fas fa-paper-plane"></i> Valider ma présence</button>
               </form>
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
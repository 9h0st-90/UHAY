<?php
// Connexion à la BDD
$conn = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

if (!isset($_GET['id'])) {
  die("Aucune urgence sélectionnée.");
}
$id_urgence = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT u.ID_URGENCE, c.NOM_CENTRE, c.ADRSS_CENTRE, c.TEL_CENTRE
        FROM urgence u
        JOIN centre_hospitaliere c ON u.ID_CENTRE = c.ID_CENTRE
        WHERE u.ID_URGENCE = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id_urgence]);
$urgence = $stmt->fetch();

if (!$urgence) {
  die("Urgence non trouvée.");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Test d'éligibilité à l'urgence | DAMU1</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Montserrat', sans-serif;
      background: #f3f3f3;
      padding: 15px;
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .container {
      width: 100%;
      max-width: 540px;
      margin: auto;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
      padding: 20px;
      text-align: center;
      flex: 1;
    }

    .back-link {
      margin-bottom: 1rem;
      text-align: left;
    }

    .back-link a {
      text-decoration: none;
      color: #cc0000;
      font-weight: 600;
      font-size: 0.9rem;
    }

    h1 {
      color: #d90429;
      font-size: 1.3rem;
      margin-bottom: 20px;
      line-height: 1.3;
    }

    .question {
      font-size: 1rem;
      margin-bottom: 1.5rem;
      opacity: 0;
      transform: translateY(15px);
      animation: fadeInUp 0.4s forwards;
      line-height: 1.4;
      padding: 0 10px;
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 0.8rem 1.4rem;
      border-radius: 30px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: transform 0.2s;
      font-size: 0.95rem;
      min-width: 100px;
    }

    .btn:hover {
      transform: scale(1.05);
    }

    .btn-oui {
      background: #d90429;
      color: white;
    }

    .btn-non {
      background: #eee;
      color: #333;
    }

    .result {
      display: none;
    }

    .hospital-box {
      background: #fafafa;
      border-left: 6px solid #d90429;
      padding: 0.8rem;
      margin-top: 1rem;
      border-radius: 10px;
      text-align: left;
      font-size: 0.9rem;
      line-height: 1.4;
    }

    .message-motivation {
      margin-top: 1.2rem;
      background: #f8f8f8;
      padding: 0.8rem;
      border-radius: 10px;
      font-style: italic;
      color: #555;
      font-size: 0.9rem;
      line-height: 1.4;
    }

    .actions button {
      display: block;
      margin: 12px auto;
      width: 90%;
      max-width: 300px;
    }

    h2 {
      font-size: 1.2rem;
      margin-bottom: 1rem;
      line-height: 1.3;
    }

    /* Styles pour le modal responsive */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      padding: 15px;
    }

    .modal-content {
      background-color: white;
      margin: 10% auto;
      padding: 25px 20px;
      border-radius: 15px;
      width: 100%;
      max-width: 400px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      animation: modalFadeIn 0.3s;
      position: relative;
    }

    @keyframes modalFadeIn {
      from {opacity: 0; transform: translateY(-50px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .modal-close {
      color: #aaa;
      position: absolute;
      right: 15px;
      top: 10px;
      font-size: 24px;
      font-weight: bold;
      cursor: pointer;
    }

    .modal-close:hover {
      color: #d90429;
    }

    .modal-icon {
      font-size: 40px;
      color: #2e7d32;
      margin-bottom: 15px;
    }

    .modal-btn {
      background: #d90429;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 30px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      transition: transform 0.2s;
      width: 90%;
      max-width: 200px;
    }

    .modal-btn:hover {
      transform: scale(1.05);
    }

    /* Media Queries pour le responsive */
    @media (max-width: 480px) {
      body {
        padding: 10px;
      }

      .container {
        padding: 15px;
        border-radius: 15px;
      }

      h1 {
        font-size: 1.2rem;
        margin-bottom: 15px;
      }

      .question {
        font-size: 0.95rem;
        margin-bottom: 1.2rem;
      }

      .btn {
        padding: 0.7rem 1.2rem;
        font-size: 0.9rem;
        min-width: 90px;
      }

      .buttons {
        gap: 10px;
      }

      .hospital-box, .message-motivation {
        font-size: 0.85rem;
        padding: 0.7rem;
      }

      .modal-content {
        margin: 20% auto;
        padding: 20px 15px;
      }

      .modal-icon {
        font-size: 35px;
      }
    }

    @media (max-width: 360px) {
      .buttons {
        flex-direction: column;
        align-items: center;
      }

      .btn {
        width: 100%;
        max-width: 200px;
      }

      h1 {
        font-size: 1.1rem;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="back-link">
      <a href="urgence.php?id=<?= $id_urgence ?>">← Retour a l'urgence</a>
    </div>

    <h1><i class="fas fa-heartbeat"></i> Test d'éligibilité à l'urgence</h1>

    <div id="quiz">
      <div class="question" id="questionText"></div>
      <div class="buttons">
        <button class="btn btn-oui" onclick="repondre('oui')">Oui</button>
        <button class="btn btn-non" onclick="repondre('non')">Non</button>
      </div>
    </div>

    <div id="resultat" class="result"></div>
  </div>

  <!-- Modal de confirmation -->
  <div id="confirmationModal" class="modal">
    <div class="modal-content">
      <span class="modal-close" onclick="fermerModal()">&times;</span>
      <div class="modal-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <h2>Merci d'avoir validé votre engagement !</h2>
      <p>Présentez-vous le plus rapidement possible au centre. Une vie est en jeu.</p>
      <button class="modal-btn" onclick="fermerModal()">Compris</button>
    </div>
  </div>

  <script>
    const questions = [{
        texte: "Avez-vous déjà donné du sang dans les 3 derniers mois ?",
        attendue: "non"
      },
      {
        texte: "Votre âge est-il entre 18 et 70ans ?",
        attendue: "oui"
      },
      {
        texte: "Pesez-vous plus de 50 kg ?",
        attendue: "oui"
      },
      {
        texte: "Avez-vous eu une maladie infectieuse récemment ?",
        attendue: "non"
      },
      {
        texte: "Avez-vous deja était transfusées ?",
        attendue: "non"
      }
    ];

    let index = 0;
    let ineligible = false;

    const questionText = document.getElementById("questionText");
    const quiz = document.getElementById("quiz");
    const resultat = document.getElementById("resultat");
    const modal = document.getElementById("confirmationModal");

    function afficherQuestion() {
      questionText.style.opacity = 0;
      questionText.style.animation = "none";
      setTimeout(() => {
        questionText.innerText = questions[index].texte;
        questionText.classList.remove("fadeOut");
        questionText.style.animation = "fadeInUp 0.4s forwards";
      }, 100);
    }

    function repondre(rep) {
      const question = questions[index];
      if (question.attendue && rep.toLowerCase() !== question.attendue) {
        ineligible = true;
      }
      index++;
      if (index < questions.length) {
        afficherQuestion();
      } else {
        afficherResultat();
      }
    }

    function afficherResultat() {
      quiz.style.display = "none";
      resultat.style.display = "block";

      if (ineligible) {
        resultat.innerHTML = `
          <h2 style="color:#d90429;"><i class="fas fa-times-circle"></i> Inéligible au don</h2>
          <p>Vous ne remplissez pas les critères pour cette urgence.</p>
          <button class="btn btn-non" onclick="window.location.href='urgence.php?id=<?= $id_urgence ?>'">Retour à l'urgence</button>
        `;
      } else {
        resultat.innerHTML = `
          <h2 style="color:#2e7d32;"><i class="fas fa-check-circle"></i> Éligible au don !</h2>
          <p>Merci pour votre engagement, votre geste peut sauver des vies.</p>
          <div class="hospital-box">
            <strong><i class="fas fa-hospital"></i> Hôpital :</strong> <?= htmlspecialchars($urgence['NOM_CENTRE']) ?><br>
            <strong><i class="fas fa-map-marker-alt"></i> Adresse :</strong> <?= htmlspecialchars($urgence['ADRSS_CENTRE']) ?><br>
            <strong><i class="fas fa-phone"></i> Téléphone :</strong> <?= htmlspecialchars($urgence['TEL_CENTRE']) ?>
          </div>
          <div class="message-motivation">
            "Un seul don peut sauver plusieurs vies. Merci d'être là pour ceux qui en ont besoin."
          </div>
          <div class="actions">
            <button class="btn btn-oui" onclick="validerEngagement()">Valider mon engagement</button>
            <button class="btn btn-non" onclick="window.location.href='urgence.php?id=<?= $id_urgence ?>'">Retour à l'urgence</button>
          </div>
        `;
      }
    }

    function validerEngagement() {
      fetch("valider_engagement.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: "id_urgence=<?= $id_urgence ?>"
        })
        .then(response => response.text())
        .then(msg => {
          ouvrirModal();
        })
        .catch(error => {
          alert("Une erreur est survenue. Veuillez réessayer.");
        });
    }

    function ouvrirModal() {
      modal.style.display = "block";
    }

    function fermerModal() {
      modal.style.display = "none";
      window.location.href = 'urgence.php?id=<?= $id_urgence ?>';
    }

    window.onclick = function(event) {
      if (event.target == modal) {
        fermerModal();
      }
    }

    afficherQuestion();
  </script>
</body>
</html>
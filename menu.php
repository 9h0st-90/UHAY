<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
:root {
    --primary-red: #FF3B30;
    --primary-red-dark: #CC0000;
}

body {
    margin: 0;
    font-family: 'Montserrat', sans-serif;
}

nav {
    position: fixed;
    top: 0;
    width: 100%;
    padding: 20px 0;
    background-color: rgba(167, 162, 162, 0);
    transition: all 0.4s ease;
    z-index: 1000;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-logo img {
    width: 200px;
    height: 50px;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 30px;
}

.nav-menu a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    position: relative;
    padding-bottom: 5px;
}

.nav-menu a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    background: var(--primary-red);
    bottom: 0;
    left: 0;
    transition: width 0.3s ease;
}

.nav-menu a:hover::after {
    width: 100%;
}

.nav-login {
    background-color: var(--primary-red);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 500;
}

.user-dropdown {
    position: relative;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: var(--primary-red);
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.user-avatar:hover {
    background-color: var(--primary-red-dark);
    transform: scale(1.1);
}

.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: white;
    min-width: 160px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    z-index: 1;
    overflow: hidden;
}

.dropdown-content a {
    color: #333;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    transition: background 0.3s;
}

.dropdown-content a:hover {
    background-color: #f5f5f5;
}

/* BURGER MENU */
.burger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    gap: 5px;
}

.burger div {
    width: 25px;
    height: 3px;
    background-color: black;
    transition: all 0.3s;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .nav-menu {
        position: fixed;
        top: 70px;
        right: -100%;
        background-color: rgba(126, 122, 122, 0.7);
        height: calc(100vh - 70px);
        width: 250px;
        flex-direction: column;
        padding-top: 30px;
        gap: 20px;
        transition: right 0.3s ease;
        z-index: 999;
    }

    .nav-menu.active {
        right: 0;
    }

    .burger {
        display: flex;
    }
}

/* BURGER ANIMATION */
.burger.toggle div:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
}

.burger.toggle div:nth-child(2) {
    opacity: 0;
}

.burger.toggle div:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
}

nav.scrolled {
    background-color: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

nav.scrolled .nav-menu a {
    color: #333;
}


</style>
</head>
<body>
<nav id="mainNav">
    <div class="nav-container">
        <a href="index.php" class="nav-logo"><img src="logo1.PNG" alt="Logo"></a>

        <div class="nav-menu">
            <a href="index.php">Accueil</a>
            <a href="devenirD.php">Devenir Donneurs</a>
            <a href="centre.php">Centres de Don</a>

            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <div class="user-dropdown">
                    <button class="user-avatar">
                        <?= strtoupper(substr($_SESSION['user_prenom'], 0, 1)) . strtoupper(substr($_SESSION['user_nom'], 0, 1)) ?>
                    </button>
                    <div class="dropdown-content">
                        <a href="profil.php"><i class="fas fa-user"></i> Mon profil</a>
                        <a href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-login">Connexion</a>
            <?php endif; ?>
        </div>

        <div class="burger">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
</nav>
<!-- Notification sonore -->
<audio id="notificationSound" preload="auto" style="display: none;">
    <source src="dashboard\assets\sounds/notif.mp3" type="audio/mpeg">
</audio>

<script>
// Vérifier les nouvelles notifications toutes les 30 secondes
setInterval(function() {
    checkNewNotifications();
}, 30000);

function checkNewNotifications() {
    fetch('check_notifications.php')
        .then(response => response.json())
        .then(data => {
            if (data.hasNewNotifications) {
                playNotificationSound();
                console.log('Nouvelle notification détectée !');
            }
        })
        .catch(error => console.error('Erreur:', error));
}

function playNotificationSound() {
    const sound = document.getElementById('notificationSound');
    if (sound) {
        sound.currentTime = 0;
        sound.play().catch(e => console.log('Audio play failed:', e));
    }
}

// Démarrer au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    checkNewNotifications();
});
</script>
<script>
// SCROLL
window.addEventListener('scroll', function () {
    const nav = document.getElementById('mainNav');
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});

// BURGER MENU
const burger = document.querySelector('.burger');
const navMenu = document.querySelector('.nav-menu');

burger.addEventListener('click', () => {
    navMenu.classList.toggle('active');
    burger.classList.toggle('toggle');
});

// DROPDOWN UTILISATEUR
const userDropdown = document.querySelector('.user-dropdown');
if (userDropdown) {
    const dropdownContent = userDropdown.querySelector('.dropdown-content');
    userDropdown.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdownContent.style.display = dropdownContent.style.display === 'block' ? 'none' : 'block';
    });
}

// CLIC EN DEHORS
document.addEventListener('click', function() {
    document.querySelectorAll('.dropdown-content').forEach(dc => dc.style.display = 'none');
});
</script>
</body>
</html>

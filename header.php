<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Forum Maisonneuve' ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="conteneur header-contenu">
            <a href="index.php" class="logo">Forum<span>Maisonneuve</span></a>

            <button class="hamburger" id="hamburger" aria-label="Menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="navigation" id="nav">
                <a href="index.php">Accueil</a>
                <?php if (isset($_SESSION['id'])): ?>
                    <a href="article-create.php">Nouvel article</a>
                    <span class="nav-utilisateur">Bonjour, <?= htmlspecialchars($_SESSION['nom']) ?></span>
                    <a href="logout.php" class="bouton-nav">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php">Connexion</a>
                    <a href="user-create.php" class="bouton-nav">Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="conteneur contenu-principal">

    <script>
        const hamburger = document.getElementById('hamburger');
        const nav = document.getElementById('nav');

        hamburger.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('nav-ouverte');
            hamburger.classList.toggle('hamburger-actif', isOpen);
            hamburger.setAttribute('aria-expanded', isOpen);
        });

        // Fermer le menu si on clique ailleurs
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !nav.contains(e.target)) {
                nav.classList.remove('nav-ouverte');
                hamburger.classList.remove('hamburger-actif');
                hamburger.setAttribute('aria-expanded', false);
            }
        });
    </script>
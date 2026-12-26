
<header class="site-header">

    <a href="index.php" class="logo">
        <?= htmlspecialchars(NOM_SITE, ENT_QUOTES, 'UTF-8') ?><span>.</span>
    </a>

    <nav class="main-nav">

        <a href="index.php">Accueil</a>
        <a href="parcours.php">Parcours</a>
        <a href="projets.php">Projets</a>
        <a href="contact.php">Contact</a>

    </nav>

    <a href="<?= htmlspecialchars(LIEN_GITHUB, ENT_QUOTES, 'UTF-8') ?>"
       class="github-link"
       target="_blank"
       rel="noopener noreferrer">

        GitHub ↗

    </a>

</header>

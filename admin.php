
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'includes/protection.php';
require_once 'config/connexion.php';

// Nombre total de projets
$stmtProjets = $pdo->query("SELECT COUNT(*) FROM projets");
$totalProjets = $stmtProjets->fetchColumn();

// Nombre total de messages
$stmtMessages = $pdo->query("SELECT COUNT(*) FROM messages");
$totalMessages = $stmtMessages->fetchColumn();

require_once 'includes/header.php';
?>

<main class="admin-page">

    <section class="page-intro">
        <p class="eyebrow">ESPACE PRIVÉ</p>

        <h1>Tableau de <span>bord.</span></h1>

        <p>
            Bienvenue,
            <?= htmlspecialchars($_SESSION['admin_username']) ?>.
            Gérez votre portfolio depuis cet espace.
        </p>
    </section>

    <section class="admin-stats">

        <div class="admin-card">
            <p class="eyebrow">PROJETS</p>
            <h2><?= $totalProjets ?></h2>
            <p>Projets enregistrés</p>
        </div>

        <div class="admin-card">
            <p class="eyebrow">MESSAGES</p>
            <h2><?= $totalMessages ?></h2>
            <p>Messages reçus</p>
        </div>

    </section>

    <section class="admin-actions">

        <h2>Gestion du portfolio</h2>

        <div class="admin-links">

            <a href="gestion_projets.php" class="admin-link">
                <span>01 /</span>
                Gérer les projets ↗
            </a>

            <a href="gestion_messages.php" class="admin-link">
                <span>02 /</span>
                Consulter les messages ↗
            </a>

        </div>

    </section>

    <div class="admin-logout">
        <a href="logout.php">Se déconnecter ↗</a>
    </div>

</main>

<?php require_once 'includes/footer.php'; ?>

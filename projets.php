
<?php

require_once 'config/connexion.php';
require_once 'functions/portfolio.php';

$pageTitle = 'Mes projets';

// Vérifier le filtre sélectionné
$type = $_GET['type'] ?? null;

if ($type !== 'classe' && $type !== 'individuel') {
    $type = null;
}

// Récupérer les projets depuis la base de données
$projets = getProjets($pdo, $type);

require_once 'includes/header.php';

?>

<main class="projects-page">

    <!-- INTRODUCTION -->

    <section class="page-intro">

        <p class="eyebrow">MES RÉALISATIONS · MON SAVOIR-FAIRE</p>

        <h1>
            Mes <span>projets.</span>
        </h1>

        <p>
            Découvrez les projets que j'ai réalisés durant
            mon parcours informatique, ainsi que mes
            réalisations personnelles.
        </p>

    </section>


    <!-- FILTRES -->

    <section class="projects-section">

        <div class="projects-filters">

            <a
                href="projets.php"
                class="<?= $type === null ? 'active' : '' ?>"
            >
                Tous les projets
            </a>

            <a
                href="projets.php?type=classe"
                class="<?= $type === 'classe' ? 'active' : '' ?>"
            >
                Projets académiques
            </a>

            <a
                href="projets.php?type=individuel"
                class="<?= $type === 'individuel' ? 'active' : '' ?>"
            >
                Projets individuels
            </a>

        </div>


        <!-- AFFICHAGE DES PROJETS -->

        <div class="projects-grid">

            <?php if (!empty($projets)): ?>

                <?php foreach ($projets as $projet): ?>

                    <article class="project-card">

                        <div class="project-card-top">

                            <span class="project-category">
                                <?= $projet['type'] === 'classe'
                                    ? 'Projet académique'
                                    : 'Projet individuel' ?>
                            </span>

                            <?php if (!empty($projet['date_realisation'])): ?>
                                <span class="project-date">
                                    <?= date(
                                        'Y',
                                        strtotime($projet['date_realisation'])
                                    ) ?>
                                </span>
                            <?php endif; ?>

                        </div>

                        <h3>
                            <?= htmlspecialchars($projet['titre']) ?>
                        </h3>

                        <p class="project-description">
                            <?= nl2br(htmlspecialchars($projet['description'])) ?>
                        </p>

                        <?php if (!empty($projet['technologies'])): ?>

                            <p class="project-technologies">
                                <?= htmlspecialchars($projet['technologies']) ?>
                            </p>

                        <?php endif; ?>

                        <?php if (!empty($projet['lien_github'])): ?>

                            <a
                                href="<?= htmlspecialchars($projet['lien_github']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-link"
                            >
                                Voir sur GitHub ↗
                            </a>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty-message">
                    Aucun projet n'est disponible pour le moment.
                    Les réalisations seront ajoutées prochainement.
                </p>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php require_once 'includes/footer.php'; ?>

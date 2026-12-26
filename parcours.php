
<?php

require_once 'config/connexion.php';
require_once 'functions/portfolio.php';

$pageTitle = 'Mon parcours';

// Récupération des données depuis MySQL
$parcours = getParcours($pdo);
$stages = getStages($pdo);
$certifications = getCertifications($pdo);

require_once 'includes/header.php';

?>

<main class="parcours-page">

    <!-- INTRODUCTION -->

    <section class="page-intro">

        <p class="eyebrow">MON HISTOIRE · MON ÉVOLUTION</p>

        <h1>
            Mon <span>parcours.</span>
        </h1>

        <p>
            Chaque expérience est une occasion d'apprendre,
            de progresser et de construire mon avenir
            dans le domaine de l'informatique.
        </p>

    </section>


    <!-- FORMATION -->

    <section class="parcours-section">

        <div class="section-label">
            <span>01</span>
            <span>FORMATION ACADÉMIQUE</span>
        </div>

        <h2>Mon <span>éducation.</span></h2>

        <div class="timeline">

            <?php if (!empty($parcours)): ?>

                <?php foreach ($parcours as $formation): ?>

                    <article class="timeline-item">

                        <span class="timeline-date">
                            <?= htmlspecialchars($formation['annee_debut']) ?>
                            —
                            <?= !empty($formation['annee_fin'])
                                ? htmlspecialchars($formation['annee_fin'])
                                : 'En cours' ?>
                        </span>

                        <div class="timeline-content">

                            <h3>
                                <?= htmlspecialchars($formation['formation']) ?>
                            </h3>

                            <p class="institution">
                                <?= htmlspecialchars($formation['etablissement']) ?>
                            </p>

                            <?php if (!empty($formation['description'])): ?>

                                <p class="item-description">
                                    <?= nl2br(htmlspecialchars($formation['description'])) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty-message">
                    Les informations sur ma formation seront bientôt disponibles.
                </p>

            <?php endif; ?>

        </div>

    </section>


    <!-- STAGES -->

    <section class="parcours-section alternate-section">

        <div class="section-label">
            <span>02</span>
            <span>EXPÉRIENCES PROFESSIONNELLES</span>
        </div>

        <h2>Mes <span>stages.</span></h2>

        <div class="experience-grid">

            <?php if (!empty($stages)): ?>

                <?php foreach ($stages as $stage): ?>

                    <article class="experience-card">

                        <p class="experience-date">
                            <?= date('d/m/Y', strtotime($stage['date_debut'])) ?>
                            —
                            <?= !empty($stage['date_fin'])
                                ? date('d/m/Y', strtotime($stage['date_fin']))
                                : 'En cours' ?>
                        </p>

                        <h3>
                            <?= htmlspecialchars($stage['sujet']) ?>
                        </h3>

                        <p class="institution">
                            <?= htmlspecialchars($stage['entreprise']) ?>
                        </p>

                        <?php if (!empty($stage['description'])): ?>

                            <p class="item-description">
                                <?= nl2br(htmlspecialchars($stage['description'])) ?>
                            </p>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty-message">
                    Mes expériences professionnelles seront présentées ici.
                </p>

            <?php endif; ?>

        </div>

    </section>


    <!-- CERTIFICATIONS -->

    <section class="parcours-section">

        <div class="section-label">
            <span>03</span>
            <span>CERTIFICATIONS ET FORMATIONS</span>
        </div>

        <h2>Mes <span>certifications.</span></h2>

        <div class="certifications-grid">

            <?php if (!empty($certifications)): ?>

                <?php foreach ($certifications as $certification): ?>

                    <article class="certification-card">

                        <span class="certificate-icon">✳</span>

                        <p class="experience-date">
                            <?= date('Y', strtotime($certification['date_obtention'])) ?>
                        </p>

                        <h3>
                            <?= htmlspecialchars($certification['titre']) ?>
                        </h3>

                        <p class="institution">
                            <?= htmlspecialchars($certification['organisme']) ?>
                        </p>

                        <?php if (!empty($certification['lien'])): ?>

                            <a
                                href="<?= htmlspecialchars($certification['lien']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-link"
                            >
                                Voir la certification ↗
                            </a>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty-message">
                    Mes certifications seront ajoutées prochainement.
                </p>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php require_once 'includes/footer.php'; ?>

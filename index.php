
<?php

require_once 'config/connexion.php';

$pageTitle = 'Accueil';

// Récupération des trois derniers projets
$sql = "SELECT * FROM projets
        ORDER BY date_realisation DESC
        LIMIT 3";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$projets = $stmt->fetchAll();

require_once 'includes/header.php';

?>

<main>

    <!-- SECTION HERO -->

    <section class="hero">

        <div class="hero-content">

            <p class="eyebrow">
                PORTFOLIO PERSONNEL · 2026 / 2027
            </p>

            <h1>
                Bonjour,<br>
                je suis <span><?= htmlspecialchars(NOM_ETUDIANTE) ?>.</span>
            </h1>

            <p class="hero-description">
                Étudiante en deuxième année de préparation
                en informatique, passionnée par le monde
                du numérique, la programmation et la création
                de projets innovants.
            </p>

            <div class="hero-buttons">

                <a href="projets.php" class="btn-primary">
                    Découvrir mes projets ↗
                </a>

                <a href="contact.php" class="btn-secondary">
                    Me contacter
                </a>

            </div>

            <div class="hero-note">
                <span class="note-line"></span>
                <p>Curiosité · Créativité · Technologie</p>
            </div>

        </div>

        <div class="hero-visual">

            <div class="portrait-frame">

                <img
                    src="images/profile3.jpeg"
                    alt="Portrait de <?= htmlspecialchars(NOM_ETUDIANTE) ?>"
                >

                <span class="portrait-caption">
                    A LITTLE INTRODUCTION
                </span>

            </div>

            <div class="floating-note">
                <span>✳</span>
                <p>Learning.<br>Creating.<br>Growing.</p>
            </div>

        </div>

    </section>


    <!-- SECTION PRESENTATION -->

    <section class="about-preview">

        <div class="section-label">
            <span>01</span>
            <span>À PROPOS DE MOI</span>
        </div>

        <div class="about-content">

            <h2>
                Entre logique,<br>
                créativité et <span>technologie.</span>
            </h2>

            <div class="about-text">

                <p>
                    Mon parcours en informatique me permet
                    de développer progressivement mes compétences
                    techniques et ma capacité à transformer
                    des idées en réalisations concrètes.
                </p>

                <p>
                    J'aime apprendre, relever de nouveaux défis
                    et explorer les différentes possibilités
                    offertes par le développement informatique.
                </p>

                <a href="parcours.php" class="text-link">
                    Découvrir mon parcours ↗
                </a>

            </div>

        </div>

    </section>


    <!-- SECTION PROJETS -->

    <section class="featured-projects">

        <div class="section-label">
            <span>02</span>
            <span>QUELQUES RÉALISATIONS</span>
        </div>

        <div class="projects-heading">

            <h2>
                Une sélection de<br>
                mes <span>projets.</span>
            </h2>

            <a href="projets.php" class="text-link">
                Tous les projets ↗
            </a>

        </div>


        <div class="projects-grid">

            <?php if (count($projets) > 0): ?>

                <?php foreach ($projets as $projet): ?>

                    <article class="project-card">

                        <p class="project-type">
                            <?= htmlspecialchars($projet['type']) ?>
                        </p>

                        <h3>
                            <?= htmlspecialchars($projet['titre']) ?>
                        </h3>

                        <p class="project-description">
                            <?= htmlspecialchars($projet['description']) ?>
                        </p>

                        <p class="project-technologies">
                            <?= htmlspecialchars($projet['technologies']) ?>
                        </p>

                        <a
                            href="<?= !empty($projet['lien_github'])
                                ? htmlspecialchars($projet['lien_github'])
                                : 'projets.php' ?>"
                            <?= !empty($projet['lien_github'])
                                ? 'target="_blank" rel="noopener noreferrer"'
                                : '' ?>
                            class="project-link"
                        >
                            Découvrir le projet ↗
                        </a>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-projects">
                    <p>Mes projets arrivent bientôt.</p>
                    <span>Cette section sera mise à jour au fil de mes réalisations.</span>
                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- SECTION CONTACT -->

    <section class="home-contact">

        <p class="eyebrow">UNE IDÉE, UN PROJET ?</p>

        <h2>
            Faisons quelque chose<br>
            de <span>remarquable.</span>
        </h2>

        <a href="contact.php" class="btn-primary">
            Entrer en contact ↗
        </a>

    </section>

</main>

<?php require_once 'includes/footer.php'; ?>

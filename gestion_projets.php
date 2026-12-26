
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'includes/protection.php';
require_once 'config/connexion.php';

// ==========================================
// INITIALISATION
// ==========================================

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$erreur = '';
$succes = '';

$modeModification = false;
$projetAModifier = null;

$formData = [
    'id' => 0,
    'titre' => '',
    'description' => '',
    'technologies' => '',
    'type' => '',
    'date_realisation' => '',
    'lien_github' => ''
];

// ==========================================
// SUPPRESSION D'UN PROJET
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($csrfToken, $token)) {

        $erreur = "Opération refusée. Veuillez réessayer.";

    } else {

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id && $id > 0) {

            $stmt = $pdo->prepare(
                "DELETE FROM projets WHERE id = :id"
            );

            $stmt->execute(['id' => $id]);

            if ($stmt->rowCount() > 0) {
                header('Location: gestion_projets.php?supprime=ok');
                exit();
            } else {
                $erreur = "Le projet demandé est introuvable.";
            }

        } else {

            $erreur = "Identifiant du projet invalide.";
        }
    }
}

// ==========================================
// RÉCUPÉRATION DU PROJET À MODIFIER
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['modifier'])) {

    $id = filter_input(INPUT_GET, 'modifier', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {

        $stmt = $pdo->prepare(
            "SELECT * FROM projets WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        $projetAModifier = $stmt->fetch();

        if ($projetAModifier) {

            $modeModification = true;
            $formData = $projetAModifier;

        } else {

            $erreur = "Le projet demandé est introuvable.";
        }

    } else {

        $erreur = "Identifiant du projet invalide.";
    }
}

// ==========================================
// TRAITEMENT DU FORMULAIRE
// ==========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    (isset($_POST['ajouter']) || isset($_POST['modifier']))
) {

    $modeModification = isset($_POST['modifier']);

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    // Récupération des données saisies
    $formData = [
        'id' => $modeModification && $id ? $id : 0,
        'titre' => trim($_POST['titre'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'technologies' => trim($_POST['technologies'] ?? ''),
        'type' => $_POST['type'] ?? '',
        'date_realisation' => $_POST['date_realisation'] ?? '',
        'lien_github' => trim($_POST['lien_github'] ?? '')
    ];

    // Vérification du jeton CSRF
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($csrfToken, $token)) {

        $erreur = "Opération refusée. Veuillez actualiser la page et réessayer.";

    } else {

        $titre = $formData['titre'];
        $description = $formData['description'];
        $technologies = $formData['technologies'];
        $type = $formData['type'];
        $date = $formData['date_realisation'];
        $lien = $formData['lien_github'];

        // ==========================================
        // VALIDATION DES CHAMPS OBLIGATOIRES
        // ==========================================

        if (
            ($modeModification && (!$id || $id <= 0)) ||
            empty($titre) ||
            empty($description) ||
            empty($technologies) ||
            !in_array($type, ['classe', 'individuel'], true) ||
            empty($date)
        ) {

            $erreur = "Veuillez remplir correctement tous les champs obligatoires.";

        } else {

            // ==========================================
            // VALIDATION DE LA DATE
            // ==========================================

            $dateValide = false;

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {

                $dateParts = explode('-', $date);

                $dateValide = checkdate(
                    (int) $dateParts[1],
                    (int) $dateParts[2],
                    (int) $dateParts[0]
                );
            }

            if (!$dateValide) {

                $erreur = "Veuillez saisir une date de réalisation valide.";

            } else {

                // ==========================================
                // VALIDATION DU LIEN GITHUB
                // ==========================================

                $lienValide = true;

                if (!empty($lien)) {

                    $lienValide = filter_var(
                        $lien,
                        FILTER_VALIDATE_URL
                    ) !== false;

                    if ($lienValide) {

                        $scheme = strtolower(
                            parse_url($lien, PHP_URL_SCHEME) ?? ''
                        );

                        $lienValide = in_array(
                            $scheme,
                            ['http', 'https'],
                            true
                        );
                    }
                }

                if (!$lienValide) {

                    $erreur = "Veuillez saisir une adresse URL valide commençant par http:// ou https://.";

                } else {

                    // ==========================================
                    // MODIFICATION D'UN PROJET
                    // ==========================================

                    if ($modeModification) {

                        // Vérifier que le projet existe
                        $verification = $pdo->prepare(
                            "SELECT id FROM projets WHERE id = :id"
                        );

                        $verification->execute(['id' => $id]);

                        if (!$verification->fetch()) {

                            $erreur = "Le projet à modifier est introuvable.";

                        } else {

                            $sql = "UPDATE projets
                                    SET titre = :titre,
                                        description = :description,
                                        technologies = :technologies,
                                        type = :type,
                                        date_realisation = :date,
                                        lien_github = :lien
                                    WHERE id = :id";

                            $stmt = $pdo->prepare($sql);

                            $stmt->execute([
                                'titre' => $titre,
                                'description' => $description,
                                'technologies' => $technologies,
                                'type' => $type,
                                'date' => $date,
                                'lien' => $lien,
                                'id' => $id
                            ]);

                            header('Location: gestion_projets.php?modifie=ok');
                            exit();
                        }

                    // ==========================================
                    // AJOUT D'UN PROJET
                    // ==========================================

                    } else {

                        $sql = "INSERT INTO projets
                                (titre, description, technologies, type, date_realisation, lien_github)
                                VALUES
                                (:titre, :description, :technologies, :type, :date, :lien)";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            'titre' => $titre,
                            'description' => $description,
                            'technologies' => $technologies,
                            'type' => $type,
                            'date' => $date,
                            'lien' => $lien
                        ]);

                        header('Location: gestion_projets.php?ajout=ok');
                        exit();
                    }
                }
            }
        }
    }
}

// ==========================================
// MESSAGES DE CONFIRMATION
// ==========================================

if (isset($_GET['ajout']) && $_GET['ajout'] === 'ok') {
    $succes = "Le projet a été ajouté avec succès.";
}

if (isset($_GET['modifie']) && $_GET['modifie'] === 'ok') {
    $succes = "Le projet a été modifié avec succès.";
}

if (isset($_GET['supprime']) && $_GET['supprime'] === 'ok') {
    $succes = "Le projet a été supprimé avec succès.";
}

// ==========================================
// LISTE DES TECHNOLOGIES DISPONIBLES
// ==========================================

$categoriesTechnologies = [
    'Langages' => [
        'HTML', 'CSS', 'JavaScript', 'TypeScript', 'PHP',
        'Python', 'Java', 'C', 'C++', 'C#', 'SQL', 'Ruby',
        'Kotlin', 'Swift', 'Dart', 'Go', 'Rust'
    ],

    'Front-end' => [
        'React', 'Angular', 'Vue.js', 'Next.js', 'Bootstrap',
        'Tailwind CSS', 'Sass', 'jQuery', 'Three.js'
    ],

    'Back-end' => [
        'Node.js', 'Express.js', 'Laravel', 'Symfony',
        'Django', 'Flask', 'Spring Boot', 'ASP.NET'
    ],

    'Bases de données' => [
        'MySQL', 'Oracle', 'PostgreSQL', 'SQLite',
        'MongoDB', 'Firebase', 'MariaDB'
    ],

    'Outils et environnements' => [
        'Git', 'GitHub', 'Visual Studio Code', 'Figma',
        'Docker', 'XAMPP', 'Qt Creator', 'IntelliJ IDEA',
        'Eclipse', 'Postman', 'Linux'
    ],

    'Autres technologies' => [
        'REST API', 'JSON', 'XML', 'WordPress',
        'UML', 'AJAX', 'WebGL'
    ]
];

// ==========================================
// RÉCUPÉRATION DE TOUS LES PROJETS
// ==========================================

$stmt = $pdo->query(
    "SELECT * FROM projets ORDER BY date_realisation DESC"
);

$projets = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<main class="admin-page">

    <section class="page-intro">
        <p class="eyebrow">ESPACE ADMINISTRATEUR</p>
        <h1>Gestion des <span>projets.</span></h1>
        <p>Ajoutez, modifiez et consultez les projets de votre portfolio.</p>
    </section>

    <!-- FORMULAIRE -->

    <section class="admin-actions admin-form-section">

        <h2>
            <?= $modeModification ? 'Modifier un projet' : 'Ajouter un projet' ?>
        </h2>

        <?php if (!empty($erreur)): ?>
            <p class="form-errors">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($succes)): ?>
            <p class="form-success">
                <?= htmlspecialchars($succes) ?>
            </p>
        <?php endif; ?>

        <form action="gestion_projets.php" method="POST" class="contact-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken) ?>"
            >

            <?php if ($modeModification): ?>
                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) ($formData['id'] ?? 0) ?>"
                >
            <?php endif; ?>

            <div class="form-group">
                <label for="titre">Titre du projet *</label>

                <input
                    type="text"
                    id="titre"
                    name="titre"
                    value="<?= htmlspecialchars($formData['titre'] ?? '') ?>"
                    placeholder="Ex. : Musée virtuel des sons disparus"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Description *</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Présentez brièvement votre projet..."
                    required
                ><?= htmlspecialchars($formData['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="technologie-select">Technologies utilisées *</label>

                <select id="technologie-select">
                    <option value="">Choisir une technologie</option>

                    <?php foreach ($categoriesTechnologies as $categorie => $technologiesCategorie): ?>
                        <optgroup label="<?= htmlspecialchars($categorie) ?>">

                            <?php foreach ($technologiesCategorie as $technologie): ?>
                                <option value="<?= htmlspecialchars($technologie) ?>">
                                    <?= htmlspecialchars($technologie) ?>
                                </option>
                            <?php endforeach; ?>

                        </optgroup>
                    <?php endforeach; ?>

                </select>

                <div
                    id="technologies-selectionnees"
                    class="technology-tags"
                ></div>

                <input
                    type="hidden"
                    name="technologies"
                    id="technologies"
                    value="<?= htmlspecialchars($formData['technologies'] ?? '') ?>"
                >

                <p class="technology-help">
                    Sélectionnez les technologies une par une. Cliquez sur × pour en retirer une.
                </p>
            </div>

            <div class="form-group">
                <label for="type">Type de projet *</label>

                <select id="type" name="type" required>
                    <option value="">Choisir un type</option>

                    <option
                        value="classe"
                        <?= ($formData['type'] ?? '') === 'classe' ? 'selected' : '' ?>
                    >
                        Projet de classe
                    </option>

                    <option
                        value="individuel"
                        <?= ($formData['type'] ?? '') === 'individuel' ? 'selected' : '' ?>
                    >
                        Projet individuel
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="date_realisation">Date de réalisation *</label>

                <input
                    type="date"
                    id="date_realisation"
                    name="date_realisation"
                    value="<?= htmlspecialchars($formData['date_realisation'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="lien_github">Lien GitHub (facultatif)</label>

                <input
                    type="url"
                    id="lien_github"
                    name="lien_github"
                    value="<?= htmlspecialchars($formData['lien_github'] ?? '') ?>"
                    placeholder="https://github.com/..."
                >
            </div>

            <button
                type="submit"
                name="<?= $modeModification ? 'modifier' : 'ajouter' ?>"
                class="contact-submit"
            >
                <?= $modeModification ? 'Enregistrer les modifications ↗' : 'Ajouter le projet ↗' ?>
            </button>

            <?php if ($modeModification): ?>
                <a href="gestion_projets.php" class="cancel-edit-link">
                    Annuler la modification
                </a>
            <?php endif; ?>

        </form>

    </section>

    <!-- LISTE DES PROJETS -->

    <section class="admin-actions admin-projects-section">

        <div class="admin-projects-heading">
            <div>
                <p class="eyebrow">VOTRE COLLECTION</p>
                <h2>Projets enregistrés</h2>
            </div>

            <span class="project-count">
                <?= count($projets) ?> projet(s)
            </span>
        </div>

        <?php if (count($projets) > 0): ?>

            <div class="admin-projects-grid">

                <?php foreach ($projets as $projet): ?>

                    <article class="admin-project-card">

                        <div class="admin-project-top">

                            <span class="admin-project-type">
                                <?= $projet['type'] === 'classe' ? 'Projet de classe' : 'Projet individuel' ?>
                            </span>

                            <span class="admin-project-date">
                                <?= htmlspecialchars($projet['date_realisation']) ?>
                            </span>

                        </div>

                        <h3>
                            <?= htmlspecialchars($projet['titre']) ?>
                        </h3>

                        <p class="admin-project-description">
                            <?= nl2br(htmlspecialchars($projet['description'])) ?>
                        </p>

                        <div class="admin-project-technologies">
                            <span>TECHNOLOGIES</span>
                            <p><?= htmlspecialchars($projet['technologies']) ?></p>
                        </div>

                        <?php if (!empty($projet['lien_github'])): ?>

                            <a
                                href="<?= htmlspecialchars($projet['lien_github']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="admin-github-link"
                            >
                                Voir le projet sur GitHub ↗
                            </a>

                        <?php endif; ?>

                        <div class="admin-project-buttons">

                            <a
                                href="gestion_projets.php?modifier=<?= (int) $projet['id'] ?>"
                                class="admin-edit-link"
                            >
                                <span>✎</span> Modifier
                            </a>

                            <form
                                method="POST"
                                action="gestion_projets.php"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $projet['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($csrfToken) ?>"
                                >

                                <button
                                    type="submit"
                                    name="supprimer"
                                    class="admin-delete-button"
                                >
                                    <span>×</span> Supprimer
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="empty-message">
                Aucun projet n'est enregistré pour le moment.
            </p>

        <?php endif; ?>

    </section>

    <div class="admin-logout">
        <a href="admin.php">← Retour au tableau de bord</a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('technologie-select');
    const input = document.getElementById('technologies');
    const container = document.getElementById('technologies-selectionnees');
    const form = document.querySelector('.contact-form');

    let technologies = input.value
        .split(',')
        .map(tech => tech.trim())
        .filter(tech => tech !== '');

    function actualiserTechnologies() {

        input.value = technologies.join(', ');
        container.innerHTML = '';

        technologies.forEach(function (tech) {

            const tag = document.createElement('span');
            tag.className = 'technology-tag';

            const nom = document.createElement('span');
            nom.textContent = tech;

            const supprimer = document.createElement('button');
            supprimer.type = 'button';
            supprimer.textContent = '×';
            supprimer.setAttribute('aria-label', 'Retirer ' + tech);

            supprimer.addEventListener('click', function () {

                technologies = technologies.filter(t => t !== tech);

                actualiserTechnologies();
            });

            tag.appendChild(nom);
            tag.appendChild(supprimer);

            container.appendChild(tag);
        });
    }

    select.addEventListener('change', function () {

        const valeur = select.value;

        if (valeur && !technologies.includes(valeur)) {
            technologies.push(valeur);
        }

        select.value = '';

        actualiserTechnologies();
    });

    // Vérification des technologies avant l'envoi
    form.addEventListener('submit', function (event) {

        actualiserTechnologies();

        if (technologies.length === 0) {

            event.preventDefault();

            alert('Veuillez sélectionner au moins une technologie.');
        }
    });

    actualiserTechnologies();

});
</script>

<?php require_once 'includes/footer.php'; ?>

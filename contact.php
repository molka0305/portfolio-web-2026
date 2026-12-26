
<?php

// ==========================================
// INITIALISATION
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/connexion.php';

$pageTitle = 'Contact';

$erreurs = [];
$succes = '';

$nom = '';
$email = '';
$sujet = '';
$message = '';

// ==========================================
// CRÉATION DU JETON CSRF
// ==========================================

if (empty($_SESSION['contact_csrf_token'])) {
    $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['contact_csrf_token'];

// ==========================================
// MESSAGE DE CONFIRMATION APRÈS REDIRECTION
// ==========================================

if (isset($_SESSION['contact_success'])) {
    $succes = $_SESSION['contact_success'];
    unset($_SESSION['contact_success']);
}

// ==========================================
// TRAITEMENT DU FORMULAIRE
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // ==========================================
    // VÉRIFICATION CSRF
    // ==========================================

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($csrfToken, $token)
    ) {

        $erreurs[] = "Votre session a expiré ou le formulaire est invalide. Veuillez réessayer.";

    } else {

        // ==========================================
        // VALIDATION DES CHAMPS
        // ==========================================

        if (empty($nom)) {
            $erreurs[] = "Veuillez saisir votre nom.";
        }

        if (empty($email)) {
            $erreurs[] = "Veuillez saisir votre adresse e-mail.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Veuillez saisir une adresse e-mail valide.";
        }

        if (empty($sujet)) {
            $erreurs[] = "Veuillez saisir un sujet.";
        }

        if (empty($message)) {
            $erreurs[] = "Veuillez saisir votre message.";
        }

        // ==========================================
        // ENREGISTREMENT DANS LA BASE DE DONNÉES
        // ==========================================

        if (empty($erreurs)) {

            $sql = "INSERT INTO messages (nom, email, sujet, message)
                    VALUES (:nom, :email, :sujet, :message)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'nom' => $nom,
                'email' => $email,
                'sujet' => $sujet,
                'message' => $message
            ]);

            // Enregistrer le message de confirmation en session
            $_SESSION['contact_success'] =
                "Votre message a été envoyé avec succès !";

            // Redirection pour éviter un double envoi
            header('Location: contact.php');
            exit();
        }
    }
}

require_once 'includes/header.php';

?>

<main class="contact-page">

    <!-- INTRODUCTION -->

    <section class="page-intro">

        <p class="eyebrow">RESTONS EN CONTACT</p>

        <h1>
            Parlons <span>ensemble.</span>
        </h1>

        <p>
            Une question, une proposition ou simplement envie
            d'échanger ? N'hésitez pas à m'envoyer un message.
        </p>

    </section>


    <!-- FORMULAIRE -->

    <section class="contact-section">

        <div class="contact-info">

            <p class="eyebrow">PRENONS CONTACT</p>

            <h2>
                Une idée en tête ?
            </h2>

            <p>
                Je serai ravie de découvrir votre message
                et de vous répondre.
            </p>

            <div class="contact-detail">
                <span>EMAIL</span>

                <a href="mailto:<?= htmlspecialchars(EMAIL_CONTACT, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(EMAIL_CONTACT, ENT_QUOTES, 'UTF-8') ?>
                </a>
            </div>

            <div class="contact-detail">
                <span>GITHUB</span>

                <a
                    href="<?= htmlspecialchars(LIEN_GITHUB, ENT_QUOTES, 'UTF-8') ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Découvrir mon GitHub ↗
                </a>
            </div>

        </div>


        <div class="contact-form-container">

            <?php if (!empty($succes)): ?>

                <p class="form-success">
                    <?= htmlspecialchars($succes, ENT_QUOTES, 'UTF-8') ?>
                </p>

            <?php endif; ?>


            <?php if (!empty($erreurs)): ?>

                <div class="form-errors">

                    <?php foreach ($erreurs as $erreur): ?>

                        <p>
                            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <form action="contact.php" method="POST">

                <!-- Jeton de sécurité CSRF -->

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="form-group">

                    <label for="nom">Votre nom</label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Votre nom complet"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="email">Votre adresse e-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="exemple@email.com"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="sujet">Sujet</label>

                    <input
                        type="text"
                        id="sujet"
                        name="sujet"
                        value="<?= htmlspecialchars($sujet, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Sujet de votre message"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="message">Votre message</label>

                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Écrivez votre message ici..."
                        required
                    ><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>

                </div>


                <button type="submit" class="contact-submit">
                    Envoyer mon message ↗
                </button>

            </form>

        </div>

    </section>

</main>

<?php require_once 'includes/footer.php'; ?>

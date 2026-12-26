
<?php

// Configuration et démarrage de la session
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);

session_start();

require_once 'config/connexion.php';

// Initialisation
$erreur = '';
$username = '';

// Création du jeton CSRF
if (empty($_SESSION['login_csrf_token'])) {
    $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';

    // Vérification CSRF
    if (
        !is_string($csrfToken) ||
        !hash_equals($_SESSION['login_csrf_token'], $csrfToken)
    ) {
        $erreur = "Votre session a expiré. Veuillez réessayer.";

    } else {

        // Recherche de l'administrateur
        $sql = "SELECT id, username, password FROM admin WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);

        $admin = $stmt->fetch();

        // Vérification du mot de passe
        if ($admin && password_verify($password, $admin['password'])) {

            // Renouvellement de l'identifiant de session
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            // Renouvellement du jeton CSRF
            $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));

            header('Location: admin.php');
            exit();

        } else {
            $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}

require_once 'includes/header.php';

?>

<main class="login-page">

    <section class="page-intro">
        <p class="eyebrow">ESPACE PRIVÉ</p>
        <h1>Connexion <span>administrateur.</span></h1>
        <p>Connectez-vous pour gérer votre portfolio.</p>
    </section>

    <section class="login-container">

        <?php if (!empty($erreur)): ?>
            <p class="form-errors">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['login_csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <button type="submit" class="contact-submit">
                Se connecter ↗
            </button>

        </form>

    </section>

</main>

<?php require_once 'includes/footer.php'; ?>

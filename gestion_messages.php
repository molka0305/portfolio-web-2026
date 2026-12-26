
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'includes/protection.php';
require_once 'config/connexion.php';

// Création du jeton de sécurité
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$succes = '';
$erreur = '';

// SUPPRESSION D'UN MESSAGE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $erreur = "Opération refusée. Veuillez réessayer.";
    } else {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare(
                "DELETE FROM messages WHERE id = :id"
            );
            $stmt->execute(['id' => $id]);

            header('Location: gestion_messages.php?supprime=ok');
            exit();
        } else {
            $erreur = "Identifiant du message invalide.";
        }
    }
}

// MESSAGE DE CONFIRMATION
if (isset($_GET['supprime']) && $_GET['supprime'] === 'ok') {
    $succes = "Le message a été supprimé avec succès.";
}

// RÉCUPÉRATION DES MESSAGES
$sql = "SELECT id, nom, email, sujet, message, date_envoi
        FROM messages
        ORDER BY date_envoi DESC";

$stmt = $pdo->query($sql);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<main class="admin-messages-page">

    <section class="admin-messages-intro">
        <p class="eyebrow">ESPACE ADMINISTRATEUR</p>

        <h1>Gestion des <span>messages.</span></h1>

        <p>
            Consultez les messages envoyés depuis le formulaire de contact.
        </p>

        <a href="admin.php" class="cancel-edit-link">
            ← Retour au tableau de bord
        </a>
    </section>

    <section class="admin-messages-section">

        <div class="admin-messages-heading">
            <div>
                <h2>Messages reçus</h2>
                <p>Liste des messages envoyés par les visiteurs.</p>
            </div>

            <span class="project-count">
                <?= count($messages) ?>
                message(s)
            </span>
        </div>

        <?php if (!empty($succes)): ?>
            <p class="admin-success-message">
                <?= htmlspecialchars($succes) ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($erreur)): ?>
            <p class="form-errors">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endif; ?>

        <?php if (empty($messages)): ?>

            <div class="admin-empty-messages">
                <p>Aucun message reçu pour le moment.</p>
            </div>

        <?php else: ?>

            <div class="admin-messages-list">

                <?php foreach ($messages as $message): ?>

                    <article class="admin-message-card">

                        <div class="admin-message-header">

                            <div>
                                <h3>
                                    <?= htmlspecialchars($message['sujet']) ?>
                                </h3>

                                <p class="admin-message-sender">
                                    De :
                                    <?= htmlspecialchars($message['nom']) ?>
                                </p>
                            </div>

                            <span class="admin-message-date">
                                <?php
                                $date = date_create($message['date_envoi']);

                                echo $date
                                    ? htmlspecialchars($date->format('d/m/Y à H:i'))
                                    : htmlspecialchars($message['date_envoi']);
                                ?>
                            </span>

                        </div>

                        <div class="admin-message-details">

                            <p>
                                <strong>Email :</strong>
                                <a href="mailto:<?= htmlspecialchars($message['email']) ?>">
                                    <?= htmlspecialchars($message['email']) ?>
                                </a>
                            </p>

                        </div>

                        <div class="admin-message-content">
                            <?= nl2br(htmlspecialchars($message['message'])) ?>
                        </div>

                        <div class="admin-message-actions">

                            <a
                                href="mailto:<?= htmlspecialchars($message['email']) ?>?subject=Re%3A%20<?= rawurlencode($message['sujet']) ?>"
                                class="admin-edit-link"
                            >
                                Répondre par email ↗
                            </a>

                            <form
                                method="POST"
                                action="gestion_messages.php"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer ce message ?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $message['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                                >

                                <button
                                    type="submit"
                                    name="supprimer"
                                    class="admin-delete-button"
                                >
                                    Supprimer
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php require_once 'includes/footer.php'; ?>

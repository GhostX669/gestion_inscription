<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$email = '';
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Veuillez entrer une adresse email valide.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');

            $stmt = $pdo->prepare('UPDATE utilisateurs SET reset_token = :reset_token, reset_expires = :reset_expires WHERE id = :id');
            $stmt->execute([
                'reset_token' => $token,
                'reset_expires' => $expires,
                'id' => $user['id']
            ]);

            $resetLink = APP_URL . '/reset-password.php?token=' . urlencode($token);
            $success = 'Un lien de réinitialisation a été généré. Vérifiez votre email.';
            // En production, envoyer un email réel. Pour le projet, afficher le lien de test.
            $success .= '<br><strong>Lien de test :</strong> <a href="' . htmlspecialchars($resetLink) . '">' . htmlspecialchars($resetLink) . '</a>';
        } else {
            $errors[] = 'Aucun compte n’est associé à cette adresse email.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
    <section class="auth-card">
        <h2>Mot de passe oublié</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="forgot-password.php" novalidate>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
            <button type="submit" class="button button-primary">Envoyer le lien</button>
        </form>

        <div class="auth-links">
            <a href="login.php">Retour à la connexion</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
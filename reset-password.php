<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$token = sanitize_input($_GET['token'] ?? '');
$password = '';
$password_confirm = '';
$success = '';
$errors = [];

if (empty($token)) {
    $errors[] = 'Le lien de réinitialisation est invalide.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = sanitize_input($_POST['token'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($token)) {
        $errors[] = 'Le jeton de réinitialisation est requis.';
    }
    if (empty($password) || empty($password_confirm)) {
        $errors[] = 'Veuillez entrer et confirmer votre nouveau mot de passe.';
    }
    if ($password !== $password_confirm) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, reset_expires FROM utilisateurs WHERE reset_token = :reset_token LIMIT 1');
        $stmt->execute(['reset_token' => $token]);
        $user = $stmt->fetch();

        if ($user && !empty($user['reset_expires']) && new DateTime() <= new DateTime($user['reset_expires'])) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE utilisateurs SET mot_de_passe = :mot_de_passe, reset_token = NULL, reset_expires = NULL WHERE id = :id');
            $stmt->execute(['mot_de_passe' => $hash, 'id' => $user['id']]);

            $success = 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.';
        } else {
            $errors[] = 'Le lien de réinitialisation est invalide ou expiré.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
    <section class="auth-card">
        <h2>Réinitialisation du mot de passe</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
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

        <?php if (!$success): ?>
            <form method="post" action="reset-password.php" novalidate>
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <label for="password">Nouveau mot de passe</label>
                <input type="password" name="password" id="password" required>

                <label for="password_confirm">Confirmation du nouveau mot de passe</label>
                <input type="password" name="password_confirm" id="password_confirm" required>

                <button type="submit" class="button button-primary">Réinitialiser</button>
            </form>
        <?php endif; ?>

        <div class="auth-links">
            <a href="login.php">Retour à la connexion</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
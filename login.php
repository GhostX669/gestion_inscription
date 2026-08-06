<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('index.php');
}

$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $errors[] = 'Le champ email est requis.';
    }
    if (empty($password)) {
        $errors[] = 'Le mot de passe est requis.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT u.*, r.nom AS role_nom FROM utilisateurs u JOIN roles r ON u.role_id = r.id WHERE u.email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            login_user($user);
            if ($user['role_id'] === 3) {
                redirect('etudiant/dashboard.php');
            }
            redirect('admin/dashboard.php');
        }

        $errors[] = 'Identifiants invalides.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
    <section class="auth-card">
        <h2>Connexion</h2>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>

            <button type="submit" class="button button-primary">Se connecter</button>
        </form>

        <div class="auth-links">
            <a href="forgot-password.php">Mot de passe oublié ?</a>
            <a href="register.php">Créer un compte</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
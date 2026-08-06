<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$nom = '';
$prenom = '';
$email = '';
$telephone = '';
$matricule = '';
$cin = '';
$password = '';
$password_confirm = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitize_input($_POST['nom'] ?? '');
    $prenom = sanitize_input($_POST['prenom'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $telephone = sanitize_input($_POST['telephone'] ?? '');
    $matricule = sanitize_input($_POST['matricule'] ?? '');
    $cin = sanitize_input($_POST['cin'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($matricule) || empty($cin) || empty($password) || empty($password_confirm)) {
        $errors[] = 'Tous les champs obligatoires doivent être remplis.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse email invalide.';
    }
    if ($password !== $password_confirm) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Cette adresse email est déjà utilisée.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM etudiants WHERE matricule = :matricule OR cin = :cin LIMIT 1');
        $stmt->execute(['matricule' => $matricule, 'cin' => $cin]);
        if ($stmt->fetch()) {
            $errors[] = 'Ce matricule ou ce CIN est déjà utilisé.';
        }
    }

    if (empty($errors)) {
        $mot_de_passe_hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO utilisateurs (role_id, email, mot_de_passe, nom, prenom, telephone, statut) VALUES (3, :email, :mot_de_passe, :nom, :prenom, :telephone, "Actif")');
            $stmt->execute([
                'email' => $email,
                'mot_de_passe' => $mot_de_passe_hash,
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone
            ]);
            $utilisateurId = $pdo->lastInsertId();

            $stmt = $pdo->prepare('INSERT INTO etudiants (utilisateur_id, matricule, cin, telephone, adresse, statut_inscription) VALUES (:utilisateur_id, :matricule, :cin, :telephone, :adresse, "Non-déposé")');
            $stmt->execute([
                'utilisateur_id' => $utilisateurId,
                'matricule' => $matricule,
                'cin' => $cin,
                'telephone' => $telephone,
                'adresse' => null
            ]);

            $pdo->commit();
            flash_message('success', 'Votre compte a été créé avec succès. Vous pouvez vous connecter.');
            redirect('login.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Erreur lors de l’enregistrement du compte : ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
    <section class="auth-card">
        <h2>Créer un compte</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php" novalidate>
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" value="<?php echo htmlspecialchars($nom); ?>" required>

            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" value="<?php echo htmlspecialchars($prenom); ?>" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="telephone">Téléphone</label>
            <input type="tel" name="telephone" id="telephone" value="<?php echo htmlspecialchars($telephone); ?>">

            <label for="matricule">Matricule</label>
            <input type="text" name="matricule" id="matricule" value="<?php echo htmlspecialchars($matricule); ?>" required>

            <label for="cin">CIN</label>
            <input type="text" name="cin" id="cin" value="<?php echo htmlspecialchars($cin); ?>" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>

            <label for="password_confirm">Confirmation du mot de passe</label>
            <input type="password" name="password_confirm" id="password_confirm" required>

            <button type="submit" class="button button-primary">S'inscrire</button>
        </form>

        <div class="auth-links">
            <a href="login.php">Déjà un compte ? Connectez-vous</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
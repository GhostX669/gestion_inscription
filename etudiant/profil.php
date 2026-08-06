<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([3]);

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT u.*, e.matricule, e.cin, e.nationalite, e.adresse AS etudiant_adresse, e.telephone AS etudiant_telephone FROM utilisateurs u JOIN etudiants e ON u.id = e.utilisateur_id WHERE u.id = :user_id LIMIT 1');
$stmt->execute(['user_id' => $userId]);
$profile = $stmt->fetch();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $nom = sanitize_input($_POST['nom'] ?? '');
        $prenom = sanitize_input($_POST['prenom'] ?? '');
        $telephone = sanitize_input($_POST['telephone'] ?? '');
        $adresse = sanitize_input($_POST['adresse'] ?? '');
        $nationalite = sanitize_input($_POST['nationalite'] ?? '');

        if (empty($nom) || empty($prenom)) {
            $errors[] = 'Le nom et le prénom sont requis.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare('UPDATE utilisateurs SET nom = :nom, prenom = :prenom, telephone = :telephone, adresse = :adresse WHERE id = :id');
            $stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'telephone' => $telephone, 'adresse' => $adresse, 'id' => $userId]);

            $stmt = $pdo->prepare('UPDATE etudiants SET nationalite = :nationalite, telephone = :telephone, adresse = :adresse WHERE utilisateur_id = :user_id');
            $stmt->execute(['nationalite' => $nationalite, 'telephone' => $telephone, 'adresse' => $adresse, 'user_id' => $userId]);

            $success = 'Profil mis à jour avec succès.';
            redirect('profil.php?success=' . urlencode($success));
        }
    }

    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $errors[] = 'Tous les champs de mot de passe sont requis.';
        }
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Les nouveaux mots de passe ne correspondent pas.';
        }
        if (strlen($newPassword) < 8) {
            $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }

        if (empty($errors) && !password_verify($currentPassword, $profile['mot_de_passe'])) {
            $errors[] = 'Le mot de passe actuel est incorrect.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare('UPDATE utilisateurs SET mot_de_passe = :mot_de_passe WHERE id = :id');
            $stmt->execute(['mot_de_passe' => password_hash($newPassword, PASSWORD_DEFAULT), 'id' => $userId]);

            $success = 'Mot de passe modifié avec succès.';
            redirect('profil.php?success=' . urlencode($success));
        }
    }
}

$success = $_GET['success'] ?? $success;

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Profil étudiant</h1>
        <p>Mettre à jour vos informations personnelles et votre mot de passe.</p>
    </section>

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

    <section class="panel card">
        <h2>Informations personnelles</h2>
        <form method="post" action="profil.php">
            <input type="hidden" name="update_profile" value="1">
            <div class="grid-2">
                <label>Nom<input type="text" name="nom" value="<?php echo htmlspecialchars($profile['nom']); ?>" required></label>
                <label>Prénom<input type="text" name="prenom" value="<?php echo htmlspecialchars($profile['prenom']); ?>" required></label>
            </div>
            <div class="grid-2">
                <label>Email<input type="email" value="<?php echo htmlspecialchars($profile['email']); ?>" disabled></label>
                <label>Nationalité<input type="text" name="nationalite" value="<?php echo htmlspecialchars($profile['nationalite']); ?>"></label>
            </div>
            <div class="grid-2">
                <label>Téléphone<input type="text" name="telephone" value="<?php echo htmlspecialchars($profile['telephone']); ?>"></label>
                <label>Adresse<input type="text" name="adresse" value="<?php echo htmlspecialchars($profile['adresse'] ?: $profile['etudiant_adresse']); ?>"></label>
            </div>
            <button type="submit" class="button button-primary">Enregistrer les modifications</button>
        </form>
    </section>

    <section class="panel card">
        <h2>Changer de mot de passe</h2>
        <form method="post" action="profil.php">
            <input type="hidden" name="change_password" value="1">
            <div class="grid-2">
                <label>Mot de passe actuel<input type="password" name="current_password" required></label>
                <label>Nouveau mot de passe<input type="password" name="new_password" required></label>
            </div>
            <label>Confirmation du nouveau mot de passe<input type="password" name="confirm_password" required></label>
            <button type="submit" class="button button-secondary">Modifier le mot de passe</button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
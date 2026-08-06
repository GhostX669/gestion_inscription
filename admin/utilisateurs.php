<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1]);

$search = sanitize_input($_GET['search'] ?? '');
$roles = get_roles($pdo);
$params = [];
$where = 'WHERE 1=1';

if ($search !== '') {
    $where .= ' AND (u.nom LIKE :search OR u.prenom LIKE :search OR u.email LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

$availableRoles = array_filter($roles, function ($role) {
    return (int)$role['id'] !== 3;
});

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $nom = sanitize_input($_POST['nom'] ?? '');
    $prenom = sanitize_input($_POST['prenom'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $telephone = sanitize_input($_POST['telephone'] ?? '');
    $roleId = (int)($_POST['role_id'] ?? 0);
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($roleId) || empty($password) || empty($password_confirm)) {
        $errors[] = 'Tous les champs du formulaire utilisateur sont requis.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email invalide.';
    }
    if ($password !== $password_confirm) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if (!in_array($roleId, array_map('intval', array_column($availableRoles, 'id')), true)) {
        $errors[] = 'Rôle utilisateur invalide.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Cette adresse email est déjà utilisée.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO utilisateurs (role_id, email, mot_de_passe, nom, prenom, telephone, statut) VALUES (:role_id, :email, :mot_de_passe, :nom, :prenom, :telephone, "Actif")');
        $stmt->execute([
            'role_id' => $roleId,
            'email' => $email,
            'mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone
        ]);
        $success = 'Utilisateur créé avec succès.';
        redirect('utilisateurs.php?success=' . urlencode($success));
    }
}

$stmt = $pdo->prepare('SELECT u.id, u.nom, u.prenom, u.email, r.nom AS role, u.statut, u.created_at FROM utilisateurs u JOIN roles r ON u.role_id = r.id ' . $where . ' ORDER BY u.created_at DESC');
$stmt->execute($params);
$utilisateurs = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Utilisateurs</h1>
        <p>Gestion des comptes et des rôles d’accès.</p>
    </section>

    <section class="panel card">
        <form method="get" class="form-inline">
            <input type="text" name="search" placeholder="Rechercher par nom ou email" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="button button-secondary">Rechercher</button>
        </form>
    </section>

    <section class="panel card">
        <h2>Ajouter un utilisateur</h2>
        <form method="post" action="utilisateurs.php">
            <input type="hidden" name="action" value="create">
            <div class="grid-2">
                <label>Nom<input type="text" name="nom" required></label>
                <label>Prénom<input type="text" name="prenom" required></label>
            </div>
            <div class="grid-2">
                <label>Email<input type="email" name="email" required></label>
                <label>Téléphone<input type="text" name="telephone"></label>
            </div>
            <div class="grid-2">
                <label>Rôle
                    <select name="role_id" required>
                        <option value="">Sélectionner</option>
                        <?php foreach ($availableRoles as $role): ?>
                            <option value="<?php echo htmlspecialchars($role['id']); ?>"><?php echo htmlspecialchars($role['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Mot de passe<input type="password" name="password" required></label>
            </div>
            <label>Confirmation du mot de passe<input type="password" name="password_confirm" required></label>
            <button type="submit" class="button button-primary">Créer l'utilisateur</button>
        </form>
    </section>

    <section class="panel card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Création</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['email']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['role']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['statut']); ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($utilisateur['created_at']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
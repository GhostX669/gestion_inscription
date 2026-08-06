<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1, 2]);

$search = sanitize_input($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;
$params = [];
$where = 'WHERE 1=1';

if ($search !== '') {
    $where .= ' AND (u.nom LIKE :search OR u.prenom LIKE :search OR u.email LIKE :search OR e.matricule LIKE :search OR e.cin LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM etudiants e JOIN utilisateurs u ON e.utilisateur_id = u.id ' . $where);
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();
$totalPages = max(1, ceil($totalItems / $limit));

$listStmt = $pdo->prepare('SELECT e.id, u.nom, u.prenom, u.email, e.matricule, e.cin, e.nationalite, e.telephone, e.statut_inscription, e.created_at FROM etudiants e JOIN utilisateurs u ON e.utilisateur_id = u.id ' . $where . ' ORDER BY e.created_at DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $listStmt->bindValue(':' . $key, $value);
}
$listStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();
$etudiants = $listStmt->fetchAll();

$errors = [];
$success = $_GET['success'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $nom = sanitize_input($_POST['nom'] ?? '');
    $prenom = sanitize_input($_POST['prenom'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $telephone = sanitize_input($_POST['telephone'] ?? '');
    $matricule = sanitize_input($_POST['matricule'] ?? '');
    $cin = sanitize_input($_POST['cin'] ?? '');
    $nationalite = sanitize_input($_POST['nationalite'] ?? '');
    $adresse = sanitize_input($_POST['adresse'] ?? '');

    if (!$nom || !$prenom || !$email || !$matricule || !$cin) {
        $errors[] = 'Les champs obligatoires doivent être remplis.';
    }
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email invalide.';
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
            $errors[] = 'Matricule ou CIN déjà utilisé.';
        }
    }

    if (empty($errors)) {
        $password = password_hash('Etudiant123!', PASSWORD_DEFAULT);
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO utilisateurs (role_id, email, mot_de_passe, nom, prenom, telephone, adresse, statut) VALUES (3, :email, :mot_de_passe, :nom, :prenom, :telephone, :adresse, "Actif")');
            $stmt->execute([
                'email' => $email,
                'mot_de_passe' => $password,
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone,
                'adresse' => $adresse
            ]);
            $utilisateurId = $pdo->lastInsertId();

            $stmt = $pdo->prepare('INSERT INTO etudiants (utilisateur_id, matricule, cin, nationalite, telephone, adresse, statut_inscription) VALUES (:utilisateur_id, :matricule, :cin, :nationalite, :telephone, :adresse, "Non-déposé")');
            $stmt->execute([
                'utilisateur_id' => $utilisateurId,
                'matricule' => $matricule,
                'cin' => $cin,
                'nationalite' => $nationalite,
                'telephone' => $telephone,
                'adresse' => $adresse
            ]);

            $pdo->commit();
            $success = 'Étudiant créé avec succès. Mot de passe initial : Etudiant123!';
            redirect('etudiants.php?success=' . urlencode($success));
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Erreur lors de la création de l’étudiant : ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Gestion des étudiants</h1>
        <p>Liste des étudiants inscrits et gestion des comptes.</p>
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
        <form method="get" class="form-inline">
            <input type="text" name="search" placeholder="Rechercher..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="button button-secondary">Rechercher</button>
        </form>
    </section>

    <section class="panel card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Matricule</th>
                        <th>CIN</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                        <th>Création</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['email']); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['matricule']); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['cin']); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['telephone']); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['statut_inscription']); ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($etudiant['created_at']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="button button-secondary<?php echo $i === $page ? ' active' : ''; ?>" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
        </div>
    </section>

    <section class="panel card">
        <h2>Ajouter un étudiant</h2>
        <form method="post" action="etudiants.php">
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
                <label>Matricule<input type="text" name="matricule" required></label>
                <label>CIN<input type="text" name="cin" required></label>
            </div>
            <div class="grid-2">
                <label>Nationalité<input type="text" name="nationalite"></label>
                <label>Adresse<input type="text" name="adresse"></label>
            </div>
            <button type="submit" class="button button-primary">Créer l'étudiant</button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
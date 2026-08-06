<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1, 2]);

$errors = [];
$success = '';
$departements = $pdo->query('SELECT id, nom FROM departements WHERE actif = 1 ORDER BY nom ASC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $nom = sanitize_input($_POST['nom'] ?? '');
    $anneeDebut = sanitize_input($_POST['annee_debut'] ?? '');
    $anneeFin = sanitize_input($_POST['annee_fin'] ?? '');
    $departementId = $_POST['departement_id'] ?? '';

    if (empty($nom) || empty($anneeDebut) || empty($anneeFin) || empty($departementId)) {
        $errors[] = 'Tous les champs sont requis.';
    }

    if (empty($errors) && (!is_numeric($anneeDebut) || !is_numeric($anneeFin) || $anneeDebut > $anneeFin)) {
        $errors[] = 'Années invalides.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM promotions WHERE nom = :nom AND departement_id = :departement_id LIMIT 1');
        $stmt->execute(['nom' => $nom, 'departement_id' => $departementId]);
        if ($stmt->fetch()) {
            $errors[] = 'Cette promotion existe déjà pour ce département.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO promotions (departement_id, nom, annee_debut, annee_fin) VALUES (:departement_id, :nom, :annee_debut, :annee_fin)');
        $stmt->execute(['departement_id' => $departementId, 'nom' => $nom, 'annee_debut' => $anneeDebut, 'annee_fin' => $anneeFin]);
        $success = 'Promotion ajoutée avec succès.';
    }
}

$promotions = $pdo->query('SELECT p.*, d.nom AS departement FROM promotions p JOIN departements d ON p.departement_id = d.id ORDER BY p.created_at DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Promotions</h1>
        <p>Créer et consulter les promotions rattachées aux départements.</p>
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
        <form method="post" action="promotions.php">
            <input type="hidden" name="action" value="create">
            <div class="grid-2">
                <label>Département
                    <select name="departement_id" required>
                        <option value="">Sélectionner</option>
                        <?php foreach ($departements as $departement): ?>
                            <option value="<?php echo htmlspecialchars($departement['id']); ?>"><?php echo htmlspecialchars($departement['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Nom de la promotion<input type="text" name="nom" required></label>
            </div>
            <div class="grid-2">
                <label>Année de début<input type="number" name="annee_debut" min="1900" max="2100" required></label>
                <label>Année de fin<input type="number" name="annee_fin" min="1900" max="2100" required></label>
            </div>
            <button type="submit" class="button button-primary">Ajouter la promotion</button>
        </form>
    </section>

    <section class="panel card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Promotion</th>
                        <th>Département</th>
                        <th>Année début</th>
                        <th>Année fin</th>
                        <th>Actif</th>
                        <th>Création</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($promotions as $promotion): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($promotion['nom']); ?></td>
                            <td><?php echo htmlspecialchars($promotion['departement']); ?></td>
                            <td><?php echo htmlspecialchars($promotion['annee_debut']); ?></td>
                            <td><?php echo htmlspecialchars($promotion['annee_fin']); ?></td>
                            <td><?php echo $promotion['actif'] ? 'Oui' : 'Non'; ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($promotion['created_at']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1, 2]);

$errors = [];
$success = '';
$facultes = $pdo->query('SELECT id, nom FROM facultes WHERE actif = 1 ORDER BY nom ASC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $nom = sanitize_input($_POST['nom'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $faculteId = $_POST['faculte_id'] ?? '';

    if (empty($nom) || empty($faculteId)) {
        $errors[] = 'Le nom et la faculté sont requis.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM departements WHERE nom = :nom AND faculte_id = :faculte_id LIMIT 1');
        $stmt->execute(['nom' => $nom, 'faculte_id' => $faculteId]);
        if ($stmt->fetch()) {
            $errors[] = 'Ce département existe déjà pour cette faculté.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO departements (faculte_id, nom, description) VALUES (:faculte_id, :nom, :description)');
        $stmt->execute(['faculte_id' => $faculteId, 'nom' => $nom, 'description' => $description]);
        $success = 'Département ajouté avec succès.';
    }
}

$departements = $pdo->query('SELECT d.*, f.nom AS faculte FROM departements d JOIN facultes f ON d.faculte_id = f.id ORDER BY d.created_at DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Départements</h1>
        <p>Gérer les départements et leur association aux facultés.</p>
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
        <form method="post" action="departements.php">
            <input type="hidden" name="action" value="create">
            <div class="grid-2">
                <label>Faculté
                    <select name="faculte_id" required>
                        <option value="">Sélectionner</option>
                        <?php foreach ($facultes as $faculte): ?>
                            <option value="<?php echo htmlspecialchars($faculte['id']); ?>"><?php echo htmlspecialchars($faculte['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Nom du département<input type="text" name="nom" required></label>
            </div>
            <label>Description<input type="text" name="description"></label>
            <button type="submit" class="button button-primary">Ajouter le département</button>
        </form>
    </section>

    <section class="panel card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Département</th>
                        <th>Faculté</th>
                        <th>Description</th>
                        <th>Actif</th>
                        <th>Création</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departements as $departement): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($departement['nom']); ?></td>
                            <td><?php echo htmlspecialchars($departement['faculte']); ?></td>
                            <td><?php echo htmlspecialchars($departement['description']); ?></td>
                            <td><?php echo $departement['actif'] ? 'Oui' : 'Non'; ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($departement['created_at']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
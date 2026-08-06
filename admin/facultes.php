<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1, 2]);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $nom = sanitize_input($_POST['nom'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');

    if (empty($nom)) {
        $errors[] = 'Le nom de la faculté est requis.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM facultes WHERE nom = :nom LIMIT 1');
        $stmt->execute(['nom' => $nom]);
        if ($stmt->fetch()) {
            $errors[] = 'Une faculté avec ce nom existe déjà.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO facultes (nom, description) VALUES (:nom, :description)');
        $stmt->execute(['nom' => $nom, 'description' => $description]);
        $success = 'Faculté ajoutée avec succès.';
    }
}

$facultes = $pdo->query('SELECT * FROM facultes ORDER BY created_at DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Facultés</h1>
        <p>Ajouter, modifier et gérer les facultés de l'établissement.</p>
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
        <form method="post" action="facultes.php">
            <input type="hidden" name="action" value="create">
            <div class="grid-2">
                <label>Nom de la faculté<input type="text" name="nom" required></label>
                <label>Description<input type="text" name="description"></label>
            </div>
            <button type="submit" class="button button-primary">Ajouter la faculté</button>
        </form>
    </section>

    <section class="panel card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Actif</th>
                        <th>Création</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($facultes as $faculte): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($faculte['nom']); ?></td>
                            <td><?php echo htmlspecialchars($faculte['description']); ?></td>
                            <td><?php echo $faculte['actif'] ? 'Oui' : 'Non'; ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($faculte['created_at']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
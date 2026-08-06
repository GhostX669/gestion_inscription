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
    $dateDebut = sanitize_input($_POST['date_debut'] ?? '');
    $dateFin = sanitize_input($_POST['date_fin'] ?? '');
    $active = isset($_POST['active']) ? 1 : 0;

    if (empty($nom) || empty($dateDebut) || empty($dateFin)) {
        $errors[] = 'Tous les champs sont requis.';
    }

    if (empty($errors) && strtotime($dateDebut) >= strtotime($dateFin)) {
        $errors[] = 'La date de début doit être antérieure à la date de fin.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO annees_academiques (nom, date_debut, date_fin, active) VALUES (:nom, :date_debut, :date_fin, :active)');
        $stmt->execute(['nom' => $nom, 'date_debut' => $dateDebut, 'date_fin' => $dateFin, 'active' => $active]);
        $success = 'Année académique ajoutée.';
    }
}

$annees = $pdo->query('SELECT * FROM annees_academiques ORDER BY date_debut DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Années académiques</h1>
        <p>Définir les périodes académiques et activer l'année en cours.</p>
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
        <form method="post" action="annees.php">
            <input type="hidden" name="action" value="create">
            <div class="grid-2">
                <label>Nom de l'année<input type="text" name="nom" placeholder="2026-2027" required></label>
                <label>Date de début<input type="date" name="date_debut" required></label>
            </div>
            <div class="grid-2">
                <label>Date de fin<input type="date" name="date_fin" required></label>
                <label class="checkbox-label"><input type="checkbox" name="active"> Activer cette année</label>
            </div>
            <button type="submit" class="button button-primary">Ajouter l'année</button>
        </form>
    </section>

    <section class="panel card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Année</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Active</th>
                        <th>Création</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($annees as $annee): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($annee['nom']); ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($annee['date_debut']))->format('d/m/Y')); ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($annee['date_fin']))->format('d/m/Y')); ?></td>
                            <td><?php echo $annee['active'] ? 'Oui' : 'Non'; ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($annee['created_at']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
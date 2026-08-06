<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1, 2]);

$stats = [
    'etudiants' => 0,
    'inscriptions' => 0,
    'facultes' => 0,
    'departements' => 0,
];

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM etudiants');
$stats['etudiants'] = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM inscriptions');
$stats['inscriptions'] = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM facultes');
$stats['facultes'] = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM departements');
$stats['departements'] = $stmt->fetchColumn();

$recentInscr = $pdo->query('SELECT i.id, u.nom, u.prenom, f.nom AS faculte, d.nom AS departement, p.nom AS promotion, i.statut, i.date_inscription FROM inscriptions i JOIN etudiants e ON i.etudiant_id = e.id JOIN utilisateurs u ON e.utilisateur_id = u.id JOIN facultes f ON i.faculte_id = f.id JOIN departements d ON i.departement_id = d.id JOIN promotions p ON i.promotion_id = p.id ORDER BY i.date_inscription DESC LIMIT 5')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Tableau de bord</h1>
        <p>Vue d'ensemble rapide de l'activité des inscriptions.</p>
    </section>

    <section class="stats-grid">
        <article class="stat-card">
            <h3>Étudiants</h3>
            <p><?php echo htmlspecialchars($stats['etudiants']); ?></p>
        </article>
        <article class="stat-card">
            <h3>Inscriptions</h3>
            <p><?php echo htmlspecialchars($stats['inscriptions']); ?></p>
        </article>
        <article class="stat-card">
            <h3>Facultés</h3>
            <p><?php echo htmlspecialchars($stats['facultes']); ?></p>
        </article>
        <article class="stat-card">
            <h3>Départements</h3>
            <p><?php echo htmlspecialchars($stats['departements']); ?></p>
        </article>
    </section>

    <section class="panel card">
        <h2>Dernières inscriptions</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Étudiant</th>
                        <th>Faculté</th>
                        <th>Département</th>
                        <th>Promotion</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentInscr as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['prenom'] . ' ' . $row['nom']); ?></td>
                            <td><?php echo htmlspecialchars($row['faculte']); ?></td>
                            <td><?php echo htmlspecialchars($row['departement']); ?></td>
                            <td><?php echo htmlspecialchars($row['promotion']); ?></td>
                            <td><?php echo htmlspecialchars($row['statut']); ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($row['date_inscription']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
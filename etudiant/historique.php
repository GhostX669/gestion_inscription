<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([3]);

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT e.id FROM etudiants e JOIN utilisateurs u ON e.utilisateur_id = u.id WHERE u.id = :user_id LIMIT 1');
$stmt->execute(['user_id' => $userId]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    redirect('dashboard.php');
}

$inscriptions = $pdo->prepare('SELECT i.*, f.nom AS faculte, d.nom AS departement, p.nom AS promotion, a.nom AS annee FROM inscriptions i JOIN facultes f ON i.faculte_id = f.id JOIN departements d ON i.departement_id = d.id JOIN promotions p ON i.promotion_id = p.id JOIN annees_academiques a ON i.annee_academique_id = a.id WHERE i.etudiant_id = :etudiant_id ORDER BY i.date_inscription DESC');
$inscriptions->execute(['etudiant_id' => $etudiant['id']]);
$inscriptions = $inscriptions->fetchAll();

$documents = $pdo->prepare('SELECT * FROM documents WHERE etudiant_id = :etudiant_id ORDER BY uploaded_at DESC');
$documents->execute(['etudiant_id' => $etudiant['id']]);
$documents = $documents->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Historique</h1>
        <p>Suivi de vos inscriptions et documents téléversés.</p>
    </section>

    <section class="panel card">
        <h2>Historique des inscriptions</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Faculté</th>
                        <th>Département</th>
                        <th>Promotion</th>
                        <th>Année</th>
                        <th>Statut</th>
                        <th>Motif rejet</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inscriptions as $inscription): ?>
                        <tr>
                            <td><?php echo htmlspecialchars((new DateTime($inscription['date_inscription']))->format('d/m/Y')); ?></td>
                            <td><?php echo htmlspecialchars($inscription['faculte']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['departement']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['promotion']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['annee']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['statut']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['motif_rejet']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel card">
        <h2>Historique des documents</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Nom</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($documents as $document): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($document['type_document']); ?></td>
                            <td><?php echo htmlspecialchars($document['nom_fichier_original']); ?></td>
                            <td><?php echo htmlspecialchars($document['statut']); ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($document['uploaded_at']))->format('d/m/Y')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
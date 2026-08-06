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

$inscription = $pdo->prepare('SELECT i.*, f.nom AS faculte, d.nom AS departement, p.nom AS promotion, a.nom AS annee FROM inscriptions i JOIN facultes f ON i.faculte_id = f.id JOIN departements d ON i.departement_id = d.id JOIN promotions p ON i.promotion_id = p.id JOIN annees_academiques a ON i.annee_academique_id = a.id WHERE i.etudiant_id = :etudiant_id ORDER BY i.date_inscription DESC LIMIT 1');
$inscription->execute(['etudiant_id' => $etudiant['id']]);
$inscription = $inscription->fetch();

$documents = $pdo->prepare('SELECT * FROM documents WHERE etudiant_id = :etudiant_id ORDER BY uploaded_at DESC');
$documents->execute(['etudiant_id' => $etudiant['id']]);
$documents = $documents->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Mon dossier</h1>
        <p>Consultation du statut du dossier et téléchargement de la fiche d'inscription.</p>
    </section>

    <?php if (!$inscription): ?>
        <section class="panel card">
            <p>Aucune inscription enregistrée pour l'instant. Commencez par remplir le formulaire d'inscription.</p>
        </section>
    <?php else: ?>
        <section class="panel card">
            <h2>Détails du dossier</h2>
            <div class="grid-2">
                <div><strong>Faculté :</strong> <?php echo htmlspecialchars($inscription['faculte']); ?></div>
                <div><strong>Département :</strong> <?php echo htmlspecialchars($inscription['departement']); ?></div>
                <div><strong>Promotion :</strong> <?php echo htmlspecialchars($inscription['promotion']); ?></div>
                <div><strong>Année :</strong> <?php echo htmlspecialchars($inscription['annee']); ?></div>
                <div><strong>Statut :</strong> <?php echo htmlspecialchars($inscription['statut']); ?></div>
                <div><strong>Date :</strong> <?php echo htmlspecialchars((new DateTime($inscription['date_inscription']))->format('d/m/Y')); ?></div>
            </div>
            <div class="dossier-actions">
                <a class="button button-primary" href="../pdf/inscription.php?id=<?php echo htmlspecialchars($inscription['id']); ?>" target="_blank">Télécharger la fiche</a>
            </div>
        </section>

        <section class="panel card">
            <h2>Documents associés</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Nom</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Fichier</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($document['type_document']); ?></td>
                                <td><?php echo htmlspecialchars($document['nom_fichier_original']); ?></td>
                                <td><?php echo htmlspecialchars($document['statut']); ?></td>
                                <td><?php echo htmlspecialchars((new DateTime($document['uploaded_at']))->format('d/m/Y')); ?></td>
                                <td><a href="<?php echo htmlspecialchars(UPLOAD_URL . $document['chemin_fichier']); ?>" target="_blank">Voir</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
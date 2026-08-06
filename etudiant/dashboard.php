<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([3]);

$stmt = $pdo->prepare('SELECT e.id, u.nom, u.prenom, u.email, e.statut_inscription, COALESCE(i.statut, e.statut_inscription) AS inscription_statut FROM etudiants e JOIN utilisateurs u ON e.utilisateur_id = u.id LEFT JOIN inscriptions i ON i.etudiant_id = e.id WHERE u.id = :user_id ORDER BY i.date_inscription DESC LIMIT 1');
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$profile = $stmt->fetch();
if (!$profile) {
    $profile = ['inscription_statut' => 'Non-déposé'];
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Mon espace étudiant</h1>
        <p>Suivez l'état de votre dossier et accédez rapidement à vos actions.</p>
    </section>

    <section class="student-welcome card">
        <h2>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_prenom']); ?> !</h2>
        <p>Votre statut de dossier actuel est : <strong><?php echo htmlspecialchars($profile['inscription_statut'] ?? 'Non-déposé'); ?></strong>.</p>
        <div class="student-actions">
            <a class="button button-primary" href="inscription.php">Remplir l'inscription</a>
            <a class="button button-secondary" href="documents.php">Gérer mes documents</a>
        </div>
    </section>

    <section class="panel card">
        <h2>Informations personnelles</h2>
        <div class="student-info-grid">
            <div><strong>Nom :</strong> <?php echo htmlspecialchars($profile['prenom'] . ' ' . $profile['nom']); ?></div>
            <div><strong>Email :</strong> <?php echo htmlspecialchars($profile['email']); ?></div>
            <div><strong>Statut dossier :</strong> <?php echo htmlspecialchars($profile['statut_inscription'] ?? 'Non-déposé'); ?></div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
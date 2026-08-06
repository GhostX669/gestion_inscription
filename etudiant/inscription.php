<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([3]);

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT e.* FROM etudiants e JOIN utilisateurs u ON e.utilisateur_id = u.id WHERE u.id = :user_id LIMIT 1');
$stmt->execute(['user_id' => $userId]);
$etudiant = $stmt->fetch();

$facultes = $pdo->query('SELECT id, nom FROM facultes WHERE actif = 1 ORDER BY nom ASC')->fetchAll();
$departements = $pdo->query('SELECT id, nom FROM departements WHERE actif = 1 ORDER BY nom ASC')->fetchAll();
$promotions = $pdo->query('SELECT id, nom FROM promotions WHERE actif = 1 ORDER BY nom ASC')->fetchAll();
$annees = $pdo->query('SELECT id, nom FROM annees_academiques ORDER BY date_debut DESC')->fetchAll();

$faculteId = $_POST['faculte_id'] ?? '';
$departementId = $_POST['departement_id'] ?? '';
$promotionId = $_POST['promotion_id'] ?? '';
$anneeId = $_POST['annee_id'] ?? '';
$commentaire = sanitize_input($_POST['commentaire'] ?? '');
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($faculteId) || empty($departementId) || empty($promotionId) || empty($anneeId)) {
        $errors[] = 'Veuillez sélectionner tous les éléments académiques.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM inscriptions WHERE etudiant_id = :etudiant_id LIMIT 1');
        $stmt->execute(['etudiant_id' => $etudiant['id']]);
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare('UPDATE inscriptions SET faculte_id = :faculte_id, departement_id = :departement_id, promotion_id = :promotion_id, annee_academique_id = :annee_id, commentaire_admin = :commentaire_admin, statut = "En cours", updated_at = NOW() WHERE etudiant_id = :etudiant_id');
            $stmt->execute(['faculte_id' => $faculteId, 'departement_id' => $departementId, 'promotion_id' => $promotionId, 'annee_id' => $anneeId, 'commentaire_admin' => $commentaire, 'etudiant_id' => $etudiant['id']]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO inscriptions (etudiant_id, faculte_id, departement_id, promotion_id, annee_academique_id, statut, commentaire_admin) VALUES (:etudiant_id, :faculte_id, :departement_id, :promotion_id, :annee_id, "En cours", :commentaire_admin)');
            $stmt->execute(['etudiant_id' => $etudiant['id'], 'faculte_id' => $faculteId, 'departement_id' => $departementId, 'promotion_id' => $promotionId, 'annee_id' => $anneeId, 'commentaire_admin' => $commentaire]);
        }
        $stmt = $pdo->prepare('UPDATE etudiants SET statut_inscription = "En cours" WHERE id = :id');
        $stmt->execute(['id' => $etudiant['id']]);
        $success = 'Votre inscription a été enregistrée. Vous pouvez télécharger votre fiche dès qu’elle est validée.';
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Formulaire d'inscription</h1>
        <p>Complétez les informations académiques pour soumettre votre dossier.</p>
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
        <form method="post" action="inscription.php">
            <div class="grid-2">
                <label>Faculté
                    <select name="faculte_id" required>
                        <option value="">Sélectionner</option>
                        <?php foreach ($facultes as $faculte): ?>
                            <option value="<?php echo htmlspecialchars($faculte['id']); ?>"<?php echo $faculteId == $faculte['id'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($faculte['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Département
                    <select name="departement_id" required>
                        <option value="">Sélectionner</option>
                        <?php foreach ($departements as $departement): ?>
                            <option value="<?php echo htmlspecialchars($departement['id']); ?>"<?php echo $departementId == $departement['id'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($departement['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div class="grid-2">
                <label>Promotion
                    <select name="promotion_id" required>
                        <option value="">Sélectionner</option>
                        <?php foreach ($promotions as $promotion): ?>
                            <option value="<?php echo htmlspecialchars($promotion['id']); ?>"<?php echo $promotionId == $promotion['id'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($promotion['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Année académique
                    <select name="annee_id" required>
                        <option value="">Sélectionner</option>
                        <?php foreach ($annees as $annee): ?>
                            <option value="<?php echo htmlspecialchars($annee['id']); ?>"<?php echo $anneeId == $annee['id'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($annee['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <label>Commentaire / Besoin spécifique
                <textarea name="commentaire" rows="4"><?php echo htmlspecialchars($commentaire); ?></textarea>
            </label>
            <button type="submit" class="button button-primary">Soumettre l'inscription</button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
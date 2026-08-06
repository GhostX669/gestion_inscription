<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1, 2]);

$search = sanitize_input($_GET['search'] ?? '');
$statut = sanitize_input($_GET['statut'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;
$params = [];
$where = 'WHERE 1=1';

if ($search !== '') {
    $where .= ' AND (u.nom LIKE :search OR u.prenom LIKE :search OR f.nom LIKE :search OR d.nom LIKE :search OR p.nom LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($statut !== '') {
    $where .= ' AND i.statut = :statut';
    $params['statut'] = $statut;
}

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM inscriptions i JOIN etudiants e ON i.etudiant_id = e.id JOIN utilisateurs u ON e.utilisateur_id = u.id JOIN facultes f ON i.faculte_id = f.id JOIN departements d ON i.departement_id = d.id JOIN promotions p ON i.promotion_id = p.id ' . $where);
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();
$totalPages = max(1, ceil($totalItems / $limit));

$listStmt = $pdo->prepare('SELECT i.id, u.nom, u.prenom, f.nom AS faculte, d.nom AS departement, p.nom AS promotion, a.nom AS annee, i.statut, i.date_inscription FROM inscriptions i JOIN etudiants e ON i.etudiant_id = e.id JOIN utilisateurs u ON e.utilisateur_id = u.id JOIN facultes f ON i.faculte_id = f.id JOIN departements d ON i.departement_id = d.id JOIN promotions p ON i.promotion_id = p.id JOIN annees_academiques a ON i.annee_academique_id = a.id ' . $where . ' ORDER BY i.date_inscription DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $listStmt->bindValue(':' . $key, $value);
}
$listStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();
$inscriptions = $listStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $inscriptionId = (int)($_POST['inscription_id'] ?? 0);
    $statut = sanitize_input($_POST['statut'] ?? '');
    $motifRejet = sanitize_input($_POST['motif_rejet'] ?? '');
    $allowedStatuses = ['En cours', 'Validé', 'Rejeté', 'Annulé'];

    if ($inscriptionId <= 0 || !in_array($statut, $allowedStatuses, true)) {
        $errors[] = 'Statut d’inscription invalide.';
    }
    if ($statut === 'Rejeté' && empty($motifRejet)) {
        $errors[] = 'Un motif de rejet est requis lorsque le statut est Rejeté.';
    }

    if (empty($errors)) {
        $updateFields = 'statut = :statut, commentaire_admin = :commentaire_admin, updated_at = NOW()';
        if ($statut === 'Validé') {
            $updateFields .= ', date_validation = NOW()';
        } else {
            $updateFields .= ', date_validation = NULL';
        }

        $stmt = $pdo->prepare("UPDATE inscriptions SET $updateFields WHERE id = :id");
        $stmt->execute(['statut' => $statut, 'commentaire_admin' => $motifRejet, 'id' => $inscriptionId]);

        $stmt = $pdo->prepare('UPDATE etudiants SET statut_inscription = :statut WHERE id = (SELECT etudiant_id FROM inscriptions WHERE id = :id)');
        $stmt->execute(['statut' => $statut, 'id' => $inscriptionId]);

        $success = 'Le statut de l’inscription a été mis à jour.';
        redirect('inscriptions.php?success=' . urlencode($success));
    }
}

$statuses = ['En cours', 'Validé', 'Rejeté', 'Annulé'];

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Gestion des inscriptions</h1>
        <p>Rechercher, filtrer et suivre les dossiers étudiants.</p>
    </section>

    <section class="panel card">
        <form method="get" class="form-inline">
            <input type="text" name="search" placeholder="Rechercher étudiant, faculté, département..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="statut">
                <option value="">Tous les statuts</option>
                <?php foreach ($statuses as $option): ?>
                    <option value="<?php echo htmlspecialchars($option); ?>"<?php echo $statut === $option ? ' selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button button-secondary">Filtrer</button>
        </form>
    </section>

    <section class="panel card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Étudiant</th>
                        <th>Faculté</th>
                        <th>Département</th>
                        <th>Promotion</th>
                        <th>Année</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inscriptions as $inscription): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($inscription['id']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['prenom'] . ' ' . $inscription['nom']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['faculte']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['departement']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['promotion']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['annee']); ?></td>
                            <td><?php echo htmlspecialchars($inscription['statut']); ?></td>
                            <td><?php echo htmlspecialchars((new DateTime($inscription['date_inscription']))->format('d/m/Y')); ?></td>
                            <td>
                                <form method="post" class="form-inline">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="inscription_id" value="<?php echo htmlspecialchars($inscription['id']); ?>">
                                    <select name="statut" required>
                                        <?php foreach ($statuses as $option): ?>
                                            <option value="<?php echo htmlspecialchars($option); ?>"<?php echo $inscription['statut'] === $option ? ' selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="text" name="motif_rejet" placeholder="Motif de rejet" value="<?php echo htmlspecialchars($inscription['motif_rejet']); ?>">
                                    <button type="submit" class="button button-secondary">Valider</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="button button-secondary<?php echo $i === $page ? ' active' : ''; ?>" href="?search=<?php echo urlencode($search); ?>&statut=<?php echo urlencode($statut); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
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

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $typeDocument = sanitize_input($_POST['type_document'] ?? '');
    $file = $_FILES['document'];

    if (!$typeDocument) {
        $errors[] = 'Le type de document est requis.';
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Erreur lors du téléversement du fichier.';
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = 'Le fichier est trop volumineux.';
    }
    if (!in_array(mime_content_type($file['tmp_name']), ALLOWED_FILE_TYPES, true)) {
        $errors[] = 'Type de fichier non autorisé.';
    }

    if (empty($errors)) {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('doc_') . '.' . strtolower($extension);
        $destination = UPLOAD_DIR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $errors[] = 'Impossible de sauvegarder le fichier uploadé.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO documents (etudiant_id, type_document, nom_fichier_original, chemin_fichier, format_fichier, taille_octets, statut) VALUES (:etudiant_id, :type_document, :original, :chemin, :format, :taille, "Téléversé")');
            $stmt->execute([
                'etudiant_id' => $etudiant['id'],
                'type_document' => $typeDocument,
                'original' => $file['name'],
                'chemin' => $filename,
                'format' => strtolower($extension),
                'taille' => $file['size']
            ]);
            $success = 'Document téléversé avec succès.';
        }
    }
}

$documents = $pdo->prepare('SELECT * FROM documents WHERE etudiant_id = :etudiant_id ORDER BY uploaded_at DESC');
$documents->execute(['etudiant_id' => $etudiant['id']]);
$documents = $documents->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Documents</h1>
        <p>Upload, prévisualisation et suivi des pièces justificatives.</p>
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
        <form method="post" enctype="multipart/form-data">
            <div class="grid-2">
                <label>Type de document
                    <input type="text" name="type_document" required>
                </label>
                <label>Fichier
                    <input type="file" name="document" accept="application/pdf,image/jpeg,image/png" required>
                </label>
            </div>
            <button type="submit" class="button button-primary">Téléverser</button>
        </form>
    </section>

    <section class="panel card">
        <h2>Documents téléversés</h2>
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
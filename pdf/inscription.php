<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die('Identifiant d\'inscription manquant.');
}

$stmt = $pdo->prepare('SELECT i.*, f.nom AS faculte, d.nom AS departement, p.nom AS promotion, a.nom AS annee, u.nom, u.prenom, u.email, u.telephone FROM inscriptions i JOIN etudiants e ON i.etudiant_id = e.id JOIN utilisateurs u ON e.utilisateur_id = u.id JOIN facultes f ON i.faculte_id = f.id JOIN departements d ON i.departement_id = d.id JOIN promotions p ON i.promotion_id = p.id JOIN annees_academiques a ON i.annee_academique_id = a.id WHERE i.id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$inscription = $stmt->fetch();

if (!$inscription) {
    die('Inscription introuvable.');
}

$html = '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Fiche d\'inscription</title><style>body{font-family:Arial,sans-serif;color:#222;} .header{margin-bottom:2rem;} .header h1{margin:0;font-size:1.8rem;} .section{margin-bottom:1.5rem;} .section h2{font-size:1.1rem;margin-bottom:0.5rem;} table{width:100%;border-collapse:collapse;} td{padding:0.55rem 0;vertical-align:top;} .label{width:200px;font-weight:700;}</style></head><body><div class="header"><h1>Fiche d\'inscription</h1><p>Date : ' . htmlspecialchars((new DateTime($inscription['date_inscription']))->format('d/m/Y')) . '</p></div><div class="section"><h2>Informations étudiant</h2><table><tr><td class="label">Nom</td><td>' . htmlspecialchars($inscription['prenom'] . ' ' . $inscription['nom']) . '</td></tr><tr><td class="label">Email</td><td>' . htmlspecialchars($inscription['email']) . '</td></tr><tr><td class="label">Téléphone</td><td>' . htmlspecialchars($inscription['telephone']) . '</td></tr></table></div><div class="section"><h2>Informations académiques</h2><table><tr><td class="label">Faculté</td><td>' . htmlspecialchars($inscription['faculte']) . '</td></tr><tr><td class="label">Département</td><td>' . htmlspecialchars($inscription['departement']) . '</td></tr><tr><td class="label">Promotion</td><td>' . htmlspecialchars($inscription['promotion']) . '</td></tr><tr><td class="label">Année académique</td><td>' . htmlspecialchars($inscription['annee']) . '</td></tr><tr><td class="label">Statut</td><td>' . htmlspecialchars($inscription['statut']) . '</td></tr></table></div></body></html>';

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    if (class_exists('\Dompdf\Dompdf')) {
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('fiche_inscription_' . $id . '.pdf', ['Attachment' => false]);
        exit;
    }
}

echo $html;

<?php
if (!session_id()) {
    session_start();
}
$currentPath = basename(dirname($_SERVER['SCRIPT_NAME']));
?>
<aside class="app-sidebar" id="appSidebar">
    <nav class="sidebar-menu">
        <ul>
            <?php if ($currentPath === 'admin'): ?>
                <li><a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Tableau de bord</a></li>
                <li><a href="etudiants.php"><i class="fa-solid fa-user-graduate"></i> Étudiants</a></li>
                <li><a href="inscriptions.php"><i class="fa-solid fa-file-circle-check"></i> Inscriptions</a></li>
                <li><a href="facultes.php"><i class="fa-solid fa-building-columns"></i> Facultés</a></li>
                <li><a href="departements.php"><i class="fa-solid fa-sitemap"></i> Départements</a></li>
                <li><a href="promotions.php"><i class="fa-solid fa-graduation-cap"></i> Promotions</a></li>
                <li><a href="annees.php"><i class="fa-solid fa-calendar-days"></i> Années académiques</a></li>
                <li><a href="statistiques.php"><i class="fa-solid fa-chart-pie"></i> Statistiques</a></li>
            <?php elseif ($currentPath === 'etudiant'): ?>
                <li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Tableau de bord</a></li>
                <li><a href="inscription.php"><i class="fa-solid fa-clipboard-list"></i> Inscription</a></li>
                <li><a href="documents.php"><i class="fa-solid fa-file-upload"></i> Documents</a></li>
                <li><a href="profil.php"><i class="fa-solid fa-user"></i> Profil</a></li>
                <li><a href="historique.php"><i class="fa-solid fa-history"></i> Historique</a></li>
                <li><a href="dossier.php"><i class="fa-solid fa-file-invoice"></i> Dossier</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>

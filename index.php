<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    if (current_user_role() === 3) {
        header('Location: etudiant/dashboard.php');
        exit;
    }
    header('Location: admin/dashboard.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="public-home">
    <section class="hero">
        <div class="hero-content">
            <h1>Gestion des inscriptions académiques</h1>
            <p>Plateforme sécurisée pour les étudiants et l'administration de l'établissement.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="login.php">Connexion</a>
                <a class="button button-secondary" href="register.php">Créer un compte</a>
            </div>
        </div>
        <div class="hero-illustration">
            <img src="assets/images/banner.jpg" alt="Gestion des inscriptions">
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
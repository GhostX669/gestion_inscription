<?php
if (!session_id()) {
    session_start();
}
?>
<header class="app-navbar">
    <div class="navbar-left">
        <button id="sidebarToggle" class="icon-button"><i class="fa-solid fa-bars"></i></button>
        <span class="navbar-title"><?php echo htmlspecialchars(APP_NAME); ?></span>
    </div>
    <div class="navbar-actions">
        <?php if (isset($_SESSION['user_nom'])): ?>
            <div class="navbar-user">
                <i class="fa-solid fa-user-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']); ?></span>
            </div>
        <?php endif; ?>
        <a class="button button-secondary" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/../logout.php">Déconnexion</a>
    </div>
</header>

<?php
// Authentification et contrôle d'accès

if (!session_id()) {
    session_start();
}

if (!function_exists('login_user')) {
    function login_user($user)
    {
        if (!session_id()) {
            session_start();
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role_id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
    }

    function logout_user()
    {
        if (!session_id()) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
    }

    function get_current_user_data()
    {
        if (!is_logged_in()) {
            return null;
        }

        global $pdo;
        $stmt = $pdo->prepare('SELECT u.*, r.nom AS role_nom FROM utilisateurs u JOIN roles r ON u.role_id = r.id WHERE u.id = :id LIMIT 1');
        $stmt->execute(['id' => $_SESSION['user_id']]);
        return $stmt->fetch();
    }

    function has_role($roles)
    {
        if (!session_id()) {
            session_start();
        }
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        return in_array($_SESSION['user_role'], $roles, true);
    }

    function authorize_role($requiredRole)
    {
        if (!has_role($requiredRole)) {
            http_response_code(403);
            echo 'Accès non autorisé.';
            exit;
        }
    }
}

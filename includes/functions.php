<?php
// Fonctions utilitaires réutilisables

function sanitize_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function flash_message($type, $message)
{
    if (!session_id()) {
        session_start();
    }

    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message
    ];
}

function display_flash_messages()
{
    if (!session_id()) {
        session_start();
    }

    if (!empty($_SESSION['flash_messages'])) {
        foreach ($_SESSION['flash_messages'] as $flash) {
            echo '<div class="alert alert-' . htmlspecialchars($flash['type']) . '">' . htmlspecialchars($flash['message']) . '</div>';
        }
        unset($_SESSION['flash_messages']);
    }
}

function is_logged_in()
{
    if (!session_id()) {
        session_start();
    }
    return !empty($_SESSION['user_id']);
}

function current_user_role()
{
    if (!session_id()) {
        session_start();
    }
    return $_SESSION['user_role'] ?? null;
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role($allowedRoles = [])
{
    if (!is_logged_in()) {
        redirect('login.php');
    }

    $role = current_user_role();
    if (!in_array($role, $allowedRoles, true)) {
        http_response_code(403);
        echo 'Accès refusé.';
        exit;
    }
}

function get_roles($pdo)
{
    $stmt = $pdo->query('SELECT id, nom FROM roles ORDER BY id ASC');
    return $stmt->fetchAll();
}

function generate_token($length = 32)
{
    return bin2hex(random_bytes($length));
}

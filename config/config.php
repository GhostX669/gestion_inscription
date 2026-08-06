<?php
// Configuration générale de l'application

define('APP_NAME', 'Gestion des Inscriptions Académiques');
define('APP_URL', 'http://localhost/gestion-inscriptions');
define('UPLOAD_DIR', __DIR__ . '/../uploads/documents/');
define('UPLOAD_URL', APP_URL . '/uploads/documents/');
define('ALLOWED_FILE_TYPES', ['application/pdf', 'image/jpeg', 'image/png']);
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 Mo

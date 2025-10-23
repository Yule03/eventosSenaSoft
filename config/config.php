<?php
// General configuration
session_start();

// Site configuration
define('SITE_NAME', 'Sistema de Gestión de Eventos');
define('SITE_URL', 'http://localhost/proyecto/');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads/');

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_USER', 'user');
define('ROLE_VISITOR', 'visitor');

// Timezone
date_default_timezone_set('America/Mexico_City');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

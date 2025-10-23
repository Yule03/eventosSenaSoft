<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

// Verificar sesión activa
if (isLoggedIn()) {
    // Guardar mensaje de despedida
    $nombre = $_SESSION['user_name'];
    
    // Destruir todas las variables de sesión
    $_SESSION = array();
    
    // Destruir la cookie de sesión
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-42000, '/');
    }
    
    // Destruir la sesión
    session_destroy();
    
    // Iniciar nueva sesión para mensaje flash
    session_start();
    setFlashMessage('Hasta pronto, ' . $nombre . '. Has cerrado sesión correctamente.', 'success');
}

redirect(SITE_URL . 'index.php');
?>

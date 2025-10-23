<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Validar acceso de administrador
requireAdmin();

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

$success = '';
$error = '';

//actualización de perfil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombres = sanitizeInput($_POST['nombres']);
    $apellidos = sanitizeInput($_POST['apellidos']);
    $telefono = sanitizeInput($_POST['telefono']);
    $email = sanitizeInput($_POST['email']);
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // validar datos basicos
    if (empty($nombres) || empty($apellidos) || empty($email)) {
        $error = 'El nombre, apellidos y correo son obligatorios';
    }
    
    //  datos actuales
    $query = "SELECT * FROM usuarios WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // cerificar si el email ya esta en uso
    if (empty($error) && $email != $user['email']) {
        $check_query = "SELECT id FROM usuarios WHERE email = :email AND id != :id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':email', $email);
        $check_stmt->bindParam(':id', $user_id);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            $error = 'Este correo electrónico ya está en uso';
        }
    }
    
    if (empty($error)) {
        // actualizar informacion basica
        $update_query = "UPDATE usuarios SET nombres = :nombres, apellidos = :apellidos, telefono = :telefono, email = :email WHERE id = :id";
        $update_stmt = $db->prepare($update_query);
        $update_stmt->bindParam(':nombres', $nombres);
        $update_stmt->bindParam(':apellidos', $apellidos);
        $update_stmt->bindParam(':telefono', $telefono);
        $update_stmt->bindParam(':email', $email);
        $update_stmt->bindParam(':id', $user_id);
        
        if ($update_stmt->execute()) {
            $_SESSION['user_name'] = $nombres . ' ' . $apellidos;
            $_SESSION['user_email'] = $email;
            $success = 'Perfil actualizado exitosamente';
            
            // Actualizar contraseña si se proporciono
            if (!empty($current_password) && !empty($new_password)) {
                if (password_verify($current_password, $user['password'])) {
                    if ($new_password === $confirm_password) {
                        if (strlen($new_password) >= 6) {
                            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $pass_query = "UPDATE usuarios SET password = :password WHERE id = :id";
                            $pass_stmt = $db->prepare($pass_query);
                            $pass_stmt->bindParam(':password', $hashed_password);
                            $pass_stmt->bindParam(':id', $user_id);
                            $pass_stmt->execute();
                            $success .= ' y contraseña actualizada';
                        } else {
                            $error = 'La nueva contraseña debe tener al menos 6 caracteres';
                        }
                    } else {
                        $error = 'Las contraseñas nuevas no coinciden';
                    }
                } else {
                    $error = 'La contraseña actual es incorrecta';
                }
            }
        } else {
            $error = 'Error al actualizar el perfil';
        }
    }
}

// obtener datos del usuario
$query = "SELECT * FROM usuarios WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$pageTitle = 'Editar Perfil - Admin';
require_once '../includes/header.php';
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                <h1 class="h3 mb-0">
                    <i class="fas fa-user-shield"></i> Editar Perfil de Administrador
                </h1>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <h5 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-user"></i> Información Personal
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombres" class="form-label">
                                <i class="fas fa-user"></i> Nombres
                            </label>
                            <input type="text" id="nombres" name="nombres" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['nombres']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellidos" class="form-label">
                                <i class="fas fa-user"></i> Apellidos
                            </label>
                            <input type="text" id="apellidos" name="apellidos" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['apellidos']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="telefono" class="form-label">
                            <i class="fas fa-phone"></i> Teléfono
                        </label>
                        <input type="tel" id="telefono" name="telefono" class="form-control" 
                               value="<?php echo htmlspecialchars($user['telefono'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Correo Electrónico
                        </label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-user-tag"></i> Rol
                        </label>
                        <input type="text" class="form-control" value="Administrador" disabled>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-key"></i> Cambiar Contraseña (Opcional)
                    </h5>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Deja estos campos vacíos si no deseas cambiar tu contraseña
                    </div>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">
                            <i class="fas fa-lock"></i> Contraseña Actual
                        </label>
                        <input type="password" id="current_password" name="current_password" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">
                            <i class="fas fa-key"></i> Nueva Contraseña
                        </label>
                        <input type="password" id="new_password" name="new_password" class="form-control" minlength="6">
                        <small class="form-text text-muted">Mínimo 6 caracteres</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">
                            <i class="fas fa-key"></i> Confirmar Nueva Contraseña
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6">
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

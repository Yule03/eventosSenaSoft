<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // RF11: Campos obligatorios
    $nombres = sanitizeInput($_POST['nombres']);
    $apellidos = sanitizeInput($_POST['apellidos']);
    $tipo_documento = sanitizeInput($_POST['tipo_documento']);
    $numero_documento = sanitizeInput($_POST['numero_documento']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $telefono = !empty($_POST['telefono']) ? sanitizeInput($_POST['telefono']) : null;
    
    // Validaciones
    if (empty($nombres) || empty($apellidos) || empty($tipo_documento) || empty($numero_documento) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Por favor, complete todos los campos obligatorios';
    } elseif ($password !== $confirm_password) {
        $error = 'Las contraseñas no coinciden';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        // Verificar si email ya existe
        $query = "SELECT id FROM usuarios WHERE email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $error = 'Este correo electrónico ya está registrado';
        } else {
            // Verificar si número de documento ya existe
            $query = "SELECT id FROM usuarios WHERE numero_documento = :numero_documento";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':numero_documento', $numero_documento);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $error = 'Este número de documento ya está registrado';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $query = "INSERT INTO usuarios (nombres, apellidos, tipo_documento, numero_documento, telefono, email, password, rol, fecha_registro) 
                          VALUES (:nombres, :apellidos, :tipo_documento, :numero_documento, :telefono, :email, :password, 'user', NOW())";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':nombres', $nombres);
                $stmt->bindParam(':apellidos', $apellidos);
                $stmt->bindParam(':tipo_documento', $tipo_documento);
                $stmt->bindParam(':numero_documento', $numero_documento);
                $stmt->bindParam(':telefono', $telefono);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $hashed_password);
                
                if ($stmt->execute()) {
                    $success = 'Registro exitoso. Ya puedes iniciar sesión.';
                } else {
                    $error = 'Error al registrar el usuario';
                }
            }
        }
    }
}

$pageTitle = 'Registrarse';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <i class="fas fa-user-plus"></i>
                <h2>Crear Cuenta</h2>
                <p>Regístrate para acceder al sistema</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombres" class="form-label">
                                <i class="fas fa-user"></i> Nombres <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nombres" name="nombres" class="form-control" 
                                   value="<?php echo isset($_POST['nombres']) ? htmlspecialchars($_POST['nombres']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="apellidos" class="form-label">
                                <i class="fas fa-user"></i> Apellidos <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="apellidos" name="apellidos" class="form-control" 
                                   value="<?php echo isset($_POST['apellidos']) ? htmlspecialchars($_POST['apellidos']) : ''; ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tipo_documento" class="form-label">
                                <i class="fas fa-id-card"></i> Tipo de Documento <span class="text-danger">*</span>
                            </label>
                            <select id="tipo_documento" name="tipo_documento" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="CC" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento']=='CC')?'selected':''; ?>>Cédula de Ciudadanía</option>
                                <option value="CE" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento']=='CE')?'selected':''; ?>>Cédula de Extranjería</option>
                                <option value="TI" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento']=='TI')?'selected':''; ?>>Tarjeta de Identidad</option>
                                <option value="PAS" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento']=='PAS')?'selected':''; ?>>Pasaporte</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="numero_documento" class="form-label">
                                <i class="fas fa-hashtag"></i> Número de Documento <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="numero_documento" name="numero_documento" class="form-control" 
                                   value="<?php echo isset($_POST['numero_documento']) ? htmlspecialchars($_POST['numero_documento']) : ''; ?>" 
                                   pattern="[0-9]{6,15}" title="Solo números, entre 6 y 15 dígitos" required>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i> Correo Electrónico <span class="text-danger">*</span>
                    </label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="telefono" class="form-label">
                        <i class="fas fa-phone"></i> Teléfono <small class="text-muted">(Opcional)</small>
                    </label>
                    <input type="tel" id="telefono" name="telefono" class="form-control" 
                           value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>" 
                           pattern="[0-9]{7,15}" title="Solo números, entre 7 y 15 dígitos">
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> Contraseña <span class="text-danger">*</span>
                    </label>
                    <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                    <small class="text-muted">Mínimo 6 caracteres</small>
                </div>
                
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">
                        <i class="fas fa-lock"></i> Confirmar Contraseña <span class="text-danger">*</span>
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-3">
                    <i class="fas fa-user-plus"></i> Registrarse
                </button>
            </form>
            
            <div class="auth-footer">
                <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                <p><a href="eventos.php">Volver al inicio</a></p>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

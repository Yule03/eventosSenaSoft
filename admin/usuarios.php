<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Handle activation/deactivation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_status'])) {
    $user_id = intval($_POST['user_id']);
    $new_status = intval($_POST['new_status']);
    
    $query = "UPDATE usuarios SET activo = :activo WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':activo', $new_status);
    $stmt->bindParam(':id', $user_id);
    
    if ($stmt->execute()) {
        setFlashMessage('Estado del usuario actualizado', 'success');
    } else {
        setFlashMessage('Error al actualizar el estado', 'danger');
    }
    redirect(SITE_URL . 'admin/usuarios.php');
}

// Get all users
$query = "SELECT * FROM usuarios ORDER BY fecha_registro DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Gestión de Usuarios';
require_once '../includes/header.php';
?>

<div class="admin-content">
    <div class="content-header">
        <h1><i class="fas fa-users"></i> Gestión de Usuarios</h1>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha Registro</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo $usuario['id']; ?></td>
                        <td><?php echo htmlspecialchars($usuario['nombres'] . ' ' . $usuario['apellidos']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $usuario['rol'] == 'admin' ? 'danger' : 'info'; ?>">
                                <?php echo ucfirst($usuario['rol']); ?>
                            </span>
                        </td>
                        <td><?php echo formatDate($usuario['fecha_registro']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $usuario['activo'] ? 'success' : 'secondary'; ?>">
                                <?php echo $usuario['activo'] ? 'Activo' : 'Inactivo'; ?>
                            </span>
                        </td>
                        <td class="actions">
                            <?php if ($usuario['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="toggle_status" value="1">
                                    <input type="hidden" name="user_id" value="<?php echo $usuario['id']; ?>">
                                    <input type="hidden" name="new_status" value="<?php echo $usuario['activo'] ? 0 : 1; ?>">
                                    <button type="submit" class="btn btn-sm btn-<?php echo $usuario['activo'] ? 'warning' : 'success'; ?>">
                                        <i class="fas fa-<?php echo $usuario['activo'] ? 'ban' : 'check'; ?>"></i>
                                        <?php echo $usuario['activo'] ? 'Desactivar' : 'Activar'; ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

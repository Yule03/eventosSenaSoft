<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $codigo_localidad = sanitizeInput($_POST['codigo_localidad']);
                $nombre_localidad = sanitizeInput($_POST['nombre_localidad']);
                $descripcion = sanitizeInput($_POST['descripcion']);
                
                $query = "INSERT INTO localidades (codigo_localidad, nombre_localidad, descripcion) 
                          VALUES (:codigo_localidad, :nombre_localidad, :descripcion)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':codigo_localidad', $codigo_localidad);
                $stmt->bindParam(':nombre_localidad', $nombre_localidad);
                $stmt->bindParam(':descripcion', $descripcion);
                
                if ($stmt->execute()) {
                    setFlashMessage('Localidad creada exitosamente', 'success');
                } else {
                    setFlashMessage('Error al crear la localidad', 'danger');
                }
                redirect(SITE_URL . 'admin/localidades.php');
                break;
                
            case 'update':
                $id = intval($_POST['id']);
                $codigo_localidad = sanitizeInput($_POST['codigo_localidad']);
                $nombre_localidad = sanitizeInput($_POST['nombre_localidad']);
                $descripcion = sanitizeInput($_POST['descripcion']);
                
                $query = "UPDATE localidades SET 
                          codigo_localidad = :codigo_localidad,
                          nombre_localidad = :nombre_localidad, 
                          descripcion = :descripcion
                          WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':codigo_localidad', $codigo_localidad);
                $stmt->bindParam(':nombre_localidad', $nombre_localidad);
                $stmt->bindParam(':descripcion', $descripcion);
                $stmt->bindParam(':id', $id);
                
                if ($stmt->execute()) {
                    setFlashMessage('Localidad actualizada exitosamente', 'success');
                } else {
                    setFlashMessage('Error al actualizar la localidad', 'danger');
                }
                redirect(SITE_URL . 'admin/localidades.php');
                break;
                
            case 'delete':
                $id = intval($_POST['id']);
                $query = "DELETE FROM localidades WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $id);
                
                if ($stmt->execute()) {
                    setFlashMessage('Localidad eliminada exitosamente', 'success');
                } else {
                    setFlashMessage('Error al eliminar la localidad', 'danger');
                }
                redirect(SITE_URL . 'admin/localidades.php');
                break;
        }
    }
}

$query = "SELECT * FROM localidades ORDER BY nombre_localidad ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$localidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Gestión de Localidades';
require_once '../includes/header.php';
?>

<div class="admin-content">
    <div class="content-header">
        <h1><i class="fas fa-ticket-alt"></i> Gestión de Localidades</h1>
        <button class="btn btn-primary" onclick="openModal('createModal')">
            <i class="fas fa-plus"></i> Nueva Localidad
        </button>
    </div>
    
    <div class="localidades-grid">
        <?php foreach ($localidades as $localidad): ?>
            <div class="localidad-card">
                <div class="localidad-header">
                    <h3><?php echo htmlspecialchars($localidad['nombre_localidad']); ?></h3>
                    <span class="codigo"><?php echo htmlspecialchars($localidad['codigo_localidad']); ?></span>
                </div>
                <div class="localidad-body">
                    <p><?php echo htmlspecialchars($localidad['descripcion']); ?></p>
                </div>
                <div class="localidad-footer">
                    <button class="btn btn-sm btn-info" onclick='editLocalidad(<?php echo json_encode($localidad); ?>)'>
                        <i class="fas fa-edit"></i> Editar
                    </button>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar esta localidad?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $localidad['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (count($localidades) == 0): ?>
        <p class="empty-message">No hay localidades registradas.</p>
    <?php endif; ?>
</div>

<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nueva Localidad</h2>
            <span class="close" onclick="closeModal('createModal')">&times;</span>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="create">
            
            <div class="form-group">
                <label>Código de Localidad</label>
                <input type="text" name="codigo_localidad" class="form-control" placeholder="Ej: VIP001, PREF01, GEN001" required>
                <small class="form-text text-muted">Código único para identificar la localidad</small>
            </div>
            
            <div class="form-group">
                <label>Nombre de la Localidad</label>
                <input type="text" name="nombre_localidad" class="form-control" placeholder="Ej: VIP, Preferencial, General" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3" placeholder="Descripción de la localidad"></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear Localidad</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Localidad</h2>
            <span class="close" onclick="closeModal('editModal')">&times;</span>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="form-group">
                <label>Código de Localidad</label>
                <input type="text" name="codigo_localidad" id="edit_codigo_localidad" class="form-control" required>
                <small class="form-text text-muted">Código único para identificar la localidad</small>
            </div>
            
            <div class="form-group">
                <label>Nombre de la Localidad</label>
                <input type="text" name="nombre_localidad" id="edit_nombre_localidad" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar Localidad</button>
            </div>
        </form>
    </div>
</div>

<script>
function editLocalidad(localidad) {
    document.getElementById('edit_id').value = localidad.id;
    document.getElementById('edit_codigo_localidad').value = localidad.codigo_localidad;
    document.getElementById('edit_nombre_localidad').value = localidad.nombre_localidad;
    document.getElementById('edit_descripcion').value = localidad.descripcion;
    openModal('editModal');
}
</script>

<?php require_once '../includes/footer.php'; ?>

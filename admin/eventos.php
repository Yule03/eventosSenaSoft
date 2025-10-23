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
                $nombre = sanitizeInput($_POST['nombre']);
                $descripcion = sanitizeInput($_POST['descripcion']);
                $fecha_inicio = $_POST['fecha_inicio'];
                $fecha_fin = $_POST['fecha_fin'];
                $municipio = sanitizeInput($_POST['municipio']);
                $departamento = sanitizeInput($_POST['departamento']);
                $lugar = sanitizeInput($_POST['lugar']);
                $estado = sanitizeInput($_POST['estado']);
                
                $imagen = '';
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                    $imagen = uploadImage($_FILES['imagen'], 'events');
                }
                
                $query = "INSERT INTO eventos (nombre, descripcion, fecha_inicio, fecha_fin, municipio, departamento, lugar, estado, imagen) 
                          VALUES (:nombre, :descripcion, :fecha_inicio, :fecha_fin, :municipio, :departamento, :lugar, :estado, :imagen)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':descripcion', $descripcion);
                $stmt->bindParam(':fecha_inicio', $fecha_inicio);
                $stmt->bindParam(':fecha_fin', $fecha_fin);
                $stmt->bindParam(':municipio', $municipio);
                $stmt->bindParam(':departamento', $departamento);
                $stmt->bindParam(':lugar', $lugar);
                $stmt->bindParam(':estado', $estado);
                $stmt->bindParam(':imagen', $imagen);
                
                if ($stmt->execute()) {
                    setFlashMessage('Evento creado exitosamente', 'success');
                } else {
                    setFlashMessage('Error al crear el evento', 'danger');
                }
                redirect(SITE_URL . 'admin/eventos.php');
                break;
                
            case 'update':
                $id = intval($_POST['id']);
                $nombre = sanitizeInput($_POST['nombre']);
                $descripcion = sanitizeInput($_POST['descripcion']);
                $fecha_inicio = $_POST['fecha_inicio'];
                $fecha_fin = $_POST['fecha_fin'];
                $municipio = sanitizeInput($_POST['municipio']);
                $departamento = sanitizeInput($_POST['departamento']);
                $lugar = sanitizeInput($_POST['lugar']);
                $estado = sanitizeInput($_POST['estado']);
                
                $imagen_update = '';
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                    $new_imagen = uploadImage($_FILES['imagen'], 'events');
                    if ($new_imagen) {
                        $imagen_update = ", imagen = :imagen";
                    }
                }
                
                $query = "UPDATE eventos SET 
                          nombre = :nombre, 
                          descripcion = :descripcion, 
                          fecha_inicio = :fecha_inicio,
                          fecha_fin = :fecha_fin,
                          municipio = :municipio,
                          departamento = :departamento,
                          lugar = :lugar, 
                          estado = :estado 
                          $imagen_update 
                          WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':descripcion', $descripcion);
                $stmt->bindParam(':fecha_inicio', $fecha_inicio);
                $stmt->bindParam(':fecha_fin', $fecha_fin);
                $stmt->bindParam(':municipio', $municipio);
                $stmt->bindParam(':departamento', $departamento);
                $stmt->bindParam(':lugar', $lugar);
                $stmt->bindParam(':estado', $estado);
                $stmt->bindParam(':id', $id);
                
                if (!empty($imagen_update)) {
                    $stmt->bindParam(':imagen', $new_imagen);
                }
                
                if ($stmt->execute()) {
                    setFlashMessage('Evento actualizado exitosamente', 'success');
                } else {
                    setFlashMessage('Error al actualizar el evento', 'danger');
                }
                redirect(SITE_URL . 'admin/eventos.php');
                break;
                
            case 'delete':
                $id = intval($_POST['id']);
                $query = "DELETE FROM eventos WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $id);
                
                if ($stmt->execute()) {
                    setFlashMessage('Evento eliminado exitosamente', 'success');
                } else {
                    setFlashMessage('Error al eliminar el evento', 'danger');
                }
                redirect(SITE_URL . 'admin/eventos.php');
                break;
        }
    }
}

$query = "SELECT * FROM eventos ORDER BY fecha_inicio DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Gestión de Eventos';
require_once '../includes/header.php';
?>

<div class="admin-content">
    <div class="content-header">
        <h1><i class="fas fa-calendar-alt"></i> Gestión de Eventos</h1>
        <button class="btn btn-primary" onclick="openModal('createModal')">
            <i class="fas fa-plus"></i> Nuevo Evento
        </button>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Fecha Inicio</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eventos as $evento): ?>
                    <tr>
                        <td><?php echo $evento['id']; ?></td>
                        <td>
                            <?php if (!empty($evento['imagen'])): ?>
                                <img src="<?php echo SITE_URL . 'uploads/' . $evento['imagen']; ?>" 
                                     alt="<?php echo htmlspecialchars($evento['nombre']); ?>" 
                                     class="table-img">
                            <?php else: ?>
                                <i class="fas fa-image fa-2x"></i>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($evento['nombre']); ?></td>
                        <td><?php echo formatDateTime($evento['fecha_inicio']); ?></td>
                        <td><?php echo htmlspecialchars($evento['municipio'] . ', ' . $evento['departamento']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $evento['estado']; ?>">
                                <?php echo ucfirst($evento['estado']); ?>
                            </span>
                        </td>
                        <td class="actions">
                            <button class="btn btn-sm btn-info" onclick='editEvento(<?php echo json_encode($evento); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este evento?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $evento['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <a href="evento_artistas.php?evento_id=<?php echo $evento['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-microphone"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nuevo Evento</h2>
            <span class="close" onclick="closeModal('createModal')">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            
            <div class="form-group">
                <label>Nombre del Evento</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="4" required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Fecha y Hora de Inicio</label>
                    <input type="datetime-local" name="fecha_inicio" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Fecha y Hora de Fin</label>
                    <input type="datetime-local" name="fecha_fin" class="form-control" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Municipio</label>
                    <input type="text" name="municipio" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Departamento</label>
                    <input type="text" name="departamento" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Lugar Específico</label>
                <input type="text" name="lugar" class="form-control" placeholder="Ej: Estadio Azteca, Teatro Metropolitan" required>
            </div>
            
            <div class="form-group">
                <label>Estado</label>
                <select name="estado" class="form-control" required>
                    <option value="activo">Activo</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="finalizado">Finalizado</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Imagen</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear Evento</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Evento</h2>
            <span class="close" onclick="closeModal('editModal')">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="form-group">
                <label>Nombre del Evento</label>
                <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="4" required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Fecha y Hora de Inicio</label>
                    <input type="datetime-local" name="fecha_inicio" id="edit_fecha_inicio" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Fecha y Hora de Fin</label>
                    <input type="datetime-local" name="fecha_fin" id="edit_fecha_fin" class="form-control" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Municipio</label>
                    <input type="text" name="municipio" id="edit_municipio" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Departamento</label>
                    <input type="text" name="departamento" id="edit_departamento" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Lugar Específico</label>
                <input type="text" name="lugar" id="edit_lugar" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Estado</label>
                <select name="estado" id="edit_estado" class="form-control" required>
                    <option value="activo">Activo</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="finalizado">Finalizado</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Nueva Imagen (opcional)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar Evento</button>
            </div>
        </form>
    </div>
</div>

<script>
function editEvento(evento) {
    document.getElementById('edit_id').value = evento.id;
    document.getElementById('edit_nombre').value = evento.nombre;
    document.getElementById('edit_descripcion').value = evento.descripcion;
    document.getElementById('edit_fecha_inicio').value = evento.fecha_inicio.replace(' ', 'T');
    document.getElementById('edit_fecha_fin').value = evento.fecha_fin.replace(' ', 'T');
    document.getElementById('edit_municipio').value = evento.municipio;
    document.getElementById('edit_departamento').value = evento.departamento;
    document.getElementById('edit_lugar').value = evento.lugar;
    document.getElementById('edit_estado').value = evento.estado;
    openModal('editModal');
}
</script>

<?php require_once '../includes/footer.php'; ?>

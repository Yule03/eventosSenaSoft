<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $evento_id = intval($_POST['evento_id']);
            $localidad_id = intval($_POST['localidad_id']);
            $valor_boleta = floatval($_POST['valor_boleta']);
            $cantidad_disponible = intval($_POST['cantidad_disponible']);
            
            $check_query = "SELECT id FROM evento_localidades WHERE evento_id = :evento_id AND localidad_id = :localidad_id";
            $check_stmt = $db->prepare($check_query);
            $check_stmt->bindParam(':evento_id', $evento_id);
            $check_stmt->bindParam(':localidad_id', $localidad_id);
            $check_stmt->execute();
            
            if ($check_stmt->rowCount() > 0) {
                $error = 'Esta localidad ya está asignada a este evento';
            } else {
                $query = "INSERT INTO evento_localidades (evento_id, localidad_id, valor_boleta, cantidad_disponible) 
                          VALUES (:evento_id, :localidad_id, :valor_boleta, :cantidad_disponible)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':evento_id', $evento_id);
                $stmt->bindParam(':localidad_id', $localidad_id);
                $stmt->bindParam(':valor_boleta', $valor_boleta);
                $stmt->bindParam(':cantidad_disponible', $cantidad_disponible);
                
                if ($stmt->execute()) {
                    $success = 'Boletería asignada exitosamente';
                } else {
                    $error = 'Error al asignar boletería';
                }
            }
        } elseif ($_POST['action'] == 'update') {
            $id = intval($_POST['id']);
            $valor_boleta = floatval($_POST['valor_boleta']);
            $cantidad_disponible = intval($_POST['cantidad_disponible']);
            
            $query = "UPDATE evento_localidades SET valor_boleta = :valor_boleta, cantidad_disponible = :cantidad_disponible WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':valor_boleta', $valor_boleta);
            $stmt->bindParam(':cantidad_disponible', $cantidad_disponible);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                $success = 'Boletería actualizada exitosamente';
            } else {
                $error = 'Error al actualizar boletería';
            }
        } elseif ($_POST['action'] == 'delete') {
            $id = intval($_POST['id']);
            
            $query = "DELETE FROM evento_localidades WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                $success = 'Boletería eliminada exitosamente';
            } else {
                $error = 'Error al eliminar boletería';
            }
        }
    }
}

// Obtener eventos activos
$query_eventos = "SELECT id, nombre, fecha_inicio FROM eventos WHERE estado = 'activo' ORDER BY fecha_inicio";
$stmt_eventos = $db->prepare($query_eventos);
$stmt_eventos->execute();
$eventos = $stmt_eventos->fetchAll(PDO::FETCH_ASSOC);

// Obtener localidades
$query_localidades = "SELECT id, codigo_localidad, nombre_localidad FROM localidades ORDER BY nombre_localidad";
$stmt_localidades = $db->prepare($query_localidades);
$stmt_localidades->execute();
$localidades = $stmt_localidades->fetchAll(PDO::FETCH_ASSOC);

// Obtener boletería existente con información completa
$query_boleteria = "SELECT el.*, e.nombre as evento_nombre, l.codigo_localidad, l.nombre_localidad,
                    (el.cantidad_disponible - el.cantidad_vendida) as disponibles
                    FROM evento_localidades el
                    JOIN eventos e ON el.evento_id = e.id
                    JOIN localidades l ON el.localidad_id = l.id
                    ORDER BY e.fecha_inicio DESC, l.nombre_localidad";
$stmt_boleteria = $db->prepare($query_boleteria);
$stmt_boleteria->execute();
$boleterias = $stmt_boleteria->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Gestión de Boletería';
require_once '../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                <h1 class="h3 mb-0">
                    <i class="fas fa-ticket-alt"></i> Gestión de Boletería (RF2)
                </h1>
            </div>
            <div class="card-body">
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
                
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus"></i> Asignar Boletería a Evento
                </button>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Evento</th>
                                <th>Localidad</th>
                                <th>Código</th>
                                <th>Valor Boleta</th>
                                <th>Disponibles</th>
                                <th>Vendidas</th>
                                <th>Total</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($boleterias) > 0): ?>
                                <?php foreach ($boleterias as $boleteria): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($boleteria['evento_nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($boleteria['nombre_localidad']); ?></td>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($boleteria['codigo_localidad']); ?></span></td>
                                        <td>$<?php echo number_format($boleteria['valor_boleta'], 2); ?></td>
                                        <td><span class="badge bg-success"><?php echo $boleteria['disponibles']; ?></span></td>
                                        <td><span class="badge bg-info"><?php echo $boleteria['cantidad_vendida']; ?></span></td>
                                        <td><?php echo $boleteria['cantidad_disponible']; ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    onclick="editBoleteria(<?php echo $boleteria['id']; ?>, <?php echo $boleteria['valor_boleta']; ?>, <?php echo $boleteria['cantidad_disponible']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar esta boletería?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $boleteria['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No hay boletería asignada</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!--agregar -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Asignar Boletería</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="evento_id" class="form-label">Evento *</label>
                        <select name="evento_id" id="evento_id" class="form-select" required>
                            <option value="">Seleccione un evento...</option>
                            <?php foreach ($eventos as $evento): ?>
                                <option value="<?php echo $evento['id']; ?>">
                                    <?php echo htmlspecialchars($evento['nombre']) . ' - ' . formatDateTime($evento['fecha_inicio']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="localidad_id" class="form-label">Localidad *</label>
                        <select name="localidad_id" id="localidad_id" class="form-select" required>
                            <option value="">Seleccione una localidad...</option>
                            <?php foreach ($localidades as $localidad): ?>
                                <option value="<?php echo $localidad['id']; ?>">
                                    <?php echo htmlspecialchars($localidad['nombre_localidad']) . ' (' . $localidad['codigo_localidad'] . ')'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="valor_boleta" class="form-label">Valor de la Boleta *</label>
                        <input type="number" name="valor_boleta" id="valor_boleta" class="form-control" 
                               step="0.01" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cantidad_disponible" class="form-label">Cantidad Disponible *</label>
                        <input type="number" name="cantidad_disponible" id="cantidad_disponible" class="form-control" 
                               min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--editar -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Editar Boletería</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label for="edit_valor_boleta" class="form-label">Valor de la Boleta *</label>
                        <input type="number" name="valor_boleta" id="edit_valor_boleta" class="form-control" 
                               step="0.01" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_cantidad_disponible" class="form-label">Cantidad Disponible *</label>
                        <input type="number" name="cantidad_disponible" id="edit_cantidad_disponible" class="form-control" 
                               min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editBoleteria(id, valor, cantidad) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_valor_boleta').value = valor;
    document.getElementById('edit_cantidad_disponible').value = cantidad;
    
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}
</script>

<?php require_once '../includes/footer.php'; ?>

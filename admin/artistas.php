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
                $nombres = sanitizeInput($_POST['nombres']);
                $apellidos = sanitizeInput($_POST['apellidos']);
                $genero_musical = sanitizeInput($_POST['genero_musical']);
                $descripcion = sanitizeInput($_POST['descripcion']);
                $ciudad_natal = sanitizeInput($_POST['ciudad_natal']);
                
                $foto = '';
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                    $foto = uploadImage($_FILES['foto'], 'artists');
                }
                
                $query = "INSERT INTO artistas (nombres, apellidos, genero_musical, descripcion, ciudad_natal, foto) 
                          VALUES (:nombres, :apellidos, :genero_musical, :descripcion, :ciudad_natal, :foto)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':nombres', $nombres);
                $stmt->bindParam(':apellidos', $apellidos);
                $stmt->bindParam(':genero_musical', $genero_musical);
                $stmt->bindParam(':descripcion', $descripcion);
                $stmt->bindParam(':ciudad_natal', $ciudad_natal);
                $stmt->bindParam(':foto', $foto);
                
                if ($stmt->execute()) {
                    setFlashMessage('Artista creado exitosamente', 'success');
                } else {
                    setFlashMessage('Error al crear el artista', 'danger');
                }
                redirect(SITE_URL . 'admin/artistas.php');
                break;
                
            case 'update':
                $id = intval($_POST['id']);
                $nombres = sanitizeInput($_POST['nombres']);
                $apellidos = sanitizeInput($_POST['apellidos']);
                $genero_musical = sanitizeInput($_POST['genero_musical']);
                $descripcion = sanitizeInput($_POST['descripcion']);
                $ciudad_natal = sanitizeInput($_POST['ciudad_natal']);
                
                $foto_update = '';
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                    $new_foto = uploadImage($_FILES['foto'], 'artists');
                    if ($new_foto) {
                        $foto_update = ", foto = :foto";
                    }
                }
                
                $query = "UPDATE artistas SET 
                          nombres = :nombres, 
                          apellidos = :apellidos,
                          genero_musical = :genero_musical, 
                          descripcion = :descripcion, 
                          ciudad_natal = :ciudad_natal 
                          $foto_update 
                          WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':nombres', $nombres);
                $stmt->bindParam(':apellidos', $apellidos);
                $stmt->bindParam(':genero_musical', $genero_musical);
                $stmt->bindParam(':descripcion', $descripcion);
                $stmt->bindParam(':ciudad_natal', $ciudad_natal);
                $stmt->bindParam(':id', $id);
                
                if (!empty($foto_update)) {
                    $stmt->bindParam(':foto', $new_foto);
                }
                
                if ($stmt->execute()) {
                    setFlashMessage('Artista actualizado exitosamente', 'success');
                } else {
                    setFlashMessage('Error al actualizar el artista', 'danger');
                }
                redirect(SITE_URL . 'admin/artistas.php');
                break;
                
            case 'delete':
                $id = intval($_POST['id']);
                $query = "DELETE FROM artistas WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $id);
                
                if ($stmt->execute()) {
                    setFlashMessage('Artista eliminado exitosamente', 'success');
                } else {
                    setFlashMessage('Error al eliminar el artista', 'danger');
                }
                redirect(SITE_URL . 'admin/artistas.php');
                break;
        }
    }
}

$query = "SELECT * FROM artistas ORDER BY nombres ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$artistas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Gestión de Artistas';
require_once '../includes/header.php';
?>

<div class="admin-content">
    <div class="content-header">
        <h1><i class="fas fa-microphone"></i> Gestión de Artistas</h1>
        <button class="btn btn-primary" onclick="openModal('createModal')">
            <i class="fas fa-plus"></i> Nuevo Artista
        </button>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nombre Completo</th>
                    <th>Género Musical</th>
                    <th>Ciudad Natal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($artistas as $artista): ?>
                    <tr>
                        <td><?php echo $artista['id']; ?></td>
                        <td>
                            <?php if (!empty($artista['foto'])): ?>
                                <img src="<?php echo SITE_URL . 'uploads/' . $artista['foto']; ?>" 
                                     alt="<?php echo htmlspecialchars($artista['nombres'] . ' ' . $artista['apellidos']); ?>" 
                                     class="table-img">
                            <?php else: ?>
                                <i class="fas fa-user fa-2x"></i>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($artista['nombres'] . ' ' . $artista['apellidos']); ?></td>
                        <td><?php echo htmlspecialchars($artista['genero_musical']); ?></td>
                        <td><?php echo htmlspecialchars($artista['ciudad_natal']); ?></td>
                        <td class="actions">
                            <button class="btn btn-sm btn-info" onclick='editArtista(<?php echo json_encode($artista); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este artista?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $artista['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nuevo Artista</h2>
            <span class="close" onclick="closeModal('createModal')">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nombres</label>
                    <input type="text" name="nombres" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Género Musical</label>
                <input type="text" name="genero_musical" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="4"></textarea>
            </div>
            
            <div class="form-group">
                <label>Ciudad Natal</label>
                <input type="text" name="ciudad_natal" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Foto</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear Artista</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Artista</h2>
            <span class="close" onclick="closeModal('editModal')">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nombres</label>
                    <input type="text" name="nombres" id="edit_nombres" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" id="edit_apellidos" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Género Musical</label>
                <input type="text" name="genero_musical" id="edit_genero_musical" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="4"></textarea>
            </div>
            
            <div class="form-group">
                <label>Ciudad Natal</label>
                <input type="text" name="ciudad_natal" id="edit_ciudad_natal" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Nueva Foto (opcional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar Artista</button>
            </div>
        </form>
    </div>
</div>

<script>
function editArtista(artista) {
    document.getElementById('edit_id').value = artista.id;
    document.getElementById('edit_nombres').value = artista.nombres;
    document.getElementById('edit_apellidos').value = artista.apellidos;
    document.getElementById('edit_genero_musical').value = artista.genero_musical;
    document.getElementById('edit_descripcion').value = artista.descripcion;
    document.getElementById('edit_ciudad_natal').value = artista.ciudad_natal;
    openModal('editModal');
}
</script>

<?php require_once '../includes/footer.php'; ?>

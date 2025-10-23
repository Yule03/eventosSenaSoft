<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

$evento_id = isset($_GET['evento_id']) ? intval($_GET['evento_id']) : 0;

if ($evento_id == 0) {
    redirect(SITE_URL . 'admin/eventos.php');
}

$query = "SELECT * FROM eventos WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $evento_id);
$stmt->execute();
$evento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$evento) {
    redirect(SITE_URL . 'admin/eventos.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $artista_id = intval($_POST['artista_id']);
            
            $check_query = "SELECT id FROM evento_artistas WHERE evento_id = :evento_id AND artista_id = :artista_id";
            $check_stmt = $db->prepare($check_query);
            $check_stmt->bindParam(':evento_id', $evento_id);
            $check_stmt->bindParam(':artista_id', $artista_id);
            $check_stmt->execute();
            
            if ($check_stmt->rowCount() == 0) {
                $validate_query = "CALL sp_validar_horario_artista(:artista_id, :fecha_inicio, :fecha_fin, :evento_id, @conflicto)";
                $validate_stmt = $db->prepare($validate_query);
                $validate_stmt->bindParam(':artista_id', $artista_id);
                $validate_stmt->bindParam(':fecha_inicio', $evento['fecha_inicio']);
                $validate_stmt->bindParam(':fecha_fin', $evento['fecha_fin']);
                $validate_stmt->bindParam(':evento_id', $evento_id);
                $validate_stmt->execute();
                
                $result = $db->query("SELECT @conflicto as conflicto")->fetch(PDO::FETCH_ASSOC);
                
                if ($result['conflicto'] == 1) {
                    $conflict_query = "SELECT e.nombre, e.fecha_inicio, e.fecha_fin 
                                      FROM evento_artistas ea 
                                      JOIN eventos e ON ea.evento_id = e.id 
                                      WHERE ea.artista_id = :artista_id 
                                      AND e.id != :evento_id 
                                      AND (
                                          (:fecha_inicio BETWEEN e.fecha_inicio AND e.fecha_fin)
                                          OR (:fecha_fin BETWEEN e.fecha_inicio AND e.fecha_fin)
                                          OR (e.fecha_inicio BETWEEN :fecha_inicio2 AND :fecha_fin2)
                                      )
                                      LIMIT 1";
                    $conflict_stmt = $db->prepare($conflict_query);
                    $conflict_stmt->bindParam(':artista_id', $artista_id);
                    $conflict_stmt->bindParam(':evento_id', $evento_id);
                    $conflict_stmt->bindParam(':fecha_inicio', $evento['fecha_inicio']);
                    $conflict_stmt->bindParam(':fecha_fin', $evento['fecha_fin']);
                    $conflict_stmt->bindParam(':fecha_inicio2', $evento['fecha_inicio']);
                    $conflict_stmt->bindParam(':fecha_fin2', $evento['fecha_fin']);
                    $conflict_stmt->execute();
                    $conflicting_event = $conflict_stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $message = 'El artista ya tiene un evento programado en ese horario.';
                    if ($conflicting_event) {
                        $message .= ' Conflicto con: "' . htmlspecialchars($conflicting_event['nombre']) . '" (' . 
                                   date('d/m/Y H:i', strtotime($conflicting_event['fecha_inicio'])) . ' - ' . 
                                   date('d/m/Y H:i', strtotime($conflicting_event['fecha_fin'])) . ')';
                    }
                    setFlashMessage($message, 'danger');
                } else {
                    $query = "INSERT INTO evento_artistas (evento_id, artista_id) VALUES (:evento_id, :artista_id)";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':evento_id', $evento_id);
                    $stmt->bindParam(':artista_id', $artista_id);
                    
                    if ($stmt->execute()) {
                        setFlashMessage('Artista asignado al evento exitosamente', 'success');
                    } else {
                        setFlashMessage('Error al asignar el artista', 'danger');
                    }
                }
            } else {
                setFlashMessage('Este artista ya está asignado a este evento', 'warning');
            }
        } elseif ($_POST['action'] == 'remove') {
            $id = intval($_POST['id']);
            $query = "DELETE FROM evento_artistas WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                setFlashMessage('Artista removido del evento exitosamente', 'success');
            } else {
                setFlashMessage('Error al remover el artista', 'danger');
            }
        }
        redirect(SITE_URL . 'admin/evento_artistas.php?evento_id=' . $evento_id);
    }
}

$query = "SELECT ea.id as asignacion_id, a.* 
          FROM evento_artistas ea 
          JOIN artistas a ON ea.artista_id = a.id 
          WHERE ea.evento_id = :evento_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':evento_id', $evento_id);
$stmt->execute();
$artistas_asignados = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT * FROM artistas 
          WHERE id NOT IN (SELECT artista_id FROM evento_artistas WHERE evento_id = :evento_id)
          ORDER BY nombres ASC";
$stmt = $db->prepare($query);
$stmt->bindParam(':evento_id', $evento_id);
$stmt->execute();
$artistas_disponibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Artistas del Evento';
require_once '../includes/header.php';
?>

<div class="admin-content">
    <div class="content-header">
        <h1><i class="fas fa-microphone"></i> Artistas del Evento: <?php echo htmlspecialchars($evento['nombre']); ?></h1>
        <a href="eventos.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Eventos
        </a>
    </div>
    
    <div class="event-artists-container">
        <div class="assigned-artists">
            <h2>Artistas Asignados</h2>
            <?php if (count($artistas_asignados) > 0): ?>
                <div class="artists-grid">
                    <?php foreach ($artistas_asignados as $artista): ?>
                        <div class="artist-card">
                            <?php if (!empty($artista['foto'])): ?>
                                <img src="<?php echo SITE_URL . 'uploads/' . $artista['foto']; ?>" 
                                     alt="<?php echo htmlspecialchars($artista['nombre']); ?>">
                            <?php else: ?>
                                <div class="artist-placeholder">
                                    <i class="fas fa-user fa-3x"></i>
                                </div>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($artista['nombres'] . ' ' . $artista['apellidos']); ?></h3>
                            <p><?php echo htmlspecialchars($artista['genero_musical']); ?></p>
                            <form method="POST" onsubmit="return confirm('¿Remover este artista del evento?');">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="id" value="<?php echo $artista['asignacion_id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-times"></i> Remover
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-message">No hay artistas asignados a este evento.</p>
            <?php endif; ?>
        </div>
        
        <div class="available-artists">
            <h2>Artistas Disponibles</h2>
            <?php if (count($artistas_disponibles) > 0): ?>
                <div class="artists-grid">
                    <?php foreach ($artistas_disponibles as $artista): ?>
                        <div class="artist-card">
                            <?php if (!empty($artista['foto'])): ?>
                                <img src="<?php echo SITE_URL . 'uploads/' . $artista['foto']; ?>" 
                                     alt="<?php echo htmlspecialchars($artista['nombre']); ?>">
                            <?php else: ?>
                                <div class="artist-placeholder">
                                    <i class="fas fa-user fa-3x"></i>
                                </div>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($artista['nombres'] . ' ' . $artista['apellidos']); ?></h3>
                            <p><?php echo htmlspecialchars($artista['genero_musical']); ?></p>
                            <form method="POST">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="artista_id" value="<?php echo $artista['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus"></i> Asignar
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-message">Todos los artistas están asignados a este evento.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

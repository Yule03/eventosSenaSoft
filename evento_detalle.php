<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$evento_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($evento_id == 0) {
    redirect(SITE_URL . 'eventos.php');
}

// Get event details
$query = "SELECT * FROM eventos WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $evento_id);
$stmt->execute();
$evento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$evento) {
    redirect(SITE_URL . 'eventos.php');
}

// Get artists for this event
$query = "SELECT a.* FROM artistas a 
          JOIN evento_artistas ea ON a.id = ea.artista_id 
          WHERE ea.evento_id = :evento_id
          ORDER BY a.nombres, a.apellidos";
$stmt = $db->prepare($query);
$stmt->bindParam(':evento_id', $evento_id);
$stmt->execute();
$artistas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// RF7: Get boletería disponible para este evento
$query = "SELECT el.*, l.codigo_localidad, l.nombre_localidad, l.descripcion,
          (el.cantidad_disponible - el.cantidad_vendida) as boletas_disponibles
          FROM evento_localidades el
          JOIN localidades l ON el.localidad_id = l.id
          WHERE el.evento_id = :evento_id
          ORDER BY el.valor_boleta DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':evento_id', $evento_id);
$stmt->execute();
$boleteria = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = $evento['nombre'];
require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <?php if (!empty($evento['imagen'])): ?>
                <img src="<?php echo SITE_URL . 'uploads/' . $evento['imagen']; ?>" 
                     class="card-img-top" style="max-height: 400px; object-fit: cover;"
                     alt="<?php echo htmlspecialchars($evento['nombre']); ?>">
            <?php endif; ?>
            
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h1 class="h2"><?php echo htmlspecialchars($evento['nombre']); ?></h1>
                    <span class="badge bg-<?php echo $evento['estado'] == 'activo' ? 'success' : ($evento['estado'] == 'cancelado' ? 'danger' : 'secondary'); ?> fs-5">
                        <?php echo ucfirst($evento['estado']); ?>
                    </span>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock fa-2x text-primary me-3"></i>
                            <div>
                                <small class="text-muted">Inicio</small>
                                <p class="mb-0 fw-bold"><?php echo formatDateTime($evento['fecha_inicio']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock fa-2x text-primary me-3"></i>
                            <div>
                                <small class="text-muted">Fin</small>
                                <p class="mb-0 fw-bold"><?php echo formatDateTime($evento['fecha_fin']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-3"></i>
                            <div>
                                <small class="text-muted">Ubicación</small>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($evento['municipio'] . ', ' . $evento['departamento']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-building fa-2x text-primary me-3"></i>
                            <div>
                                <small class="text-muted">Lugar</small>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($evento['lugar']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h5><i class="fas fa-info-circle"></i> Descripción</h5>
                <p class="text-muted"><?php echo nl2br(htmlspecialchars($evento['descripcion'])); ?></p>
            </div>
        </div>
        
        <?php if (count($artistas) > 0): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-microphone"></i> Artistas</h5>
            </div>
            <div class="card-body">
                <?php foreach ($artistas as $artista): ?>
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <?php if (!empty($artista['foto'])): ?>
                            <img src="<?php echo SITE_URL . 'uploads/' . $artista['foto']; ?>" 
                                 class="rounded-circle me-3" 
                                 style="width: 80px; height: 80px; object-fit: cover;"
                                 alt="<?php echo htmlspecialchars($artista['nombres'] . ' ' . $artista['apellidos']); ?>">
                        <?php else: ?>
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-user fa-2x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <div class="flex-grow-1">
                            <h6 class="mb-1"><?php echo htmlspecialchars($artista['nombres'] . ' ' . $artista['apellidos']); ?></h6>
                            <p class="mb-1 text-muted"><i class="fas fa-music"></i> <?php echo htmlspecialchars($artista['genero_musical']); ?></p>
                            <p class="mb-0 small text-muted"><i class="fas fa-map-pin"></i> <?php echo htmlspecialchars($artista['ciudad_natal']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <?php if (count($boleteria) > 0): ?>
        <div class="card shadow-sm mb-4 sticky-top" style="top: 80px;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-ticket-alt"></i> Boletas Disponibles</h5>
            </div>
            <div class="card-body">
                <?php foreach ($boleteria as $boleta): ?>
                    <div class="card mb-3 <?php echo $boleta['boletas_disponibles'] > 0 ? 'border-primary' : 'border-danger'; ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($boleta['nombre_localidad']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($boleta['codigo_localidad']); ?></small>
                                </div>
                                <?php if ($boleta['boletas_disponibles'] > 0): ?>
                                    <span class="badge bg-success"><?php echo $boleta['boletas_disponibles']; ?> disponibles</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Agotadas</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($boleta['descripcion'])): ?>
                                <p class="small text-muted mb-2"><?php echo htmlspecialchars($boleta['descripcion']); ?></p>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0 text-primary">$<?php echo number_format($boleta['valor_boleta'], 2); ?></span>
                                
                                <?php if ($evento['estado'] == 'activo' && $boleta['boletas_disponibles'] > 0): ?>
                                    <?php if (isLoggedIn()): ?>
                                        <a href="comprar.php?evento_id=<?php echo $evento_id; ?>&localidad_id=<?php echo $boleta['localidad_id']; ?>" 
                                           class="btn btn-primary btn-sm">
                                            <i class="fas fa-shopping-cart"></i> Comprar
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-warning btn-sm" 
                                           title="Debes iniciar sesión para comprar">
                                            <i class="fas fa-lock"></i> Login
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        No disponible
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if (!isLoggedIn()): ?>
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle"></i> 
                        <a href="login.php" class="alert-link">Inicia sesión</a> para comprar boletas
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> 
            <strong>Sin boletas asignadas</strong>
            <p class="mb-0 small">Este evento aún no tiene boletas disponibles para la venta.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="text-center mt-4 mb-4">
    <a href="eventos.php" class="btn btn-secondary btn-lg">
        <i class="fas fa-arrow-left"></i> Volver a Eventos
    </a>
</div>

<?php require_once 'includes/footer.php'; ?>

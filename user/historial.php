<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// RF12: Solo usuarios autenticados
requireLogin();

if (isAdmin()) {
    redirect(SITE_URL . 'admin/dashboard.php');
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Filtros
$filtro_evento = isset($_GET['evento']) ? sanitizeInput($_GET['evento']) : '';
$filtro_fecha = isset($_GET['fecha']) ? sanitizeInput($_GET['fecha']) : '';

// RF12: Obtener historial de compras
$query = "SELECT c.*, e.nombre as evento_nombre, e.fecha_inicio, e.lugar,
          l.nombre_localidad, l.codigo_localidad
          FROM compras c
          JOIN eventos e ON c.evento_id = e.id
          JOIN localidades l ON c.localidad_id = l.id
          WHERE c.usuario_id = :usuario_id";

// Aplicar filtros
if (!empty($filtro_evento)) {
    $query .= " AND e.nombre LIKE :evento";
}
if (!empty($filtro_fecha)) {
    $query .= " AND DATE(c.fecha_compra) = :fecha";
}

$query .= " ORDER BY c.fecha_compra DESC";

$stmt = $db->prepare($query);
$stmt->bindParam(':usuario_id', $user_id);

if (!empty($filtro_evento)) {
    $filtro_evento_like = '%' . $filtro_evento . '%';
    $stmt->bindParam(':evento', $filtro_evento_like);
}
if (!empty($filtro_fecha)) {
    $stmt->bindParam(':fecha', $filtro_fecha);
}

$stmt->execute();
$compras = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Historial de Compras';
require_once '../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                <h1 class="h3 mb-0">
                    <i class="fas fa-history"></i> Historial de Compras (RF12)
                </h1>
            </div>
            <div class="card-body">
                <!-- Filtros de búsqueda -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="GET" action="">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="mb-3 mb-md-0">
                                        <label for="evento" class="form-label">
                                            <i class="fas fa-search"></i> Buscar por evento
                                        </label>
                                        <input type="text" id="evento" name="evento" class="form-control" 
                                               placeholder="Nombre del evento..." 
                                               value="<?php echo htmlspecialchars($filtro_evento); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 mb-md-0">
                                        <label for="fecha" class="form-label">
                                            <i class="fas fa-calendar"></i> Filtrar por fecha
                                        </label>
                                        <input type="date" id="fecha" name="fecha" class="form-control" 
                                               value="<?php echo htmlspecialchars($filtro_fecha); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label d-none d-md-block">&nbsp;</label>
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-filter"></i> Filtrar
                                        </button>
                                        <a href="historial.php" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Limpiar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Lista de compras -->
                <?php if (count($compras) > 0): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Total de compras: <strong><?php echo count($compras); ?></strong>
                    </div>
                    
                    <?php foreach ($compras as $compra): ?>
                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="mb-0">
                                            <i class="fas fa-calendar-alt"></i> 
                                            <?php echo htmlspecialchars($compra['evento_nombre']); ?>
                                        </h5>
                                    </div>
                                    <div class="col-md-6 text-md-end">
                                        <?php 
                                        $badge_class = '';
                                        switch($compra['estado_transaccion']) {
                                            case 'exitosa': $badge_class = 'bg-success'; break;
                                            case 'cancelada': $badge_class = 'bg-danger'; break;
                                            case 'pendiente': $badge_class = 'bg-warning'; break;
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?> fs-6">
                                            <?php echo ucfirst($compra['estado_transaccion']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong><i class="fas fa-ticket-alt"></i> Localidad:</strong> 
                                            <?php echo htmlspecialchars($compra['nombre_localidad']); ?>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($compra['codigo_localidad']); ?></span>
                                        </p>
                                        <p class="mb-2">
                                            <strong><i class="fas fa-hashtag"></i> Cantidad de boletas:</strong> 
                                            <?php echo $compra['cantidad_boletas']; ?>
                                        </p>
                                        <p class="mb-2">
                                            <strong><i class="fas fa-dollar-sign"></i> Valor total:</strong> 
                                            <span class="text-success fs-5">$<?php echo number_format($compra['valor_total'], 2); ?></span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong><i class="fas fa-clock"></i> Fecha del evento:</strong> 
                                            <?php echo formatDateTime($compra['fecha_inicio']); ?>
                                        </p>
                                        <p class="mb-2">
                                            <strong><i class="fas fa-map-marker-alt"></i> Lugar:</strong> 
                                            <?php echo htmlspecialchars($compra['lugar']); ?>
                                        </p>
                                        <p class="mb-2">
                                            <strong><i class="fas fa-shopping-cart"></i> Fecha de compra:</strong> 
                                            <?php echo formatDateTime($compra['fecha_compra']); ?>
                                        </p>
                                        <p class="mb-0">
                                            <strong><i class="fas fa-credit-card"></i> Método de pago:</strong> 
                                            <?php echo htmlspecialchars($compra['metodo_pago']); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-shopping-basket fa-3x mb-3"></i>
                        <h5>No tienes compras registradas</h5>
                        <p class="mb-3">¡Explora nuestros eventos y compra tus boletas!</p>
                        <a href="<?php echo SITE_URL; ?>eventos.php" class="btn btn-primary">
                            <i class="fas fa-calendar-alt"></i> Ver Eventos Disponibles
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="mt-3 text-center">
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

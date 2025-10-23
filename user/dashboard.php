<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

if (isAdmin()) {
    redirect(SITE_URL . 'admin/dashboard.php');
}

$database = new Database();
$db = $database->getConnection();

// Get user info
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM usuarios WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener estadísticas
$query = "SELECT COUNT(*) as total FROM eventos WHERE estado = 'activo' AND fecha_inicio >= NOW()";
$stmt = $db->prepare($query);
$stmt->execute();
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener total de artistas
$query_artistas = "SELECT COUNT(*) as total FROM artistas";
$stmt_artistas = $db->prepare($query_artistas);
$stmt_artistas->execute();
$stats_artistas = $stmt_artistas->fetch(PDO::FETCH_ASSOC);

// Obtener total de compras del usuario
$query_compras = "SELECT COUNT(*) as total, IFNULL(SUM(valor_total), 0) as total_gastado FROM compras WHERE usuario_id = :user_id AND estado_transaccion = 'exitosa'";
$stmt_compras = $db->prepare($query_compras);
$stmt_compras->bindParam(':user_id', $user_id);
$stmt_compras->execute();
$stats_compras = $stmt_compras->fetch(PDO::FETCH_ASSOC);

// Obtener eventos recientes
$query_recientes = "SELECT * FROM eventos WHERE estado = 'activo' AND fecha_inicio >= NOW() ORDER BY fecha_inicio ASC LIMIT 3";
$stmt_recientes = $db->prepare($query_recientes);
$stmt_recientes->execute();
$eventos_proximos = $stmt_recientes->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Mi Cuenta';
require_once '../includes/header.php';
?>

<div class="user-dashboard">
    <h1><i class="fas fa-user"></i> Mi Cuenta</h1>
    
    <div class="welcome-box">
        <h2>Bienvenido, <?php echo htmlspecialchars($user['nombres'] . ' ' . $user['apellidos']); ?>!</h2>
        <p>Miembro desde: <?php echo formatDate($user['fecha_registro']); ?></p>
    </div>
    
    <div class="dashboard-grid">
        <div class="dashboard-card">
            <i class="fas fa-calendar-check fa-3x"></i>
            <h3><?php echo $stats['total']; ?></h3>
            <p>Eventos Disponibles</p>
            <a href="<?php echo SITE_URL; ?>eventos.php" class="btn btn-primary">Ver Eventos</a>
        </div>
        
        <div class="dashboard-card">
            <i class="fas fa-shopping-cart fa-3x"></i>
            <h3><?php echo $stats_compras['total']; ?></h3>
            <p>Mis Compras</p>
            <a href="historial.php" class="btn btn-primary">Ver Historial</a>
        </div>
        
        <div class="dashboard-card">
            <i class="fas fa-user-edit fa-3x"></i>
            <h3>Mi Perfil</h3>
            <p>Actualiza tu información</p>
            <a href="perfil.php" class="btn btn-primary">Editar Perfil</a>
        </div>
    </div>
    
    <?php if ($stats_compras['total'] > 0): ?>
    <div class="alert alert-success mb-4">
        <i class="fas fa-chart-line"></i> 
        <strong>Total gastado en compras:</strong> $<?php echo number_format($stats_compras['total_gastado'], 2); ?>
    </div>
    <?php endif; ?>
    
    <div class="user-info-section">
        <h2><i class="fas fa-calendar-alt"></i> Próximos Eventos</h2>
        <?php if (count($eventos_proximos) > 0): ?>
            <div class="events-grid">
                <?php foreach ($eventos_proximos as $evento): ?>
                    <div class="event-card">
                        <?php if (!empty($evento['imagen'])): ?>
                            <div class="event-image">
                                <img src="<?php echo SITE_URL . 'uploads/' . $evento['imagen']; ?>" 
                                     alt="<?php echo htmlspecialchars($evento['nombre']); ?>">
                            </div>
                        <?php else: ?>
                            <div class="event-image-placeholder">
                                <i class="fas fa-calendar-alt fa-3x"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="event-info">
                            <h3><?php echo htmlspecialchars($evento['nombre']); ?></h3>
                            <p class="event-date">
                                <i class="fas fa-clock"></i> 
                                <?php echo formatDateTime($evento['fecha_inicio']); ?>
                            </p>
                            <p class="event-location">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo htmlspecialchars($evento['lugar']); ?>
                            </p>
                            <a href="<?php echo SITE_URL; ?>evento_detalle.php?id=<?php echo $evento['id']; ?>" 
                               class="btn btn-primary btn-sm">
                                Ver Detalles
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty-message">No hay eventos próximos disponibles.</p>
        <?php endif; ?>
    </div>
    
    <div class="user-info-section">
        <h2><i class="fas fa-user-circle"></i> Información de la Cuenta</h2>
        <div class="info-grid">
            <div class="info-item">
                <strong><i class="fas fa-user"></i> Nombre:</strong>
                <p><?php echo htmlspecialchars($user['nombres'] . ' ' . $user['apellidos']); ?></p>
            </div>
            <div class="info-item">
                <strong><i class="fas fa-id-card"></i> Documento:</strong>
                <p><?php echo htmlspecialchars($user['tipo_documento'] . ': ' . $user['numero_documento']); ?></p>
            </div>
            <div class="info-item">
                <strong><i class="fas fa-phone"></i> Teléfono:</strong>
                <p><?php echo htmlspecialchars($user['telefono'] ?? 'No registrado'); ?></p>
            </div>
            <div class="info-item">
                <strong><i class="fas fa-envelope"></i> Email:</strong>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <div class="info-item">
                <strong><i class="fas fa-calendar"></i> Miembro desde:</strong>
                <p><?php echo formatDate($user['fecha_registro']); ?></p>
            </div>
            <div class="info-item">
                <strong><i class="fas fa-check-circle"></i> Estado:</strong>
                <p><span class="badge badge-success">Activo</span></p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

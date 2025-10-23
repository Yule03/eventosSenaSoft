<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM eventos WHERE estado = 'activo' AND fecha_inicio >= NOW() ORDER BY fecha_inicio ASC LIMIT 6";
$stmt = $db->prepare($query);
$stmt->execute();
$eventos_destacados = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Inicio';
require_once 'includes/header.php';
?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Bienvenido a <?php echo SITE_NAME; ?></h1>
        <p>Descubre los mejores eventos con tus artistas favoritos</p>
        <a href="eventos.php" class="btn btn-primary btn-lg">
            <i class="fas fa-calendar-check"></i> Ver Todos los Eventos
        </a>
    </div>
</div>

<div class="featured-section">
    <h2 class="section-title">Próximos Eventos</h2>
    
    <?php if (count($eventos_destacados) > 0): ?>
        <div class="events-grid">
            <?php foreach ($eventos_destacados as $evento): ?>
                <div class="event-card">
                    <?php if (!empty($evento['imagen'])): ?>
                        <div class="event-image">
                            <img src="<?php echo SITE_URL . 'uploads/' . $evento['imagen']; ?>" 
                                 alt="<?php echo htmlspecialchars($evento['nombre']); ?>">
                        </div>
                    <?php else: ?>
                        <div class="event-image-placeholder">
                            <i class="fas fa-calendar-alt fa-4x"></i>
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
                        <p class="event-description">
                            <?php echo substr(htmlspecialchars($evento['descripcion']), 0, 100) . '...'; ?>
                        </p>
                        <a href="evento_detalle.php?id=<?php echo $evento['id']; ?>" class="btn btn-primary">
                            Ver Detalles <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty-message">No hay eventos próximos disponibles.</p>
    <?php endif; ?>
</div>

<div class="features-section">
    <h2 class="section-title">¿Por qué elegirnos?</h2>
    <div class="features-grid">
        <div class="feature-card">
            <i class="fas fa-ticket-alt fa-3x"></i>
            <h3>Variedad de Localidades</h3>
            <p>Elige entre diferentes tipos de localidades según tu preferencia y presupuesto</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-star fa-3x"></i>
            <h3>Artistas de Calidad</h3>
            <p>Los mejores artistas nacionales e internacionales en un solo lugar</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-shield-alt fa-3x"></i>
            <h3>Compra Segura</h3>
            <p>Sistema seguro y confiable para tus reservaciones</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-mobile-alt fa-3x"></i>
            <h3>Fácil Acceso</h3>
            <p>Consulta eventos desde cualquier dispositivo en cualquier momento</p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

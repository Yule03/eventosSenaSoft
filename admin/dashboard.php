<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// estadísticas del sistema
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM eventos) as total_eventos,
    (SELECT COUNT(*) FROM eventos WHERE estado = 'activo') as eventos_activos,
    (SELECT COUNT(*) FROM artistas) as total_artistas,
    (SELECT COUNT(*) FROM localidades) as total_localidades,
    (SELECT COUNT(*) FROM usuarios WHERE rol = 'user') as total_usuarios";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

//eventos recientes
$events_query = "SELECT * FROM eventos ORDER BY created_at DESC LIMIT 5";
$events_stmt = $db->prepare($events_query);
$events_stmt->execute();
$recent_events = $events_stmt->fetchAll(PDO::FETCH_ASSOC);

// artistas recientes
$artists_query = "SELECT * FROM artistas ORDER BY id DESC LIMIT 5";
$artists_stmt = $db->prepare($artists_query);
$artists_stmt->execute();
$recent_artists = $artists_stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Panel de Administración';
require_once '../includes/header.php';
?>

<div class="admin-dashboard">
    <h1><i class="fas fa-tachometer-alt"></i> Panel de Administración</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_eventos']; ?></h3>
                <p>Eventos Totales</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-microphone"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_artistas']; ?></h3>
                <p>Artistas Registrados</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_localidades']; ?></h3>
                <p>Tipos de Localidades</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_usuarios']; ?></h3>
                <p>Usuarios Registrados</p>
            </div>
        </div>
    </div>
    
    <div class="admin-menu">
        <h2>Gestión del Sistema</h2>
        <div class="menu-grid">
            <a href="eventos.php" class="menu-item">
                <i class="fas fa-calendar-alt"></i>
                <h3>Eventos</h3>
                <p>Gestionar eventos</p>
            </a>
            
            <a href="boleteria.php" class="menu-item">
                <i class="fas fa-ticket-alt"></i>
                <h3>Boletería</h3>
                <p>Asignar localidades a eventos</p>
            </a>
            
            <a href="artistas.php" class="menu-item">
                <i class="fas fa-microphone"></i>
                <h3>Artistas</h3>
                <p>Gestionar artistas</p>
            </a>
            
            <a href="localidades.php" class="menu-item">
                <i class="fas fa-chair"></i>
                <h3>Localidades</h3>
                <p>Gestionar tipos de localidades</p>
            </a>
            
            <a href="usuarios.php" class="menu-item">
                <i class="fas fa-users"></i>
                <h3>Usuarios</h3>
                <p>Gestionar usuarios</p>
            </a>
        </div>
    </div>
    
    <div class="dashboard-sections">
        <div class="recent-events">
            <h2><i class="fas fa-clock"></i> Eventos Recientes</h2>
            <?php if (count($recent_events) > 0): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Fecha del Evento</th>
                                <th>Lugar</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_events as $event): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($event['nombre']); ?></td>
                                    <td><?php echo formatDateTime($event['fecha_inicio']); ?></td>
                                    <td><?php echo htmlspecialchars($event['lugar']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $event['estado']; ?>">
                                            <?php echo ucfirst($event['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="eventos.php" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-message">No hay eventos registrados.</p>
            <?php endif; ?>
        </div>
        
        <div class="recent-artists">
            <h2><i class="fas fa-microphone"></i> Artistas Recientes</h2>
            <?php if (count($recent_artists) > 0): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Género</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_artists as $artist): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($artist['nombres'] . ' ' . $artist['apellidos']); ?></td>
                                    <td><?php echo htmlspecialchars($artist['genero_musical']); ?></td>
                                    <td>
                                        <a href="artistas.php" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-message">No hay artistas registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

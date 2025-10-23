<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// RF7: Filtros avanzados de búsqueda
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$filter_estado = isset($_GET['estado']) ? sanitizeInput($_GET['estado']) : '';
$filter_fecha = isset($_GET['fecha']) ? sanitizeInput($_GET['fecha']) : '';
$filter_municipio = isset($_GET['municipio']) ? sanitizeInput($_GET['municipio']) : '';
$filter_departamento = isset($_GET['departamento']) ? sanitizeInput($_GET['departamento']) : '';

$query = "SELECT * FROM eventos WHERE 1=1";
$params = array();

if (!empty($search)) {
    $query .= " AND (nombre LIKE :search OR descripcion LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($filter_estado)) {
    $query .= " AND estado = :estado";
    $params[':estado'] = $filter_estado;
}

// RF7: Filtro por fecha
if (!empty($filter_fecha)) {
    $query .= " AND DATE(fecha_inicio) = :fecha";
    $params[':fecha'] = $filter_fecha;
}

// RF7: Filtro por municipio
if (!empty($filter_municipio)) {
    $query .= " AND municipio LIKE :municipio";
    $params[':municipio'] = "%$filter_municipio%";
}

// RF7: Filtro por departamento
if (!empty($filter_departamento)) {
    $query .= " AND departamento LIKE :departamento";
    $params[':departamento'] = "%$filter_departamento%";
}

$query .= " ORDER BY fecha_inicio ASC";

$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener municipios y departamentos únicos para filtros
$query_municipios = "SELECT DISTINCT municipio FROM eventos WHERE municipio IS NOT NULL AND municipio != '' ORDER BY municipio";
$stmt_municipios = $db->prepare($query_municipios);
$stmt_municipios->execute();
$municipios = $stmt_municipios->fetchAll(PDO::FETCH_COLUMN);

$query_departamentos = "SELECT DISTINCT departamento FROM eventos WHERE departamento IS NOT NULL AND departamento != '' ORDER BY departamento";
$stmt_departamentos = $db->prepare($query_departamentos);
$stmt_departamentos->execute();
$departamentos = $stmt_departamentos->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Eventos';
require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-calendar-alt"></i> Todos los Eventos</h1>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-filter"></i> Filtros de Búsqueda</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="search" class="form-label">
                                <i class="fas fa-search"></i> Buscar por nombre o descripción
                            </label>
                            <input type="text" id="search" name="search" class="form-control" 
                                   placeholder="Buscar eventos..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="fecha" class="form-label">
                                <i class="fas fa-calendar"></i> Filtrar por fecha
                            </label>
                            <input type="date" id="fecha" name="fecha" class="form-control" 
                                   value="<?php echo htmlspecialchars($filter_fecha); ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="municipio" class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Municipio
                            </label>
                            <select id="municipio" name="municipio" class="form-select">
                                <option value="">Todos los municipios</option>
                                <?php foreach ($municipios as $municipio): ?>
                                    <option value="<?php echo htmlspecialchars($municipio); ?>" 
                                            <?php echo $filter_municipio == $municipio ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($municipio); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="departamento" class="form-label">
                                <i class="fas fa-map"></i> Departamento
                            </label>
                            <select id="departamento" name="departamento" class="form-select">
                                <option value="">Todos los departamentos</option>
                                <?php foreach ($departamentos as $departamento): ?>
                                    <option value="<?php echo htmlspecialchars($departamento); ?>" 
                                            <?php echo $filter_departamento == $departamento ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($departamento); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="estado" class="form-label">
                                <i class="fas fa-info-circle"></i> Estado
                            </label>
                            <select id="estado" name="estado" class="form-select">
                                <option value="">Todos los estados</option>
                                <option value="activo" <?php echo $filter_estado == 'activo' ? 'selected' : ''; ?>>Activos</option>
                                <option value="cancelado" <?php echo $filter_estado == 'cancelado' ? 'selected' : ''; ?>>Cancelados</option>
                                <option value="finalizado" <?php echo $filter_estado == 'finalizado' ? 'selected' : ''; ?>>Finalizados</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <a href="eventos.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Limpiar Filtros
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (count($eventos) > 0): ?>
    <div class="alert alert-info mb-3">
        <i class="fas fa-info-circle"></i> Se encontraron <strong><?php echo count($eventos); ?></strong> eventos
    </div>
    
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($eventos as $evento): ?>
            <div class="col">
                <div class="card h-100 shadow-sm event-card">
                    <?php if (!empty($evento['imagen'])): ?>
                        <img src="<?php echo SITE_URL . 'uploads/' . $evento['imagen']; ?>" 
                             class="card-img-top" style="height: 200px; object-fit: cover;"
                             alt="<?php echo htmlspecialchars($evento['nombre']); ?>">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-calendar-alt fa-4x text-muted"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title"><?php echo htmlspecialchars($evento['nombre']); ?></h5>
                            <span class="badge bg-<?php echo $evento['estado'] == 'activo' ? 'success' : ($evento['estado'] == 'cancelado' ? 'danger' : 'secondary'); ?>">
                                <?php echo ucfirst($evento['estado']); ?>
                            </span>
                        </div>
                        
                        <p class="card-text text-muted small">
                            <?php echo substr(htmlspecialchars($evento['descripcion']), 0, 100) . '...'; ?>
                        </p>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> 
                                <strong>Inicio:</strong> <?php echo formatDateTime($evento['fecha_inicio']); ?>
                            </small>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> 
                                <strong>Fin:</strong> <?php echo formatDateTime($evento['fecha_fin']); ?>
                            </small>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo htmlspecialchars($evento['municipio'] . ', ' . $evento['departamento']); ?>
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-building"></i> 
                                <?php echo htmlspecialchars($evento['lugar']); ?>
                            </small>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-transparent">
                        <a href="evento_detalle.php?id=<?php echo $evento['id']; ?>" class="btn btn-primary w-100">
                            <i class="fas fa-info-circle"></i> Ver Detalles y Boletas
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning text-center">
        <i class="fas fa-search fa-3x mb-3 d-block"></i>
        <h5>No se encontraron eventos</h5>
        <p>No hay eventos que coincidan con los criterios de búsqueda.</p>
        <a href="eventos.php" class="btn btn-primary mt-2">
            <i class="fas fa-list"></i> Ver todos los eventos
        </a>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

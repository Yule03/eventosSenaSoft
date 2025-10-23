<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

// RF8: Solo usuarios autenticados pueden comprar
requireLogin();

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';

// Obtener evento_id y localidad_id
$evento_id = isset($_GET['evento_id']) ? intval($_GET['evento_id']) : 0;
$localidad_id = isset($_GET['localidad_id']) ? intval($_GET['localidad_id']) : 0;

if ($evento_id == 0 || $localidad_id == 0) {
    redirect(SITE_URL . 'eventos.php');
}

// Obtener información del evento
$query = "SELECT * FROM eventos WHERE id = :id AND estado = 'activo'";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $evento_id);
$stmt->execute();
$evento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$evento) {
    redirect(SITE_URL . 'eventos.php');
}

// Obtener información de la boletería
$query = "SELECT el.*, l.codigo_localidad, l.nombre_localidad,
          (el.cantidad_disponible - el.cantidad_vendida) as disponibles
          FROM evento_localidades el
          JOIN localidades l ON el.localidad_id = l.id
          WHERE el.evento_id = :evento_id AND el.localidad_id = :localidad_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':evento_id', $evento_id);
$stmt->bindParam(':localidad_id', $localidad_id);
$stmt->execute();
$boleteria = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$boleteria) {
    setFlashMessage('Localidad no disponible para este evento', 'danger');
    redirect(SITE_URL . 'evento_detalle.php?id=' . $evento_id);
}

// RF10: Verificar disponibilidad
if ($boleteria['disponibles'] <= 0) {
    setFlashMessage('No hay boletas disponibles para esta localidad', 'warning');
    redirect(SITE_URL . 'evento_detalle.php?id=' . $evento_id);
}

// Procesar compra
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cantidad_boletas = intval($_POST['cantidad_boletas']);
    $metodo_pago = sanitizeInput($_POST['metodo_pago']);
    $numero_tarjeta = sanitizeInput($_POST['numero_tarjeta']);
    
    // RF8: Validar máximo 10 boletas
    if ($cantidad_boletas < 1 || $cantidad_boletas > 10) {
        $error = 'La cantidad debe ser entre 1 y 10 boletas';
    }
    // RF10: Validar disponibilidad
    elseif ($cantidad_boletas > $boleteria['disponibles']) {
        $error = 'Solo hay ' . $boleteria['disponibles'] . ' boletas disponibles. No es posible comprar ' . $cantidad_boletas . ' boletas.';
    }
    // Validar número de tarjeta (15 dígitos para prueba)
    elseif (empty($numero_tarjeta) || strlen($numero_tarjeta) != 15 || !ctype_digit($numero_tarjeta)) {
        $error = 'El número de tarjeta debe tener exactamente 15 dígitos';
    }
    else {
        // RF8: Calcular valor total
        $valor_total = $cantidad_boletas * $boleteria['valor_boleta'];
        $usuario_id = $_SESSION['user_id'];
        $numero_documento = $_SESSION['numero_documento'];
        
        // Iniciar transacción
        $db->beginTransaction();
        
        try {
            // Verificar disponibilidad nuevamente (por si cambió)
            $check_query = "SELECT (cantidad_disponible - cantidad_vendida) as disponibles 
                           FROM evento_localidades 
                           WHERE evento_id = :evento_id AND localidad_id = :localidad_id FOR UPDATE";
            $check_stmt = $db->prepare($check_query);
            $check_stmt->bindParam(':evento_id', $evento_id);
            $check_stmt->bindParam(':localidad_id', $localidad_id);
            $check_stmt->execute();
            $check = $check_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($check['disponibles'] < $cantidad_boletas) {
                throw new Exception('No hay suficientes boletas disponibles');
            }
            
            // RF8: Insertar compra
            $query = "INSERT INTO compras (usuario_id, evento_id, localidad_id, numero_documento, 
                      cantidad_boletas, valor_total, metodo_pago, numero_tarjeta, estado_transaccion) 
                      VALUES (:usuario_id, :evento_id, :localidad_id, :numero_documento, 
                      :cantidad_boletas, :valor_total, :metodo_pago, :numero_tarjeta, 'exitosa')";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->bindParam(':evento_id', $evento_id);
            $stmt->bindParam(':localidad_id', $localidad_id);
            $stmt->bindParam(':numero_documento', $numero_documento);
            $stmt->bindParam(':cantidad_boletas', $cantidad_boletas);
            $stmt->bindParam(':valor_total', $valor_total);
            $stmt->bindParam(':metodo_pago', $metodo_pago);
            $stmt->bindParam(':numero_tarjeta', $numero_tarjeta);
            
            if (!$stmt->execute()) {
                throw new Exception('Error al procesar la compra');
            }
            
            // RF9: El trigger se encarga de descontar automáticamente
            
            $db->commit();
            
            setFlashMessage('¡Compra realizada exitosamente! Revisa tu historial de compras.', 'success');
            redirect(SITE_URL . 'user/historial.php');
            
        } catch (Exception $e) {
            $db->rollBack();
            $error = $e->getMessage();
        }
    }
}

$pageTitle = 'Comprar Boletas - ' . $evento['nombre'];
require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                <h1 class="h3 mb-0">
                    <i class="fas fa-shopping-cart"></i> Comprar Boletas
                </h1>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Información del evento -->
                <div class="alert alert-info">
                    <h5><i class="fas fa-calendar-alt"></i> <?php echo htmlspecialchars($evento['nombre']); ?></h5>
                    <p class="mb-1"><i class="fas fa-clock"></i> <?php echo formatDateTime($evento['fecha_inicio']); ?></p>
                    <p class="mb-0"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($evento['lugar']); ?></p>
                </div>
                
                <!-- Información de la localidad -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($boleteria['nombre_localidad']); ?>
                            <span class="badge bg-secondary"><?php echo htmlspecialchars($boleteria['codigo_localidad']); ?></span>
                        </h5>
                        <p class="card-text">
                            <strong>Precio por boleta:</strong> $<?php echo number_format($boleteria['valor_boleta'], 2); ?><br>
                            <strong>Boletas disponibles:</strong> <span class="badge bg-success"><?php echo $boleteria['disponibles']; ?></span>
                        </p>
                    </div>
                </div>
                
                <!-- Formulario de compra -->
                <form method="POST" id="compraForm">
                    <div class="mb-3">
                        <label for="cantidad_boletas" class="form-label">
                            <i class="fas fa-hashtag"></i> Cantidad de Boletas <span class="text-danger">*</span>
                            <small class="text-muted">(Máximo 10 por compra)</small>
                        </label>
                        <input type="number" id="cantidad_boletas" name="cantidad_boletas" class="form-control" 
                               min="1" max="10" value="1" required>
                        <small class="text-muted">Disponibles: <?php echo $boleteria['disponibles']; ?></small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-dollar-sign"></i> Valor Total
                        </label>
                        <input type="text" id="valor_total" class="form-control form-control-lg" readonly 
                               value="$<?php echo number_format($boleteria['valor_boleta'], 2); ?>">
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3"><i class="fas fa-credit-card"></i> Información de Pago</h5>
                    
                    <div class="mb-3">
                        <label for="metodo_pago" class="form-label">
                            Método de Pago <span class="text-danger">*</span>
                        </label>
                        <select id="metodo_pago" name="metodo_pago" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
                            <option value="Tarjeta de Débito">Tarjeta de Débito</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="numero_tarjeta" class="form-label">
                            Número de Tarjeta <span class="text-danger">*</span>
                            <small class="text-muted">(15 dígitos - Dato de prueba)</small>
                        </label>
                        <input type="text" id="numero_tarjeta" name="numero_tarjeta" class="form-control" 
                               maxlength="15" pattern="[0-9]{15}" 
                               placeholder="123456789012345" required>
                        <small class="text-muted">Ingrese exactamente 15 dígitos numéricos</small>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> <strong>Nota:</strong> Esta es una compra de prueba. 
                        Los datos de pago son simulados y no se procesarán cargos reales.
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="evento_detalle.php?id=<?php echo $evento_id; ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check"></i> Confirmar Compra
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Calcular valor total automáticamente
document.getElementById('cantidad_boletas').addEventListener('input', function() {
    var cantidad = parseInt(this.value) || 0;
    var precio = <?php echo $boleteria['valor_boleta']; ?>;
    var disponibles = <?php echo $boleteria['disponibles']; ?>;
    
    // Validar que no exceda disponibles
    if (cantidad > disponibles) {
        this.value = disponibles;
        cantidad = disponibles;
        alert('Solo hay ' + disponibles + ' boletas disponibles');
    }
    
    // Validar máximo 10
    if (cantidad > 10) {
        this.value = 10;
        cantidad = 10;
        alert('Máximo 10 boletas por compra');
    }
    
    var total = cantidad * precio;
    document.getElementById('valor_total').value = '$' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
});

// Validar solo números en tarjeta
document.getElementById('numero_tarjeta').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>

<?php require_once 'includes/footer.php'; ?>

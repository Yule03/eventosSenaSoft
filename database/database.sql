-- Base de datos para Sistema de Gestión de Eventos
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS eventos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventos_db;

-- Tabla de usuarios (RF11 - Ampliado)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    tipo_documento ENUM('CC', 'CE', 'TI', 'PAS') DEFAULT 'CC',
    numero_documento VARCHAR(20) NOT NULL UNIQUE,
    telefono VARCHAR(20) NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'user') DEFAULT 'user',
    activo TINYINT(1) DEFAULT 1,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_documento (numero_documento),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de eventos (RF1 - Con fecha fin)
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NOT NULL,
    municipio VARCHAR(100) NOT NULL,
    departamento VARCHAR(100) NOT NULL,
    lugar VARCHAR(200) NOT NULL,
    estado ENUM('activo', 'cancelado', 'finalizado') DEFAULT 'activo',
    imagen VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_fecha_inicio (fecha_inicio),
    INDEX idx_fecha_fin (fecha_fin),
    INDEX idx_municipio (municipio),
    INDEX idx_departamento (departamento),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de artistas (RF4 - Con ciudad natal)
CREATE TABLE IF NOT EXISTS artistas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    genero_musical VARCHAR(50) NOT NULL,
    ciudad_natal VARCHAR(100) NOT NULL,
    descripcion TEXT,
    foto VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombres, apellidos),
    INDEX idx_genero (genero_musical)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de localidades (RF3)
CREATE TABLE IF NOT EXISTS localidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_localidad VARCHAR(20) NOT NULL UNIQUE,
    nombre_localidad VARCHAR(50) NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo_localidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de boletería (RF2 - Localidades por evento)
CREATE TABLE IF NOT EXISTS evento_localidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    localidad_id INT NOT NULL,
    valor_boleta DECIMAL(10, 2) NOT NULL,
    cantidad_disponible INT NOT NULL,
    cantidad_vendida INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (localidad_id) REFERENCES localidades(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evento_localidad (evento_id, localidad_id),
    INDEX idx_evento (evento_id),
    INDEX idx_localidad (localidad_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla relación eventos-artistas (muchos a muchos)
CREATE TABLE IF NOT EXISTS evento_artistas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    artista_id INT NOT NULL,
    fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (artista_id) REFERENCES artistas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evento_artista (evento_id, artista_id),
    INDEX idx_evento (evento_id),
    INDEX idx_artista (artista_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de compras (RF8, RF12 - Historial de compras)
CREATE TABLE IF NOT EXISTS compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    evento_id INT NOT NULL,
    localidad_id INT NOT NULL,
    numero_documento VARCHAR(20) NOT NULL,
    cantidad_boletas INT NOT NULL,
    valor_total DECIMAL(10, 2) NOT NULL,
    metodo_pago VARCHAR(50) NOT NULL,
    numero_tarjeta VARCHAR(15) NULL,
    estado_transaccion ENUM('exitosa', 'cancelada', 'pendiente') DEFAULT 'pendiente',
    fecha_compra TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (localidad_id) REFERENCES localidades(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_evento (evento_id),
    INDEX idx_fecha (fecha_compra),
    INDEX idx_estado (estado_transaccion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar usuario administrador por defecto
-- Usuario: admin@eventos.com
-- Contraseña: admin123
INSERT INTO usuarios (nombres, apellidos, tipo_documento, numero_documento, email, password, rol, activo) VALUES
('Administrador', 'del Sistema', 'CC', '1000000000', 'admin@eventos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- Insertar algunas localidades de ejemplo
INSERT INTO localidades (codigo_localidad, nombre_localidad, descripcion) VALUES
('VIP001', 'VIP', 'Acceso exclusivo a área VIP con asientos preferenciales y servicios premium'),
('PREF01', 'Preferencial', 'Asientos en zona preferencial con buena visibilidad'),
('PLAT01', 'Platea', 'Asientos en platea con vista estándar'),
('GEN001', 'General', 'Acceso general al evento'),
('PALC01', 'Palco', 'Palco privado para grupos con servicios exclusivos');

-- Insertar algunos artistas de ejemplo
INSERT INTO artistas (nombres, apellidos, genero_musical, ciudad_natal, descripcion) VALUES
('Los Ángeles', 'Azules', 'Cumbia', 'Ciudad de México', 'Grupo mexicano de cumbia sonidera, uno de los más populares de América Latina'),
('Café', 'Tacvba', 'Rock alternativo', 'Ciudad de México', 'Banda mexicana de rock alternativo con más de 30 años de trayectoria'),
('Natalia', 'Lafourcade', 'Pop/Folk', 'Ciudad de México', 'Cantautora mexicana ganadora de múltiples premios Grammy'),
('Molotov', 'Band', 'Rock/Rap', 'Ciudad de México', 'Banda mexicana de rock y rap con estilo único y controversial'),
('Caifanes', 'Oficial', 'Rock', 'Ciudad de México', 'Banda icónica del rock en español de los años 80 y 90');

-- Insertar algunos eventos de ejemplo
INSERT INTO eventos (nombre, descripcion, fecha_inicio, fecha_fin, municipio, departamento, lugar, estado) VALUES
('Festival de Verano 2025', 'El festival de música más grande del año con artistas nacionales e internacionales', '2025-07-15 18:00:00', '2025-07-15 23:00:00', 'Ciudad de México', 'CDMX', 'Estadio Azteca', 'activo'),
('Concierto Acústico', 'Noche de música acústica con artistas emergentes', '2025-06-20 20:00:00', '2025-06-20 23:00:00', 'Ciudad de México', 'CDMX', 'Teatro Metropolitan', 'activo'),
('Rock en tu Idioma Fest', 'Festival celebrando lo mejor del rock en español', '2025-08-10 17:00:00', '2025-08-10 23:59:00', 'Ciudad de México', 'CDMX', 'Foro Sol', 'activo'),
('Noche de Cumbia', 'La mejor cumbia en vivo con grupos legendarios', '2025-05-25 19:00:00', '2025-05-25 23:00:00', 'Ciudad de México', 'CDMX', 'Arena Ciudad de México', 'activo');

-- Asignar artistas a eventos
INSERT INTO evento_artistas (evento_id, artista_id) VALUES
(1, 1), (1, 2), (1, 3),
(2, 3),
(3, 2), (3, 4), (3, 5),
(4, 1);

-- Asignar localidades a eventos (Boletería - RF2)
INSERT INTO evento_localidades (evento_id, localidad_id, valor_boleta, cantidad_disponible) VALUES
-- Festival de Verano
(1, 1, 150.00, 500),
(1, 2, 100.00, 2000),
(1, 3, 75.00, 5000),
(1, 4, 50.00, 10000),
-- Concierto Acústico
(2, 2, 120.00, 300),
(2, 3, 80.00, 800),
(2, 4, 60.00, 900),
-- Rock en tu Idioma
(3, 1, 200.00, 1000),
(3, 2, 130.00, 3000),
(3, 4, 70.00, 8000),
-- Noche de Cumbia
(4, 1, 180.00, 400),
(4, 3, 90.00, 2000),
(4, 4, 55.00, 5000);

-- Crear vista para eventos con información completa (RF7)
CREATE OR REPLACE VIEW vista_eventos_completos AS
SELECT 
    e.id,
    e.nombre,
    e.descripcion,
    e.fecha_inicio,
    e.fecha_fin,
    e.municipio,
    e.departamento,
    e.lugar,
    e.estado,
    e.imagen,
    COUNT(DISTINCT ea.artista_id) as total_artistas,
    GROUP_CONCAT(DISTINCT CONCAT(a.nombres, ' ', a.apellidos) SEPARATOR ', ') as artistas
FROM eventos e
LEFT JOIN evento_artistas ea ON e.id = ea.evento_id
LEFT JOIN artistas a ON ea.artista_id = a.id
GROUP BY e.id;

-- Crear vista para estadísticas del sistema
CREATE OR REPLACE VIEW vista_estadisticas AS
SELECT 
    (SELECT COUNT(*) FROM eventos) as total_eventos,
    (SELECT COUNT(*) FROM eventos WHERE estado = 'activo') as eventos_activos,
    (SELECT COUNT(*) FROM artistas) as total_artistas,
    (SELECT COUNT(*) FROM localidades) as total_localidades,
    (SELECT COUNT(*) FROM usuarios WHERE rol = 'user') as total_usuarios,
    (SELECT COUNT(*) FROM compras WHERE estado_transaccion = 'exitosa') as total_compras,
    (SELECT SUM(valor_total) FROM compras WHERE estado_transaccion = 'exitosa') as ingresos_totales;

-- Procedimiento almacenado para obtener eventos próximos
DELIMITER //
CREATE PROCEDURE sp_eventos_proximos(IN dias INT)
BEGIN
    SELECT * FROM eventos 
    WHERE fecha_inicio >= NOW() 
    AND fecha_inicio <= DATE_ADD(NOW(), INTERVAL dias DAY)
    AND estado = 'activo'
    ORDER BY fecha_inicio ASC;
END //
DELIMITER ;

-- Procedimiento para obtener artistas de un evento
DELIMITER //
CREATE PROCEDURE sp_artistas_evento(IN evento_id_param INT)
BEGIN
    SELECT a.* 
    FROM artistas a
    JOIN evento_artistas ea ON a.id = ea.artista_id
    WHERE ea.evento_id = evento_id_param
    ORDER BY a.nombres, a.apellidos;
END //
DELIMITER ;

-- Procedimiento para validar disponibilidad de boletas (RF10)
DELIMITER //
CREATE PROCEDURE sp_validar_disponibilidad(
    IN p_evento_id INT,
    IN p_localidad_id INT,
    IN p_cantidad INT,
    OUT p_disponible BOOLEAN,
    OUT p_cantidad_disponible INT
)
BEGIN
    SELECT 
        cantidad_disponible - cantidad_vendida INTO p_cantidad_disponible
    FROM evento_localidades
    WHERE evento_id = p_evento_id AND localidad_id = p_localidad_id;
    
    IF p_cantidad_disponible >= p_cantidad THEN
        SET p_disponible = TRUE;
    ELSE
        SET p_disponible = FALSE;
    END IF;
END //
DELIMITER ;

-- Procedimiento para validar horarios de artistas (RF5)
DELIMITER //
CREATE PROCEDURE sp_validar_horario_artista(
    IN p_artista_id INT,
    IN p_fecha_inicio DATETIME,
    IN p_fecha_fin DATETIME,
    IN p_evento_id INT,
    OUT p_conflicto BOOLEAN
)
BEGIN
    DECLARE conflictos INT;
    
    SELECT COUNT(*) INTO conflictos
    FROM evento_artistas ea
    JOIN eventos e ON ea.evento_id = e.id
    WHERE ea.artista_id = p_artista_id
    AND e.id != IFNULL(p_evento_id, 0)
    AND (
        (p_fecha_inicio BETWEEN e.fecha_inicio AND e.fecha_fin)
        OR (p_fecha_fin BETWEEN e.fecha_inicio AND e.fecha_fin)
        OR (e.fecha_inicio BETWEEN p_fecha_inicio AND p_fecha_fin)
    );
    
    IF conflictos > 0 THEN
        SET p_conflicto = TRUE;
    ELSE
        SET p_conflicto = FALSE;
    END IF;
END //
DELIMITER ;

-- Trigger para actualizar fecha de modificación
DELIMITER //
CREATE TRIGGER tr_eventos_before_update
BEFORE UPDATE ON eventos
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END //
DELIMITER ;

-- Trigger para descontar boletas vendidas (RF9)
DELIMITER //
CREATE TRIGGER tr_compra_after_insert
AFTER INSERT ON compras
FOR EACH ROW
BEGIN
    IF NEW.estado_transaccion = 'exitosa' THEN
        UPDATE evento_localidades
        SET cantidad_vendida = cantidad_vendida + NEW.cantidad_boletas
        WHERE evento_id = NEW.evento_id AND localidad_id = NEW.localidad_id;
    END IF;
END //
DELIMITER ;

-- Trigger para devolver boletas cuando se cancela una compra
DELIMITER //
CREATE TRIGGER tr_compra_after_update
AFTER UPDATE ON compras
FOR EACH ROW
BEGIN
    -- Si cambia de exitosa a cancelada, devolver boletas
    IF OLD.estado_transaccion = 'exitosa' AND NEW.estado_transaccion = 'cancelada' THEN
        UPDATE evento_localidades
        SET cantidad_vendida = cantidad_vendida - NEW.cantidad_boletas
        WHERE evento_id = NEW.evento_id AND localidad_id = NEW.localidad_id;
    END IF;
    
    -- Si cambia de cancelada/pendiente a exitosa, descontar boletas
    IF OLD.estado_transaccion != 'exitosa' AND NEW.estado_transaccion = 'exitosa' THEN
        UPDATE evento_localidades
        SET cantidad_vendida = cantidad_vendida + NEW.cantidad_boletas
        WHERE evento_id = NEW.evento_id AND localidad_id = NEW.localidad_id;
    END IF;
END //
DELIMITER ;

-- Mostrar mensaje de éxito
SELECT 'Base de datos creada exitosamente!' as Mensaje;
SELECT 'Usuario admin: admin@eventos.com' as Info;
SELECT 'Contraseña admin: admin123' as Info;

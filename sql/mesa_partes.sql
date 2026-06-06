SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
-- TABLA: roles
CREATE TABLE `roles` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(50) NOT NULL,
    `slug` VARCHAR(50) NOT NULL,
    `descripcion` VARCHAR(255) DEFAULT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: areas 
CREATE TABLE `areas` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(150) NOT NULL,
    `siglas` VARCHAR(20) NOT NULL,
    `descripcion` TEXT DEFAULT NULL,
    `responsable_id` INT(11) DEFAULT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_areas_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: usuarios
CREATE TABLE `usuarios` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `nombres` VARCHAR(100) NOT NULL,
    `apellidos` VARCHAR(100) NOT NULL,
    `area_id` INT(11) DEFAULT NULL,
    `rol_id` INT(11) NOT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `avatar` VARCHAR(50) DEFAULT 'avatar-1.jpg',
    `ultimo_acceso` DATETIME DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_usuarios_username` (`username`),
    UNIQUE KEY `uk_usuarios_email` (`email`),
    CONSTRAINT `fk_usuarios_area` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT `fk_usuarios_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: categorias (Jerárquica)
CREATE TABLE `categorias` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(150) NOT NULL,
    `tipo` ENUM('incidente','solicitud','tramite') NOT NULL,
    `area_id` INT(11) NOT NULL,
    `parent_id` INT(11) DEFAULT NULL,
    `sla_horas` INT(11) NOT NULL DEFAULT 48,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_categorias_area` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_categorias_parent` FOREIGN KEY (`parent_id`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: prioridades
CREATE TABLE `prioridades` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(50) NOT NULL,
    `color` VARCHAR(20) DEFAULT '#000000',
    `sla_horas` INT(11) NOT NULL,
    `orden` INT(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_prioridades_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: tickets
CREATE TABLE `tickets` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `numero_ticket` VARCHAR(20) NOT NULL,
    `tipo` ENUM('incidente','solicitud','tramite') NOT NULL,
    `categoria_id` INT(11) DEFAULT NULL,
    `asunto` VARCHAR(255) NOT NULL,
    `descripcion` TEXT NOT NULL,
    `usuario_registro_id` INT(11) NOT NULL,
    `area_origen_id` INT(11) DEFAULT NULL,
    `area_destino_id` INT(11) DEFAULT NULL,
    `tecnico_asignado_id` INT(11) DEFAULT NULL,
    `prioridad_id` INT(11) DEFAULT NULL,
    `estado` ENUM('pendiente','en_proceso','atendido','observado','cerrado') NOT NULL DEFAULT 'pendiente',
    `solucion` TEXT DEFAULT NULL,
    `fecha_registro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_atencion` DATETIME DEFAULT NULL,
    `fecha_cierre` DATETIME DEFAULT NULL,
    `fecha_limite_sla` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_tickets_numero` (`numero_ticket`),
    CONSTRAINT `fk_tickets_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_tickets_usuario` FOREIGN KEY (`usuario_registro_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_tickets_tecnico` FOREIGN KEY (`tecnico_asignado_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT `fk_tickets_prioridad` FOREIGN KEY (`prioridad_id`) REFERENCES `prioridades` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: movimientos
CREATE TABLE `movimientos` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `ticket_id` INT(11) NOT NULL,
    `usuario_id` INT(11) NOT NULL,
    `estado_anterior` VARCHAR(50) DEFAULT NULL,
    `estado_nuevo` VARCHAR(50) NOT NULL,
    `comentario` TEXT DEFAULT NULL,
    `fecha` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_movimientos_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: adjuntos (Documentación y Evidencia)
CREATE TABLE `adjuntos` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `ticket_id` INT(11) NOT NULL,
    `nombre_original` VARCHAR(255) NOT NULL,
    `nombre_archivo` VARCHAR(255) NOT NULL,
    `extension` VARCHAR(10) NOT NULL,
    `ruta` VARCHAR(255) NOT NULL,
    `fecha_subida` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_adjuntos_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: notificaciones
CREATE TABLE `notificaciones` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `usuario_id` INT(11) NOT NULL,
    `tipo` VARCHAR(50) NOT NULL,
    `titulo` VARCHAR(255) NOT NULL,
    `mensaje` TEXT NOT NULL,
    `url` VARCHAR(255) DEFAULT NULL,
    `es_leido` TINYINT(1) NOT NULL DEFAULT 0,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_notificaciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- TABLA: encuestas
CREATE TABLE `encuestas` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `ticket_id` INT(11) NOT NULL,
    `usuario_id` INT(11) NOT NULL,
    `puntuacion` INT(11) NOT NULL CHECK (`puntuacion` >= 1 AND `puntuacion` <= 5),
    `comentario` TEXT DEFAULT NULL,
    `fecha_registro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_encuestas_ticket` (`ticket_id`),
    CONSTRAINT `fk_encuestas_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_encuestas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Roles
INSERT INTO `roles` (`id`, `nombre`, `slug`, `descripcion`) VALUES
(1, 'Administrador', 'admin', 'Control total y despacho de tickets'),
(2, 'Técnico Especialista', 'tecnico', 'Resolución de tickets asignados'),
(3, 'Usuario Solicitante', 'usuario', 'Crea y consulta sus tickets');

-- Áreas (TI + Institucional)
INSERT INTO `areas` (`id`, `nombre`, `siglas`, `responsable_id`) VALUES
(1, 'Unidad de Tecnologías de Información', 'UTI', 1),
(2, 'Soporte Técnico Especializado', 'STE', 1),
(3, 'Infraestructura y Redes', 'IR', 1),
(4, 'Desarrollo de Sistemas', 'DS', 1),
(5, 'Personal Institucional', 'PI', NULL);

-- Usuarios (Password: admin para todos)
INSERT INTO `usuarios` (`id`, `username`, `email`, `password_hash`, `nombres`, `apellidos`, `area_id`, `rol_id`, `avatar`) VALUES
(1, 'admin', 'admin@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Luis', 'Dispatcher', 1, 1, 'avatar-5.png');

-- Prioridades
INSERT INTO `prioridades` (`id`, `nombre`, `color`, `sla_horas`, `orden`) VALUES
(1, 'Crítica', '#dc3545', 4, 1),
(2, 'Alta', '#fd7e14', 8, 2),
(3, 'Media', '#0dcaf0', 24, 3),
(4, 'Baja', '#198754', 48, 4);

-- Categorías (Jerárquicas)
INSERT INTO `categorias` (`id`, `nombre`, `tipo`, `area_id`, `parent_id`, `sla_horas`) VALUES
-- NIVEL 1: ÁREAS TÉCNICAS
(1, 'Hardware y Equipos', 'incidente', 2, NULL, 0),
(2, 'Software y Sistemas', 'incidente', 4, NULL, 0),
(3, 'Redes y Comunicaciones', 'incidente', 3, NULL, 0),
(8, 'Trámites y Gestiones TI', 'tramite', 1, NULL, 0),
-- NIVEL 2: ELEMENTOS (HARDWARE)
(4, 'Laptops / PC', 'incidente', 2, 1, 8),
(5, 'Impresoras', 'incidente', 2, 1, 12),
-- NIVEL 3: DETALLE (HARDWARE)
(6, 'No enciende', 'incidente', 2, 4, 4),
(7, 'Falla de Teclado/Mouse', 'incidente', 2, 4, 24),
(9, 'Atasco de papel', 'incidente', 2, 5, 4),
-- NIVEL 2: ELEMENTOS (SOFTWARE)
(10, 'Sistemas Institucionales (SINOE/MP)', 'solicitud', 4, 2, 8),
(11, 'Correo Institucional / Office', 'solicitud', 4, 2, 4),
(12, 'Instalación de Software', 'solicitud', 2, 2, 24),
-- NIVEL 3: DETALLE (SOFTWARE)
(13, 'Error de acceso / Password', 'solicitud', 4, 10, 2),
(14, 'Error en funciones de sistema', 'incidente', 4, 10, 8),
(27, 'Olvido de clave de correo', 'solicitud', 4, 11, 2),
(28, 'Buzón de correo lleno', 'solicitud', 4, 11, 4),
(29, 'Error de sincronización Outlook', 'incidente', 4, 11, 4),
(30, 'Instalación de Antivirus', 'solicitud', 2, 12, 12),
(31, 'Instalación de Aplicativos Ofimáticos', 'solicitud', 2, 12, 24),
-- NIVEL 2: ELEMENTOS (REDES)
(16, 'Conectividad Internet / WiFi', 'incidente', 3, 3, 4),
(17, 'Telefonía / IP', 'incidente', 3, 3, 8),
(18, 'Carpeta Compartida / Servidor', 'solicitud', 3, 3, 12),
-- NIVEL 3: DETALLE (REDES)
(19, 'Sin acceso a Internet', 'incidente', 3, 16, 2),
(20, 'Lentitud de conexión', 'incidente', 3, 16, 12),
(21, 'Anexo sin tono', 'incidente', 3, 17, 8),
(33, 'Solicitar acceso a carpeta RED', 'solicitud', 3, 18, 12),
(34, 'No se visualiza archivos en red', 'incidente', 3, 18, 4),
-- NIVEL 2: ELEMENTOS (TRÁMITES)
(22, 'Préstamo de Equipos TI', 'tramite', 1, 8, 48),
(23, 'Baja y Devolución de Activos', 'tramite', 1, 8, 72),
-- NIVEL 3: DETALLE (TRÁMITES)
(24, 'Laptop para Eventos', 'tramite', 1, 22, 24),
(25, 'Proyector Multimedia', 'tramite', 1, 22, 24),
(26, 'Equipo malogrado irreparable', 'tramite', 1, 23, 168);

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `usuarios` (`username`, `email`, `password_hash`, `nombres`, `apellidos`, `area_id`, `rol_id`, `avatar`) VALUES
-- AREA 1: Unidad de Tecnologías de Información
('tech_uti_1', 'tech.uti1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Carlos', 'Mendoza', 1, 2, 'avatar-6.png'),
('tech_uti_2', 'tech.uti2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Elena', 'Ramos', 1, 2, 'avatar-3.png'),
('user_uti_1', 'user.uti1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Ricardo', 'Soto', 1, 3, 'avatar-6.png'),
('user_uti_2', 'user.uti2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Rosa', 'Luna', 1, 3, 'avatar-3.png'),
('user_uti_3', 'user.uti3@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Alberto', 'Diaz', 1, 3, 'avatar-6.png'),
('user_uti_4', 'user.uti4@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Sonia', 'Castillo', 1, 3, 'avatar-3.png'),
-- AREA 2: Soporte Técnico Especializado 
('tech_sop_1', 'tech.sop1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Miguel', 'Angel', 2, 2, 'avatar-6.png'),
('tech_sop_2', 'tech.sop2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Lucía', 'Perez', 2, 2, 'avatar-3.png'),
('user_sop_1', 'user.sop1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Oscar', 'Vargas', 2, 3, 'avatar-6.png'),
('user_sop_2', 'user.sop2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Beatriz', 'Flores', 2, 3, 'avatar-3.png'),
('user_sop_3', 'user.sop3@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Héctor', 'Ruiz', 2, 3, 'avatar-6.png'),
('user_sop_4', 'user.sop4@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Patricia', 'Torres', 2, 3, 'avatar-3.png'),
-- AREA 3: Infraestructura y Redes
('tech_red_1', 'tech.red1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Andrés', 'Silva', 3, 2, 'avatar-6.png'),
('tech_red_2', 'tech.red2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Mónica', 'Rojas', 3, 2, 'avatar-3.png'),
('user_red_1', 'user.red1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Felipe', 'Bazan', 3, 3, 'avatar-6.png'),
('user_red_2', 'user.red2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Carmen', 'Palo', 3, 3, 'avatar-3.png'),
('user_red_3', 'user.red3@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Jorge', 'Quispe', 3, 3, 'avatar-6.png'),
('user_red_4', 'user.red4@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Laura', 'Vinatea', 3, 3, 'avatar-3.png'),
-- AREA 4: Desarrollo de Sistemas 
('tech_dev_1', 'tech.dev1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Gustavo', 'Hidalgo', 4, 2, 'avatar-6.png'),
('tech_dev_2', 'tech.dev2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Diana', 'Vega', 4, 2, 'avatar-3.png'),
('user_dev_1', 'user.dev1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Hugo', 'Morales', 4, 3, 'avatar-6.png'),
('user_dev_2', 'user.dev2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Silvia', 'Orozco', 4, 3, 'avatar-3.png'),
('user_dev_3', 'user.dev3@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Raul', 'Cabanillas', 4, 3, 'avatar-6.png'),
('user_dev_4', 'user.dev4@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Julia', 'Napa', 4, 3, 'avatar-3.png'),
-- AREA 5: Personal Institucional
('user_adm_1', 'user.adm1@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Mario', 'Luna', 5, 3, 'avatar-6.png'),
('user_adm_2', 'user.adm2@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Tatiana', 'Vera', 5, 3, 'avatar-3.png'),
('user_adm_3', 'user.adm3@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Enrique', 'Borges', 5, 3, 'avatar-6.png'),
('user_adm_4', 'user.adm4@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Vanessa', 'Reyes', 5, 3, 'avatar-3.png');

INSERT INTO `usuarios` (`username`, `email`, `password_hash`, `nombres`, `apellidos`, `area_id`, `rol_id`, `avatar`) 
VALUES ('jefe_adm', 'jefe.adm@mpfn.gob.pe', '$2y$10$H5.SBFgfn6VIe0ahAVlixu77wAeH67xe5lJOKY5v1iiYfVf68Ht8S', 'Beatriz', 'Administradora', 5, 3, 'avatar-3.png');

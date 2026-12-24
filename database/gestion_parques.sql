-- SIGEP - Sistema de Gestión de Parques y Espacios Públicos
-- Estructura de la base de datos + DATOS DE EJEMPLO
--
-- Los parques, coordenadas, usuarios, proveedores, facturas, montos e
-- inspecciones de este archivo son INVENTADOS. No contiene datos reales.
-- Las fechas se calculan a partir del día en que se importa el archivo.
--
-- No borra nada: si las tablas ya existen, la importación se detiene.

CREATE DATABASE IF NOT EXISTS gestion_parques
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_parques;
SET NAMES utf8mb4;

-- ============================================================
-- ESTRUCTURA
-- ============================================================

CREATE TABLE `auditoria` (
  `id` bigint(20) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `usuario_nombre` varchar(120) DEFAULT NULL,
  `accion` varchar(60) NOT NULL,
  `tabla_afectada` varchar(60) DEFAULT NULL,
  `registro_id` varchar(60) DEFAULT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `basureros` (
  `id` int(11) NOT NULL,
  `numero` int(11) DEFAULT NULL,
  `parque_numero` int(11) DEFAULT NULL,
  `ubicacion` varchar(200) NOT NULL,
  `distrito_id` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `periodicidad` varchar(30) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `canchas` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `existe` enum('Si','No') NOT NULL DEFAULT 'Si',
  `cantidad` int(11) DEFAULT NULL,
  `deportes` varchar(150) DEFAULT NULL,
  `estado_loza` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `estado_equipo` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `estado_demarc` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cerramientos` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `existe` enum('Si','No') NOT NULL DEFAULT 'Si',
  `tipo` varchar(80) DEFAULT NULL,
  `estado` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `altura_m` decimal(5,2) DEFAULT NULL,
  `extension_m` decimal(8,2) DEFAULT NULL,
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `control_plagas` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) DEFAULT NULL,
  `parque_nombre` varchar(200) DEFAULT NULL,
  `factura_id` int(11) DEFAULT NULL,
  `anio` year(4) DEFAULT NULL,
  `estado` varchar(120) DEFAULT NULL,
  `ubicacion` varchar(200) DEFAULT NULL,
  `plaga_activa` enum('Activo','Inactivo') DEFAULT NULL,
  `monto` decimal(12,2) DEFAULT NULL,
  `medicion` varchar(60) DEFAULT NULL,
  `fecha_reporte` date DEFAULT NULL,
  `fecha_medicion` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `totales_intervenciones` int(11) DEFAULT NULL,
  `pago_factura` varchar(120) DEFAULT NULL,
  `estado_pago` varchar(20) DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `distritos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `edificaciones` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `uso_personas_calle` enum('Si','No') DEFAULT NULL,
  `existe_edificacion` enum('Si','No') DEFAULT NULL,
  `tipo` varchar(120) DEFAULT NULL,
  `tipo_otro` varchar(150) DEFAULT NULL,
  `estado` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `facturas` (
  `id` int(11) NOT NULL,
  `anio` varchar(20) DEFAULT NULL,
  `numero` varchar(60) DEFAULT NULL,
  `proveedor` varchar(150) DEFAULT NULL,
  `monto` decimal(12,2) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `estado` enum('Pendiente','Pagado') NOT NULL DEFAULT 'Pendiente',
  `observaciones` varchar(255) DEFAULT NULL,
  `oc` varchar(60) DEFAULT NULL,
  `monto_total` decimal(14,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `factura_numeros` (
  `id` int(11) NOT NULL,
  `factura_id` int(11) NOT NULL,
  `numero` varchar(60) DEFAULT NULL,
  `monto` decimal(12,2) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `saldo` decimal(14,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `iluminacion` (
  `id` int(11) NOT NULL,
  `id_predio` int(11) DEFAULT NULL,
  `sector` varchar(20) DEFAULT NULL,
  `tipo` varchar(40) DEFAULT NULL,
  `numero_finca` varchar(60) DEFAULT NULL,
  `distrito_id` int(11) DEFAULT NULL,
  `barrio` varchar(120) DEFAULT NULL,
  `nombre` varchar(200) NOT NULL,
  `parque_numero` int(11) DEFAULT NULL,
  `con_postes` enum('Si','No') DEFAULT NULL,
  `postes_2lum` int(11) DEFAULT NULL,
  `postes_1lum` int(11) DEFAULT NULL,
  `lum_funcionan` int(11) DEFAULT NULL,
  `lum_no_funcionan` int(11) DEFAULT NULL,
  `num_medidor` varchar(60) DEFAULT NULL,
  `est_ing_cnfl` varchar(60) DEFAULT NULL,
  `plano_electro` varchar(60) DEFAULT NULL,
  `solicitud_cnfl` text DEFAULT NULL,
  `pct_oscuridad` decimal(5,3) DEFAULT NULL,
  `obs_visita_noct` text DEFAULT NULL,
  `puntuacion_total` decimal(6,2) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `inspecciones_vegetacion` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `detalle_reporte` text DEFAULT NULL,
  `detalle_mantenim` text DEFAULT NULL,
  `fecha_inspeccion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `intervenciones` (
  `id` int(11) NOT NULL,
  `control_plaga_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inventario_levantamiento` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `accesos_total` int(11) DEFAULT NULL,
  `accesos_con_rampa` int(11) DEFAULT NULL,
  `accesos_sin_rampa` int(11) DEFAULT NULL,
  `rampas_cumplen` enum('Si','No','Parcialmente') DEFAULT NULL,
  `desnivel_acceso` enum('Bajo','Medio','Alto') DEFAULT NULL,
  `acera_externa` enum('Si','No') DEFAULT NULL,
  `acera_ext_buena_m` decimal(8,2) DEFAULT NULL,
  `acera_ext_regular_m` decimal(8,2) DEFAULT NULL,
  `acera_ext_mala_m` decimal(8,2) DEFAULT NULL,
  `acera_ext_accesible_m` decimal(8,2) DEFAULT NULL,
  `acera_ext_no_acc_m` decimal(8,2) DEFAULT NULL,
  `acera_ext_no_acc_razon` varchar(255) DEFAULT NULL,
  `metros_sin_acera` decimal(8,2) DEFAULT NULL,
  `acera_interna` enum('Si','No') DEFAULT NULL,
  `acera_int_buena_m` decimal(8,2) DEFAULT NULL,
  `acera_int_regular_m` decimal(8,2) DEFAULT NULL,
  `acera_int_mala_m` decimal(8,2) DEFAULT NULL,
  `acera_int_accesible_m` decimal(8,2) DEFAULT NULL,
  `acera_int_no_acc_m` decimal(8,2) DEFAULT NULL,
  `acera_int_no_acc_razon` varchar(255) DEFAULT NULL,
  `acera_int_accesible` enum('Si','No','Parcialmente') DEFAULT NULL,
  `senderos` enum('Si','No') DEFAULT NULL,
  `senderos_accesibles` enum('Si','No','Parcialmente') DEFAULT NULL,
  `senderos_acc_m` decimal(8,2) DEFAULT NULL,
  `senderos_no_acc_m` decimal(8,2) DEFAULT NULL,
  `desague_pluvial` enum('Si','No') DEFAULT NULL,
  `desague_tipo` varchar(120) DEFAULT NULL,
  `canos_parrillas` enum('Si','No') DEFAULT NULL,
  `parrillas_estado` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `cajas_registro` enum('Si','No') DEFAULT NULL,
  `cajas_registro_cant` int(11) DEFAULT NULL,
  `zona_riesgo` varchar(255) DEFAULT NULL,
  `pluvial_observaciones` text DEFAULT NULL,
  `agua_potable` enum('Si','No') DEFAULT NULL,
  `agua_medidor` varchar(60) DEFAULT NULL,
  `agua_salidas` int(11) DEFAULT NULL,
  `electricidad` enum('Si','No') DEFAULT NULL,
  `nise` varchar(60) DEFAULT NULL,
  `postes_internet` enum('Si','No') DEFAULT NULL,
  `internet_inalambrico` enum('Si','No') DEFAULT NULL,
  `alumbrado_cnfl` enum('Si','No') DEFAULT NULL,
  `alumbrado_privado` enum('Si','No') DEFAULT NULL,
  `camaras_muni` enum('Si','No') DEFAULT NULL,
  `camaras_privadas` enum('Si','No') DEFAULT NULL,
  `caseta_seguridad` enum('Si','No') DEFAULT NULL,
  `caseta_servicios` varchar(255) DEFAULT NULL,
  `servicios_observaciones` text DEFAULT NULL,
  `parque_canino` enum('Si','No') DEFAULT NULL,
  `canino_observaciones` varchar(255) DEFAULT NULL,
  `huertas` enum('Si','No') DEFAULT NULL,
  `huertas_cantidad` int(11) DEFAULT NULL,
  `huertas_extension` varchar(60) DEFAULT NULL,
  `huertas_estructura_est` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `huertas_sembrado_est` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `composteras` enum('Si','No') DEFAULT NULL,
  `composteras_estado` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `zonas_jardin` enum('Si','No') DEFAULT NULL,
  `jardin_extension_m2` decimal(8,2) DEFAULT NULL,
  `jardin_estado` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `verdes_observaciones` text DEFAULT NULL,
  `sitio_esculturas` enum('Si','No') DEFAULT NULL,
  `espacio_arte` enum('Si','No') DEFAULT NULL,
  `observaciones_finales` text DEFAULT NULL,
  `fecha_levantamiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mobiliario` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `tipo` varchar(80) NOT NULL,
  `material` varchar(80) DEFAULT NULL,
  `estado` enum('Bueno','Regular','Malo') DEFAULT NULL,
  `accesible` enum('Si','No') DEFAULT NULL,
  `tamano_basurero` varchar(60) DEFAULT NULL,
  `texto_rotulo` varchar(255) DEFAULT NULL,
  `tamano` varchar(60) DEFAULT NULL,
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `obras_cerramiento` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) DEFAULT NULL,
  `factura_id` int(11) DEFAULT NULL,
  `lugar` varchar(200) DEFAULT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `costo` decimal(12,2) DEFAULT NULL,
  `costo_ajustado` decimal(12,2) DEFAULT NULL,
  `accion_previa` varchar(255) DEFAULT NULL,
  `costo_con_cambios` decimal(12,2) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `parques` (
  `numero` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `numero_finca` varchar(150) DEFAULT NULL,
  `distrito_id` int(11) DEFAULT NULL,
  `barrio` varchar(120) DEFAULT NULL,
  `sector` varchar(20) DEFAULT NULL,
  `tipo` varchar(60) DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id_finca_municipal` varchar(50) DEFAULT NULL,
  `foto_url` varchar(500) DEFAULT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `plaga_facturas` (
  `id` int(11) NOT NULL,
  `control_plaga_id` int(11) NOT NULL,
  `numero` varchar(120) DEFAULT NULL,
  `monto` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reportes_aguas` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `zona_intervencion` varchar(200) DEFAULT NULL,
  `finca_privada` varchar(150) DEFAULT NULL,
  `medio_comunicacion` varchar(80) DEFAULT NULL,
  `fecha_reporte` date DEFAULT NULL,
  `numero_reporte` varchar(60) DEFAULT NULL,
  `fecha_notificacion` date DEFAULT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `fecha_resuelto` date DEFAULT NULL,
  `resolucion` varchar(255) DEFAULT NULL,
  `estado` enum('Abierto','En proceso','Terminado') NOT NULL DEFAULT 'Abierto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `rotulos` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `rot_no_fumado` enum('Si','No') DEFAULT NULL,
  `rot_tenencia` enum('Si','No') DEFAULT NULL,
  `rot_nombre_normas` enum('Si','No') DEFAULT NULL,
  `fecha_inspeccion` date DEFAULT NULL,
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `rol_id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `zonas_verdes` (
  `id` int(11) NOT NULL,
  `parque_numero` int(11) NOT NULL,
  `existe` enum('Si','No') NOT NULL DEFAULT 'Si',
  `extension_m2` decimal(8,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `idx_usuario` (`usuario_id`);

ALTER TABLE `basureros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bas_parque` (`parque_numero`),
  ADD KEY `fk_bas_distrito` (`distrito_id`);

ALTER TABLE `canchas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_canchas_parque` (`parque_numero`);

ALTER TABLE `cerramientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cerr_parque` (`parque_numero`);

ALTER TABLE `control_plagas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_plagas_parque` (`parque_numero`),
  ADD KEY `fk_plagas_factura` (`factura_id`);

ALTER TABLE `distritos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

ALTER TABLE `edificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_edif_parque` (`parque_numero`);

ALTER TABLE `facturas`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `factura_numeros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fn_factura` (`factura_id`);

ALTER TABLE `iluminacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ilu_parque` (`parque_numero`),
  ADD KEY `fk_ilu_distrito` (`distrito_id`);

ALTER TABLE `inspecciones_vegetacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_veg_parque` (`parque_numero`);

ALTER TABLE `intervenciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_interv_control` (`control_plaga_id`);

ALTER TABLE `inventario_levantamiento`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parque_numero` (`parque_numero`);

ALTER TABLE `mobiliario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mobiliario_parque` (`parque_numero`);

ALTER TABLE `obras_cerramiento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_obras_parque` (`parque_numero`),
  ADD KEY `fk_obras_factura` (`factura_id`);

ALTER TABLE `parques`
  ADD PRIMARY KEY (`numero`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD UNIQUE KEY `id_finca_municipal` (`id_finca_municipal`),
  ADD KEY `fk_parques_distrito` (`distrito_id`);

ALTER TABLE `plaga_facturas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pf_cp` (`control_plaga_id`);

ALTER TABLE `reportes_aguas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_aguas_parque` (`parque_numero`);

ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

ALTER TABLE `rotulos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_rotulos_parque` (`parque_numero`);

ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `fk_usuarios_rol` (`rol_id`);

ALTER TABLE `zonas_verdes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_zv_parque` (`parque_numero`);

ALTER TABLE `auditoria`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

ALTER TABLE `basureros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `canchas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `cerramientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `control_plagas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `distritos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `edificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `facturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `factura_numeros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `iluminacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `inspecciones_vegetacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `intervenciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `inventario_levantamiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `mobiliario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `obras_cerramiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `plaga_facturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `reportes_aguas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `rotulos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `zonas_verdes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `basureros`
  ADD CONSTRAINT `fk_bas_distrito` FOREIGN KEY (`distrito_id`) REFERENCES `distritos` (`id`),
  ADD CONSTRAINT `fk_bas_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE SET NULL;

ALTER TABLE `canchas`
  ADD CONSTRAINT `fk_canchas_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `cerramientos`
  ADD CONSTRAINT `fk_cerr_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `control_plagas`
  ADD CONSTRAINT `fk_plagas_factura` FOREIGN KEY (`factura_id`) REFERENCES `facturas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_plagas_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `edificaciones`
  ADD CONSTRAINT `fk_edif_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `factura_numeros`
  ADD CONSTRAINT `fk_fn_factura` FOREIGN KEY (`factura_id`) REFERENCES `facturas` (`id`) ON DELETE CASCADE;

ALTER TABLE `iluminacion`
  ADD CONSTRAINT `fk_ilu_distrito` FOREIGN KEY (`distrito_id`) REFERENCES `distritos` (`id`),
  ADD CONSTRAINT `fk_ilu_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE SET NULL;

ALTER TABLE `inspecciones_vegetacion`
  ADD CONSTRAINT `fk_veg_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `intervenciones`
  ADD CONSTRAINT `fk_interv_control` FOREIGN KEY (`control_plaga_id`) REFERENCES `control_plagas` (`id`) ON DELETE CASCADE;

ALTER TABLE `inventario_levantamiento`
  ADD CONSTRAINT `fk_levant_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `mobiliario`
  ADD CONSTRAINT `fk_mobiliario_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `obras_cerramiento`
  ADD CONSTRAINT `fk_obras_factura` FOREIGN KEY (`factura_id`) REFERENCES `facturas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_obras_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE SET NULL;

ALTER TABLE `parques`
  ADD CONSTRAINT `fk_parques_distrito` FOREIGN KEY (`distrito_id`) REFERENCES `distritos` (`id`);

ALTER TABLE `plaga_facturas`
  ADD CONSTRAINT `fk_pf_cp` FOREIGN KEY (`control_plaga_id`) REFERENCES `control_plagas` (`id`) ON DELETE CASCADE;

ALTER TABLE `reportes_aguas`
  ADD CONSTRAINT `fk_aguas_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `rotulos`
  ADD CONSTRAINT `fk_rotulos_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);

ALTER TABLE `zonas_verdes`
  ADD CONSTRAINT `fk_zv_parque` FOREIGN KEY (`parque_numero`) REFERENCES `parques` (`numero`) ON DELETE CASCADE;

-- ============================================================
-- DATOS DE EJEMPLO
-- ============================================================

INSERT INTO roles (id, nombre, descripcion) VALUES
  (1, 'Administrador', 'Acceso total al sistema'),
  (2, 'Inspector', 'Registra inventario e inspecciones'),
  (3, 'Consulta', 'Solo lectura y reportes');

INSERT INTO distritos (id, nombre) VALUES
  (1, 'San Pedro'),
  (2, 'Sabanilla'),
  (3, 'Mercedes'),
  (4, 'San Rafael');

-- Contraseña de todos los usuarios de ejemplo: Demo2026!
INSERT INTO usuarios (id, rol_id, nombre, correo, password_hash) VALUES
  (1, 1, 'Administradora Demo', 'admin@ejemplo.com', '$2y$10$NTx4xmtDWtYZ3raSIqJUG.kXtUxLh6OA6YYAUHd2a/mNULiW57N6u'),
  (2, 2, 'Inspector Demo', 'inspector@ejemplo.com', '$2y$10$NTx4xmtDWtYZ3raSIqJUG.kXtUxLh6OA6YYAUHd2a/mNULiW57N6u'),
  (3, 3, 'Consulta Demo', 'consulta@ejemplo.com', '$2y$10$NTx4xmtDWtYZ3raSIqJUG.kXtUxLh6OA6YYAUHd2a/mNULiW57N6u');

INSERT INTO parques (numero, nombre, numero_finca, distrito_id, barrio, latitud, longitud, descripcion) VALUES
  (1, 'Parque Los Colibríes', 'DEMO-1001', 3, 'Barrio de ejemplo', 9.9359109, -84.0641141, 'Parque de ejemplo con datos inventados.'),
  (2, 'Parque El Guayacán', 'DEMO-1002', 3, 'Barrio de ejemplo', 9.9333808, -84.0612852, 'Parque de ejemplo con datos inventados.'),
  (3, 'Parque La Ceiba Azul', 'DEMO-1003', 2, 'Barrio de ejemplo', 9.946336, -84.0402543, 'Parque de ejemplo con datos inventados.'),
  (4, 'Parque Las Heliconias', 'DEMO-1004', 2, 'Barrio de ejemplo', 9.9450074, -84.0317866, 'Parque de ejemplo con datos inventados.'),
  (5, 'Parque El Quetzal', 'DEMO-1005', 1, 'Barrio de ejemplo', 9.9354861, -84.0539278, 'Parque de ejemplo con datos inventados.'),
  (6, 'Parque Los Yigüirros', 'DEMO-1006', 3, 'Barrio de ejemplo', 9.9380878, -84.0569717, 'Parque de ejemplo con datos inventados.'),
  (7, 'Parque La Mariposa', 'DEMO-1007', 1, 'Barrio de ejemplo', 9.9278578, -84.0549538, 'Parque de ejemplo con datos inventados.'),
  (8, 'Parque El Roble Alto', 'DEMO-1008', 3, 'Barrio de ejemplo', 9.9384076, -84.0645403, 'Parque de ejemplo con datos inventados.'),
  (9, 'Parque Las Orquídeas', 'DEMO-1009', 1, 'Barrio de ejemplo', 9.9249714, -84.0535984, 'Parque de ejemplo con datos inventados.'),
  (10, 'Parque El Jaúl', 'DEMO-1010', 2, 'Barrio de ejemplo', 9.9442517, -84.0335489, 'Parque de ejemplo con datos inventados.'),
  (11, 'Parque Los Helechos', 'DEMO-1011', 1, 'Barrio de ejemplo', 9.9340738, -84.044215, 'Parque de ejemplo con datos inventados.'),
  (12, 'Parque La Guaria', 'DEMO-1012', 3, 'Barrio de ejemplo', 9.9409176, -84.0568031, 'Parque de ejemplo con datos inventados.'),
  (13, 'Parque El Cenízaro', 'DEMO-1013', 1, 'Barrio de ejemplo', 9.9295349, -84.055048, 'Parque de ejemplo con datos inventados.'),
  (14, 'Parque Las Lapas', 'DEMO-1014', 3, 'Barrio de ejemplo', 9.9384557, -84.0657223, 'Parque de ejemplo con datos inventados.'),
  (15, 'Parque El Poró', 'DEMO-1015', 2, 'Barrio de ejemplo', 9.9483221, -84.0353754, 'Parque de ejemplo con datos inventados.'),
  (16, 'Parque Los Tucanes', 'DEMO-1016', 1, 'Barrio de ejemplo', 9.9352422, -84.0553233, 'Parque de ejemplo con datos inventados.'),
  (17, 'Parque La Pochota', 'DEMO-1017', 4, 'Barrio de ejemplo', 9.9346882, -84.0249873, 'Parque de ejemplo con datos inventados.'),
  (18, 'Parque El Higuerón', 'DEMO-1018', 4, 'Barrio de ejemplo', 9.9293716, -84.0313701, 'Parque de ejemplo con datos inventados.'),
  (19, 'Parque Las Luciérnagas', 'DEMO-1019', 2, 'Barrio de ejemplo', 9.9478578, -84.0327779, 'Parque de ejemplo con datos inventados.'),
  (20, 'Parque El Cristóbal', 'DEMO-1020', 2, 'Barrio de ejemplo', 9.9503669, -84.0415788, 'Parque de ejemplo con datos inventados.'),
  (21, 'Parque Los Almendros', 'DEMO-1021', 2, 'Barrio de ejemplo', 9.9394735, -84.0377034, 'Parque de ejemplo con datos inventados.'),
  (22, 'Parque La Veranera', 'DEMO-1022', 4, 'Barrio de ejemplo', 9.9244148, -84.0221725, 'Parque de ejemplo con datos inventados.'),
  (23, 'Parque El Espavel', 'DEMO-1023', 4, 'Barrio de ejemplo', 9.9312593, -84.0333285, 'Parque de ejemplo con datos inventados.'),
  (24, 'Parque Las Ardillas', 'DEMO-1024', 2, 'Barrio de ejemplo', 9.9473035, -84.0408577, 'Parque de ejemplo con datos inventados.'),
  (25, 'Parque El Laurel', 'DEMO-1025', 1, 'Barrio de ejemplo', 9.9251019, -84.0458779, 'Parque de ejemplo con datos inventados.'),
  (26, 'Parque Los Bambúes', 'DEMO-1026', 4, 'Barrio de ejemplo', 9.934084, -84.0249909, 'Parque de ejemplo con datos inventados.'),
  (27, 'Parque La Rana Verde', 'DEMO-1027', 2, 'Barrio de ejemplo', 9.9397464, -84.0362229, 'Parque de ejemplo con datos inventados.'),
  (28, 'Parque El Malinche', 'DEMO-1028', 3, 'Barrio de ejemplo', 9.9410717, -84.0666793, 'Parque de ejemplo con datos inventados.'),
  (29, 'Parque Las Palmeras', 'DEMO-1029', 1, 'Barrio de ejemplo', 9.925058, -84.0449079, 'Parque de ejemplo con datos inventados.'),
  (30, 'Parque El Targuá', 'DEMO-1030', 1, 'Barrio de ejemplo', 9.9286831, -84.0502892, 'Parque de ejemplo con datos inventados.'),
  (31, 'Parque Los Girasoles', 'DEMO-1031', 4, 'Barrio de ejemplo', 9.9246275, -84.0308617, 'Parque de ejemplo con datos inventados.'),
  (32, 'Parque La Cascada', 'DEMO-1032', 3, 'Barrio de ejemplo', 9.9330315, -84.065029, 'Parque de ejemplo con datos inventados.'),
  (33, 'Parque El Mirador', 'DEMO-1033', 1, 'Barrio de ejemplo', 9.9354991, -84.0531998, 'Parque de ejemplo con datos inventados.'),
  (34, 'Parque Las Mimosas', 'DEMO-1034', 2, 'Barrio de ejemplo', 9.94355, -84.0302215, 'Parque de ejemplo con datos inventados.'),
  (35, 'Parque El Nance', 'DEMO-1035', 3, 'Barrio de ejemplo', 9.9392133, -84.0611258, 'Parque de ejemplo con datos inventados.'),
  (36, 'Parque Los Jilgueros', 'DEMO-1036', 1, 'Barrio de ejemplo', 9.9340705, -84.0547633, 'Parque de ejemplo con datos inventados.');

INSERT INTO inventario_levantamiento (parque_numero, accesos_total, accesos_con_rampa, accesos_sin_rampa, rampas_cumplen, desnivel_acceso, acera_externa, acera_ext_buena_m, acera_interna, senderos, agua_potable, electricidad, alumbrado_cnfl, camaras_muni, parque_canino, fecha_levantamiento) VALUES
  (1, 5, 3, 2, 'No', 'Alto', 'Si', 68, 'No', 'Si', 'Si', 'Si', 'Si', 'Si', 'No', CURDATE() - INTERVAL 47 DAY),
  (2, 5, 1, 4, 'Parcialmente', 'Bajo', 'Si', 31, 'Si', 'No', 'Si', 'No', 'Si', 'No', 'No', CURDATE() - INTERVAL 186 DAY),
  (3, 4, 2, 2, 'No', 'Bajo', 'No', 51, 'Si', 'Si', 'Si', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 187 DAY),
  (4, 5, 3, 2, 'Parcialmente', 'Alto', 'Si', 42, 'Si', 'No', 'Si', 'Si', 'Si', 'Si', 'No', CURDATE() - INTERVAL 57 DAY),
  (5, 2, 1, 1, 'Parcialmente', 'Bajo', 'Si', 85, 'No', 'No', 'Si', 'Si', 'Si', 'No', 'Si', CURDATE() - INTERVAL 197 DAY),
  (6, 2, 1, 1, 'Si', 'Alto', 'No', 17, 'No', 'No', 'Si', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 185 DAY),
  (7, 5, 5, 0, 'Si', 'Bajo', 'Si', 29, 'Si', 'No', 'Si', 'No', 'Si', 'Si', 'No', CURDATE() - INTERVAL 52 DAY),
  (8, 1, 1, 0, 'Parcialmente', 'Medio', 'Si', 32, 'Si', 'No', 'Si', 'Si', 'No', 'No', 'No', CURDATE() - INTERVAL 65 DAY),
  (9, 4, 1, 3, 'Parcialmente', 'Alto', 'Si', 51, 'Si', 'Si', 'Si', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 70 DAY),
  (10, 4, 0, 4, 'Si', 'Alto', 'Si', 49, 'No', 'Si', 'No', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 85 DAY),
  (11, 3, 1, 2, 'Si', 'Medio', 'Si', 43, 'Si', 'Si', 'Si', 'Si', 'No', 'No', 'No', CURDATE() - INTERVAL 91 DAY),
  (12, 3, 1, 2, 'Si', 'Medio', 'Si', 65, 'Si', 'No', 'Si', 'No', 'Si', 'No', 'No', CURDATE() - INTERVAL 158 DAY),
  (13, 3, 3, 0, 'No', 'Medio', 'No', 59, 'Si', 'No', 'Si', 'Si', 'No', 'No', 'No', CURDATE() - INTERVAL 150 DAY),
  (14, 4, 4, 0, 'Si', 'Alto', 'Si', 52, 'No', 'Si', 'Si', 'No', 'Si', 'No', 'Si', CURDATE() - INTERVAL 198 DAY),
  (15, 2, 0, 2, 'Si', 'Medio', 'Si', 53, 'Si', 'Si', 'No', 'Si', 'Si', 'Si', 'No', CURDATE() - INTERVAL 26 DAY),
  (16, 4, 4, 0, 'Si', 'Alto', 'Si', 39, 'Si', 'No', 'Si', 'No', 'Si', 'No', 'No', CURDATE() - INTERVAL 25 DAY),
  (17, 1, 0, 1, 'Si', 'Alto', 'Si', 69, 'Si', 'No', 'No', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 28 DAY),
  (18, 5, 5, 0, 'Parcialmente', 'Bajo', 'Si', 81, 'No', 'Si', 'No', 'Si', 'Si', 'Si', 'No', CURDATE() - INTERVAL 183 DAY),
  (19, 4, 3, 1, 'Si', 'Bajo', 'Si', 67, 'No', 'No', 'Si', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 149 DAY),
  (20, 3, 2, 1, 'No', 'Medio', 'Si', 50, 'Si', 'No', 'Si', 'No', 'Si', 'No', 'No', CURDATE() - INTERVAL 26 DAY),
  (21, 4, 0, 4, 'Si', 'Alto', 'Si', 64, 'Si', 'Si', 'No', 'Si', 'Si', 'No', 'Si', CURDATE() - INTERVAL 105 DAY),
  (22, 4, 4, 0, 'Parcialmente', 'Medio', 'Si', 61, 'Si', 'Si', 'Si', 'No', 'Si', 'Si', 'No', CURDATE() - INTERVAL 145 DAY),
  (23, 3, 3, 0, 'Parcialmente', 'Bajo', 'No', 64, 'No', 'No', 'Si', 'No', 'Si', 'Si', 'No', CURDATE() - INTERVAL 66 DAY),
  (24, 1, 0, 1, 'Parcialmente', 'Medio', 'Si', 24, 'No', 'Si', 'No', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 84 DAY),
  (25, 3, 1, 2, 'Parcialmente', 'Bajo', 'Si', 71, 'No', 'Si', 'No', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 184 DAY),
  (26, 4, 1, 3, 'No', 'Bajo', 'Si', 49, 'No', 'No', 'No', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 194 DAY),
  (27, 4, 0, 4, 'Si', 'Alto', 'Si', 24, 'Si', 'Si', 'Si', 'Si', 'Si', 'Si', 'No', CURDATE() - INTERVAL 154 DAY),
  (28, 2, 1, 1, 'Si', 'Alto', 'Si', 76, 'Si', 'No', 'Si', 'Si', 'No', 'Si', 'Si', CURDATE() - INTERVAL 72 DAY),
  (29, 4, 3, 1, 'Si', 'Bajo', 'Si', 77, 'No', 'No', 'Si', 'No', 'Si', 'No', 'No', CURDATE() - INTERVAL 97 DAY),
  (30, 4, 1, 3, 'Si', 'Alto', 'Si', 10, 'Si', 'No', 'No', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 136 DAY),
  (31, 1, 1, 0, 'No', 'Medio', 'Si', 56, 'No', 'No', 'Si', 'No', 'Si', 'Si', 'No', CURDATE() - INTERVAL 44 DAY),
  (32, 3, 2, 1, 'Si', 'Medio', 'Si', 37, 'No', 'Si', 'No', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 98 DAY),
  (33, 3, 2, 1, 'Si', 'Bajo', 'No', 90, 'No', 'Si', 'Si', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 190 DAY),
  (34, 1, 1, 0, 'No', 'Bajo', 'Si', 81, 'No', 'No', 'Si', 'No', 'Si', 'No', 'No', CURDATE() - INTERVAL 123 DAY),
  (35, 3, 2, 1, 'Si', 'Bajo', 'No', 78, 'No', 'Si', 'Si', 'Si', 'Si', 'No', 'No', CURDATE() - INTERVAL 151 DAY),
  (36, 3, 3, 0, 'Parcialmente', 'Alto', 'Si', 83, 'Si', 'Si', 'Si', 'No', 'No', 'Si', 'No', CURDATE() - INTERVAL 71 DAY);

INSERT INTO mobiliario (parque_numero, tipo, material, estado, accesible) VALUES
  (1, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'Si'),
  (1, 'Basurero', 'Metal', 'Malo', 'No'),
  (1, 'Banca', 'Madera', 'Bueno', 'No'),
  (1, 'Rotulo', 'Acero_inoxidable', 'Malo', 'Si'),
  (2, 'Set infantiles B', 'Plástico', 'Bueno', 'No'),
  (2, 'Rotulo', 'Acero_inoxidable', 'Bueno', 'No'),
  (2, 'Ejercicios C', 'Hierro', 'Regular', 'No'),
  (3, 'Basurero', 'Metal', 'Bueno', 'No'),
  (3, 'Set infantiles B', 'Plástico', 'Bueno', 'Si'),
  (3, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'Si'),
  (3, 'Banca', 'Madera', 'Regular', 'Si'),
  (3, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'Si'),
  (4, 'Ejercicios C', 'Hierro', 'Bueno', 'Si'),
  (4, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'Si'),
  (4, 'Rotulo', 'Acero_inoxidable', 'Bueno', 'No'),
  (4, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'No'),
  (4, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (5, 'Set infantiles B', 'Plástico', 'Bueno', 'Si'),
  (5, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (6, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'Si'),
  (6, 'Basurero', 'Metal', 'Bueno', 'Si'),
  (7, 'Ejercicios C', 'Hierro', 'Bueno', 'Si'),
  (7, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'Si'),
  (7, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (7, 'Banca', 'Madera', 'Malo', 'Si'),
  (7, 'Set infantiles B', 'Plástico', 'Bueno', 'Si'),
  (8, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (8, 'Set infantiles A', 'Metal,Plástico', 'Malo', 'No'),
  (9, 'Banca', 'Madera', 'Bueno', 'Si'),
  (9, 'Ejercicios C', 'Hierro', 'Regular', 'Si'),
  (9, 'Basurero', 'Metal', 'Bueno', 'Si'),
  (10, 'Banca', 'Madera', 'Bueno', 'Si'),
  (10, 'Set infantiles A', 'Metal,Plástico', 'Regular', 'Si'),
  (10, 'Set de mesa y bancas', 'Concreto', 'Regular', 'Si'),
  (11, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'No'),
  (11, 'Banca', 'Concreto', 'Bueno', 'No'),
  (11, 'Basurero', 'Metal', 'Bueno', 'Si'),
  (12, 'Banca', 'Concreto', 'Malo', 'No'),
  (12, 'Ejercicios C', 'Hierro', 'Malo', 'No'),
  (12, 'Rotulo', 'Acero_inoxidable', 'Malo', 'Si'),
  (12, 'Banca', 'Madera', 'Regular', 'Si'),
  (13, 'Ejercicios C', 'Hierro', 'Regular', 'No'),
  (13, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'No'),
  (13, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'Si'),
  (13, 'Banca', 'Madera', 'Bueno', 'No'),
  (14, 'Ejercicios C', 'Hierro', 'Bueno', 'Si'),
  (14, 'Basurero', 'Metal', 'Bueno', 'Si'),
  (14, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'No'),
  (15, 'Set infantiles B', 'Plástico', 'Bueno', 'No'),
  (15, 'Rotulo', 'Acero_inoxidable', 'Bueno', 'Si'),
  (15, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'No'),
  (16, 'Ejercicios C', 'Hierro', 'Bueno', 'No'),
  (16, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'No'),
  (16, 'Set infantiles B', 'Plástico', 'Bueno', 'Si'),
  (17, 'Set infantiles B', 'Plástico', 'Bueno', 'Si'),
  (17, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'Si'),
  (17, 'Set infantiles A', 'Metal,Plástico', 'Regular', 'Si'),
  (18, 'Rotulo', 'Acero_inoxidable', 'Bueno', 'Si'),
  (18, 'Set infantiles B', 'Plástico', 'Bueno', 'No'),
  (18, 'Ejercicios C', 'Hierro', 'Bueno', 'No'),
  (18, 'Set infantiles A', 'Metal,Plástico', 'Regular', 'Si'),
  (19, 'Banca', 'Concreto', 'Malo', 'No'),
  (19, 'Set de mesa y bancas', 'Concreto', 'Malo', 'No'),
  (19, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'Si'),
  (19, 'Rotulo', 'Acero_inoxidable', 'Regular', 'No'),
  (20, 'Rotulo', 'Acero_inoxidable', 'Malo', 'No'),
  (20, 'Set infantiles B', 'Plástico', 'Regular', 'No'),
  (21, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (21, 'Banca', 'Madera', 'Bueno', 'Si'),
  (21, 'Set infantiles B', 'Plástico', 'Bueno', 'No'),
  (21, 'Ejercicios C', 'Hierro', 'Bueno', 'Si'),
  (21, 'Basurero', 'Metal', 'Bueno', 'Si'),
  (22, 'Basurero', 'Metal', 'Bueno', 'No'),
  (22, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'Si'),
  (22, 'Ejercicios C', 'Hierro', 'Bueno', 'No'),
  (22, 'Set infantiles A', 'Metal,Plástico', 'Regular', 'Si'),
  (22, 'Banca', 'Concreto', 'Bueno', 'No'),
  (23, 'Set infantiles A', 'Metal,Plástico', 'Malo', 'Si'),
  (23, 'Banca', 'Concreto', 'Bueno', 'No'),
  (24, 'Set infantiles B', 'Plástico', 'Bueno', 'Si'),
  (24, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'Si'),
  (24, 'Set infantiles A', 'Metal,Plástico', 'Regular', 'Si'),
  (24, 'Ejercicios C', 'Hierro', 'Bueno', 'Si'),
  (24, 'Basurero', 'Metal', 'Bueno', 'Si'),
  (25, 'Banca', 'Madera', 'Bueno', 'Si'),
  (25, 'Set infantiles B', 'Plástico', 'Regular', 'No'),
  (25, 'Basurero', 'Metal', 'Regular', 'No'),
  (25, 'Rotulo', 'Acero_inoxidable', 'Bueno', 'Si'),
  (25, 'Set de mesa y bancas', 'Concreto', 'Regular', 'No'),
  (26, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (26, 'Banca', 'Madera', 'Regular', 'Si'),
  (27, 'Banca', 'Madera', 'Regular', 'Si'),
  (27, 'Set infantiles A', 'Metal,Plástico', 'Regular', 'Si'),
  (27, 'Banca', 'Concreto', 'Bueno', 'No'),
  (28, 'Rotulo', 'Acero_inoxidable', 'Bueno', 'No'),
  (28, 'Set infantiles B', 'Plástico', 'Regular', 'No'),
  (28, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (29, 'Rotulo', 'Acero_inoxidable', 'Bueno', 'Si'),
  (29, 'Banca', 'Madera', 'Bueno', 'No'),
  (29, 'Set de mesa y bancas', 'Concreto', 'Regular', 'No'),
  (30, 'Set infantiles A', 'Metal,Plástico', 'Regular', 'Si'),
  (30, 'Ejercicios C', 'Hierro', 'Malo', 'No'),
  (30, 'Set infantiles B', 'Plástico', 'Regular', 'Si'),
  (30, 'Banca', 'Concreto', 'Bueno', 'No'),
  (31, 'Set de mesa y bancas', 'Concreto', 'Regular', 'Si'),
  (31, 'Banca', 'Madera', 'Malo', 'Si'),
  (32, 'Banca', 'Concreto', 'Regular', 'No'),
  (32, 'Set infantiles A', 'Metal,Plástico', 'Bueno', 'Si'),
  (32, 'Set de mesa y bancas', 'Concreto', 'Regular', 'No'),
  (32, 'Ejercicios C', 'Hierro', 'Bueno', 'No'),
  (32, 'Set infantiles B', 'Plástico', 'Bueno', 'No'),
  (33, 'Banca', 'Concreto', 'Bueno', 'Si'),
  (33, 'Banca', 'Madera', 'Bueno', 'No'),
  (33, 'Ejercicios C', 'Hierro', 'Regular', 'Si'),
  (33, 'Basurero', 'Metal', 'Regular', 'No'),
  (33, 'Set infantiles B', 'Plástico', 'Bueno', 'Si'),
  (34, 'Basurero', 'Metal', 'Regular', 'Si'),
  (34, 'Set de mesa y bancas', 'Concreto', 'Malo', 'No'),
  (35, 'Ejercicios C', 'Hierro', 'Bueno', 'Si'),
  (35, 'Set de mesa y bancas', 'Concreto', 'Bueno', 'No'),
  (35, 'Basurero', 'Metal', 'Regular', 'No'),
  (36, 'Banca', 'Concreto', 'Bueno', 'No'),
  (36, 'Ejercicios C', 'Hierro', 'Bueno', 'No');

INSERT INTO canchas (parque_numero, existe, cantidad, deportes, estado_loza, estado_equipo, estado_demarc) VALUES
  (1, 'Si', 1, 'Fut5', 'Bueno', 'Regular', 'Regular'),
  (2, 'Si', 1, 'Baloncesto', 'Malo', 'Bueno', 'Malo'),
  (3, 'No', NULL, NULL, NULL, NULL, NULL),
  (4, 'No', NULL, NULL, NULL, NULL, NULL),
  (5, 'Si', 1, 'Futbol_sala', 'Bueno', 'Regular', 'Bueno'),
  (6, 'Si', 1, 'Baloncesto', 'Bueno', 'Bueno', 'Malo'),
  (7, 'Si', 1, 'Baloncesto,Fut5', 'Bueno', 'Bueno', 'Malo'),
  (8, 'Si', 1, 'Futbol_sala', 'Regular', 'Regular', 'Malo'),
  (9, 'Si', 1, 'Baloncesto,Fut5', 'Bueno', 'Bueno', 'Malo'),
  (10, 'Si', 1, 'Futbol_sala', 'Regular', 'Malo', 'Regular'),
  (11, 'No', NULL, NULL, NULL, NULL, NULL),
  (12, 'No', NULL, NULL, NULL, NULL, NULL),
  (13, 'Si', 1, 'Baloncesto', 'Bueno', 'Bueno', 'Bueno'),
  (14, 'No', NULL, NULL, NULL, NULL, NULL),
  (15, 'No', NULL, NULL, NULL, NULL, NULL),
  (16, 'No', NULL, NULL, NULL, NULL, NULL),
  (17, 'Si', 1, 'Baloncesto,Fut5', 'Bueno', 'Bueno', 'Bueno'),
  (18, 'No', NULL, NULL, NULL, NULL, NULL),
  (19, 'No', NULL, NULL, NULL, NULL, NULL),
  (20, 'Si', 1, 'Futbol_sala', 'Bueno', 'Regular', 'Bueno'),
  (21, 'No', NULL, NULL, NULL, NULL, NULL),
  (22, 'Si', 1, 'Fut5', 'Regular', 'Bueno', 'Bueno'),
  (23, 'Si', 1, 'Baloncesto,Fut5', 'Malo', 'Malo', 'Bueno'),
  (24, 'No', NULL, NULL, NULL, NULL, NULL),
  (25, 'No', NULL, NULL, NULL, NULL, NULL),
  (26, 'Si', 1, 'Fut5', 'Bueno', 'Bueno', 'Regular'),
  (27, 'No', NULL, NULL, NULL, NULL, NULL),
  (28, 'Si', 1, 'Fut5', 'Regular', 'Bueno', 'Bueno'),
  (29, 'Si', 1, 'Baloncesto,Fut5', 'Bueno', 'Bueno', 'Regular'),
  (30, 'No', NULL, NULL, NULL, NULL, NULL),
  (31, 'Si', 1, 'Baloncesto', 'Regular', 'Bueno', 'Bueno'),
  (32, 'No', NULL, NULL, NULL, NULL, NULL),
  (33, 'No', NULL, NULL, NULL, NULL, NULL),
  (34, 'Si', 1, 'Baloncesto', 'Regular', 'Bueno', 'Bueno'),
  (35, 'Si', 1, 'Fut5', 'Malo', 'Bueno', 'Bueno'),
  (36, 'Si', 1, 'Baloncesto', 'Regular', 'Bueno', 'Regular');

INSERT INTO cerramientos (parque_numero, existe, tipo, estado, altura_m, extension_m) VALUES
  (1, 'Si', 'Tapia_ajena', 'Bueno', 3, 72),
  (2, 'Si', 'Malla', 'Regular', 3, 53),
  (3, 'Si', 'Tapia_ajena', 'Regular', 2.4, 94),
  (4, 'Si', 'Pared_casa', 'Malo', 3, 99),
  (5, 'Si', 'Tapia_ajena', 'Bueno', 3, 126),
  (6, 'Si', 'Tapia_ajena', 'Bueno', 1.5, 35),
  (7, 'Si', 'Tapia_ajena', 'Bueno', 1.5, 36),
  (8, 'Si', 'Pared_casa', 'Bueno', 1.5, 117),
  (9, 'Si', 'Malla', 'Bueno', 2, 41),
  (10, 'Si', 'Pared_casa', 'Bueno', 2.4, 33),
  (11, 'Si', 'Malla', 'Bueno', 1.5, 97),
  (12, 'Si', 'Malla', 'Bueno', 2.4, 55),
  (13, 'Si', 'Tapia_propia', 'Bueno', 3, 105),
  (14, 'Si', 'Pared_casa', 'Bueno', 3, 53),
  (15, 'Si', 'Tapia_propia', 'Bueno', 1.5, 65),
  (16, 'Si', 'Pared_casa', 'Bueno', 1.5, 36),
  (17, 'Si', 'Pared_casa', 'Bueno', 3, 53),
  (18, 'Si', 'Pared_casa', 'Bueno', 2, 30),
  (19, 'Si', 'Tapia_ajena', 'Malo', 2.4, 95),
  (20, 'Si', 'Malla', 'Bueno', 3, 113),
  (21, 'Si', 'Tapia_ajena', 'Bueno', 1.5, 60),
  (22, 'Si', 'Tapia_propia', 'Regular', 1.5, 25),
  (23, 'Si', 'Tapia_propia', 'Regular', 2.4, 122),
  (24, 'Si', 'Tapia_ajena', 'Bueno', 2, 41),
  (25, 'Si', 'Tapia_propia', 'Bueno', 3, 26),
  (26, 'Si', 'Tapia_ajena', 'Bueno', 1.5, 132),
  (27, 'Si', 'Tapia_ajena', 'Bueno', 2, 27),
  (28, 'Si', 'Tapia_ajena', 'Regular', 3, 130),
  (29, 'Si', 'Tapia_ajena', 'Bueno', 3, 137),
  (30, 'Si', 'Tapia_ajena', 'Bueno', 1.5, 62),
  (31, 'Si', 'Malla', 'Malo', 3, 69),
  (32, 'Si', 'Malla', 'Bueno', 1.5, 85),
  (33, 'Si', 'Malla', 'Bueno', 3, 114),
  (34, 'Si', 'Tapia_propia', 'Malo', 2, 74),
  (35, 'Si', 'Malla', 'Bueno', 2.4, 65),
  (36, 'Si', 'Tapia_propia', 'Bueno', 1.5, 78);

INSERT INTO zonas_verdes (parque_numero, existe, extension_m2) VALUES
  (1, 'Si', 2435),
  (2, 'Si', 2399),
  (3, 'Si', 1213),
  (4, 'Si', 652),
  (5, 'Si', 325),
  (6, 'Si', 571),
  (7, 'Si', 2313),
  (8, 'Si', 2365),
  (9, 'No', NULL),
  (10, 'Si', 2479),
  (11, 'Si', 1355),
  (12, 'Si', 934),
  (13, 'Si', 1472),
  (14, 'Si', 1866),
  (15, 'Si', 1148),
  (16, 'No', NULL),
  (17, 'Si', 84),
  (18, 'Si', 1804),
  (19, 'Si', 1519),
  (20, 'Si', 1549),
  (21, 'Si', 459),
  (22, 'Si', 1131),
  (23, 'Si', 724),
  (24, 'No', NULL),
  (25, 'Si', 473),
  (26, 'Si', 1370),
  (27, 'Si', 1153),
  (28, 'Si', 2225),
  (29, 'Si', 1669),
  (30, 'Si', 1103),
  (31, 'Si', 1287),
  (32, 'Si', 503),
  (33, 'Si', 2452),
  (34, 'Si', 1196),
  (35, 'Si', 1291),
  (36, 'No', NULL);

INSERT INTO facturas (id, anio, proveedor, monto_total, estado, oc, observaciones) VALUES
  (1, YEAR(CURDATE()), 'Ferretería Ejemplo Norte', 4000000, 'Pendiente', 'OC-DEMO-01', 'Orden de ejemplo'),
  (2, YEAR(CURDATE()), 'Jardines de Prueba S.A.', 6500000, 'Pendiente', 'OC-DEMO-02', 'Orden de ejemplo'),
  (3, YEAR(CURDATE()), 'Control de Plagas Ficticio', 3200000, 'Pendiente', 'OC-DEMO-03', 'Orden de ejemplo'),
  (4, YEAR(CURDATE()), 'Rótulos Imaginarios', 1800000, 'Pendiente', 'OC-DEMO-04', 'Orden de ejemplo'),
  (5, YEAR(CURDATE()), 'Iluminación Demo', 9000000, 'Pendiente', 'OC-DEMO-05', 'Orden de ejemplo');

INSERT INTO factura_numeros (factura_id, numero, monto) VALUES
  (1, 'FAC-DEMO-001', 387000.0),
  (1, 'FAC-DEMO-002', 502000.0),
  (2, 'FAC-DEMO-003', 1039000.0),
  (2, 'FAC-DEMO-004', 882000.0),
  (3, 'FAC-DEMO-005', 498000.0),
  (3, 'FAC-DEMO-006', 611000.0),
  (3, 'FAC-DEMO-007', 657000.0),
  (3, 'FAC-DEMO-008', 259000.0),
  (4, 'FAC-DEMO-009', 379000.0),
  (4, 'FAC-DEMO-010', 217000.0),
  (4, 'FAC-DEMO-011', 273000.0),
  (5, 'FAC-DEMO-012', 837000.0),
  (5, 'FAC-DEMO-013', 913000.0);

INSERT INTO control_plagas (id, parque_numero, anio, estado, ubicacion, plaga_activa, monto, medicion, fecha_reporte, fecha_medicion, totales_intervenciones, estado_pago) VALUES
  (1, 18, YEAR(CURDATE()), 'Inactivo, en garantia', 'Costado norte', 'Inactivo', 80000, '28m2', CURDATE() - INTERVAL 161 DAY, CURDATE() - INTERVAL 149 DAY, 2, 'Atendido'),
  (2, 12, YEAR(CURDATE()), 'Seguimiento, en garantia', 'Costado norte', 'Activo', 30000, '21m2', CURDATE() - INTERVAL 182 DAY, CURDATE() - INTERVAL 170 DAY, 5, 'Atendido'),
  (3, 1, YEAR(CURDATE()), 'Seguimiento', 'Por la malla', 'Inactivo', 68000, '16m2', CURDATE() - INTERVAL 166 DAY, CURDATE() - INTERVAL 154 DAY, 3, 'Pendiente'),
  (4, 18, YEAR(CURDATE()), 'Seguimiento', 'Zona de juegos', 'Inactivo', 55000, '27m2', CURDATE() - INTERVAL 92 DAY, CURDATE() - INTERVAL 80 DAY, 4, 'Atendido'),
  (5, 10, YEAR(CURDATE()), 'Seguimiento', 'Por la malla', 'Inactivo', 80000, '25m2', CURDATE() - INTERVAL 196 DAY, CURDATE() - INTERVAL 184 DAY, 4, 'Pendiente'),
  (6, 7, YEAR(CURDATE()), 'Inactivo, en garantia', 'Por la malla', 'Inactivo', 80000, '6m2', CURDATE() - INTERVAL 110 DAY, CURDATE() - INTERVAL 98 DAY, 1, 'Atendido'),
  (7, 6, YEAR(CURDATE()), 'Inactivo, en garantia', 'Zona de juegos', 'Inactivo', 68000, '24m2', CURDATE() - INTERVAL 120 DAY, CURDATE() - INTERVAL 108 DAY, 3, 'Atendido'),
  (8, 1, YEAR(CURDATE()), 'Seguimiento, en garantia', 'Por la malla', 'Activo', 95000, '5m2', CURDATE() - INTERVAL 179 DAY, CURDATE() - INTERVAL 167 DAY, 5, 'Pendiente'),
  (9, 7, YEAR(CURDATE()), 'Inactivo, en garantia', 'Por la malla', 'Activo', 120000, '16m2', CURDATE() - INTERVAL 184 DAY, CURDATE() - INTERVAL 172 DAY, 5, 'Atendido'),
  (10, 8, YEAR(CURDATE()), 'Seguimiento', 'Costado norte', 'Activo', 80000, '13m2', CURDATE() - INTERVAL 152 DAY, CURDATE() - INTERVAL 140 DAY, 2, 'Atendido'),
  (11, 9, YEAR(CURDATE()), 'Inactivo, en garantia', 'Por la malla', 'Inactivo', 95000, '9m2', CURDATE() - INTERVAL 188 DAY, CURDATE() - INTERVAL 176 DAY, 3, 'Pendiente'),
  (12, 6, YEAR(CURDATE()), 'Inactivo, en garantia', 'Zona de juegos', 'Inactivo', 30000, '23m2', CURDATE() - INTERVAL 183 DAY, CURDATE() - INTERVAL 171 DAY, 2, 'Atendido'),
  (13, 15, YEAR(CURDATE()), 'Inactivo, en garantia', 'Costado norte', 'Inactivo', 80000, '18m2', CURDATE() - INTERVAL 111 DAY, CURDATE() - INTERVAL 99 DAY, 3, 'Atendido'),
  (14, 1, YEAR(CURDATE()), 'Seguimiento', 'Por la malla', 'Activo', 42000, '10m2', CURDATE() - INTERVAL 100 DAY, CURDATE() - INTERVAL 88 DAY, 1, 'Pendiente'),
  (15, 14, YEAR(CURDATE()), 'Seguimiento, en garantia', 'Por la malla', 'Inactivo', 95000, '11m2', CURDATE() - INTERVAL 162 DAY, CURDATE() - INTERVAL 150 DAY, 5, 'Pendiente'),
  (16, 13, YEAR(CURDATE()), 'Seguimiento, en garantia', 'Por la malla', 'Activo', 68000, '8m2', CURDATE() - INTERVAL 159 DAY, CURDATE() - INTERVAL 147 DAY, 3, 'Pendiente'),
  (17, 1, YEAR(CURDATE()), 'Inactivo, en garantia', 'Junto a la cancha', 'Inactivo', 80000, '14m2', CURDATE() - INTERVAL 141 DAY, CURDATE() - INTERVAL 129 DAY, 5, 'Atendido'),
  (18, 11, YEAR(CURDATE()), 'Seguimiento', 'Costado norte', 'Inactivo', 68000, '16m2', CURDATE() - INTERVAL 192 DAY, CURDATE() - INTERVAL 180 DAY, 5, 'Pendiente'),
  (19, 13, YEAR(CURDATE()), 'Seguimiento, en garantia', 'Por la malla', 'Activo', 68000, '27m2', CURDATE() - INTERVAL 147 DAY, CURDATE() - INTERVAL 135 DAY, 5, 'Atendido'),
  (20, 11, YEAR(CURDATE()), 'Seguimiento', 'Zona de juegos', 'Inactivo', 42000, '22m2', CURDATE() - INTERVAL 159 DAY, CURDATE() - INTERVAL 147 DAY, 5, 'Pendiente'),
  (21, 7, YEAR(CURDATE()), 'Seguimiento, en garantia', 'Costado norte', 'Inactivo', 42000, '3m2', CURDATE() - INTERVAL 157 DAY, CURDATE() - INTERVAL 145 DAY, 3, 'Atendido'),
  (22, 6, YEAR(CURDATE()), 'Seguimiento', 'Junto a la cancha', 'Inactivo', 95000, '3m2', CURDATE() - INTERVAL 183 DAY, CURDATE() - INTERVAL 171 DAY, 1, 'Atendido');

INSERT INTO intervenciones (control_plaga_id, fecha) VALUES
  (1, CURDATE() - INTERVAL 147 DAY),
  (1, CURDATE() - INTERVAL 133 DAY),
  (2, CURDATE() - INTERVAL 168 DAY),
  (2, CURDATE() - INTERVAL 154 DAY),
  (2, CURDATE() - INTERVAL 140 DAY),
  (2, CURDATE() - INTERVAL 126 DAY),
  (2, CURDATE() - INTERVAL 112 DAY),
  (3, CURDATE() - INTERVAL 152 DAY),
  (3, CURDATE() - INTERVAL 138 DAY),
  (3, CURDATE() - INTERVAL 124 DAY),
  (4, CURDATE() - INTERVAL 78 DAY),
  (4, CURDATE() - INTERVAL 64 DAY),
  (4, CURDATE() - INTERVAL 50 DAY),
  (4, CURDATE() - INTERVAL 36 DAY),
  (5, CURDATE() - INTERVAL 182 DAY),
  (5, CURDATE() - INTERVAL 168 DAY),
  (5, CURDATE() - INTERVAL 154 DAY),
  (5, CURDATE() - INTERVAL 140 DAY),
  (6, CURDATE() - INTERVAL 96 DAY),
  (7, CURDATE() - INTERVAL 106 DAY),
  (7, CURDATE() - INTERVAL 92 DAY),
  (7, CURDATE() - INTERVAL 78 DAY),
  (8, CURDATE() - INTERVAL 165 DAY),
  (8, CURDATE() - INTERVAL 151 DAY),
  (8, CURDATE() - INTERVAL 137 DAY),
  (8, CURDATE() - INTERVAL 123 DAY),
  (8, CURDATE() - INTERVAL 109 DAY),
  (9, CURDATE() - INTERVAL 170 DAY),
  (9, CURDATE() - INTERVAL 156 DAY),
  (9, CURDATE() - INTERVAL 142 DAY),
  (9, CURDATE() - INTERVAL 128 DAY),
  (9, CURDATE() - INTERVAL 114 DAY),
  (10, CURDATE() - INTERVAL 138 DAY),
  (10, CURDATE() - INTERVAL 124 DAY),
  (11, CURDATE() - INTERVAL 174 DAY),
  (11, CURDATE() - INTERVAL 160 DAY),
  (11, CURDATE() - INTERVAL 146 DAY),
  (12, CURDATE() - INTERVAL 169 DAY),
  (12, CURDATE() - INTERVAL 155 DAY),
  (13, CURDATE() - INTERVAL 97 DAY),
  (13, CURDATE() - INTERVAL 83 DAY),
  (13, CURDATE() - INTERVAL 69 DAY),
  (14, CURDATE() - INTERVAL 86 DAY),
  (15, CURDATE() - INTERVAL 148 DAY),
  (15, CURDATE() - INTERVAL 134 DAY),
  (15, CURDATE() - INTERVAL 120 DAY),
  (15, CURDATE() - INTERVAL 106 DAY),
  (15, CURDATE() - INTERVAL 92 DAY),
  (16, CURDATE() - INTERVAL 145 DAY),
  (16, CURDATE() - INTERVAL 131 DAY),
  (16, CURDATE() - INTERVAL 117 DAY),
  (17, CURDATE() - INTERVAL 127 DAY),
  (17, CURDATE() - INTERVAL 113 DAY),
  (17, CURDATE() - INTERVAL 99 DAY),
  (17, CURDATE() - INTERVAL 85 DAY),
  (17, CURDATE() - INTERVAL 71 DAY),
  (18, CURDATE() - INTERVAL 178 DAY),
  (18, CURDATE() - INTERVAL 164 DAY),
  (18, CURDATE() - INTERVAL 150 DAY),
  (18, CURDATE() - INTERVAL 136 DAY),
  (18, CURDATE() - INTERVAL 122 DAY),
  (19, CURDATE() - INTERVAL 133 DAY),
  (19, CURDATE() - INTERVAL 119 DAY),
  (19, CURDATE() - INTERVAL 105 DAY),
  (19, CURDATE() - INTERVAL 91 DAY),
  (19, CURDATE() - INTERVAL 77 DAY),
  (20, CURDATE() - INTERVAL 145 DAY),
  (20, CURDATE() - INTERVAL 131 DAY),
  (20, CURDATE() - INTERVAL 117 DAY),
  (20, CURDATE() - INTERVAL 103 DAY),
  (20, CURDATE() - INTERVAL 89 DAY),
  (21, CURDATE() - INTERVAL 143 DAY),
  (21, CURDATE() - INTERVAL 129 DAY),
  (21, CURDATE() - INTERVAL 115 DAY),
  (22, CURDATE() - INTERVAL 169 DAY);

INSERT INTO plaga_facturas (control_plaga_id, numero, monto) VALUES
  (1, 'PLG-DEMO-001', 80000),
  (2, 'PLG-DEMO-002', 30000),
  (4, 'PLG-DEMO-004', 55000),
  (6, 'PLG-DEMO-006', 80000),
  (7, 'PLG-DEMO-007', 68000),
  (9, 'PLG-DEMO-009', 120000),
  (10, 'PLG-DEMO-010', 80000),
  (12, 'PLG-DEMO-012', 30000),
  (13, 'PLG-DEMO-013', 80000),
  (17, 'PLG-DEMO-017', 80000),
  (19, 'PLG-DEMO-019', 68000),
  (21, 'PLG-DEMO-021', 42000),
  (22, 'PLG-DEMO-022', 95000);

INSERT INTO reportes_aguas (parque_numero, zona_intervencion, medio_comunicacion, fecha_reporte, numero_reporte, motivo, estado) VALUES
  (1, 'Costado sur', 'correo', CURDATE() - INTERVAL 12 DAY, 'AG-DEMO-01', 'Salida de aguas', 'Abierto'),
  (4, 'Costado sur', 'correo', CURDATE() - INTERVAL 103 DAY, 'AG-DEMO-02', 'Salida de aguas', 'Terminado'),
  (7, 'Costado sur', 'correo', CURDATE() - INTERVAL 126 DAY, 'AG-DEMO-03', 'Salida de aguas', 'En proceso'),
  (9, 'Costado sur', 'correo', CURDATE() - INTERVAL 62 DAY, 'AG-DEMO-04', 'Salida de aguas', 'Abierto'),
  (12, 'Costado sur', 'correo', CURDATE() - INTERVAL 117 DAY, 'AG-DEMO-05', 'Salida de aguas', 'Terminado'),
  (15, 'Costado sur', 'correo', CURDATE() - INTERVAL 30 DAY, 'AG-DEMO-06', 'Salida de aguas', 'En proceso'),
  (21, 'Costado sur', 'correo', CURDATE() - INTERVAL 13 DAY, 'AG-DEMO-07', 'Salida de aguas', 'Abierto'),
  (30, 'Costado sur', 'correo', CURDATE() - INTERVAL 124 DAY, 'AG-DEMO-08', 'Salida de aguas', 'Terminado');

INSERT INTO inspecciones_vegetacion (parque_numero, detalle_reporte, detalle_mantenim, fecha_inspeccion) VALUES
  (1, 'Revisión de árboles', 'Poda de ramas bajas', CURDATE() - INTERVAL 150 DAY),
  (3, 'Revisión de árboles', 'Poda de ramas bajas', CURDATE() - INTERVAL 38 DAY),
  (8, 'Revisión de árboles', 'Poda de ramas bajas', CURDATE() - INTERVAL 99 DAY),
  (14, 'Revisión de árboles', 'Poda de ramas bajas', CURDATE() - INTERVAL 20 DAY),
  (19, 'Revisión de árboles', 'Poda de ramas bajas', CURDATE() - INTERVAL 27 DAY),
  (27, 'Revisión de árboles', 'Poda de ramas bajas', CURDATE() - INTERVAL 144 DAY);

INSERT INTO rotulos (parque_numero, rot_no_fumado, rot_tenencia, rot_nombre_normas, fecha_inspeccion) VALUES
  (1, 'No', 'Si', 'Si', CURDATE() - INTERVAL 94 DAY),
  (2, 'No', 'No', 'No', CURDATE() - INTERVAL 36 DAY),
  (3, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 38 DAY),
  (4, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 88 DAY),
  (5, 'Si', 'Si', 'No', CURDATE() - INTERVAL 50 DAY),
  (6, 'Si', 'No', 'Si', CURDATE() - INTERVAL 35 DAY),
  (7, 'No', 'Si', 'Si', CURDATE() - INTERVAL 8 DAY),
  (8, 'Si', 'Si', 'No', CURDATE() - INTERVAL 46 DAY),
  (9, 'No', 'Si', 'Si', CURDATE() - INTERVAL 71 DAY),
  (10, 'Si', 'Si', 'No', CURDATE() - INTERVAL 106 DAY),
  (11, 'Si', 'Si', 'No', CURDATE() - INTERVAL 91 DAY),
  (12, 'Si', 'No', 'No', CURDATE() - INTERVAL 114 DAY),
  (13, 'No', 'No', 'Si', CURDATE() - INTERVAL 115 DAY),
  (14, 'Si', 'Si', 'No', CURDATE() - INTERVAL 97 DAY),
  (15, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 3 DAY),
  (16, 'Si', 'No', 'No', CURDATE() - INTERVAL 15 DAY),
  (17, 'Si', 'No', 'No', CURDATE() - INTERVAL 58 DAY),
  (18, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 35 DAY),
  (19, 'No', 'Si', 'Si', CURDATE() - INTERVAL 113 DAY),
  (20, 'Si', 'Si', 'No', CURDATE() - INTERVAL 44 DAY),
  (21, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 90 DAY),
  (22, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 61 DAY),
  (23, 'No', 'Si', 'Si', CURDATE() - INTERVAL 19 DAY),
  (24, 'No', 'Si', 'Si', CURDATE() - INTERVAL 37 DAY),
  (25, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 111 DAY),
  (26, 'Si', 'No', 'Si', CURDATE() - INTERVAL 46 DAY),
  (27, 'Si', 'No', 'No', CURDATE() - INTERVAL 44 DAY),
  (28, 'Si', 'Si', 'No', CURDATE() - INTERVAL 51 DAY),
  (29, 'No', 'Si', 'No', CURDATE() - INTERVAL 55 DAY),
  (30, 'Si', 'Si', 'No', CURDATE() - INTERVAL 36 DAY),
  (31, 'Si', 'Si', 'No', CURDATE() - INTERVAL 115 DAY),
  (32, 'Si', 'Si', 'Si', CURDATE() - INTERVAL 8 DAY),
  (33, 'Si', 'No', 'No', CURDATE() - INTERVAL 4 DAY),
  (34, 'Si', 'Si', 'No', CURDATE() - INTERVAL 41 DAY),
  (35, 'No', 'No', 'Si', CURDATE() - INTERVAL 51 DAY),
  (36, 'Si', 'No', 'No', CURDATE() - INTERVAL 110 DAY);

INSERT INTO basureros (numero, parque_numero, distrito_id, ubicacion, cantidad, periodicidad) VALUES
  (1, 1, 3, 'Parque Los Colibríes - acceso', 3, 'L'),
  (2, 2, 3, 'Parque El Guayacán - acceso', 1, 'V'),
  (3, 3, 2, 'Parque La Ceiba Azul - acceso', 2, 'M'),
  (4, 4, 2, 'Parque Las Heliconias - acceso', 1, 'L'),
  (5, 5, 1, 'Parque El Quetzal - acceso', 1, 'J'),
  (6, 6, 3, 'Parque Los Yigüirros - acceso', 1, 'M'),
  (7, 7, 1, 'Parque La Mariposa - acceso', 1, 'M'),
  (8, 8, 3, 'Parque El Roble Alto - acceso', 2, 'M,V'),
  (9, 9, 1, 'Parque Las Orquídeas - acceso', 1, 'L'),
  (10, 10, 2, 'Parque El Jaúl - acceso', 4, 'M'),
  (11, 11, 1, 'Parque Los Helechos - acceso', 2, 'J'),
  (12, 12, 3, 'Parque La Guaria - acceso', 4, 'M'),
  (13, 13, 1, 'Parque El Cenízaro - acceso', 3, 'J'),
  (14, 14, 3, 'Parque Las Lapas - acceso', 3, 'L,M,J,V'),
  (15, 15, 2, 'Parque El Poró - acceso', 4, 'L'),
  (16, 16, 1, 'Parque Los Tucanes - acceso', 4, 'J'),
  (17, 17, 4, 'Parque La Pochota - acceso', 4, 'M,V'),
  (18, 18, 4, 'Parque El Higuerón - acceso', 1, 'L,J'),
  (19, 19, 2, 'Parque Las Luciérnagas - acceso', 4, 'J'),
  (20, 20, 2, 'Parque El Cristóbal - acceso', 3, 'L'),
  (21, 21, 2, 'Parque Los Almendros - acceso', 3, 'J'),
  (22, 22, 4, 'Parque La Veranera - acceso', 4, 'M'),
  (23, 23, 4, 'Parque El Espavel - acceso', 3, 'J'),
  (24, 24, 2, 'Parque Las Ardillas - acceso', 2, 'M'),
  (25, 25, 1, 'Parque El Laurel - acceso', 4, 'J'),
  (26, 26, 4, 'Parque Los Bambúes - acceso', 2, 'L,M,J,V'),
  (27, 27, 2, 'Parque La Rana Verde - acceso', 1, 'L'),
  (28, 28, 3, 'Parque El Malinche - acceso', 4, 'M,V'),
  (29, 29, 1, 'Parque Las Palmeras - acceso', 4, 'J'),
  (30, 30, 1, 'Parque El Targuá - acceso', 1, 'L,J'),
  (31, 31, 4, 'Parque Los Girasoles - acceso', 2, 'L'),
  (32, 32, 3, 'Parque La Cascada - acceso', 2, 'V'),
  (33, 33, 1, 'Parque El Mirador - acceso', 2, 'L'),
  (34, 34, 2, 'Parque Las Mimosas - acceso', 3, 'M,V'),
  (35, 35, 3, 'Parque El Nance - acceso', 4, 'L'),
  (36, 36, 1, 'Parque Los Jilgueros - acceso', 1, 'J');

INSERT INTO iluminacion (id_predio, tipo, numero_finca, distrito_id, barrio, nombre, parque_numero, con_postes, postes_2lum, postes_1lum, lum_funcionan, lum_no_funcionan, est_ing_cnfl, plano_electro, solicitud_cnfl, pct_oscuridad, puntuacion_total) VALUES
  (1, 'Parque', 'DEMO-1001', 3, 'Barrio de ejemplo', 'Parque Los Colibríes', 1, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0.6, 62.64),
  (2, 'Parque', 'DEMO-1002', 3, 'Barrio de ejemplo', 'Parque El Guayacán', 2, 'Si', 0, 5, 6, 1, 'Si', 'PL-DEMO-02', 'Solicitud de ejemplo', 0.3, 30.61),
  (3, 'Parque', 'DEMO-1003', 2, 'Barrio de ejemplo', 'Parque La Ceiba Azul', 3, 'No', 0, 0, 0, 0, NULL, NULL, NULL, 0.8, 70.31),
  (4, 'Parque', 'DEMO-1004', 2, 'Barrio de ejemplo', 'Parque Las Heliconias', 4, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0.3, 34.56),
  (5, 'Parque', 'DEMO-1005', 1, 'Barrio de ejemplo', 'Parque El Quetzal', 5, 'Si', 0, 4, 1, 0, NULL, NULL, NULL, 0.8, 65.47),
  (6, 'Parque', 'DEMO-1006', 3, 'Barrio de ejemplo', 'Parque Los Yigüirros', 6, 'Si', 1, 2, 1, 1, 'Si', NULL, NULL, 1, 84.85),
  (7, 'Parque', 'DEMO-1007', 1, 'Barrio de ejemplo', 'Parque La Mariposa', 7, 'Si', 2, 3, 4, 2, 'Si', 'PL-DEMO-07', 'Solicitud de ejemplo', 1, 76.21),
  (8, 'Parque', 'DEMO-1008', 3, 'Barrio de ejemplo', 'Parque El Roble Alto', 8, 'Si', 3, 3, 6, 3, 'Si', 'PL-DEMO-08', 'Solicitud de ejemplo', 0.8, 77.18),
  (9, 'Parque', 'DEMO-1009', 1, 'Barrio de ejemplo', 'Parque Las Orquídeas', 9, 'No', 0, 0, 0, 0, NULL, NULL, NULL, 0.1, 22.48),
  (10, 'Parque', 'DEMO-1010', 2, 'Barrio de ejemplo', 'Parque El Jaúl', 10, 'Si', 0, 4, 3, 2, NULL, NULL, NULL, 0.6, 66.98),
  (11, 'Parque', 'DEMO-1011', 1, 'Barrio de ejemplo', 'Parque Los Helechos', 11, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0.4, 35.18),
  (12, 'Parque', 'DEMO-1012', 3, 'Barrio de ejemplo', 'Parque La Guaria', 12, 'Si', 2, 5, 5, 3, 'Si', 'PL-DEMO-12', 'Solicitud de ejemplo', 0.95, 87.82),
  (13, 'Parque', 'DEMO-1013', 1, 'Barrio de ejemplo', 'Parque El Cenízaro', 13, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0, 8.45),
  (14, 'Parque', 'DEMO-1014', 3, 'Barrio de ejemplo', 'Parque Las Lapas', 14, 'No', 0, 0, 0, 0, NULL, NULL, NULL, 0.3, 42.09),
  (15, 'Parque', 'DEMO-1015', 2, 'Barrio de ejemplo', 'Parque El Poró', 15, 'Si', 2, 4, 1, 0, 'Si', 'PL-DEMO-15', NULL, 0.8, 75.41),
  (16, 'Parque', 'DEMO-1016', 1, 'Barrio de ejemplo', 'Parque Los Tucanes', 16, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0.95, 86.68),
  (17, 'Parque', 'DEMO-1017', 4, 'Barrio de ejemplo', 'Parque La Pochota', 17, 'No', 0, 0, 0, 0, NULL, NULL, NULL, 0.6, 59.55),
  (18, 'Parque', 'DEMO-1018', 4, 'Barrio de ejemplo', 'Parque El Higuerón', 18, 'Si', 0, 2, 8, 0, 'Si', 'PL-DEMO-18', 'Solicitud de ejemplo', 0.4, 37.11),
  (19, 'Parque', 'DEMO-1019', 2, 'Barrio de ejemplo', 'Parque Las Luciérnagas', 19, 'No', 0, 0, 0, 0, 'Si', 'PL-DEMO-19', 'Solicitud de ejemplo', 0.1, 26.95),
  (20, 'Parque', 'DEMO-1020', 2, 'Barrio de ejemplo', 'Parque El Cristóbal', 20, 'Si', 0, 3, 1, 2, 'Si', NULL, NULL, 1, 75.55),
  (21, 'Parque', 'DEMO-1021', 2, 'Barrio de ejemplo', 'Parque Los Almendros', 21, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0.6, 62.25),
  (22, 'Parque', 'DEMO-1022', 4, 'Barrio de ejemplo', 'Parque La Veranera', 22, 'Si', 2, 4, 6, 1, 'Si', 'PL-DEMO-22', NULL, 1, 91.82),
  (23, 'Parque', 'DEMO-1023', 4, 'Barrio de ejemplo', 'Parque El Espavel', 23, 'No', 0, 0, 0, 0, NULL, NULL, NULL, 1, 89.66),
  (24, 'Parque', 'DEMO-1024', 2, 'Barrio de ejemplo', 'Parque Las Ardillas', 24, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0.1, 22.15),
  (25, 'Parque', 'DEMO-1025', 1, 'Barrio de ejemplo', 'Parque El Laurel', 25, 'Si', 0, 6, 2, 1, 'Si', 'PL-DEMO-25', NULL, 0.8, 73.26),
  (26, 'Parque', 'DEMO-1026', 4, 'Barrio de ejemplo', 'Parque Los Bambúes', 26, 'Si', 1, 3, 8, 2, 'Si', 'PL-DEMO-26', 'Solicitud de ejemplo', 0.1, 24.67),
  (27, 'Parque', 'DEMO-1027', 2, 'Barrio de ejemplo', 'Parque La Rana Verde', 27, 'Si', 2, 6, 3, 0, NULL, NULL, NULL, 0.6, 51.41),
  (28, 'Parque', 'DEMO-1028', 3, 'Barrio de ejemplo', 'Parque El Malinche', 28, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 1, 76.72),
  (29, 'Parque', 'DEMO-1029', 1, 'Barrio de ejemplo', 'Parque Las Palmeras', 29, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 0.3, 37.55),
  (30, 'Parque', 'DEMO-1030', 1, 'Barrio de ejemplo', 'Parque El Targuá', 30, 'No', 0, 0, 0, 0, 'Si', NULL, NULL, 1, 85.42),
  (31, 'Parque', 'DEMO-1031', 4, 'Barrio de ejemplo', 'Parque Los Girasoles', 31, 'Si', 3, 2, 3, 2, NULL, NULL, NULL, 0.8, 77.37),
  (32, 'Parque', 'DEMO-1032', 3, 'Barrio de ejemplo', 'Parque La Cascada', 32, 'Si', 3, 5, 1, 0, 'Si', 'PL-DEMO-32', 'Solicitud de ejemplo', 0.8, 75.78),
  (33, 'Parque', 'DEMO-1033', 1, 'Barrio de ejemplo', 'Parque El Mirador', 33, 'No', 0, 0, 0, 0, 'Si', 'PL-DEMO-33', 'Solicitud de ejemplo', 0.6, 58.94),
  (34, 'Parque', 'DEMO-1034', 2, 'Barrio de ejemplo', 'Parque Las Mimosas', 34, 'No', 0, 0, 0, 0, 'Si', 'PL-DEMO-34', NULL, 0.1, 12.2),
  (35, 'Parque', 'DEMO-1035', 3, 'Barrio de ejemplo', 'Parque El Nance', 35, 'No', 0, 0, 0, 0, NULL, NULL, NULL, 0.1, 31.97),
  (36, 'Parque', 'DEMO-1036', 1, 'Barrio de ejemplo', 'Parque Los Jilgueros', 36, 'Si', 3, 2, 3, 3, NULL, NULL, NULL, 0.8, 74.33);

INSERT INTO auditoria (usuario_id, usuario_nombre, accion, tabla_afectada, registro_id, ip, fecha) VALUES
  (1, 'Administradora Demo', 'creó', 'parques', '36', '192.0.2.11', NOW() - INTERVAL 90 HOUR),
  (2, 'Inspector Demo', 'creó', 'mobiliario', '12', '192.0.2.12', NOW() - INTERVAL 81 HOUR),
  (2, 'Inspector Demo', 'editó', 'rotulos', '8', '192.0.2.12', NOW() - INTERVAL 72 HOUR),
  (1, 'Administradora Demo', 'editó', 'facturas', '3', '192.0.2.11', NOW() - INTERVAL 63 HOUR),
  (2, 'Inspector Demo', 'creó', 'control_plagas', '22', '192.0.2.12', NOW() - INTERVAL 54 HOUR),
  (1, 'Administradora Demo', 'creó', 'usuarios', '3', '192.0.2.11', NOW() - INTERVAL 45 HOUR),
  (2, 'Inspector Demo', 'editó', 'iluminacion', '14', '192.0.2.12', NOW() - INTERVAL 36 HOUR),
  (1, 'Administradora Demo', 'editó', 'basureros', '9', '192.0.2.11', NOW() - INTERVAL 27 HOUR),
  (2, 'Inspector Demo', 'creó', 'reportes_aguas', '8', '192.0.2.12', NOW() - INTERVAL 18 HOUR),
  (1, 'Administradora Demo', 'editó', 'parques', '1', '192.0.2.11', NOW() - INTERVAL 9 HOUR);

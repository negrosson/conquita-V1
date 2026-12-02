-- ============================================================================
-- Plataforma Conquista - Esquema Relacional MySQL / MariaDB
-- Compatible con Laragon (MySQL 8+ / MariaDB 10.4+)
-- Codificación: utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `plataforma_conquista`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `plataforma_conquista`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `mensajes_contacto`;
DROP TABLE IF EXISTS `avisos_enviados`;
DROP TABLE IF EXISTS `sostenibilidad_eds`;
DROP TABLE IF EXISTS `importaciones_staging`;
DROP TABLE IF EXISTS `participaciones_resultados`;
DROP TABLE IF EXISTS `evento_traducciones`;
DROP TABLE IF EXISTS `eventos`;
DROP TABLE IF EXISTS `disciplinas`;
DROP TABLE IF EXISTS `codigos_otp`;
DROP TABLE IF EXISTS `corredores`;
DROP TABLE IF EXISTS `usuarios_admin`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Usuarios Administradores (Omar y equipo Conquista Chile)
CREATE TABLE `usuarios_admin` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `rol` ENUM('director', 'operaciones', 'cronometraje') NOT NULL DEFAULT 'operaciones',
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Disciplinas deportivas oficiales
CREATE TABLE `disciplinas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(50) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `color_badge` VARCHAR(30) NOT NULL DEFAULT 'lime',
  `icono` VARCHAR(40) NOT NULL DEFAULT 'mountain',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_disciplina_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Base única de corredores (Atletas nacionales e internacionales)
CREATE TABLE `corredores` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre_completo` VARCHAR(160) NOT NULL,
  `rut_pasaporte` VARCHAR(40) DEFAULT NULL,
  `email` VARCHAR(160) NOT NULL,
  `telefono` VARCHAR(40) DEFAULT NULL,
  `fecha_nacimiento` DATE DEFAULT NULL,
  `genero` ENUM('M', 'F', 'Otro') NOT NULL DEFAULT 'M',
  `pais` VARCHAR(80) NOT NULL DEFAULT 'Chile',
  `ciudad` VARCHAR(100) DEFAULT NULL,
  `disciplina_preferida_id` INT UNSIGNED DEFAULT NULL,
  `consentimiento_avisos` TINYINT(1) NOT NULL DEFAULT 1,
  `fecha_consentimiento` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `total_carreras` INT UNSIGNED NOT NULL DEFAULT 0,
  `cuadro_honor` TINYINT(1) NOT NULL DEFAULT 0,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_corredor_email` (`email`),
  KEY `idx_corredor_rut` (`rut_pasaporte`),
  KEY `idx_corredor_pais` (`pais`),
  KEY `idx_corredor_honor` (`cuadro_honor`),
  CONSTRAINT `fk_corredor_disciplina`
    FOREIGN KEY (`disciplina_preferida_id`) REFERENCES `disciplinas` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Códigos OTP para acceso privado al Pasaporte del Corredor
CREATE TABLE `codigos_otp` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(160) NOT NULL,
  `codigo` CHAR(6) NOT NULL,
  `expira_en` DATETIME NOT NULL,
  `usado` TINYINT(1) NOT NULL DEFAULT 0,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_otp_email_codigo` (`email`, `codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Eventos deportivos Conquista Chile
CREATE TABLE `eventos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplina_id` INT UNSIGNED NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `nombre` VARCHAR(160) NOT NULL,
  `edicion_anio` SMALLINT UNSIGNED NOT NULL,
  `fecha_evento` DATE NOT NULL,
  `hora_largada` VARCHAR(20) NOT NULL DEFAULT '08:00 hrs',
  `lugar` VARCHAR(160) NOT NULL,
  `punto_encuentro` VARCHAR(200) NOT NULL,
  `cupos_totales` INT UNSIGNED NOT NULL DEFAULT 300,
  `cupos_ocupados` INT UNSIGNED NOT NULL DEFAULT 0,
  `valor_clp` INT UNSIGNED NOT NULL DEFAULT 45000,
  `estado_climatico` ENUM('verde', 'amarillo', 'rojo') NOT NULL DEFAULT 'verde',
  `mensaje_clima` VARCHAR(255) NOT NULL DEFAULT 'Condiciones óptimas en ruta. Circuito confirmado.',
  `destacado` TINYINT(1) NOT NULL DEFAULT 0,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_evento_slug` (`slug`),
  KEY `idx_evento_fecha` (`fecha_evento`),
  CONSTRAINT `fk_evento_disciplina`
    FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Traducciones y fichas técnicas multi-idioma (ES, DE-CH, FR-CH, EN)
CREATE TABLE `evento_traducciones` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `evento_id` INT UNSIGNED NOT NULL,
  `idioma` ENUM('es', 'de_ch', 'fr_ch', 'en') NOT NULL,
  `titulo` VARCHAR(180) NOT NULL,
  `descripcion` TEXT NOT NULL,
  `altimetria_m` INT UNSIGNED NOT NULL DEFAULT 0,
  `distancia_km` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  `dificultad` VARCHAR(60) NOT NULL,
  `equipamiento_obligatorio` TEXT NOT NULL,
  `itinerario_guia` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_evento_idioma` (`evento_id`, `idioma`),
  CONSTRAINT `fk_trad_evento`
    FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Historial de participaciones y resultados oficiales
CREATE TABLE `participaciones_resultados` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `corredor_id` INT UNSIGNED NOT NULL,
  `evento_id` INT UNSIGNED NOT NULL,
  `dorsal` VARCHAR(20) NOT NULL,
  `categoria` VARCHAR(80) NOT NULL,
  `tiempo_oficial` VARCHAR(20) DEFAULT NULL,
  `posicion_general` INT UNSIGNED DEFAULT NULL,
  `posicion_categoria` INT UNSIGNED DEFAULT NULL,
  `estado` ENUM('inscrito', 'finalizado', 'dns', 'dnf') NOT NULL DEFAULT 'finalizado',
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_corredor_evento` (`corredor_id`, `evento_id`),
  KEY `idx_part_dorsal` (`dorsal`),
  CONSTRAINT `fk_part_corredor`
    FOREIGN KEY (`corredor_id`) REFERENCES `corredores` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_part_evento`
    FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Bandeja de importaciones CSV y detección de duplicados (Revisión humana)
CREATE TABLE `importaciones_staging` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `archivo_origen` VARCHAR(160) NOT NULL,
  `fuente` VARCHAR(80) NOT NULL DEFAULT 'Welcu / Cronometraje',
  `nombre_completo` VARCHAR(160) NOT NULL,
  `rut_pasaporte` VARCHAR(40) DEFAULT NULL,
  `email` VARCHAR(160) NOT NULL,
  `telefono` VARCHAR(40) DEFAULT NULL,
  `pais` VARCHAR(80) NOT NULL DEFAULT 'Chile',
  `genero` ENUM('M', 'F', 'Otro') NOT NULL DEFAULT 'M',
  `fecha_nacimiento` DATE DEFAULT NULL,
  `evento_nombre` VARCHAR(160) NOT NULL,
  `dorsal` VARCHAR(20) DEFAULT NULL,
  `categoria` VARCHAR(80) DEFAULT 'General',
  `tiempo_oficial` VARCHAR(20) DEFAULT NULL,
  `corredor_sugerido_id` INT UNSIGNED DEFAULT NULL,
  `motivo_coincidencia` VARCHAR(120) DEFAULT NULL,
  `estado` ENUM('pendiente', 'fusionado', 'creado', 'descartado') NOT NULL DEFAULT 'pendiente',
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_staging_estado` (`estado`),
  CONSTRAINT `fk_staging_corredor`
    FOREIGN KEY (`corredor_sugerido_id`) REFERENCES `corredores` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Sostenibilidad (Impacto EDS®) y Comercios Locales Aliados
CREATE TABLE `sostenibilidad_eds` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo` ENUM('indicador', 'comercio') NOT NULL,
  `titulo` VARCHAR(160) NOT NULL,
  `subtitulo` VARCHAR(160) DEFAULT NULL,
  `categoria` VARCHAR(80) NOT NULL,
  `localidad` VARCHAR(100) NOT NULL,
  `descripcion` TEXT NOT NULL,
  `metrica_valor` VARCHAR(40) DEFAULT NULL,
  `metrica_unidad` VARCHAR(60) DEFAULT NULL,
  `contacto_web` VARCHAR(160) DEFAULT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_eds_tipo` (`tipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Registro de avisos segmentados enviados (con auditoría de consentimiento)
CREATE TABLE `avisos_enviados` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED DEFAULT NULL,
  `asunto` VARCHAR(180) NOT NULL,
  `mensaje` TEXT NOT NULL,
  `filtro_disciplina` VARCHAR(80) DEFAULT 'Todas',
  `filtro_pais` VARCHAR(80) DEFAULT 'Todos',
  `filtro_min_carreras` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_destinatarios` INT UNSIGNED NOT NULL DEFAULT 0,
  `bloqueados_sin_consentimiento` INT UNSIGNED NOT NULL DEFAULT 0,
  `enviado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_aviso_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `usuarios_admin` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Mensajes de contacto del Portal Público
CREATE TABLE `mensajes_contacto` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(140) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `categoria` ENUM('dorsal_inscripcion', 'turista_internacional', 'comercio_local', 'auspicios') NOT NULL,
  `pais` VARCHAR(80) NOT NULL DEFAULT 'Chile',
  `mensaje` TEXT NOT NULL,
  `estado` ENUM('nuevo', 'en_revision', 'respondido') NOT NULL DEFAULT 'nuevo',
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contacto_estado` (`estado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Migración: bitácora de seguridad de EcoRuta
-- Ejecutar una vez sobre la base existente:
--   mysql -u root ecoruta_db < database/migracion_auditoria.sql
--
-- Registra login/fallos, altas de usuarios, cambios de rol/estado y cambios
-- de contraseña. No reemplaza historial_estados ni factura_auditoria.

CREATE TABLE IF NOT EXISTS auditoria_eventos (
  id_evento BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  evento VARCHAR(60) NOT NULL,
  resultado VARCHAR(20) NOT NULL DEFAULT 'exito' COMMENT 'exito | fallo',
  id_usuario INT NULL COMMENT 'Usuario que ejecutó la acción (si se conoce)',
  correo VARCHAR(150) NULL COMMENT 'Correo involucrado, incluso en fallos de login',
  id_rol SMALLINT NULL,
  ip VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  detalle VARCHAR(500) NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_evento),
  KEY idx_auditoria_evento (evento, fecha),
  KEY idx_auditoria_usuario (id_usuario),
  KEY idx_auditoria_fecha (fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

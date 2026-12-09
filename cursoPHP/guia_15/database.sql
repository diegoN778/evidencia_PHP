-- ==========================================================
-- Guía 15 - Base de datos del proyecto (CursoPHP)
-- Ejecutar en phpMyAdmin, DBeaver o MySQL Workbench.
--
-- Este archivo se puede ejecutar varias veces sin dañar los datos:
--   * Instalación nueva: crea la tabla usuarios ya con la columna activo.
--   * Tabla existente (guías 11-13): agrega la columna activo si falta.
--
-- Base de datos: CursoPHP. Si cambia el nombre, cámbielo también en
-- $dbName de models/Conexion.php y config/Database.php.
--
-- Si CursoPHP ya tiene una tabla "usuarios" de otra guía con columnas
-- distintas (por ejemplo "nombre" en lugar de "usuario"), renómbrela o
-- bórrela antes de ejecutar este archivo:
--     DROP TABLE IF EXISTS `usuarios`;
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `CursoPHP` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `CursoPHP`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `activo` TINYINT(1) NOT NULL DEFAULT 1   -- Guía 14: Borrado Lógico (1 = activo, 0 = eliminado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Guía 14 - Paso 1 (Gráfica 1): ajuste de la tabla usuarios
--
--     ALTER TABLE usuarios
--     ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;
--
-- Ese ALTER falla con "Duplicate column name 'activo'" si la columna ya existe.
-- El bloque siguiente hace lo mismo, pero solo cuando la columna NO existe.
-- ----------------------------------------------------------
SET @existe_activo := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'usuarios'
      AND COLUMN_NAME = 'activo'
);

SET @sql_activo := IF(
    @existe_activo = 0,
    'ALTER TABLE usuarios ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1',
    'SELECT ''La columna activo ya existe'' AS mensaje'
);

PREPARE stmt_activo FROM @sql_activo;
EXECUTE stmt_activo;
DEALLOCATE PREPARE stmt_activo;

-- Usuario de prueba
--   Correo:     demo@sena.edu.co
--   Contraseña: PasswordDemo2026!
-- Hash generado con password_hash('PasswordDemo2026!', PASSWORD_BCRYPT)
INSERT IGNORE INTO `usuarios` (`usuario`, `password`, `email`) VALUES
('demo', '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q', 'demo@sena.edu.co');

-- Para recuperar un usuario eliminado lógicamente:
-- UPDATE usuarios SET activo = 1 WHERE id = ?;

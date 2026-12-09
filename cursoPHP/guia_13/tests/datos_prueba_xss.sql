-- ==========================================================
-- Guía 13 - Datos de prueba para verificar la desinfección XSS
-- Ejecutar DESPUÉS de database.sql (phpMyAdmin, DBeaver o MySQL Workbench).
--
-- Los nombres contienen etiquetas HTML y JavaScript. Si la vista
-- usuarios.php escapa bien con Views\e(), se verán como texto plano
-- y el navegador NO ejecutará ningún script.
--
-- Contraseña de estos usuarios: PasswordDemo2026! (mismo hash del usuario demo)
--
-- Nota: la columna usuario es VARCHAR(50). El texto de la guía
-- <b onmouseover="alert('Prueba XSS')">Usuario Prueba</b> tiene 54 caracteres
-- y no cabe, por eso se usa una versión más corta.
-- ==========================================================

USE `cursophp_adso`;

INSERT IGNORE INTO `usuarios` (`usuario`, `password`, `email`) VALUES
('<b>Usuario Prueba</b>',
 '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q',
 'xss.negrita@prueba.com'),
('<script>alert(''XSS'')</script>',
 '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q',
 'xss.script@prueba.com'),
('<b onmouseover="alert(1)">Prueba</b>',
 '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q',
 'xss.evento@prueba.com');

-- Para quitarlos después de la prueba:
-- DELETE FROM `usuarios` WHERE `email` LIKE 'xss.%@prueba.com';

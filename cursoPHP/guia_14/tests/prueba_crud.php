<?php

declare(strict_types=1);

/**
 * Guía 14 - Prueba del ciclo CRUD completo (CREATE, READ, UPDATE, DELETE lógico).
 *
 * Crea un usuario temporal, lo consulta, lo actualiza, lo elimina lógicamente
 * y verifica que ya no aparece en el listado ni puede iniciar sesión.
 * Al final borra físicamente SOLO ese usuario temporal para no dejar basura.
 *
 * Ejecutar desde la consola en la carpeta del proyecto:
 *     php tests/prueba_crud.php
 */

require_once dirname(__DIR__) . '/models/Conexion.php';
require_once dirname(__DIR__) . '/models/UsuarioModel.php';
require_once dirname(__DIR__) . '/controllers/UsuarioController.php';

use App\Controllers\UsuarioController;
use App\Models\Conexion;
use App\Models\UsuarioModel;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$fallos = 0;
function verificar(bool $condicion, string $mensaje): void
{
    global $fallos;
    echo ($condicion ? 'OK   ' : 'FALLO') . " {$mensaje}" . PHP_EOL;
    if (!$condicion) {
        $fallos++;
    }
}

$pdo    = (new Conexion())->conectar();
$modelo = new UsuarioModel();
$sufijo = bin2hex(random_bytes(3));
$email  = "prueba.crud.{$sufijo}@test.com";

// 0. La columna activo existe (paso 1 de la guía)
$columnas = $pdo->query("SHOW COLUMNS FROM usuarios")->fetchAll(PDO::FETCH_COLUMN);
verificar(in_array('activo', $columnas, true), "La tabla usuarios tiene la columna activo");
if (!in_array('activo', $columnas, true)) {
    echo "Ejecute database.sql antes de continuar." . PHP_EOL;
    exit(1);
}

// 1. CREATE
$creado = UsuarioModel::registrarUsuarioModel('usuarios', [
    'usuario'  => "crud_{$sufijo}",
    'email'    => $email,
    'password' => password_hash('Clave123!', PASSWORD_DEFAULT),
]);
verificar($creado, "CREATE: registrarUsuarioModel() crea crud_{$sufijo}");
$id = (int) $pdo->lastInsertId();
if ($id === 0) {
    $id = (int) $modelo->obtenerPorEmail($email)['id'];
}

try {
    // 2. READ puntual
    $usuario = UsuarioController::obtenerUsuarioPorId($id);
    verificar(is_array($usuario) && $usuario['email'] === $email, "READ: obtenerUsuarioPorId({$id}) encuentra el usuario");

    // 3. UPDATE
    $nuevoEmail = "editado.{$sufijo}@test.com";
    $actualizado = $modelo->actualizarUsuario($id, ['usuario' => "editado_{$sufijo}", 'email' => $nuevoEmail]);
    $usuario = $modelo->obtenerUsuarioPorId($id);
    verificar($actualizado && $usuario['usuario'] === "editado_{$sufijo}" && $usuario['email'] === $nuevoEmail,
        "UPDATE: actualizarUsuario() cambia usuario y correo");

    // 3b. UPDATE con un correo que ya usa otro usuario (clave UNIQUE) debe fallar
    $otro = $pdo->query("SELECT email FROM usuarios WHERE id <> {$id} LIMIT 1")->fetchColumn();
    if ($otro !== false) {
        echo "      (es normal que aparezca un mensaje 'Duplicate entry' de error_log)" . PHP_EOL;
        verificar(!$modelo->actualizarUsuario($id, ['usuario' => "editado_{$sufijo}", 'email' => $otro]),
            "UPDATE: no permite usar el correo de otro usuario");
    }

    // 4. DELETE lógico
    verificar(UsuarioController::eliminarUsuario($id), "DELETE: eliminarUsuario() marca activo = 0");
    $fila = $pdo->query("SELECT activo FROM usuarios WHERE id = {$id}")->fetch();
    verificar($fila !== false && (int) $fila['activo'] === 0, "DELETE: la fila sigue en la BD con activo = 0 (no se borró físicamente)");

    $ids = array_map(fn(array $u): int => (int) $u['id'], UsuarioController::listarUsuarios());
    verificar(!in_array($id, $ids, true), "DELETE: el usuario ya no aparece en listarUsuarios()");
    verificar(UsuarioController::obtenerUsuarioPorId($id) === false, "DELETE: obtenerUsuarioPorId() ya no lo encuentra");
    verificar($modelo->obtenerPorEmail($nuevoEmail) === false, "DELETE: obtenerPorEmail() no lo encuentra (no puede iniciar sesión)");
    $modelo->actualizarUsuario($id, ['usuario' => "cambiado_{$sufijo}", 'email' => "cambiado.{$sufijo}@test.com"]);
    $fila = $pdo->query("SELECT usuario FROM usuarios WHERE id = {$id}")->fetch();
    verificar($fila['usuario'] === "editado_{$sufijo}", "DELETE: un usuario eliminado no se puede editar");
    verificar(!UsuarioController::eliminarUsuario($id), "DELETE: eliminarlo dos veces retorna false");
} finally {
    // Limpieza: borrado físico SOLO del usuario temporal de esta prueba
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id AND email LIKE '%@test.com'");
    $stmt->execute([':id' => $id]);
    echo "Limpieza: usuario temporal {$id} borrado de la tabla." . PHP_EOL;
}

echo PHP_EOL . ($fallos === 0 ? "Todas las pruebas pasaron." : "{$fallos} prueba(s) fallaron.") . PHP_EOL;
exit($fallos === 0 ? 0 : 1);

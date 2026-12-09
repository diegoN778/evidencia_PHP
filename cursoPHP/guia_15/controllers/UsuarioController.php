<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

/**
 * Controlador de Usuarios (CRUD de usuarios).
 *
 * Guía 13: se separó de FormularioController para evitar el "Controlador Dios".
 * Guía 14: se completa el CRUD con obtenerUsuarioPorId(), actualizarUsuario()
 *          y eliminarUsuario() (Borrado Lógico / Soft Delete).
 *
 *   registrarUsuario()      -> CREATE
 *   listarUsuarios()        -> READ (multirregistro)
 *   obtenerUsuarioPorId()   -> READ (puntual, precarga del formulario de edición)
 *   actualizarUsuario()     -> UPDATE
 *   eliminarUsuario()       -> DELETE lógico (activo = 0)
 */
class UsuarioController
{
    // CREATE (Guía 11, trasladado en la Guía 13)
    public static function registrarUsuario(): void
    {
        if (!isset($_POST['usuario'])) {
            return;
        }

        // 1. Desinfección inicial de las entradas con filter_input()
        $usuario  = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
        $email    = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

        // 2. Validación de campos requeridos y formato
        if ($password === '') {
            self::mostrarError('Todos los campos son obligatorios.');
            return;
        }

        $error = self::validarDatos($usuario, $email);
        if ($error !== null) {
            self::mostrarError($error);
            return;
        }

        // 3. Empaquetado de datos y cifrado de la contraseña con password_hash()
        $datos = [
            'usuario'  => $usuario,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        // 4. Envío de los datos al Modelo
        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            // 5. Patrón PRG (Post/Redirect/Get): evita el reenvío del formulario con F5
            header('Location: index.php?action=ok');
            exit();
        }

        self::mostrarError('Error al registrar el usuario. Verifique que el usuario o el correo no estén registrados.');
    }

    // READ multirregistro (Guía 13)
    public static function listarUsuarios(): array
    {
        $modelo = new UsuarioModel();

        return $modelo->obtenerTodosUsuarios();
    }

    // Guía 14 - Metodo para obtener un Usuario Por su Id (fase 1 del UPDATE: precarga GET)
    public static function obtenerUsuarioPorId(int $id): array|false
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerUsuarioPorId($id);
    }

    // Guía 14 - Metodo para ejecutar actualizar un usuario (fase 2 del UPDATE: guardado POST)
    public static function actualizarUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
            return;
        }

        // Validación estricta del identificador del campo oculto (Parameter Tampering)
        $id    = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $idUrl = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!is_int($id) || $id !== $idUrl) {
            self::mostrarError('La solicitud no es válida: el identificador del usuario fue alterado.');
            return;
        }

        $usuario = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
        $email   = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));

        $error = self::validarDatos($usuario, $email);
        if ($error !== null) {
            self::mostrarError($error);
            return;
        }

        $datos = [
            'usuario' => $usuario,
            'email'   => $email,
        ];

        $usuarioModel = new UsuarioModel();
        $respuesta = $usuarioModel->actualizarUsuario($id, $datos);

        if ($respuesta) {
            // Si el usuario editó su propia cuenta, se actualizan los datos de la sesión
            if (isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] === $id) {
                $_SESSION['user_name']  = $usuario;
                $_SESSION['user_email'] = $email;
            }

            // Patrón PRG: se vuelve al listado con un mensaje de confirmación
            header('Location: index.php?action=usuarios&status=updated');
            exit();
        }

        self::mostrarError('Error al actualizar el usuario. Verifique que el usuario o el correo no pertenezcan a otra cuenta.');
    }

    // Guía 14 - Metodo para eliminar un usuario (Borrado Lógico: activo = 0)
    public static function eliminarUsuario(int $id): bool
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->eliminarUsuario($id);
    }

    // Reglas de validación comunes para registrar y actualizar.
    // Retorna el mensaje de error, o null si los datos son válidos.
    private static function validarDatos(string $usuario, string $email): ?string
    {
        if ($usuario === '' || $email === '') {
            return 'Todos los campos son obligatorios.';
        }

        if (mb_strlen($usuario) > 50) {
            return 'El usuario no puede tener más de 50 caracteres.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
            return 'El correo electrónico no es válido.';
        }

        return null;
    }

    private static function mostrarError(string $mensaje): void
    {
        echo '
        <div class="alerta alerta-error">
            ' . htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') . '
        </div>';
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\SessionGuard;

/**
 * Guía 15 - Refactorización Fase 1.
 *
 * RouterController interpreta las ACCIONES de la aplicación (las que no muestran
 * una vista) y las delega al controlador adecuado:
 *   validarLogin    -> AuthController::login()
 *   salir / logout  -> AuthController::logout()
 *   borrar          -> UsuarioController::eliminarUsuario()
 *
 * Cada acción termina con una redirección (header + exit). Si la acción no es
 * especial, dispatch() no hace nada y index.php carga la plantilla, donde
 * FormularioController resuelve la vista.
 */
class RouterController
{
    public static function dispatch(): void
    {
        $action = $_GET['action'] ?? '';

        // Ej.: index.php?action[]=x -> no es una acción especial
        if (!is_string($action)) {
            return;
        }

        switch ($action) {

            case 'validarLogin':

                (new AuthController())->login();

                break;

            // 'salir' es el enlace del menú; 'logout' el botón "Cerrar Sesión Segura" del dashboard
            case 'salir':
            case 'logout':

                (new AuthController())->logout();

                break;

            case 'borrar':

                self::borrarUsuario();

                break;
        }
    }

    // Acción "borrar" (Borrado Lógico de la Guía 14, trasladada desde FormularioController)
    private static function borrarUsuario(): void
    {
        // Solo un usuario autenticado puede eliminar registros
        SessionGuard::proteger();

        // Validación estricta del id: entero positivo (rechaza id=abc, id[]=1, id=-5)
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $estado = 'error';

        if (is_int($id)) {
            if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
                // No se permite eliminar la cuenta con la que se inició sesión
                $estado = 'self';
            } elseif (UsuarioController::eliminarUsuario($id)) {
                $estado = 'deleted';
            }
        }

        header('Location: index.php?action=usuarios&status=' . $estado);
        exit();
    }
}

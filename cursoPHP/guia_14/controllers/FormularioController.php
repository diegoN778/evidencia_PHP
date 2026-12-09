<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
//Adicionar AuthController
use App\Controllers\AuthController;
use App\Controllers\UsuarioController; // Guía 14
use App\Middleware\SessionGuard;       // Guía 14

/**
 * Controlador de navegación (plantilla y vistas).
 *
 * Guía 13: el método registrarUsuarioController() se trasladó a
 * UsuarioController::registrarUsuario() para evitar el "Controlador Dios".
 */
class FormularioController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = $_GET['action'] ?? 'index';
        if (!is_string($action)) {
            // Ej.: index.php?action[]=x  -> se trata como ruta inválida (404)
            $action = 'no_valida';
        }

        // Acciones para hacer login o salir //
        if ($action === 'validarLogin') {
            $auth = new AuthController();
            $auth->login();
            return;
        }

        // 'logout' es el enlace "Cerrar Sesión Segura" del dashboard; 'salir' el del menú
        if ($action === 'salir' || $action === 'logout') {
            $auth = new AuthController();
            $auth->logout();
            return;
        }

        /// ELIMINAR USUARIO (Guía 14 - Borrado Lógico) ///
        if ($action === 'borrar') {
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

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }
}

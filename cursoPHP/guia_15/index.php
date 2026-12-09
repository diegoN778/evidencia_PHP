<?php

declare(strict_types=1);

// Búfer de salida: permite usar header('Location: ...') y session_start()
// desde los controladores y vistas aunque la plantilla ya haya escrito HTML.
ob_start();

// Los errores se registran en logs/app.log y no se muestran al usuario
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/app.log');

// Importar helper.php (Guía 13: función Views\e() para la desinfección XSS) //
require_once 'views/helpers.php';

// Importar la configuración y los modelos //
require_once 'config/Database.php';
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';

require_once 'middleware/SessionGuard.php';

require_once 'controllers/FormularioController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UsuarioController.php'; // Guía 13
require_once 'controllers/PaginasController.php';

//Importamos RouterController.php (Guía 15)//
require_once 'controllers/RouterController.php';

// Se inicia (o reanuda) la sesión para que el menú sepa si hay un usuario autenticado
\App\Middleware\SessionGuard::iniciarSesion();

// 1. Acciones (validarLogin, salir/logout, borrar): se ejecutan y redirigen
//    antes de escribir cualquier HTML.
\App\Controllers\RouterController::dispatch();

// 2. Vistas: si no fue una acción, se carga la plantilla y se resuelve la vista
$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();

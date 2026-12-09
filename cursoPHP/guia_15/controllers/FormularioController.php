<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

/**
 * Controlador de vistas y navegación.
 *
 * Guía 15: las acciones validarLogin, salir/logout y borrar se trasladaron a
 * RouterController. Este controlador solo carga la plantilla y resuelve vistas
 * (Principio de Responsabilidad Única - SRP).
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

        // Ej.: index.php?action[]=x  -> se trata como ruta inválida (404)
        if (!is_string($action)) {
            $action = 'no_valida';
        }

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }
}

<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;

// Importacion de helper.php
use function Views\e;

// Vista privada: requiere sesión activa (Guía 12)
SessionGuard::proteger();

// La Vista NO consulta la base de datos: recibe la colección desde el Controlador
$usuarios = UsuarioController::listarUsuarios();
?>
<section class="contenido-modulo">

    <h2>Listado General de Usuarios Registrados</h2>

    <?php if (empty($usuarios)): ?>
        <p class="tabla-vacia">No se encontraron registros de usuarios en la base de datos.</p>
    <?php else: ?>
        <p>Total de registros: <strong><?= count($usuarios) ?></strong></p>

        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Usuario</th>
                        <th>Correo Electrónico</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= e((string)$usuario['id']) ?></td>
                            <td><?= e($usuario['usuario']) ?></td>
                            <td><?= e($usuario['email']) ?></td>
                            <td><?= e($usuario['fecha_registro']) ?></td>
                            <td class="tabla-acciones">
                                <a href="index.php?action=editar&id=<?= e((string)$usuario['id']) ?>">Editar</a> |
                                <a href="index.php?action=borrar&id=<?= e((string)$usuario['id']) ?>">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</section>

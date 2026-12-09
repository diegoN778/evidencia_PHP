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

// Guía 14: mensajes después de actualizar o eliminar (patrón PRG).
// Lista blanca: solo se muestran mensajes conocidos, nunca el texto recibido por GET.
$mensajes = [
    'updated' => ['alerta-exito', 'Usuario actualizado correctamente.'],
    'deleted' => ['alerta-exito', 'Usuario eliminado correctamente (borrado lógico).'],
    'self'    => ['alerta-error', 'No puede eliminar la cuenta con la que inició sesión.'],
    'error'   => ['alerta-error', 'No fue posible eliminar el usuario: no existe o ya estaba eliminado.'],
];
$status  = $_GET['status'] ?? '';
$mensaje = is_string($status) ? ($mensajes[$status] ?? null) : null;

$idSesion = (int) ($_SESSION['user_id'] ?? 0);
?>
<section class="contenido-modulo">

    <h2>Listado General de Usuarios Registrados</h2>

    <?php if ($mensaje !== null): ?>
        <div class="alerta <?= $mensaje[0] ?>"><?= e($mensaje[1]) ?></div>
    <?php endif; ?>

    <?php if (empty($usuarios)): ?>
        <p class="tabla-vacia">No se encontraron registros de usuarios en la base de datos.</p>
    <?php else: ?>
        <p>Total de registros activos: <strong><?= count($usuarios) ?></strong></p>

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
                                <?php if ((int)$usuario['id'] === $idSesion): ?>
                                    <span class="texto-suave" title="No puede eliminar su propia cuenta">Su cuenta</span>
                                <?php else: ?>
                                    <a href="index.php?action=borrar&id=<?= e((string)$usuario['id']) ?>" onclick="return confirm('¿Está seguro de eliminar este usuario?');">Eliminar</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</section>

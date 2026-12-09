<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
use function Views\e;

// Vista privada: requiere sesión activa
SessionGuard::proteger();

// Fase 1 (precarga GET): validación estricta del id recibido por la URL.
// FILTER_VALIDATE_INT rechaza id=abc, id[]=1 o id=-5 (no se usa (int)$_GET['id']).
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$usuario = is_int($id) ? UsuarioController::obtenerUsuarioPorId($id) : false;

if (!$usuario) {
    echo '
    <section class="contenido-modulo">
        <h2>Actualizar Usuario</h2>
        <div class="alerta alerta-error">
            Usuario no encontrado.
        </div>
        <a href="index.php?action=usuarios" class="btn btn-secundario">Volver al listado</a>
    </section>';

    return;
}

?>
<section class="contenido-modulo">
    <h2>Actualizar Usuario</h2>
    <p>Modifique los datos y presione "Actualizar Usuario".</p>

    <form method="POST">
        <!-- Campo oculto: envía el id en el cuerpo POST (fase 2: guardado) -->
        <input type="hidden" name="id" value="<?= e((string)$usuario['id']) ?>">

        <div>
            <label for="usuario">Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" value="<?= e($usuario['usuario']) ?>" required>
        </div>

        <div>
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?= e($usuario['email']) ?>" required>
        </div>

        <div class="acciones-formulario">
            <button type="submit">
                Actualizar Usuario
            </button>

            <a href="index.php?action=usuarios" class="btn btn-secundario">
                Cancelar
            </a>
        </div>
    </form>

    <?php

    // Fase 2 (guardado POST): se ejecuta solo cuando se envía el formulario
    UsuarioController::actualizarUsuario();

    ?>
</section>

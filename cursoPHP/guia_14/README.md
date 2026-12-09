# Guía 14 – Borrado y Actualización Dinámica en la Arquitectura MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10 a 13 y completa el ciclo **CRUD**:

| Operación | Controlador | Modelo |
|---|---|---|
| CREATE | `UsuarioController::registrarUsuario()` | `registrarUsuarioModel()` |
| READ (listado) | `UsuarioController::listarUsuarios()` | `obtenerTodosUsuarios()` |
| READ (por id) | `UsuarioController::obtenerUsuarioPorId()` | `obtenerUsuarioPorId()` |
| UPDATE | `UsuarioController::actualizarUsuario()` | `actualizarUsuario()` |
| DELETE lógico | `UsuarioController::eliminarUsuario()` | `eliminarUsuario()` → `activo = 0` |

## Qué se hizo en esta guía

1. **Base de datos:** columna `activo TINYINT(1) NOT NULL DEFAULT 1` (Gráfica 1). `database.sql` la agrega
   solo si falta, así que se puede ejecutar sobre la tabla de las guías anteriores sin perder usuarios.
2. **`obtenerTodosUsuarios()`:** `WHERE activo = 1`.
3. a 5. **`obtenerUsuarioPorId(int $id)`:** solo usuarios activos.
4. **`obtenerPorEmail()`:** `AND activo = 1`, así un usuario eliminado no puede iniciar sesión.
6. **`actualizarUsuario(int $id, array $datos)`:** `UPDATE usuarios SET usuario, email`.
7. **`eliminarUsuario(int $id)`:** Soft Delete con `UPDATE usuarios SET activo = 0`.
8. a 11. **`UsuarioController`:** `obtenerUsuarioPorId()`, `actualizarUsuario()` y `eliminarUsuario()`.
12. **`Enlaces.php`:** rutas `editar` y `borrar`.
14. **`views/modules/editar.php`:** UPDATE en dos fases. Primero precarga (GET) por id y luego guardado (POST) con `<input type="hidden" name="id">`.
15. **`usuarios.php`:** `onclick="return confirm('¿Está seguro de eliminar este usuario?');"` en **Eliminar**.
16. **`FormularioController`:** atiende `action=borrar`, llama a `UsuarioController::eliminarUsuario($id)` y vuelve al listado.
18. **`docs/uml/diagrama_componentes_crud.puml`:** Diagrama de Componentes UML (Gráfica 18).

## Estructura del proyecto

```
guia_14/
├── config/Database.php
├── controllers/
│   ├── FormularioController.php  # Navegación + acción "borrar" (Guía 14)
│   ├── AuthController.php        # login() y logout()
│   ├── UsuarioController.php     # CRUD completo de usuarios
│   └── PaginasController.php
├── middleware/SessionGuard.php
├── models/
│   ├── Conexion.php
│   ├── Enlaces.php               # + rutas editar y borrar
│   └── UsuarioModel.php          # + obtenerUsuarioPorId, actualizarUsuario, eliminarUsuario
├── views/
│   ├── helpers.php               # Views\e() contra XSS
│   ├── modules/
│   │   ├── editar.php            # NUEVO: formulario de edición (2 fases)
│   │   ├── usuarios.php          # + confirm(), mensajes de resultado
│   │   └── registro.php, login.php, dashboard.php, perfil.php, ok.php, nav.php, ...
│   ├── partials/header.php, footer.php
│   └── template.php
├── public/css/estilos.css, public/js/app.js
├── logs/app.log
├── docs/uml/
│   ├── diagrama_componentes_crud.puml      # NUEVO: Gráfica 18 (Diagrama de Componentes)
│   ├── diagrama_componentes_crud.png       # El mismo diagrama ya generado como imagen
│   ├── diagrama_actividades_usuarios.puml  # Guía 13
│   ├── diagrama_paquetes.puml              # Actualizado con editar.php
│   ├── diagrama_arquitectura.puml          # Actualizado con el CRUD completo
│   └── diagrama_secuencia_login.puml       # Guía 12
├── tests/
│   ├── prueba_crud.php           # NUEVO: prueba CREATE, READ, UPDATE y DELETE lógico
│   ├── prueba_conexion.php
│   └── datos_prueba_xss.sql
├── database.sql                  # + columna activo (se puede ejecutar varias veces)
└── index.php
```

## Instrucciones de ejecución

1. Iniciar Apache y MySQL (XAMPP, WAMP, Laragon).
2. **Ejecutar `database.sql`**. Es obligatorio en esta guía porque agrega la columna `activo`.
   Sin ella, el listado sale vacío y el login falla. Los usuarios ya registrados se conservan y quedan activos.
3. Copiar `guia_14` en `htdocs` y abrir `http://localhost/guia_14/index.php?action=login`,
   o desde la carpeta del proyecto ejecutar `php -S localhost:8000` y abrir
   `http://localhost:8000/index.php?action=login`.
4. Iniciar sesión y entrar al menú **Usuarios**.

**Usuario de prueba:** `demo@sena.edu.co` / `PasswordDemo2026!`

Prueba por consola del CRUD completo: `php tests/prueba_crud.php`

## Pruebas de laboratorio (paso 17)

| # | Prueba | Pasos | Resultado esperado |
|---|---|---|---|
| 1 | Editar | **Usuarios** → **Editar** en un usuario → cambiar nombre o correo → **Actualizar Usuario** | Vuelve al listado con "Usuario actualizado correctamente." y los datos nuevos |
| 2 | Editar con datos repetidos | Poner el correo de otro usuario | "Error al actualizar el usuario…" y no se guarda |
| 3 | Cancelar edición | **Editar** → **Cancelar** | Vuelve al listado sin cambios |
| 4 | Confirmación al eliminar | **Eliminar** → **Cancelar** en el cuadro de confirmación | No se elimina nada |
| 5 | Borrado lógico | **Eliminar** → **Aceptar** | "Usuario eliminado correctamente (borrado lógico)". El usuario desaparece del listado, pero en la BD sigue con `activo = 0` |
| 6 | Usuario eliminado no inicia sesión | Cerrar sesión e ingresar con el usuario eliminado | "Credenciales incorrectas" |
| 7 | Id manipulado en la URL | `index.php?action=editar&id=999999` o `&id=abc` | "Usuario no encontrado." |
| 8 | Id oculto manipulado | Cambiar el `value` del campo oculto con el inspector y enviar | "La solicitud no es válida…" y no se guarda |
| 9 | Borrar sin sesión | Ventana privada → `index.php?action=borrar&id=2` | Redirige al login con "Acceso denegado" y no se elimina nada |
| 10 | Eliminar la propia cuenta | En la fila del usuario con sesión aparece "Su cuenta". Forzar `action=borrar&id=<su id>` | "No puede eliminar la cuenta con la que inició sesión." |

Consulta para ver los eliminados en la BD: `SELECT id, usuario, email, activo FROM usuarios;`
Para recuperar uno: `UPDATE usuarios SET activo = 1 WHERE id = ?;`

## Notas sobre el código de la guía

- **Seguridad en `borrar`:** el código de la Gráfica 17 no verifica la sesión, así que cualquiera podría
  eliminar usuarios escribiendo la URL. Se agregó `SessionGuard::proteger()` antes de eliminar.
- **Validación del id:** la guía usa `(int) $_GET['id']`. Con `?id[]=x`, `(int)` de un arreglo vale `1`
  y eliminaría al usuario 1. Se usa `filter_input(..., FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])`
  en `editar.php`, en `actualizarUsuario()` y en `borrar`.
- **Campo oculto:** `actualizarUsuario()` comprueba que el `id` del campo oculto sea el mismo de la URL
  (Parameter Tampering, pregunta 2 de la reflexión inicial).
- **`actualizarUsuario()`** valida los datos igual que el registro y usa el patrón PRG: redirige al listado con el mensaje.
  La Gráfica 9 imprime un `<div>` debajo del formulario, que seguía mostrando los datos viejos.
- Si el usuario edita su propia cuenta, se actualiza también el nombre que aparece en la cabecera (sesión).
- No se permite eliminar la cuenta con la que se inició sesión. En esa fila se muestra "Su cuenta" en lugar de **Eliminar**.
- `actualizarUsuario()` y `eliminarUsuario()` del modelo tienen `AND activo = 1`: un usuario eliminado no se edita
  ni se "elimina" dos veces. `eliminarUsuario()` retorna `true` solo si de verdad marcó un registro (`rowCount()`).
- Erratas de la guía corregidas: `'views/modules/editar.*hp'` → `editar.php`; `btenerUsuarioPorId` en el `error_log`;
  el `error_log` de `eliminarUsuario` decía `actualizarUsuario`; el paso 16 dice `usuarioUsuario($id)` y el método es
  `eliminarUsuario($id)`; los títulos dicen `UsuarioControlador.php` y el archivo es `UsuarioController.php`.
- **Limitaciones conocidas** (no las pide la guía):
  - Cualquier usuario con sesión puede editar o eliminar a otros, porque el proyecto todavía no maneja roles (administrador).
  - Eliminar por un enlace GET con `confirm()` evita borrados accidentales, pero no protege contra CSRF.
    Lo recomendable es un formulario POST con token CSRF.
  - Como `usuario` y `email` son `UNIQUE`, el correo de un usuario eliminado lógicamente no se puede volver a registrar
    mientras la fila exista (se recupera con `activo = 1`).
- La base de datos sigue siendo `cursophp_adso` en el puerto `3307`.

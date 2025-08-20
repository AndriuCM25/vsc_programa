<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'empleado') {
    header('Location: ../public/login.php');
    exit;
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=TEC", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

$mensaje = '';
$error = '';

// Actualización del perfil (teléfono y dirección)
if (isset($_POST['update_info'])) {
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);

    $update = $conn->prepare("UPDATE usuarios SET telefono = :telefono, direccion = :direccion WHERE id = :id");
    $update->execute([
        'telefono' => $telefono ?: null,
        'direccion' => $direccion ?: null,
        'id' => $_SESSION['user_id']
    ]);
    $mensaje = "Perfil actualizado correctamente.";
}

// Cambio de contraseña
if (isset($_POST['change_password'])) {
    $pass_actual = $_POST['pass_actual'] ?? '';
    $pass_nuevo = $_POST['pass_nuevo'] ?? '';
    $pass_confirm = $_POST['pass_confirm'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM usuarios WHERE id = :id");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $usuarioPass = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuarioPass) {
        $error = "Usuario no encontrado.";
    } else {
        if (!password_verify($pass_actual, $usuarioPass['password'])) {
            $error = "La contraseña actual es incorrecta.";
        } elseif (strlen($pass_nuevo) < 6) {
            $error = "La nueva contraseña debe tener al menos 6 caracteres.";
        } elseif ($pass_nuevo !== $pass_confirm) {
            $error = "La confirmación de la contraseña no coincide.";
        } else {
            $hash = password_hash($pass_nuevo, PASSWORD_DEFAULT);
            $updatePass = $conn->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
            $updatePass->execute(['password' => $hash, 'id' => $_SESSION['user_id']]);
            $mensaje = "Contraseña actualizada correctamente.";
        }
    }
}

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT nombre, email, telefono, direccion, fecha_ingreso, rol FROM usuarios WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    die("Usuario no encontrado.");
}

ob_start();
?>

<h1 class="mb-4">Mi Perfil</h1>

<?php if ($mensaje): ?>
    <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow text-dark mb-4" style="max-width: 700px;">
    <div class="card-header bg-primary text-white d-flex align-items-center">
        <i class="fas fa-user-circle fa-2x me-3"></i>
        <h5 class="mb-0">Información Personal</h5>
    </div>
    <div class="card-body">
        <dl class="row mb-4">
            <dt class="col-sm-4">Nombre Completo:</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($usuario['nombre']) ?></dd>

            <dt class="col-sm-4">Correo Electrónico:</dt>
            <dd class="col-sm-8"><?= htmlspecialchars($usuario['email']) ?></dd>

            <dt class="col-sm-4">Rol:</dt>
            <dd class="col-sm-8 text-capitalize"><?= htmlspecialchars($usuario['rol']) ?></dd>

            <dt class="col-sm-4">Fecha de Ingreso:</dt>
            <dd class="col-sm-8"><?= date('d/m/Y', strtotime($usuario['fecha_ingreso'])) ?></dd>
        </dl>

        <div id="infoDisplay">
            <dl class="row">
                <dt class="col-sm-4">Teléfono:</dt>
                <dd class="col-sm-8"><?= htmlspecialchars($usuario['telefono'] ?? 'No registrado') ?></dd>

                <dt class="col-sm-4">Dirección:</dt>
                <dd class="col-sm-8"><?= htmlspecialchars($usuario['direccion'] ?? 'No registrada') ?></dd>
            </dl>
            <button id="btnEditInfo" class="btn btn-primary"><i class="fas fa-edit me-1"></i> Editar Información</button>
        </div>

        <form method="post" id="infoForm" style="display:none;">
            <input type="hidden" name="update_info" value="1" />
            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono:</label>
                <input type="text" class="form-control" name="telefono" id="telefono"
                       value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>" placeholder="Ej: 099999999">
            </div>

            <div class="mb-3">
                <label for="direccion" class="form-label">Dirección:</label>
                <input type="text" class="form-control" name="direccion" id="direccion"
                       value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>" placeholder="Tu dirección actual">
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i> Guardar Cambios</button>
            <button type="button" id="btnCancelEdit" class="btn btn-secondary ms-2">Cancelar</button>
        </form>

        <hr>

        <button class="btn btn-warning" id="btnTogglePasswordForm">
            <i class="fas fa-key me-1"></i> Cambiar Contraseña
        </button>

        <form method="post" id="passwordForm" class="mt-3" style="display:none;">
            <input type="hidden" name="change_password" value="1" />

            <div class="mb-3">
                <label for="pass_actual" class="form-label">Contraseña Actual:</label>
                <input type="password" class="form-control" name="pass_actual" id="pass_actual" required>
            </div>

            <div class="mb-3">
                <label for="pass_nuevo" class="form-label">Nueva Contraseña:</label>
                <input type="password" class="form-control" name="pass_nuevo" id="pass_nuevo" required>
            </div>

            <div class="mb-3">
                <label for="pass_confirm" class="form-label">Confirmar Nueva Contraseña:</label>
                <input type="password" class="form-control" name="pass_confirm" id="pass_confirm" required>
            </div>

            <button type="submit" class="btn btn-warning text-dark"><i class="fas fa-save me-1"></i> Guardar Contraseña</button>
        </form>
    </div>

    <script>
    // Mostrar formulario de edición info
    document.getElementById('btnEditInfo').addEventListener('click', function() {
        document.getElementById('infoDisplay').style.display = 'none';
        document.getElementById('infoForm').style.display = 'block';
    });

    // Cancelar edición info
    document.getElementById('btnCancelEdit').addEventListener('click', function() {
        document.getElementById('infoForm').style.display = 'none';
        document.getElementById('infoDisplay').style.display = 'block';
    });

    // Mostrar/ocultar formulario cambiar contraseña
    document.getElementById('btnTogglePasswordForm').addEventListener('click', function() {
        const form = document.getElementById('passwordForm');
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
            this.textContent = 'Cancelar Cambio de Contraseña';
        } else {
            form.style.display = 'none';
            this.innerHTML = '<i class="fas fa-key me-1"></i> Cambiar Contraseña';
        }
    });
</script>
    
</div>



<?php
$content = ob_get_clean();
$title = "Perfil de Usuario";
require '../includes/layout.php';
?>

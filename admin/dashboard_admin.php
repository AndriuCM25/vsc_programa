<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}

ob_start();
?>

<h1>Panel de Administrador</h1>
<p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> (Administrador)</p>

<div class="mb-3">
    <a href="crear_usuario.php" class="btn btn-primary me-2"><i class="fas fa-user-plus me-1"></i> Crear Usuario</a>
    <a href="crear_tarea.php" class="btn btn-success"><i class="fas fa-plus-circle me-1"></i> Crear Tarea</a>
</div>

<p>Selecciona una opción del menú lateral para administrar usuarios, tareas, proyectos o clientes.</p>

<?php
$content = ob_get_clean();
$title = "Dashboard Administrador";
require '../includes/layout.php';
?>

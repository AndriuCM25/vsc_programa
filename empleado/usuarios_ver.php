<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'empleado') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../config/Database.php';
$pdo = Database::connect();
$stmt = $pdo->query("
  SELECT nombre, email, rol
  FROM usuarios
  WHERE rol = 'empleado' OR rol = 'admin'
  ORDER BY nombre ASC
");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
ob_start();
?>
<h2>Ver Usuarios</h2>
<?php if ($usuarios): ?>
<table class="table table-striped table-bordered">
  <thead class="table-dark"><tr><th>Nombre</th><th>Email</th><th>Rol</th></tr></thead>
  <tbody>
    <?php foreach ($usuarios as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['nombre']); ?></td>
      <td><?= htmlspecialchars($u['email']); ?></td>
      <td><?= htmlspecialchars(ucfirst($u['rol'])); ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php else: ?>
<div class="alert alert-info">No hay usuarios registrados.</div>
<?php endif; ?>
<?php
$content = ob_get_clean();
$title = "Ver Usuarios";
require '../includes/layout.php';

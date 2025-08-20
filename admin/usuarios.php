<?php
require_once '../config/Database.php';
$pdo = Database::connect();


if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);

    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: usuarios.php");
        exit;
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
}


try {
    $stmt = $pdo->query("SELECT id, nombre, apellido, email, rol FROM usuarios ORDER BY id ASC");
    $usuarios = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error al obtener usuarios: " . $e->getMessage());
}


ob_start();
?>

<script>
    function confirmarEliminacion(id) {
        if (confirm("¿Estás seguro de que deseas eliminar este usuario?")) {
            window.location.href = "usuarios.php?eliminar=" + id;
        }
    }
</script>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Usuarios</h2>
</div>

<?php if (empty($usuarios)): ?>
    <div class="alert alert-warning">No hay usuarios registrados.</div>
<?php else: ?>
    <table class="table table-striped table-bordered shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['id']) ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['apellido']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['rol']) ?></td>
                    <td>
                        <button onclick="confirmarEliminacion(<?= $u['id'] ?>)" class="btn btn-sm btn-danger">Eliminar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php

$content = ob_get_clean();
$title = "Gestión de Usuarios";
require __DIR__ . '/../includes/layout.php';

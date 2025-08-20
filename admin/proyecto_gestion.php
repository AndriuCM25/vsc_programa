<?php
require_once '../config/Database.php';

$db = Database::connect();

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $db->prepare("DELETE FROM proyectos WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: proyecto_gestion.php');
    exit;
}


$stmt = $db->query("
    SELECT p.*, c.nombre AS cliente_nombre 
    FROM proyectos p 
    LEFT JOIN clientes c ON p.cliente_id = c.id
");
$proyectos = $stmt->fetchAll();
?>

<?php
$title = "Gestión de Proyectos";
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Proyectos</h2>
    <a href="crear_proyecto.php" class="btn btn-success">+ Nuevo Proyecto</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>Nombre</th>
            <th>Cliente</th>
            <th>Descripción</th>
            <th>Avance</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($proyectos as $proyecto): ?>
            <tr>
                <td><?= htmlspecialchars($proyecto['nombre']) ?></td>
                <td><?= htmlspecialchars($proyecto['cliente_nombre']) ?></td>
                <td><?= htmlspecialchars($proyecto['descripcion']) ?></td>
                <td>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" role="progressbar" style="width: <?= $proyecto['porcentaje_avance'] ?>%;" aria-valuenow="<?= $proyecto['porcentaje_avance'] ?>" aria-valuemin="0" aria-valuemax="100">
                            <?= $proyecto['porcentaje_avance'] ?>%
                        </div>
                    </div>
                </td>
                <td>
                    <a href="ver_proyecto.php?id=<?= $proyecto['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                    <a href="editar_proyecto.php?id=<?= $proyecto['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="?eliminar=<?= $proyecto['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este proyecto?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
require_once '../includes/layout.php';
?>

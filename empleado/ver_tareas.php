<?php
session_start();

// Validar que el usuario esté logueado y sea empleado
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'empleado') {
    header('Location: ../public/login.php');
    exit;
}

require_once '../config/Database.php';
$pdo = Database::connect();

$userId = $_SESSION['user_id'];

// Para debug: verifica que el ID de usuario en sesión es correcto
// Puedes comentar esta línea luego de probar
// var_dump($userId); exit;

// Procesar actualización de estado si se envía formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tarea_id'])) {
    $tarea_id = $_POST['tarea_id'];
    $stmtUpdate = $pdo->prepare("UPDATE tareas SET estado = 'completada' WHERE id = ? AND encargado_id = ?");
    $stmtUpdate->execute([$tarea_id, $userId]);
}

// Consultar tareas asignadas a este usuario
$stmt = $pdo->prepare("
    SELECT t.id, t.descripcion, t.estado, p.nombre AS proyecto
    FROM tareas t
    LEFT JOIN proyectos p ON t.proyecto_id = p.id
    WHERE t.encargado_id = ?
    ORDER BY t.id DESC
");
$stmt->execute([$userId]);
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Para debug: ver qué tareas se recuperaron
// var_dump($tareas); exit;

function getEstadoColor($estado) {
    return match($estado) {
        'pendiente' => 'warning',
        'en_proceso' => 'primary',
        'completada' => 'success',
        default => 'secondary',
    };
}

ob_start();
?>

<h2>Mis Tareas Asignadas</h2>

<?php if (count($tareas) > 0): ?>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Descripción</th>
                <th>Proyecto</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tareas as $tarea): ?>
                <tr>
                    <td><?= htmlspecialchars($tarea['descripcion']) ?></td>
                    <td><?= htmlspecialchars($tarea['proyecto'] ?? 'Sin proyecto') ?></td>
                    <td>
                        <span class="badge bg-<?= getEstadoColor($tarea['estado']) ?>">
                            <?= ucfirst($tarea['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($tarea['estado'] !== 'completada'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="tarea_id" value="<?= $tarea['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm">✔ Marcar como Completada</button>
                            </form>
                        <?php else: ?>
                            <span class="text-success">✔ Completada</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No tienes tareas asignadas.</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = "Mis Tareas";
require '../includes/layout.php';
?>

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require '../config/Database.php';
$db = new Database();
$pdo = Database::connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tarea_id'], $_POST['encargado_id'])) {

        $tareaId = intval($_POST['tarea_id']);
        $encargadoId = intval($_POST['encargado_id']);

        $stmt = $pdo->prepare("UPDATE tareas SET encargado_id = ? WHERE id = ?");
        $stmt->execute([$encargadoId, $tareaId]);
    } elseif (isset($_POST['completar_tarea_id'])) {
  
        $tareaId = intval($_POST['completar_tarea_id']);

        $stmt = $pdo->prepare("UPDATE tareas SET estado = 'completada' WHERE id = ?");
        $stmt->execute([$tareaId]);
    }
}
$stmt = $pdo->query("SELECT t.id, t.descripcion, t.encargado_id, u.nombre AS encargado_nombre
                     FROM tareas t
                     LEFT JOIN usuarios u ON t.encargado_id = u.id
                     WHERE t.estado = 'pendiente'");
$tareas = $stmt->fetchAll();


$empleados = $pdo->query("SELECT id, nombre FROM usuarios")->fetchAll();

ob_start();
?>

<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4 text-light">
        <h2>Tareas Pendientes</h2>
    </div>

    <?php if (count($tareas) === 0): ?>
        <p class="text-light">No hay tareas pendientes.</p>
        
    <?php else: ?>
        <table class="table table-bordered mt-4 text-light ">
            <thead class="table-light text-light">
                <tr>
                    <th>Descripción</th>
                    <th>Encargado actual</th>
                    <th>Asignar a</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tareas as $tarea): ?>
                    <tr>
                        <td><?= htmlspecialchars($tarea['descripcion']) ?></td>
                        <td><?= $tarea['encargado_nombre'] ? htmlspecialchars($tarea['encargado_nombre']) : '<span class="text-muted">No asignado</span>' ?></td>
                        <td>
                            <form method="POST" class="d-flex">
                                <input type="hidden" name="tarea_id" value="<?= $tarea['id'] ?>">
                                <select name="encargado_id" class="form-select me-2" required>
                                    <option value="" disabled selected>Seleccionar empleado</option>
                                    <?php foreach ($empleados as $emp): ?>
                                        <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Asignar</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="completar_tarea_id" value="<?= $tarea['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm">✅ Completar</button>
                                
                            </form>
                            
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
</div>

<?php
$content = ob_get_clean();
$title = "Tareas Pendientes";
require '../includes/layout.php';

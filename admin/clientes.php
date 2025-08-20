<?php
ob_start(); // Captura del contenido completo del body

$host = 'localhost';
$dbname = 'TEC';   
$user = 'root';           
$pass = '';               

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("<div class='error'>Error de conexión: " . $e->getMessage() . "</div>");
}

function mostrarClientes($conn) {
    $stmt = $conn->query("SELECT nombre, telefono, email, deuda FROM clientes");


    echo '<div class="tabla-container">';
    echo '<h2><i class="fas fa-users"></i> Listado de Clientes</h2>';
    
    echo '<table>';
    echo '<thead><tr>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Deuda</th>
          </tr></thead>';
    echo '<tbody>';
    
    while($cliente = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<tr>';
        echo '<td>'.htmlspecialchars($cliente['nombre']).'</td>';
        echo '<td>'.htmlspecialchars($cliente['telefono']).'</td>';
        echo '<td>'.htmlspecialchars($cliente['email']).'</td>';
        echo '<td class="'.($cliente['deuda'] > 0 ? 'deuda' : 'pagado').'">$'.number_format($cliente['deuda'], 2).'</td>';
        echo '</tr>';
    }
    
    echo '</tbody></table>';
    echo '<div class="leyenda"><span class="deuda"></span> Con deuda • <span class="pagado"></span> Al día</div>';
    echo '</div>';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .btn-volver {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #6c757d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn-volver:hover {
            background-color: #5a6268;
        }
        .tabla-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-top: 25px;
        }
        h2 {
            color: #4a4a4a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        h2 i {
            margin-right: 10px;
            color: #6e8efb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 600;
            padding: 12px 15px;
            text-align: left;
            border-bottom: 2px solid #e1e5eb;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e1e5eb;
            color: #333;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .deuda {
            color: #e74c3c;
            font-weight: 600;
        }
        .pagado {
            color: #2ecc71;
            font-weight: 600;
        }
        .leyenda {
            margin-top: 15px;
            font-size: 14px;
            color: #7f8c8d;
        }
        .leyenda span {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .leyenda .deuda {
            background-color: #e74c3c;
        }
        .leyenda .pagado {
            background-color: #2ecc71;
        }
        .error {
            background-color: #ffecec;
            color: #e74c3c;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }
    </style>
</head>

<body>

<?php mostrarClientes($conn); ?>

</body>
</html>

<?php
// Capturar todo lo anterior como contenido para el layout
$content = ob_get_clean();

// Si tu layout usa esta variable, envíala ahora
$titulo = "Gestión de Clientes";

include '../includes/layout.php';
?>

<!DOCTYPE html>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $title ?? 'Gestión de Proyectos' ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(-45deg, #0f0f0f,rgb(82, 82, 94),rgb(205, 209, 205),rgb(92, 124, 97));
            background-size: 400% 400%;
            animation: fondoOscuro 15s ease infinite;
        }

        @keyframes fondoOscuro {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Sidebar */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 260px;
            background-color: #343a40;
            padding-top: 1rem;
            overflow-y: auto;
            color: white;
            box-shadow: 2px 0 5px rgba(0,0,0,0.3);
            z-index: 1000;
        }
        #sidebar h3 {
            padding-left: 20px;
            margin-bottom: 1rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        #sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        #sidebar .nav-link i {
            margin-right: 12px;
            font-size: 18px;
        }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background-color: #495057;
            color: #ffc107;
            border-left-color: #ffc107;
            text-decoration: none;
        }

        /* Content */
        #content {
            margin-left: 260px;
            padding: 20px 30px;
            min-height: 100vh;
            color: white;
        }

        /* Buttons */
        .btn-primary, .btn-success, .btn-danger, .btn-outline-danger {
            font-weight: 600;
        }
    </style>
</head>
<body>

    <nav id="sidebar">
    <h3><?= $_SESSION['user_rol'] === 'admin' ? 'Admin Panel' : 'Empleado' ?></h3>

    <?php if ($_SESSION['user_rol'] === 'admin'): ?>
        <a href="../admin/dashboard_admin.php" class="nav-link"><i class="fas fa-home"></i> Inicio</a>
        <a href="../admin/usuarios.php" class="nav-link"><i class="fas fa-users"></i> Gestión de Usuarios</a>
        <a href="../tareas/tareas.php" class="nav-link"><i class="fas fa-tasks"></i> Gestión de Tareas</a>
        <a href="../admin/proyecto_gestion.php" class="nav-link"><i class="fas fa-project-diagram"></i> Gestión de Proyectos</a>
        <a href="../admin/clientes.php" class="nav-link"><i class="fas fa-handshake"></i> Gestión de Clientes</a>
        <a href="../admin/reportes.php" class="nav-link"><i class="fas fa-file-pdf"></i> Generar Reporte PDF</a>
    <?php elseif ($_SESSION['user_rol'] === 'empleado'): ?>
        <a href="../empleado/dashboard_empleado.php" class="nav-link"><i class="fas fa-home"></i> Inicio</a>
        <a href="../empleado/ver_tareas.php" class="nav-link"><i class="fas fa-tasks"></i> Mis Tareas</a>
        <a href="../proyectos/proyectos_asignados.php" class="nav-link"><i class="fas fa-project-diagram"></i> Proyectos Asignados</a>
        <a href="../empleado/perfil.php" class="nav-link"><i class="fas fa-user"></i> Mi Perfil</a>
        <a href="reportes.php" class="nav-link"><i class="fas fa-file-pdf"></i> Generar Reporte PDF</a>
    <?php endif; ?>
    <?php if ($_SESSION['user_rol'] === 'admin'): ?>

  <!-- etc -->
    <?php else: ?>
        <a href="../empleado/proyecto_ver.php" class="nav-link text-white mb-2">
            <i class="fas fa-project-diagram"></i> Ver Proyectos
        </a>
        <a href="../empleado/tareas_ver.php" class="nav-link text-white mb-2">
            <i class="fas fa-tasks"></i> Ver Tareas
        </a>
        <a href="../empleado/usuarios_ver.php" class="nav-link text-white mb-2">
            <i class="fas fa-users"></i> Ver Usuarios
        </a>    
    <?php endif; ?>

    <a href="../public/logout.php" class="nav-link text-danger mt-4">
        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
    </a>
</nav>


    <div id="content">
        <?= $content ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

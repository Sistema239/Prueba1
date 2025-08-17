<?php
session_start();

// Verificar si está logueado como admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// Función para leer CSV
function readCSV($filename) {
    $data = [];
    if (file_exists($filename)) {
        $file = fopen($filename, 'r');
        $headers = fgetcsv($file);
        while (($row = fgetcsv($file)) !== FALSE) {
            $data[] = array_combine($headers, $row);
        }
        fclose($file);
    }
    return $data;
}

// Leer datos
$students = readCSV('../data/students.csv');
$classes = readCSV('../data/classes.csv');
$attendance = readCSV('../data/attendance.csv');
$users = readCSV('../data/users.csv');

// Calcular estadísticas
$totalStudents = count($students);
$totalClasses = count($classes);
$totalRegistradores = count(array_filter($users, function($user) {
    return $user['user_type'] === 'registrador';
}));

// Calcular asistencia de hoy
$today = date('Y-m-d');
$todayAttendance = array_filter($attendance, function($record) use ($today) {
    return $record['date'] === $today;
});

$presentToday = count(array_filter($todayAttendance, function($record) {
    return $record['status'] === 'presente';
}));

$absentToday = count(array_filter($todayAttendance, function($record) {
    return $record['status'] === 'ausente';
}));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Sistema de Asistencia</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/sistema.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="dashboard-body">
    <header class="dashboard-header">
        <nav class="dashboard-nav">
            <div class="dashboard-logo">
                <img src="/placeholder.svg?height=40&width=40" alt="Logo" class="logo">
                <span class="nav-title">Sistema de Asistencia - Admin</span>
            </div>
            <div class="dashboard-user">
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                    <div class="user-role">Administrador</div>
                </div>
                <a href="../auth/logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </nav>
    </header>

    <main class="dashboard-main">
        <h1>Panel de Administración</h1>
        
        <!-- Estadísticas -->
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-title">Total Estudiantes</div>
                </div>
                <div class="card-value"><?php echo $totalStudents; ?></div>
                <div class="card-description">Estudiantes registrados</div>
            </div>
            
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon secondary">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="card-title">Total Salones</div>
                </div>
                <div class="card-value"><?php echo $totalClasses; ?></div>
                <div class="card-description">Salones activos</div>
            </div>
            
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="card-title">Presentes Hoy</div>
                </div>
                <div class="card-value"><?php echo $presentToday; ?></div>
                <div class="card-description">Estudiantes presentes</div>
            </div>
            
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="card-title">Ausentes Hoy</div>
                </div>
                <div class="card-value"><?php echo $absentToday; ?></div>
                <div class="card-description">Estudiantes ausentes</div>
            </div>
        </div>

        <!-- Menú de Opciones -->
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon primary">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="card-title">Gestión de Estudiantes</div>
                </div>
                <div class="card-description">Agregar, editar y eliminar estudiantes</div>
                <div style="margin-top: 1rem;">
                    <a href="students.php" class="btn btn-primary">
                        <i class="fas fa-cog"></i> Gestionar
                    </a>
                </div>
            </div>
            
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon secondary">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="card-title">Gestión de Usuarios</div>
                </div>
                <div class="card-description">Administrar registradores y permisos</div>
                <div style="margin-top: 1rem;">
                    <a href="users.php" class="btn btn-secondary">
                        <i class="fas fa-cog"></i> Gestionar
                    </a>
                </div>
            </div>
            
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon success">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="card-title">Reportes de Asistencia</div>
                </div>
                <div class="card-description">Generar reportes detallados</div>
                <div style="margin-top: 1rem;">
                    <a href="reports.php" class="btn btn-success">
                        <i class="fas fa-file-alt"></i> Ver Reportes
                    </a>
                </div>
            </div>
            
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon warning">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="card-title">Gestión de Salones</div>
                </div>
                <div class="card-description">Administrar salones y horarios</div>
                <div style="margin-top: 1rem;">
                    <a href="classes.php" class="btn btn-warning">
                        <i class="fas fa-cog"></i> Gestionar
                    </a>
                </div>
            </div>
        </div>

        <!-- Últimos registros de asistencia -->
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">Últimos Registros de Asistencia</h2>
                <a href="attendance.php" class="btn btn-primary btn-sm">Ver Todos</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Estudiante</th>
                            <th>Estado</th>
                            <th>Hora</th>
                            <th>Registrado por</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Mostrar últimos 10 registros
                        $recentAttendance = array_slice(array_reverse($attendance), 0, 10);
                        foreach ($recentAttendance as $record):
                            // Buscar información del estudiante
                            $student = null;
                            foreach ($students as $s) {
                                if ($s['id'] == $record['student_id']) {
                                    $student = $s;
                                    break;
                                }
                            }
                        ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($record['date'])); ?></td>
                            <td><?php echo $student ? htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) : 'Estudiante no encontrado'; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $record['status']; ?>">
                                    <?php echo ucfirst($record['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $record['time']; ?></td>
                            <td><?php echo htmlspecialchars($record['registered_by']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($attendance)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-color);">
                                No hay registros de asistencia
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="../assets/js/dashboard.js"></script>
</body>
</html>

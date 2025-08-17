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

// Función para escribir CSV
function writeCSV($filename, $data, $headers) {
    $file = fopen($filename, 'w');
    fputcsv($file, $headers);
    foreach ($data as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
}

$studentsFile = '../data/students.csv';
$students = readCSV($studentsFile);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $newStudent = [
                    'id' => count($students) + 1,
                    'dni' => trim($_POST['dni']),
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'grade' => trim($_POST['grade']),
                    'section' => trim($_POST['section']),
                    'birth_date' => trim($_POST['birth_date']),
                    'parent_name' => trim($_POST['parent_name']),
                    'parent_phone' => trim($_POST['parent_phone']),
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $students[] = $newStudent;
                writeCSV($studentsFile, $students, ['id', 'dni', 'first_name', 'last_name', 'grade', 'section', 'birth_date', 'parent_name', 'parent_phone', 'created_at']);
                $message = "Estudiante agregado correctamente";
                break;
                
            case 'delete':
                $studentId = $_POST['student_id'];
                $students = array_filter($students, function($student) use ($studentId) {
                    return $student['id'] != $studentId;
                });
                writeCSV($studentsFile, $students, ['id', 'dni', 'first_name', 'last_name', 'grade', 'section', 'birth_date', 'parent_name', 'parent_phone', 'created_at']);
                $message = "Estudiante eliminado correctamente";
                break;
        }
        
        // Recargar datos
        $students = readCSV($studentsFile);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estudiantes - Sistema de Asistencia</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/sistema.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="dashboard-body">
    <header class="dashboard-header">
        <nav class="dashboard-nav">
            <div class="dashboard-logo">
                <img src="/placeholder.svg?height=40&width=40" alt="Logo" class="logo">
                <span class="nav-title">Gestión de Estudiantes</span>
            </div>
            <div class="dashboard-user">
                <a href="dashboard.php" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver al Panel
                </a>
                <a href="../auth/logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </nav>
    </header>

    <main class="dashboard-main">
        <?php if (isset($message)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Formulario para agregar estudiante -->
        <div class="form-container">
            <h2><i class="fas fa-user-plus"></i> Agregar Nuevo Estudiante</h2>
            <form method="POST" class="form-grid">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label for="dni">DNI</label>
                    <input type="text" id="dni" name="dni" required maxlength="8" pattern="[0-9]{8}">
                </div>
                
                <div class="form-group">
                    <label for="first_name">Nombres</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                
                <div class="form-group">
                    <label for="last_name">Apellidos</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
                
                <div class="form-group">
                    <label for="grade">Grado</label>
                    <select id="grade" name="grade" required>
                        <option value="">Seleccionar...</option>
                        <option value="1">1° Secundaria</option>
                        <option value="2">2° Secundaria</option>
                        <option value="3">3° Secundaria</option>
                        <option value="4">4° Secundaria</option>
                        <option value="5">5° Secundaria</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="section">Sección</label>
                    <select id="section" name="section" required>
                        <option value="">Seleccionar...</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                        <option value="E">E</option>
                        <option value="F">F</option>
                        <option value="G">G</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="birth_date">Fecha de Nacimiento</label>
                    <input type="date" id="birth_date" name="birth_date" required>
                </div>
                
                <div class="form-group">
                    <label for="parent_name">Nombre del Apoderado</label>
                    <input type="text" id="parent_name" name="parent_name" required>
                </div>
                
                <div class="form-group">
                    <label for="parent_phone">Teléfono del Apoderado</label>
                    <input type="tel" id="parent_phone" name="parent_phone" required>
                </div>
                
                <div class="form-group" style="grid-column: 1 / -1;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Agregar Estudiante
                    </button>
                </div>
            </form>
        </div>

        <!-- Lista de estudiantes -->
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">Lista de Estudiantes (<?php echo count($students); ?>)</h2>
                <div>
                    <input type="text" id="searchInput" placeholder="Buscar estudiante..." class="form-control">
                </div>
            </div>
            <div class="table-responsive">
                <table class="data-table" id="studentsTable">
                    <thead>
                        <tr>
                            <th>DNI</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Grado</th>
                            <th>Sección</th>
                            <th>Apoderado</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['dni']); ?></td>
                            <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                            <td><?php echo $student['grade']; ?>°</td>
                            <td><?php echo htmlspecialchars($student['section']); ?></td>
                            <td><?php echo htmlspecialchars($student['parent_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['parent_phone']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de eliminar este estudiante?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--text-color);">
                                No hay estudiantes registrados
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="../assets/js/students.js"></script>
</body>
</html>

<style>
.alert {
    padding: 1rem;
    border-radius: 5px;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.form-control {
    padding: 8px 12px;
    border: 2px solid var(--border-color);
    border-radius: 5px;
    font-size: 1rem;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
}
</style>

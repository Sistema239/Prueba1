<?php
session_start();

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

// Crear archivos CSV si no existen
$usersFile = '../data/users.csv';
$studentsFile = '../data/students.csv';
$classesFile = '../data/classes.csv';
$attendanceFile = '../data/attendance.csv';

// Crear directorio data si no existe
if (!file_exists('../data')) {
    mkdir('../data', 0777, true);
}

// Crear archivo de usuarios con datos por defecto
if (!file_exists($usersFile)) {
    $defaultUsers = [
        ['id', 'username', 'password', 'user_type', 'full_name', 'email', 'created_at'],
        [1, 'admin', password_hash('admin123', PASSWORD_DEFAULT), 'admin', 'Administrador Sistema', 'admin@joaquincapelo.edu.pe', date('Y-m-d H:i:s')],
        [2, 'registrador1', password_hash('reg123', PASSWORD_DEFAULT), 'registrador', 'Docente Registrador', 'registrador@joaquincapelo.edu.pe', date('Y-m-d H:i:s')]
    ];
    
    $file = fopen($usersFile, 'w');
    foreach ($defaultUsers as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
}

// Crear archivo de clases si no existe
if (!file_exists($classesFile)) {
    $defaultClasses = [
        ['id', 'grade', 'section', 'room_number', 'tutor', 'students_count', 'created_at']
    ];
    
    // Generar clases del 1° al 5° grado, secciones A-G
    $id = 1;
    for ($grade = 1; $grade <= 5; $grade++) {
        for ($section = 'A'; $section <= 'G'; $section++) {
            $roomNumber = $grade . '0' . (ord($section) - ord('A'));
            if ($roomNumber != '207') { // Salón 207 no se usa
                $defaultClasses[] = [
                    $id++,
                    $grade,
                    $section,
                    $roomNumber,
                    'Tutor ' . $grade . $section,
                    rand(25, 35),
                    date('Y-m-d H:i:s')
                ];
            }
        }
    }
    
    $file = fopen($classesFile, 'w');
    foreach ($defaultClasses as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
}

// Crear archivo de estudiantes si no existe
if (!file_exists($studentsFile)) {
    $defaultStudents = [
        ['id', 'dni', 'first_name', 'last_name', 'grade', 'section', 'birth_date', 'parent_name', 'parent_phone', 'created_at']
    ];
    
    $file = fopen($studentsFile, 'w');
    foreach ($defaultStudents as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
}

// Crear archivo de asistencia si no existe
if (!file_exists($attendanceFile)) {
    $defaultAttendance = [
        ['id', 'student_id', 'date', 'status', 'time', 'observations', 'registered_by', 'created_at']
    ];
    
    $file = fopen($attendanceFile, 'w');
    foreach ($defaultAttendance as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $userType = trim($_POST['user_type']);
    
    if (empty($username) || empty($password) || empty($userType)) {
        header('Location: ../index.php?error=Todos los campos son obligatorios');
        exit();
    }
    
    // Leer usuarios
    $users = readCSV($usersFile);
    
    // Verificar credenciales
    $userFound = false;
    foreach ($users as $user) {
        if ($user['username'] === $username && 
            $user['user_type'] === $userType && 
            password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            
            $userFound = true;
            break;
        }
    }
    
    if ($userFound) {
        if ($userType === 'admin') {
            header('Location: ../admin/dashboard.php');
        } else {
            header('Location: ../registrador/dashboard.php');
        }
        exit();
    } else {
        header('Location: ../index.php?error=Credenciales incorrectas');
        exit();
    }
} else {
    header('Location: ../index.php');
    exit();
}
?>

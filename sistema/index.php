<?php
session_start();

// Verificar si ya está logueado
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: registrador/dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Asistencia - I.E.E Joaquín Capelo</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="assets/css/sistema.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="/placeholder.svg?height=80&width=80" alt="Logo" class="login-logo">
                <h1>Sistema de Asistencia</h1>
                <p>I.E.E Joaquín Capelo</p>
            </div>
            
            <form class="login-form" action="auth/login.php" method="POST">
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" required>
                        <button type="button" class="toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="user_type">Tipo de Usuario</label>
                    <div class="input-group">
                        <i class="fas fa-user-tag"></i>
                        <select id="user_type" name="user_type" required>
                            <option value="">Seleccionar...</option>
                            <option value="admin">Administrador</option>
                            <option value="registrador">Registrador</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar Sesión
                </button>
            </form>
            
            <div class="login-footer">
                <p>¿Problemas para acceder? <a href="mailto:soporte@joaquincapelo.edu.pe">Contactar Soporte</a></p>
                <a href="../index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Volver al sitio web
                </a>
            </div>
        </div>
        
        <div class="login-info">
            <h2>Bienvenido al Sistema de Asistencia</h2>
            <div class="info-features">
                <div class="feature">
                    <i class="fas fa-clock"></i>
                    <h3>Registro en Tiempo Real</h3>
                    <p>Registra la asistencia de manera rápida y eficiente</p>
                </div>
                <div class="feature">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Reportes Detallados</h3>
                    <p>Genera reportes completos de asistencia</p>
                </div>
                <div class="feature">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>Acceso Móvil</h3>
                    <p>Compatible con dispositivos móviles</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/login.js"></script>
</body>
</html>

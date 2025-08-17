<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I.E.E Joaquín Capelo - Institución Educativa Emblemática</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <img src="/placeholder.svg?height=50&width=50" alt="Logo I.E.E Joaquín Capelo" class="logo">
                    <span class="nav-title">I.E.E Joaquín Capelo</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#nosotros">Nosotros</a></li>
                    <li><a href="#servicios">Servicios</a></li>
                    <li><a href="#noticias">Noticias</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                    <li><a href="sistema/" class="btn-sistema">Sistema Web</a></li>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Institución Educativa Emblemática<br><span class="highlight">Joaquín Capelo</span></h1>
                <p>Formando ciudadanos responsables, democráticos y con conciencia ambiental desde 1961</p>
                <div class="hero-buttons">
                    <a href="#nosotros" class="btn btn-primary">Conoce Más</a>
                    <a href="sistema/" class="btn btn-secondary">
                        <i class="fas fa-desktop"></i> Sistema de Asistencia
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <img src="/placeholder.svg?height=400&width=600" alt="Fachada del Colegio">
            </div>
        </div>
    </section>

    <!-- Información General -->
    <section id="nosotros" class="about">
        <div class="container">
            <h2 class="section-title">Nuestra Institución</h2>
            <div class="about-grid">
                <div class="about-card">
                    <div class="card-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <h3>Información General</h3>
                    <div class="accordion">
                        <div class="accordion-item">
                            <button class="accordion-header">
                                <span>Datos Institucionales</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="accordion-content">
                                <p><strong>RUC:</strong> 20603199023</p>
                                <p><strong>Ubicación:</strong> Calle Cauchos s/n, La Merced, Chanchamayo, Junín</p>
                                <p><strong>Director:</strong> Parisaca Puma Jorge</p>
                                <p><strong>Estudiantes:</strong> Más de 1,200</p>
                                <p><strong>Docentes:</strong> 72 profesores</p>
                                <p><strong>Salones:</strong> 40 aulas (Nivel Secundario)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="about-card">
                    <div class="card-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Misión y Visión</h3>
                    <div class="accordion">
                        <div class="accordion-item">
                            <button class="accordion-header">
                                <span>Misión</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="accordion-content">
                                <p>Brindar una formación integral a los estudiantes, enfocada al logro de los aprendizajes en base a las orientaciones del CNEB, promoviendo y fortaleciendo la práctica de valores, principios y ética, en espacios seguros e inclusivos de sana convivencia.</p>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-header">
                                <span>Visión</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="accordion-content">
                                <p>Para el año 2027, ser reconocidos y valorados como una I.E.E que brinda un Servicio Educativo de Calidad, con énfasis en una educación humanista, tecnológica, disciplinada, inclusiva, intercultural, emprendedora y ética.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="about-card">
                    <div class="card-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Historia</h3>
                    <div class="accordion">
                        <div class="accordion-item">
                            <button class="accordion-header">
                                <span>Reseña Histórica</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="accordion-content">
                                <p>Creada en 1961 mediante la Ley N.º 13532, la I.E.E Joaquín Capelo ha sido un pilar fundamental en la educación de La Merced, Chanchamayo. Desde sus inicios, ha buscado formar ciudadanos responsables, democráticos y con conciencia ambiental.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios -->
    <section id="servicios" class="services">
        <div class="container">
            <h2 class="section-title">Nuestros Servicios</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Educación Secundaria</h3>
                    <p>Formación integral con enfoque en competencias y valores para estudiantes de 1° a 5° de secundaria.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Actividades Extracurriculares</h3>
                    <p>Deportes, talleres, clubes y actividades que complementan la formación académica.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3>Proyectos de Innovación</h3>
                    <p>Participación en concursos nacionales y proyectos educativos innovadores.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Conciencia Ambiental</h3>
                    <p>Programas de educación ambiental y proyectos sostenibles como acuaponía.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Noticias y Logros -->
    <section id="noticias" class="news">
        <div class="container">
            <h2 class="section-title">Noticias y Logros</h2>
            <div class="news-carousel">
                <div class="news-item active">
                    <div class="news-content">
                        <h3>Segundo Lugar Nacional - Crea y Emprende 2023</h3>
                        <p>Nuestros estudiantes obtuvieron el segundo lugar a nivel nacional con el proyecto de producción de tilapia y verduras mediante sistema acuapónico híbrido.</p>
                        <span class="news-date">2023</span>
                    </div>
                </div>
                <div class="news-item">
                    <div class="news-content">
                        <h3>Proyecto FONDEP 2023</h3>
                        <p>Competencias emocionales en los procesos pedagógicos del reforzamiento escolar para el logro de los aprendizajes.</p>
                        <span class="news-date">2023</span>
                    </div>
                </div>
                <div class="news-item">
                    <div class="news-content">
                        <h3>Modernización Educativa</h3>
                        <p>Implementación de la Jornada Escolar Completa y equipamiento entregado por el PRONIED.</p>
                        <span class="news-date">2024</span>
                    </div>
                </div>
            </div>
            <div class="carousel-controls">
                <button class="carousel-btn prev"><i class="fas fa-chevron-left"></i></button>
                <button class="carousel-btn next"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Información del Día -->
    <section class="daily-info">
        <div class="container">
            <h2 class="section-title">Información del Día</h2>
            <div class="daily-grid">
                <div class="daily-card">
                    <h3><i class="fas fa-clock"></i> Horarios</h3>
                    <p><strong>Clases:</strong> 7:30 AM - 2:30 PM</p>
                    <p><strong>Recreo:</strong> 10:00 AM - 10:20 AM</p>
                    <p><strong>Almuerzo:</strong> 12:30 PM - 1:10 PM</p>
                </div>
                <div class="daily-card">
                    <h3><i class="fas fa-quote-left"></i> Frase del Día</h3>
                    <p>"La educación es el arma más poderosa que puedes usar para cambiar el mundo." - Nelson Mandela</p>
                </div>
                <div class="daily-card">
                    <h3><i class="fas fa-calendar"></i> Efemérides</h3>
                    <p id="efemerides">Cargando información del día...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="contact">
        <div class="container">
            <h2 class="section-title">Contacto</h2>
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>Dirección</h3>
                            <p>Calle Cauchos s/n, La Merced<br>Chanchamayo, Junín</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h3>Teléfono</h3>
                            <p>Secretaría: (064) 531-XXX</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h3>Email</h3>
                            <p>info@joaquincapelo.edu.pe</p>
                        </div>
                    </div>
                </div>
                <div class="contact-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3901.234567890123!2d-75.123456!3d-11.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sLa%20Merced%2C%20Chanchamayo!5e0!3m2!1ses!2spe!4v1234567890123" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>I.E.E Joaquín Capelo</h3>
                    <p>Formando el futuro de nuestros estudiantes con excelencia educativa desde 1961.</p>
                </div>
                <div class="footer-section">
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="#nosotros">Nosotros</a></li>
                        <li><a href="sistema/">Sistema Web</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Síguenos</h3>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 I.E.E Joaquín Capelo. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>

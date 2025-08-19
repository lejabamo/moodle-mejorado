<?php
/**
 * Moodle - Página Principal
 * Arquitectura mejorada de información y presentación
 * 
 * @package    moodle
 * @category   core
 * @author     Tu Nombre
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Configuración de seguridad
define('MOODLE_INTERNAL', true);
define('AJAX_SCRIPT', false);

// Incluir archivos de configuración
require_once('config.php');
require_once('lib/moodlelib.php');
require_once('lib/weblib.php');
require_once('lib/outputlib.php');

// Inicializar Moodle
$PAGE = new moodle_page();
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('frontpage');
$PAGE->set_title(get_string('home'));

// Configurar la página
$PAGE->set_heading(get_string('home'));
$PAGE->set_url(new moodle_url('/index.php'));

// Incluir el header
echo $OUTPUT->header();

// Contenido principal con arquitectura mejorada
?>

<div class="moodle-frontpage">
    <!-- Header principal con navegación mejorada -->
    <header class="moodle-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="moodle-title"><?php echo get_string('home'); ?></h1>
                    <p class="moodle-subtitle">Plataforma de aprendizaje en línea</p>
                </div>
                <div class="col-md-6 text-end">
                    <?php if (isloggedin()): ?>
                        <div class="user-info">
                            <span class="welcome-text">Bienvenido, <?php echo fullname($USER); ?></span>
                            <a href="<?php echo $CFG->wwwroot; ?>/login/logout.php" class="btn btn-outline-primary">Cerrar Sesión</a>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="<?php echo $CFG->wwwroot; ?>/login/index.php" class="btn btn-primary">Iniciar Sesión</a>
                            <a href="<?php echo $CFG->wwwroot; ?>/login/signup.php" class="btn btn-outline-primary">Registrarse</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Navegación principal -->
    <nav class="moodle-navigation">
        <div class="container">
            <ul class="nav nav-pills justify-content-center">
                <li class="nav-item">
                    <a class="nav-link active" href="<?php echo $CFG->wwwroot; ?>/index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $CFG->wwwroot; ?>/course/index.php">Cursos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $CFG->wwwroot; ?>/user/index.php">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $CFG->wwwroot; ?>/admin/">Administración</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="moodle-main">
        <div class="container">
            <div class="row">
                <!-- Columna principal -->
                <div class="col-lg-8">
                    <!-- Sección de cursos destacados -->
                    <section class="featured-courses">
                        <h2>Cursos Destacados</h2>
                        <div class="row">
                            <?php
                            // Aquí puedes agregar la lógica para mostrar cursos destacados
                            $featured_courses = array(
                                array('name' => 'Introducción a la Programación', 'description' => 'Aprende los fundamentos de la programación'),
                                array('name' => 'Matemáticas Avanzadas', 'description' => 'Curso de matemáticas para nivel universitario'),
                                array('name' => 'Historia del Arte', 'description' => 'Explora las diferentes épocas del arte')
                            );
                            
                            foreach ($featured_courses as $course): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card course-card">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $course['name']; ?></h5>
                                            <p class="card-text"><?php echo $course['description']; ?></p>
                                            <a href="#" class="btn btn-primary">Ver Curso</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <!-- Sección de noticias -->
                    <section class="news-section">
                        <h2>Últimas Noticias</h2>
                        <div class="news-item">
                            <h4>Nueva funcionalidad disponible</h4>
                            <p>Hemos agregado nuevas herramientas para mejorar tu experiencia de aprendizaje.</p>
                            <small class="text-muted">Publicado el 15 de Diciembre, 2024</small>
                        </div>
                    </section>
                </div>

                <!-- Barra lateral -->
                <div class="col-lg-4">
                    <!-- Widget de estadísticas -->
                    <aside class="stats-widget">
                        <h3>Estadísticas</h3>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <span class="stat-number">150</span>
                                <span class="stat-label">Cursos</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">1,250</span>
                                <span class="stat-label">Estudiantes</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">45</span>
                                <span class="stat-label">Profesores</span>
                            </div>
                        </div>
                    </aside>

                    <!-- Widget de acceso rápido -->
                    <aside class="quick-access">
                        <h3>Acceso Rápido</h3>
                        <ul class="quick-links">
                            <li><a href="<?php echo $CFG->wwwroot; ?>/calendar/view.php">Calendario</a></li>
                            <li><a href="<?php echo $CFG->wwwroot; ?>/message/index.php">Mensajes</a></li>
                            <li><a href="<?php echo $CFG->wwwroot; ?>/grade/report/overview/index.php">Calificaciones</a></li>
                            <li><a href="<?php echo $CFG->wwwroot; ?>/files.php">Archivos</a></li>
                        </ul>
                    </aside>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="moodle-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 Tu Moodle. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="<?php echo $CFG->wwwroot; ?>/help.php">Ayuda</a> |
                    <a href="<?php echo $CFG->wwwroot; ?>/contact.php">Contacto</a> |
                    <a href="<?php echo $CFG->wwwroot; ?>/privacy.php">Privacidad</a>
                </div>
            </div>
        </div>
    </footer>
</div>

<!-- Estilos CSS personalizados -->
<style>
.moodle-frontpage {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
}

.moodle-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem 0;
    margin-bottom: 2rem;
}

.moodle-title {
    font-size: 2.5rem;
    font-weight: 300;
    margin-bottom: 0.5rem;
}

.moodle-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
}

.moodle-navigation {
    background: #f8f9fa;
    padding: 1rem 0;
    margin-bottom: 2rem;
    border-bottom: 1px solid #dee2e6;
}

.moodle-navigation .nav-link {
    color: #495057;
    margin: 0 0.5rem;
    border-radius: 20px;
}

.moodle-navigation .nav-link.active {
    background-color: #007bff;
    color: white;
}

.moodle-main {
    padding: 2rem 0;
}

.featured-courses, .news-section {
    margin-bottom: 3rem;
}

.course-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.course-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.stats-widget, .quick-access {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 2rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    text-align: center;
}

.stat-item {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: #007bff;
}

.stat-label {
    font-size: 0.9rem;
    color: #6c757d;
}

.quick-links {
    list-style: none;
    padding: 0;
}

.quick-links li {
    margin-bottom: 0.5rem;
}

.quick-links a {
    color: #007bff;
    text-decoration: none;
}

.quick-links a:hover {
    text-decoration: underline;
}

.moodle-footer {
    background: #343a40;
    color: white;
    padding: 2rem 0;
    margin-top: 3rem;
}

.moodle-footer a {
    color: #adb5bd;
    text-decoration: none;
}

.moodle-footer a:hover {
    color: white;
}

.news-item {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 1rem;
}

.btn {
    border-radius: 20px;
    padding: 0.5rem 1.5rem;
}

@media (max-width: 768px) {
    .moodle-title {
        font-size: 2rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
// Incluir el footer
echo $OUTPUT->footer();
?>

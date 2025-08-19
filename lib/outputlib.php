<?php
/**
 * Librería de salida de Moodle
 */

// Clase para manejar la salida de la página
class moodle_page {
    private $context;
    private $pagelayout;
    private $title;
    private $heading;
    private $url;
    
    public function set_context($context) {
        $this->context = $context;
    }
    
    public function set_pagelayout($layout) {
        $this->pagelayout = $layout;
    }
    
    public function set_title($title) {
        $this->title = $title;
    }
    
    public function set_heading($heading) {
        $this->heading = $heading;
    }
    
    public function set_url($url) {
        $this->url = $url;
    }
}

// Clase para manejar la salida
class moodle_output {
    public function header() {
        return '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moodle - Plataforma de Aprendizaje</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>';
    }
    
    public function footer() {
        return '
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';
    }
}

// Variable global para la salida
$OUTPUT = new moodle_output();

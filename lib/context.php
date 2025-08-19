<?php
/**
 * Manejo de contextos en Moodle
 */

// Clase para manejar contextos
class context {
    public static function instance($contextid) {
        return new context_system();
    }
}

// Clase para contexto del sistema
class context_system extends context {
    public function __construct() {
        // Constructor del contexto del sistema
    }
}

<?php
/**
 * Librería web de Moodle
 */

// Función para crear URLs de Moodle
function moodle_url($url) {
    return new stdClass();
}

// Función para obtener la configuración global
function get_config($component, $name = null) {
    global $CFG;
    if ($name === null) {
        return $CFG;
    }
    return isset($CFG->$name) ? $CFG->$name : null;
}

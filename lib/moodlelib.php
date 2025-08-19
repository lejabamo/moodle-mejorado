<?php
/**
 * Librería principal de Moodle
 */

// Función para obtener el nombre completo del usuario
function fullname($user) {
    if (isset($user->firstname) && isset($user->lastname)) {
        return $user->firstname . ' ' . $user->lastname;
    }
    return 'Usuario';
}

// Función para verificar si el usuario está logueado
function isloggedin() {
    global $USER;
    return isset($USER) && $USER->id > 0;
}

// Función para obtener strings de idioma
function get_string($identifier, $component = 'core') {
    $strings = array(
        'home' => 'Inicio',
        'courses' => 'Cursos',
        'users' => 'Usuarios',
        'administration' => 'Administración'
    );
    
    return isset($strings[$identifier]) ? $strings[$identifier] : $identifier;
}

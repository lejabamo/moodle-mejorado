<?php
/**
 * Configuración básica de Moodle
 */

// Configuración de la base de datos
$CFG->dbtype    = 'mysqli';
$CFG->dblibrary = 'native';
$CFG->dbhost    = 'localhost';
$CFG->dbname    = 'moodle';
$CFG->dbuser    = 'root';
$CFG->dbpass    = '';
$CFG->prefix    = 'mdl_';

// Configuración del sitio
$CFG->wwwroot   = 'http://localhost/moodle';
$CFG->dataroot  = '/path/to/moodledata';
$CFG->admin     = 'admin';

// Configuración de seguridad
$CFG->directorypermissions = 02777;

// Configuración de idioma
$CFG->lang = 'es';

// Configuración de tema
$CFG->theme = 'boost';

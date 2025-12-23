<?php
/*
Plugin Name: SERIN Custom Post Types
Plugin URI: https://sites.google.com/view/serin-web
Description: Define los tipos de contenido personalizados y funcionalidades asociadas al tema SERIN.
Version: 1.0
Author: Saims
License: GPL2
*/


if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
   1. TARJETAS INFORMATIVAS
   ========================================================= */
require_once plugin_dir_path(__FILE__) . 'includes/cpt-destacado.php';

/* =========================================================
   2. SLIDES
   ========================================================= */
require_once plugin_dir_path(__FILE__) . 'includes/cpt-portafolio.php';

/* =========================================================
   3. DESTACADOS
   ========================================================= */
require_once plugin_dir_path(__FILE__) . 'includes/cpt-slide.php';





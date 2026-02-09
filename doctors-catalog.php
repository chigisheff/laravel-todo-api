<?php
/*
Plugin Name: Doctors Catalog
Description: Кастомный каталог докторов (CPT, таксы, мета, шаблоны, фильтры)
Version: 1.0
Author: Andrey Chigisheff
*/

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'DOCTORS_PATH', plugin_dir_path( __FILE__ ) );

// Регистрация CPT + таксономий
require_once DOCTORS_PATH . 'includes/cpt-tax.php';

// Метабоксы
require_once DOCTORS_PATH . 'includes/meta-boxes.php';

// Фильтры/сортировка
require_once DOCTORS_PATH . 'includes/query-mods.php';

// Шаблоны из плагина (если тема не переопределяет)
add_filter( 'template_include', function( $template ) {
    if ( is_post_type_archive( 'doctors' ) ) {
        $new = DOCTORS_PATH . 'templates/archive-doctors.php';
        if ( file_exists( $new ) ) return $new;
    }
    if ( is_singular( 'doctors' ) ) {
        $new = DOCTORS_PATH . 'templates/single-doctors.php';
        if ( file_exists( $new ) ) return $new;
    }
    return $template;
} );


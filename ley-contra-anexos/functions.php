<?php
/**
 * Funciones del tema Ley Contra Anexos.
 *
 * @package LeyContraAnexos
 */

if (! defined('ABSPATH')) {
    exit;
}

function lca_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

    register_nav_menus(
        array(
            'primary' => __('Menú principal', 'ley-contra-anexos'),
        )
    );
}
add_action('after_setup_theme', 'lca_setup');

function lca_enqueue_assets(): void
{
    wp_enqueue_style('lca-main', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    wp_enqueue_style('lca-screen', get_template_directory_uri() . '/assets/css/screen.css', array('lca-main'), wp_get_theme()->get('Version'));
    wp_enqueue_script('lca-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'lca_enqueue_assets');

<?php
/**
 * Clase principal del plugin.
 */

if (! defined('ABSPATH')) {
    exit;
}

class Antnb_Iniciativa_Core
{
    public function register(): void
    {
        add_action('init', array($this, 'register_issue_post_type'));
        add_shortcode('antnb_llamado_accion', array($this, 'render_call_to_action'));
    }

    public function register_issue_post_type(): void
    {
        register_post_type(
            'antnb_accion',
            array(
                'labels' => array(
                    'name' => __('Acciones', 'antnb-iniciativa-core'),
                    'singular_name' => __('Acción', 'antnb-iniciativa-core'),
                ),
                'public' => true,
                'has_archive' => true,
                'menu_icon' => 'dashicons-megaphone',
                'supports' => array('title', 'editor', 'excerpt', 'thumbnail'),
                'show_in_rest' => true,
            )
        );
    }

    public function render_call_to_action(array $atts = array()): string
    {
        $atts = shortcode_atts(
            array(
                'titulo' => __('Súmate a la iniciativa', 'antnb-iniciativa-core'),
                'enlace' => home_url('/contacto/'),
                'texto' => __('Participa, comparte testimonios y ayuda a impulsar una ley con enfoque de derechos humanos.', 'antnb-iniciativa-core'),
                'boton' => __('Participar', 'antnb-iniciativa-core'),
            ),
            $atts,
            'antnb_llamado_accion'
        );

        return sprintf(
            '<section class="antnb-cta"><h2>%1$s</h2><p>%2$s</p><a class="antnb-cta__button" href="%3$s">%4$s</a></section>',
            esc_html($atts['titulo']),
            esc_html($atts['texto']),
            esc_url($atts['enlace']),
            esc_html($atts['boton'])
        );
    }
}

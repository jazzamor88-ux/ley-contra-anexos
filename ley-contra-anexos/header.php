<?php
/** Header del tema. */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <a class="skip-link" href="#contenido"><?php esc_html_e('Saltar al contenido', 'ley-contra-anexos'); ?></a>
    <div class="site-branding">
        <p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a></p>
        <p class="site-description"><?php bloginfo('description'); ?></p>
    </div>
    <nav class="primary-nav" aria-label="<?php esc_attr_e('Navegación principal', 'ley-contra-anexos'); ?>">
        <?php wp_nav_menu(array('theme_location' => 'primary', 'fallback_cb' => false)); ?>
    </nav>
</header>

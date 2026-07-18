<?php
/**
 * Plugin Name: ANTNB Iniciativa Core
 * Description: Funcionalidades base para publicar llamados a la acción de la iniciativa Ley Contra Anexos.
 * Version: 1.0.0
 * Author: Jazzamor88 UX
 * License: MIT
 * Text Domain: antnb-iniciativa-core
 */

if (! defined('ABSPATH')) {
    exit;
}

define('ANTNB_INICIATIVA_CORE_VERSION', '1.0.0');
define('ANTNB_INICIATIVA_CORE_PATH', plugin_dir_path(__FILE__));

require_once ANTNB_INICIATIVA_CORE_PATH . 'includes/class-antnb-iniciativa-core.php';

function antnb_iniciativa_core(): Antnb_Iniciativa_Core
{
    static $plugin = null;

    if (null === $plugin) {
        $plugin = new Antnb_Iniciativa_Core();
    }

    return $plugin;
}

antnb_iniciativa_core()->register();

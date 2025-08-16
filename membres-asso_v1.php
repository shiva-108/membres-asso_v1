<?php
/*
Plugin Name: Membres Association
Plugin URI: https://github.com/shiva-108/membres-asso_v1
Description: Gestion des membres d'une association.
Version: 1.0
Author: Shiva-108
License: GPL2
Text Domain: membres-asso
*/

if (!defined('ABSPATH')) exit;

define('MEMBRES_ASSO_VERSION', '1.0');
define('MEMBRES_ASSO_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MEMBRES_ASSO_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once MEMBRES_ASSO_PLUGIN_DIR . 'includes/class-membres-asso-cpt.php';
require_once MEMBRES_ASSO_PLUGIN_DIR . 'includes/class-membres-asso-db.php';
require_once MEMBRES_ASSO_PLUGIN_DIR . 'includes/class-membres-asso-roles.php';
require_once MEMBRES_ASSO_PLUGIN_DIR . 'includes/class-membres-asso-utils.php';
require_once MEMBRES_ASSO_PLUGIN_DIR . 'admin/class-membres-asso-admin.php';

function membres_asso_init() {
    new Membres_Asso_CPT();
    new Membres_Asso_DB();
    new Membres_Asso_Roles();
    new Membres_Asso_Utils();
    if (is_admin()) {
        new Membres_Asso_Admin();
    }
}
add_action('plugins_loaded', 'membres_asso_init');

register_activation_hook(__FILE__, ['Membres_Asso_DB', 'activate']);
register_deactivation_hook(__FILE__, ['Membres_Asso_DB', 'deactivate']);
register_uninstall_hook(__FILE__, ['Membres_Asso_DB', 'uninstall']);

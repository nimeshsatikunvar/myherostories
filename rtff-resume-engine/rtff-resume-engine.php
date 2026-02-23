<?php
/**
 * Plugin Name: RTFF Resume Engine
 * Description: Resume parsing and scoring engine for WordPress.
 * Version: 1.0.0
 * Author: RTFF
 * Text Domain: rtff-resume-engine
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Define constants
define('RTFF_RESUME_ENGINE_VERSION', '1.0.0');
define('RTFF_RESUME_ENGINE_PATH', plugin_dir_path(__FILE__));
define('RTFF_RESUME_ENGINE_URL', plugin_dir_url(__FILE__));

// Autoload composer dependencies
require_once RTFF_RESUME_ENGINE_PATH . 'vendor/autoload.php';

// Include core classes
require_once RTFF_RESUME_ENGINE_PATH . 'includes/ResumeParser.php';
require_once RTFF_RESUME_ENGINE_PATH . 'includes/admin/Admin.php';
require_once RTFF_RESUME_ENGINE_PATH . 'includes/API/ResumeEndpoint.php';
require_once RTFF_RESUME_ENGINE_PATH . 'includes/Frontend/Shortcode.php';
require_once RTFF_RESUME_ENGINE_PATH . 'includes/Frontend/Elementor/ElementorIntegration.php';

// Initialize the plugin
function rtff_resume_engine_init() {
    new \RTFF\ResumeEngine\Admin\Admin();
    new \RTFF\ResumeEngine\API\ResumeEndpoint();
    new \RTFF\ResumeEngine\Frontend\Shortcode();

    // Check if Elementor is active
    if (did_action('elementor/loaded')) {
        new \RTFF\ResumeEngine\Frontend\Elementor\ElementorIntegration();
    }
}
add_action('plugins_loaded', 'rtff_resume_engine_init');

// Activation hook for database creation
register_activation_hook(__FILE__, ['RTFF\ResumeEngine\Admin\Admin', 'activate']);

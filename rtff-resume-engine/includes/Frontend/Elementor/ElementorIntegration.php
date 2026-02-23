<?php

namespace RTFF\ResumeEngine\Frontend\Elementor;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class ElementorIntegration {

    public function __construct() {
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
    }

    public function register_widgets($widgets_manager) {
        require_once(__DIR__ . '/ResumeWidget.php');
        $widgets_manager->register(new \RTFF\ResumeEngine\Frontend\Elementor\ResumeWidget());

        // Ensure scripts are enqueued when Elementor is active and the widget might be used
        add_action('elementor/frontend/after_enqueue_scripts', [$this, 'enqueue_scripts']);
    }

    public function enqueue_scripts() {
        // Scripts are registered by Shortcode::enqueue_scripts on wp_enqueue_scripts.
        // However, Elementor's edit mode might need them enqueued explicitly or re-registered.
        // And Elementor frontend might load assets differently.

        // Since Shortcode class is always instantiated in the main file, wp_enqueue_scripts hook always runs.
        // That hook registers the scripts.
        // The Widget class uses get_script_depends() to tell Elementor to enqueue 'rtff-script'.
        // So this should work automatically.
        // The only edge case is if the user is in the Elementor Editor, we want to make sure the script is available there too.

        if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
            wp_enqueue_script('rtff-script');
            wp_enqueue_style('rtff-style');
        }
    }
}

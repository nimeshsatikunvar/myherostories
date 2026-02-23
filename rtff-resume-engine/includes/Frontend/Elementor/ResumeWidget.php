<?php

namespace RTFF\ResumeEngine\Frontend\Elementor;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class ResumeWidget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'rtff_resume_checker';
    }

    public function get_title() {
        return esc_html__('RTFF Resume Checker', 'rtff-resume-engine');
    }

    public function get_icon() {
        return 'eicon-document-file';
    }

    public function get_categories() {
        return ['general'];
    }

    public function get_script_depends() {
        return ['rtff-script'];
    }

    public function get_style_depends() {
        return ['rtff-style'];
    }

    protected function render() {
        // Render the view template
        include RTFF_RESUME_ENGINE_PATH . 'templates/resume-upload.php';
    }
}

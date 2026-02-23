<?php

namespace RTFF\ResumeEngine\Frontend;

use RTFF\ResumeEngine\ResumeParser;

class Shortcode {

    public function __construct() {
        add_shortcode('rtff_checker', [$this, 'render_shortcode']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_ajax_rtff_process_resume', [$this, 'process_resume_ajax']);
        add_action('wp_ajax_nopriv_rtff_process_resume', [$this, 'process_resume_ajax']);
    }

    public function enqueue_scripts() {
        wp_register_style('rtff-style', RTFF_RESUME_ENGINE_URL . 'assets/css/rtff-style.css', [], RTFF_RESUME_ENGINE_VERSION);
        wp_register_script('rtff-script', RTFF_RESUME_ENGINE_URL . 'assets/js/rtff-script.js', [], RTFF_RESUME_ENGINE_VERSION, true);

        wp_localize_script('rtff-script', 'rtff_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('rtff_resume_nonce')
        ]);
    }

    public function render_shortcode($atts) {
        wp_enqueue_style('rtff-style');
        wp_enqueue_script('rtff-script');

        ob_start();
        include RTFF_RESUME_ENGINE_PATH . 'templates/resume-upload.php';
        return ob_get_clean();
    }

    public function process_resume_ajax() {
        check_ajax_referer('rtff_resume_nonce', 'security');

        if (empty($_FILES['resume_file'])) {
            wp_send_json_error(['message' => 'No file uploaded.']);
        }

        $file = $_FILES['resume_file'];

        // Validate file type
        if ($file['type'] !== 'application/pdf') {
            wp_send_json_error(['message' => 'Only PDF files are allowed.']);
        }

        // Upload using wp_handle_upload to be safe
        if (!function_exists('wp_handle_upload')) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
        }

        $upload_overrides = ['test_form' => false];
        $movefile = wp_handle_upload($file, $upload_overrides);

        if ($movefile && !isset($movefile['error'])) {
            $filepath = $movefile['file'];

            // Parse
            $parser = new ResumeParser();
            $result = $parser->parse($filepath);

            // Delete temp file
            unlink($filepath);

            if (isset($result['error'])) {
                wp_send_json_error(['message' => $result['error']]);
            }

            // Log
            $this->log_scan($result);

            wp_send_json_success($result);
        } else {
            wp_send_json_error(['message' => $movefile['error']]);
        }
    }

    private function log_scan($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'rtff_ats_logs';

        $wpdb->insert(
            $table_name,
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'linkedin_url' => $data['linkedin'],
                'score' => $data['score'],
                'created_at' => current_time('mysql')
            ],
            [
                '%s', '%s', '%s', '%s', '%d', '%s'
            ]
        );
    }
}

<?php

namespace RTFF\ResumeEngine\API;

use RTFF\ResumeEngine\ResumeParser;

class ResumeEndpoint {

    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public function register_routes() {
        register_rest_route('rtff/v1', '/process', [
            'methods' => 'POST',
            'callback' => [$this, 'process_resume'],
            'permission_callback' => [$this, 'check_permission'],
        ]);
    }

    public function check_permission($request) {
        // Check if API is enabled
        $api_enabled = get_option('rtff_api_enabled');
        if (!$api_enabled) {
            return new \WP_Error('rest_forbidden', 'API is disabled.', ['status' => 403]);
        }

        // Check API Key
        $api_key = get_option('rtff_api_key');
        if (!empty($api_key)) {
            $header_key = $request->get_header('X-RTFF-API-Key');
            if ($header_key !== $api_key) {
                return new \WP_Error('rest_forbidden', 'Invalid API Key.', ['status' => 403]);
            }
        }

        return true;
    }

    public function process_resume($request) {
        $files = $request->get_file_params();

        if (empty($files['resume_file'])) {
            return new \WP_Error('no_file', 'No resume file provided.', ['status' => 400]);
        }

        $file = $files['resume_file'];

        // Validate file type (basic check)
        if ($file['type'] !== 'application/pdf') {
            return new \WP_Error('invalid_file_type', 'Only PDF files are allowed.', ['status' => 400]);
        }

        // Upload file temporarily using wp_upload_bits
        $upload = wp_upload_bits($file['name'], null, file_get_contents($file['tmp_name']));

        if (!empty($upload['error'])) {
            return new \WP_Error('upload_failed', $upload['error'], ['status' => 500]);
        }

        $filepath = $upload['file'];

        // Parse the resume
        $parser = new ResumeParser();
        $result = $parser->parse($filepath);

        // Delete the temp file
        if (file_exists($filepath)) {
            unlink($filepath);
        }

        if (isset($result['error'])) {
            return new \WP_Error('parsing_failed', $result['error'], ['status' => 500]);
        }

        // Log to database
        $this->log_scan($result);

        // Return the result
        return rest_ensure_response([
            'success' => true,
            'data' => [
                'name' => $result['name'],
                'email' => $result['email'],
                'phone' => $result['phone'],
                'linkedin' => $result['linkedin'],
                'score' => $result['score'],
                'skills' => $result['sections']['skills'],
                'experience' => $result['sections']['experience'],
                'education' => $result['sections']['education'],
                'score_details' => $result['score_details']
            ]
        ]);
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

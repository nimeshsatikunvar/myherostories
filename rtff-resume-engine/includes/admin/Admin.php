<?php

namespace RTFF\ResumeEngine\Admin;

class Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'register_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
    }

    public static function activate() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'rtff_ats_logs';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(255) DEFAULT '' NOT NULL,
            email varchar(100) DEFAULT '' NOT NULL,
            phone varchar(50) DEFAULT '' NOT NULL,
            linkedin_url varchar(255) DEFAULT '' NOT NULL,
            score int(3) DEFAULT 0 NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    public function register_admin_menu() {
        add_menu_page(
            'RTFF Resume Engine',
            'RTFF Resume',
            'manage_options',
            'rtff-resume-engine',
            [$this, 'render_dashboard_page'],
            'dashicons-media-document',
            6
        );

        add_submenu_page(
            'rtff-resume-engine',
            'Settings',
            'Settings',
            'manage_options',
            'rtff-resume-settings',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings() {
        register_setting('rtff_resume_options', 'rtff_api_enabled');
        register_setting('rtff_resume_options', 'rtff_api_key');
        register_setting('rtff_resume_options', 'rtff_adsense_code');
    }

    public function enqueue_admin_scripts($hook) {
        if ($hook !== 'toplevel_page_rtff-resume-engine') {
            return;
        }

        wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', [], null, true);
    }

    public function render_dashboard_page() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'rtff_ats_logs';

        // Stats
        $total_scans = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        $avg_score = $wpdb->get_var("SELECT AVG(score) FROM $table_name");
        $avg_score = round($avg_score, 1);

        // Daily Scans for Chart
        $daily_scans = $wpdb->get_results("
            SELECT DATE(created_at) as date, COUNT(*) as count
            FROM $table_name
            GROUP BY DATE(created_at)
            ORDER BY date ASC
            LIMIT 30
        ");

        $chart_labels = [];
        $chart_data = [];
        foreach ($daily_scans as $scan) {
            $chart_labels[] = $scan->date;
            $chart_data[] = $scan->count;
        }

        // Logs
        $logs = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 50");

        ?>
        <div class="wrap">
            <h1>RTFF Resume Engine Dashboard</h1>

            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; flex: 1;">
                    <h2>Total Scans</h2>
                    <p style="font-size: 2em; margin: 0;"><?php echo esc_html($total_scans); ?></p>
                </div>
                <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; flex: 1;">
                    <h2>Average Score</h2>
                    <p style="font-size: 2em; margin: 0;"><?php echo esc_html($avg_score); ?></p>
                </div>
            </div>

            <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; margin-bottom: 20px;">
                <h2>Daily Scans (Last 30 Days)</h2>
                <canvas id="rtffDailyScansChart" style="max-height: 300px;"></canvas>
            </div>

            <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px;">
                <h2>Recent Scans</h2>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>LinkedIn</th>
                            <th>Score</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($logs): ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?php echo esc_html($log->id); ?></td>
                                    <td><?php echo esc_html($log->name); ?></td>
                                    <td><?php echo esc_html($log->email); ?></td>
                                    <td><?php echo esc_html($log->phone); ?></td>
                                    <td><a href="<?php echo esc_url($log->linkedin_url); ?>" target="_blank"><?php echo esc_html($log->linkedin_url); ?></a></td>
                                    <td><?php echo esc_html($log->score); ?></td>
                                    <td><?php echo esc_html($log->created_at); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7">No scans found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var ctx = document.getElementById('rtffDailyScansChart').getContext('2d');
                var chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($chart_labels); ?>,
                        datasets: [{
                            label: 'Scans',
                            data: <?php echo json_encode($chart_data); ?>,
                            borderColor: '#2271b1',
                            backgroundColor: 'rgba(34, 113, 177, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 }
                            }
                        }
                    }
                });
            });
        </script>
        <?php
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>RTFF Resume Engine Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('rtff_resume_options');
                do_settings_sections('rtff_resume_options');
                ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Enable API</th>
                        <td>
                            <input type="checkbox" name="rtff_api_enabled" value="1" <?php checked(1, get_option('rtff_api_enabled'), true); ?> />
                            <p class="description">Allow external applications to access the parsing API.</p>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">API Key</th>
                        <td>
                            <input type="text" name="rtff_api_key" value="<?php echo esc_attr(get_option('rtff_api_key')); ?>" class="regular-text" />
                            <p class="description">Secret key required for API access (Header: X-RTFF-API-Key).</p>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">AdSense Code</th>
                        <td>
                            <textarea name="rtff_adsense_code" rows="5" class="large-text code"><?php echo esc_textarea(get_option('rtff_adsense_code')); ?></textarea>
                            <p class="description">Paste your Google AdSense code here. It will be injected above and below the results.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

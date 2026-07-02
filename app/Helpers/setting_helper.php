<?php

if (!function_exists('get_setting')) {
    function get_setting(string $key, string $default = '') {
        static $settings = null;
        if ($settings === null) {
            try {
                $db = \Config\Database::connect();
                $results = $db->table('settings')->get()->getResultArray();
                $settings = [];
                foreach ($results as $row) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
            } catch (\Exception $e) {
                $settings = [];
            }
        }
        return $settings[$key] ?? $default;
    }
}

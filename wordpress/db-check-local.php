<?php
require_once __DIR__ . '/wp-load.php';
echo "Database name: " . DB_NAME . "\n";
echo "Database server: " . $GLOBALS['wpdb']->db_server_info() . "\n";

<?php

/**
 * Plugin Name: AI Directory
 * Description: Creates a custom post type 'Directory' and allows CSV import for Directory data.
 * Version: 1.0
 * Author: Nytrobit Labs
 */

if (! defined('ABSPATH')) exit;

require_once(plugin_dir_path(__FILE__) . 'vendor/autoload.php');

global $ll_directory_db_version;
$ll_directory_db_version = '1.0.6';

function ll_directory_install()
{
    global $wpdb;
    global $ll_directory_db_version;

    $installed_ver = get_option("ll_directory_db_version");

    if ($installed_ver != $ll_directory_db_version) {
        $table_name = $wpdb->prefix . 'll_directory';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            title text DEFAULT '' NOT NULL,
            phoneNumber varchar(191) NULL,
            companyName varchar(191) NULL,
            overwrite boolean DEFAULT FALSE,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta($sql);
        add_option("ll_directory_db_version", $ll_directory_db_version);
    }
}

register_activation_hook(__FILE__, 'll_directory_install');

add_action('plugins_loaded', function () {
    global $ll_directory_db_version;

    if (get_site_option('ll_directory_db_version') != $ll_directory_db_version) {
        ll_directory_install();
    }
});

new \AiContent\PhoneDirectory;

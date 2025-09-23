<?php

/**
 * Plugin Name: AI Directory
 * Description: Creates a custom post type 'Directory' and allows CSV import for Directory data.
 * Version: 1.0
 * Author: Nytrobit Labs
 */

if (! defined('ABSPATH')) exit;

require_once(plugin_dir_path(__FILE__) . 'vendor/autoload.php');

global $aicontent_directory_db_version;
$aicontent_directory_db_version = '1.0.6';

function aicontent_directory_install()
{
    global $wpdb;
    global $aicontent_directory_db_version;

    $installed_ver = get_option("aicontent_directory_db_version");

    if ($installed_ver != $aicontent_directory_db_version) {
        $table_name = $wpdb->prefix . 'aicontent_directory';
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
        add_option("aicontent_directory_db_version", $aicontent_directory_db_version);
    }
}

register_activation_hook(__FILE__, 'aicontent_directory_install');

add_action('plugins_loaded', function () {
    global $aicontent_directory_db_version;

    if (get_site_option('aicontent_directory_db_version') != $aicontent_directory_db_version) {
        aicontent_directory_install();
    }
});

new \AiContent\PhoneDirectory;

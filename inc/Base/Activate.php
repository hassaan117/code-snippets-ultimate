<?php
/**
 * @package  CodeSnippetsUltimate
 */
namespace Inc\Base;

class Activate {

    public static function activate(){
        flush_rewrite_rules();
        
self::create_wp_codesnippets_table();

    }




// Create wp_codesnippets table in database
    public static function create_wp_codesnippets_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'codesnippets';
    
        $charset_collate = $wpdb->get_charset_collate();
    
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name tinytext NOT NULL,
            description text,
            code longtext NOT NULL,
            tags longtext,
            mode varchar(15) NOT NULL,
            scope varchar(15) NOT NULL,
            priority smallint(6) DEFAULT 10,
            active tinyint(1) DEFAULT 0,
            modified datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            revision bigint(20) DEFAULT 1,
            pages longtext,
            PRIMARY KEY  (id)
        ) $charset_collate;";
    
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }



}
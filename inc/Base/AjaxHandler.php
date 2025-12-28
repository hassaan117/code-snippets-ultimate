<?php
/**
 * @package  CodeSnippetsUltimate
 */
namespace Inc\Base;

class AjaxHandler {

    public function register(){


// Add AJAX handler
add_action('wp_ajax_toggle_snippet', [$this, 'toggle_snippet']);
add_action('wp_ajax_nopriv_toggle_snippet', [$this, 'toggle_snippet']);


        // Enqueue scripts
        // add_action('admin_enqueue_scripts', 'enqueue_toggle_snippet_script');
    }




public function toggle_snippet() {
    check_ajax_referer('toggle_snippet_nonce', '_ajax_nonce');

    if (!isset($_POST['id']) || !isset($_POST['active'])) {
        wp_send_json_error('Invalid request');
    }

    $id = intval($_POST['id']);
    $active = intval($_POST['active']);

    global $wpdb;
    $table_name = $wpdb->prefix . 'codesnippets';

    $wpdb->update($table_name, ['active' => $active], ['id' => $id]);

    wp_send_json_success('Snippet updated');
}


}

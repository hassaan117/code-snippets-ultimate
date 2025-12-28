<?php

/**
 * @package  CodeSnippetsUltimate
 */
namespace Inc\Submissions;
// Original code SnippetSubmission.php
class SnippetSubmission {

    function register() {
        // Not required if directly adding the action in the main file
    }

    function handle_csu_snippet_form_submission() {
        // Check nonce
        if (!isset($_POST['my_custom_action_nonce_field']) || !wp_verify_nonce($_POST['my_custom_action_nonce_field'], 'my_custom_action_nonce')) {
            error_log('Nonce verification failed');
            wp_die('Nonce verification failed');
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'codesnippets';

        // Check required fields
        // if (!isset($_POST['snippet_name'], $_POST['csu_snippet_code'])) {
        //     error_log('Required fields are missing');
        //     wp_die('Required fields are missing');
        // }
        
        // Check required fields
    if (!isset($_POST['snippet_name'], $_POST['csu_snippet_code']) || empty(trim($_POST['snippet_name'])) || empty(trim($_POST['csu_snippet_code']))) {
        error_log('Required fields are missing or empty');
        wp_die('Required fields are missing or empty');
    }

        // Tags handling and formatting
        // Process tags input
        $tags_input = isset($_POST['tags_input']) ? $_POST['tags_input'] : '[]';
        $tags = json_decode(stripslashes($tags_input), true);
        
        // Extract tag values
        $tag_values = [];
        foreach ($tags as $tag) {
            $tag_values[] = $tag['value'];
        }

        // Convert the array of tag values into a comma-separated string
        $tags_string = implode(',', $tag_values);

        $scope = sanitize_text_field($_POST['csu_snippet_scope'] ?? 'global');


        // Sanitize and prepare data
        $data = array(
            'name' => sanitize_text_field($_POST['snippet_name']),
            'description' => sanitize_textarea_field($_POST['csu_snippet_description'] ?? ''),
            // 'code' => sanitize_textarea_field($_POST['csu_snippet_code']),
            'code' => wp_unslash($_POST['csu_snippet_code']), 
            
            // 'tags' => sanitize_text_field($_POST['tags_input'] ?? ''),
            'tags' => $tags_string, // Save tags as comma-separated values

            'mode' => sanitize_text_field($_POST['csu_snippet_mode']),
            // 'mode' => wp_unslash($_POST['csu_snippet_mode']), 
            // 'scope' => sanitize_text_field($_POST['csu_snippet_scope'] ?? 'global'), // Provide default scope if not set
            'scope' => $scope, // Use the variable for scope

            'priority' => intval($_POST['csu_snippet_priority'] ?? 10),
            // 'pages' => isset($_POST['pages']) ? implode(',', array_map('intval', $_POST['pages'])) : '',
            'pages' => ($scope === 'page-specific' && isset($_POST['pages'])) 
            ? implode(',', array_map('intval', $_POST['pages'])) 
            : '', // Set pages only if scope is 'page-specific'
            'active' => 1, // Assuming you want to activate it
        );

        // Check if updating an existing snippet
        if (isset($_POST['snippet_id']) && !empty($_POST['snippet_id'])) {
            $snippet_id = intval($_POST['snippet_id']);
            $updated = $wpdb->update($table_name, $data, array('id' => $snippet_id));

            // Check if update was successful
            if ($updated === false) {
                error_log('Database update failed: ' . $wpdb->last_error);
                wp_die('Database update failed');
            }
        } else {
            // Insert new snippet
            $inserted = $wpdb->insert($table_name, $data);

            // Check if insertion was successful
            if ($inserted === false) {
                error_log('Database insertion failed: ' . $wpdb->last_error);
                wp_die('Database insertion failed');
            }
        }

        // Redirect or handle success
        wp_redirect(admin_url('admin.php?page=my_custom_page_slug&status=success'));
        exit;
    }
}

<?php

/**
 * @package  CodeSnippetsUltimate
 */
namespace Inc\Submissions;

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

  
        // Redirect or handle success

    }
}

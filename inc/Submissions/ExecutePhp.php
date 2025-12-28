<?php

/**
 * @package  CodeSnippetsUltimate
 */
namespace Inc\Submissions;

class ExecutePhp {

    public $code_and_priority = [];

    public function register() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'codesnippets';

        // Fetch snippets with their priorities from the database
        $snippets = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name WHERE active = 1 AND mode = %s ORDER BY priority ASC",
                'php'
            )
        );

        foreach ($snippets as $snippet) {
            $this->code_and_priority[$snippet->id] = [$snippet->code, $snippet->priority, $snippet->scope, $snippet->pages];
        }

        // Register actions based on the stored priorities
        foreach ($this->code_and_priority as $snippet_id => [$code, $priority, $scope, $pages]) {
            $this->register_action($snippet_id, $code, $priority, $scope, $pages);
        }
    }

    private function register_action($snippet_id, $code, $priority, $scope, $pages) {
        switch ($scope) {
            case 'global':
            case 'single-use':
                add_action('wp_loaded', function() use ($snippet_id, $code, $scope, $pages) {
                    $this->execute_single_snippet($snippet_id, $code, $scope, $pages);
                }, $priority);
                break;
            case 'admin':
                add_action('admin_init', function() use ($snippet_id, $code, $scope, $pages) {
                    $this->execute_single_snippet($snippet_id, $code, $scope, $pages);
                }, $priority);
                break;
            case 'front-end':
            case 'page-specific':
                add_action('wp', function() use ($snippet_id, $code, $scope, $pages) {
                    $this->execute_single_snippet($snippet_id, $code, $scope, $pages);
                }, $priority);
                break;
        }
    }

    public function execute_single_snippet($snippet_id, $code, $scope, $pages) {

        if ($scope === 'single-use') {
            // Check if the snippet has already been executed
            if ( get_option( 'executed_snippet_' . $snippet_id ) ) {
                return; // Skip if already executed
            }
        }

        if ($scope === 'page-specific') {
            
        // Get the current page ID if on the front-end
        $current_page_id = is_page() ? get_the_ID() : 0;
        error_log($current_page_id);

            error_log($scope);

            $pages_arr = explode(',', $pages);
            var_dump($current_page_id);


            if (!in_array($current_page_id, $pages_arr)) {
                // error_log(var_dump($pages));
                return; // Skip this snippet if it's not for the current page
                // continue;
            } 

        } 

        // Sanitize the code snippet
        $code = $this->sanitize_code($code);

        if (!empty($code)) {
            try {
                // Start output buffering
                ob_start();
                
                // Execute the sanitized code
                eval($code);
                
                // Get the buffered output
                $output = ob_get_clean();
                
                // Optionally, handle the output (e.g., logging or displaying)
                echo $output; // Echo or handle the output as needed



              // If it's a single-use snippet, mark it as inactive
              if ($scope === 'single-use') {

                // Mark the snippet as executed
                add_option( 'executed_snippet_' . $snippet_id, true );

                global $wpdb;
                $table_name = $wpdb->prefix . 'codesnippets';
                $updated = $wpdb->update(
                    $table_name,
                    ['active' => 0],
                    ['id' => $snippet_id],
                    ['%d'],
                    ['%d']
                );
                if ($updated === false) {
                    error_log('Failed to update snippet with ID: ' . $snippet->id);
                }
            }



            } catch (\Throwable $e) {
                error_log('Error executing code snippet: ' . $e->getMessage());
            }
        }
    }

    private function sanitize_code($code) {
        // Trim whitespace
        $code = trim($code);
        
        // List of dangerous functions to remove
        $dangerous_functions = ['exec', 'shell_exec', 'system', 'passthru', 'eval', 'assert', 'preg_replace'];
        
        // Remove dangerous functions from the code
        foreach ($dangerous_functions as $function) {
            $pattern = '/\b' . preg_quote($function, '/') . '\b\s*\(/i';
            $code = preg_replace($pattern, '', $code);
        }
        
        // Additional sanitization, like removing PHP tags
        $code = str_replace(['<?php', '?>'], '', $code); // Remove PHP tags if they exist
        
        return $code;
    }

}

<?php
// Load WordPress and necessary files

global $wpdb;

// Handle form submission
$response = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_form') {
    // Check nonce for security
    if (!isset($_POST['my_custom_action_nonce_field']) || !wp_verify_nonce($_POST['my_custom_action_nonce_field'], 'my_custom_action_nonce')) {
        $response = ['error' => 'Nonce verification failed'];
    } else {
        // Validate and sanitize input
        if (!isset($_POST['snippet_name']) || empty(trim($_POST['snippet_name']))) {
            $response = ['error' => 'Name field is required'];
        } else {
            $name = sanitize_text_field($_POST['snippet_name']);

            // Prepare data for insertion
            $table_name = $wpdb->prefix . 'codesnippets';
            $data = array(
                'name' => $name,
                'description' => '',
                'code' => '',
                'tags' => '',
                'mode' => '',
                'scope' => '',
                'priority' => 10,
                'pages' => '',
                'active' => 1,
            );

            // Insert data into database
            $inserted = $wpdb->insert($table_name, $data);
            if ($inserted === false) {
                $response = ['error' => 'Database insertion failed'];
            } else {
                $response = ['success' => 'Snippet saved successfully'];
            }
        }
    }
}
?>

<div class="wrap">
    <h1>Add New Snippet</h1>

    <?php
    // Display response messages
    if ($response) {
        if (isset($response['error'])) {
            echo '<div class="notice notice-error"><p>' . esc_html($response['error']) . '</p></div>';
        }
        if (isset($response['success'])) {
            echo '<div class="notice notice-success"><p>' . esc_html($response['success']) . '</p></div>';
        }
    }
    ?>

    <!-- Form -->
    <form method="post" action="">
        <?php wp_nonce_field('my_custom_action_nonce', 'my_custom_action_nonce_field'); ?>

        <!-- Input Field -->
        <table class="form-table">
            <tr>
                <th scope="row"><label for="snippet_name">Name</label></th>
                <td><input id="snippet_name" name="snippet_name" type="text" value="" class="regular-text" /></td>
            </tr>
        </table>

        <!-- Submit Button -->
        <input type="hidden" name="action" value="submit_form">
        <input type="submit" value="Save Snippet" class="button button-primary">
    </form>
</div>

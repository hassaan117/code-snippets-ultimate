<?php
// complete add_new.php corrected working code, just styling missing
// Load WordPress and necessary files

global $wpdb;
$table_name = $wpdb->prefix . 'codesnippets';

// Handle form submission
$response = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'custom_plugin_form') {
    // Check nonce for security
    if (!isset($_POST['my_custom_action_nonce_field']) || !wp_verify_nonce($_POST['my_custom_action_nonce_field'], 'my_custom_action_nonce')) {
        $response = ['error' => 'Nonce verification failed'];
    } else {
        // Check required fields
        if (!isset($_POST['snippet_name'], $_POST['csu_snippet_code']) || empty(trim($_POST['snippet_name'])) || empty(trim($_POST['csu_snippet_code']))) {
            $response = ['error' => 'Required fields are missing or empty'];
        } else {
            // Tags handling and formatting
            $tags_input = isset($_POST['tags_input']) ? $_POST['tags_input'] : '[]';
            $tags = json_decode(stripslashes($tags_input), true);
            $tag_values = array_map(function($tag) { return $tag['value']; }, $tags);
            $tags_string = implode(',', $tag_values);

            $scope = sanitize_text_field($_POST['csu_snippet_scope'] ?? 'global');

            // Sanitize and prepare data
            $data = array(
                'name' => sanitize_text_field($_POST['snippet_name']),
                'description' => sanitize_textarea_field($_POST['csu_snippet_description'] ?? ''),
                'code' => wp_unslash($_POST['csu_snippet_code']),
                'tags' => $tags_string,
                'mode' => sanitize_text_field($_POST['csu_snippet_mode']),
                'scope' => $scope,
                'priority' => intval($_POST['csu_snippet_priority'] ?? 10),
                'pages' => ($scope === 'page-specific' && isset($_POST['pages'])) ? implode(',', array_map('intval', $_POST['pages'])) : '',
                'active' => 1,
            );

            // Check if updating an existing snippet
            if (isset($_POST['snippet_id']) && !empty($_POST['snippet_id'])) {
                $snippet_id = intval($_POST['snippet_id']);
                $updated = $wpdb->update($table_name, $data, array('id' => $snippet_id));
                if ($updated === false) {
                    $response = ['error' => 'Database update failed'];
                } else {
                    $response = ['success' => 'Snippet updated successfully'];
                }
            } else {
                // Insert new snippet
                $inserted = $wpdb->insert($table_name, $data);
                if ($inserted === false) {
                    $response = ['error' => 'Database insertion failed'];
                } else {
                    $response = ['success' => 'Snippet saved successfully'];
                }
            }
        }
    }
}
?>

<div class="wrap">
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

    <h1><?php echo isset($_GET['id']) ? __('Edit Snippet', 'code-snippets-ultimate') : __('Add New Snippet', 'code-snippets-ultimate') ?></h1>

    <form method="post" action="">
        <?php wp_nonce_field('my_custom_action_nonce', 'my_custom_action_nonce_field'); ?>

        <!-- Title Field -->
        <div class="csu-snippet-title-container">
            <label for="title">Name</label>
            <input id="title" type="text" name="snippet_name" placeholder="Enter title here" value="<?php echo isset($snippet) ? esc_attr($snippet->name) : ''; ?>">
        </div>

        <!-- Code Editor -->
        <div class="csu-snippet-code-container">
            <h2><label for="csu_snippet_code">Code</label></h2>
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab-1" data-mode="application/x-httpd-php" data-placeholder="Enter your PHP code here...">Functions <span>PHP</span></a></li>
                <li><a href="#tab-2" data-mode="text/html" data-placeholder="Enter your HTML code here...">Content <span>HTML</span></a></li>
                <li><a href="#tab-3" data-mode="text/css" data-placeholder="Enter your CSS code here...">Styles <span>CSS</span></a></li>
                <li><a href="#tab-4" data-mode="javascript" data-placeholder="Enter your JavaScript code here...">Scripts <span>JS</span></a></li>
            </ul>
            <textarea id="csu_snippet_code" name="csu_snippet_code" rows="10" cols="50" class="large-text"><?php echo isset($snippet) ? esc_textarea($snippet->code) : ''; ?></textarea>
        </div>

        <!-- Mode -->
        <input type="text" id="csu_snippet_mode" name="csu_snippet_mode" value="<?php echo isset($snippet) ? esc_attr($snippet->mode) : ''; ?>">

        <!-- Scope and Priority Section -->
        <div class="csu-scope-priority-container">
            <h2 class="screen-reader-text">Scope</h2>
            <p class="csu-snippet-scope php-scope-list">
                <label>
                    <input type="radio" name="csu_snippet_scope" value="global"
                        <?php echo (isset($snippet) && $scope === 'global') ? 'checked' : 'checked'; ?>>
                    <span class="dashicons dashicons-admin-site"></span> Run snippet everywhere
                </label>
                <label><input type="radio" name="csu_snippet_scope" value="admin" <?php echo (isset($snippet) && $scope === 'admin') ? 'checked' : ''; ?>> <span class="dashicons dashicons-admin-tools"></span> Only run in administration area</label>
                <label><input type="radio" name="csu_snippet_scope" value="front-end" <?php echo (isset($snippet) && $scope === 'front-end') ? 'checked' : ''; ?>> <span class="dashicons dashicons-admin-appearance"></span> Only run on site front-end</label>
                <label><input type="radio" name="csu_snippet_scope" value="single-use" <?php echo (isset($snippet) && $scope === 'single-use') ? 'checked' : ''; ?>> <span class="dashicons dashicons-clock"></span> Only run once</label>
                <label><input type="radio" name="csu_snippet_scope" value="page-specific" <?php echo (isset($snippet) && $scope === 'page-specific') ? 'checked' : ''; ?>> <span class="dashicons dashicons-clock"></span> Run on a Specific Page only</label>
            </p>
            <p class="csu-snippet-scope html-scope-list">
                <label><input type="radio" name="csu_snippet_scope" value="content" <?php echo (isset($snippet) && $scope === 'content') ? 'checked' : ''; ?>> <span class="dashicons dashicons-shortcode"></span> Only display when inserted into a post or page.</label>
                <label><input type="radio" name="csu_snippet_scope" value="head-content" <?php echo (isset($snippet) && $scope === 'head-content') ? 'checked' : ''; ?>> <span class="dashicons dashicons-editor-code"></span> Display in site &lt;head&gt; section.</label>
                <label><input type="radio" name="csu_snippet_scope" value="footer-content" <?php echo (isset($snippet) && $scope === 'footer-content') ? 'checked' : ''; ?>> <span class="dashicons dashicons-editor-code"></span> Display at the end of the &lt;body&gt; section, in the footer.</label>
            </p>
            <p class="csu-snippet-scope css-scope-list">
                <label><input type="radio" name="csu_snippet_scope" value="admin-css" <?php echo (isset($snippet) && $scope === 'admin-css') ? 'checked' : ''; ?>> <span class="dashicons dashicons-dashboard"></span> Administration area styles</label>
                <label><input type="radio" name="csu_snippet_scope" value="site-css" <?php echo (isset($snippet) && $scope === 'site-css') ? 'checked' : ''; ?>> <span class="dashicons dashicons-admin-customizer"></span> Site front-end styles</label>
            </p>
            <p class="csu-snippet-scope js-scope-list">
                <label><input type="radio" name="csu_snippet_scope" value="site-head-js" <?php echo (isset($snippet) && $scope === 'site-head-js') ? 'checked' : ''; ?>> <span class="dashicons dashicons-editor-code"></span> Site front-end &lt;head&gt; scripts</label>
                <label><input type="radio" name="csu_snippet_scope" value="site-footer-js" <?php echo (isset($snippet) && $scope === 'site-footer-js') ? 'checked' : ''; ?>> <span class="dashicons dashicons-editor-code"></span> Site front-end footer scripts</label>
            </p>
        </div>

        <!-- Priority Field -->
        <div class="csu-snippet-priority-container">
            <label for="csu_snippet_priority">Priority</label>
            <input id="csu_snippet_priority" type="number" name="csu_snippet_priority" value="<?php echo isset($snippet) ? intval($snippet->priority) : 10; ?>">
        </div>

        <!-- Page Specific Field -->
        <div class="csu-page-specific-container" style="display: <?php echo isset($snippet) && $scope === 'page-specific' ? 'block' : 'none'; ?>;">
            <label for="pages">Pages</label>
            <?php
            $pages = get_pages();
            $selected_pages = isset($snippet) ? explode(',', $snippet->pages) : [];
            foreach ($pages as $page) {
                $checked = in_array($page->ID, $selected_pages) ? 'checked' : '';
                echo '<label><input type="checkbox" name="pages[]" value="' . esc_attr($page->ID) . '" ' . $checked . '> ' . esc_html($page->post_title) . '</label><br>';
            }
            ?>
        </div>

        <!-- Hidden Input for Action -->
        <input type="hidden" name="action" value="custom_plugin_form">
        <input type="hidden" name="snippet_id" value="<?php echo isset($snippet) ? esc_attr($snippet->id) : ''; ?>">

        <!-- Submit Button -->
        <input type="submit" value="Save Snippet" class="button button-primary">
    </form>
</div>

<script type="text/javascript">
    jQuery(document).ready(function($) {
        // Tabs
        $('.nav-tabs a').click(function(e) {
            e.preventDefault();
            var $this = $(this);
            var mode = $this.data('mode');
            var placeholder = $this.data('placeholder');

            $('.nav-tabs li').removeClass('active');
            $this.parent().addClass('active');

            $('#csu_snippet_code').attr('data-mode', mode).attr('placeholder', placeholder);
        });

        // Show/Hide page-specific container
        $('input[name="csu_snippet_scope"]').change(function() {
            var scope = $(this).val();
            if (scope === 'page-specific') {
                $('.csu-page-specific-container').show();
            } else {
                $('.csu-page-specific-container').hide();
            }
        }).change(); // Trigger change to apply the default value
    });
</script>

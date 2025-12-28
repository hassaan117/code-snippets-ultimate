<?php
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



// [#check]

// global $wpdb;
// $table_name = $wpdb->prefix . 'codesnippets';

// Check required fields
// if (!isset($_POST['snippet_name'], $_POST['csu_snippet_code'])) {
//     error_log('Required fields are missing');
//     wp_die('Required fields are missing');
// }

// Check required fields
// if (!isset($_POST['snippet_name'], $_POST['csu_snippet_code']) || empty(trim($_POST['snippet_name'])) || empty(trim($_POST['csu_snippet_code']))) {
// error_log('Required fields are missing or empty');
// $response = ['error' => 'Required fields are missing or empty'];
// wp_die('Required fields are missing or empty');
// }

// Check required fields
if (!isset($_POST['snippet_name'], $_POST['csu_snippet_code']) || empty(trim($_POST['snippet_name'])) || empty(trim($_POST['csu_snippet_code']))) {
    $response = ['error' => 'Required fields are missing or empty'];
}
else {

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

// Scope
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
    // if ($updated === false) {
    //     error_log('Database update failed: ' . $wpdb->last_error);
    //     wp_die('Database update failed');
    // }
    if ($updated === false) {
        $response = ['error' => 'Database update failed'];
    } else {
        $response = ['success' => 'Snippet updated successfully'];
    }
} else {
    // Insert new snippet
    $inserted = $wpdb->insert($table_name, $data);

    // Check if insertion was successful
    // if ($inserted === false) {
    //     error_log('Database insertion failed: ' . $wpdb->last_error);
    //     wp_die('Database insertion failed');
    // }
    if ($inserted === false) {
        $response = ['error' => 'Database insertion failed'];
    } else {
        $response = ['success' => 'Snippet saved successfully'];
    }
}


}


// [#check]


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
    <?php settings_errors();
            // var_dump($snippet);

    ?>

    <form method="post" action="">
        <?php wp_nonce_field('my_custom_action_nonce', 'my_custom_action_nonce_field'); ?>
    
    <!-- Title Field -->
    <div class="csu-snippet-title-container">
        <div id="titlediv">
            <div id="titlewrap">
                <label for="title" class="screen-reader-text">Name</label>
                <input id="title" type="text" name="snippet_name" autocomplete="off" placeholder="Enter title here" value="<?php echo isset($snippet) ? esc_attr($snippet->name) : ''; ?>">
            </div>
        </div>
    </div>

        <!-- Action Buttons Group 1 -->
    <div class="csu_submit_inline">
        <button id="csu_snippet_save_g1" name="csu_snippet_save_g1" type="button" title="Save Snippet" class="button button-small">Save Changes</button>
        <button id="csu_snippet_activate_g1" name="csu_snippet_activate_g1" type="button" title="Save Snippet and Activate" class="button button-small">Activate</button>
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
        <textarea id="csu_snippet_code" name="csu_snippet_code" rows="10" cols="50" class="large-text"><?php echo isset($snippet) ? esc_attr($snippet->code) : ''; ?></textarea>
    </div>

    <!-- Mode -->
    <input type="text" id="csu_snippet_mode" name="csu_snippet_mode" value="<?php echo isset($snippet) ? esc_attr($snippet->mode) : ''; ?>">
    <!-- <input type="hidden" id="csu_snippet_mode" name="csu_snippet_mode" value="php"> -->

    
    <!-- Scope and Priority Section -->
    <?php if (isset($snippet)) { $scope = esc_attr($snippet->scope) ?: ''; } ?>

    <div class="csu-scope-priority-container">
        <h2 class="screen-reader-text">Scope</h2>
        <p class="csu-snippet-scope php-scope-list">
        <label>
    <input type="radio" name="csu_snippet_scope" value="global"
        <?php
        // Check if $snippet is set
        if (isset($snippet)) {
            // If $snippet is set, check if $scope is 'global'
            echo ($scope === 'global') ? 'checked' : '';
        } else {
            // If $snippet is not set, default to checked
            echo 'checked';
        }
        ?>
    >
    <span class="dashicons dashicons-admin-site"></span> Run snippet everywhere
</label>            <label><input type="radio" name="csu_snippet_scope" value="admin" <?php echo (isset($snippet) && $scope == 'admin') ? 'checked' : ''; ?> > <span class="dashicons dashicons-admin-tools"></span> Only run in administration area</label>
            <label><input type="radio" name="csu_snippet_scope" value="front-end"  <?php echo (isset($snippet) && $scope == 'front-end') ? 'checked' : ''; ?> > <span class="dashicons dashicons-admin-appearance"></span> Only run on site front-end</label>
            <label><input type="radio" name="csu_snippet_scope" value="single-use"  <?php echo (isset($snippet) && $scope == 'single-use') ? 'checked' : ''; ?>  > <span class="dashicons dashicons-clock"></span> Only run once</label>
            <label><input type="radio" name="csu_snippet_scope" value="page-specific"  <?php echo (isset($snippet) && $scope == 'page-specific') ? 'checked' : ''; ?> > <span class="dashicons dashicons-clock"></span> Run on a Specific Page only</label>
        </p>
        <p class="csu-snippet-scope html-scope-list">
                <label><input type="radio" name="csu_snippet_scope" value="content" <?php echo (isset($snippet) && $scope == 'content') ? 'checked' : ''; ?>> <span class="dashicons dashicons-shortcode"></span> Only display when inserted into a post or page.</label>
                <label><input type="radio" name="csu_snippet_scope" value="head-content" <?php echo (isset($snippet) && $scope == 'head-content') ? 'checked' : ''; ?>> <span class="dashicons dashicons-editor-code"></span> Display in site &lt;head&gt; section.</label>
                <label><input type="radio" name="csu_snippet_scope" value="footer-content" <?php echo (isset($snippet) && $scope == 'footer-content') ? 'checked' : ''; ?>> <span class="dashicons dashicons-editor-code"></span> Display at the end of the &lt;body&gt; section, in the footer.</label>
            </p>
            <p class="csu-snippet-scope css-scope-list">
                <label><input type="radio" name="csu_snippet_scope" value="admin-css" <?php echo (isset($snippet) && $scope == 'admin-css') ? 'checked' : ''; ?>> <span class="dashicons dashicons-dashboard"></span> Administration area styles</label>
                <label><input type="radio" name="csu_snippet_scope" value="site-css" <?php echo (isset($snippet) && $scope == 'site-css') ? 'checked' : ''; ?>> <span class="dashicons dashicons-admin-customizer"></span> Site front-end styles</label>
            </p>
            <p class="csu-snippet-scope js-scope-list">
                <label><input type="radio" name="csu_snippet_scope" value="site-head-js" <?php echo (isset($snippet) && $scope == 'site-head-js') ? 'checked' : ''; ?>> <span class="dashicons dashicons-media-code"></span> Load JS in the &lt;head&gt; section</label>
                <label><input type="radio" name="csu_snippet_scope" value="site-footer-js" <?php echo (isset($snippet) && $scope == 'site-footer-js') ? 'checked' : ''; ?>> <span class="dashicons dashicons-media-code"></span> Load JS at the end of the &lt;body&gt; section</label>
            </p>
            <p class="csu-snippet-priority" title="Snippets with a lower priority number will run before those with a higher number.">
                <label for="snippet_priority">Priority </label><input type="number" id="csu_snippet_priority" name="csu_snippet_priority" value="<?php echo isset($snippet) ? esc_attr($snippet->priority) : '10'; ?>">
            </p>
    </div>


    <!-- Page-Specific Options -->
<div id="page-specific-options" style="display: none;">
    <h2>Select Pages</h2>
    <div id="page-checkboxes"></div>
</div>


    
    <!-- TinyMCE Editor -->
    <div class="csu-snippet-description-container">
        <h2><label for="csu_snippet_description">Description</label></h2>

                    <?php wp_editor(isset($snippet) ? $snippet->description : '', 'csu_snippet_description', [
                'textarea_name' => 'csu_snippet_description',
                'textarea_rows' => 5,
                'media_buttons' => false,
            ]); ?>
    </div>
    
    <!-- Tags Field Tagify -->
    <div class="csu-snippet-tags-container">
        <h2><label for="tags_input">Enter Tags</label></h2>
        <!-- <input type="text" id="tags_input" name="tags_input" value="mytag" placeholder="Add tags and press Enter or comma"> -->
        <input type="text" id="tags_input" name="tags_input" value="<?php echo isset($snippet) ? esc_attr($snippet->tags) : ''; ?>" placeholder="Add tags and press Enter or comma">

    </div>
            <!-- Optional: Hidden field for snippet ID if updating -->
            <input type="hidden" name="snippet_id" value="<?php echo isset($snippet) ? esc_attr($snippet->id) : ''; ?>">

    <!-- Action Buttons Group 2 -->
    <p class="submit">
        <button id="csu_snippet_save_activate_g2" name="csu_snippet_save_activate_g2" type="submit" class="button button-primary">Save Changes and Activate</button>
        <button id="csu_snippet_save_g2" name="csu_snippet_save_g2" type="button" class="button">Save Changes</button>
    </p>
    
        <!-- Hidden Input for Action -->
        <input type="hidden" name="action" value="custom_plugin_form">

</form>


<!-- specific page options'[move later?] -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var scopeRadios = document.querySelectorAll('input[name="csu_snippet_scope"]');
    var pageCheckboxContainer = document.getElementById('page-checkboxes');
    
    // Fetch pages and add checkboxes
    <?php
$selected_pages = isset($snippet) && !empty($snippet->pages) ? explode(',', $snippet->pages) : [];
$all_pages = get_pages();
foreach ($all_pages as $page) {
    $checked = in_array(esc_attr($page->ID), $selected_pages) ? 'checked' : '';
    echo 'pageCheckboxContainer.innerHTML += \'<label><input type="checkbox" name="pages[]" value="' . esc_attr($page->ID) . '" ' . $checked . '> ' . esc_html($page->post_title) . '</label><br />\';';
}
?>

    
    var pageSpecificOptions = document.getElementById('page-specific-options');
    
    var selectedScope = document.querySelector('input[name="csu_snippet_scope"]:checked');

    scopeRadios.forEach(function(radio) {

        if (selectedScope.value === 'page-specific') {
                pageSpecificOptions.style.display = 'block';
            } else {
                pageSpecificOptions.style.display = 'none';
            }

        radio.addEventListener('change', function() {
            if (this.value === 'page-specific') {
                pageSpecificOptions.style.display = 'block';
            } else {
                pageSpecificOptions.style.display = 'none';
            }
        });
    });
});
</script>


</div>


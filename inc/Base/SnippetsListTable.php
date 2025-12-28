<?php
namespace Inc\Base;

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class SnippetsListTable extends \WP_List_Table {

    public function __construct() {
        parent::__construct([
            'singular' => __('Snippet', 'code-snippets-ultimate'),
            'plural'   => __('Snippets', 'code-snippets-ultimate'),
            'ajax'     => false,
        ]);
    }

    public function get_columns() {
        return [
            'cb'          => '<input type="checkbox" />', // Checkbox column
            'id'          => __('ID', 'code-snippets-ultimate'),
            'name'        => __('Name', 'code-snippets-ultimate'),
            'description' => __('Description', 'code-snippets-ultimate'),
            'tags'        => __('Tags', 'code-snippets-ultimate'),
            'mode'        => __('Mode', 'code-snippets-ultimate'),
            'priority'    => __('Priority', 'code-snippets-ultimate'),
            'modified'    => __('Modified', 'code-snippets-ultimate'),
            'toggle'      => __('Active', 'code-snippets-ultimate'), // Toggle column
        ];
    }

    public function get_sortable_columns() {
        return [
            'name'        => ['name', false],
            'mode'        => ['mode', false],
            'modified'    => ['modified', false],
            'priority'    => ['priority', false],
        ];
    }

    protected function get_primary_column_name() {
        return 'name';
    }

    public function prepare_items() {
        $this->process_bulk_action(); // Add this line to ensure bulk actions are processed

        $columns = $this->get_columns();
        $hidden = ['id'];
        $sortable = $this->get_sortable_columns();
        $this->_column_headers = [$columns, $hidden, $sortable, 'name'];

        $per_page = $this->get_items_per_page('snippets_per_page', 5);
        $current_page = $this->get_pagenum();
        $total_items = $this->record_count();

        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $per_page,
        ]);

        $this->items = $this->get_snippets($per_page, $current_page);
    }

    public function get_snippets($per_page = 5, $page_number = 1) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'codesnippets';

        $sql = "SELECT id, name, description, tags, mode, modified, priority, active FROM $table_name";

        if (!empty($_REQUEST['orderby'])) {
            $sql .= ' ORDER BY ' . esc_sql($_REQUEST['orderby']);
            $sql .= !empty($_REQUEST['order']) ? ' ' . esc_sql($_REQUEST['order']) : ' ASC';
        }

        $sql .= $wpdb->prepare(" LIMIT %d OFFSET %d", $per_page, ($page_number - 1) * $per_page);

        return $wpdb->get_results($sql, ARRAY_A);
    }

    public function record_count() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'codesnippets';
        $sql = "SELECT COUNT(*) FROM $table_name";
        return $wpdb->get_var($sql);
    }

    public function column_default($item, $column_name) {
        switch ($column_name) {
            case 'id':
            case 'name':
            case 'description':
            case 'tags':
            case 'mode':
            case 'priority':
            case 'modified':
                return $item[$column_name];
            default:
                return print_r($item, true); // Show the whole array for troubleshooting purposes
        }
    }

    public function column_cb($item) {
        return sprintf(
            '<input type="checkbox" name="snippet[]" value="%s" />',
            $item['id']
        );
    }

    public function no_items() {
        _e('No snippets available.', 'code-snippets-ultimate');
    }

    public function get_bulk_actions() {
        return [
            'delete' => __('Delete', 'code-snippets-ultimate'),
                    // Add more bulk actions if needed
        ];
    }

    public function process_bulk_action() {
        if ('delete' === $this->current_action()) {
            if (isset($_POST['snippet'])) {
                $snippets_to_delete = $_POST['snippet'];
                $this->delete_snippets($snippets_to_delete);
            }
        }
            // Handle other bulk actions if needed

    }

    private function delete_snippets($snippets_to_delete) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'codesnippets';
        foreach ($snippets_to_delete as $snippet_id) {
            $wpdb->delete($table_name, ['id' => $snippet_id], ['%d']);
        }
    }


// Toggle Field
    public function column_toggle($item) {
        $checked = $item['active'] ? 'checked' : '';
        return sprintf(
            '<label class="ios-switch">
                <input type="checkbox" class="toggle-switch" data-id="%s" %s>
                <span class="switch"></span>
            </label>',
            $item['id'],
            $checked
        );
    }

    // [*Check]
    public function column_name($item) {
        $edit_url = esc_url(add_query_arg(['page' => 'edit_snippet', 'id' => $item['id']], admin_url('admin.php')));
        $delete_url = esc_url(add_query_arg(['page' => 'snippets', 'action' => 'delete', 'id' => $item['id']], admin_url('admin.php')));
    
        // Output the name with the actions below
        return sprintf(
            '<strong><a href="%s">%s</a></strong>
            <div class="row-actions">
                <span class="edit"><a href="%s">%s</a> | </span>
                <span class="delete"><a href="%s" class="delete" onclick="return confirm(\'%s\');">%s</a></span>
            </div>',
            $edit_url, // Link to edit snippet
            $item['name'], // Snippet name
            $edit_url, // Edit URL
            __('Edit', 'code-snippets-ultimate'), // Edit text
            $delete_url, // Delete URL
            __('You are about to permanently delete the selected item. Cancel to stop, OK to delete.', 'code-snippets-ultimate'), // Confirmation message
            __('Delete', 'code-snippets-ultimate') // Delete text
        );
    }
    // [*Check]

    
}

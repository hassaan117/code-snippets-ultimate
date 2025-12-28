<?php

/**
 * @package  CodeSnippetsUltimate
 */

namespace Inc\Api\Callbacks;

use Inc\Base\BaseController;

class AdminCallbacks extends BaseController
{

    public function adminDashboard()
    {
        return require_once("$this->plugin_path/templates/admin.php");
    }
    
    // Other template pages here..., for Settings call backs use seprate callback .php
    public function adminAddnew()
    {
        return require_once("$this->plugin_path/templates/add_new.php");
    }
    public function adminEditSnippet()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'codesnippets';

        $snippet = null;
        if (isset($_GET['id'])) {
            $snippet_id = intval($_GET['id']);
            $snippet = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $snippet_id));
        }
        // var_dump($snippet);

        
        // display the edit form
        return require_once("$this->plugin_path/templates/add_new.php");
    }

  
}

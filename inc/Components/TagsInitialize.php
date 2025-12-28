<?php

/**
 * @package  CodeSnippetsUltimate
 */

namespace Inc\Components;


// use Inc\Base\BaseController;
// use Inc\Api\Callbacks\AdminCallbacks;
// // use Inc\Api\Callbacks\AddnewCallbacks;



class TagsInitialize
{

    public function register(){
      
        add_action('admin_footer', [$this, 'my_custom_admin_page_scripts']);
    }

    function my_custom_admin_page_scripts() {
        ?>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                var input = document.querySelector('#tags_input');
                var tagify = new Tagify(input);
                // Optionally, handle form submission and send tags via AJAX
            });
        </script>
        <?php
    }

}
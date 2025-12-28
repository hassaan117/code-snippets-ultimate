<?php
/**
 * @package  CodeSnippetsUltimate
 */
namespace Inc\Base;
use Inc\Base\BaseController;

class Enqueue extends BaseController{

    public function register(){
        add_action( 'admin_enqueue_scripts', [$this, 'enqueue'] );
    }

    function enqueue(){
    // Enqueue CodeMirror CSS
    // wp_enqueue_style('codemirror', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css');
    
    // Enqueue CodeMirror JavaScript
    // wp_enqueue_script('codemirror', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js', array(), '5.65.5', true);
    // wp_enqueue_script('codemirror-mode-javascript', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/javascript/javascript.min.js', array('codemirror'), '5.65.5', true);
    
    //  CodeMirror core 
        wp_enqueue_style('codemirror', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.12/codemirror.min.css');
        wp_enqueue_script('codemirror', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.12/codemirror.min.js', array(), '5.65.12', true);
    
        // Enqueue Modes for PHP, JS, HTML, and CSS
        wp_enqueue_script('codemirror-mode-php', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.12/mode/php/php.min.js', array('codemirror'), '5.65.12', true);
        wp_enqueue_script('codemirror-mode-javascript', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.12/mode/javascript/javascript.min.js', array('codemirror'), '5.65.12', true);
        wp_enqueue_script('codemirror-mode-html', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.12/mode/xml/xml.min.js', array('codemirror'), '5.65.12', true);
        wp_enqueue_script('codemirror-mode-css', 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.12/mode/css/css.min.js', array('codemirror'), '5.65.12', true);

    

    

    // Enqueue custom script to initialize CodeMirror
    // wp_enqueue_script('my-plugin-codemirror-init', plugin_dir_url(__FILE__) . 'assets/codemirror-init.js', array('codemirror'), '1.0', true);
    wp_enqueue_script( 'mypluginscript2', $this->plugin_url . 'assets/codemirror-init.js' );
    // var_dump(plugin_dir_url(__FILE__) . 'assets/codemirror-init.js');

    
        wp_enqueue_script('jquery');

        // Tinymce (from wordpress so no need to give path?)
        wp_enqueue_script('tinymce');
        wp_enqueue_script('editor');
        wp_enqueue_script('quicktags');
        wp_enqueue_script('wplink');

        // Tagify
    wp_enqueue_style('tagify-style', 'https://cdnjs.cloudflare.com/ajax/libs/tagify/4.8.0/tagify.css');
    wp_enqueue_script('tagify-script', 'https://cdnjs.cloudflare.com/ajax/libs/tagify/4.8.0/tagify.min.js', array('jquery'), null, true);

        
        wp_enqueue_style( 'mypluginstyle', $this->plugin_url . 'assets/mystyle.css' );
		wp_enqueue_script( 'mypluginscript', $this->plugin_url . 'assets/myscript.js' );
		// wp_enqueue_script( 'mypluginscriptss', $this->plugin_url . 'assets/toggle-snippet.js' );

        
        // Ajax
        wp_enqueue_script('toggle-snippet', $this->plugin_url . 'assets/toggle-snippet.js', ['jquery'], null, true);
        wp_localize_script('toggle-snippet', 'toggleSnippet', [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('toggle_snippet_nonce'),
            ]);
    
    }
    
}


// [*check later to enqueue on specific page]
// 1. Enqueue the WordPress Editor Script
// First, you need to ensure that the WordPress TinyMCE editor script is enqueued on the page where you want the editor to appear.

// In your plugin or theme file, use the admin_enqueue_scripts action hook to enqueue the necessary scripts:

// Tinymice
// function my_plugin_enqueue_scripts($hook) {
//     // Check if we are on the correct admin page
//     if ($hook != 'your_admin_page_hook') {
//         return;
//     }
    
//     // Enqueue the WordPress editor script
//     wp_enqueue_script('editor');
//     wp_enqueue_script('quicktags');
//     wp_enqueue_script('wplink');
// }
// add_action('admin_enqueue_scripts', 'my_plugin_enqueue_scripts');






// Tagify
// function my_custom_admin_enqueue_scripts($hook) {
//     // Replace 'your_custom_page_hook' with the actual hook of your admin page
//     if ($hook != 'your_custom_page_hook') {
//         return;
//     }

//     // Enqueue Tagify styles and scripts
//     wp_enqueue_style('tagify-style', 'https://cdnjs.cloudflare.com/ajax/libs/tagify/4.8.0/tagify.css');
//     wp_enqueue_script('tagify-script', 'https://cdnjs.cloudflare.com/ajax/libs/tagify/4.8.0/tagify.min.js', array('jquery'), null, true);
// }
// add_action('admin_enqueue_scripts', 'my_custom_admin_enqueue_scripts');






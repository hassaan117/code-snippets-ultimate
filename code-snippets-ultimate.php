<?php
/**
 * @package  CodeSnippetsUltimate
 */
/*
Plugin Name: Code Snippets Ultimate
Plugin URI: http://codesnippetsultimate.com/plugin
Description: An easy, clean and secure way to add code snippets anywhere to your wordpress website.
Version: 1.0.0
Author: Hashlogics
Author URI: http://hashlogics.com
License: GPLv2 or later
Text Domain: code-snippets-ultimate
*/

// If this file is called firectly, abort!
defined( 'ABSPATH' ) or die();

// Require once the Composer Autoload
if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) {
	require_once dirname( __FILE__ ) . '/vendor/autoload.php';
}

/**
 * The code that runs during plugin activation
 */
function activate_csu_plugin(){
    Inc\Base\Activate::activate();
}
register_activation_hook( __FILE__, 'activate_csu_plugin' );

/**
 * The code that runs during plugin deactivation
 */
function deactivate_csu_plugin(){
    Inc\Base\Deactivate::deactivate();
}
register_activation_hook( __FILE__, 'deactivate_csu_plugin' );



/**
 * Initialize all the core classes of the plugin
 */
if ( class_exists( 'Inc\\Init' ) ) {
	Inc\Init::registerServices();
}

// use Inc\Submissions\SnippetSubmission;

// if (class_exists('Inc\Submissions\SnippetSubmission')) {
//     $snippetSubmission = new SnippetSubmission();
//     add_action('admin_post_custom_plugin_form', array($snippetSubmission, 'handle_csu_snippet_form_submission'));
//     error_log('class added successfully');
// } else {
//     error_log('no class exists or wrong path');
// }



// Generate a test log message
error_log('Test log message from Custom Plugin');



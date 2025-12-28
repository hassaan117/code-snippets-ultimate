<?php
/**
 * @package  CodeSnippetsUltimate
 */
namespace Inc\Base;

class SettingsLinks extends BaseController{

	public function register() 
	{
		add_filter( "plugin_action_links_$this->plugin", array( $this, 'settings_link' ) );
	}

	public function settings_link( $links ) 
	{
        $settings_links = [
            '<a href="admin.php?page=code_snippets_ultimate">Settings</a>',
            '<a href="admin.php?page=code_snippets_ultimate_docs">Snippets</a>',
        ];		
        $links = array_merge( $links, $settings_links );
		return $links;
	}

}
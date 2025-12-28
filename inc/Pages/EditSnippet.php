<?php

/**
 * @package  CodeSnippetsUltimate
 */

namespace Inc\Pages;

use Inc\Api\SettingsApi;
use Inc\Base\BaseController;
use Inc\Api\Callbacks\AdminCallbacks;
// use Inc\Api\Callbacks\CptCallbacks;
use Inc\Api\Callbacks\AddnewCallbacks;



class EditSnippet extends BaseController
{



    public $settings;
    public $callbacks;
    public $addnew_callbacks;
    public $subpages = [];


    public $custom_post_types = [];


    public function register(){

        // if (!$this->activated( 'edit_snippet' )) return;
        if (isset($_GET['page']) && $_GET['page'] === 'edit_snippet') {

        add_action('admin_init', [$this, 'handle_redirection']);

        }else {
            return;
        }

$this->settings = new SettingsApi();
$this->callbacks = new AdminCallbacks();
$this->addnew_callbacks = new AddnewCallbacks();

$this->setSubPages();


$this->settings->addSubPages($this->subpages)->register();


}
public function handle_redirection()
{
        if(!isset($_GET['id'])) {
        error_log('Redirecting to Add New page because ID is missing');
        wp_redirect(admin_url('admin.php?page=csu_addnew'));
        exit;
        } else {
            return;
        } 
    } 

// #Add functionality, so that when url change after  edit id url changer, or if some other menu item clicked
    public function setSubPages()
    {
        $this->subpages = [
            [
                'parent_slug' => 'csu_snippets',
                'page_title' => 'Edit Snippet',
                'menu_title' => 'Edit Snippet',
                'capability' => 'manage_options',
                'menu_slug' => 'edit_snippet',
                'callback' => array($this->callbacks, 'adminEditSnippet')
            ]
        ];
    }




}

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



class Addnew extends BaseController
{



    public $settings;
    public $callbacks;
    public $addnew_callbacks;
    public $subpages = [];


    public $custom_post_types = [];


    public function register(){



$this->settings = new SettingsApi();
$this->callbacks = new AdminCallbacks();
$this->addnew_callbacks = new AddnewCallbacks();

$this->setSubPages();





// $this->setSettings();
// $this->setSections();
// $this->setFields();

$this->settings->addSubPages($this->subpages)->register();


}

// #Add functionality, so that when url change after  edit id url changer, or if some other menu item clicked
    public function setSubPages()
    {
        $this->subpages = [
            [
                'parent_slug' => 'csu_snippets',
                'page_title' => 'Add New Snippet',
                'menu_title' => 'Add New',
                'capability' => 'manage_options',
                'menu_slug' => 'csu_addnew',
                'callback' => array($this->callbacks, 'adminAddnew')
            ]
        ];
    }

// Settings Api (remove)
    // public function setSettings(){
    //     $args = [
    //         [
    //             'option_group' => 'csu_addnew_settings',
    //             'option_name' => 'csu_addnew',
    //             'callback' => array($this->addnew_callbacks, 'addnewSanitize' )
    //         ]
    //         ];

    //     $this->settings->setSettings($args);
    // }

    // public function setSections(){
    //     $args = [
    //         [
    //             'id' =>'csu_addnew_index',
    //             'title' =>'Add New Snippet',
    //             'callback' =>array($this->addnew_callbacks, 'addnewSectionManager'),
    //             'page' =>'csu_addnew',

    //         ]
    //         ];
    //         $this->settings->setSections($args);

    // }






    // public function setFields(){
    //     $args = [
    //         [
    //             'id' => 'snippet_name',
    //             'title' => 'Snippet Title',
    //             'callback' => array($this->addnew_callbacks, 'titleField'),
    //             'page' => 'csu_addnew',
    //             'section' => 'csu_addnew_index',
    //             'args' => array(
    //                 'option_name' => 'csu_addnew',
    //                 'label_for' => 'snippet_name'
    //             )
    //         ],
    //         [
    //             'id' => 'action_buttons_group_1',
    //             'title' => '',
    //             'callback' => array($this->addnew_callbacks, 'actionButtonsGroup1'),
    //             'page' => 'csu_addnew',
    //             'section' => 'csu_addnew_index',
    //             'args' => array(
    //                 'option_name' => 'csu_addnew',
    //                 'label_for' => 'action_buttons_group_1'
    //             )
    //             ],
    //         [
    //             'id' => 'snippet_code_field',
    //             'title' => 'Code Field',
    //             'callback' => array($this->addnew_callbacks, 'codeField'),
    //             'page' => 'csu_addnew',
    //             'section' => 'csu_addnew_index',
    //             'args' => array(
    //                 'option_name' => 'csu_addnew',
    //                 'label_for' => 'snippet_code_field'
    //             )

    //         ],
            
    //         [
    //             'id' => 'snippet_content',
    //             'title' => 'Snippet Content',
    //             'callback' => array($this->addnew_callbacks, 'tinymceField'),
    //             'page' => 'csu_addnew',
    //             'section' => 'csu_addnew_index',
    //             'args' => array(
    //                 'option_name' => 'csu_addnew',
    //                 'label_for' => 'snippet_content'
    //             )
    //         ],
    //         [
    //             'id' => 'snippet_tags',
    //             'title' => 'Snippet Tags',
    //             'callback' => array($this->addnew_callbacks, 'tagsField'),
    //             'page' => 'csu_addnew',
    //             'section' => 'csu_addnew_index',
    //             'args' => array(
    //                 'option_name' => 'csu_addnew',
    //                 'label_for' => 'snippet_tags'
    //             )
    //         ],
    //         [
    //             'id' => 'action_buttons_group_2',
    //             'title' => '',
    //             'callback' => array($this->addnew_callbacks, 'actionButtonsGroup2'),
    //             'page' => 'csu_addnew',
    //             'section' => 'csu_addnew_index',
    //             'args' => array(
    //                 'option_name' => 'csu_addnew',
    //                 'label_for' => 'action_buttons_group_2'
    //             )
    //         ],
    //     ];
    
    //     $this->settings->setFields($args);
    // }
    




}

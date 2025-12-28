<?php

/**
 * @package  CodeSnippetsUltimate
 */

namespace Inc\Pages;

use Inc\Api\SettingsApi;
use Inc\Base\BaseController;
use Inc\Api\Callbacks\AdminCallbacks;
use Inc\Api\Callbacks\DashboardCallbacks;


class Dashboard extends BaseController
{
    public $pages = array();
    public $subpages = array();

    public $callbacks;
    public $dashboard_callbacks;
    public $settings;

    public function register()
    {
        $this->settings = new SettingsApi();
        $this->callbacks = new AdminCallbacks();
        $this->dashboard_callbacks = new DashboardCallbacks;

        $this->setPages();

        // $this->setSettings();
        // $this->setSections();
        // $this->setFields();

        // $this->settings->addPages($this->pages)->withSubPages()->addSubPages($this->subpages)->register();
        $this->settings->addPages($this->pages)->withSubPages('All Snippets')->register();

    }

    public function setPages()
    {
        $this->pages = [
            [
                'page_title' => 'Snippets',
                'menu_title' => 'Snippets',
                'capability' => 'manage_options',
                'menu_slug' => 'csu_snippets',
                'callback' => array($this->callbacks, 'adminDashboard'),
                'icon_url' => 'dashicons-editor-code',
                'position' => 20
            ]
        ];
    }


    public function setSettings()
    {

        $args = [
            [
                'option_group' => 'csu_dashboard_settings',
                'option_name' => 'csu_dashboard',
                'callback' => array($this->dashboard_callbacks, 'textSanitize')
            ]
        ];

        $this->settings->setSettings($args);
    }

    public function setSections()
    {
        $args = [
            [
                'id' => 'csu_dashboard_index',
                'title' => 'Settings Manager',
                'callback' => array($this->dashboard_callbacks, 'adminSectionManager'),
                'page' => 'csu_dashboard'
            ]
        ];
        $this->settings->setSections($args);
    }

    public function setFields()
    {
   
            $args = [
                [
                'id' => 'test_field',
                'title' => 'Dashboard Test Field',
                'callback' => array($this->dashboard_callbacks, 'textField'),
                'page' => 'csu_dashboard',
                'section' => 'csu_dashboard_index',
                'args' => array(
                    'option_name' => 'csu_dashboard',
                    'label_for' => 'test_field',
                    'class' => 'ui-toggle'
                )

                ]
            ];
        

        $this->settings->setFields($args);
    }
}

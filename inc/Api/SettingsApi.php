<?php

/**
 * @package  CodeSnippetsUltimate
 */

namespace Inc\Api;

class SettingsApi
{
    public $admin_pages = array();
    public $admin_subpages = array();

    public $settings = array();
    public $sections = array();
    public $fields = array();

    public function register()
    {
        if (!empty($this->admin_pages || $this->admin_subpages)) {
            add_action('admin_menu', array($this, 'addAdminMenu'));
        }

        if (!empty($this->settings)) {
            add_action('admin_init', array($this, 'registerCustomFields'));
        }
    }


    public function addPages(array $pages)
    {
        $this->admin_pages = $pages;
        return $this; //method chaining to give same class instance to be used again eg $settingsApi->method2()
    }

    public function withSubPages(string $title = null)
    {

        if (empty($this->admin_pages)) {
            return;
        }

        $admin_page = $this->admin_pages[0];
        $subpage = [[

            'parent_slug' => $admin_page['menu_slug'],
            'page_title' => $admin_page['page_title'],
            'menu_title' => ($title) ? $title : $admin_page['menu_title'],
            'capability' => $admin_page['capability'],
            'menu_slug' => $admin_page['menu_slug'],
            'callback' => $admin_page['callback']

        ]];

        $this->admin_subpages = $subpage;
        // var_dump($this->admin_subpages);
        return $this;
    }

    public function addSubPages(array $pages)
    {
        $this->admin_subpages = array_merge($this->admin_subpages, $pages);
        return $this;
    }

    // in oop class every variable defined inside a class is readily available inside every function of that class
    public function addAdminMenu()
    {
        foreach ($this->admin_pages as $page) {
            add_menu_page($page['page_title'], $page['menu_title'], $page['capability'], $page['menu_slug'], $page['callback'], $page['icon_url'], $page['position']);
        }

        foreach ($this->admin_subpages as $page) {
            add_submenu_page($page['parent_slug'], $page['page_title'], $page['menu_title'], $page['capability'], $page['menu_slug'], $page['callback']);
        }
    }


    // Settings [remove?]
    public function setSettings(array $settings)
    {
        $this->settings = $settings;
        return $this;
    }

    public function setSections(array $sections)
    {
        $this->sections = $sections;
        return $this;
    }

    public function setFields(array $fields)
    {
        $this->fields = $fields;
        return $this;
    }

    public function registerCustomFields()
    {
        foreach ($this->settings as $setting) {
            register_setting($setting["option_group"], $setting["option_name"], (isset($setting["callback"]) ? $setting["callback"] : ''));
        }

        foreach ($this->sections as $section) {
            add_settings_section($section["id"], $section["title"], (isset($section["callback"]) ? $section["callback"] : ''), $section["page"]);
        }

        foreach ($this->fields as $field) {
            add_settings_field($field["id"], $field["title"], (isset($field["callback"]) ? $field["callback"] : ''), $field["page"], $field["section"], (isset($field["args"]) ? $field["args"] : ''));
        }
    }
}

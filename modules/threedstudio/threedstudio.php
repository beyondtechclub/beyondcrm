<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: 3D Studio
Description: Elevate Your Perfex CRM with Interactive 3D Design Capabilities!
Version: 1.0.0
Requires at least: 3.0.*
Author: Hopperstack
Author URI: https://codecanyon.net/user/hopperstack
*/

define('THREEDSTUDIO_MODULE_NAME', 'threedstudio');
define('VERSION_THREEDSTUDIO', 100);
define('THREEDSTUDIO_MODULE_NAME_ITEM_ID', '3D Studio');

// Hooks
hooks()->add_action('admin_init', 'threedstudio_init_menu_items');
hooks()->add_action('admin_init', 'threedstudio_permissions');
hooks()->add_action('app_admin_head', 'threedstudio_style_admin_head');
hooks()->add_filter('module_threedstudio_action_links', 'module_threedstudio_action_links');
hooks()->add_filter('before_start_render_content', 'threedstudio_error_render_content');
$CI = &get_instance();

// Register language files
register_language_files(THREEDSTUDIO_MODULE_NAME, [THREEDSTUDIO_MODULE_NAME]);


$CI->load->helper(THREEDSTUDIO_MODULE_NAME . '/threedstudio');


/**
 * Init 3D Studio module menu items.
 */
function threedstudio_init_menu_items()
{
    $CI = &get_instance();
    if (has_permission(THREEDSTUDIO_MODULE_NAME, '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item(THREEDSTUDIO_MODULE_NAME, [
            'name'     => _l('threedstudio'),
            'icon'     => 'fa fa-cubes',
            'href'     => admin_url('threedstudio'),
            'position' => 30,
        ]);
    }

    if (has_permission(THREEDSTUDIO_MODULE_NAME, '', 'view')) {
        $CI->app_tabs->add_project_tab('threedstudio_projects', [
            'name'     => _l('threedstudio_projects'),
            'icon'     => 'fa fa-cubes',
            'view'     => 'threedstudio/admin/project_threedstudio',
            'position' => 10,
        ]);
    }

    if (is_admin()) {
        $CI->app_menu->add_setup_menu_item(THREEDSTUDIO_MODULE_NAME, [
            'slug'     => 'threedstudio-setting',
            'name'     => _l('threedstudio_setting'),
            'href'     => admin_url('threedstudio/setting'),
            'position' => 35,
        ]);
    }
}

/**
 * Module activation hook.
 */
register_activation_hook(THREEDSTUDIO_MODULE_NAME, 'threedstudio_module_activation_hook');

function threedstudio_module_activation_hook()
{
    $CI = &get_instance();
    require_once(__DIR__ . '/install.php');
}

/**
 * Style adjustments for admin head.
 */
function threedstudio_style_admin_head()
{
    // Add custom styles if needed
}

/**
 * Display purchase code verification warning.
 */
function threedstudio_error_render_content()
{
    if (get_option('threedstudio_purchase_is_valid') != 1 && is_admin()) {
        echo '<div class="col-lg-12 mt-tw-mt-1">
                <div class="alert alert-warning" font-medium="">
                    <h4>3D Studio - Please verify your purchase item token before proceeding.</h4>
                    <p><a rel="noopener" href="' . admin_url('threedstudio/setting') . '">Click here to verify your purchase token</a></p>
                </div>
              </div>';
    }
}

/**
 * Define module permissions.
 */
function threedstudio_permissions()
{
    $capabilities = [
        'capabilities' => [
            'view'   => _l('permission_view') . ' (' . _l('permission_global') . ')',
            'create' => _l('permission_create'),
            'edit'   => _l('permission_edit'),
            'delete' => _l('permission_delete'),
        ],
    ];

    register_staff_capabilities('threedstudio', $capabilities, _l('threedstudio'));
}

/**
 * Add settings link in module list.
 *
 * @param array $actions Current actions.
 * @return array
 */
function module_threedstudio_action_links($actions)
{
    $actions[] = '<a href="' . admin_url('threedstudio/setting') . '">' . _l('settings') . '</a>';
    return $actions;
}

<?php
/*
|--------------------------------------------------------------------------
| FUEL NAVIGATION: An array of navigation items for the left menu
|--------------------------------------------------------------------------
*/
$config['nav']['tools']['tools/allinoneaccessibility'] = lang('module_allinoneaccessibility');


/*
|--------------------------------------------------------------------------
| TOOL SETTING: All in One Accessibility module settings
|--------------------------------------------------------------------------
*/
$config['allinoneaccessibility'] = array(
    'api_base'          => 'https://www.skynettechnologies.com',
    'curl_timeout'      => 10,
    'license_key'       => '',
    'colorcode'         => '#0055ff',
    'position'          => 'bottom_right',   // top_left, top_right, bottom_left, bottom_right
    'custom_position'   => array('x' => 0, 'y' => 0, 'x_dir' => 'right', 'y_dir' => 'down'),
    'aioa_icon_type'    => 'aioa-icon-type-1',
    'aioa_icon_size'    => 'aioa-medium-icon',
);

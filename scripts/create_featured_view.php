<?php

use Drupal\views\Entity\View;
use Drupal\views\Views;
use Drupal\Core\Serialization\Yaml;

// Define the View config data
$config_data = [
    'langcode' => 'en',
    'status' => true,
    'dependencies' => [
        'config' => [
            'node.type.featured_property',
        ],
        'module' => [
            'node',
            'user',
        ],
    ],
    'id' => 'featured_section',
    'label' => 'Featured Section',
    'module' => 'views',
    'base_table' => 'node_field_data',
    'display' => [
        'default' => [
            'display_plugin' => 'default',
            'id' => 'default',
            'display_options' => [
                'row' => [
                    'type' => 'entity:node',
                    'options' => [
                        'view_mode' => 'teaser',
                    ],
                ],
                'filters' => [
                    'status' => [
                        'id' => 'status',
                        'table' => 'node_field_data',
                        'field' => 'status',
                        'plugin_id' => 'boolean',
                        'value' => '1',
                        'group' => 1,
                        'expose' => [
                            'operator' => '',
                        ],
                    ],
                    'type' => [
                        'id' => 'type',
                        'table' => 'node_field_data',
                        'field' => 'type',
                        'plugin_id' => 'bundle',
                        'value' => [
                            'featured_property' => 'featured_property',
                        ],
                    ],
                ],
                'pager' => [
                    'type' => 'some',
                    'options' => [
                        'items_per_page' => 1,
                        'offset' => 0,
                    ],
                ],
                'style' => [
                    'type' => 'default', // Unformatted list is 'default' in Views UI? No, 'default' is the style plugin id.
                ],
                'title' => 'Featured Section',
            ],
        ],
        'block_1' => [
            'display_plugin' => 'block',
            'id' => 'block_1',
            'display_options' => [
                'display_description' => 'Featured Section Block',
                'block_category' => 'Villa Agency',
            ],
        ],
    ],
];

// Check if exists
if (View::load('featured_section')) {
    echo "View featured_section already exists.\n";
} else {
    $view = View::create($config_data);
    $view->save();
    echo "Created View featured_section.\n";
}

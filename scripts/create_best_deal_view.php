<?php

use Drupal\views\Entity\View;
use Drupal\views\Views;
use Drupal\Core\Config\FileStorage;

// Check if view exists
$view = View::load('best_deal');
if (!$view) {
    $config_data = [
        'langcode' => 'en',
        'status' => true,
        'dependencies' => [
            'config' => ['node.type.best_deal'],
            'module' => ['node', 'user', 'views'],
        ],
        'id' => 'best_deal',
        'label' => 'Best Deal',
        'module' => 'views',
        'description' => 'Best Deal section with Tabs',
        'tag' => 'default',
        'base_table' => 'node_field_data',
        'base_field' => 'nid',
        'display' => [
            'default' => [
                'display_plugin' => 'default',
                'id' => 'default',
                'display_title' => 'Default',
                'position' => 0,
                'display_options' => [
                    'access' => ['type' => 'perm', 'options' => ['perm' => 'access content']],
                    'cache' => ['type' => 'tag', 'options' => []],
                    'query' => ['type' => 'views_query', 'options' => []],
                    'exposed_form' => ['type' => 'basic', 'options' => []],
                    'pager' => ['type' => 'some', 'options' => ['items_per_page' => 3]],
                    'style' => ['type' => 'default'],
                    'row' => ['type' => 'fields'],
                    'fields' => [
                        'field_type' => ['id' => 'field_type', 'table' => 'node__field_type', 'field' => 'field_type', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE, 'type' => 'entity_reference_label', 'settings' => ['link' => FALSE]],
                        'title' => ['id' => 'title', 'table' => 'node_field_data', 'field' => 'title', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE, 'link_to_node' => FALSE],
                        'field_total_flat_space' => ['id' => 'field_total_flat_space', 'table' => 'node__field_total_flat_space', 'field' => 'field_total_flat_space', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE],
                        'field_floor_number' => ['id' => 'field_floor_number', 'table' => 'node__field_floor_number', 'field' => 'field_floor_number', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE],
                        'field_number_of_rooms' => ['id' => 'field_number_of_rooms', 'table' => 'node__field_number_of_rooms', 'field' => 'field_number_of_rooms', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE],
                        'field_parking_available' => ['id' => 'field_parking_available', 'table' => 'node__field_parking_available', 'field' => 'field_parking_available', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE, 'type' => 'boolean', 'settings' => ['format' => 'yes-no']],
                        'field_payment_process' => ['id' => 'field_payment_process', 'table' => 'node__field_payment_process', 'field' => 'field_payment_process', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE],
                        'field_deal_image' => ['id' => 'field_deal_image', 'table' => 'node__field_deal_image', 'field' => 'field_deal_image', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE, 'type' => 'image', 'settings' => ['image_style' => '', 'image_link' => '']],
                        'body' => ['id' => 'body', 'table' => 'node__body', 'field' => 'body', 'plugin_id' => 'field', 'label' => '', 'element_label_colon' => FALSE],
                    ],
                    'filters' => [
                        'status' => ['id' => 'status', 'table' => 'node_field_data', 'field' => 'status', 'plugin_id' => 'boolean', 'value' => '1', 'group' => 1, 'expose' => ['operator' => FALSE]],
                        'type' => ['id' => 'type', 'table' => 'node_field_data', 'field' => 'type', 'plugin_id' => 'bundle', 'value' => ['best_deal' => 'best_deal', 'group' => 1]],
                    ],
                    'sorts' => [
                        'created' => ['id' => 'created', 'table' => 'node_field_data', 'field' => 'created', 'order' => 'DESC', 'plugin_id' => 'date'],
                    ],
                ],
            ],
            'block_1' => [
                'display_plugin' => 'block',
                'id' => 'block_1',
                'display_title' => 'Block',
                'position' => 1,
                'display_options' => [
                    'block_description' => 'Best Deal Block',
                ],
            ],
        ],
    ];

    $view = View::create($config_data);
    $view->save();
    echo "Created View: best_deal\n";
} else {
    echo "View best_deal already exists.\n";
}

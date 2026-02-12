<?php

use Drupal\views\Entity\View;

if (!View::load('properties_section')) {
    $config_display = [
        'id' => 'default',
        'display_title' => 'Default',
        'display_plugin' => 'default',
        'position' => 0,
        'display_options' => [
            'row' => ['type' => 'fields'],
            'pager' => ['type' => 'none', 'options' => ['offset' => 0]],
            'fields' => [
                'field_property_image' => ['id' => 'field_property_image', 'table' => 'node__field_property_image', 'field' => 'field_property_image', 'plugin_id' => 'field', 'type' => 'image', 'settings' => ['image_style' => '', 'image_link' => '']],
                'field_category' => ['id' => 'field_category', 'table' => 'node__field_category', 'field' => 'field_category', 'plugin_id' => 'field'],
                'field_price' => ['id' => 'field_price', 'table' => 'node__field_price', 'field' => 'field_price', 'plugin_id' => 'field'],
                'title' => ['id' => 'title', 'table' => 'node_field_data', 'field' => 'title', 'plugin_id' => 'field', 'link_to_node' => FALSE],
                'field_bedrooms' => ['id' => 'field_bedrooms', 'table' => 'node__field_bedrooms', 'field' => 'field_bedrooms', 'plugin_id' => 'field'],
                'field_bathrooms' => ['id' => 'field_bathrooms', 'table' => 'node__field_bathrooms', 'field' => 'field_bathrooms', 'plugin_id' => 'field'],
                'field_area' => ['id' => 'field_area', 'table' => 'node__field_area', 'field' => 'field_area', 'plugin_id' => 'field'],
                'field_floor' => ['id' => 'field_floor', 'table' => 'node__field_floor', 'field' => 'field_floor', 'plugin_id' => 'field'],
                'field_parking' => ['id' => 'field_parking', 'table' => 'node__field_parking', 'field' => 'field_parking', 'plugin_id' => 'field'],
            ],
            'filters' => [
                'type' => ['id' => 'type', 'table' => 'node_field_data', 'field' => 'type', 'plugin_id' => 'bundle', 'value' => ['property' => 'property']],
                'status' => ['id' => 'status', 'table' => 'node_field_data', 'field' => 'status', 'plugin_id' => 'boolean', 'value' => '1'],
            ],
            'sorts' => [
                'created' => ['id' => 'created', 'table' => 'node_field_data', 'field' => 'created', 'order' => 'DESC'],
            ],
        ],
    ];

    $config_block = [
        'id' => 'block_1',
        'display_title' => 'Block',
        'display_plugin' => 'block',
        'position' => 1,
        'display_options' => [
            'block_description' => 'Properties Section Block',
        ],
    ];

    $view = View::create([
        'id' => 'properties_section',
        'label' => 'Properties Section',
        'base_table' => 'node_field_data',
        'status' => TRUE,
    ]);
    $view->save();

    // Add displays
    $executable = \Drupal::service('views.executable')->get($view);
    $executable->setDisplay('default');
    foreach ($config_display['display_options'] as $option => $value) {
        $executable->display_handler->setOption($option, $value);
    }
    $executable->save();

    $executable->newDisplay('block', 'Block', 'block_1');
    foreach ($config_block['display_options'] as $option => $value) {
        $executable->display_handler->setOption($option, $value);
    }
    $executable->save();

    echo "Created View: properties_section\n";
} else {
    echo "View properties_section exists.\n";
}

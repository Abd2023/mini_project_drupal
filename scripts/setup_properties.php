<?php

use Drupal\node\Entity\NodeType;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;
use Drupal\node\Entity\Node;
use Drupal\file\Entity\File;

// 1. Create Content Type
if (!NodeType::load('property')) {
    $type = NodeType::create([
        'type' => 'property',
        'name' => 'Property',
        'display_submitted' => FALSE,
    ]);
    $type->save();
    echo "Created Content Type: Property.\n";
}

// 2. Add Fields
function create_field($entity_type, $bundle, $name, $type, $label, $widget = 'string_textfield')
{
    if (!FieldStorageConfig::loadByName($entity_type, $name)) {
        FieldStorageConfig::create([
            'field_name' => $name,
            'entity_type' => $entity_type,
            'type' => $type,
            'cardinality' => 1,
        ])->save();
    }
    if (!FieldConfig::loadByName($entity_type, $bundle, $name)) {
        FieldConfig::create([
            'field_name' => $name,
            'entity_type' => $entity_type,
            'bundle' => $bundle,
            'label' => $label,
        ])->save();

        $form_display = \Drupal::service('entity_display.repository')->getFormDisplay($entity_type, $bundle);
        $form_display->setComponent($name, ['type' => $widget])->save();
    }
}

create_field('node', 'property', 'field_property_image', 'image', 'Image', 'image_image');
create_field('node', 'property', 'field_category', 'string', 'Category');
create_field('node', 'property', 'field_price', 'string', 'Price');
create_field('node', 'property', 'field_bedrooms', 'integer', 'Bedrooms', 'number');
create_field('node', 'property', 'field_bathrooms', 'integer', 'Bathrooms', 'number');
create_field('node', 'property', 'field_area', 'string', 'Area');
create_field('node', 'property', 'field_floor', 'string', 'Floor');
create_field('node', 'property', 'field_parking', 'string', 'Parking');

// 3. Create Content
$items = [
    [
        'title' => '18 New Street Miami, OR 97219',
        'category' => 'Luxury Villa',
        'price' => '$2.264.000',
        'bedrooms' => 8,
        'bathrooms' => 8,
        'area' => '545m2',
        'floor' => '3',
        'parking' => '6 spots',
        'image' => 'property-01.jpg',
    ],
    [
        'title' => '54 Mid Street Florida, OR 27001',
        'category' => 'Luxury Villa',
        'price' => '$1.180.000',
        'bedrooms' => 6,
        'bathrooms' => 5,
        'area' => '450m2',
        'floor' => '3',
        'parking' => '8 spots',
        'image' => 'property-02.jpg',
    ],
    [
        'title' => '26 Old Street Miami, OR 38540',
        'category' => 'Luxury Villa',
        'price' => '$1.460.000',
        'bedrooms' => 5,
        'bathrooms' => 4,
        'area' => '225m2',
        'floor' => '3',
        'parking' => '10 spots',
        'image' => 'property-03.jpg',
    ],
    [
        'title' => '12 New Street Miami, OR 12650',
        'category' => 'Apartment',
        'price' => '$584.500',
        'bedrooms' => 4,
        'bathrooms' => 3,
        'area' => '125m2',
        'floor' => '25th',
        'parking' => '2 cars',
        'image' => 'property-04.jpg',
    ],
    [
        'title' => '34 Beach Street Miami, OR 42680',
        'category' => 'Penthouse',
        'price' => '$925.600',
        'bedrooms' => 4,
        'bathrooms' => 4,
        'area' => '180m2',
        'floor' => '38th',
        'parking' => '2 cars',
        'image' => 'property-05.jpg',
    ],
    [
        'title' => '22 New Street Portland, OR 16540',
        'category' => 'Modern Condo',
        'price' => '$450.000',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'area' => '165m2',
        'floor' => '26th',
        'parking' => '3 cars',
        'image' => 'property-06.jpg',
    ],
];

$source_dir_internal = '/var/www/html/design/VillaAgencyProject/VillaAgencyProject_assets_all_the_things/VillaAgency-1.0.0/assets/images';

foreach ($items as $data) {
    if (!empty(\Drupal::entityQuery('node')->condition('type', 'property')->condition('title', $data['title'])->accessCheck(FALSE)->execute())) {
        echo "Node {$data['title']} exists.\n";
        continue;
    }

    $image_file = NULL;
    if (file_exists("$source_dir_internal/{$data['image']}")) {
        $file_data = file_get_contents("$source_dir_internal/{$data['image']}");
        $image_file = \Drupal::service('file.repository')->writeData($file_data, "public://{$data['image']}", \Drupal\Core\File\FileSystemInterface::EXISTS_REPLACE);
    }

    $node = Node::create([
        'type' => 'property',
        'title' => $data['title'],
        'field_category' => $data['category'],
        'field_price' => $data['price'],
        'field_bedrooms' => $data['bedrooms'],
        'field_bathrooms' => $data['bathrooms'],
        'field_area' => $data['area'],
        'field_floor' => $data['floor'],
        'field_parking' => $data['parking'],
    ]);
    if ($image_file) {
        $node->set('field_property_image', ['target_id' => $image_file->id(), 'alt' => $data['title']]);
    }
    $node->save();
    echo "Created Property: {$data['title']}\n";
}

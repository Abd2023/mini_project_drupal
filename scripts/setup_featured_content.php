<?php

use Drupal\node\Entity\NodeType;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;

// 1. Create FAQ Content Type
$faq_type = NodeType::load('faq');
if (!$faq_type) {
    $faq_type = NodeType::create([
        'type' => 'faq',
        'name' => 'FAQ',
        'description' => 'A question and answer pair for the FAQ section.',
    ]);
    $faq_type->save();
    echo "Created FAQ content type.\n";
}

// 2. Create Featured Property Content Type
$featured_type = NodeType::load('featured_property');
if (!$featured_type) {
    $featured_type = NodeType::create([
        'type' => 'featured_property',
        'name' => 'Featured Property',
        'description' => 'Featured property with details and FAQs.',
    ]);
    $featured_type->save();
    echo "Created Featured Property content type.\n";
}

// Helper to create fields
function create_field($entity_type, $bundle, $field_name, $field_type, $label, $cardinality = 1, $settings = [])
{
    $field_storage = FieldStorageConfig::loadByName($entity_type, $field_name);
    if (!$field_storage) {
        $field_storage = FieldStorageConfig::create([
            'field_name' => $field_name,
            'entity_type' => $entity_type,
            'type' => $field_type,
            'cardinality' => $cardinality,
            'settings' => $settings['storage'] ?? [],
        ]);
        $field_storage->save();
        echo "Created storage for $field_name.\n";
    }

    $field = FieldConfig::loadByName($entity_type, $bundle, $field_name);
    if (!$field) {
        $field = FieldConfig::create([
            'field_storage' => $field_storage,
            'bundle' => $bundle,
            'label' => $label,
            'settings' => $settings['config'] ?? [],
        ]);
        $field->save();

        // Assign widget (form display)
        $form_display = \Drupal::service('entity_display.repository')->getFormDisplay($entity_type, $bundle);
        $form_display->setComponent($field_name, [
            'type' => $settings['widget'] ?? 'string_textfield', // Default fallback
        ])->save();

        // Assign formatter (view display)
        $view_display = \Drupal::service('entity_display.repository')->getViewDisplay($entity_type, $bundle);
        $view_display->setComponent($field_name, [
            'type' => $settings['formatter'] ?? 'string', // Default fallback
        ])->save();

        echo "Created field instance $field_name for $bundle.\n";
    }
}

// 3. Add Fields to Featured Property

// Featured Image
create_field('node', 'featured_property', 'field_featured_image', 'image', 'Featured Image', 1, [
    'widget' => 'image_image',
    'formatter' => 'image',
]);

// Featured Icon
create_field('node', 'featured_property', 'field_featured_icon', 'image', 'Featured Icon', 1, [
    'widget' => 'image_image',
    'formatter' => 'image',
]);

// Total Flat Space
create_field('node', 'featured_property', 'field_total_flat_space', 'string', 'Total Flat Space (e.g. 250 m2)', 1, [
    'widget' => 'string_textfield',
    'formatter' => 'string',
]);

// Contract Ready (Boolean for checkbox, but text might be easier for label variation, stick to string per plan)
create_field('node', 'featured_property', 'field_contract_ready', 'string', 'Contract Status (e.g. Contract Ready)', 1, [
    'widget' => 'string_textfield',
    'formatter' => 'string',
]);

// Payment Process
create_field('node', 'featured_property', 'field_payment_process', 'string', 'Payment Process (e.g. Payment)', 1, [
    'widget' => 'string_textfield',
    'formatter' => 'string',
]);

// Safety
create_field('node', 'featured_property', 'field_safety_control', 'string', 'Safety (e.g. 24/7 Under Control)', 1, [
    'widget' => 'string_textfield',
    'formatter' => 'string',
]);

// Related FAQs (Entity Reference)
create_field('node', 'featured_property', 'field_related_faqs', 'entity_reference', 'Related FAQs', -1, [
    'storage' => ['target_type' => 'node'],
    'config' => [
        'handler' => 'default',
        'handler_settings' => ['target_bundles' => ['faq' => 'faq']],
    ],
    'widget' => 'entity_reference_autocomplete',
    'formatter' => 'entity_reference_label',
]);

echo "Setup complete.\n";

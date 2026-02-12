<?php

use Drupal\block_content\Entity\BlockContentType;
use Drupal\block\Entity\Block;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;
use Drupal\block_content\Entity\BlockContent;

// 1. Create Block Content Type
$block_type = BlockContentType::load('fun_facts');
if (!$block_type) {
    $block_type = BlockContentType::create([
        'id' => 'fun_facts',
        'label' => 'Fun Facts Section',
        'revision' => FALSE,
    ]);
    $block_type->save();
    echo "Created Block Content Type: Fun Facts.\n";
}

// 2. Add Fields (3 sets)
function create_field_if_missing($entity_type, $bundle, $field_name, $field_type, $label)
{
    $field_storage = FieldStorageConfig::loadByName($entity_type, $field_name);
    if (!$field_storage) {
        $field_storage = FieldStorageConfig::create([
            'field_name' => $field_name,
            'entity_type' => $entity_type,
            'type' => $field_type,
            'cardinality' => 1,
        ]);
        $field_storage->save();
    }

    $field = FieldConfig::loadByName($entity_type, $bundle, $field_name);
    if (!$field) {
        $field = FieldConfig::create([
            'field_storage' => $field_storage,
            'bundle' => $bundle,
            'label' => $label,
        ]);
        $field->save();

        // Form and View Display
        $form_display = \Drupal::service('entity_display.repository')->getFormDisplay($entity_type, $bundle);
        $form_display->setComponent($field_name, ['type' => ($field_type == 'integer' ? 'number' : 'string_textfield')])->save();
    }
}

for ($i = 1; $i <= 3; $i++) {
    create_field_if_missing('block_content', 'fun_facts', "field_fact_{$i}_number", 'integer', "Fact $i Number");
    create_field_if_missing('block_content', 'fun_facts', "field_fact_{$i}_text", 'string', "Fact $i Text");
}

// 3. Create Content
$existing = \Drupal::entityQuery('block_content')
    ->condition('type', 'fun_facts')
    ->condition('info', 'Homepage Fun Facts')
    ->accessCheck(FALSE)
    ->execute();

if (empty($existing)) {
    $block_content = BlockContent::create([
        'type' => 'fun_facts',
        'info' => 'Homepage Fun Facts',
        'field_fact_1_number' => 34,
        'field_fact_1_text' => 'Buildings Finished Now',
        'field_fact_2_number' => 12,
        'field_fact_2_text' => 'Years Experience',
        'field_fact_3_number' => 24,
        'field_fact_3_text' => 'Awwards Won 2023',
    ]);
    $block_content->save();
    echo "Created Fun Facts content.\n";

    // 4. Place Block
    $uuid = $block_content->uuid();
    $block = Block::create([
        'id' => 'villaagency_fun_facts',
        'plugin' => 'block_content:' . $uuid,
        'theme' => 'villaagency',
        'region' => 'fun_facts',
        'weight' => 0,
        'provider' => 'block_content',
        'settings' => [
            'label' => 'Fun Facts',
            'label_display' => '0',
        ],
    ]);
    $block->save();
    echo "Placed Fun Facts block.\n";
} else {
    echo "Fun Facts content already exists.\n";
}

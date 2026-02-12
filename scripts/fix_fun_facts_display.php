<?php

use Drupal\Core\Entity\Entity\EntityViewDisplay;

$bundle = 'fun_facts';
$view_display = \Drupal::service('entity_display.repository')->getViewDisplay('block_content', $bundle, 'default');

$fields = ['field_fact_1_number', 'field_fact_2_number', 'field_fact_3_number'];

foreach ($fields as $field) {
    $view_display->setComponent($field, [
        'type' => 'number_unformatted', // Removes thousand markers and suffixes
        'label' => 'hidden',
        'settings' => [],
    ]);
}

$view_display->save();
echo "Updated display formatters for $bundle numbers to 'number_unformatted'.\n";

<?php

use Drupal\block\Entity\Block;

// Place View Block
$block_id = 'villaagency_view_properties_section';
$plugin_id = 'views_block:properties_section-block_1';
$theme = 'villaagency';
$region = 'properties_section';

$block = Block::load($block_id);
if (!$block) {
    $block = Block::create([
        'id' => $block_id,
        'plugin' => $plugin_id,
        'theme' => $theme,
        'region' => $region,
        'weight' => 0,
        'provider' => 'views',
        'settings' => [
            'label' => 'Properties Section',
            'label_display' => '0',
            'views_label' => '',
            'items_per_page' => 'none',
        ],
    ]);
    $block->save();
    echo "Placed Properties Section View block in '$region'.\n";
} else {
    echo "Properties Section View block already exists.\n";
}

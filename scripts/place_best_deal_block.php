<?php

use Drupal\block\Entity\Block;

// 4. Place View Block
$block_id = 'villaagency_view_best_deal';
$plugin_id = 'views_block:best_deal-block_1';
$theme = 'villaagency';
$region = 'best_deal';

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
            'label' => 'Best Deal',
            'label_display' => '0',
            'views_label' => '',
            'items_per_page' => 'none',
        ],
    ]);
    $block->save();
    echo "Placed Best Deal View block in '$region'.\n";
} else {
    echo "Best Deal View block already exists.\n";
}

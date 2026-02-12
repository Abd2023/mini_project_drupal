<?php

use Drupal\block\Entity\Block;

// Place Main Menu in 'header' region.
$main_menu_block_id = 'villaagency_main_menu';
$main_menu_block = Block::load($main_menu_block_id);
if (!$main_menu_block) {
    $main_menu_block = Block::create([
        'id' => $main_menu_block_id,
        'plugin' => 'system_menu_block:main',
        'theme' => 'villaagency',
        'region' => 'header',
        'weight' => 0,
        'provider' => 'system',
        'settings' => [
            'label' => 'Main navigation',
            'label_display' => '0',
            'level' => 1,
            'depth' => 0,
        ],
    ]);
    $main_menu_block->save();
    echo "Placed Main Menu block.\n";
} else {
    echo "Main Menu block already exists.\n";
    // Force region update if needed
    if ($main_menu_block->getRegion() !== 'header') {
        $main_menu_block->setRegion('header');
        $main_menu_block->save();
        echo "Moved Main Menu block to header.\n";
    }
}

// Check if Social Icons menu exists, if not create it.
$social_menu_id = 'social-icons';
$menu_storage = \Drupal::entityTypeManager()->getStorage('menu');
$social_menu = $menu_storage->load($social_menu_id);
if (!$social_menu) {
    $social_menu = $menu_storage->create([
        'id' => $social_menu_id,
        'label' => 'Social Icons',
        'description' => 'Social media links',
        'locked' => FALSE,
    ]);
    $social_menu->save();
    echo "Created Social Icons menu.\n";
}

// Place Social Icons menu in 'subheader' region.
$social_block_id = 'villaagency_social_icons';
$social_block = Block::load($social_block_id);
if (!$social_block) {
    $social_block = Block::create([
        'id' => $social_block_id,
        'plugin' => 'system_menu_block:' . $social_menu_id,
        'theme' => 'villaagency',
        'region' => 'subheader',
        'weight' => 0,
        'provider' => 'system',
        'settings' => [
            'label' => 'Social Icons',
            'label_display' => '0',
            'level' => 1,
            'depth' => 0,
        ],
    ]);
    $social_block->save();
    echo "Placed Social Icons block.\n";
} else {
    echo "Social Icons block already exists.\n";
    if ($social_block->getRegion() !== 'subheader') {
        $social_block->setRegion('subheader');
        $social_block->save();
        echo "Moved Social Icons block to subheader.\n";
    }
}

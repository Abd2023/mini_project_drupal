<?php
use Drupal\block\Entity\Block;
use Drupal\menu_link_content\Entity\MenuLinkContent;

echo "Starting visual fix...\n";

// 1. Fix Subheader: Keep 'villaagency_social_icons', delete others, hide label.
$blocks = \Drupal::entityTypeManager()->getStorage('block')->loadByProperties(['theme' => 'villaagency', 'region' => 'subheader']);
$keep_id = 'villaagency_social_icons';

foreach ($blocks as $block) {
    if ($block->id() === $keep_id) {
        // Hide Label
        $settings = $block->get('settings');
        // Ensure label_display is strictly string '0'
        $settings['label_display'] = '0';
        $block->set('settings', $settings);
        $block->save();
        echo "Updated existing block {$block->id()}: Hidden title.\n";
    } else {
        // Delete duplicate
        $block->delete();
        echo "Deleted duplicate block {$block->id()} from subheader.\n";
    }
}

// 2. Fix Main Banner: Hide Label for all blocks in region
$banner_blocks = \Drupal::entityTypeManager()->getStorage('block')->loadByProperties(['theme' => 'villaagency', 'region' => 'main_banner']);
foreach ($banner_blocks as $block) {
    $settings = $block->get('settings');
    $settings['label_display'] = '0';
    $block->set('settings', $settings);
    $block->save();
    echo "Hidden title for block {$block->id()} in main_banner.\n";
}

// 3. Fix Social Menu Links: Delete all and re-create valid ones
$mids = \Drupal::entityQuery('menu_link_content')
    ->condition('menu_name', 'social-icons')
    ->accessCheck(FALSE)
    ->execute();

if (!empty($mids)) {
    $links = MenuLinkContent::loadMultiple($mids);
    foreach ($links as $link) {
        $link->delete();
    }
    echo "Deleted " . count($mids) . " existing links in social-icons menu.\n";
}

// Add verified links
$links_to_add = [
    ['title' => 'Facebook', 'uri' => 'https://facebook.com'],
    ['title' => 'Twitter', 'uri' => 'https://twitter.com/villa'],
    ['title' => 'LinkedIn', 'uri' => 'https://linkedin.com'],
    ['title' => 'Instagram', 'uri' => 'https://instagram.com'],
];

foreach ($links_to_add as $item) {
    $menu_link = MenuLinkContent::create([
        'title' => $item['title'],
        'link' => ['uri' => $item['uri']],
        'menu_name' => 'social-icons',
        'expanded' => TRUE,
    ]);
    $menu_link->save();
    echo "Added link: {$item['title']}\n";
}

echo "Visual fix complete.\n";

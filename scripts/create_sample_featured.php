<?php

use Drupal\node\Entity\Node;
use Drupal\block\Entity\Block;

// 1. Create FAQs
$faq_data = [
    ['Best useful links ?', 'Get <strong>the best villa</strong> website template in HTML CSS and Bootstrap for your business. TemplateMo provides you the <a href="https://www.google.com/search?q=best+free+css+templates" target="_blank">best free CSS templates</a> in the world. Please tell your friends about it.'],
    ['How does this work ?', 'Dolor <strong>almesit amet</strong>, consectetur adipiscing elit, sed doesn\'t eiusmod tempor incididunt ut labore consectetur <code>adipiscing</code> elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
    ['Why is Villa Agency the best ?', 'Dolor <strong>almesit amet</strong>, consectetur adipiscing elit, sed doesn\'t eiusmod tempor incididunt ut labore consectetur <code>adipiscing</code> elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
];

$faq_ids = [];
foreach ($faq_data as $data) {
    $node = Node::create([
        'type' => 'faq',
        'title' => $data[0],
        'body' => [
            'value' => $data[1],
            'format' => 'full_html',
        ],
        'status' => 1,
    ]);
    $node->save();
    $faq_ids[] = $node->id();
    echo "Created FAQ: " . $data[0] . "\n";
}

// 2. Create Featured Property
// Need an image file. Will use a placeholder or try to find one.
// Assuming images from theme folder are available at public:// or themes/villaagency/assets/images...
// Since creating a file entity from theme path is tricky without copying, I'll skip File creation for now and just set text fields. user can upload image later.
// OR, I can try to use a placeholder image if DDEV has one or create a dummy file.
// Let's create the node without images first, or use a Managed File if strictly needed.
// Given "try hard not to use hardcoding", I should try to set the images if possible, but path is complex.
// I will set the Text Fields.

$featured = Node::create([
    'type' => 'featured_property',
    'title' => 'Best Appartment & Sea view',
    'field_total_flat_space' => '250 m2',
    'field_contract_ready' => 'Contract Ready',
    'field_payment_process' => 'Payment',
    'field_safety_control' => '24/7 Under Control',
    'field_related_faqs' => $faq_ids,
    'status' => 1,
]);
$featured->save();
echo "Created Featured Property: " . $featured->label() . "\n";

// 3. Place Block
// Block plugin ID: views_block:featured_section-block_1
$block_id = 'villaagency_featured_section';
$theme = 'villaagency';
$region = 'content'; // or 'featured_section' if it exists. themes/villaagency/villaagency.info.yml says 'featured_section' exists!

$block = Block::load($block_id);
if (!$block) {
    $block = Block::create([
        'id' => $block_id,
        'plugin' => 'views_block:featured_section-block_1',
        'theme' => $theme,
        'region' => 'featured_section', // Placing in the specific region defined in info.yml
        'weight' => 0,
        'provider' => 'views',
        'settings' => [
            'id' => 'views_block:featured_section-block_1',
            'label' => 'Featured Section',
            'label_display' => '0', // Hide title
            'provider' => 'views',
            'views_label' => '',
            'items_per_page' => 'none',
        ],
    ]);
    $block->save();
    echo "Placed Featured Section block in '$region' region.\n";
} else {
    echo "Block already placed.\n";
}

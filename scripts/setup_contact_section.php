<?php

use Drupal\block_content\Entity\BlockContentType;
use Drupal\block\Entity\Block;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;
use Drupal\block_content\Entity\BlockContent;

// 1. Create Block Type
if (!BlockContentType::load('contact_section')) {
    BlockContentType::create([
        'id' => 'contact_section',
        'label' => 'Contact Section',
        'revision' => FALSE,
    ])->save();
    echo "Created Block Type: Contact Section.\n";
}

// 2. Add Fields
function create_field($entity_type, $bundle, $name, $type, $label, $cardinality = 1)
{
    if (!FieldStorageConfig::loadByName($entity_type, $name)) {
        FieldStorageConfig::create([
            'field_name' => $name,
            'entity_type' => $entity_type,
            'type' => $type,
            'cardinality' => $cardinality,
        ])->save();
    }
    if (!FieldConfig::loadByName($entity_type, $bundle, $name)) {
        FieldConfig::create([
            'field_name' => $name,
            'entity_type' => $entity_type,
            'bundle' => $bundle,
            'label' => $label,
        ])->save();

        $widget = ($type == 'string_long' || $type == 'text_long') ? 'string_textarea' : 'string_textfield';
        if ($type == 'image')
            $widget = 'image_image';

        \Drupal::service('entity_display.repository')->getFormDisplay($entity_type, $bundle)
            ->setComponent($name, ['type' => $widget])
            ->save();
    }
}

create_field('block_content', 'contact_section', 'field_map_iframe', 'string_long', 'Map Iframe');
create_field('block_content', 'contact_section', 'field_phone', 'string', 'Phone Number');
create_field('block_content', 'contact_section', 'field_email', 'string', 'Email Address');
create_field('block_content', 'contact_section', 'field_contact_bg_image', 'image', 'Background Image');

// 3. Create Content
$iframe_html = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>';

$source_dir_internal = '/var/www/html/design/VillaAgencyProject/VillaAgencyProject_assets_all_the_things/VillaAgency-1.0.0/assets/images';
$bg_image_file = NULL;
if (file_exists("$source_dir_internal/contact-bg.jpg")) {
    $file_data = file_get_contents("$source_dir_internal/contact-bg.jpg");
    $bg_image_file = \Drupal::service('file.repository')->writeData($file_data, "public://contact-bg.jpg", \Drupal\Core\File\FileSystemInterface::EXISTS_REPLACE);
}

// Upload icons to be safe, though template might source them from theme.
// User mentioned `phone-icon.png` and `email-icon.png`. They are likely static theme assets.
// But I'll ensure they are available in public files if needed? No, I'll use theme path in template.

$existing = \Drupal::entityQuery('block_content')
    ->condition('type', 'contact_section')
    ->accessCheck(FALSE)
    ->execute();

if (empty($existing)) {
    $block_content = BlockContent::create([
        'type' => 'contact_section',
        'info' => 'Homepage Contact Section',
        'field_map_iframe' => $iframe_html,
        'field_phone' => '010-020-0340',
        'field_email' => 'info@villa.co',
    ]);
    if ($bg_image_file) {
        $block_content->set('field_contact_bg_image', ['target_id' => $bg_image_file->id(), 'alt' => 'Contact Background']);
    }
    $block_content->save();
    echo "Created Contact content.\n";

    // 4. Place Block
    $uuid = $block_content->uuid();
    $block = Block::create([
        'id' => 'villaagency_contact_section',
        'plugin' => 'block_content:' . $uuid,
        'theme' => 'villaagency',
        'region' => 'contact_section',
        'weight' => 0,
        'provider' => 'block_content',
        'settings' => [
            'label' => 'Contact Section',
            'label_display' => '0',
        ],
    ]);
    $block->save();
    echo "Placed Contact Section block.\n";
} else {
    echo "Contact Section already exists.\n";
}

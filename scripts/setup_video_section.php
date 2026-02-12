<?php

use Drupal\block_content\Entity\BlockContentType;
use Drupal\block\Entity\Block;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;
use Drupal\block_content\Entity\BlockContent;
use Drupal\file\Entity\File;

// 1. Create Block Content Type
$block_type = BlockContentType::load('video_section');
if (!$block_type) {
    $block_type = BlockContentType::create([
        'id' => 'video_section',
        'label' => 'Video Section',
        'revision' => FALSE,
    ]);
    $block_type->save();
    echo "Created Block Content Type: Video Section.\n";
}

// 2. Add Fields
function create_field_if_missing($entity_type, $bundle, $field_name, $field_type, $label, $cardinality = 1, $settings = [])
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

        // Form Display
        $form_display = \Drupal::service('entity_display.repository')->getFormDisplay($entity_type, $bundle);
        $form_display->setComponent($field_name, ['type' => $settings['widget'] ?? 'string_textfield'])->save();

        echo "Created field $field_name.\n";
    }
}

// Subtitle
create_field_if_missing('block_content', 'video_section', 'field_subtitle', 'string', 'Subtitle', 1);
// Title
create_field_if_missing('block_content', 'video_section', 'field_title', 'string', 'Title', 1);
// Background Image
create_field_if_missing('block_content', 'video_section', 'field_background_image', 'image', 'Background Image', 1, [
    'widget' => 'image_image',
]);
// Video Thumbnail (Frame)
create_field_if_missing('block_content', 'video_section', 'field_video_thumbnail', 'image', 'Video Thumbnail', 1, [
    'widget' => 'image_image',
]);
// Video URL
create_field_if_missing('block_content', 'video_section', 'field_video_url', 'link', 'Video URL', 1, [
    'widget' => 'link_default',
]);


// 3. Create Block Content
// Upload Images
$source_dir_internal = '/var/www/html/design/VillaAgencyProject/VillaAgencyProject_assets_all_the_things/VillaAgency-1.0.0/assets/images';

function upload_file($filename, $source_dir)
{
    if (file_exists("$source_dir/$filename")) {
        $data = file_get_contents("$source_dir/$filename");
        return \Drupal::service('file.repository')->writeData($data, "public://$filename", \Drupal\Core\File\FileSystemInterface::EXISTS_REPLACE);
    }
    return NULL;
}

$bg_file = upload_file('video-bg.jpg', $source_dir_internal);
$frame_file = upload_file('video-frame.jpg', $source_dir_internal);

$existing_blocks = \Drupal::entityQuery('block_content')
    ->condition('type', 'video_section')
    ->condition('info', 'Homepage Main Video') // info is the block admin title
    ->accessCheck(FALSE)
    ->execute();

if (empty($existing_blocks)) {
    $block_content = BlockContent::create([
        'type' => 'video_section',
        'info' => 'Homepage Main Video',
        'field_subtitle' => '| Video View',
        'field_title' => 'Get Closer View & Different Feeling',
        'field_video_url' => ['uri' => 'https://youtube.com', 'title' => 'Watch Video'],
    ]);

    if ($bg_file) {
        $block_content->set('field_background_image', ['target_id' => $bg_file->id(), 'alt' => 'Video Background']);
    }
    if ($frame_file) {
        $block_content->set('field_video_thumbnail', ['target_id' => $frame_file->id(), 'alt' => 'Video Frame']);
    }

    $block_content->save();
    echo "Created Video Section Block Content.\n";
    $uuid = $block_content->uuid();

    // 4. Place Block
    $block_plugin_id = 'block_content:' . $uuid;
    $theme = 'villaagency';
    $region = 'video_section';

    $block = Block::load('villaagency_video_section');
    if (!$block) {
        $block = Block::create([
            'id' => 'villaagency_video_section',
            'plugin' => $block_plugin_id,
            'theme' => $theme,
            'region' => $region,
            'weight' => 0,
            'provider' => 'block_content',
            'settings' => [
                'label' => 'Video Section',
                'label_display' => '0',
            ],
        ]);
        $block->save();
        echo "Placed Video Section block in '$region'.\n";
    }

} else {
    echo "Video Section Block Content already exists.\n";
}

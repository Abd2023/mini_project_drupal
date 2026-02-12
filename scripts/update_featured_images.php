<?php

use Drupal\node\Entity\Node;
use Drupal\file\Entity\File;

// Paths
// Inside DDEV, the project root is /var/www/html
// The design folder is at /var/www/html/design
$source_dir = '/var/www/html/design/VillaAgencyProject/VillaAgencyProject_assets_all_the_things/VillaAgency-1.0.0/assets/images';
$featured_img_name = 'featured.jpg';
$featured_icon_name = 'featured-icon.png';

// Function to create file entity
function create_file_entity($source_path, $filename)
{
    $file_data = file_get_contents($source_path);
    $file = \Drupal::service('file.repository')->writeData($file_data, "public://$filename", \Drupal\Core\File\FileSystemInterface::EXISTS_REPLACE);
    return $file;
}

// 1. Get the Node
$query = \Drupal::entityQuery('node')
    ->condition('type', 'featured_property')
    ->condition('title', 'Best Appartment & Sea view')
    ->accessCheck(FALSE);
$nids = $query->execute();

if (empty($nids)) {
    echo "Node not found.\n";
    exit;
}

$node = Node::load(reset($nids));

// 2. Upload and Attach Featured Image
if (file_exists("$source_dir/$featured_img_name")) {
    $file_img = create_file_entity("$source_dir/$featured_img_name", $featured_img_name);
    $node->set('field_featured_image', [
        'target_id' => $file_img->id(),
        'alt' => 'Featured Apartment',
    ]);
    echo "Attached Featured Image.\n";
} else {
    echo "Source image not found: $source_dir/$featured_img_name\n";
}

// 3. Upload and Attach Featured Icon
if (file_exists("$source_dir/$featured_icon_name")) {
    $file_icon = create_file_entity("$source_dir/$featured_icon_name", $featured_icon_name);
    $node->set('field_featured_icon', [
        'target_id' => $file_icon->id(),
        'alt' => 'Featured Icon',
    ]);
    echo "Attached Featured Icon.\n";
} else {
    echo "Source icon not found: $source_dir/$featured_icon_name\n";
}

$node->save();
echo "Node updated.\n";

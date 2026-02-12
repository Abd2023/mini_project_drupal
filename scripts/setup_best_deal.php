<?php

use Drupal\node\Entity\Node;
use Drupal\taxonomy\Entity\Term;
use Drupal\views\Entity\View;
use Drupal\field\Entity\FieldConfig;
use Drupal\file\Entity\File;

// 1. Identify Target Vocabulary for field_type
$field_config = FieldConfig::loadByName('node', 'best_deal', 'field_type');
if (!$field_config) {
    die("Error: Field 'field_type' not found on 'best_deal' content type.\n");
}
$handler_settings = $field_config->getSetting('handler_settings');
$target_bundles = $handler_settings['target_bundles'] ?? [];
$vocab = reset($target_bundles); // Get the first allowed vocabulary
if (!$vocab) {
    // If no specific bundle is set, maybe it allows all? Check handler.
    // Assuming 'tags' or 'properties' if not set.
    // Let's create a 'property_type' vocabulary if needed or use 'tags'.
    $vocab = 'tags';
    echo "Warning: No target bundle found for field_type. Defaulting to 'tags'.\n";
} else {
    echo "Identified Vocabulary: $vocab\n";
}

// 2. Create Terms
$terms_data = ['Appartment', 'Villa House', 'Penthouse'];
$term_entities = [];

foreach ($terms_data as $name) {
    $existing = \Drupal::entityQuery('taxonomy_term')
        ->condition('vid', $vocab)
        ->condition('name', $name)
        ->accessCheck(FALSE)
        ->execute();

    if ($existing) {
        $term = Term::load(reset($existing));
    } else {
        $term = Term::create([
            'vid' => $vocab,
            'name' => $name,
        ]);
        $term->save();
        echo "Created Term: $name\n";
    }
    $term_entities[$name] = $term->id();
}

// 3. Create Nodes
$nodes_data = [
    'Appartment' => [
        'title' => 'Best Appartment Deal',
        'space' => '185 m2',
        'floor' => '26th',
        'rooms' => '4',
        'parking' => TRUE,
        'payment' => 'Bank',
        'image' => 'deal-01.jpg',
        'body' => "Extra Info About Property\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit...",
    ],
    'Villa House' => [
        'title' => 'Best Villa Deal',
        'space' => '250 m2',
        'floor' => '26th',
        'rooms' => '5',
        'parking' => TRUE,
        'payment' => 'Bank',
        'image' => 'deal-02.jpg',
        'body' => "Detail Info About Villa\n\nSwag fanny pack lyft blog twee...",
    ],
    'Penthouse' => [
        'title' => 'Best Penthouse Deal',
        'space' => '320 m2',
        'floor' => '34th',
        'rooms' => '6',
        'parking' => TRUE,
        'payment' => 'Bank',
        'image' => 'deal-03.jpg',
        'body' => "Extra Info About Penthouse\n\nSwag fanny pack lyft blog twee...",
    ],
];

$source_dir_internal = '/var/www/html/design/VillaAgencyProject/VillaAgencyProject_assets_all_the_things/VillaAgency-1.0.0/assets/images';

foreach ($nodes_data as $type_name => $data) {
    // Upload Image
    $image_file = NULL;
    if (file_exists("$source_dir_internal/{$data['image']}")) {
        $file_data = file_get_contents("$source_dir_internal/{$data['image']}");
        $image_file = \Drupal::service('file.repository')->writeData($file_data, "public://{$data['image']}", \Drupal\Core\File\FileSystemInterface::EXISTS_REPLACE);
    }

    $existing_node = \Drupal::entityQuery('node')
        ->condition('type', 'best_deal')
        ->condition('title', $data['title'])
        ->accessCheck(FALSE)
        ->execute();

    if (empty($existing_node)) {
        $node = Node::create([
            'type' => 'best_deal',
            'title' => $data['title'],
            'field_type' => ['target_id' => $term_entities[$type_name]],
            'field_total_flat_space' => $data['space'],
            'field_floor_number' => $data['floor'],
            'field_number_of_rooms' => $data['rooms'],
            'field_parking_available' => $data['parking'],
            'field_payment_process' => $data['payment'],
            'body' => ['value' => $data['body'], 'format' => 'full_html'],
        ]);
        if ($image_file) {
            $node->set('field_deal_image', ['target_id' => $image_file->id(), 'alt' => $data['title']]);
        }
        $node->save();
        echo "Created Node: {$data['title']}\n";
    } else {
        echo "Node {$data['title']} already exists.\n";
    }
}

// 4. Create View Block 'best_deal'
// NOTE: View creation via API is complex. Usually easier to import config.
// I will create a View via config import for stability.
// SEE NEXT STEP: I will write 'views.view.best_deal.yml' to config/sync and import it.

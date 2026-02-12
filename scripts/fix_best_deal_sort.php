<?php

use Drupal\views\Entity\View;

$view = View::load('best_deal');
if ($view) {
    $display = &$view->getDisplay('default');
    $display['display_options']['sorts']['created']['order'] = 'ASC';
    $view->save();
    echo "Updated Best Deal View sort order to ASC.\n";
}

<?php

namespace Drupal\villa_agency\Plugin\views\style;

use Drupal\Core\Form\FormStateInterface;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * Style plugin to render rows as a Main Banner slider.
 *
 * @ViewsStyle(
 *   id = "villa_agency_main_banner",
 *   title = @Translation("Villa Agency Main Banner"),
 *   help = @Translation("Displays rows in the Villa Agency Main Banner slider format."),
 *   theme = "views_style_villa_agency_main_banner",
 *   display_types = {"normal"}
 * )
 */
class MainBanner extends StylePluginBase {

  /**
   * {@inheritdoc}
   */
  protected $usesRowPlugin = TRUE;

}

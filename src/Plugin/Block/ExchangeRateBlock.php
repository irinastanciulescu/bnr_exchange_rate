<?php

namespace Drupal\bnr_exchange_rate\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a 'BNR Exchange Rate' block.
 *
 * @Block(
 * id = "bnr_exchange_rate_block",
 * admin_label = @Translation("BNR Exchange Rate"),
 * category = @Translation("Custom")
 * )
 */
class ExchangeRateBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'displayed_currencies' => ['EUR' => 'EUR'],
    ];
  }

  /**
   * {@inheritdoc}
   * Generates settings form for currency selection.
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $config = \Drupal::config('bnr_exchange_rate.settings');
    $rates = $config->get('exchange_rates') ?: [];
    $options = array_combine(array_keys($rates), array_keys($rates));

    $form['displayed_currencies'] = [
      '#type' => 'checkboxes',
      '#title' => $this->t('Currencies to display'),
      '#options' => $options,
      '#default_value' => $this->getConfiguration()['displayed_currencies'],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    $this->setConfigurationValue('displayed_currencies', $form_state->getValue('displayed_currencies'));
  }

  /**
   * {@inheritdoc}
   * Renders the currency list and handles cache dependencies.
   */
  public function build() {
    $config = \Drupal::config('bnr_exchange_rate.settings');
    $all_rates = $config->get('exchange_rates') ?: [];
    $selected = array_filter($this->getConfiguration()['displayed_currencies']);
    $last_update = $config->get('last_update_date');

    $items = [];
    foreach ($selected as $code) {
      if (isset($all_rates[$code])) {
        $items[] = "$code: " . $all_rates[$code] . " RON";
      }
    }

    return [
      '#theme' => 'item_list',
      '#title' => $this->t('BNR Rates (Updated: @date)', ['@date' => $last_update]),
      '#items' => $items,
      '#cache' => [
        'tags' => ['config:bnr_exchange_rate.settings'],
      ],
    ];
  }
}

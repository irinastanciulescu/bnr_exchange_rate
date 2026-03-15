<?php

namespace Drupal\bnr_exchange_rate\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * @Block(
 * id = "bnr_exchange_rate_block",
 * admin_label = @Translation("BNR Exchange Rate"),
 * category = @Translation("Custom")
 * )
 */
class ExchangeRateBlock extends BlockBase {

  public function defaultConfiguration() {
    return [
      'displayed_currencies' => ['EUR', 'USD', 'GBP'],
    ] + parent::defaultConfiguration();
  }

  public function blockForm($form, FormStateInterface $form_state) {
    $config = \Drupal::config('bnr_exchange_rate.settings');
    $exchange_rates = $config->get('exchange_rates') ?: [];
    
    $available_currencies = [];
    foreach (array_keys($exchange_rates) as $currency_code) {
      $available_currencies[$currency_code] = $currency_code;
    }

    if (empty($available_currencies)) {
      $available_currencies = ['EUR' => 'EUR', 'USD' => 'USD', 'GBP' => 'GBP'];
    }

    $form['displayed_currencies'] = [
      '#type' => 'checkboxes',
      '#title' => $this->t('Currencies to display'),
      '#options' => $available_currencies,
      '#default_value' => $this->getConfiguration()['displayed_currencies'],
    ];

    return $form;
  }

  public function blockSubmit($form, FormStateInterface $form_state) {
    $this->configuration['displayed_currencies'] = array_filter($form_state->getValue('displayed_currencies'));
  }

  public function build() {
    $config = \Drupal::config('bnr_exchange_rate.settings');
    $exchange_rates = $config->get('exchange_rates') ?: [];
    $last_update_date = $config->get('last_update_date') ?: $this->t('N/A');
    $configured_currencies = $this->getConfiguration()['displayed_currencies'];

    $rendered_items = [];
    foreach ($configured_currencies as $currency_code) {
      if (isset($exchange_rates[$currency_code])) {
        $rendered_items[] = "$currency_code: {$exchange_rates[$currency_code]} RON";
      }
    }

    if (empty($rendered_items)) {
      return ['#markup' => $this->t('Exchange rates unavailable. Run cron.')];
    }

    return [
      '#theme' => 'item_list',
      '#title' => $this->t('Exchange Rates (Updated: @date)', ['@date' => $last_update_date]),
      '#items' => $rendered_items,
    ];
  }

  public function getCacheTags() {
    return ['config:bnr_exchange_rate.settings'];
  }
}

<?php

namespace Drupal\bnr_exchange_rate\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class ExchangeRateSettingsForm extends ConfigFormBase {

  protected function getEditableConfigNames() {
    return ['bnr_exchange_rate.settings'];
  }

  public function getFormId() {
    return 'bnr_exchange_rate_settings_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('bnr_exchange_rate.settings');

    $form['api_url'] = [
      '#type' => 'url',
      '#title' => $this->t('BNR API Source URL (XML)'),
      '#default_value' => $config->get('api_url') ?: 'https://www.bnr.ro/nbrfxrates.xml',
      '#required' => TRUE,
    ];

    $last_update_date = $config->get('last_update_date') ?: $this->t('No updates yet');
    $exchange_rates = $config->get('exchange_rates') ?: [];
    
    $formatted_rates = [];
    foreach ($exchange_rates as $currency => $rate_value) {
      $formatted_rates[] = "$currency: $rate_value RON";
    }

    $form['local_data_status'] = [
      '#type' => 'details',
      '#title' => $this->t('Currently Saved Data Status'),
      '#open' => TRUE,
    ];

    $form['local_data_status']['info'] = [
      '#markup' => '<p><strong>' . $this->t('Last update:') . '</strong> ' . $last_update_date . '</p>' .
                   '<p><strong>' . $this->t('Rates:') . '</strong> ' . implode(', ', $formatted_rates) . '</p>',
    ];

    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('bnr_exchange_rate.settings')
      ->set('api_url', $form_state->getValue('api_url'))
      ->save();

    parent::submitForm($form, $form_state);
  }
}

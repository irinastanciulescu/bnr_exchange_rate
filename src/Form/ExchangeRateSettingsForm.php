<?php

namespace Drupal\bnr_exchange_rate\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configures BNR Exchange Rate settings.
 */
class ExchangeRateSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['bnr_exchange_rate.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'bnr_exchange_rate_settings_form';
  }

  /**
   * {@inheritdoc}
   * Builds the configuration form for API URL and data preview.
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('bnr_exchange_rate.settings');

    $form['api_url'] = [
      '#type' => 'textfield',
      '#title' => $this->t('BNR XML Source URL'),
      '#default_value' => $config->get('api_url') ?: 'https://www.bnr.ro/nbrfxrates.xml',
      '#required' => TRUE,
    ];

    // Read-only view of the currently stored rates.
    $form['current_data'] = [
      '#type' => 'details',
      '#title' => $this->t('Current Stored Data'),
      '#open' => TRUE,
      '#markup' => '<p><strong>' . $this->t('Last Update:') . '</strong> ' . 
                   ($config->get('last_update_date') ?: $this->t('N/A')) . '</p>',
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('bnr_exchange_rate.settings')
      ->set('api_url', $form_state->getValue('api_url'))
      ->save();

    parent::submitForm($form, $form_state);
  }
}

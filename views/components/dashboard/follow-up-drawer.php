<?php

/**
 * Component: Follow-up drawer
 * Purpose: Show history and record the outcome or refill decision for one follow-up.
 * Structure: Shared drawer with the record body, open record actions and completed refill controls.
 * Data: item (formatted follow-up), follow_ups (state with history, config, token and queue URL).
 */
$config     = $follow_ups['config'];
$form_id    = $item['drawer_id'] . '-form';
$record     = $item['record'];
$is_open    = $record['outcome'] === '';
$has_refill = $item['refill_href'] !== '' || $item['refill_order']['href'] !== '';
?>
<?php component('drawer', [
  'id'          => $item['drawer_id'],
  'title'       => $item['patient']['name'],
  'description' => $record['id'] . ' · ' . $item['team']['label'] . ' follow-up',
  'content'     => static function () use ($item, $follow_ups, $config, $form_id): void {
    component('dashboard/follow-up-record', [
      'item'    => $item,
      'history' => ($follow_ups['history'])($item['record']),
      'config'  => $config,
      'token'   => $follow_ups['token'],
      'action'  => $follow_ups['queue_url'],
      'form_id' => $form_id,
    ]);
  },
  'actions'     => $is_open ? static function () use ($item, $form_id): void {
    component('button', [
      'label'         => 'WhatsApp',
      'href'          => $item['whatsapp_href'],
      'color'         => 'default',
      'icon'          => 'whatsapp-line',
      'icon_position' => 'start',
    ]);
    component('button', [
      'label'   => $item['is_request'] ? 'Save Decision' : 'Save Follow-up',
      'element' => 'button',
      'type'    => 'submit',
      'color'   => 'primary',
      'form'    => $form_id,
    ]);
  } : ($has_refill ? static function () use ($item): void {
    if ($item['refill_href'] !== '') {
      component('button', [
        'label'         => 'Send Refill Link',
        'href'          => $item['refill_href'],
        'color'         => 'default',
        'size'          => 'small',
        'icon'          => 'whatsapp-line',
        'icon_position' => 'start',
      ]);
    }
    component('dashboard/follow-up-refill-order', ['item' => $item]);
  } : null),
]); ?>

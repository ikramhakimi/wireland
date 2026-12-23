<?php

/**
 * Component: Input group
 * Purpose: Text input with optional affixes, dropdown, and submit button in one shared outline.
 * Structure: Label, shared field outline with input and optional controls, helper, error.
 * Data: id, label, name, value, placeholder, before, after, helper, error, inputmode,
 *       disabled, readonly, required, button_label, select (id, label, name, value, options).
 *       label_hidden keeps the label available to screen readers.
 *       variant (finder) uses a search input and a left submit icon. Size is default (40px) or small (32px); small groups use xs (28px) submit buttons.
 *       tone (default, inverse) — inverse is finder-only, for a dark surface (e.g. tone-900).
 *       Affix IDs are {id}-before and {id}-after.
 *       button_label defaults to Search for Finder and plain groups. Other groups omit it by default.
 *       Pass an empty button_label to omit it. Submit buttons require a surrounding form.
 *       Affixes are plain text and are included in the input's accessible description.
 */
$id           = $id ?? '';
$label        = $label ?? '';
$name         = $name ?? '';
$value        = $value ?? '';
$placeholder  = $placeholder ?? '';
$before       = $before ?? '';
$after        = $after ?? '';
$helper       = $helper ?? '';
$error        = $error ?? '';
$inputmode    = $inputmode ?? '';
$disabled     = $disabled ?? false;
$readonly     = $readonly ?? false;
$required     = $required ?? false;
$select       = $select ?? null;
$finder       = ($variant ?? '') === 'finder';
$small        = ($size ?? '') === 'small';
$finder_small = $finder && $small;
$inverse      = $finder && ($tone ?? '') === 'inverse';
$text_muted   = $inverse ? 'color-invert-muted' : 'color-muted';
$control_tone = $inverse
  ? 'color-invert-strong placeholder:color-invert-muted disabled:color-invert-muted'
  : 'color-strong placeholder:color-muted disabled:color-muted';
$outline_tone = $inverse
  ? 'border-tone-700 bg-surface-inverse
      focus-within:border-primary-inverse focus-within:ring-2 focus-within:ring-primary-inverse/40
      data-[disabled=true]:border-line-inverse data-[disabled=true]:bg-surface-inverse-strong
      data-[readonly=true]:bg-surface-inverse-strong'
  : 'focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/40
      data-[disabled=true]:border-line data-[disabled=true]:bg-surface-muted data-[readonly=true]:bg-surface-muted';
$button_label = $button_label ?? ($finder || ($before === '' && $after === '' && $select === null) ? 'Search' : '');
$input_type   = $finder ? 'search' : 'text';
$has_button   = $button_label !== '';
$outline_size = $finder ? ($small ? 'h-8 px-2' : 'h-10 px-4')
  : ($small ? 'h-8 ' . ($has_button ? 'p-px' : 'px-3 py-px') : 'h-10 ' . ($has_button ? 'p-0.75' : 'px-4 py-px'));
$control_size = $finder ? ($small ? 'h-8' : 'h-10')
  : ($small ? 'h-7' . ($has_button ? ' px-2' : '') : ($has_button ? 'h-8 px-3' : 'h-9'));
$select_size  = $finder_small ? 'h-8' : ($small ? 'h-7' : (!$finder && $has_button ? 'h-8' : 'h-9'));
$button       = [
  'label'    => $button_label,
  'element'  => 'button',
  'type'     => 'submit',
  'size'     => $small ? 'xs' : 'small',
  'disabled' => $disabled || $readonly,
];
$described_by = trim(
  ($before !== '' ? $id . '-before ' : '') . ($after !== '' ? $id . '-after ' : '')
  . ($helper !== '' ? $id . '-help ' : '') . ($error !== '' ? $id . '-error' : '')
);

if ($id === '' || $label === '') {
  return;
}

?>
<div class="field input-group min-w-0">
  <label for="<?= e($id); ?>" class="field-label<?= !empty($label_hidden) ? ' sr-only' : ''; ?>">
    <?= e($label); ?>
    <?php if ($required): ?><span class="field-required">Required</span><?php endif; ?>
  </label>
  <div data-disabled="<?= $disabled ? 'true' : 'false'; ?>" data-readonly="<?= $readonly ? 'true' : 'false'; ?>"
    <?php if ($error !== ''): ?>aria-invalid="true"<?php endif; ?>
    class="input-group-outline field-control flex items-center <?= $finder ? 'gap-2' : 'gap-0.5'; ?> min-w-0 <?= e($outline_size); ?>
      <?= $outline_tone; ?>">
    <?php if ($finder && $button_label !== ''): ?>
      <button type="submit" aria-label="<?= e($button_label); ?>" <?= $disabled || $readonly ? 'disabled' : ''; ?>
        class="input-group-search flex shrink-0 items-center <?= $text_muted; ?>">
        <?php svg('search-line', $finder_small ? 'size-4' : 'size-5'); ?>
      </button>
    <?php endif; ?>
    <?php if ($before !== ''): ?>
      <span id="<?= e($id); ?>-before" class="input-group-text shrink-0 text-sm <?= $text_muted; ?>"><?= e($before); ?></span>
    <?php endif; ?>
    <input id="<?= e($id); ?>" type="<?= e($input_type); ?>" value="<?= e($value); ?>"
      <?php if ($name !== ''): ?>name="<?= e($name); ?>"<?php endif; ?>
      <?php if ($placeholder !== ''): ?>placeholder="<?= e($placeholder); ?>"<?php endif; ?>
      <?php if ($inputmode !== ''): ?>inputmode="<?= e($inputmode); ?>"<?php endif; ?>
      <?php if ($disabled): ?>disabled<?php endif; ?>
      <?php if ($readonly): ?>readonly<?php endif; ?>
      <?php if ($required): ?>required<?php endif; ?>
      <?php if ($described_by !== ''): ?>aria-describedby="<?= e($described_by); ?>"<?php endif; ?>
      <?php if ($error !== ''): ?>aria-invalid="true"<?php endif; ?>
      class="input-group-control flex-1 min-w-0 w-full <?= e($control_size); ?> font-normal border-0 bg-transparent <?= $control_tone; ?>
        focus:outline-none disabled:cursor-not-allowed">
    <?php if ($after !== ''): ?>
      <span id="<?= e($id); ?>-after" class="input-group-text shrink-0 text-sm <?= $text_muted; ?> tabular-nums"><?= e($after); ?></span>
    <?php endif; ?>
    <?php if ($select !== null): ?>
      <div class="input-group-select relative shrink-0">
        <label for="<?= e($select['id']); ?>" class="input-group-label sr-only"><?= e($select['label']); ?></label>
        <select id="<?= e($select['id']); ?>" name="<?= e($select['name']); ?>"
          <?php if ($disabled || $readonly): ?>disabled<?php endif; ?>
          class="input-group-select-control <?= $select_size; ?> max-w-32 pe-6 text-right text-sm border-0 bg-transparent <?= $control_tone; ?> appearance-none
            focus:outline-none disabled:cursor-not-allowed">
          <?php foreach ($select['options'] as $option): ?>
            <option value="<?= e($option['value']); ?>" <?= (string) ($select['value'] ?? '') === (string) $option['value'] ? 'selected' : ''; ?>>
              <?= e($option['label']); ?>
            </option>
          <?php endforeach; ?>
        </select>
        <span aria-hidden="true" class="input-group-select-icon absolute inset-y-0 end-0 flex items-center pointer-events-none">
          <?php svg('arrow-down-s-line', 'input-group-icon size-4'); ?>
        </span>
      </div>
    <?php endif; ?>
    <?php if (!$finder && $button_label !== ''): ?>
      <?php component('button', $button); ?>
    <?php endif; ?>
  </div>
  <?php if ($helper !== ''): ?><p id="<?= e($id); ?>-help" class="field-help"><?= e($helper); ?></p><?php endif; ?>
  <?php if ($error !== ''): ?><p id="<?= e($id); ?>-error" class="field-help field-error"><?= e($error); ?></p><?php endif; ?>
</div>

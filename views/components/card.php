<?php

/**
 * Component: Card
 * Purpose: Shared card shell with callback slots; no output buffering.
 * Structure: Optional header, content, optional actions.
 * Data: title, description (requires title), header_number, header_icon (optional SVG name), content (callable), actions (callable or null),
 *       content_wrap (bool, default true), content_flush (bool, default false),
 *       actions_flush (bool, default false), actions_border (bool, default true),
 *       size ('default' 24px padding, 'medium' 20px padding for form sections,
 *       'compact' 16px padding for dense dashboard columns),
 *       radius ('default' rounded-panel | 'small' rounded-control, e.g. cards in the staff record),
 *       class (additional descriptive/utility classes; the card is flat, add 'shadow-raised' to lift it).
 *       Set content_wrap to false when the content callback supplies its own layout wrapper and padding.
 *       Omit actions or pass null when there is no action content; supplied callbacks render their own markup.
 *       Set actions_flush for a single full-width action; put its padding on the link/button.
 *       Multiple actions use the default padded wrapper with gap-2.
 *       Escape dynamic values inside callbacks with e(...).
 */
$title          = $title ?? '';
$description    = $description ?? '';
$header_number  = $header_number ?? '';
$header_icon    = $header_icon ?? '';
$content        = $content ?? null;
$actions        = $actions ?? null;
$content_wrap   = $content_wrap ?? true;
$content_flush  = $content_flush ?? false;
$actions_flush  = $actions_flush ?? false;
$actions_border = $actions_border ?? true;
$size           = $size ?? 'default';
$class          = $class ?? '';
$padding_sizes  = [
  'default' => ['header' => 'px-6 pt-6', 'body' => 'p-6'],
  'medium'  => ['header' => 'px-5 pt-5', 'body' => 'p-5'],
  'compact' => ['header' => 'px-4 pt-4', 'body' => 'p-4'],
];
$padding        = $padding_sizes[$size] ?? $padding_sizes['default'];
$radius_class   = ($radius ?? 'default') === 'small' ? 'rounded-control' : 'rounded-panel';

?>
<article class="card <?= e($class); ?> flex flex-col min-w-0 ring-1 ring-line <?= $radius_class; ?> bg-surface">
  <?php if ($title !== ''): ?>
    <header class="card-header flex <?= ($header_number !== '' || $header_icon !== '') ? 'items-center gap-3' : 'flex-col gap-1'; ?> <?= $padding['header']; ?>">
      <?php if ($header_number !== '' || $header_icon !== ''): ?>
        <span class="<?= $header_icon !== '' ? 'card-icon' : 'card-number'; ?> flex shrink-0 items-center justify-center size-12 font-medium bg-tone-200 color-strong rounded-control">
          <?php if ($header_icon !== ''): ?>
            <?php svg($header_icon, 'card-glyph size-6 color-muted'); ?>
          <?php else: ?>
            <?= e($header_number); ?>
          <?php endif; ?>
        </span>
        <div class="card-heading flex flex-col min-w-0">
      <?php endif; ?>
      <h3 class="card-title text-base font-medium color-strong"><?= e($title); ?></h3>
      <?php if ($description !== ''): ?>
        <p class="card-description text-sm leading-relaxed text-pretty color-muted"><?= e($description); ?></p>
      <?php endif; ?>
      <?php if ($header_number !== '' || $header_icon !== ''): ?>
        </div>
      <?php endif; ?>
    </header>
  <?php endif; ?>
  <?php if ($content_wrap): ?>
    <div class="card-content flex-1 <?= $content_flush ? '' : $padding['body']; ?>">
      <?php if (is_callable($content)): ?>
        <?php $content(); ?>
      <?php endif; ?>
    </div>
  <?php elseif (is_callable($content)): ?>
    <?php $content(); ?>
  <?php endif; ?>
  <?php if (is_callable($actions)): ?>
    <div class="card-actions <?= $actions_border ? 'border-t border-line-subtle' : ''; ?> <?= $actions_flush ? '' : 'flex flex-wrap items-center gap-2 ' . $padding['body']; ?>">
      <?php $actions(); ?>
    </div>
  <?php endif; ?>
</article>

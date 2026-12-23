<?php

/**
 * Component: Form Section
 * Purpose: One labelled group of form fields. From lg, the heading and description take the first third
 *          and the fields take the remaining two thirds; below lg they stack.
 * Structure: section > header (title, optional description) + body (content callback).
 * Data: id (required; the title gets "<id>-title" for aria-labelledby), title, description (optional),
 *       content (callable that renders the fields; wrap them in a `form-fields` grid),
 *       class (additional descriptive/utility classes).
 *       Group several sections in a card with `form-sections grid min-w-0 divide-y divide-line`
 *       and pass the card `'content_wrap' => false`; each section supplies its own p-5 padding.
 *       Escape dynamic values inside callbacks with e(...).
 */
$id          = $id ?? '';
$title       = $title ?? '';
$description = $description ?? '';
$content     = $content ?? null;
$class       = $class ?? '';
$title_id    = $id . '-title';

?>
<section id="<?= e($id); ?>" aria-labelledby="<?= e($title_id); ?>"
  class="<?= e(trim('form-section ' . $class)); ?> grid min-w-0 gap-5 p-5
    lg:grid-cols-3">
  <header class="form-section-header flex flex-col gap-1 min-w-0">
    <h3 id="<?= e($title_id); ?>" class="form-section-title text-lg font-medium color-strong"><?= e($title); ?></h3>
    <?php if ($description !== ''): ?>
      <p class="form-section-description text-sm leading-normal text-pretty color-muted"><?= e($description); ?></p>
    <?php endif; ?>
  </header>
  <div class="form-section-body min-w-0 lg:col-span-2">
    <?php if (is_callable($content)): ?>
      <?php $content(); ?>
    <?php endif; ?>
  </div>
</section>

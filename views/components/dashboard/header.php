<?php

/**
 * Component: Dashboard Header
 * Purpose: Consistent page heading and navigation for dashboard pages.
 * Structure: Optional avatar beside title and description, optional button actions.
 *            Used by the design reference layout; app pages pass this config as $page_header to layout-app.php.
 * Data: title (required), title_id, title_hook, description, actions (button configs),
 *       avatar (thumbnail config, optional; e.g. a client's gender avatar).
 *       title_hook preserves page-specific JS bindings.
 */
$title        = $title ?? '';
$title_id     = $title_id ?? '';
$title_hook   = $title_hook ?? '';
$description  = $description ?? '';
$actions      = $actions ?? [];
$avatar       = $avatar ?? [];
$avatar_class = trim('dashboard-header-avatar shrink-0 ' . ($avatar['class'] ?? ''));

?>
<header class="dashboard-header min-w-0 m-4">
  <div class="dashboard-header-content flex flex-col items-start gap-4
    md:flex-row md:justify-between">
    <div class="dashboard-header-heading flex items-center gap-4 min-w-0">
      <?php if ($avatar !== []): ?>
        <?php component('thumbnail', ['class' => $avatar_class] + $avatar); ?>
      <?php endif; ?>
      <div class="dashboard-header-text min-w-0">
        <h1 <?php if ($title_id !== ''): ?>id="<?= e($title_id); ?>"<?php endif; ?>
          class="dashboard-header-title text-xl font-semibold color-strong wrap-anywhere
            <?= e($title_hook); ?>"><?= e($title); ?></h1>
        <?php if ($description !== ''): ?>
          <p class="dashboard-header-description text-base leading-normal color-muted"><?= e($description); ?></p>
        <?php endif; ?>
      </div>
    </div>
    <?php if ($actions !== []): ?>
      <div class="dashboard-header-actions flex shrink-0 flex-wrap items-center">
        <?php foreach ($actions as $action): ?>
          <?php component('button', $action); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</header>

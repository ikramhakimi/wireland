<?php

/**
 * Component: Workflow activity
 * Purpose: List recent team events for the Workflow List Activity view.
 * Structure: One section per day with a time column and the event text linking the client, or an empty state.
 * Data: days (day label => events: date, time, time_label, before, after, client: name, href), empty.
 */

?>
<?php if ($days === []): ?>
  <div class="assessments-panel rounded-panel bg-surface">
    <p class="assessments-empty p-4 text-base color-muted"><?= e($empty); ?></p>
  </div>
<?php else: ?>
  <?php foreach ($days as $day_label => $day_events): ?>
    <section class="activity-day mt-8 first:mt-0" aria-label="<?= e($day_label); ?>">
      <h2 class="activity-day-title pb-2 pt-3 text-lg font-semibold color-strong"><?= e($day_label); ?></h2>
      <ul class="activity-list divide-y divide-line rounded-panel bg-surface" role="list">
        <?php foreach ($day_events as $event): ?>
          <li class="activity-item flex gap-4 px-4 py-3 text-base">
            <?php if ($event['time'] !== ''): ?>
              <time class="activity-time w-20 shrink-0 tabular-nums color-muted"
                datetime="<?= e($event['date'] . 'T' . $event['time']); ?>"><?= e($event['time_label']); ?></time>
            <?php else: ?>
              <span class="activity-time w-20 shrink-0 color-muted" aria-hidden="true">–</span>
            <?php endif; ?>
            <p class="activity-text min-w-0 flex-1 leading-normal color-default">
              <?= e($event['before']); ?><a class="activity-client link link-subtle font-medium"
                href="<?= e($event['client']['href']); ?>"><?= e($event['client']['name']); ?></a><?= e($event['after']); ?>
            </p>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endforeach; ?>
<?php endif; ?>

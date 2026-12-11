<div class="container page">
    <a class="back-link" href="<?= e(url('/')) ?>">&larr; <?= e(t('results.back')) ?></a>

    <?php foreach ($errors as $message): ?>
        <p class="alert alert-error" role="alert"><?= e($message) ?></p>
    <?php endforeach; ?>

    <?php if ($route !== null): ?>
        <header class="results-head">
            <h1><?= e($route['origin']) ?> &rarr; <?= e($route['destination']) ?></h1>
            <p class="muted">
                <?= e(t('results.fare')) ?>: <strong><?= e(number_format((int) $route['fare'])) ?> RWF</strong>
                <?= e(t('results.per_seat')) ?> &middot; <?= (int) $route['distance_km'] ?> km
                <?php if ($agency !== ''): ?>&middot; <?= e($agency) ?><?php endif; ?>
            </p>
        </header>

        <form class="date-form" action="<?= e(url('index.php')) ?>" method="get">
            <input type="hidden" name="route" value="search">
            <input type="hidden" name="from" value="<?= e($route['origin']) ?>">
            <input type="hidden" name="to" value="<?= e($route['destination']) ?>">
            <input type="hidden" name="agency" value="<?= e($agency) ?>">
            <div>
                <label for="date"><?= e(t('results.date')) ?></label>
                <input type="date" id="date" name="date" value="<?= e($date) ?>" min="<?= e(date('Y-m-d')) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><?= e(t('results.update')) ?></button>
        </form>

        <?php if (!$departures): ?>
            <p class="alert"><?= e(t('results.none')) ?></p>
        <?php else: ?>
            <p class="notice"><?= e(t('results.hint')) ?></p>

            <?php foreach ($departures as $trip): ?>
                <?php
                $left = (int) $trip['seats_left'];
                $isClosed = !empty($trip['is_closed']);

                if ($isClosed) {
                    $seatsClass = 'seats-closed';
                    $seatsText  = t('results.closed');
                } elseif ($left <= 0) {
                    $seatsClass = 'seats-full';
                    $seatsText  = t('results.full');
                } elseif ($left <= 8) {
                    $seatsClass = 'seats-few';
                    $seatsText  = sprintf(t('results.seats_few'), $left);
                } else {
                    $seatsClass = 'seats-ok';
                    $seatsText  = sprintf(t('results.seats_ok'), $left);
                }
                ?>
                <article class="dep-card<?= $isClosed ? ' dep-card-closed' : '' ?>">
                    <div class="dep-agency">
                        <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($trip['agency'], 0, 1))) ?></span>
                        <div>
                            <strong><?= e($trip['agency']) ?></strong>
                            <div class="muted"><?= e($route['origin']) ?> &rarr; <?= e($route['destination']) ?></div>
                        </div>
                    </div>

                    <div class="dep-time">
                        <strong><?= e($trip['time']) ?></strong>
                        <div class="dep-line" aria-hidden="true">
                            <i class="dot"></i><span></span>
                            <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="13" rx="3"/><path d="M4 11h16M8 20v-3M16 20v-3"/></svg>
                            <span></span><i class="dot"></i>
                        </div>
                    </div>

                    <div class="dep-seats <?= e($seatsClass) ?>"><?= e($seatsText) ?></div>

                    <div class="dep-price">
                        <strong><?= e(number_format((int) $route['fare'])) ?> RWF</strong>
                        <span class="muted"><?= e(t('results.per_seat')) ?></span>
                    </div>

                    <?php if (!$isClosed && $left > 0): ?>
                        <a class="btn btn-primary"
                           href="<?= e(route_url('book', ['schedule' => $trip['schedule_id'], 'date' => $date])) ?>"><?= e(t('results.select')) ?></a>
                    <?php elseif (!$isClosed): ?>
                        <span class="btn btn-disabled" aria-disabled="true"><?= e(t('results.full')) ?></span>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>
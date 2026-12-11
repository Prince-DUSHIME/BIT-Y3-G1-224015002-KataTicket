<div class="container page">
    <a class="back-link"
       href="<?= e(route_url('search', ['from' => $trip['origin'], 'to' => $trip['destination'], 'date' => $date])) ?>">&larr; <?= e(t('results.back')) ?></a>

    <h1><?= e(t('book.title')) ?></h1>

    <div class="booking-layout">
        <form class="card seat-card" method="post" action="<?= e(route_url('book/store')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="schedule" value="<?= (int) $trip['schedule_id'] ?>">
            <input type="hidden" name="date" value="<?= e($date) ?>">

            <p class="muted center"><?= e(t('book.driver')) ?></p>

            <div class="seat-map" role="radiogroup" aria-label="<?= e(t('book.title')) ?>">
                <?php for ($n = 1; $n <= (int) $trip['capacity']; $n++): ?>
                    <?php $isTaken = in_array($n, $taken, true); ?>
                    <input class="seat-input" type="radio" name="seat" id="seat-<?= $n ?>" value="<?= $n ?>"
                           <?= $isTaken ? 'disabled' : '' ?> required>
                    <label class="seat<?= $isTaken ? ' is-taken' : '' ?>" for="seat-<?= $n ?>"><?= $n ?></label>
                <?php endfor; ?>
            </div>

            <div class="legend">
                <span class="legend-item"><i class="swatch"></i><?= e(t('book.legend.free')) ?></span>
                <span class="legend-item"><i class="swatch is-taken"></i><?= e(t('book.legend.taken')) ?></span>
                <span class="legend-item"><i class="swatch is-selected"></i><?= e(t('book.legend.yours')) ?></span>
            </div>

            <div class="form-row">
                <label for="passenger"><?= e(t('book.passenger')) ?></label>
                <input class="input" type="text" id="passenger" name="passenger" maxlength="100" required
                       value="<?= e($_SESSION['user']['username'] ?? '') ?>">
            </div>

            <button type="submit" class="btn btn-primary full"><?= e(t('book.continue')) ?></button>
        </form>

        <aside class="card summary">
            <h2><?= e($trip['origin']) ?> &rarr; <?= e($trip['destination']) ?></h2>
            <dl class="facts">
                <div><dt><?= e(t('book.agency')) ?></dt><dd><?= e($trip['agency']) ?></dd></div>
                <div><dt><?= e(t('book.date')) ?></dt><dd><?= e($date) ?></dd></div>
                <div><dt><?= e(t('book.time')) ?></dt><dd><?= e($trip['time']) ?></dd></div>
                <div><dt><?= e(t('book.fare')) ?></dt><dd><?= e(number_format((int) $trip['fare'])) ?> RWF</dd></div>
                <div><dt><?= e(t('book.selected')) ?></dt><dd id="selected-seat" data-empty="<?= e(t('book.no_seat')) ?>"><?= e(t('book.no_seat')) ?></dd></div>
            </dl>
        </aside>
    </div>
</div>

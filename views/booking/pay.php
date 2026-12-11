<div class="container page">
    <h1><?= e(t('pay.title')) ?></h1>

    <div class="booking-layout">
        <form class="card" method="post" action="<?= e(route_url('pay', ['id' => $booking['booking_id']])) ?>">
            <?= csrf_field() ?>

            <p class="notice"><?= e(sprintf(t('pay.hold'), $minutes)) ?></p>

            <fieldset class="methods">
                <legend><?= e(t('pay.method')) ?></legend>
                <label class="method"><input type="radio" name="method" value="mtn" required> <?= e(t('pay.mtn')) ?></label>
                <label class="method"><input type="radio" name="method" value="airtel"> <?= e(t('pay.airtel')) ?></label>
                <label class="method"><input type="radio" name="method" value="card"> <?= e(t('pay.card')) ?></label>
            </fieldset>

            <p class="muted"><?= e(t('pay.demo')) ?></p>

            <button type="submit" class="btn btn-primary full"><?= e(t('pay.button')) ?> &middot; <?= e(number_format((int) $booking['amount'])) ?> RWF</button>
        </form>

        <aside class="card summary">
            <h2><?= e(t('pay.summary')) ?></h2>
            <dl class="facts">
                <div><dt><?= e(t('mine.code')) ?></dt><dd><?= e($booking['ticket_code']) ?></dd></div>
                <div><dt><?= e(t('ticket.route')) ?></dt><dd><?= e($booking['origin']) ?> &rarr; <?= e($booking['destination']) ?></dd></div>
                <div><dt><?= e(t('book.agency')) ?></dt><dd><?= e($booking['agency']) ?></dd></div>
                <div><dt><?= e(t('book.date')) ?></dt><dd><?= e($booking['travel_date']) ?> &middot; <?= e($booking['time']) ?></dd></div>
                <div><dt><?= e(t('mine.seat')) ?></dt><dd><?= (int) $booking['seat_no'] ?></dd></div>
                <div><dt><?= e(t('ticket.passenger')) ?></dt><dd><?= e($booking['passenger_name']) ?></dd></div>
                <div><dt><?= e(t('book.fare')) ?></dt><dd><?= e(number_format((int) $booking['amount'])) ?> RWF</dd></div>
            </dl>
        </aside>
    </div>
</div>

<div class="container page narrow">
    <div class="ticket">
        <div class="ticket-head">
            <img src="<?= e(url('assets/images/kataticket-logo-dark.png')) ?>" alt="KataTicket" class="logo">
            <span class="badge badge-paid"><?= e(t('mine.status.paid')) ?></span>
        </div>

        <div class="ticket-route">
            <strong><?= e($booking['origin']) ?></strong>
            <span aria-hidden="true">&rarr;</span>
            <strong><?= e($booking['destination']) ?></strong>
        </div>

        <dl class="facts ticket-facts">
            <div><dt><?= e(t('ticket.passenger')) ?></dt><dd><?= e($booking['passenger_name']) ?></dd></div>
            <div><dt><?= e(t('book.date')) ?></dt><dd><?= e($booking['travel_date']) ?></dd></div>
            <div><dt><?= e(t('book.time')) ?></dt><dd><?= e($booking['time']) ?></dd></div>
            <div><dt><?= e(t('mine.seat')) ?></dt><dd><?= (int) $booking['seat_no'] ?></dd></div>
            <div><dt><?= e(t('book.agency')) ?></dt><dd><?= e($booking['agency']) ?></dd></div>
            <div><dt><?= e(t('ticket.plate')) ?></dt><dd><?= e($booking['plate_no']) ?></dd></div>
            <div><dt><?= e(t('book.fare')) ?></dt><dd><?= e(number_format((int) $booking['amount'])) ?> RWF</dd></div>
        </dl>

        <div class="ticket-stub">
            <span><?= e(t('mine.code')) ?></span>
            <strong class="ticket-code"><?= e($booking['ticket_code']) ?></strong>
        </div>
    </div>

    <p class="muted center"><?= e(t('ticket.show')) ?></p>
    <p class="center no-print">
        <button type="button" class="btn btn-primary" data-print><?= e(t('ticket.print')) ?></button>
        <a class="btn btn-outline" href="<?= e(route_url('my-bookings')) ?>"><?= e(t('mine.title')) ?></a>
    </p>
</div>

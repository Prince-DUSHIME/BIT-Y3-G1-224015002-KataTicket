<section class="kt-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <span class="kt-eyebrow"><?= e(t('mine.hero_eyebrow')) ?></span>
            <h1><?= e(t('mine.title')) ?></h1>
            <p><?= e(t('mine.hero_text')) ?></p>
        </div>
    </div>

    <div class="container kt-page-content">

        <section class="kt-section kt-bookings-intro">
            <div>
                <span class="kt-eyebrow"><?= e(t('mine.intro_eyebrow')) ?></span>
                <h2><?= e(t('mine.intro_title')) ?></h2>
                <p><?= e(t('mine.intro_text')) ?></p>
            </div>

            <a href="<?= e(route_url('home')) ?>" class="btn btn-primary">
                <?= e(t('mine.search')) ?>
            </a>
        </section>

        <?php if (empty($bookings)): ?>

            <div class="kt-bookings-empty">
                <div class="kt-empty-symbol">KT</div>
                <h2><?= e(t('mine.empty_title')) ?></h2>
                <p><?= e(t('mine.empty')) ?></p>
                <a href="<?= e(route_url('home')) ?>" class="btn btn-primary">
                    <?= e(t('mine.search')) ?>
                </a>
            </div>

        <?php else: ?>

            <div class="kt-bookings-list">

                <?php foreach ($bookings as $item): ?>

                    <article class="kt-booking-card">

                        <div class="kt-booking-main">

                            <div class="kt-booking-route">
                                <span class="kt-eyebrow">
                                    <?= e(t('mine.journey')) ?>
                                </span>

                                <h2>
                                    <?= e($item['origin']) ?>
                                    <span>&rarr;</span>
                                    <?= e($item['destination']) ?>
                                </h2>

                                <p>
                                    <?= e($item['agency']) ?>
                                    &middot;
                                    <?= e($item['plate_no']) ?>
                                </p>
                            </div>

                            <div class="kt-booking-date">
                                <span class="kt-eyebrow">
                                    <?= e(t('mine.departure')) ?>
                                </span>

                                <strong><?= e($item['time']) ?></strong>
                                <span><?= e($item['travel_date']) ?></span>
                            </div>

                        </div>

                        <div class="kt-booking-details">

                            <div>
                                <span class="kt-detail-label">
                                    <?= e(t('mine.code')) ?>
                                </span>
                                <strong><?= e($item['ticket_code']) ?></strong>
                            </div>

                            <div>
                                <span class="kt-detail-label">
                                    <?= e(t('mine.seat')) ?>
                                </span>
                                <strong>
                                    <?= $item['seat_no'] !== null
                                        ? (int) $item['seat_no']
                                        : '—' ?>
                                </strong>
                            </div>

                            <div>
                                <span class="kt-detail-label">
                                    <?= e(t('mine.amount')) ?>
                                </span>
                                <strong>
                                    <?= e(number_format((int) $item['amount'])) ?> RWF
                                </strong>
                            </div>

                            <div>
                                <span class="kt-detail-label">
                                    <?= e(t('mine.booking_status')) ?>
                                </span>

                                <?php if ($item['status'] === 'cancelled'): ?>

                                    <span class="kt-booking-status status-inactive">
                                        <?= e(t('mine.status.cancelled')) ?>
                                    </span>

                                <?php elseif ($item['is_departed']): ?>

                                    <span class="kt-booking-status kt-status-departed">
                                        <?= e(t('mine.departed')) ?>
                                    </span>

                                <?php else: ?>

                                    <span class="kt-booking-status <?= $item['status'] === 'paid' ? 'status-active' : 'status-pending' ?>">
                                        <?= e(t('mine.status.' . $item['status'])) ?>
                                    </span>

                                <?php endif; ?>
                            </div>

                        </div>

                        <?php if ($item['is_departed'] && $item['status'] !== 'cancelled'): ?>

                            <div class="kt-booking-notice kt-booking-notice-departed">
                                <?= e(t('mine.departed_notice')) ?>
                            </div>

                        <?php endif; ?>

                        <div class="kt-booking-actions">

                            <div class="kt-booking-action-links">

                                <?php if ($item['status'] === 'pending' && !$item['is_departed']): ?>

                                    <a class="btn btn-primary"
                                       href="<?= e(route_url('pay', ['id' => $item['booking_id']])) ?>">
                                        <?= e(t('mine.pay')) ?>
                                    </a>

                                <?php elseif ($item['status'] === 'paid'): ?>

                                    <a class="btn btn-primary"
                                       href="<?= e(route_url('ticket', ['id' => $item['booking_id']])) ?>">
                                        <?= e(t('mine.ticket')) ?>
                                    </a>

                                <?php endif; ?>

                            </div>

                            <?php if ($item['status'] === 'cancelled'): ?>

                                <button type="button" class="btn btn-outline" disabled>
                                   <?= e(t('mine.cancel')) ?>
                                </button>

                            <?php else: ?>

                                <form method="post"
                                      action="<?= e(route_url('booking/cancel')) ?>"
                                      data-confirm="<?= e(t('mine.confirm')) ?>">

                                    <?= csrf_field() ?>

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $item['booking_id'] ?>">

                                    <button type="submit" class="btn btn-outline">
                                       <?= e(t('mine.cancel')) ?>
                                    </button>

                                </form>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>
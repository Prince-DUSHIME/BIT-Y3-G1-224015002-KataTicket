<section class="kt-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <span><?= e(t('pages.help.eyebrow')) ?></span>
            <h1><?= e(t('pages.help.title')) ?></h1>
            <p><?= e(t('pages.help.subtitle')) ?></p>
        </div>
    </div>

    <div class="container kt-page-content">

        <section class="kt-section kt-help-intro">
            <h2><?= e(t('pages.help.intro_title')) ?></h2>
            <p><?= e(t('pages.help.intro_text')) ?></p>
        </section>

        <section class="kt-section">
            <div class="kt-section-heading">
                <div>
                    <span class="kt-eyebrow"><?= e(t('pages.help.popular_eyebrow')) ?></span>
                    <h2><?= e(t('pages.help.popular_title')) ?></h2>
                </div>
                <a href="<?= e(route_url('faq')) ?>" class="kt-text-link">
                    <?= e(t('pages.help.view_faqs')) ?> &rarr;
                </a>
            </div>

            <div class="kt-help-grid">
                <a href="<?= e(route_url('faq')) ?>#faq-book-ticket" class="kt-help-card">
                    <span class="kt-help-number">01</span>
                    <h3><?= e(t('pages.help.question_booking')) ?></h3>
                    <p><?= e(t('pages.help.answer_booking')) ?></p>
                    <span class="kt-card-link"><?= e(t('pages.help.more')) ?> &rarr;</span>
                </a>

                <a href="<?= e(route_url('faq')) ?>#faq-receive-ticket" class="kt-help-card">
                    <span class="kt-help-number">02</span>
                    <h3><?= e(t('pages.help.question_ticket')) ?></h3>
                    <p><?= e(t('pages.help.answer_ticket')) ?></p>
                    <span class="kt-card-link"><?= e(t('pages.help.more')) ?> &rarr;</span>
                </a>

                <a href="<?= e(route_url('faq')) ?>#faq-cancel-booking" class="kt-help-card">
                    <span class="kt-help-number">03</span>
                    <h3><?= e(t('pages.help.question_cancel')) ?></h3>
                    <p><?= e(t('pages.help.answer_cancel')) ?></p>
                    <span class="kt-card-link"><?= e(t('pages.help.more')) ?> &rarr;</span>
                </a>
            </div>
        </section>

        <section class="kt-section kt-help-topics">
            <div class="kt-section-heading">
                <div>
                    <span class="kt-eyebrow"><?= e(t('pages.help.topics_eyebrow')) ?></span>
                    <h2><?= e(t('pages.help.topics_title')) ?></h2>
                </div>
            </div>

            <div class="kt-topic-list">
                <a href="<?= e(route_url('routes')) ?>">
                    <div>
                        <h3><?= e(t('pages.help.routes_title')) ?></h3>
                        <p><?= e(t('pages.help.routes_text')) ?></p>
                    </div>
                    <span>&rarr;</span>
                </a>

                <a href="<?= e(route_url('agencies')) ?>">
                    <div>
                        <h3><?= e(t('pages.help.agencies_title')) ?></h3>
                        <p><?= e(t('pages.help.agencies_text')) ?></p>
                    </div>
                    <span>&rarr;</span>
                </a>

                <a href="<?= e(route_url('my-bookings')) ?>">
                    <div>
                        <h3><?= e(t('pages.help.bookings_title')) ?></h3>
                        <p><?= e(t('pages.help.bookings_text')) ?></p>
                    </div>
                    <span>&rarr;</span>
                </a>

                <a href="<?= e(route_url('contact')) ?>">
                    <div>
                        <h3><?= e(t('pages.help.contact_title')) ?></h3>
                        <p><?= e(t('pages.help.contact_text')) ?></p>
                    </div>
                    <span>&rarr;</span>
                </a>
            </div>
        </section>

        <section class="kt-help-bottom">
            <div>
                <span class="kt-eyebrow"><?= e(t('pages.help.bottom_eyebrow')) ?></span>
                <h2><?= e(t('pages.help.bottom_title')) ?></h2>
                <p><?= e(t('pages.help.bottom_text')) ?></p>
            </div>
            <a href="<?= e(route_url('contact')) ?>" class="btn btn-primary">
                <?= e(t('pages.help.contact_button')) ?>
            </a>
        </section>

    </div>
</section>
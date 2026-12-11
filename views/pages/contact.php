<section class="kt-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <span><?= e(t('pages.contact.eyebrow')) ?></span>
            <h1><?= e(t('pages.contact.title')) ?></h1>
            <p><?= e(t('pages.contact.subtitle')) ?></p>
        </div>
    </div>

    <div class="container kt-page-content">

        <section class="kt-section">
            <div class="card">

                <h2><?= e(t('pages.contact.support_title')) ?></h2>
                <p><?= e(t('pages.contact.support_text')) ?></p>

                <?php if (config('support_email')): ?>
                    <p>
                        <strong><?= e(t('pages.contact.email_label')) ?>:</strong>
                        <a href="mailto:<?= e(config('support_email')) ?>">
                            <?= e(config('support_email')) ?>
                        </a>
                    </p>
                <?php endif; ?>

                <?php if (config('support_phone')): ?>
                    <p>
                        <strong><?= e(t('pages.contact.phone_label')) ?>:</strong>
                        <a href="tel:<?= e(config('support_phone')) ?>">
                            <?= e(config('support_phone')) ?>
                        </a>
                    </p>
                <?php endif; ?>

                <?php if (!config('support_email') && !config('support_phone')): ?>
                    <p><?= e(t('pages.contact.no_contact')) ?></p>
                <?php endif; ?>

                <a class="btn btn-primary" href="<?= e(route_url('help')) ?>">
                    <?= e(t('pages.contact.help_button')) ?>
                </a>

            </div>
        </section>

    </div>
</section>
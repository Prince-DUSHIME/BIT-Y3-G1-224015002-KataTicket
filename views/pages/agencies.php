<section class="kt-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <span><?= e(t('pages.agencies.eyebrow')) ?></span>
            <h1><?= e(t('pages.agencies.title')) ?></h1>
            <p><?= e(t('pages.agencies.subtitle')) ?></p>
        </div>
    </div>

    <div class="container kt-page-content">

        <section class="kt-section kt-partner-intro">
            <span class="kt-eyebrow"><?= e(t('pages.agencies.intro_eyebrow')) ?></span>
            <h2><?= e(t('pages.agencies.intro_title')) ?></h2>
            <p><?= e(t('pages.agencies.intro_text1')) ?></p>
            <p><?= e(t('pages.agencies.intro_text2')) ?></p>
        </section>

        <section class="kt-partner-feature">
            <div class="kt-partner-feature-content">
                <span class="kt-eyebrow"><?= e(t('pages.agencies.feature1_eyebrow')) ?></span>
                <h2><?= e(t('pages.agencies.feature1_title')) ?></h2>
                <p><?= e(t('pages.agencies.feature1_text')) ?></p>
            </div>

            <div class="kt-partner-feature-content">
                <span class="kt-eyebrow"><?= e(t('pages.agencies.feature2_eyebrow')) ?></span>
                <h2><?= e(t('pages.agencies.feature2_title')) ?></h2>
                <p><?= e(t('pages.agencies.feature2_text')) ?></p>
            </div>
        </section>

        <section class="kt-section">
            <div class="kt-section-heading">
                <div>
                    <span class="kt-eyebrow"><?= e(t('pages.agencies.network_eyebrow')) ?></span>
                    <h2><?= e(t('pages.agencies.network_title')) ?></h2>
                    <p><?= e(t('pages.agencies.network_text')) ?></p>
                </div>
            </div>

            <?php if (empty($agencies)): ?>
                <div class="kt-empty-state">
                    <h3><?= e(t('pages.agencies.empty_title')) ?></h3>
                    <p><?= e(t('pages.agencies.empty_text')) ?></p>
                </div>
            <?php else: ?>
                <div class="kt-agency-grid">
                    <?php foreach ($agencies as $agency): ?>
                        <article
                          class="kt-agency-card"
                          id="agency-<?= e(strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', trim($agency['operator_name'])))) ?>"
>
                            <div class="kt-agency-card-top">
                                <span class="kt-agency-mark">KT</span>
                                <span class="kt-agency-label">
                                    <?= e(t('pages.agencies.operator_label')) ?>
                                </span>
                            </div>

                            <h3><?= e($agency['operator_name']) ?></h3>

                            <div class="kt-agency-count">
                                <strong><?= e((string) $agency['routes_count']) ?></strong>
                                <span><?= e(t('pages.agencies.active_routes')) ?></span>
                            </div>

                            <?php if (!empty($agency['routes'])): ?>
                                <p><?= e($agency['routes']) ?></p>
                            <?php endif; ?>

                            <a href="<?= e(route_url('routes')) ?>" class="kt-card-link">
                                Explore routes &rarr;
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="kt-help-bottom">
            <div>
                <span class="kt-eyebrow"><?= e(t('pages.agencies.bottom_eyebrow')) ?></span>
                <h2><?= e(t('pages.agencies.bottom_title')) ?></h2>
                <p><?= e(t('pages.agencies.bottom_text')) ?></p>
            </div>
            <a href="<?= e(route_url('routes')) ?>" class="btn btn-primary">
                <?= e(t('pages.agencies.routes_button')) ?>
            </a>
        </section>

    </div>
</section>

<section class="kt-page kt-admin-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <span><?= e(t('admin.hero_eyebrow')) ?></span>
            <h1><?= e(t('admin.dashboard')) ?></h1>
            <p>
                <?= e(sprintf(t('admin.welcome'), $adminName)) ?>
            </p>
        </div>
    </div>

    <div class="container kt-page-content">

        <section class="kt-section kt-admin-intro">
            <div>
                <span class="kt-eyebrow"><?= e(t('admin.intro_eyebrow')) ?></span>
                <h2><?= e(t('admin.intro_title')) ?></h2>
                <p>
                    <?= e(t('admin.intro_text')) ?>
                </p>
            </div>
        </section>

        <section class="kt-admin-management">

            <div class="kt-admin-section-heading">
                <div>
                    <span class="kt-eyebrow"><?= e(t('admin.section_eyebrow')) ?></span>
                    <h2><?= e(t('admin.section_title')) ?></h2>
                </div>
            </div>

            <div class="kt-admin-grid">

                <article class="kt-admin-card">
                    <div class="kt-admin-card-icon">01</div>

                    <span class="kt-eyebrow"><?= e(t('admin.routes_eyebrow')) ?></span>

                    <h3><?= e(t('admin.routes_title')) ?></h3>

                    <p><?= e(t('admin.routes_intro')) ?></p>

                    <a href="<?= e(route_url('admin/routes')) ?>"
                       class="kt-admin-card-link">
                        <?= e(t('admin.routes_link')) ?> <span>&rarr;</span>
                    </a>
                </article>

                <article class="kt-admin-card">
                    <div class="kt-admin-card-icon">02</div>

                    <span class="kt-eyebrow"><?= e(t('admin.buses_eyebrow')) ?></span>

                    <h3><?= e(t('admin.buses_title')) ?></h3>

                    <p><?= e(t('admin.buses_intro')) ?></p>

                    <a href="<?= e(route_url('admin/buses')) ?>"
                       class="kt-admin-card-link">
                        <?= e(t('admin.buses_link')) ?> <span>&rarr;</span>
                    </a>
                </article>

                <article class="kt-admin-card">
                    <div class="kt-admin-card-icon">03</div>

                    <span class="kt-eyebrow"><?= e(t('admin.schedules_eyebrow')) ?></span>

                    <h3><?= e(t('admin.schedules_title')) ?></h3>

                    <p><?= e(t('admin.schedules_intro')) ?></p>

                    <a href="<?= e(route_url('admin/schedules')) ?>"
                       class="kt-admin-card-link">
                        <?= e(t('admin.schedules_link')) ?> <span>&rarr;</span>
                    </a>
                </article>

            </div>
        </section>

        <section class="kt-admin-note">
            <div>
                <span class="kt-eyebrow"><?= e(t('admin.note_eyebrow')) ?></span>
                <h2><?= e(t('admin.note_title')) ?></h2>
                <p>
                    <?= e(t('admin.note_text')) ?>
                </p>
            </div>
        </section>

    </div>
</section>

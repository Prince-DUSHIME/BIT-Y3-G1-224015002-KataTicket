<section class="kt-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <span><?= e(t('pages.routes.eyebrow')) ?></span>
            <h1><?= e(t('pages.routes.title')) ?></h1>
            <p><?= e(t('pages.routes.subtitle')) ?></p>
        </div>
    </div>

    <div class="container kt-page-content">

        <section class="kt-section kt-routes-intro">
            <span class="kt-eyebrow"><?= e(t('pages.routes.intro_eyebrow')) ?></span>
            <h2><?= e(t('pages.routes.intro_title')) ?></h2>
            <p><?= e(t('pages.routes.intro_text')) ?></p>
        </section>

        <section class="kt-section">

            <div class="kt-section-heading">
                <div>
                    <span class="kt-eyebrow"><?= e(t('pages.routes.list_eyebrow')) ?></span>
                    <h2><?= e(t('pages.routes.list_title')) ?></h2>
                </div>
                <span class="kt-route-count">
                    <?= count($routes) ?> <?= e(t('pages.routes.count_label')) ?>
                </span>
            </div>

            <?php if (empty($routes)): ?>
                <div class="kt-empty-state">
                    <h3><?= e(t('pages.routes.empty_title')) ?></h3>
                    <p><?= e(t('pages.routes.empty_text')) ?></p>
                </div>
            <?php else: ?>

                <div class="kt-route-table-wrap">
                    <table class="kt-route-table">
                        <thead>
                            <tr>
                                <th><?= e(t('pages.routes.departure')) ?></th>
                                <th><?= e(t('pages.routes.destination')) ?></th>
                                <th><?= e(t('pages.routes.distance')) ?></th>
                                <th><?= e(t('pages.routes.fare')) ?></th>
                                <th><?= e(t('pages.routes.agencies')) ?></th>
                                <th><?= e(t('pages.routes.action')) ?></th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($routes as $route): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($route['origin']) ?></strong>
                                    </td>

                                    <td>
                                        <strong><?= e($route['destination']) ?></strong>
                                    </td>

                                    <td>
                                        <?= e((string) $route['distance_km']) ?>
                                        <?= e(t('pages.routes.km')) ?>
                                    </td>

                                    <td class="kt-route-fare">
                                        <?= e(number_format((float) $route['fare'])) ?> RWF
                                    </td>

                                    <td><?= e($route['agencies'] ?? '') ?></td>

                                    <td>
                                        <a class="btn btn-primary"
                                           href="<?= e(route_url('search', [
                                               'from' => $route['origin'],
                                               'to' => $route['destination'],
                                               'date' => date('Y-m-d')
                                           ])) ?>">
                                            <?= e(t('pages.routes.book')) ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </section>

    </div>
</section>
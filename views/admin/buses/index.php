<section class="kt-page kt-admin-list-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <a class="kt-admin-hero-back" href="<?= e(route_url('admin')) ?>">
                &larr; <?= e(t('admin.back_dashboard')) ?>
            </a>

            <span><?= e(t('admin.buses_eyebrow')) ?></span>
            <h1><?= e(t('admin.buses_title')) ?></h1>
            <p><?= e(t('admin.buses_intro')) ?></p>
        </div>
    </div>

    <div class="container kt-page-content">

        <div class="kt-admin-list-toolbar">
            <div>
                <span class="kt-eyebrow"><?= e(t('admin.buses_eyebrow')) ?></span>
                <h2><?= e(t('admin.buses_title')) ?></h2>
            </div>

            <a class="btn btn-primary"
               href="<?= e(route_url('admin/buses/create')) ?>">
                + <?= e(t('admin.add_bus')) ?>
            </a>
        </div>

        <section class="kt-admin-panel kt-admin-search-panel">
            <form method="get" action="<?= e(url('index.php')) ?>">
                <input type="hidden" name="route" value="admin/buses">

                <label class="admin-search-label" for="bus-search">
                    <?= e(t('admin.search')) ?>
                </label>

                <div class="admin-search-fields">
                    <input type="search"
                           id="bus-search"
                           name="q"
                           maxlength="80"
                           value="<?= e($search) ?>"
                           placeholder="<?= e(t('admin.search_buses_placeholder')) ?>">

                    <select name="status"
                            aria-label="<?= e(t('admin.filter_status')) ?>">
                        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>
                            <?= e(t('admin.all_statuses')) ?>
                        </option>
                        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>
                            <?= e(t('admin.active')) ?>
                        </option>
                        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>
                            <?= e(t('admin.inactive')) ?>
                        </option>
                    </select>

                    <button type="submit" class="btn btn-primary">
                        <icon name="search" size="xs"/>
                        <?= e(t('admin.search')) ?>
                    </button>

                    <?php if ($search !== '' || $status !== 'all'): ?>
                        <a class="btn btn-outline"
                           href="<?= e(route_url('admin/buses')) ?>">
                            <?= e(t('admin.clear_search')) ?>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <div class="kt-admin-results-heading">
            <div>
                <span class="kt-eyebrow"><?= e(t('admin.buses_eyebrow')) ?></span>
                <p class="admin-results-summary">
                    <?= e(t('admin.showing')) ?>
                    <strong><?= count($buses) ?></strong>
                    <?= e(t('admin.of')) ?>
                    <strong><?= e((string) $total) ?></strong>
                    <?= e(t('admin.buses_title')) ?>
                </p>
            </div>
        </div>

        <?php if (empty($buses)): ?>

            <div class="kt-admin-panel kt-admin-empty-state">
                <p class="muted">
                    <?= e(($search !== '' || $status !== 'all')
                        ? t('admin.no_filtered_results')
                        : t('admin.buses_empty')) ?>
                </p>
            </div>

        <?php else: ?>

            <div class="kt-admin-panel kt-admin-table-panel">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th><?= e(t('admin.bus_id')) ?></th>
                                <th><?= e(t('admin.plate_no')) ?></th>
                                <th><?= e(t('admin.operator_name')) ?></th>
                                <th><?= e(t('admin.capacity')) ?></th>
                                <th><?= e(t('admin.schedules')) ?></th>
                                <th><?= e(t('admin.bookings')) ?></th>
                                <th><?= e(t('admin.status')) ?></th>
                                <th><?= e(t('admin.actions')) ?></th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($buses as $bus): ?>
                                <tr>
                                    <td>#<?= e((string) $bus['bus_id']) ?></td>

                                    <td>
                                        <strong><?= e($bus['plate_no']) ?></strong>
                                    </td>

                                    <td><?= e($bus['operator_name']) ?></td>
                                    <td><?= e((string) $bus['capacity']) ?></td>
                                    <td><?= e((string) $bus['schedules_count']) ?></td>
                                    <td><?= e((string) $bus['bookings_count']) ?></td>

                                    <td>
                                        <?php if ((int) $bus['is_active'] === 1): ?>
                                            <span class="status-pill status-active">
                                                <?= e(t('admin.active')) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="status-pill status-inactive">
                                                <?= e(t('admin.inactive')) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="admin-row-actions">
                                            <a class="btn btn-outline"
                                               href="<?= e(route_url('admin/buses/edit', [
                                                   'id' => $bus['bus_id']
                                               ])) ?>">
                                                <?= e(t('admin.edit')) ?>
                                            </a>

                                            <form method="post"
                                                  action="<?= e(route_url('admin/buses/delete')) ?>"
                                                  onsubmit="return confirm('<?= e(t('admin.delete_bus_confirm')) ?>');">
                                                <?= csrf_field() ?>

                                                <input type="hidden"
                                                       name="bus_id"
                                                       value="<?= e((string) $bus['bus_id']) ?>">

                                                <button type="submit" class="btn btn-outline">
                                                    <?= e(t('admin.delete')) ?>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
            <nav class="admin-pagination"
                 aria-label="<?= e(t('admin.buses_pagination')) ?>">

                <?php if ($page > 1): ?>
                    <a class="btn btn-outline"
                       href="<?= e(route_url('admin/buses', [
                           'q' => $search,
                           'status' => $status,
                           'page' => $page - 1
                       ])) ?>">
                        &larr; <?= e(t('admin.previous')) ?>
                    </a>
                <?php endif; ?>

                <span>
                    <?= e(t('admin.page')) ?>
                    <strong><?= $page ?></strong>
                    <?= e(t('admin.of')) ?>
                    <strong><?= $totalPages ?></strong>
                </span>

                <?php if ($page < $totalPages): ?>
                    <a class="btn btn-outline"
                       href="<?= e(route_url('admin/buses', [
                           'q' => $search,
                           'status' => $status,
                           'page' => $page + 1
                       ])) ?>">
                        <?= e(t('admin.next')) ?> &rarr;
                    </a>
                <?php endif; ?>

            </nav>
        <?php endif; ?>

    </div>
</section>
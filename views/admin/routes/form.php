<div class="container page narrow">

    <div class="card form-card">

        <a class="back-link"
           href="<?= e(route_url('admin/routes')) ?>">
            &larr; <?= e(t('admin.routes_title')) ?>
        </a>

        <h1><?= e($pageTitle) ?></h1>

        <?php if (!empty($errors['form'])): ?>
            <p class="alert alert-error" role="alert">
                <?= e($errors['form']) ?>
            </p>
        <?php endif; ?>

        <form method="post"
              action="<?= e(route_url('admin/routes/save')) ?>">

            <?= csrf_field() ?>

            <input type="hidden"
                   name="route_id"
                   value="<?= e((string) ($routeId ?? '')) ?>">

            <div class="form-row">
                <label for="origin">
                    <?= e(t('admin.origin')) ?>
                </label>

                <input class="input"
                       type="text"
                       id="origin"
                       name="origin"
                       maxlength="80"
                       value="<?= e($route['origin']) ?>"
                       required>

                <?php if (isset($errors['origin'])): ?>
                    <p class="form-error">
                        <?= e($errors['origin']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <label for="destination">
                    <?= e(t('admin.destination')) ?>
                </label>

                <input class="input"
                       type="text"
                       id="destination"
                       name="destination"
                       maxlength="80"
                       value="<?= e($route['destination']) ?>"
                       required>

                <?php if (isset($errors['destination'])): ?>
                    <p class="form-error">
                        <?= e($errors['destination']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <label for="distance_km">
                    <?= e(t('admin.distance')) ?> (km)
                </label>

                <input class="input"
                       type="number"
                       id="distance_km"
                       name="distance_km"
                       min="1"
                       max="65535"
                       step="1"
                       value="<?= e((string) $route['distance_km']) ?>"
                       required>

                <?php if (isset($errors['distance_km'])): ?>
                    <p class="form-error">
                        <?= e($errors['distance_km']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <label for="fare">
                    <?= e(t('admin.fare')) ?> (RWF)
                </label>

                <input class="input"
                       type="number"
                       id="fare"
                       name="fare"
                       min="1"
                       step="1"
                       value="<?= e((string) $route['fare']) ?>"
                       required>

                <?php if (isset($errors['fare'])): ?>
                    <p class="form-error">
                        <?= e($errors['fare']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary full">
                <?= e(t('admin.save_route')) ?>
            </button>

            <a class="btn btn-outline full"
               href="<?= e(route_url('admin/routes')) ?>">
                <?= e(t('admin.cancel')) ?>
            </a>

        </form>

    </div>
</div>
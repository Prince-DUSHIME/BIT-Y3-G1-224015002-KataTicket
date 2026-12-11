<div class="container page narrow">

    <div class="card form-card">

        <a class="back-link"
           href="<?= e(route_url('admin/buses')) ?>">
            &larr; <?= e(t('admin.buses_title')) ?>
        </a>

        <h1><?= e($pageTitle) ?></h1>

        <?php if (!empty($errors['form'])): ?>

            <p class="alert alert-error" role="alert">
                <?= e($errors['form']) ?>
            </p>

        <?php endif; ?>

        <form method="post"
              action="<?= e(route_url('admin/buses/save')) ?>">

            <?= csrf_field() ?>

            <input type="hidden"
                   name="bus_id"
                   value="<?= e((string) ($busId ?? '')) ?>">

            <div class="form-row">

                <label for="plate_no">
                    <?= e(t('admin.plate_no')) ?>
                </label>

                <input class="input"
                       type="text"
                       id="plate_no"
                       name="plate_no"
                       maxlength="15"
                       value="<?= e($bus['plate_no']) ?>"
                       placeholder="e.g. RAB 214 C"
                       required>

                <?php if (isset($errors['plate_no'])): ?>

                    <p class="form-error">
                        <?= e($errors['plate_no']) ?>
                    </p>

                <?php endif; ?>

            </div>

            <div class="form-row">

                <label for="operator_name">
                    <?= e(t('admin.operator_name')) ?>
                </label>

                <input class="input"
                       type="text"
                       id="operator_name"
                       name="operator_name"
                       maxlength="80"
                       value="<?= e($bus['operator_name']) ?>"
                       placeholder="e.g. RITCO"
                       required>

                <?php if (isset($errors['operator_name'])): ?>

                    <p class="form-error">
                        <?= e($errors['operator_name']) ?>
                    </p>

                <?php endif; ?>

            </div>

            <div class="form-row">

                <label for="capacity">
                    <?= e(t('admin.capacity')) ?>
                </label>

                <input class="input"
                       type="number"
                       id="capacity"
                       name="capacity"
                       min="10"
                       max="80"
                       step="1"
                       value="<?= e((string) $bus['capacity']) ?>"
                       required>

                <?php if (isset($errors['capacity'])): ?>

                    <p class="form-error">
                        <?= e($errors['capacity']) ?>
                    </p>

                <?php endif; ?>

            </div>

            <div class="admin-form-actions">

                <button type="submit" class="btn btn-primary">
                    <?= e(t('admin.save_bus')) ?>
                </button>

                <a class="btn btn-outline"
                   href="<?= e(route_url('admin/buses')) ?>">
                    <?= e(t('admin.cancel')) ?>
                </a>

            </div>

        </form>

    </div>

</div>
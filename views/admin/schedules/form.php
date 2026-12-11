<div class="container page narrow">

    <div class="card form-card">

        <a class="back-link"
           href="<?= e(route_url('admin/schedules')) ?>">
            &larr; <?= e(t('admin.schedules_title')) ?>
        </a>

        <h1><?= e($pageTitle) ?></h1>

        <?php if (!empty($errors['form'])): ?>

            <p class="alert alert-error" role="alert">
                <?= e($errors['form']) ?>
            </p>

        <?php endif; ?>

        <form method="post"
              action="<?= e(route_url('admin/schedules/save')) ?>">

            <?= csrf_field() ?>

            <input type="hidden"
                   name="schedule_id"
                   value="<?= e((string) ($scheduleId ?? '')) ?>">

            <!-- Route selection -->

            <div class="form-row">

                <label for="route_id">
                    <?= e(t('admin.route')) ?>
                </label>

                <select class="input"
                        id="route_id"
                        name="route_id"
                        required>

                    <option value="">
                        <?= e(t('admin.select_route')) ?>
                    </option>

                    <?php foreach ($routes as $route): ?>

                        <option value="<?= e((string) $route['route_id']) ?>"
                            <?= (string) $schedule['route_id'] ===
                                (string) $route['route_id'] ? 'selected' : '' ?>>

                            <?= e($route['origin']) ?>
                            &rarr;
                            <?= e($route['destination']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <?php if (isset($errors['route_id'])): ?>

                    <p class="form-error">
                        <?= e($errors['route_id']) ?>
                    </p>

                <?php endif; ?>

            </div>

            <!-- Bus selection -->

            <div class="form-row">

                <label for="bus_id">
                    <?= e(t('admin.bus_id')) ?>
                </label>

                <select class="input"
                        id="bus_id"
                        name="bus_id"
                        required>

                    <option value="">
                        <?= e(t('admin.select_bus')) ?>
                    </option>

                    <?php foreach ($buses as $bus): ?>

                        <option value="<?= e((string) $bus['bus_id']) ?>"
                            <?= (string) $schedule['bus_id'] ===
                                (string) $bus['bus_id'] ? 'selected' : '' ?>>

                            <?= e($bus['plate_no']) ?>
                            —
                            <?= e($bus['operator_name']) ?>
                            (<?= e((string) $bus['capacity']) ?> seats)

                        </option>

                    <?php endforeach; ?>

                </select>

                <?php if (isset($errors['bus_id'])): ?>

                    <p class="form-error">
                        <?= e($errors['bus_id']) ?>
                    </p>

                <?php endif; ?>

            </div>

            <!-- Departure time -->

            <div class="form-row">

                <label for="departure_time">
                    <?= e(t('admin.departure_time')) ?>
                </label>

                <input class="input"
                       type="time"
                       id="departure_time"
                       name="departure_time"
                       step="60"
                       value="<?= e($schedule['departure_time']) ?>"
                       required>

                <?php if (isset($errors['departure_time'])): ?>

                    <p class="form-error">
                        <?= e($errors['departure_time']) ?>
                    </p>

                <?php endif; ?>

            </div>

            <div class="admin-form-actions">

                <button type="submit" class="btn btn-primary">
                    <?= e(t('admin.save_schedule')) ?>
                </button>

                <a class="btn btn-outline"
                   href="<?= e(route_url('admin/schedules')) ?>">
                    <?= e(t('admin.cancel')) ?>
                </a>

            </div>

        </form>

    </div>

</div>
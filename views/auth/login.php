<div class="container page narrow">
    <div class="card form-card">
        <h1><?= e(t('auth.login.title')) ?></h1>

        <?php foreach ($errors as $message): ?>
            <p class="alert alert-error" role="alert"><?= e($message) ?></p>
        <?php endforeach; ?>

        <form method="post" action="<?= e(route_url('login')) ?>" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <div class="form-row">
                <label for="login"><?= e(t('auth.login_id')) ?></label>
                <input class="input" type="text" id="login" name="login" value="<?= e($login) ?>"
                       autocomplete="username" required autofocus>
            </div>
            <div class="form-row">
                <label for="password"><?= e(t('auth.password')) ?></label>
                <input class="input" type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn btn-primary full"><?= e(t('auth.login.button')) ?></button>
        </form>

        <p class="muted">
            <?= e(t('auth.no_account')) ?>
            <a href="<?= e(route_url('register', $next !== '' ? ['next' => $next] : [])) ?>"><?= e(t('auth.register.title')) ?></a>
        </p>
    </div>
</div>

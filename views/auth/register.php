<div class="container page narrow">
    <div class="card form-card">
        <h1><?= e(t('auth.register.title')) ?></h1>

        <?php foreach ($errors as $message): ?>
            <p class="alert alert-error" role="alert"><?= e($message) ?></p>
        <?php endforeach; ?>

        <form method="post" action="<?= e(route_url('register')) ?>" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <div class="form-row">
                <label for="username"><?= e(t('auth.username')) ?></label>
                <input class="input" type="text" id="username" name="username" value="<?= e($username) ?>"
                       autocomplete="username" required maxlength="30" autofocus>
            </div>
            <div class="form-row">
                <label for="email"><?= e(t('auth.email')) ?></label>
                <input class="input" type="email" id="email" name="email" value="<?= e($email) ?>"
                       autocomplete="email" required maxlength="120">
            </div>
            <div class="form-row">
                <label for="password"><?= e(t('auth.password')) ?></label>
                <input class="input" type="password" id="password" name="password" autocomplete="new-password" required minlength="8">
            </div>
            <div class="form-row">
                <label for="confirm"><?= e(t('auth.password_confirm')) ?></label>
                <input class="input" type="password" id="confirm" name="confirm" autocomplete="new-password" required minlength="8">
            </div>

            <button type="submit" class="btn btn-primary full"><?= e(t('auth.register.button')) ?></button>
        </form>

        <p class="muted">
            <?= e(t('auth.have_account')) ?>
            <a href="<?= e(route_url('login', $next !== '' ? ['next' => $next] : [])) ?>"><?= e(t('auth.login.title')) ?></a>
        </p>
    </div>
</div>

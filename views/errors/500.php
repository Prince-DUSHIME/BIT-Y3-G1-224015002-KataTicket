<div class="container page">
    <h1><?= e(t('error.500.title')) ?></h1>
    <p class="muted"><?= e(t('error.500.text')) ?></p>
    <?php if (!empty($detail)): ?>
        <pre class="debug"><?= e($detail) ?></pre>
    <?php endif; ?>
    <p><a class="btn btn-primary" href="<?= e(url('/')) ?>"><?= e(t('error.home')) ?></a></p>
</div>
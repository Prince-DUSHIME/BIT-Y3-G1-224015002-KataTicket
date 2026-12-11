<?php
// Temporary list: later the agencies will come from the database.
$footerAgencies = \App\Models\Route::allAgencies();
$social = config('social', []);
?>
    </main>

<footer class="site-footer">

    <div class="container footer-grid">

        <!-- Explore -->
        <div class="footer-column">
            <h2 class="footer-title">
                <?= e(t('footer.explore')) ?>
            </h2>

            <ul class="footer-links">
                <li>
                    <a href="<?= e(route_url('about')) ?>">
                        <?= e(t('nav.about')) ?>
                    </a>
                </li>
                <li>
                    <a href="<?= e(route_url('routes')) ?>">
                        <?= e(t('nav.routes')) ?>
                    </a>
                </li>
                <li>
                    <a href="<?= e(route_url('agencies')) ?>">
                        <?= e(t('nav.agencies')) ?>
                    </a>
                </li>
                <li>
                    <a href="<?= e(route_url('faq')) ?>">
                        <?= e(t('footer.faq')) ?>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Customer support -->
        <div class="footer-column">
            <h2 class="footer-title">
                <?= e(t('footer.support')) ?>
            </h2>

            <ul class="footer-links">
                <li>
                    <a href="<?= e(route_url('help')) ?>">
                        <?= e(t('nav.help')) ?>
                    </a>
                </li>
                <li>
                    <a href="<?= e(route_url('contact')) ?>">
                        <?= e(t('footer.contact')) ?>
                    </a>
                </li>
                <li>
                    <a href="<?= e(route_url('faq')) ?>">
                        <?= e(t('footer.faq')) ?>
                    </a>
                </li>
                <?php if (config('support_email')): ?>
                    <li>
                        <a href="mailto:<?= e(config('support_email')) ?>">
                            <?= e(config('support_email')) ?>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (config('support_phone')): ?>
                    <li>
                        <a href="tel:<?= e(config('support_phone')) ?>">
                            <?= e(config('support_phone')) ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Bus agencies / partners -->
        <div class="footer-column">
            <h2 class="footer-title">
                <?= e(t('footer.agencies')) ?>
            </h2>

            <ul class="footer-links">
                <?php foreach ($footerAgencies as $agencyName): ?>
                    <?php
                    $agencySlug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', trim((string) $agencyName)));
                    $agencySlug = trim($agencySlug, '-');
                    ?>
                    <li>
                        <a href="<?= e(route_url('agencies')) ?>#agency-<?= e($agencySlug) ?>">
                            <?= e((string) $agencyName) ?>
                        </a>
                    </li>
                <?php endforeach; ?>

                <?php if (empty($footerAgencies)): ?>
                    <li>
                        <a href="<?= e(route_url('agencies')) ?>">
                            <?= e(t('nav.agencies')) ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Social media -->
        <div class="footer-column footer-social-column">
            <h2 class="footer-title">
                <?= e(t('footer.follow')) ?>
            </h2>

            <p class="footer-description">
                <?= e(t('footer.explore')) ?>
            </p>

            <ul class="social-links">
                <li>
                    <a href="<?= e($social['facebook'] ?? '#') ?>"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.5 21v-8h2.7l.4-3.2h-3.1V7.8c0-.9.3-1.5 1.6-1.5h1.7V3.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1v2.4H7.6V13h2.8v8z"/>
                        </svg>
                    </a>
                </li>

                <li>
                    <a href="<?= e($social['x'] ?? '#') ?>"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="X">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.3L5.3 21H2.2l7.3-8.2L2 3h6.4l4.4 5.8L17.8 3zm-1.1 16.2h1.7L7.3 4.7H5.5l11.2 14.5z"/>
                        </svg>
                    </a>
                </li>

                <li>
                    <a href="<?= e($social['instagram'] ?? '#') ?>"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>
                        </svg>
                    </a>
                </li>

                <li>
                    <a href="<?= e($social['youtube'] ?? '#') ?>"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <rect x="2.5" y="5.5" width="19" height="13" rx="4"/>
                            <path d="M10 9.5l5 2.5-5 2.5z" fill="currentColor"/>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">

            <p>
                &copy; <?= e(date('Y')) ?> KataTicket &middot;
                dp Ventures. <?= e(t('footer.rights')) ?>
            </p>

            <div class="footer-legal">
                <a href="<?= e(route_url('privacy')) ?>">
                    <?= e(t('footer.privacy')) ?>
                </a>

                <a href="<?= e(route_url('terms')) ?>">
                    <?= e(t('footer.terms')) ?>
                </a>
            </div>

        </div>
    </div>

</footer>

<?php
$hideBookCta = in_array($view ?? '', [
    'home',
    'auth/login',
    'auth/register',
], true);
?>

<?php if (!$hideBookCta): ?>
    <a class="kt-floating-book-cta"
       href="<?= e(url('/')) ?>">
        <span class="kt-floating-book-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">
                <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5H20v14H6.5A2.5 2.5 0 0 1 4 16.5z"/>
                <path d="M4 7.5v9M8 9h8M8 13h5"/>
                <path d="M17 5v14"/>
            </svg>
        </span>

        <span><?= e(t('floating.book_ticket')) ?></span>

        <span class="kt-floating-book-arrow" aria-hidden="true">&rarr;</span>
    </a>
<?php endif; ?>

    <script src="<?= e(url('assets/js/theme.js')) ?>" defer></script>
    <script src="<?= e(url('assets/js/menu.js')) ?>" defer></script>
    <script src="<?= e(url('assets/js/ui.js')) ?>" defer></script>
    <?php foreach (($scripts ?? []) as $script): ?>
        <script src="<?= e(url('assets/js/' . $script)) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>

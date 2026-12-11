<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" data-pref="system" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? config('app_name')) ?></title>

    <script>
        // Choose the theme before the page paints, so it never flashes the wrong colours
        (function () {
            var pref = 'system';
            try { pref = localStorage.getItem('theme') || 'system'; } catch (e) {}
            if (pref !== 'light' && pref !== 'dark') { pref = 'system'; }
            var dark = pref === 'dark' ||
                (pref === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            var root = document.documentElement;
            root.setAttribute('data-pref', pref);
            root.setAttribute('data-theme', dark ? 'dark' : 'light');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
    <header class="site-header">
        <div class="container header-inner">

            <a class="brand" href="<?= e(url('/')) ?>">
                <img src="<?= e(url('assets/images/kataticket-logo-dark.png')) ?>" alt="KataTicket" class="logo">
            </a>

            <nav id="site-nav" class="site-nav" aria-label="Main">
                <ul class="nav-list">

                    <!-- Explore -->
                    <li class="dropdown">
                        <button type="button" class="nav-link" data-dropdown
                                aria-expanded="false" aria-controls="menu-explore">
                            <?= e(t('nav.explore')) ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 9l6 6 6-6"/>
                            </svg>
                        </button>

                        <ul id="menu-explore" class="menu mega-menu" hidden>
                            <li class="mega-menu-heading">
                                <?= e(t('footer.explore')) ?>
                            </li>

                            <li>
                                <a href="<?= e(route_url('routes')) ?>">
                                    <span><?= e(t('nav.routes')) ?></span>
                                </a>
                            </li>

                            <li>
                                <a href="<?= e(route_url('agencies')) ?>">
                                    <span><?= e(t('nav.agencies')) ?></span>
                                </a>
                            </li>

                            <li>
                                <a href="<?= e(route_url('about')) ?>">
                                    <span><?= e(t('nav.about')) ?></span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- My tickets -->
                    <li class="dropdown">
                        <button type="button" class="nav-link" data-dropdown
                                aria-expanded="false" aria-controls="menu-tickets">
                            <?= e(t('nav.my_tickets')) ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 9l6 6 6-6"/>
                            </svg>
                        </button>

                        <ul id="menu-tickets" class="menu mega-menu" hidden>
                            <li class="mega-menu-heading">
                                <?= e(t('nav.my_tickets')) ?>
                            </li>

                            <li>
                                <a href="<?= e(route_url('my-bookings')) ?>">
                                    <span><?= e(t('nav.my_bookings')) ?></span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Help -->
                    <li class="dropdown">
                        <button type="button" class="nav-link" data-dropdown
                                aria-expanded="false" aria-controls="menu-help">
                            <?= e(t('nav.help')) ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 9l6 6 6-6"/>
                            </svg>
                        </button>

                        <ul id="menu-help" class="menu mega-menu" hidden>
                            <li class="mega-menu-heading">
                                <?= e(t('footer.support')) ?>
                            </li>

                            <li>
                                <a href="<?= e(route_url('help')) ?>">
                                    <span><?= e(t('nav.help')) ?></span>
                                </a>
                            </li>

                            <li>
                                <a href="<?= e(route_url('faq')) ?>">
                                    <span><?= e(t('footer.faq')) ?></span>
                                </a>
                            </li>

                            <li>
                                <a href="<?= e(route_url('contact')) ?>">
                                    <span><?= e(t('footer.contact')) ?></span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <?php if (\App\Support\Auth::check()): ?>
                        <li class="dropdown">
                            <button type="button" class="nav-link" data-dropdown
                                    aria-expanded="false" aria-controls="menu-account">
                                <?= e(sprintf(t('auth.hello'), \App\Support\Auth::user()['username'])) ?>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6 9l6 6 6-6"/>
                                </svg>
                            </button>

                            <ul id="menu-account" class="menu mega-menu" hidden>
                                <li class="mega-menu-heading">
                                    <?= e(sprintf(t('auth.hello'), \App\Support\Auth::user()['username'])) ?>
                                </li>

                                <li>
                                    <a href="<?= e(route_url('my-bookings')) ?>">
                                        <span><?= e(t('nav.my_bookings')) ?></span>
                                    </a>
                                </li>

                                <li>
                                    <form method="post" action="<?= e(route_url('logout')) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="menu-button">
                                            <?= e(t('auth.logout')) ?>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li>
                            <a class="nav-link" href="<?= e(route_url('login')) ?>">
                                <?= e(t('nav.login')) ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (\App\Support\Auth::isAdmin()): ?>
                        <li>
                            <a class="nav-link" href="<?= e(route_url('admin')) ?>">
                                <?= e(t('nav.admin')) ?>
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </nav>


            <div class="header-tools">
                <div class="dropdown">
                    <button type="button" class="icon-btn lang-button" data-dropdown aria-expanded="false"
                            aria-controls="lang-list" aria-label="<?= e(t('nav.language')) ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                        <span><?= e(strtoupper(current_lang())) ?></span>
                    </button>
                    <ul id="lang-list" class="menu" hidden>
                        <?php foreach (config('languages') as $code => $name): ?>
                            <li>
                                <a href="?<?= e(http_build_query(array_merge($_GET, ['lang' => $code]))) ?>" lang="<?= e($code) ?>"
                                   <?= $code === current_lang() ? 'aria-current="true"' : '' ?>><?= e($name) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="dropdown">
                    <button type="button" id="theme-button" class="icon-btn theme-button" data-dropdown
                            aria-expanded="false" aria-controls="theme-list" aria-label="<?= e(t('nav.theme')) ?>">
                        <svg class="i-light" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        <svg class="i-dark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                        <svg class="i-system" viewBox="0 0 24 24" aria-hidden="true"><rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    </button>
                    <ul id="theme-list" class="menu menu-icons" role="menu" hidden>
                        <li role="none">
                            <button type="button" role="menuitemradio" aria-checked="false" data-theme-choice="light"
                                    class="icon-btn menu-item" aria-label="Light" title="Light">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                            </button>
                        </li>
                        <li role="none">
                            <button type="button" role="menuitemradio" aria-checked="false" data-theme-choice="dark"
                                    class="icon-btn menu-item" aria-label="Dark" title="Dark">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                            </button>
                        </li>
                        <li role="none">
                            <button type="button" role="menuitemradio" aria-checked="false" data-theme-choice="system"
                                    class="icon-btn menu-item" aria-label="System" title="System">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <button type="button" id="nav-toggle" class="icon-btn nav-toggle" aria-expanded="false"
                    aria-controls="site-nav" aria-label="<?= e(t('nav.menu')) ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

        </div>
    </header>

    <?php $flashMessages = \App\Support\Flash::pull(); ?>
    <?php if ($flashMessages): ?>
        <div class="flash-wrap">
            <?php foreach ($flashMessages as $flash): ?>
                <p class="alert alert-<?= e($flash['type']) ?>" role="status">
                    <span><?= e($flash['text']) ?></span>
                    <button type="button" class="flash-close" data-dismiss aria-label="Close">&times;</button>
                </p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <main>

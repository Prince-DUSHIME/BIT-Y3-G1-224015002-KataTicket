<section class="hero">
    <div class="container">
        <h1><?= e(t('hero.title')) ?></h1>

        <div class="card search-card" id="booking">
            <h2><?= e(t('search.title')) ?></h2>

            <form class="search-form" action="<?= e(url('index.php')) ?>" method="get"
                  data-destinations-url="<?= e(route_url('api/destinations')) ?>"
                  data-agencies-url="<?= e(route_url('api/agencies')) ?>">
                <input type="hidden" name="route" value="search">

                <div class="field">
                    <label for="from"><?= e(t('search.from')) ?></label>
                    <div class="control">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                        <select id="from" name="from" required>
                            <option class="placeholder" value="" disabled selected hidden><?= e(t('search.from_placeholder')) ?></option>
                            <?php foreach ($origins as $town): ?>
                                <option value="<?= e($town) ?>"><?= e($town) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="button" id="swap" class="swap-btn" aria-label="<?= e(t('search.swap')) ?>" title="<?= e(t('search.swap')) ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4 3.5 7.5 7 11M3.5 7.5H20M17 20l3.5-3.5L17 13M20.5 16.5H4"/></svg>
                </button>

                <div class="field">
                    <label for="to"><?= e(t('search.to')) ?></label>
                    <div class="control">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                        <select id="to" name="to" required>
                            <option class="placeholder" value="" disabled selected hidden><?= e(t('search.to_placeholder')) ?></option>
                            <?php foreach ($destinations as $town): ?>
                                <option value="<?= e($town) ?>"><?= e($town) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="agency"><?= e(t('search.agency')) ?></label>
                    <div class="control">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="13" rx="3"/><path d="M4 11h16M8 20v-3M16 20v-3"/></svg>
                        <select id="agency" name="agency">
                            <option class="placeholder" value="" selected><?= e(t('search.agency_placeholder')) ?></option>
                            <?php foreach ($agencies as $agencyName): ?>
                                <option value="<?= e($agencyName) ?>"><?= e($agencyName) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="date"><?= e(t('results.date')) ?></label>
                    <div class="control">
                        <input
                            type="date"
                            id="date"
                            name="date"
                            value=""
                            min="<?= e(date('Y-m-d')) ?>"
                            required
                        >
                    </div>
                </div>                
                
                <button type="submit" class="btn btn-primary"><?= e(t('search.button')) ?></button>
            </form>

            <p id="search-error" class="form-error" role="alert" hidden><?= e(t('search.load_error')) ?></p>
            <p class="search-note"><?= e(t('search.note')) ?></p>
        </div>
    </div>
</section>

<div class="container tiles-wrap">
    <section class="tiles" aria-label="KataTicket">
        <a class="tile" href="<?= e(route_url('help')) ?>">
            <span class="tile-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg></span>
            <h3><?= e(t('tile.assistant.title')) ?></h3>
            <p><?= e(t('tile.assistant.text')) ?></p>
            <span class="more"><?= e(t('tile.open')) ?> &rarr;</span>
        </a>
        <a class="tile" href="<?= e(route_url('routes')) ?>">
            <span class="tile-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg></span>
            <h3><?= e(t('nav.routes')) ?></h3>
            <p><?= e(t('tile.routes.text')) ?></p>
            <span class="more"><?= e(t('tile.open')) ?> &rarr;</span>
        </a>
        <a class="tile" href="<?= e(route_url('agencies')) ?>">
            <span class="tile-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="13" rx="3"/><path d="M4 11h16M8 20v-3M16 20v-3"/></svg></span>
            <h3><?= e(t('nav.agencies')) ?></h3>
            <p><?= e(t('tile.agencies.text')) ?></p>
            <span class="more"><?= e(t('tile.open')) ?> &rarr;</span>
        </a>
        <a class="tile" href="<?= e(route_url('help')) ?>">
            <span class="tile-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/></svg></span>
            <h3><?= e(t('tile.howto.title')) ?></h3>
            <p><?= e(t('tile.howto.text')) ?></p>
            <span class="more"><?= e(t('tile.open')) ?> &rarr;</span>
        </a>
    </section>
</div>

<section class="about-page">

    <!-- Hero / About KataTicket -->
    <div class="about-hero">
        <img
            src="<?= e(url('assets/images/about-hero.jpg')) ?>"
            alt="<?= e(t('about.image.hero')) ?>"
        >

        <div class="about-hero-content">
            <span><?= e(t('about.eyebrow')) ?></span>
            <h1><?= e(t('about.title')) ?></h1>
            <p><?= e(t('about.tagline')) ?></p>
        </div>
    </div>

    <div class="container about-content">
        <section class="about-intro">
            <h2><?= e(t('about.intro.title')) ?></h2>

            <p><?= e(t('about.intro.p1')) ?></p>

            <p><?= e(t('about.intro.p2')) ?></p>

            <p><?= e(t('about.intro.p3')) ?></p>
        </section>

        <!-- Travel destinations -->
        <section class="about-feature">
            <div class="about-feature-image">
                <img
                    src="<?= e(url('assets/images/about-destinations.jpg')) ?>"
                    alt="<?= e(t('about.image.destinations')) ?>"
                    loading="lazy"
                >
            </div>

            <div class="about-feature-content">
                <h2><?= e(t('about.destinations.title')) ?></h2>

                <p><?= e(t('about.destinations.p1')) ?></p>

                <p><?= e(t('about.destinations.p2')) ?></p>

                <a href="<?= e(route_url('routes')) ?>" class="btn btn-primary"><?= e(t('about.destinations.button')) ?></a>
            </div>
        </section>

        <!-- The KataTicket experience -->
        <section class="about-feature about-feature-reverse">
            <div class="about-feature-image">
                <img
                    src="<?= e(url('assets/images/about-experience.jpg')) ?>"
                    alt="<?= e(t('about.image.experience')) ?>"
                    loading="lazy"
                >
            </div>

            <div class="about-feature-content">
                <h2><?= e(t('about.experience.title')) ?></h2>

                <p><?= e(t('about.experience.p1')) ?></p>

                <ul>
                    <li><?= e(t('about.experience.feature1')) ?></li>
                    <li><?= e(t('about.experience.feature2')) ?></li>
                    <li><?= e(t('about.experience.feature3')) ?></li>
                    <li><?= e(t('about.experience.feature4')) ?></li>
                </ul>

                <p><?= e(t('about.experience.p2')) ?></p>

                <a href="<?= e(route_url('help')) ?>" class="btn btn-primary"><?= e(t('about.experience.button')) ?></a>
            </div>
        </section>

        <!-- Closing section -->
        <section class="about-closing">
            <h2><?= e(t('about.closing.title')) ?></h2>

            <p><?= e(t('about.closing.text')) ?></p>

            <a href="<?= e(route_url('search')) ?>" class="btn btn-primary"><?= e(t('about.closing.button')) ?></a>
        </section>

    </div>
</section>
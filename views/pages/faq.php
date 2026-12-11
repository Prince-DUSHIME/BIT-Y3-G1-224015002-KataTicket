<section class="kt-page">

    <div class="kt-page-hero">
        <div class="kt-page-hero-content">
            <span><?= e(t('pages.faq.eyebrow')) ?></span>
            <h1><?= e(t('pages.faq.title')) ?></h1>
            <p><?= e(t('pages.faq.subtitle')) ?></p>
        </div>
    </div>

    <div class="container kt-page-content">

        <section class="kt-section kt-faq-intro">
            <h2><?= e(t('pages.faq.intro_title')) ?></h2>
            <p><?= e(t('pages.faq.intro_text')) ?></p>
        </section>

        <section class="kt-section kt-faq-section">

            <div class="kt-faq-group">
                <span class="kt-eyebrow"><?= e(t('pages.faq.booking_group')) ?></span>

                <details class="kt-faq-item" id="faq-book-ticket">
                    <summary><?= e(t('pages.faq.q1')) ?></summary>
                    <p><?= e(t('pages.faq.a1')) ?></p>
                </details>

                <details class="kt-faq-item" id="faq-receive-ticket">
                    <summary><?= e(t('pages.faq.q2')) ?></summary>
                    <p><?= e(t('pages.faq.a2')) ?></p>
                </details>

                <details class="kt-faq-item" id="faq-cancel-booking">
                    <summary><?= e(t('pages.faq.q3')) ?></summary>
                    <p><?= e(t('pages.faq.a3')) ?></p>
                </details>
            </div>

            <div class="kt-faq-group">
                <span class="kt-eyebrow"><?= e(t('pages.faq.payment_group')) ?></span>

                <details class="kt-faq-item">
                    <summary><?= e(t('pages.faq.q4')) ?></summary>
                    <p><?= e(t('pages.faq.a4')) ?></p>
                </details>

                <details class="kt-faq-item">
                    <summary><?= e(t('pages.faq.q5')) ?></summary>
                    <p><?= e(t('pages.faq.a5')) ?></p>
                </details>
            </div>

            <div class="kt-faq-group">
                <span class="kt-eyebrow"><?= e(t('pages.faq.travel_group')) ?></span>

                <details class="kt-faq-item">
                    <summary><?= e(t('pages.faq.q6')) ?></summary>
                    <p><?= e(t('pages.faq.a6')) ?></p>
                </details>

                <details class="kt-faq-item">
                    <summary><?= e(t('pages.faq.q7')) ?></summary>
                    <p><?= e(t('pages.faq.a7')) ?></p>
                </details>
            </div>

        </section>

        <section class="kt-help-bottom">
            <div>
                <span class="kt-eyebrow"><?= e(t('pages.faq.bottom_eyebrow')) ?></span>
                <h2><?= e(t('pages.faq.bottom_title')) ?></h2>
                <p><?= e(t('pages.faq.bottom_text')) ?></p>
            </div>
            <a href="<?= e(route_url('help')) ?>" class="btn btn-primary">
                <?= e(t('pages.faq.help_button')) ?>
            </a>
        </section>

        <script>
        (() => {
            function openFaqFromHash() {
                const targetId = window.location.hash.substring(1);

                if (!targetId) {
                    return;
                }

                const target = document.getElementById(targetId);

                if (target && target.matches('details.kt-faq-item')) {
                    target.open = true;

                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', openFaqFromHash, { once: true });
            } else {
                openFaqFromHash();
            }
        })();
        </script>

    </div>
</section>
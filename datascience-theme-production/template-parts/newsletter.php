<?php
/**
 * Newsletter Subscription Form Template Part
 * @package DataScience
 */
?>

<section class="newsletter-section" aria-label="Newsletter Subscription">
    <div class="container">
        <div class="newsletter-inner animate-on-scroll">

            <!-- Information text -->
            <div class="newsletter-text">
                <h3 class="newsletter-title"><?php echo esc_html( ds_option( 'newsletter_title', 'Subscribe to Our Newsletter' ) ); ?></h3>
                <p class="newsletter-desc"><?php echo esc_html( ds_option( 'newsletter_desc', 'Get real-time alerts on premium IT stock arrivals, software version releases and expert developer tech articles.' ) ); ?></p>
            </div>

            <!-- Subscription Form -->
            <div>
                <form class="newsletter-form" id="newsletterForm" method="post">
                    <input
                        type="email"
                        class="newsletter-input"
                        placeholder="<?php esc_attr_e( 'Enter your active email address...', 'datascience' ); ?>"
                        name="email"
                        id="newsletterEmail"
                        required
                        aria-label="Email Address"
                    />
                    <button type="submit" class="btn btn--primary" id="newsletterSubmit">
                        <?php echo ds_icon( 'paper-plane' ); ?>
                        <span><?php echo esc_html( ds_option( 'newsletter_button', 'Subscribe' ) ); ?></span>
                    </button>
                </form>
                <div id="newsletterMessage" style="margin-top: 10px; font-size: 13px; font-weight: 600; display: none;" aria-live="polite"></div>
            </div>

        </div>
    </div>
</section>

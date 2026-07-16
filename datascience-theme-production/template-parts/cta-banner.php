<?php
/**
 * CTA Banner Template Part
 * @package DataScience
 */

$cta_label    = ds_option( 'cta_label', 'READY TO UPGRADE?' );
$cta_title    = ds_option( 'cta_title', 'Find the Right Solution for You' );
$cta_desc     = ds_option( 'cta_desc', 'Explore our products, services and apps that help you work smarter, learn better and grow faster.' );
$cta_btn_text = ds_option( 'cta_btn_text', 'Get Started' );
$cta_btn_url  = ds_option( 'cta_btn_url', datascience_page_url( 'services' ) );
?>

<section class="cta-banner" aria-label="Call to Action">
    <div class="container">
        <div class="cta-banner__inner animate-on-scroll">

            <!-- Content -->
            <div>
                <span class="cta-banner__label"><?php echo esc_html( $cta_label ); ?></span>
                <h2 class="cta-banner__title"><?php echo esc_html( $cta_title ); ?></h2>
                <p class="cta-banner__desc"><?php echo esc_html( $cta_desc ); ?></p>
                <a href="<?php echo esc_url( $cta_btn_url ); ?>" class="btn btn--primary btn--lg">
                    <?php echo esc_html( $cta_btn_text ); ?>
                    <?php echo ds_icon( 'arrow-right' ); ?>
                </a>
            </div>

            <!-- Floating visual graphic -->
            <div class="cta-banner__image">
                <svg width="220" height="220" viewBox="0 0 220 220" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <!-- Glow orb -->
                    <circle cx="110" cy="110" r="80" fill="rgba(0, 212, 255, 0.1)" filter="blur(20px)"/>
                    <g transform="translate(10, 10)">
                        <!-- Server rack isometric -->
                        <path d="M40 80 L100 50 L160 80 L100 110 Z" fill="#1e40af" opacity="0.6"/>
                        <path d="M40 80 L40 130 L100 160 L100 110 Z" fill="#1e3a8a"/>
                        <path d="M100 110 L100 160 L160 130 L160 80 Z" fill="#1d4ed8"/>

                        <!-- Highlights on Server -->
                        <path d="M40 92 L100 62 L160 92 L100 122 Z" fill="#60a5fa" opacity="0.3"/>
                        <line x1="60" y1="110" x2="80" y2="120" stroke="#00d4ff" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="60" y1="125" x2="80" y2="135" stroke="#f97316" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="120" cy="115" r="3" fill="#22c55e"/>
                        <circle cx="130" cy="110" r="3" fill="#22c55e"/>

                        <!-- Floating analytics card -->
                        <g transform="translate(110, 20)">
                            <rect width="60" height="40" rx="6" fill="#0f172a" stroke="#3b82f6" stroke-width="1"/>
                            <polyline points="10,30 22,18 35,25 50,10" stroke="#00d4ff" stroke-width="1.5" fill="none"/>
                            <circle cx="50" cy="10" r="2" fill="#00d4ff"/>
                        </g>

                        <!-- Secondary card -->
                        <g transform="translate(-10, 100)">
                            <rect width="50" height="30" rx="6" fill="#0f172a" stroke="#f97316" stroke-width="1" opacity="0.8"/>
                            <circle cx="15" cy="15" r="4" fill="#f97316"/>
                            <rect x="25" y="12" width="18" height="3" rx="1.5" fill="#94a3b8"/>
                            <rect x="25" y="18" width="12" height="3" rx="1.5" fill="#94a3b8" opacity="0.6"/>
                        </g>
                    </g>
                </svg>
            </div>

        </div>
    </div>
</section>

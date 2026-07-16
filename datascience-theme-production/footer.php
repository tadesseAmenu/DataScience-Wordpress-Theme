<?php
/**
 * Footer Template
 * @package DataScience
 */
?>
</main><!-- #main-content -->

<!-- FOOTER -->
<footer id="site-footer" role="contentinfo">
    <div class="container">
        <div class="footer-main">

            <!-- Brand Column -->
            <div class="footer-brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="136" height="34" class="logo-image" style="max-height:34px; width:auto; display:block; object-fit:contain;" />
                </a>
                <p class="footer-brand-desc">
                    <?php esc_html_e( 'Delivering reliable IT equipment, smart software solutions and excellent service to empower businesses, students and communities.', 'datascience' ); ?>
                </p>
                <?php 
                $facebook = ds_option( 'social_facebook', '#' );
                $telegram = ds_option( 'social_telegram', 'https://t.me/datascience_plc' );
                if ( empty($telegram) || $telegram === '#' ) $telegram = 'https://t.me/datascience_plc';
                $tiktok = ds_option( 'social_tiktok', 'https://www.tiktok.com/@datascienceplc?_r=1&_t=ZS-96WBqWe8Ini' );
                if ( empty($tiktok) || $tiktok === '#' ) $tiktok = 'https://www.tiktok.com/@datascienceplc?_r=1&_t=ZS-96WBqWe8Ini';
                $linkedin = ds_option( 'social_linkedin', 'https://www.linkedin.com/in/esubalew-amenu/' );
                if ( empty($linkedin) || $linkedin === '#' ) $linkedin = 'https://www.linkedin.com/in/esubalew-amenu/';
                ?>
                <div class="footer-socials">
                    <a href="<?php echo esc_url( $facebook ); ?>" class="social-btn social-btn--fb" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                    <a href="<?php echo esc_url( $telegram ); ?>" class="social-btn social-btn--tg" target="_blank" rel="noopener" aria-label="Telegram">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                    </a>
                    <a href="<?php echo esc_url( $tiktok ); ?>" class="social-btn social-btn--tt" target="_blank" rel="noopener" aria-label="TikTok">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.03 2.61-.01 3.91-.02.08 1.53.63 3.02 1.59 4.23.82.97 1.97 1.63 3.19 1.95v3.91a8.87 8.87 0 0 1-5.11-1.63v7.6c.07 1.98-.6 4.02-1.93 5.51-1.62 1.89-4.14 2.82-6.62 2.44-2.82-.4-5.26-2.61-5.91-5.38C.78 15.65.65 12.01 2.37 9.48c1.37-1.92 3.73-3.1 6.09-2.92.01 1.34.02 2.68.01 4.02-1.25-.09-2.58.37-3.39 1.35a3.84 3.84 0 0 0-.82 2.92c.23 1.56 1.57 2.78 3.12 2.9 1.83.18 3.52-.96 3.94-2.73.06-.32.07-.64.07-.96V0c1.04.01 2.08-.01 3.12.02z"/></svg>
                    </a>
                    <a href="<?php echo esc_url( $linkedin ); ?>" class="social-btn social-btn--li" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4 class="footer-col-title"><?php esc_html_e( 'Quick Links', 'datascience' ); ?></h4>
                <nav class="footer-links" aria-label="Quick Links">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'datascience' ); ?></a>
                    <a href="<?php echo esc_url( datascience_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About Us', 'datascience' ); ?></a>
                    <a href="<?php echo esc_url( datascience_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Our Services', 'datascience' ); ?></a>
                    <a href="<?php echo esc_url( datascience_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'datascience' ); ?></a>
                    <a href="<?php echo esc_url( datascience_page_url( 'faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'datascience' ); ?></a>
                </nav>
            </div>

            <!-- Products -->
            <div class="footer-col">
                <h4 class="footer-col-title"><?php esc_html_e( 'Products', 'datascience' ); ?></h4>
                <nav class="footer-links" aria-label="Products">
                    <?php
                    $apps = ds_get_apps( 6 );
                    if ( $apps ) :
                        foreach ( $apps as $app ) :
                    ?>
                        <a href="<?php echo esc_url( get_permalink( $app->ID ) ); ?>">
                            <?php echo esc_html( $app->post_title ); ?>
                        </a>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </nav>
            </div>

            <!-- Security & Payment Column -->
            <div class="footer-col">
                <h4 class="footer-col-title"><?php esc_html_e( 'Verified Operations', 'datascience' ); ?></h4>
                <p class="footer-brand-desc" style="font-size:12.5px; margin-bottom: 15px; color: var(--text-light);">
                    <?php esc_html_e( 'Secure localized operations, authentic hardware distribution, and certified developer listings.', 'datascience' ); ?>
                </p>
                <div class="payment-logos">
                    <div class="payment-logo payment-logo--visa">VISA</div>
                    <div class="payment-logo payment-logo--mc">
                        <div class="mc-red"></div>
                        <div class="mc-orange"></div>
                    </div>
                    <div class="payment-logo payment-logo--cbe">CBE</div>
                    <div class="payment-logo payment-logo--tele">Tele Birr</div>
                </div>
            </div>

        </div><!-- .footer-main -->

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p class="footer-copyright">
                <?php $copyright = get_theme_mod( 'footer_copyright', date_i18n( 'Y' ) . ' DataScience. All rights reserved.' ); if ( ! preg_match( '/^\s*\d{4}\b/', $copyright ) ) $copyright = date_i18n( 'Y' ) . ' ' . $copyright; echo '&copy; ' . esc_html( $copyright ); ?>
            </p>
        </div>

    </div>
</footer><!-- #site-footer -->


<!-- Back to Top -->
<button class="back-to-top" id="backToTop" aria-label="Back to Top">
    <?php echo ds_icon( 'chevron-up' ); ?>
</button>

<?php wp_footer(); ?>
</body>
</html>

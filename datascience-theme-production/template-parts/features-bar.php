<?php
/**
 * Features Bar Template Part
 * @package DataScience
 */
?>

<section class="features-bar" aria-label="Key Features">
    <div class="container">
        <div class="features-grid stagger-children">

            <!-- Feature 1 -->
            <div class="feature-item animate-on-scroll">
                <div class="feature-icon feature-icon--blue">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0H3" />
                    </svg>
                </div>
                <h3 class="feature-title"><?php echo esc_html( ds_option( 'home_feature_1_title', 'Quality IT Equipment' ) ); ?></h3>
                <p class="feature-desc"><?php echo esc_html( ds_option( 'home_feature_1_desc', 'Reliable laptops, desktops and accessories from trusted brands.' ) ); ?></p>
            </div>

            <!-- Feature 2 -->
            <div class="feature-item animate-on-scroll">
                <div class="feature-icon feature-icon--green">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </div>
                <h3 class="feature-title"><?php echo esc_html( ds_option( 'home_feature_2_title', 'Easy Shopping' ) ); ?></h3>
                <p class="feature-desc"><?php echo esc_html( ds_option( 'home_feature_2_desc', 'Simple ordering, secure payments and fast delivery.' ) ); ?></p>
            </div>

            <!-- Feature 3 -->
            <div class="feature-item animate-on-scroll">
                <div class="feature-icon feature-icon--orange">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                    </svg>
                </div>
                <h3 class="feature-title"><?php echo esc_html( ds_option( 'home_feature_3_title', 'Trusted Partner' ) ); ?></h3>
                <p class="feature-desc"><?php echo esc_html( ds_option( 'home_feature_3_desc', 'We are committed to your success with dedicated support.' ) ); ?></p>
            </div>

        </div>
    </div>
</section>

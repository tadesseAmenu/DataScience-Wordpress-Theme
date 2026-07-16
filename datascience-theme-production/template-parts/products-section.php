<?php
/**
 * Products / Apps Section
 * @package DataScience
 */

$apps = ds_get_apps( -1 );

// Fallback apps if no CPT posts
$fallback_apps = [
    [
        'name'     => '1-12 Textbooks',
        'desc'     => 'Digital textbooks for grades 1-12, aligned with the curriculum.',
        'icon'     => 'books',
        'play_url' => '#',
        'color'    => '#f59e0b',
        'badge'    => 'Educational',
        'category' => 'Education',
        'rating'   => '4.9',
        'platform' => 'Android / Web',
        'license'  => 'Free Textbook Reader',
        'downloads'=> '1M+',
    ],
    [
        'name'     => 'Transport App',
        'desc'     => 'Smart transport solution for schools and organizations.',
        'icon'     => 'bus',
        'play_url' => '#',
        'color'    => '#3b82f6',
        'badge'    => 'Enterprise',
        'category' => 'Utility',
        'rating'   => '4.7',
        'platform' => 'iOS & Android',
        'license'  => 'Client & Admin App',
        'downloads'=> '50K+',
    ],
    [
        'name'     => 'Movies Pro',
        'desc'     => 'Watch and enjoy a vast collection of movies and series.',
        'icon'     => 'movie',
        'play_url' => '#',
        'color'    => '#8b5cf6',
        'badge'    => 'Entertainment',
        'category' => 'Entertainment',
        'rating'   => '4.8',
        'platform' => 'Android / FireTV',
        'license'  => 'Ad-Supported Free',
        'downloads'=> '500K+',
    ],
    [
        'name'     => 'DriveERP',
        'desc'     => 'Modular ERP for dynamic business management.',
        'icon'     => 'erp',
        'play_url' => '#',
        'color'    => '#6b7280',
        'badge'    => 'Business',
        'category' => 'Finance',
        'rating'   => '4.6',
        'platform' => 'Web / Cloud',
        'license'  => 'Free Trial Available',
        'downloads'=> '10K+',
    ],
];
?>

<section class="products-section" id="products" aria-label="Our Products">
    <div class="container">

        <!-- Section Header -->
        <div class="section-header animate-on-scroll">
            <div>
                <span class="section-label"><?php echo esc_html( ds_option( 'home_apps_label', 'OUR PRODUCTS' ) ); ?></span>
                <h2 class="section-title"><?php echo esc_html( ds_option( 'home_apps_title', 'Powerful Apps for Everyone' ) ); ?></h2>
            </div>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'ds_app' ) ?: add_query_arg( 'post_type', 'ds_app', home_url( '/' ) ) ); ?>" class="view-all-link">
                <?php echo esc_html( ds_option( 'home_apps_link', 'View All Products' ) ); ?>
                <?php echo ds_icon( 'arrow-right' ); ?>
            </a>
        </div>

        <!-- Apps Slider Wrapper -->
        <div class="apps-slider-wrap animate-on-scroll">
            <button type="button" class="slider-nav slider-nav--prev" id="appsPrev" aria-label="Previous application">
                <?php echo ds_icon( 'chevron-left' ); ?>
            </button>
            <button type="button" class="slider-nav slider-nav--next" id="appsNext" aria-label="Next application">
                <?php echo ds_icon( 'chevron-right' ); ?>
            </button>

            <div class="apps-slider">
                <div class="apps-track" id="appsTrack">

                    <?php if ( $apps ) :
                        foreach ( $apps as $app ) :
                            get_template_part( 'template-parts/app-card', null, [
                                'post_id' => $app->ID,
                            ] );
                        endforeach;
                    else :
                        // Render fallback static apps
                        foreach ( $fallback_apps as $index => $app ) :
                            get_template_part( 'template-parts/app-card', null, [
                                'card_data' => $app,
                            ] );
                        endforeach;
                    endif; ?>

                </div>
            </div>
            
            <div class="slider-dots" id="appsDots"></div>
        </div>
    </div>
</section>

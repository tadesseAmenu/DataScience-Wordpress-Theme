<?php
/**
 * Why Choose Us Section
 * @package DataScience
 */

$pillars = [
    [
        'icon'  => 'shield',
        'title' => ds_option( 'home_why_1_title', 'Reliable Quality' ),
        'desc'  => ds_option( 'home_why_1_desc', 'All our software and hardware solutions pass rigorous industry-standard testing for security and execution.' ),
    ],
    [
        'icon'  => 'truck',
        'title' => ds_option( 'home_why_2_title', 'Swift Logistics' ),
        'desc'  => ds_option( 'home_why_2_desc', 'We offer rapid and reliable courier delivery and setup services to get your systems running immediately.' ),
    ],
    [
        'icon'  => 'lock',
        'title' => ds_option( 'home_why_3_title', 'Secure Ecosystems' ),
        'desc'  => ds_option( 'home_why_3_desc', 'Your transactions, accounts, and private customer databases are fully protected by military-grade encryption.' ),
    ],
    [
        'icon'  => 'headset',
        'title' => ds_option( 'home_why_4_title', '24/7 Dedicated Support' ),
        'desc'  => ds_option( 'home_why_4_desc', 'Our expert support engineers are always on standby to resolve technical queries and keep you online.' ),
    ],
];
?>

<section class="why-section" id="services" aria-label="Why Choose Us">
    <div class="container">

        <!-- Section Header -->
        <div class="section-header animate-on-scroll">
            <div>
                <span class="section-label"><?php echo esc_html( ds_option( 'home_why_label', 'WHY CHOOSE US' ) ); ?></span>
                <h2 class="section-title"><?php echo esc_html( ds_option( 'home_why_title', 'We Empower Your Digital Business Journey' ) ); ?></h2>
            </div>
        </div>

        <!-- Pillars Grid -->
        <div class="why-grid stagger-children">
            <?php foreach ( $pillars as $pillar ) : ?>
                <div class="why-card animate-on-scroll">
                    <div class="why-icon">
                        <?php echo ds_icon( $pillar['icon'] ); ?>
                    </div>
                    <div class="why-content">
                        <h3 class="why-title"><?php echo esc_html( $pillar['title'] ); ?></h3>
                        <p class="why-desc"><?php echo esc_html( $pillar['desc'] ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

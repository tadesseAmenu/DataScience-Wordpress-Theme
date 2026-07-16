<?php
/**
 * Equipment Section Template Part
 * @package DataScience
 */

$accessories_term = get_term_by( 'slug', 'accessories', 'ds_equipment_cat' );
$computer_tax_query = $accessories_term instanceof WP_Term ? [[
    'taxonomy' => 'ds_equipment_cat', 'field' => 'term_id', 'terms' => [ (int) $accessories_term->term_id ],
    'operator' => 'NOT IN', 'include_children' => true,
]] : [];

$equipment_items = get_posts( [
    'post_type'      => 'ds_equipment',
    'posts_per_page' => 8,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'post_status'    => 'publish',
    'tax_query'      => $computer_tax_query,
    'meta_query'     => [
        [
            'key'     => '_ds_featured',
            'value'   => '1',
            'compare' => '=',
        ],
    ],
] );

// If no featured items, get all
if ( ! $equipment_items ) {
    $equipment_items = get_posts( [
        'post_type'      => 'ds_equipment',
        'posts_per_page' => 8,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'post_status'    => 'publish',
        'tax_query'      => $computer_tax_query,
    ] );
}

// Fallback data
$fallback_equipment = [
    [
        'name'   => 'HP EliteBook 840 G8',
        'specs'  => 'Core i5 11th Gen 512GB SSD 8GB RAM 4GB GPU + Bag',
        'price'  => '66500',
        'original_price' => '75000',
        'badge'  => 'New',
        'image'  => '',
        'buy_url'=> '#',
    ],
    [
        'name'   => 'HP EliteBook 840 G4 Core i7',
        'specs'  => '7th Gen 512GB SSD 8GB RAM 4GB GPU + PC Bag',
        'price'  => '48500',
        'original_price' => '',
        'badge'  => '',
        'image'  => '',
        'buy_url'=> '#',
    ],
    [
        'name'   => 'HP EliteBook 640 Ryzen ULTRA 5',
        'specs'  => '13th Gen 512GB SSD 8GB RAM',
        'price'  => '99000',
        'original_price' => '115000',
        'badge'  => 'Hot',
        'image'  => '',
        'buy_url'=> '#',
    ],
    [
        'name'   => 'HP EliteBook 840 G3 Core i5',
        'specs'  => '6th Gen 512GB SSD 8GB RAM 4GB GPU + PC Bag',
        'price'  => '47000',
        'original_price' => '',
        'badge'  => '',
        'image'  => '',
        'buy_url'=> '#',
    ],
    [
        'name'   => 'HP ProBook 450 G9',
        'specs'  => 'Core i7 12th Gen 512GB SSD 16GB RAM + Bag',
        'price'  => '85000',
        'original_price' => '92000',
        'badge'  => 'Sale',
        'image'  => '',
        'buy_url'=> '#',
    ],
];
?>

<section class="equipment-section computers-section" id="computers" aria-label="Featured Computers">
    <div class="container">

        <!-- Section Header -->
        <div class="section-header animate-on-scroll">
            <div>
                <span class="section-label"><?php echo esc_html( ds_option( 'home_equipment_label', 'FEATURED COMPUTERS' ) ); ?></span>
                <h2 class="section-title"><?php echo esc_html( ds_option( 'home_equipment_title', 'Reliable Computers for Work, Learning, and Growth' ) ); ?></h2>
            </div>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'ds_equipment' ) ?: add_query_arg( 'post_type', 'ds_equipment', home_url( '/' ) ) ); ?>" class="view-all-link">
                <?php echo esc_html( ds_option( 'home_equipment_link', 'View All Computers' ) ); ?>
                <?php echo ds_icon( 'arrow-right' ); ?>
            </a>
        </div>

        <!-- Equipment Slider Wrapper -->
        <div class="equipment-slider-wrap animate-on-scroll" data-product-slider>
            <button type="button" class="slider-nav slider-nav--prev" data-slider-prev aria-label="Previous computer">
                <?php echo ds_icon( 'chevron-left' ); ?>
            </button>
            <button type="button" class="slider-nav slider-nav--next" data-slider-next aria-label="Next computer">
                <?php echo ds_icon( 'chevron-right' ); ?>
            </button>

            <div class="equipment-slider">
                <div class="equipment-track" data-slider-track>

                    <?php if ( $equipment_items ) :
                        foreach ( $equipment_items as $item ) :
                            get_template_part( 'template-parts/equipment-card', null, [
                                'post_id' => $item->ID,
                                'layout'  => 'slider',
                            ] );
                        endforeach;
                    else :
                        // Render Fallback static equipment cards
                        foreach ( $fallback_equipment as $eq ) :
                            get_template_part( 'template-parts/equipment-card', null, [
                                'card_data' => $eq,
                                'layout'    => 'slider',
                            ] );
                        endforeach;
                    endif; ?>

                </div>
            </div>

            <div class="slider-dots" data-slider-dots></div>
        </div>

    </div>
</section>

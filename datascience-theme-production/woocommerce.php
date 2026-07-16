<?php
/**
 * WooCommerce Template integration wrapper
 * @package DataScience
 */

get_header();
?>

<!-- Page Header Hero -->
<section class="page-hero" aria-label="Shop Page Header">
    <div class="container">
        <h1 class="page-hero__title">
            <?php
            if ( is_shop() ) {
                woocommerce_page_title();
            } else {
                the_title();
            }
            ?>
        </h1>
    </div>
</section>

<!-- Page Content Container -->
<div class="page-content">
    <div class="container">
        <?php woocommerce_content(); ?>
    </div>
</div>

<?php get_footer(); ?>

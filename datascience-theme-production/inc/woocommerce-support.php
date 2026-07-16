<?php
/**
 * WooCommerce Support
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Remove default WooCommerce styles
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Add WooCommerce theme support
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

add_action( 'woocommerce_before_main_content', function() {
    echo '<div class="container"><main class="woo-main">';
}, 10 );

add_action( 'woocommerce_after_main_content', function() {
    echo '</main></div>';
}, 10 );

// Cart fragments for AJAX cart update
add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {
    $fragments['.cart-count'] = '<span class="cart-count">' . WC()->cart->get_cart_contents_count() . '</span>';
    return $fragments;
} );

// Change add to cart text
add_filter( 'woocommerce_product_add_to_cart_text', function() {
    return __( 'Add to Cart', 'datascience' );
} );

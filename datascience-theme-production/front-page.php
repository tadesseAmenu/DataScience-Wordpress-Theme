<?php
/**
 * Front Page Template
 * @package DataScience
 */

get_header();
?>

<?php get_template_part( 'template-parts/hero' ); ?>
<?php get_template_part( 'template-parts/features-bar' ); ?>
<?php get_template_part( 'template-parts/stats-bar' ); ?>
<?php get_template_part( 'template-parts/products-section' ); ?>
<?php get_template_part( 'template-parts/equipment-section' ); ?>
<?php get_template_part( 'template-parts/accessories-section' ); ?>
<?php get_template_part( 'template-parts/why-choose-us' ); ?>
<?php get_template_part( 'template-parts/cta-banner' ); ?>
<?php get_template_part( 'template-parts/newsletter' ); ?>

<?php get_footer(); ?>

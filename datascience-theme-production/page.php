<?php
/**
 * Single Page Template
 * @package DataScience
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

    <!-- Page Header Hero -->
    <section class="page-hero" aria-label="<?php the_title_attribute(); ?>">
        <div class="container">
            <h1 class="page-hero__title"><?php the_title(); ?></h1>
        </div>
    </section>

    <!-- Page Content Container -->
    <div class="page-content">
        <div class="container">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages( [
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'datascience' ),
                        'after'  => '</div>',
                    ] );
                    ?>
                </div>
            </article>
        </div>
    </div>

<?php endwhile; ?>

<?php get_footer(); ?>

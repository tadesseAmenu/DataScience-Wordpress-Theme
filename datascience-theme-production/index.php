<?php
/**
 * Main Index Template (fallback)
 * @package DataScience
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title">
            <?php
            if ( is_home() ) {
                single_post_title();
            } else {
                esc_html_e( 'Latest Posts', 'datascience' );
            }
            ?>
        </h1>
    </div>
</section>

<div class="page-content">
    <div class="container">
        <?php if ( have_posts() ) : ?>
            <div style="display: grid; grid-template-columns: 1fr; gap: 30px; max-width: 800px; margin: 0 auto;">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 28px; background: var(--white); transition: var(--transition);">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div style="border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 20px;">
                                <?php the_post_thumbnail( 'large', ['style' => 'width:100%; height:auto; display:block;'] ); ?>
                            </div>
                        <?php endif; ?>
                        <h2 style="font-size: 22px; font-weight: 700; margin-bottom: 8px;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div style="font-size: 13px; color: var(--text-gray); margin-bottom: 14px;">
                            <?php echo get_the_date(); ?> &bull; <?php the_author(); ?>
                        </div>
                        <div style="font-size: 15px; color: var(--text-body); line-height: 1.7; margin-bottom: 18px;">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="btn btn--outline-dark btn--sm"><?php esc_html_e( 'Read More', 'datascience' ); ?></a>
                    </article>
                <?php endwhile; ?>
            </div>

            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 50px;">
                <?php echo paginate_links( ['prev_text' => '&larr; Previous', 'next_text' => 'Next &rarr;'] ); ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e( 'No posts found.', 'datascience' ); ?></p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>

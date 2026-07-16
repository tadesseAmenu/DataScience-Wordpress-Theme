<?php
/**
 * Archive Template
 * @package DataScience
 */

get_header();
?>

<!-- Page Header Hero -->
<section class="page-hero" aria-label="Archive Header">
    <div class="container">
        <h1 class="page-hero__title">
            <?php
            if ( is_post_type_archive( 'ds_equipment' ) ) {
                esc_html_e( 'Our IT Equipment Catalog', 'datascience' );
            } elseif ( is_post_type_archive( 'ds_app' ) ) {
                esc_html_e( 'Our Software Applications', 'datascience' );
            } else {
                the_archive_title();
            }
            ?>
        </h1>
        <?php the_archive_description( '<div class="archive-description" style="color: rgba(255,255,255,0.6); font-size:15px; margin-top:8px;">', '</div>' ); ?>
    </div>
</section>

<!-- Page Content Container -->
<div class="page-content">
    <div class="container">

        <?php if ( have_posts() ) : ?>

            <?php if ( is_post_type_archive( 'ds_equipment' ) || is_tax( 'ds_equipment_cat' ) ) : ?>
                <!-- Equipment Grid Layout -->
                <div class="apps-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
                    <?php while ( have_posts() ) : the_post();
                        get_template_part( 'template-parts/equipment-card', null, [
                            'post_id' => get_the_ID(),
                            'layout'  => 'slider',
                        ] );
                    endwhile; ?>
                </div>

            <?php elseif ( is_post_type_archive( 'ds_app' ) || is_tax( 'ds_app_cat' ) ) : ?>
                <!-- Apps Grid Layout -->
                <div class="apps-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 24px;">
                    <?php while ( have_posts() ) : the_post();
                        get_template_part( 'template-parts/app-card', null, [
                            'post_id' => get_the_ID(),
                        ] );
                    endwhile; ?>
                </div>

            <?php else : ?>
                <!-- Standard Post Archive Grid -->
                <div class="archive-content-grid" style="display: grid; grid-template-columns: 2.4fr 1fr; gap: 40px;">
                    <div class="archive-posts-list" style="display: grid; grid-template-columns: 1fr; gap: 30px;">
                        <?php while ( have_posts() ) : the_post(); ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="border:1px solid var(--border); border-radius: var(--radius-lg); padding: 24px; background: #fff;">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div style="border-radius: var(--radius-md); overflow:hidden; margin-bottom: 16px;">
                                        <?php the_post_thumbnail( 'large', ['style' => 'width:100%; height:auto; display:block;'] ); ?>
                                    </div>
                                <?php endif; ?>
                                <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 8px;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <div class="meta" style="font-size: 13px; color: var(--text-gray); margin-bottom: 12px;">
                                    <span><?php echo get_the_date(); ?></span> | <span><?php the_author(); ?></span>
                                </div>
                                <div style="font-size: 14px; color: var(--text-gray); line-height: 1.6; margin-bottom: 16px;">
                                    <?php the_excerpt(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="btn btn--outline-dark btn--sm"><?php esc_html_e( 'Read More', 'datascience' ); ?></a>
                            </article>
                        <?php endwhile; ?>
                    </div>
                    <aside class="sidebar-area">
                        <?php get_sidebar(); ?>
                    </aside>
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <div class="pagination" style="display:flex; justify-content:center; gap: 10px; margin-top: 50px;">
                <?php
                echo paginate_links( [
                    'prev_text' => '&larr; Previous',
                    'next_text' => 'Next &rarr;',
                ] );
                ?>
            </div>

        <?php else : ?>
            <p><?php esc_html_e( 'No posts found matching your criteria.', 'datascience' ); ?></p>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>

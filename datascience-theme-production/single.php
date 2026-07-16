<?php
/**
 * Single Post Template
 * @package DataScience
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

    <!-- Page Header Hero -->
    <section class="page-hero" aria-label="<?php the_title_attribute(); ?>">
        <div class="container">
            <h1 class="page-hero__title"><?php the_title(); ?></h1>
            <?php if ( get_post_type() === 'post' ) : ?>
                <div class="post-meta" style="color: rgba(255,255,255,0.6); font-size: 14px; margin-top: 8px;">
                    <span><?php echo get_the_date(); ?></span>
                    <span style="margin: 0 8px;">&bull;</span>
                    <span><?php the_author(); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Page Content Container -->
    <div class="page-content">
        <div class="container" style="max-width: 900px;">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <?php if ( has_post_thumbnail() && get_post_type() !== 'ds_app' && get_post_type() !== 'ds_equipment' ) : ?>
                    <div class="post-thumbnail" style="margin-bottom: 30px; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                        <?php the_post_thumbnail( 'large', ['style' => 'width: 100%; height: auto; display: block;'] ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php if ( get_post_type() === 'ds_equipment' ) :
                        $price          = get_post_meta( get_the_ID(), '_ds_price', true );
                        $original_price = get_post_meta( get_the_ID(), '_ds_original_price', true );
                        $specs          = get_post_meta( get_the_ID(), '_ds_specs', true );
                        $badge          = get_post_meta( get_the_ID(), '_ds_badge', true );
                        $buy_url        = get_post_meta( get_the_ID(), '_ds_buy_url', true ) ?: '#';
                    ?>
                        <div class="equipment-single-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
                            <div class="equipment-single-media">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border);">
                                        <?php the_post_thumbnail( 'large', ['style' => 'width: 100%; height: auto; display: block;'] ); ?>
                                    </div>
                                <?php else : ?>
                                    <div style="background: #f1f5f9; border-radius: var(--radius-lg); padding: 40px; text-align: center; border: 1px solid var(--border);">
                                        <svg viewBox="0 0 300 180" fill="none" style="max-width: 100%; height: auto;">
                                            <rect x="50" y="30" width="200" height="110" rx="8" fill="#1e293b"/>
                                            <rect x="60" y="40" width="180" height="90" rx="4" fill="#0f172a"/>
                                            <rect x="30" y="140" width="240" height="10" rx="4" fill="#64748b"/>
                                            <rect x="110" y="140" width="80" height="4" rx="2" fill="#475569"/>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="equipment-single-info" style="display: flex; flex-direction: column; justify-content: center;">
                                <?php if ( $badge ) : ?>
                                    <span class="badge" style="align-self: flex-start; background: var(--primary); color: #fff; padding: 4px 12px; font-size: 12px; font-weight: 700; border-radius: 4px; margin-bottom: 12px; text-transform: uppercase;"><?php echo esc_html( $badge ); ?></span>
                                <?php endif; ?>

                                <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 16px;"><?php the_title(); ?></h2>

                                <div class="price-box" style="margin-bottom: 20px;">
                                    <span style="font-size: 32px; font-weight: 900; color: var(--primary);"><?php echo esc_html( ds_format_price( $price ) ); ?></span>
                                    <?php if ( $original_price ) : ?>
                                        <span style="font-size: 18px; text-decoration: line-through; color: var(--text-gray); margin-left: 12px;"><?php echo esc_html( ds_format_price( $original_price ) ); ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="specs-box" style="background: var(--light-bg); border: 1px solid var(--border); padding: 20px; border-radius: var(--radius-md); margin-bottom: 24px;">
                                    <h4 style="font-size: 14px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.05em;"><?php esc_html_e( 'Specifications', 'datascience' ); ?></h4>
                                    <p style="font-size: 14px; color: var(--text-gray); line-height: 1.6;"><?php echo esc_html( $specs ); ?></p>
                                </div>

                                <a href="<?php echo esc_url( $buy_url ); ?>" class="btn btn--primary btn--lg" style="justify-content: center;">
                                    <?php echo ds_icon( 'cart' ); ?>
                                    <span><?php esc_html_e( 'Place Order Now', 'datascience' ); ?></span>
                                </a>
                            </div>
                        </div>

                        <div class="equipment-description" style="border-top: 1px solid var(--border); padding-top: 30px;">
                            <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 16px;"><?php esc_html_e( 'Product Overview', 'datascience' ); ?></h3>
                            <div style="font-size: 16px; line-height: 1.7; color: var(--text-gray);"><?php the_content(); ?></div>
                        </div>

                    <?php elseif ( get_post_type() === 'ds_app' ) :
                        $play_url   = get_post_meta( get_the_ID(), '_ds_play_url', true );
                        $app_store  = get_post_meta( get_the_ID(), '_ds_app_store_url', true );
                        $web_url    = get_post_meta( get_the_ID(), '_ds_web_url', true );
                    ?>
                        <div class="app-single-grid" style="display: grid; grid-template-columns: auto 1fr; gap: 30px; align-items: center; margin-bottom: 40px; background: var(--light-bg); border: 1px solid var(--border); padding: 30px; border-radius: var(--radius-lg);">
                            <div class="app-single-icon" style="width: 120px; height: 120px; border-radius: 24px; overflow: hidden; background: #fff; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-md);">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'app-icon', ['style' => 'width: 100%; height: 100%; object-fit: cover;'] ); ?>
                                <?php else : ?>
                                    <svg width="64" height="64" viewBox="0 0 56 56" fill="none">
                                        <rect width="56" height="56" rx="12" fill="#f0f4ff"/>
                                        <rect x="14" y="18" width="28" height="4" rx="2" fill="#1a56db"/>
                                        <rect x="14" y="26" width="20" height="4" rx="2" fill="#60a5fa"/>
                                    </svg>
                                <?php endif; ?>
                            </div>

                            <div class="app-single-actions">
                                <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 12px;"><?php the_title(); ?></h2>
                                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                                    <?php if ( $play_url ) : ?>
                                        <a href="<?php echo esc_url( $play_url ); ?>" class="btn btn--primary" target="_blank" rel="noopener noreferrer">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px;"><path d="M3 20.5v-17c0-.83.94-1.3 1.6-.8l14 8.5a1 1 0 010 1.6l-14 8.5c-.66.5-1.6.03-1.6-.8z"/></svg>
                                            <span><?php esc_html_e( 'Google Play', 'datascience' ); ?></span>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ( $app_store ) : ?>
                                        <a href="<?php echo esc_url( $app_store ); ?>" class="btn btn--outline-dark" target="_blank" rel="noopener noreferrer">
                                            <span><?php esc_html_e( 'App Store', 'datascience' ); ?></span>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ( $web_url ) : ?>
                                        <a href="<?php echo esc_url( $web_url ); ?>" class="btn btn--outline" style="border-color: var(--primary); color: var(--primary);" target="_blank" rel="noopener noreferrer">
                                            <span><?php esc_html_e( 'Launch Web App', 'datascience' ); ?></span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="app-description">
                            <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 16px;"><?php esc_html_e( 'About the App', 'datascience' ); ?></h3>
                            <div style="font-size: 16px; line-height: 1.7; color: var(--text-gray);"><?php the_content(); ?></div>
                        </div>

                    <?php else : ?>
                        <!-- Standard Post Content -->
                        <div style="font-size: 16px; line-height: 1.8; color: var(--text-dark);">
                            <?php the_content(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Page navigation -->
                <div class="post-navigation-links" style="display: flex; justify-content: space-between; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); padding: 20px 0; margin: 40px 0;">
                    <div class="nav-prev"><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
                    <div class="nav-next"><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
                </div>

                <!-- Comments Area -->
                <?php
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>

            </article>
        </div>
    </div>

<?php endwhile; ?>

<?php get_footer(); ?>

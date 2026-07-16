<?php
/**
 * Single Template for Software Apps (ds_app)
 * @package DataScience
 */

get_header();

while ( have_posts() ) : the_post();
    $play_url   = get_post_meta( get_the_ID(), '_ds_play_url', true );
    $app_store  = get_post_meta( get_the_ID(), '_ds_app_store_url', true );
    $web_url    = get_post_meta( get_the_ID(), '_ds_web_url', true );
    $downloads  = get_post_meta( get_the_ID(), '_ds_downloads', true ) ?: '10,000+';
    $rating     = get_post_meta( get_the_ID(), '_ds_rating', true ) ?: '4.5';
    $color      = get_post_meta( get_the_ID(), '_ds_color', true ) ?: '#06b6d4';
    $icon_type  = get_post_meta( get_the_ID(), '_ds_icon_type', true ) ?: 'books';
    $categories = wp_get_post_terms( get_the_ID(), 'ds_app_cat' );
    $cat_name   = ! empty( $categories ) ? $categories[0]->name : __( 'Application', 'datascience' );
?>

<!-- Premium Product Details Hero -->
<section style="background: linear-gradient(135deg, #090d16 0%, #1e1b4b 100%); padding: 100px 0 80px; position: relative; overflow: hidden; color: #fff;">
    <div style="position: absolute; inset: 0; background: radial-gradient(circle at 20% 30%, rgba(6,182,212,0.15) 0%, rgba(0,0,0,0) 70%); z-index: 1;"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div style="display: grid; grid-template-columns: 1fr 1.4fr; gap: 60px; align-items: center;" class="bento-grid">
            
            <!-- Left: App Icon & Core Action Badges -->
            <div style="display: flex; flex-direction: column; align-items: center; text-align: center; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: var(--radius-2xl); padding: 40px; backdrop-filter: blur(10px);" class="animate-on-scroll">
                <div style="margin-bottom: 24px;">
                    <div style="width: 100px; height: 100px; border-radius: var(--radius-2xl); display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3); overflow: hidden;">
                        <?php echo ds_get_app_card_icon_html( get_the_ID() ); ?>
                    </div>
                </div>
                
                <span class="section-label" style="background: rgba(6, 182, 212, 0.08); color: var(--cyan); border-color: rgba(6, 182, 212, 0.12); margin-bottom: 12px;"><?php echo esc_html( $cat_name ); ?></span>
                
                <h2 style="font-size: 24px; font-weight: 800; color: #fff; margin: 0 0 20px;"><?php the_title(); ?></h2>
                
                <!-- Metrics Bar -->
                <div style="display: flex; justify-content: center; gap: 20px; width: 100%; margin-bottom: 24px; border-top: 1px solid rgba(255,255,255,0.06); border-bottom: 1px solid rgba(255,255,255,0.06); padding: 12px 0;">
                    <div style="text-align: center;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 2px;">Rating</span>
                        <span style="font-size: 15px; font-weight: 700; color: #eab308; display: flex; align-items: center; justify-content: center; gap: 4px;">
                            ⭐ <?php echo esc_html( $rating ); ?>
                        </span>
                    </div>
                    <div style="width: 1px; background: rgba(255,255,255,0.08);"></div>
                    <div style="text-align: center;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 2px;">Installs</span>
                        <span style="font-size: 15px; font-weight: 700; color: #fff;"><?php echo esc_html( $downloads ); ?></span>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px; width: 100%;">
                    <?php if ( $play_url ) : ?>
                        <a href="<?php echo esc_url( $play_url ); ?>" class="btn btn--primary" target="_blank" rel="noopener noreferrer" style="width: 100%; text-align: center; justify-content: center; background: #0f172a; border-color: #0f172a; color:#fff; display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M3 20.5v-17c0-.83.94-1.3 1.6-.8l14 8.5a1 1 0 010 1.6l-14 8.5c-.66.5-1.6.03-1.6-.8z"/></svg>
                            <?php esc_html_e( 'View on Google Play', 'datascience' ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $app_store ) : ?>
                        <a href="<?php echo esc_url( $app_store ); ?>" class="btn" target="_blank" rel="noopener noreferrer" style="width: 100%; text-align: center; justify-content: center; background: rgba(255,255,255,0.08); color: #fff; border-color: rgba(255,255,255,0.15); text-decoration: none;">
                            <?php esc_html_e( 'View on the App Store', 'datascience' ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $web_url ) : ?>
                        <a href="<?php echo esc_url( $web_url ); ?>" class="btn" target="_blank" rel="noopener" style="width: 100%; text-align: center; justify-content: center; background: rgba(255,255,255,0.08); color: #fff; border-color: rgba(255,255,255,0.15); text-decoration: none;">
                            <?php esc_html_e( 'Access Web Version', 'datascience' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: App Introduction details -->
            <div class="animate-on-scroll">
                <span class="section-label" style="background: rgba(37,99,235,0.1); color: var(--primary); border-color: rgba(37,99,235,0.2); margin-bottom: 16px;"><?php esc_html_e( 'DEVELOPER PROFILE SHOWCASE', 'datascience' ); ?></span>
                <h1 style="font-size: 40px; font-weight: 800; color: #fff; margin: 0 0 16px; letter-spacing: -1px; line-height: 1.2;"><?php the_title(); ?></h1>
                
                <div style="font-size: 16.5px; color: #cbd5e1; line-height: 1.8; margin-bottom: 30px;">
                    <?php the_excerpt(); ?>
                </div>

                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-lg); padding: 12px 20px; min-width: 140px;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 4px;"><?php esc_html_e( 'OS Platform', 'datascience' ); ?></span>
                        <span style="font-size: 14.5px; font-weight: 600; color: #fff;"><?php esc_html_e( 'Android / Cross-Platform', 'datascience' ); ?></span>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-lg); padding: 12px 20px; min-width: 140px;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 4px;"><?php esc_html_e( 'Developer', 'datascience' ); ?></span>
                        <span style="font-size: 14.5px; font-weight: 600; color: #fff;">Data S Trading PLC</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Content and Custom Order Form Container -->
<div class="page-content" style="padding: var(--section-gap) 0; background: #fafafa;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1.5fr 1.1fr; gap: 50px; align-items: start;" class="bento-grid">
            
            <!-- Left: App Features and Full Content -->
            <div>
                <div style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-2xl); padding: 40px; margin-bottom: 40px; box-shadow: 0 4px 6px rgba(15,23,42,0.015);">
                    <h2 style="font-size: 24px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px;"><?php esc_html_e( 'Application Capabilities', 'datascience' ); ?></h2>
                    <div style="font-size: 15.5px; color: var(--text-gray); line-height: 1.8; margin-bottom: 30px;">
                        <?php the_content(); ?>
                    </div>

                    <h3 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 16px;"><?php esc_html_e( 'Technology Stack & Integrations', 'datascience' ); ?></h3>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <span style="padding: 6px 14px; background: #f1f5f9; border-radius: var(--radius-md); font-size: 13px; font-weight: 600; color: var(--text-dark);"><?php esc_html_e( 'Cloud API Synchronization', 'datascience' ); ?></span>
                        <span style="padding: 6px 14px; background: #f1f5f9; border-radius: var(--radius-md); font-size: 13px; font-weight: 600; color: var(--text-dark);"><?php esc_html_e( 'Robust End-to-End Encryption', 'datascience' ); ?></span>
                        <span style="padding: 6px 14px; background: #f1f5f9; border-radius: var(--radius-md); font-size: 13px; font-weight: 600; color: var(--text-dark);"><?php esc_html_e( 'Offline-First Synchronization', 'datascience' ); ?></span>
                        <span style="padding: 6px 14px; background: #f1f5f9; border-radius: var(--radius-md); font-size: 13px; font-weight: 600; color: var(--text-dark);"><?php esc_html_e( 'Premium Native UI rendering', 'datascience' ); ?></span>
                    </div>
                </div>
            </div>

            <!-- Right: Lead Capture / Order an App Like This -->
            <div>
                <div style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-2xl); padding: 40px; position: sticky; top: 110px; box-shadow: 0 20px 45px rgba(15,23,42,0.04);" class="animate-on-scroll product-detail-card sticky-detail-card">
                    <span class="section-label" style="background: rgba(6,182,212,0.08); color: var(--cyan); border-color: rgba(6,182,212,0.12); margin-bottom: 12px;"><?php esc_html_e( 'CUSTOM BUILD', 'datascience' ); ?></span>
                    <h3 style="font-size: 22px; font-weight: 800; color: var(--text-dark); margin-bottom: 8px;"><?php esc_html_e( 'Order an App Like This', 'datascience' ); ?></h3>
                    <p style="font-size: 13.5px; color: var(--text-gray); line-height: 1.6; margin-bottom: 24px;">
                        <?php esc_html_e( 'Love this application? We can build a fully customized version tailored precisely to your company\'s workflows, branding, and operations. Specify your requirements below and our development team will contact you within 24 hours with a custom blueprint and quote.', 'datascience' ); ?>
                    </p>

                    <form id="appOrderForm" style="display: flex; flex-direction: column; gap: 16px;">
                        <!-- Hidden nonce token and WP routing fields -->
                        <input type="hidden" name="action" value="datascience_contact" />
                        <input type="hidden" id="app_order_nonce" name="contact_nonce" value="<?php echo wp_create_nonce('datascience_contact_nonce'); ?>" />
                        
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;"><?php esc_html_e( 'Reference App Model', 'datascience' ); ?></label>
                            <input type="text" name="app_model" value="<?php the_title_attribute(); ?>" readonly style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); background: #f8fafc; font-size: 13.5px; font-weight: 600; color: var(--text-dark); outline: none;" />
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;"><?php esc_html_e( 'Your Name', 'datascience' ); ?> *</label>
                            <input type="text" name="name" required placeholder="Sara Kebede" style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none;" />
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;"><?php esc_html_e( 'Work Email', 'datascience' ); ?> *</label>
                            <input type="email" name="email" required placeholder="sara@company.com" style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none;" />
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;"><?php esc_html_e( 'Phone Number', 'datascience' ); ?></label>
                            <input type="tel" name="phone" placeholder="+251 911 ..." style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none;" />
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;"><?php esc_html_e( 'Custom Requirements / Scope', 'datascience' ); ?> *</label>
                            <textarea name="message" required placeholder="Describe any custom features, user roles, integrations, or specific modifications you would like to have..." rows="4" style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none; resize: vertical;"></textarea>
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;"><?php esc_html_e( 'Target Timeline', 'datascience' ); ?></label>
                            <select name="timeline" style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 600; color: var(--text-dark); background: var(--white); cursor: pointer; outline: none;">
                                <option value="1_month"><?php esc_html_e( 'Within 1 Month', 'datascience' ); ?></option>
                                <option value="3_months" selected><?php esc_html_e( '1 - 3 Months', 'datascience' ); ?></option>
                                <option value="flexible"><?php esc_html_e( 'Flexible Timeline', 'datascience' ); ?></option>
                            </select>
                        </div>
                        
                        <button type="submit" id="appOrderSubmitBtn" class="btn btn--primary" style="padding: 14px 20px; font-weight: 700; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; gap: 8px; background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%); border: none; color: #fff; cursor: pointer; box-shadow: 0 10px 20px rgba(6,182,212,0.2);">
                            <span>Submit</span>
                        </button>
                        <div id="appOrderFormMsg" style="display: none; padding: 12px; border-radius: var(--radius-lg); font-size: 13px; font-weight: 600; text-align: center; margin-top: 10px;"></div>
                    </form>
                </div>
            </div>

        </div>

        <!-- Related Items Section -->
        <?php
        $related = get_posts( [
            'post_type'      => 'ds_app',
            'posts_per_page' => 3,
            'post__not_in'   => [ get_the_ID() ],
            'orderby'        => 'rand'
        ] );
        if ( $related ) :
        ?>
            <div style="margin-top: 80px; border-top: 1px solid var(--border); padding-top: 50px;">
                <h3 style="font-size: 24px; font-weight: 800; color: var(--text-dark); margin-bottom: 30px;"><?php esc_html_e( 'Other Featured Platforms', 'datascience' ); ?></h3>
                <div class="apps-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px;">
                    <?php
                    foreach ( $related as $item ) :
                        get_template_part( 'template-parts/app-card', null, [
                            'post_id' => $item->ID,
                        ] );
                    endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php
endwhile;

get_footer();
?>

<?php
/**
 * Single Template for IT Equipment (ds_equipment)
 * @package DataScience
 */

get_header();

while ( have_posts() ) : the_post();
    $price             = get_post_meta( get_the_ID(), '_ds_price', true );
    $original_price    = get_post_meta( get_the_ID(), '_ds_original_price', true );
    $specs             = get_post_meta( get_the_ID(), '_ds_specs', true );
    $badge             = get_post_meta( get_the_ID(), '_ds_badge', true );
    $buy_url           = get_post_meta( get_the_ID(), '_ds_buy_url', true ) ?: datascience_page_url( 'contact' );
    $img_url           = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : ds_get_equipment_fallback_image( get_the_title() );
    $tech_features_raw = get_post_meta( get_the_ID(), '_ds_tech_features', true );
    $include_bag       = get_post_meta( get_the_ID(), '_ds_include_bag', true );
    
    // Parse specs for checklist
    $specs_clean = [];
    if ( ! empty( $tech_features_raw ) ) {
        $lines = explode( "\n", str_replace( "\r", "", $tech_features_raw ) );
        foreach ( $lines as $line ) {
            $line = trim( $line );
            if ( ! empty( $line ) ) {
                $specs_clean[] = $line;
            }
        }
    } else {
        // Just grab chunks that represent core features
        if ( strpos( strtolower($specs), 'ssd' ) !== false ) $specs_clean[] = 'High-Speed Solid State Drive (SSD)';
        if ( strpos( strtolower($specs), 'ram' ) !== false ) $specs_clean[] = 'Dual-Channel DDR4 RAM Multi-tasking';
        if ( strpos( strtolower($specs), 'gpu' ) !== false ) $specs_clean[] = 'Dedicated Graphics Processing Unit (GPU)';
        $specs_clean[] = 'Pre-configured & certified by DataScience IT experts';
        $specs_clean[] = 'Full 1-Year Commercial Warranty & replacement coverage';
    }

    // Add optional pc bag if checked or typed in specs string
    $bag_text = 'Complimentary Heavy-Duty Laptop Bag Included';
    $has_bag  = false;
    foreach ( $specs_clean as $s ) {
        if ( stripos( $s, 'laptop bag' ) !== false || stripos( $s, 'complimentary heavy-duty' ) !== false || stripos( $s, 'pc bag' ) !== false ) {
            $has_bag = true;
            break;
        }
    }
    if ( ! $has_bag && ( $include_bag === '1' || strpos( strtolower($specs), 'bag' ) !== false ) ) {
        array_unshift( $specs_clean, $bag_text );
    }
?>

<!-- Premium Product Details Hero -->
<section style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 100px 0 80px; position: relative; overflow: hidden; color: #fff;">
    <div style="position: absolute; inset: 0; background: radial-gradient(circle at 80% 20%, rgba(37,99,235,0.15) 0%, rgba(0,0,0,0) 70%); z-index: 1;"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;" class="bento-grid">
            
            <!-- Left: High-Res Image Gallery Container -->
            <div style="display: flex; flex-direction: column; gap: 16px;" class="animate-on-scroll">
                <div style="position: relative; border-radius: var(--radius-2xl); overflow: hidden; background: #e2e8f0; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                    <img id="mainProductImage" class="product-detail-image" src="<?php echo esc_url( $img_url ); ?>" alt="<?php the_title_attribute(); ?>" decoding="async" style="width: 100%; height: 380px; object-fit: cover; display: block; transition: opacity 0.3s ease;" />
                    <?php if ( $badge ) : ?>
                        <span style="position: absolute; top: 20px; left: 20px; background: var(--orange); color: #fff; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 5px 12px; border-radius: var(--radius-sm); letter-spacing: 0.5px; z-index: 10;"><?php echo esc_html( $badge ); ?></span>
                    <?php endif; ?>
                </div>
                
                <?php
                $attachments = get_attached_media( 'image', get_the_ID() );
                if ( count( $attachments ) > 1 ) :
                ?>
                    <div style="display: flex; gap: 10px; overflow-x: auto; padding-bottom: 8px;">
                        <?php foreach ( $attachments as $attachment ) : 
                            $thumb_url = wp_get_attachment_image_url( $attachment->ID, 'thumbnail' );
                            $full_url  = wp_get_attachment_image_url( $attachment->ID, 'large' );
                        ?>
                            <img src="<?php echo esc_url( $thumb_url ); ?>"
                                 data-full="<?php echo esc_url( $full_url ); ?>"
                                 alt="<?php echo esc_attr( sprintf( __( '%s gallery thumbnail', 'datascience' ), get_the_title() ) ); ?>"
                                 loading="lazy"
                                 decoding="async"
                                 onclick="document.getElementById('mainProductImage').style.opacity = '0.4'; setTimeout(() => { document.getElementById('mainProductImage').src = this.getAttribute('data-full'); document.getElementById('mainProductImage').style.opacity = '1'; }, 150);"
                                 style="width: 70px; height: 70px; object-fit: cover; border-radius: var(--radius-md); border: 2px solid rgba(255,255,255,0.1); cursor: pointer; transition: all 0.2s;" 
                                 onmouseover="this.style.borderColor='var(--primary)';" 
                                 onmouseout="this.style.borderColor='rgba(255,255,255,0.1)';" />
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Core Specs Meta Box -->
            <div class="animate-on-scroll">
                <span class="section-label" style="background: rgba(37,99,235,0.1); color: var(--primary); border-color: rgba(37,99,235,0.2); margin-bottom: 16px;"><?php esc_html_e( 'CERTIFIED HARDWARE', 'datascience' ); ?></span>
                <h1 style="font-size: 36px; font-weight: 800; color: #fff; margin: 0 0 16px; letter-spacing: -1px; line-height: 1.2;"><?php the_title(); ?></h1>
                
                <div style="margin-bottom: 24px;">
                    <?php ds_render_equipment_specs_badges( $specs, get_the_ID() ); ?>
                </div>
                
                <div style="display: flex; align-items: baseline; gap: 16px; margin-bottom: 30px;">
                    <span style="font-size: 32px; font-weight: 900; color: #fff; letter-spacing: -0.5px;"><?php echo esc_html( ds_format_price( $price ) ); ?></span>
                    <?php if ( $original_price ) : ?>
                        <span style="font-size: 18px; color: #64748b; text-decoration: line-through; font-weight: 500;"><?php echo esc_html( ds_format_price( $original_price ) ); ?></span>
                    <?php endif; ?>
                </div>

                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                    <a href="#quote-section" class="btn btn--primary btn--lg" style="padding: 14px 28px; font-size: 15px; font-weight: 700; border-radius: var(--radius-xl); display: inline-flex; align-items: center; gap: 10px;">
                        <?php echo ds_icon( 'cart' ); ?>
                        <?php esc_html_e( 'Request Immediate Quote', 'datascience' ); ?>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Specs & Quote Form Container -->
<div class="page-content" style="padding: var(--section-gap) 0; background: #f8fafc;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 50px; align-items: start;" class="bento-grid">
            
            <!-- Left: Description and Technical Checklist -->
            <div>
                <!-- Description -->
                <div class="product-detail-card" style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-2xl); padding: 40px; margin-bottom: 40px; box-shadow: 0 4px 6px rgba(15,23,42,0.015);">
                    <h2 style="font-size: 24px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px;"><?php esc_html_e( 'Product Overview', 'datascience' ); ?></h2>
                    <div style="font-size: 15.5px; color: var(--text-gray); line-height: 1.8; margin-bottom: 30px;">
                        <?php the_content(); ?>
                    </div>

                    <!-- Tech Specs list -->
                    <h3 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 16px;"><?php esc_html_e( 'Standard Technical Features', 'datascience' ); ?></h3>
                    <ul style="list-style: none; padding: 0; margin: 0; display: grid; gap: 14px;">
                        <?php 
                        $visible_specs = array_slice( $specs_clean, 0, 3 );
                        foreach ( $visible_specs as $s ) : 
                        ?>
                            <li style="display: flex; gap: 12px; align-items: flex-start; font-size: 14.5px; color: var(--text-dark); font-weight: 500;">
                                <span style="color: #10b981; margin-top: 2px;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <?php echo esc_html( $s ); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Right: Quote Request Widget Box -->
            <div id="quote-section">
                <div style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-2xl); padding: 40px; position: sticky; top: 110px; box-shadow: 0 20px 45px rgba(15,23,42,0.04);" class="animate-on-scroll product-detail-card sticky-detail-card">
                    <span class="section-label" style="background: rgba(6,182,212,0.08); color: var(--accent); border-color: rgba(6,182,212,0.12); margin-bottom: 12px;"><?php esc_html_e( 'DIRECT INQUIRY', 'datascience' ); ?></span>
                    <h3 style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 8px;"><?php esc_html_e( 'Request A Quote', 'datascience' ); ?></h3>
                    <p style="font-size: 13.5px; color: var(--text-gray); line-height: 1.6; margin-bottom: 24px;">
                        <?php esc_html_e( 'Fill out the form below. Our corporate sales team will contact you within 2 business hours with pricing details.', 'datascience' ); ?>
                    </p>

                    <form id="productQuoteForm" style="display: flex; flex-direction: column; gap: 16px;">
                        <!-- Hidden nonce token and WP routing fields -->
                        <input type="hidden" name="action" value="datascience_contact" />
                        <input type="hidden" id="equipment_quote_nonce" name="contact_nonce" value="<?php echo wp_create_nonce('datascience_contact_nonce'); ?>" />
                        
                        <div>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Product Name', 'datascience' ); ?></label>
                            <input type="text" name="product_model" value="<?php the_title_attribute(); ?>" readonly style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); background: #f8fafc; font-size: 13.5px; font-weight: 600; color: var(--text-gray); outline: none;" />
                        </div>
                        <div>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Full Name', 'datascience' ); ?> *</label>
                            <input type="text" name="name" required placeholder="Dawit Berhanu" style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none;" />
                        </div>
                        <div>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Email Address', 'datascience' ); ?> *</label>
                            <input type="email" name="email" required placeholder="dawit@company.com" style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none;" />
                        </div>
                        <div>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Message / Specifications', 'datascience' ); ?></label>
                            <textarea name="message" rows="3" placeholder="Please specify quantity required or custom requirements..." style="width: 100%; padding: 12px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none; resize: vertical;"></textarea>
                        </div>
                        <button type="submit" id="quoteSubmitBtn" class="btn btn--primary" style="padding: 12px 20px; font-weight: 700; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span><?php esc_html_e( 'Send Quote Request', 'datascience' ); ?></span>
                        </button>
                        <div id="quoteFormMsg" style="display: none; padding: 12px; border-radius: var(--radius-lg); font-size: 13px; font-weight: 600; text-align: center; margin-top: 10px;"></div>
                    </form>
                </div>
            </div>

        </div>

        <!-- Related Items Section -->
        <?php
        $related = get_posts( [
            'post_type'      => 'ds_equipment',
            'posts_per_page' => 3,
            'post__not_in'   => [ get_the_ID() ],
            'orderby'        => 'rand'
        ] );
        if ( $related ) :
        ?>
            <div style="margin-top: 80px; border-top: 1px solid var(--border); padding-top: 50px;">
                <h3 style="font-size: 24px; font-weight: 800; color: var(--text-dark); margin-bottom: 30px;"><?php esc_html_e( 'Related Hardware You Might Need', 'datascience' ); ?></h3>
                <div class="apps-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
                    <?php
                    foreach ( $related as $item ) :
                        get_template_part( 'template-parts/equipment-card', null, [
                            'post_id' => $item->ID,
                            'layout'  => 'slider',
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

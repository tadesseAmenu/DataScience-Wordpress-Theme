<?php
/**
 * Reusable App Card Component
 * Supports both CPT Post object and raw data array
 */
$post_id   = isset( $args['post_id'] ) ? $args['post_id'] : get_the_ID();
$card_data = isset( $args['card_data'] ) ? $args['card_data'] : null;
$extra_class = isset( $args['class'] ) ? ' ' . $args['class'] : '';
$extra_attrs = isset( $args['attrs'] ) ? $args['attrs'] : [];

if ( ! $card_data && $post_id ) {
    $downloads  = get_post_meta( $post_id, '_ds_downloads', true ) ?: '10K+';
    $rating     = get_post_meta( $post_id, '_ds_rating', true ) ?: '4.8';
    $badge      = get_post_meta( $post_id, '_ds_badge', true ) ?: 'Mobile App';
    $title      = get_the_title( $post_id );
    $buy_url    = get_permalink( $post_id );
    $icon_html  = ds_get_app_card_icon_html( $post_id );
} elseif ( $card_data ) {
    $downloads  = isset( $card_data['downloads'] ) ? $card_data['downloads'] : '10K+';
    $rating     = isset( $card_data['rating'] ) ? $card_data['rating'] : '4.8';
    $badge      = isset( $card_data['badge'] ) ? $card_data['badge'] : 'Mobile App';
    $title      = isset( $card_data['name'] ) ? $card_data['name'] : '';
    $buy_url    = isset( $card_data['play_url'] ) ? $card_data['play_url'] : '#';
    
    ob_start();
    datascience_render_app_placeholder_icon( $card_data['icon'], $card_data['color'] );
    $icon_html = ob_get_clean();
} else {
    return;
}

// Convert attributes array to string
$attrs_str = '';
foreach ( $extra_attrs as $key => $val ) {
    $attrs_str .= ' ' . esc_attr( $key ) . '="' . esc_attr( $val ) . '"';
}
?>
<article class="equipment-card app-card<?php echo esc_attr( $extra_class ); ?>" aria-label="<?php echo esc_attr( $title ); ?>"<?php echo $attrs_str; ?>>
    <div class="equipment-card__image" style="height: 180px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(6, 182, 212, 0.05) 100%); position: relative; border-bottom: 1px solid var(--border-light);">
        <div class="app-card-icon-wrapper" style="width: 96px; height: 96px; border-radius: 22px; overflow: hidden; background: var(--white); box-shadow: var(--shadow-md); display: flex; align-items: center; justify-content: center; padding: 14px; transition: var(--transition); border: 1px solid rgba(0,0,0,0.04); z-index: 2;">
            <?php echo $icon_html; ?>
        </div>
        <?php if ( $badge ) : ?>
            <span class="equipment-card__badge" style="top: 12px; left: 12px; z-index: 3; background: var(--primary);"><?php echo esc_html( $badge ); ?></span>
        <?php endif; ?>
    </div>
    <div class="equipment-card__body">
        <h3 class="equipment-card__name">
            <a href="<?php echo esc_url( $buy_url ); ?>" style="color: inherit; text-decoration: none;"><?php echo esc_html( $title ); ?></a>
        </h3>
        <?php 
        if ( ! $card_data && $post_id ) {
            ds_render_app_specs_badges( $post_id ); 
        } else {
            ds_render_app_specs_badges( 0, $card_data ); 
        }
        ?>
        <div class="equipment-card__price" style="margin-top:auto; padding-top:12px; display:flex; align-items:center; gap:8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary); flex-shrink: 0;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span style="font-size: 20px; font-weight: 800; color: var(--primary); letter-spacing: -0.5px;"><?php echo esc_html( $downloads ); ?></span>
            <span style="font-size: 13px; font-weight: 600; color: var(--text-gray); margin-left: 2px;">Installs</span>
        </div>
        <a href="<?php echo esc_url( $buy_url ); ?>" class="btn btn--add-cart" style="background:var(--primary); color:var(--white); border-color:var(--primary); margin-top:14px; display:inline-flex; align-items:center; justify-content:center; gap:8px; width:100%; transition: var(--transition);">
            <?php echo ds_icon( 'arrow-right' ); ?>
            <?php esc_html_e( 'View Detail', 'datascience' ); ?>
        </a>
    </div>
</article>

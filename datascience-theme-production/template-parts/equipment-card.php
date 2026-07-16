<?php
/**
 * Reusable Equipment Card Component
 * Supports both CPT Post object and raw data array
 */
$post_id   = isset( $args['post_id'] ) ? $args['post_id'] : get_the_ID();
$card_data = isset( $args['card_data'] ) ? $args['card_data'] : null;
$layout    = isset( $args['layout'] ) ? $args['layout'] : 'slider';
$extra_class = isset( $args['class'] ) ? ' ' . $args['class'] : '';
$extra_attrs = isset( $args['attrs'] ) ? $args['attrs'] : [];
$show_category_pill = isset( $args['show_category_pill'] ) ? $args['show_category_pill'] : false;
$category_name      = isset( $args['category_name'] ) ? $args['category_name'] : '';

if ( ! $card_data && $post_id ) {
    $price          = get_post_meta( $post_id, '_ds_price', true );
    $original_price = get_post_meta( $post_id, '_ds_original_price', true );
    $specs          = get_post_meta( $post_id, '_ds_specs', true );
    $badge          = get_post_meta( $post_id, '_ds_badge', true );
    $title          = get_the_title( $post_id );
    $buy_url        = get_permalink( $post_id );
    
    // Thumbnail handling
    if ( has_post_thumbnail( $post_id ) ) {
        $img_html = get_the_post_thumbnail( $post_id, 'equipment-thumb', ['class' => 'equipment-card__img', 'style' => 'width: 100%; height: 100%; object-fit: cover; display: block;'] );
    } else {
        $img_html = '<img src="' . esc_url( ds_get_equipment_fallback_image( $title ) ) . '" alt="' . esc_attr( $title ) . '" class="equipment-card__img" style="width: 100%; height: 100%; object-fit: cover; display: block;" />';
    }
} elseif ( $card_data ) {
    $price          = isset( $card_data['price'] ) ? $card_data['price'] : '';
    $original_price = isset( $card_data['original_price'] ) ? $card_data['original_price'] : '';
    $specs          = isset( $card_data['specs'] ) ? $card_data['specs'] : '';
    $badge          = isset( $card_data['badge'] ) ? $card_data['badge'] : '';
    $title          = isset( $card_data['name'] ) ? $card_data['name'] : '';
    $buy_url        = isset( $card_data['buy_url'] ) ? $card_data['buy_url'] : '#';
    $img_html       = '<img src="' . esc_url( ds_get_equipment_fallback_image( $title ) ) . '" alt="' . esc_attr( $title ) . '" class="equipment-card__img" style="width: 100%; height: 100%; object-fit: cover; display: block;" />';
} else {
    return;
}

// Convert attributes array to string
$attrs_str = '';
foreach ( $extra_attrs as $key => $val ) {
    $attrs_str .= ' ' . esc_attr( $key ) . '="' . esc_attr( $val ) . '"';
}
?>
<article class="equipment-card<?php echo esc_attr( $extra_class ); ?>"<?php echo $attrs_str; ?>>
    <div class="equipment-card__image">
        <?php echo $img_html; ?>
        <?php if ( $badge ) : ?>
            <span class="equipment-card__badge"><?php echo esc_html( $badge ); ?></span>
        <?php endif; ?>
        <?php if ( $show_category_pill && $category_name ) : ?>
            <span style="position: absolute; bottom: 12px; right: 12px; background: rgba(15,23,42,0.7); color: #fff; backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); font-size: 10.5px; font-weight: 600; padding: 3px 8px; border-radius: var(--radius-sm); letter-spacing: 0.2px;"><?php echo esc_html( $category_name ); ?></span>
        <?php endif; ?>
    </div>
    <div class="equipment-card__body">
        <h3 class="equipment-card__name">
            <a href="<?php echo esc_url( $buy_url ); ?>" style="color: inherit; text-decoration: none; transition: var(--transition);"><?php echo esc_html( $title ); ?></a>
        </h3>
        <?php ds_render_equipment_specs_badges( $specs, $post_id ); ?>
        
        <?php if ( $layout === 'archive' ) : ?>
            <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid var(--border); padding-top: 16px; margin-top: auto;">
                <div class="equipment-card__price" style="font-size: 19px; font-weight: 800; color: var(--primary); letter-spacing: -0.5px; display: flex; flex-direction: column; margin-top: 0; padding-top: 0;">
                    <?php echo esc_html( ds_format_price( $price ) ); ?>
                    <?php if ( $original_price ) : ?>
                        <span class="original-price" style="font-size: 13px; color: var(--text-gray); text-decoration: line-through; font-weight: 500; margin-top: 2px;"><?php echo esc_html( ds_format_price( $original_price ) ); ?></span>
                    <?php endif; ?>
                </div>
                <a href="<?php echo esc_url( $buy_url ); ?>" class="btn btn--primary" style="padding: 10px 18px; font-size: 13px; font-weight: 700; border-radius: var(--radius-lg); display: flex; align-items: center; gap: 8px;">
                    <?php esc_html_e( 'View Details', 'datascience' ); ?>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        <?php else : ?>
            <div class="equipment-card__price" style="margin-top:auto; padding-top:12px; display:flex; align-items:baseline; gap:8px;">
                <?php echo esc_html( ds_format_price( $price ) ); ?>
                <?php if ( $original_price ) : ?>
                    <span class="original-price" style="font-size:13px; text-decoration:line-through; color:var(--text-muted); opacity:0.6; font-weight:500;"><?php echo esc_html( ds_format_price( $original_price ) ); ?></span>
                <?php endif; ?>
            </div>
            <a href="<?php echo esc_url( $buy_url ); ?>" class="btn btn--add-cart" style="background:var(--primary); color:var(--white); border-color:var(--primary); margin-top:14px; display:inline-flex; align-items:center; justify-content:center; gap:8px; width:100%; transition: var(--transition);">
                <?php echo ds_icon( 'monitor' ); ?>
                <?php esc_html_e( 'View Detail', 'datascience' ); ?>
            </a>
        <?php endif; ?>
    </div>
</article>

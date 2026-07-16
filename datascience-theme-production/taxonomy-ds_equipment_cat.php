<?php
/**
 * Equipment category archive with a dedicated accessories experience.
 * @package DataScience
 */
get_header();

$term = get_queried_object();
$accessories = get_term_by('slug', 'accessories', 'ds_equipment_cat');
$is_accessories = $term instanceof WP_Term && (
    'accessories' === $term->slug ||
    ($accessories instanceof WP_Term && in_array($accessories->term_id, get_ancestors($term->term_id, 'ds_equipment_cat', 'taxonomy'), true))
);

$hero_label = $is_accessories ? ds_option('accessories_hero_label','ACCESSORIES & PERIPHERALS') : __('EQUIPMENT CATEGORY','datascience');
$hero_title = $is_accessories && 'accessories' === $term->slug ? ds_option('accessories_hero_title','Complete Your Technology Setup') : single_term_title('', false);
$term_description = term_description($term);
$hero_desc = $is_accessories ? ds_option('accessories_hero_desc','Reliable printers, mice, keyboards, monitors, storage, networking equipment, cables, and adapters—selected for compatibility and dependable everyday performance.') : wp_strip_all_tags($term_description);
$children_parent = $accessories instanceof WP_Term ? $accessories->term_id : $term->term_id;
$children = get_terms(['taxonomy'=>'ds_equipment_cat','parent'=>$children_parent,'hide_empty'=>false]);
?>

<section class="accessories-hero">
    <div class="container accessories-hero__inner">
        <span class="section-label"><?php echo esc_html($hero_label); ?></span>
        <h1><?php echo esc_html($hero_title); ?></h1>
        <?php if ($hero_desc): ?><p><?php echo esc_html($hero_desc); ?></p><?php endif; ?>
        <div class="accessories-hero__actions">
            <a class="btn btn--primary" href="#accessories-products"><?php esc_html_e('Browse Products','datascience'); ?></a>
            <a class="btn btn--outline" href="<?php echo esc_url(datascience_page_url('contact')); ?>"><?php esc_html_e('Get Compatibility Help','datascience'); ?></a>
        </div>
    </div>
</section>

<?php if ($is_accessories): ?>
<section class="accessories-intro">
    <div class="container accessories-intro__grid animate-on-scroll">
        <div>
            <span class="section-label"><?php echo esc_html(ds_option('accessories_intro_label','SHOP WITH CONFIDENCE')); ?></span>
            <h2 class="section-title"><?php echo esc_html(ds_option('accessories_intro_title','The Right Accessories, Without the Guesswork')); ?></h2>
            <p class="accessories-intro__copy"><?php echo esc_html(ds_option('accessories_intro_desc','Browse practical accessories for offices, schools, businesses, and home users. Our team can help confirm compatibility before you order.')); ?></p>
        </div>
        <div class="accessories-benefits">
            <?php for ($i=1;$i<=3;$i++):
                $titles=[1=>'Compatibility Checked',2=>'Trusted Selection',3=>'Business Support'];
                $descs=[1=>'We help match accessories to your existing devices and operating environment.',2=>'Products are selected for usability, value, and dependable performance.',3=>'Get sourcing help for quantities, mixed requirements, delivery, and setup.']; ?>
                <article>
                    <span><?php echo ds_icon($i===1?'shield':($i===2?'award':'headset')); ?></span>
                    <div><h3><?php echo esc_html(ds_option("accessories_benefit_{$i}_title",$titles[$i])); ?></h3><p><?php echo esc_html(ds_option("accessories_benefit_{$i}_desc",$descs[$i])); ?></p></div>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="accessories-catalog" id="accessories-products">
    <div class="container">
        <div class="accessories-catalog__heading">
            <div>
                <span class="section-label"><?php echo esc_html($is_accessories ? __('AVAILABLE NOW','datascience') : __('PRODUCTS','datascience')); ?></span>
                <h2 class="section-title"><?php echo esc_html($is_accessories ? ds_option('accessories_products_title','Browse Accessories') : single_term_title('',false)); ?></h2>
            </div>
            <?php if (!is_wp_error($children) && $children): ?>
                <nav class="accessories-category-pills" aria-label="<?php esc_attr_e('Accessory categories','datascience'); ?>">
                    <?php if ($accessories instanceof WP_Term): ?><a class="<?php echo $term->term_id===$accessories->term_id?'active':''; ?>" href="<?php echo esc_url(get_term_link($accessories)); ?>"><?php esc_html_e('All','datascience'); ?></a><?php endif; ?>
                    <?php foreach ($children as $child): ?><a class="<?php echo $term->term_id===$child->term_id?'active':''; ?>" href="<?php echo esc_url(get_term_link($child)); ?>"><?php echo esc_html($child->name); ?></a><?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>

        <?php if (have_posts()): ?>
            <div class="accessories-product-grid stagger-children">
                <?php while(have_posts()): the_post(); get_template_part('template-parts/equipment-card',null,['post_id'=>get_the_ID(),'layout'=>'slider']); endwhile; ?>
            </div>
            <div class="pagination accessories-pagination"><?php echo paginate_links(['prev_text'=>'&larr; '.__('Previous','datascience'),'next_text'=>__('Next','datascience').' &rarr;']); ?></div>
        <?php else: ?>
            <div class="accessories-empty">
                <div><?php echo ds_icon('monitor'); ?></div>
                <h3><?php esc_html_e('More products are coming','datascience'); ?></h3>
                <p><?php echo esc_html(ds_option('accessories_empty_text','Accessories are being added now. Contact us and we will help source exactly what you need.')); ?></p>
                <a class="btn btn--primary" href="<?php echo esc_url(datascience_page_url('contact')); ?>"><?php esc_html_e('Request an Accessory','datascience'); ?></a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if ($is_accessories): ?>
<section class="accessories-cta">
    <div class="container accessories-cta__inner">
        <div><h2><?php echo esc_html(ds_option('accessories_cta_title','Need Help Finding a Specific Accessory?')); ?></h2><p><?php echo esc_html(ds_option('accessories_cta_desc','Tell us your device model, quantity, and requirements. We will confirm compatibility and availability.')); ?></p></div>
        <a class="btn btn--primary btn--lg" href="<?php echo esc_url(datascience_page_url('contact')); ?>"><?php echo esc_html(ds_option('accessories_cta_button','Ask Our Team')); ?> <?php echo ds_icon('arrow-right'); ?></a>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>

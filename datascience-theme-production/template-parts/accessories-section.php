<?php
/** Homepage accessories slider using the shared equipment catalog. */
$accessories_term = get_term_by('slug','accessories','ds_equipment_cat');
$accessories_url = datascience_navigation_links()['Accessories'];
$query = ['post_type'=>'ds_equipment','posts_per_page'=>8,'orderby'=>'menu_order','order'=>'ASC','post_status'=>'publish','meta_query'=>[['key'=>'_ds_featured','value'=>'1','compare'=>'=']]];
if ($accessories_term instanceof WP_Term) $query['tax_query']=[['taxonomy'=>'ds_equipment_cat','field'=>'term_id','terms'=>[(int)$accessories_term->term_id],'include_children'=>true]];
$items=get_posts($query);
if (!$items) { unset($query['meta_query']); $items=get_posts($query); }
?>
<section class="equipment-section accessories-home-section" id="accessories" aria-label="Featured Accessories">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div><span class="section-label"><?php echo esc_html(ds_option('home_accessories_label','FEATURED ACCESSORIES')); ?></span><h2 class="section-title"><?php echo esc_html(ds_option('home_accessories_title','Complete Your Setup with the Right Accessories')); ?></h2></div>
            <a href="<?php echo esc_url($accessories_url); ?>" class="view-all-link"><?php echo esc_html(ds_option('home_accessories_link','View All Accessories')); ?> <?php echo ds_icon('arrow-right'); ?></a>
        </div>
        <?php if ($items): ?>
        <div class="equipment-slider-wrap animate-on-scroll" data-product-slider>
            <button type="button" class="slider-nav slider-nav--prev" data-slider-prev aria-label="Previous accessory"><?php echo ds_icon('chevron-left'); ?></button>
            <button type="button" class="slider-nav slider-nav--next" data-slider-next aria-label="Next accessory"><?php echo ds_icon('chevron-right'); ?></button>
            <div class="equipment-slider"><div class="equipment-track" data-slider-track><?php foreach($items as $item) get_template_part('template-parts/equipment-card',null,['post_id'=>$item->ID,'layout'=>'slider']); ?></div></div>
            <div class="slider-dots" data-slider-dots></div>
        </div>
        <?php else: ?>
        <div class="accessories-home-empty animate-on-scroll"><p><?php echo esc_html(ds_option('accessories_empty_text','Accessories are being added now. Contact us and we will help source exactly what you need.')); ?></p><a class="btn btn--primary" href="<?php echo esc_url(datascience_page_url('contact')); ?>"><?php esc_html_e('Request an Accessory','datascience'); ?></a></div>
        <?php endif; ?>
    </div>
</section>

<?php
/**
 * Archive Template for IT Equipment CPT (ds_equipment)
 * @package DataScience
 */

get_header();
?>

<!-- Hero Header -->
<section class="page-hero" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 80px 0 60px; position: relative; overflow: hidden; text-align: center;">
    <div style="position: absolute; inset: 0; background: radial-gradient(circle at 70% 30%, rgba(37,99,235,0.15) 0%, rgba(0,0,0,0) 70%); z-index: 1;"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <span class="section-label" style="background: rgba(37, 99, 235, 0.1); color: var(--primary); border-color: rgba(37,99,235,0.2); margin-bottom: 16px;"><?php esc_html_e( 'ENTERPRISE HARDWARE', 'datascience' ); ?></span>
        <h1 class="page-hero__title" style="font-size: 40px; font-weight: 800; color: #fff; margin: 0 0 12px; letter-spacing: -1px;"><?php esc_html_e( 'Our IT Equipment Catalog', 'datascience' ); ?></h1>
        <p class="archive-description" style="color: #94a3b8; font-size: 16px; max-width: 600px; margin: 0 auto; line-height: 1.6;">
            <?php esc_html_e( 'Top-tier laptops, accessories, and networking systems configured for peak commercial productivity, educational institutions, and developers.', 'datascience' ); ?>
        </p>
    </div>
</section>

<!-- Filter & Search Controls Bar -->
<section class="catalog-filters" style="background: var(--white); border-bottom: 1px solid var(--border); padding: 24px 0; position: sticky; top: 70px; z-index: 30; box-shadow: 0 4px 12px rgba(15,23,42,0.02);">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px;">
            
            <!-- Category Pills -->
            <div class="filter-pills" style="display: flex; gap: 10px; flex-wrap: wrap;" id="eqCategoryPills">
                <button type="button" class="pill-btn active" data-filter="all" aria-pressed="true" style="padding: 10px 20px; border-radius: var(--radius-full); font-size: 13.5px; font-weight: 600; cursor: pointer; border: 1px solid var(--border); background: var(--white); color: var(--text-dark); transition: var(--transition);">
                    <?php esc_html_e( 'All Equipment', 'datascience' ); ?>
                </button>
                <?php
                $terms = get_terms( [ 'taxonomy' => 'ds_equipment_cat', 'hide_empty' => false ] );
                if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) :
                    foreach ( $terms as $term ) :
                ?>
                    <button type="button" class="pill-btn" data-filter="<?php echo esc_attr( $term->slug ); ?>" aria-pressed="false" style="padding: 10px 20px; border-radius: var(--radius-full); font-size: 13.5px; font-weight: 600; cursor: pointer; border: 1px solid var(--border); background: var(--white); color: var(--text-gray); transition: var(--transition);">
                        <?php echo esc_html( $term->name ); ?>
                    </button>
                <?php
                    endforeach;
                endif;
                ?>
            </div>

            <!-- Search & Sort Wrapper -->
            <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; flex-grow: 1; justify-content: flex-end;">
                <!-- Search Input -->
                <div style="position: relative; max-width: 280px; width: 100%;">
                    <input type="search" id="eqSearchInput" aria-label="<?php esc_attr_e( 'Search equipment', 'datascience' ); ?>" placeholder="<?php esc_attr_e( 'Search equipment...', 'datascience' ); ?>" style="width: 100%; padding: 10px 16px 10px 38px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 500; outline: none; transition: var(--transition);" />
                    <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-gray); opacity: 0.7;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    </span>
                </div>
                
                <!-- Sort Dropdown -->
                <div style="position: relative;">
                    <select id="eqSortSelect" aria-label="<?php esc_attr_e( 'Sort equipment', 'datascience' ); ?>" style="padding: 10px 32px 10px 16px; border-radius: var(--radius-lg); border: 1px solid var(--border); font-size: 13.5px; font-weight: 600; color: var(--text-dark); background: var(--white); cursor: pointer; outline: none; appearance: none; -webkit-appearance: none;">
                        <option value="default"><?php esc_html_e( 'Default Order', 'datascience' ); ?></option>
                        <option value="price-asc"><?php esc_html_e( 'Price: Low to High', 'datascience' ); ?></option>
                        <option value="price-desc"><?php esc_html_e( 'Price: High to Low', 'datascience' ); ?></option>
                        <option value="title-asc"><?php esc_html_e( 'Name: A-Z', 'datascience' ); ?></option>
                    </select>
                    <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--text-dark);">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M6 9l6 6 6-6"/></svg>
                    </span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Grid & Main List -->
<div class="page-content" style="padding: var(--section-gap) 0; background: #f8fafc;">
    <div class="container">
        
        <?php if ( have_posts() ) : ?>
            
            <div class="eq-catalog-grid" id="eqCatalogGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(285px, 1fr)); gap: 30px; transition: opacity 0.3s ease;">
                
                <?php 
                while ( have_posts() ) : the_post();
                    $price          = get_post_meta( get_the_ID(), '_ds_price', true );
                    $original_price = get_post_meta( get_the_ID(), '_ds_original_price', true );
                    $specs          = get_post_meta( get_the_ID(), '_ds_specs', true );
                    $badge          = get_post_meta( get_the_ID(), '_ds_badge', true );
                    $buy_url        = get_post_meta( get_the_ID(), '_ds_buy_url', true ) ?: get_permalink();
                    
                    // Fetch categories
                    $categories = wp_get_post_terms( get_the_ID(), 'ds_equipment_cat' );
                    $cat_slugs = [];
                    $cat_names = [];
                    foreach ( $categories as $c ) {
                        $cat_slugs[] = $c->slug;
                        $cat_names[] = $c->name;
                    }
                    $cat_slug_str = implode( ' ', $cat_slugs );
                    $cat_name_str = implode( ', ', $cat_names );
                    
                    get_template_part( 'template-parts/equipment-card', null, [
                        'post_id'            => get_the_ID(),
                        'layout'             => 'archive',
                        'class'              => 'mix-item',
                        'attrs'              => [
                            'data-cats'  => $cat_slug_str,
                            'data-price' => ($price ?: 0),
                            'data-title' => strtolower( get_the_title() ),
                            'style'      => 'border: 1px solid var(--border); border-radius: var(--radius-xl); overflow: hidden; background: var(--white); transition: var(--transition); display: flex; flex-direction: column; height: 100%; box-shadow: 0 4px 6px rgba(15,23,42,0.015);',
                            'onmouseover'=> "this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-card-hover)';",
                            'onmouseout' => "this.style.transform=''; this.style.boxShadow='0 4px 6px rgba(15,23,42,0.015)';",
                        ],
                        'show_category_pill' => ! empty( $cat_names ),
                        'category_name'      => $cat_name_str,
                    ] );
                endwhile; ?>

            </div>

            <!-- Empty Search Results state -->
            <div id="eqNoResults" style="display: none; text-align: center; padding: 80px 0;" class="animate-on-scroll">
                <div style="width: 72px; height: 72px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--text-gray);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                </div>
                <h3 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;"><?php esc_html_e( 'No matching hardware found', 'datascience' ); ?></h3>
                <p style="color: var(--text-gray); font-size: 14.5px; max-width: 400px; margin: 0 auto; line-height: 1.6;"><?php esc_html_e( 'We couldn\'t find any equipment matching your criteria. Try adjusting your keyword search or category filter.', 'datascience' ); ?></p>
            </div>

            <!-- Pagination -->
            <div class="pagination" style="display: flex; justify-content: center; gap: 8px; margin-top: 50px;">
                <?php
                echo paginate_links( [
                    'prev_text' => '&larr; Previous',
                    'next_text' => 'Next &rarr;',
                ] );
                ?>
            </div>

        <?php else : ?>
            
            <!-- Deep fallback if absolutely no posts are registered -->
            <div style="text-align: center; padding: 100px 0; background: var(--white); border-radius: var(--radius-xl); border: 1px solid var(--border);" class="animate-on-scroll">
                <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(37,99,235,0.06); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--primary);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
                </div>
                <h3 style="font-size: 20px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;"><?php esc_html_e( 'Equipment catalog is updating', 'datascience' ); ?></h3>
                <p style="color: var(--text-gray); font-size: 15px; max-width: 440px; margin: 0 auto 24px; line-height: 1.6;"><?php esc_html_e( 'We are currently configuring our stock database. Please reload the page or click below to trigger self-installation.', 'datascience' ); ?></p>
                <a href="<?php echo esc_url( home_url('/') ); ?>" class="btn btn--primary"><?php esc_html_e( 'Return to Homepage', 'datascience' ); ?></a>
            </div>

        <?php endif; ?>

    </div>
</div>

<!-- Premium Client-Side Filtering & Search Engine -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('eqSearchInput');
    const sortSelect = document.getElementById('eqSortSelect');
    const pillBtns = document.querySelectorAll('#eqCategoryPills .pill-btn');
    const grid = document.getElementById('eqCatalogGrid');
    const noResults = document.getElementById('eqNoResults');
    
    if (!grid) return;
    
    const cards = Array.from(grid.getElementsByClassName('equipment-card'));
    let activeFilter = 'all';
    let searchQuery = '';

    const filterAndSort = () => {
        let visibleCount = 0;
        
        // Filter items
        cards.forEach(card => {
            const cardCats = card.getAttribute('data-cats').split(' ');
            const cardTitle = card.getAttribute('data-title');
            const cardSpecs = card.textContent.toLowerCase();
            
            const matchCat = (activeFilter === 'all' || cardCats.includes(activeFilter));
            const matchSearch = (cardTitle.includes(searchQuery) || cardSpecs.includes(searchQuery));
            
            if (matchCat && matchSearch) {
                if (card.style.display === 'none' || !card.style.display) {
                    card.style.display = 'flex';
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(8px)';
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        });
                    });
                }
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show/hide no results banner
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        grid.style.display = visibleCount === 0 ? 'none' : 'grid';

        // Sort items
        const val = sortSelect.value;
        if (val !== 'default') {
            const sorted = cards.filter(c => c.style.display !== 'none').sort((a, b) => {
                if (val === 'price-asc') {
                    return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
                } else if (val === 'price-desc') {
                    return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
                } else if (val === 'title-asc') {
                    return a.getAttribute('data-title').localeCompare(b.getAttribute('data-title'));
                }
                return 0;
            });
            // Re-append sorted cards in DOM
            sorted.forEach(card => grid.appendChild(card));
        }
    };

    // Category Buttons
    pillBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            pillBtns.forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-pressed', 'false');
                b.style.background = 'var(--white)';
                b.style.color = 'var(--text-gray)';
                b.style.borderColor = 'var(--border)';
            });
            btn.classList.add('active');
            btn.setAttribute('aria-pressed', 'true');
            btn.style.background = 'var(--primary)';
            btn.style.color = '#fff';
            btn.style.borderColor = 'var(--primary)';
            activeFilter = btn.getAttribute('data-filter');
            filterAndSort();
        });
        
        // Initial setup for active pill
        if (btn.classList.contains('active')) {
            btn.style.background = 'var(--primary)';
            btn.style.color = '#fff';
            btn.style.borderColor = 'var(--primary)';
        }
    });

    // Search input typing
    searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value.toLowerCase().trim();
        filterAndSort();
    });

    // Sort dropdown change
    sortSelect.addEventListener('change', filterAndSort);
});
</script>

<?php get_footer(); ?>

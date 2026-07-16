<?php
/**
 * Custom Post Types & Taxonomies for DataScience Theme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================
// EQUIPMENT POST TYPE & TAXONOMY
// ============================================
function datascience_register_equipment_cpt() {
    $labels = [
        'name'                  => _x( 'Equipment', 'Post Type General Name', 'datascience' ),
        'singular_name'         => _x( 'Equipment', 'Post Type Singular Name', 'datascience' ),
        'menu_name'             => __( 'Equipment', 'datascience' ),
        'name_admin_bar'        => __( 'Equipment', 'datascience' ),
        'archives'              => __( 'Equipment Archives', 'datascience' ),
        'all_items'             => __( 'All Equipment', 'datascience' ),
        'add_new_item'          => __( 'Add New Equipment', 'datascience' ),
        'add_new'               => __( 'Add New', 'datascience' ),
        'new_item'              => __( 'New Equipment', 'datascience' ),
        'edit_item'             => __( 'Edit Equipment', 'datascience' ),
        'update_item'           => __( 'Update Equipment', 'datascience' ),
        'view_item'             => __( 'View Equipment', 'datascience' ),
        'search_items'          => __( 'Search Equipment', 'datascience' ),
        'not_found'             => __( 'Not Found', 'datascience' ),
        'not_found_in_trash'    => __( 'Not Found In Trash', 'datascience' ),
    ];

    $args = [
        'label'               => __( 'Equipment', 'datascience' ),
        'description'         => __( 'IT Equipment & Laptops', 'datascience' ),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes'],
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-laptop',
        'show_in_admin_bar'   => true,
        'show_in_nav_menus'   => true,
        'can_export'          => true,
        'has_archive'         => true,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
        'rewrite'             => ['slug' => 'equipment'],
    ];

    register_post_type( 'ds_equipment', $args );

    // Register Equipment Category Taxonomy
    register_taxonomy( 'ds_equipment_cat', ['ds_equipment'], [
        'hierarchical'      => true,
        'labels'            => [
            'name'              => _x( 'Equipment Categories', 'taxonomy general name', 'datascience' ),
            'singular_name'     => _x( 'Equipment Category', 'taxonomy singular name', 'datascience' ),
            'search_items'      => __( 'Search Categories', 'datascience' ),
            'all_items'         => __( 'All Categories', 'datascience' ),
            'edit_item'         => __( 'Edit Category', 'datascience' ),
            'update_item'       => __( 'Update Category', 'datascience' ),
            'add_new_item'      => __( 'Add New Category', 'datascience' ),
            'new_item_name'     => __( 'New Category Name', 'datascience' ),
            'menu_name'         => __( 'Categories', 'datascience' ),
        ],
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'equipment-category'],
    ] );
}
add_action( 'init', 'datascience_register_equipment_cpt' );

/**
 * Ensure the reusable hardware taxonomy always includes an accessories branch.
 * Accessories remain equipment records, so they use the same editor, pricing,
 * images, specifications, archive filtering, and future maintenance workflow.
 */
function datascience_ensure_accessory_categories() {
    if ( ! taxonomy_exists( 'ds_equipment_cat' ) ) {
        return;
    }

    $parent = term_exists( 'accessories', 'ds_equipment_cat' );
    if ( ! $parent ) {
        $parent = wp_insert_term( __( 'Accessories', 'datascience' ), 'ds_equipment_cat', [
            'slug'        => 'accessories',
            'description' => __( 'Printers, input devices, displays, storage, networking, cables, and related technology accessories.', 'datascience' ),
        ] );
    }
    if ( is_wp_error( $parent ) ) {
        return;
    }

    $parent_id = is_array( $parent ) ? (int) $parent['term_id'] : (int) $parent;
    $children = [
        'printers'           => __( 'Printers', 'datascience' ),
        'mice'               => __( 'Mice', 'datascience' ),
        'keyboards'          => __( 'Keyboards', 'datascience' ),
        'monitors'           => __( 'Monitors', 'datascience' ),
        'storage'            => __( 'Storage', 'datascience' ),
        'networking'         => __( 'Networking', 'datascience' ),
        'cables-and-adapters'=> __( 'Cables & Adapters', 'datascience' ),
    ];
    foreach ( $children as $slug => $name ) {
        if ( ! term_exists( $slug, 'ds_equipment_cat' ) ) {
            wp_insert_term( $name, 'ds_equipment_cat', [ 'slug' => $slug, 'parent' => $parent_id ] );
        }
    }
}
add_action( 'admin_init', 'datascience_ensure_accessory_categories' );

// ============================================
// APP POST TYPE & TAXONOMY
// ============================================
function datascience_register_app_cpt() {
    $labels = [
        'name'               => _x( 'Apps', 'Post Type General Name', 'datascience' ),
        'singular_name'      => _x( 'App', 'Post Type Singular Name', 'datascience' ),
        'menu_name'          => __( 'Apps', 'datascience' ),
        'all_items'          => __( 'All Apps', 'datascience' ),
        'add_new_item'       => __( 'Add New App', 'datascience' ),
        'add_new'            => __( 'Add New', 'datascience' ),
        'edit_item'          => __( 'Edit App', 'datascience' ),
        'update_item'        => __( 'Update App', 'datascience' ),
        'view_item'          => __( 'View App', 'datascience' ),
        'search_items'       => __( 'Search Apps', 'datascience' ),
        'not_found'          => __( 'Not Found', 'datascience' ),
    ];

    $args = [
        'label'               => __( 'Apps', 'datascience' ),
        'description'         => __( 'Software Applications', 'datascience' ),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes'],
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 6,
        'menu_icon'           => 'dashicons-smartphone',
        'show_in_admin_bar'   => true,
        'can_export'          => true,
        'has_archive'         => true,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
        'rewrite'             => ['slug' => 'apps'],
    ];

    register_post_type( 'ds_app', $args );

    // Register App Category Taxonomy
    register_taxonomy( 'ds_app_cat', ['ds_app'], [
        'hierarchical'      => true,
        'labels'            => [
            'name'              => _x( 'App Categories', 'taxonomy general name', 'datascience' ),
            'singular_name'     => _x( 'App Category', 'taxonomy singular name', 'datascience' ),
            'search_items'      => __( 'Search Categories', 'datascience' ),
            'all_items'         => __( 'All Categories', 'datascience' ),
            'edit_item'         => __( 'Edit Category', 'datascience' ),
            'update_item'       => __( 'Update Category', 'datascience' ),
            'add_new_item'      => __( 'Add New Category', 'datascience' ),
            'new_item_name'     => __( 'New Category Name', 'datascience' ),
            'menu_name'         => __( 'Categories', 'datascience' ),
        ],
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'app-category'],
    ] );
}
add_action( 'init', 'datascience_register_app_cpt' );

// ============================================
// EQUIPMENT META BOXES
// ============================================
function datascience_equipment_meta_boxes() {
    add_meta_box(
        'ds_equipment_details',
        __( 'Equipment Details', 'datascience' ),
        'datascience_equipment_meta_callback',
        'ds_equipment',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'datascience_equipment_meta_boxes' );

function datascience_equipment_meta_callback( $post ) {
    wp_nonce_field( 'ds_equipment_meta_nonce', 'ds_equipment_meta_nonce_field' );

    $price          = get_post_meta( $post->ID, '_ds_price', true );
    $original_price = get_post_meta( $post->ID, '_ds_original_price', true );
    $specs          = get_post_meta( $post->ID, '_ds_specs', true );
    $badge          = get_post_meta( $post->ID, '_ds_badge', true );
    $buy_url        = get_post_meta( $post->ID, '_ds_buy_url', true );
    $featured       = get_post_meta( $post->ID, '_ds_featured', true );
    $tech_features  = get_post_meta( $post->ID, '_ds_tech_features', true );
    $include_bag    = get_post_meta( $post->ID, '_ds_include_bag', true );
    ?>
    <style>
        .ds-meta-row { margin-bottom: 16px; }
        .ds-meta-row label { display: block; font-weight: 600; margin-bottom: 4px; }
        .ds-meta-row input[type="text"],
        .ds-meta-row input[type="url"],
        .ds-meta-row input[type="number"],
        .ds-meta-row textarea { width: 100%; padding: 8px 10px; border: 1px solid #ddd; border-radius: 4px; }
        .ds-meta-row textarea { height: 80px; resize: vertical; }
        .ds-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    </style>
    <div class="ds-meta-grid">
        <div class="ds-meta-row">
            <label><?php _e( 'Price (ብር)', 'datascience' ); ?></label>
            <input type="number" name="ds_price" value="<?php echo esc_attr( $price ); ?>" placeholder="66500" />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Original Price (optional)', 'datascience' ); ?></label>
            <input type="number" name="ds_original_price" value="<?php echo esc_attr( $original_price ); ?>" placeholder="75000" />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Badge Text', 'datascience' ); ?></label>
            <input type="text" name="ds_badge" value="<?php echo esc_attr( $badge ); ?>" placeholder="New, Sale, Featured..." />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Buy URL', 'datascience' ); ?></label>
            <input type="url" name="ds_buy_url" value="<?php echo esc_attr( $buy_url ); ?>" placeholder="https://..." />
        </div>
    </div>
    <div class="ds-meta-row">
        <label><?php _e( 'Specifications (inline tags)', 'datascience' ); ?></label>
        <textarea name="ds_specs" placeholder="Core i5 11th Gen 512GB SSD 8GB RAM 4GB GPU + Bag"><?php echo esc_textarea( $specs ); ?></textarea>
    </div>
    <div class="ds-meta-row">
        <label><?php _e( 'Standard Technical Features (one per line - leave blank for auto-generation)', 'datascience' ); ?></label>
        <textarea name="ds_tech_features" style="height: 100px;" placeholder="Complimentary Heavy-Duty Laptop Bag Included&#10;High-Speed Solid State Drive (SSD)&#10;Dual-Channel DDR4 RAM Multi-tasking&#10;Dedicated Graphics Processing Unit (GPU)&#10;Pre-configured & certified by DataScience IT experts"><?php echo esc_textarea( $tech_features ); ?></textarea>
    </div>
    <div class="ds-meta-row" style="display: flex; gap: 20px; align-items: center;">
        <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; margin: 0; cursor: pointer;">
            <input type="checkbox" name="ds_featured" value="1" <?php checked( $featured, '1' ); ?> />
            <?php _e( 'Featured Equipment (show on homepage)', 'datascience' ); ?>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; margin: 0; cursor: pointer;">
            <input type="checkbox" name="ds_include_bag" value="1" <?php checked( $include_bag, '1' ); ?> />
            <?php _e( 'Include Complimentary Laptop Bag', 'datascience' ); ?>
        </label>
    </div>
    <?php
}

function datascience_save_equipment_meta( $post_id ) {
    if ( ! isset( $_POST['ds_equipment_meta_nonce_field'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['ds_equipment_meta_nonce_field'], 'ds_equipment_meta_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [
        'ds_price'          => '_ds_price',
        'ds_original_price' => '_ds_original_price',
        'ds_specs'          => '_ds_specs',
        'ds_badge'          => '_ds_badge',
        'ds_buy_url'        => '_ds_buy_url',
        'ds_tech_features'  => '_ds_tech_features',
    ];

    foreach ( $fields as $field => $meta_key ) {
        if ( isset( $_POST[ $field ] ) ) {
            $value = $meta_key === '_ds_buy_url'
                ? esc_url_raw( $_POST[ $field ] )
                : sanitize_textarea_field( $_POST[ $field ] );
            update_post_meta( $post_id, $meta_key, $value );
        }
    }

    // Featured & Bag checkboxes
    update_post_meta( $post_id, '_ds_featured', isset( $_POST['ds_featured'] ) ? '1' : '0' );
    update_post_meta( $post_id, '_ds_include_bag', isset( $_POST['ds_include_bag'] ) ? '1' : '0' );
}
add_action( 'save_post_ds_equipment', 'datascience_save_equipment_meta' );

// ============================================
// APP META BOXES
// ============================================
function datascience_app_meta_boxes() {
    add_meta_box(
        'ds_app_details',
        __( 'App Details', 'datascience' ),
        'datascience_app_meta_callback',
        'ds_app',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'datascience_app_meta_boxes' );

function datascience_app_meta_callback( $post ) {
    wp_nonce_field( 'ds_app_meta_nonce', 'ds_app_meta_nonce_field' );

    $play_url   = get_post_meta( $post->ID, '_ds_play_url', true );
    $app_store  = get_post_meta( $post->ID, '_ds_app_store_url', true );
    $web_url    = get_post_meta( $post->ID, '_ds_web_url', true );
    $downloads  = get_post_meta( $post->ID, '_ds_downloads', true ) ?: '10,000+';
    $rating     = get_post_meta( $post->ID, '_ds_rating', true ) ?: '4.5';
    $badge      = get_post_meta( $post->ID, '_ds_badge', true ) ?: '';
    $color      = get_post_meta( $post->ID, '_ds_color', true ) ?: '#06b6d4';
    $icon_type  = get_post_meta( $post->ID, '_ds_icon_type', true ) ?: 'books';
    $featured   = get_post_meta( $post->ID, '_ds_featured', true );

    $icons = [
        'books'     => 'Books/Education',
        'database'  => 'Database/Backend',
        'chart'     => 'Chart/Analytics',
        'shield'    => 'Shield/Security',
        'code'      => 'Code/Terminal',
        'award'     => 'Award/Certification',
        'users'     => 'Users/Social',
        'box'       => 'Box/Package',
        'cpu'       => 'CPU/Hardware',
        'activity'  => 'Activity/Pulse'
    ];
    ?>
    <style>
        .ds-meta-row { margin-bottom: 16px; }
        .ds-meta-row label { display: block; font-weight: 600; margin-bottom: 4px; }
        .ds-meta-row input[type="text"],
        .ds-meta-row input[type="url"],
        .ds-meta-row select { width: 100%; padding: 8px 10px; border: 1px solid #ddd; border-radius: 4px; }
        .ds-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    </style>
    <div class="ds-meta-grid">
        <div class="ds-meta-row">
            <label><?php _e( 'Google Play URL', 'datascience' ); ?></label>
            <input type="url" name="ds_play_url" value="<?php echo esc_attr( $play_url ); ?>" placeholder="https://play.google.com/..." />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'App Store URL', 'datascience' ); ?></label>
            <input type="url" name="ds_app_store_url" value="<?php echo esc_attr( $app_store ); ?>" placeholder="https://apps.apple.com/..." />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Web URL', 'datascience' ); ?></label>
            <input type="url" name="ds_web_url" value="<?php echo esc_attr( $web_url ); ?>" placeholder="https://..." />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Badge Text (e.g. Mobile App, ERP System)', 'datascience' ); ?></label>
            <input type="text" name="ds_badge" value="<?php echo esc_attr( $badge ); ?>" placeholder="Mobile App" />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Downloads (e.g. 10,000+)', 'datascience' ); ?></label>
            <input type="text" name="ds_downloads" value="<?php echo esc_attr( $downloads ); ?>" placeholder="10,000+" />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Rating (e.g. 4.8)', 'datascience' ); ?></label>
            <input type="text" name="ds_rating" value="<?php echo esc_attr( $rating ); ?>" placeholder="4.5" />
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Theme Color (Hex)', 'datascience' ); ?></label>
            <div style="display: flex; gap: 8px;">
                <input type="color" name="ds_color_picker" value="<?php echo esc_attr( $color ); ?>" style="width: 40px; height: 38px; border: 1px solid #ddd; border-radius: 4px; padding: 2px; cursor: pointer;" oninput="document.getElementById('ds_color_text').value = this.value;" />
                <input type="text" id="ds_color_text" name="ds_color" value="<?php echo esc_attr( $color ); ?>" placeholder="#06b6d4" style="flex-grow: 1;" oninput="document.getElementsByName('ds_color_picker')[0].value = this.value;" />
            </div>
        </div>
        <div class="ds-meta-row">
            <label><?php _e( 'Icon Type', 'datascience' ); ?></label>
            <select name="ds_icon_type">
                <?php foreach ( $icons as $val => $lbl ) : ?>
                    <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $icon_type, $val ); ?>><?php echo esc_html( $lbl ); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="ds-meta-row">
        <label>
            <input type="checkbox" name="ds_featured" value="1" <?php checked( $featured, '1' ); ?> />
            <?php _e( 'Show on Homepage Slider', 'datascience' ); ?>
        </label>
    </div>
    <?php
}

function datascience_save_app_meta( $post_id ) {
    if ( ! isset( $_POST['ds_app_meta_nonce_field'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['ds_app_meta_nonce_field'], 'ds_app_meta_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [
        'ds_play_url'      => '_ds_play_url',
        'ds_app_store_url' => '_ds_app_store_url',
        'ds_web_url'       => '_ds_web_url',
        'ds_downloads'     => '_ds_downloads',
        'ds_rating'        => '_ds_rating',
        'ds_badge'         => '_ds_badge',
        'ds_color'         => '_ds_color',
        'ds_icon_type'     => '_ds_icon_type',
    ];

    foreach ( $fields as $field => $meta_key ) {
        if ( isset( $_POST[ $field ] ) ) {
            $value = in_array( $field, ['ds_play_url', 'ds_app_store_url', 'ds_web_url'] ) 
                ? esc_url_raw( $_POST[ $field ] ) 
                : sanitize_text_field( $_POST[ $field ] );
            update_post_meta( $post_id, $meta_key, $value );
        }
    }

    update_post_meta( $post_id, '_ds_featured', isset( $_POST['ds_featured'] ) ? '1' : '0' );
}
add_action( 'save_post_ds_app', 'datascience_save_app_meta' );

// ============================================
// FLUSH REWRITE ON ACTIVE
// ============================================
function datascience_theme_activation_flush() {
    datascience_register_equipment_cpt();
    datascience_register_app_cpt();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'datascience_theme_activation_flush' );

// ============================================
// CATALOG MANAGER ADMIN MENU
// ============================================
function datascience_catalog_admin_menus() {
    add_submenu_page(
        'edit.php?post_type=ds_equipment',
        __( 'Computers Manager', 'datascience' ),
        __( 'Computers', 'datascience' ),
        'manage_options',
        'ds_catalog_manager',
        'datascience_render_catalog_manager'
    );
    add_submenu_page(
        'edit.php?post_type=ds_equipment',
        __( 'Accessories Manager', 'datascience' ),
        __( 'Accessories', 'datascience' ),
        'manage_options',
        'ds_accessories_manager',
        'datascience_render_catalog_manager'
    );
    add_submenu_page(
        'edit.php?post_type=ds_app',
        __( 'Catalog Manager', 'datascience' ),
        __( 'Catalog Manager', 'datascience' ),
        'manage_options',
        'ds_catalog_manager',
        'datascience_render_catalog_manager'
    );
}
add_action( 'admin_menu', 'datascience_catalog_admin_menus' );

// Redirect standard post creation to our custom Catalog Manager dashboard
function datascience_redirect_add_new_catalog_item() {
    global $pagenow;
    if ( $pagenow === 'post-new.php' && isset( $_GET['post_type'] ) ) {
        if ( $_GET['post_type'] === 'ds_equipment' ) {
            wp_safe_redirect( admin_url( 'edit.php?post_type=ds_equipment&page=ds_catalog_manager&action=add' ) );
            exit;
        } elseif ( $_GET['post_type'] === 'ds_app' ) {
            wp_safe_redirect( admin_url( 'edit.php?post_type=ds_app&page=ds_catalog_manager&action=add' ) );
            exit;
        }
    }
}
add_action( 'admin_init', 'datascience_redirect_add_new_catalog_item' );

/**
 * Process Catalog Manager mutations before WordPress sends the admin headers.
 * Rendering callbacks run after the admin shell has started output, so redirects
 * from the renderer trigger "headers already sent" warnings.
 */
function datascience_handle_catalog_manager_actions() {
    global $pagenow;

    $page = isset( $_REQUEST['page'] ) ? sanitize_key( wp_unslash( $_REQUEST['page'] ) ) : '';
    if ( 'edit.php' !== $pagenow || ! in_array( $page, [ 'ds_catalog_manager', 'ds_accessories_manager' ], true ) ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $current_post_type = isset( $_REQUEST['post_type'] ) && 'ds_app' === sanitize_key( wp_unslash( $_REQUEST['post_type'] ) )
        ? 'ds_app'
        : 'ds_equipment';
    $is_app       = 'ds_app' === $current_post_type;
    $is_accessory = ! $is_app && 'ds_accessories_manager' === $page;
    $manager_page = $is_accessory ? 'ds_accessories_manager' : 'ds_catalog_manager';
    $taxonomy     = $is_app ? 'ds_app_cat' : 'ds_equipment_cat';
    $base_url     = admin_url( 'edit.php?post_type=' . $current_post_type . '&page=' . $manager_page );

    $accessory_term_id = 0;
    if ( $is_accessory ) {
        $accessory_term = get_term_by( 'slug', 'accessories', 'ds_equipment_cat' );
        if ( $accessory_term instanceof WP_Term ) {
            $accessory_term_id = (int) $accessory_term->term_id;
        }
    }

    $action  = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';
    $post_id = isset( $_REQUEST['post_id'] ) ? absint( $_REQUEST['post_id'] ) : 0;

    if ( 'delete' === $action && $post_id ) {
        $nonce = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '';
        $post  = get_post( $post_id );
        if ( $post && $post->post_type === $current_post_type && current_user_can( 'delete_post', $post_id ) && wp_verify_nonce( $nonce, 'ds_delete_' . $post_id ) ) {
            wp_trash_post( $post_id );
            wp_safe_redirect( add_query_arg( 'status', 'deleted', $base_url ) );
        } else {
            wp_safe_redirect( add_query_arg( 'status', 'permission-error', $base_url ) );
        }
        exit;
    }

    if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
        return;
    }

    $nonce = isset( $_POST['ds_catalog_nonce_field'] ) ? sanitize_text_field( wp_unslash( $_POST['ds_catalog_nonce_field'] ) ) : '';
    if ( ! wp_verify_nonce( $nonce, 'ds_catalog_save' ) ) {
        wp_safe_redirect( add_query_arg( 'status', 'permission-error', $base_url ) );
        exit;
    }

    $is_edit     = isset( $_POST['ds_is_edit'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['ds_is_edit'] ) );
    $post_id     = isset( $_POST['ds_post_id'] ) ? absint( $_POST['ds_post_id'] ) : 0;
    $title       = isset( $_POST['post_title'] ) ? sanitize_text_field( wp_unslash( $_POST['post_title'] ) ) : '';
    $description = isset( $_POST['post_content'] ) ? wp_kses_post( wp_unslash( $_POST['post_content'] ) ) : '';
    $image_id    = isset( $_POST['ds_image_id'] ) ? absint( $_POST['ds_image_id'] ) : 0;

    if ( '' === $title || '' === trim( wp_strip_all_tags( $description ) ) || $image_id <= 0 ) {
        wp_safe_redirect( add_query_arg( 'status', 'validation-error', $base_url ) );
        exit;
    }
    if ( $is_edit ) {
        $existing = get_post( $post_id );
        if ( ! $existing || $existing->post_type !== $current_post_type || ! current_user_can( 'edit_post', $post_id ) ) {
            wp_safe_redirect( add_query_arg( 'status', 'permission-error', $base_url ) );
            exit;
        }
    }

    $post_data = [
        'post_title'   => $title,
        'post_content' => $description,
        'post_status'  => 'publish',
        'post_type'    => $current_post_type,
    ];
    if ( $is_edit ) {
        $post_data['ID'] = $post_id;
    }
    $result_id = $is_edit ? wp_update_post( $post_data, true ) : wp_insert_post( $post_data, true );
    if ( is_wp_error( $result_id ) || ! $result_id ) {
        wp_safe_redirect( add_query_arg( 'status', 'save-error', $base_url ) );
        exit;
    }

    set_post_thumbnail( $result_id, $image_id );
    $terms = [];
    if ( isset( $_POST['tax_input'][ $taxonomy ] ) && is_array( $_POST['tax_input'][ $taxonomy ] ) ) {
        $terms = array_map( 'absint', wp_unslash( $_POST['tax_input'][ $taxonomy ] ) );
    }
    if ( $is_accessory && $accessory_term_id ) {
        $terms[] = $accessory_term_id;
    }
    wp_set_object_terms( $result_id, array_values( array_unique( array_filter( $terms ) ) ), $taxonomy );

    if ( $is_app ) {
        update_post_meta( $result_id, '_ds_downloads', sanitize_text_field( wp_unslash( $_POST['ds_downloads'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_rating', sanitize_text_field( wp_unslash( $_POST['ds_rating'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_badge', sanitize_text_field( wp_unslash( $_POST['ds_badge'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_color', sanitize_hex_color( wp_unslash( $_POST['ds_color'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_icon_type', sanitize_key( wp_unslash( $_POST['ds_icon_type'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_play_url', esc_url_raw( wp_unslash( $_POST['ds_play_url'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_app_store_url', esc_url_raw( wp_unslash( $_POST['ds_app_store_url'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_web_url', esc_url_raw( wp_unslash( $_POST['ds_web_url'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_featured', isset( $_POST['ds_featured'] ) ? '1' : '0' );
    } else {
        update_post_meta( $result_id, '_ds_price', sanitize_text_field( wp_unslash( $_POST['ds_price'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_original_price', sanitize_text_field( wp_unslash( $_POST['ds_original_price'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_badge', sanitize_text_field( wp_unslash( $_POST['ds_badge'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_specs', sanitize_textarea_field( wp_unslash( $_POST['ds_specs'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_buy_url', esc_url_raw( wp_unslash( $_POST['ds_buy_url'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_featured', isset( $_POST['ds_featured'] ) ? '1' : '0' );
        update_post_meta( $result_id, '_ds_tech_features', sanitize_textarea_field( wp_unslash( $_POST['ds_tech_features'] ?? '' ) ) );
        update_post_meta( $result_id, '_ds_include_bag', isset( $_POST['ds_include_bag'] ) ? '1' : '0' );
    }

    wp_safe_redirect( add_query_arg( 'status', $is_edit ? 'updated' : 'success', $base_url ) );
    exit;
}
add_action( 'admin_init', 'datascience_handle_catalog_manager_actions', 20 );

// Enqueue WordPress media libraries on our Catalog Manager custom page
function datascience_catalog_admin_assets( $hook ) {
    if ( strpos( $hook, 'ds_catalog_manager' ) !== false || strpos( $hook, 'ds_accessories_manager' ) !== false ) {
        wp_enqueue_media();
        wp_enqueue_script( 'jquery' );
    }
}
add_action( 'admin_enqueue_scripts', 'datascience_catalog_admin_assets' );

function datascience_render_catalog_manager() {
    // 1. Determine CPT
    $current_post_type = 'ds_equipment';
    if ( isset( $_GET['post_type'] ) && $_GET['post_type'] === 'ds_app' ) {
        $current_post_type = 'ds_app';
    }
    
    $is_app = ($current_post_type === 'ds_app');
    $is_accessories = ! $is_app && isset( $_GET['page'] ) && $_GET['page'] === 'ds_accessories_manager';
    $manager_page = $is_accessories ? 'ds_accessories_manager' : 'ds_catalog_manager';
    $catalog_taxonomy = $is_app ? 'ds_app_cat' : 'ds_equipment_cat';
    $accessories_term = ! $is_app ? get_term_by( 'slug', 'accessories', 'ds_equipment_cat' ) : false;
    $accessories_term_id = $accessories_term instanceof WP_Term ? (int) $accessories_term->term_id : 0;
    
    // Status message to display
    $notice = '';
    $notice_type = 'success';
    
    // Status banner from the early request handler.
    if ( isset( $_GET['status'] ) ) {
        if ( $_GET['status'] === 'success' ) {
            $notice = __( 'Catalog item successfully published!', 'datascience' );
        } elseif ( $_GET['status'] === 'updated' ) {
            $notice = __( 'Catalog item successfully updated!', 'datascience' );
        } elseif ( $_GET['status'] === 'deleted' ) {
            $notice = __( 'Catalog item moved to Trash.', 'datascience' );
        } elseif ( $_GET['status'] === 'validation-error' ) {
            $notice = __( 'Please provide a title, description, and product image.', 'datascience' );
            $notice_type = 'error';
        } elseif ( $_GET['status'] === 'permission-error' ) {
            $notice = __( 'Security verification failed or permission denied.', 'datascience' );
            $notice_type = 'error';
        } elseif ( $_GET['status'] === 'save-error' ) {
            $notice = __( 'There was an error saving the item. Please try again.', 'datascience' );
            $notice_type = 'error';
        }
    }
    
    // 3. Load item details if editing
    $edit_mode = false;
    $edit_post = null;
    $edit_title = '';
    $edit_content = '';
    $edit_image_id = 0;
    $edit_image_url = '';
    $edit_meta = [];
    $edit_cats = [];
    
    if ( isset( $_GET['action'] ) && $_GET['action'] === 'edit' && isset( $_GET['post_id'] ) ) {
        $edit_id = intval( $_GET['post_id'] );
        $post = get_post( $edit_id );
        if ( $post && $post->post_type === $current_post_type ) {
            $edit_mode = true;
            $edit_post = $post;
            $edit_title = $post->post_title;
            $edit_content = $post->post_content;
            $edit_image_id = get_post_thumbnail_id( $edit_id );
            if ( $edit_image_id ) {
                $edit_image_url = wp_get_attachment_image_url( $edit_image_id, 'medium' );
            }
            
            // Get CPT meta fields
            if ( $is_app ) {
                $edit_meta = [
                    'downloads'     => get_post_meta( $edit_id, '_ds_downloads', true ),
                    'rating'        => get_post_meta( $edit_id, '_ds_rating', true ),
                    'badge'         => get_post_meta( $edit_id, '_ds_badge', true ),
                    'color'         => get_post_meta( $edit_id, '_ds_color', true ) ?: '#06b6d4',
                    'icon_type'     => get_post_meta( $edit_id, '_ds_icon_type', true ) ?: 'books',
                    'play_url'      => get_post_meta( $edit_id, '_ds_play_url', true ),
                    'app_store_url' => get_post_meta( $edit_id, '_ds_app_store_url', true ),
                    'web_url'       => get_post_meta( $edit_id, '_ds_web_url', true ),
                    'featured'      => get_post_meta( $edit_id, '_ds_featured', true ),
                ];
            } else {
                $edit_meta = [
                    'price'          => get_post_meta( $edit_id, '_ds_price', true ),
                    'original_price' => get_post_meta( $edit_id, '_ds_original_price', true ),
                    'badge'          => get_post_meta( $edit_id, '_ds_badge', true ),
                    'specs'          => get_post_meta( $edit_id, '_ds_specs', true ),
                    'buy_url'        => get_post_meta( $edit_id, '_ds_buy_url', true ),
                    'featured'       => get_post_meta( $edit_id, '_ds_featured', true ),
                    'tech_features'  => get_post_meta( $edit_id, '_ds_tech_features', true ),
                    'include_bag'    => get_post_meta( $edit_id, '_ds_include_bag', true ),
                ];
            }
            
            // Get selected terms
            $terms = wp_get_post_terms( $edit_id, $catalog_taxonomy, ['fields' => 'ids'] );
            if ( ! is_wp_error( $terms ) ) {
                $edit_cats = $terms;
            }
        }
    }
    
    // 4. Fetch list of items
    $paged = isset( $_GET['paged'] ) ? intval( $_GET['paged'] ) : 1;
    $query_args = [
        'post_type'      => $current_post_type,
        'posts_per_page' => 15,
        'paged'          => $paged,
        'post_status'    => 'any',
    ];
    if ( $is_accessories && $accessories_term_id ) {
        $query_args['tax_query'] = [[
            'taxonomy'         => 'ds_equipment_cat',
            'field'            => 'term_id',
            'terms'            => [ $accessories_term_id ],
            'include_children' => true,
        ]];
    } elseif ( ! $is_app && $accessories_term_id ) {
        $query_args['tax_query'] = [[
            'taxonomy'         => 'ds_equipment_cat',
            'field'            => 'term_id',
            'terms'            => [ $accessories_term_id ],
            'operator'         => 'NOT IN',
            'include_children' => true,
        ]];
    }
    $items_query = new WP_Query( $query_args );
    
    // Render markup
    ?>
    <style>
        .ds-admin-wrap {
            margin: 20px 20px 0 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
        }
        .ds-admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            background: #0f172a;
            padding: 24px 30px;
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .ds-admin-header h1 {
            color: #fff;
            font-size: 24px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.5px;
        }
        .ds-admin-header p {
            margin: 6px 0 0 0;
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.5;
        }
        .ds-dashboard-grid {
            display: grid;
            grid-template-columns: 1.1fr 1.4fr;
            gap: 24px;
        }
        @media (max-width: 1100px) {
            .ds-dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        .ds-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(15,23,42,0.02);
        }
        .ds-card-title {
            font-size: 18px;
            font-weight: 750;
            color: #0f172a;
            margin: 0 0 20px 0;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 12px;
            letter-spacing: -0.3px;
        }
        .ds-form-group {
            margin-bottom: 18px;
        }
        .ds-form-group label {
            display: block;
            font-weight: 650;
            color: #334155;
            margin-bottom: 6px;
            font-size: 13.5px;
        }
        .ds-form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
            background: #f8fafc;
            color: #1e293b;
        }
        .ds-form-control:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
            background: #fff;
        }
        .ds-checkbox-list {
            max-height: 120px;
            overflow-y: auto;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px;
            background: #f8fafc;
        }
        .ds-checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .ds-checkbox-item:last-child {
            margin-bottom: 0;
        }
        .ds-checkbox-item label {
            margin: 0;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
        }
        .ds-image-upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: #f8fafc;
            transition: all 0.2s;
        }
        .ds-image-upload-box:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        .ds-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid transparent;
            text-decoration: none;
        }
        .ds-btn-primary {
            background: #3b82f6;
            color: #fff;
            box-shadow: 0 2px 4px rgba(59,130,246,0.2);
        }
        .ds-btn-primary:hover {
            background: #2563eb;
        }
        .ds-btn-secondary {
            background: #fff;
            color: #475569;
            border-color: #cbd5e1;
        }
        .ds-btn-secondary:hover {
            background: #f8fafc;
            color: #0f172a;
            border-color: #94a3b8;
        }
        .ds-notice {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .ds-notice-success {
            background: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .ds-notice-error {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        .ds-item-card {
            display: flex;
            gap: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 14px;
            align-items: center;
            background: #fff;
            transition: all 0.2s;
        }
        .ds-item-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 6px rgba(15,23,42,0.02);
        }
        .ds-item-card img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .ds-item-details {
            flex-grow: 1;
        }
        .ds-item-title {
            font-weight: 700;
            color: #0f172a;
            font-size: 15px;
            margin-bottom: 4px;
        }
        .ds-item-meta {
            font-size: 12.5px;
            color: #64748b;
            display: flex;
            gap: 12px;
        }
        .ds-item-actions {
            display: flex;
            gap: 8px;
        }
        @media (max-width: 782px) {
            .ds-admin-wrap { margin-right: 10px; }
            .ds-admin-header { align-items: flex-start; flex-direction: column; padding: 20px; gap: 16px; }
            .ds-admin-header > div:last-child { width: 100%; flex-wrap: wrap; }
            .ds-admin-header .ds-btn { flex: 1 1 180px; }
            .ds-card { padding: 18px; }
            .ds-admin-wrap [style*="grid-template-columns"] { grid-template-columns: minmax(0, 1fr) !important; }
            .ds-admin-wrap form > [style*="display: flex"] { flex-wrap: wrap; }
            .ds-item-card { align-items: flex-start; flex-wrap: wrap; }
            .ds-item-details { flex: 1 1 calc(100% - 82px); min-width: 0; }
            .ds-item-meta { flex-direction: column; gap: 3px; overflow-wrap: anywhere; }
            .ds-item-actions { flex: 1 1 100%; justify-content: flex-end; }
        }
    </style>
    
    <div class="ds-admin-wrap">
        
        <!-- Dashboard Header -->
        <div class="ds-admin-header">
            <div>
                <h1><?php echo esc_html( $is_app ? __( 'Software Apps Catalog Manager', 'datascience' ) : ( $is_accessories ? __( 'Accessories Catalog Manager', 'datascience' ) : __( 'Computers Catalog Manager', 'datascience' ) ) ); ?></h1>
                <p><?php echo esc_html( $is_app ? __( 'Create and modify software products instantly from one screen.', 'datascience' ) : ( $is_accessories ? __( 'Add and maintain printers, mice, keyboards, monitors, storage, networking products, and other accessories.', 'datascience' ) : __( 'Add and maintain desktop, laptop, workstation, and other computer products without code changes.', 'datascience' ) ) ); ?></p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="<?php echo esc_url( get_post_type_archive_link( $is_app ? 'ds_app' : 'ds_equipment' ) ?: home_url( '/' ) ); ?>" target="_blank" class="ds-btn ds-btn-secondary">
                    <span class="dashicons dashicons-external" style="margin-top: 3px;"></span> <?php _e( 'View Frontend Archive', 'datascience' ); ?>
                </a>
                <?php if ( $edit_mode ) : ?>
                    <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . $current_post_type . '&page=' . $manager_page ) ); ?>" class="ds-btn ds-btn-secondary">
                        <?php _e( 'Add New Item', 'datascience' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Notices -->
        <?php if ( ! empty( $notice ) ) : ?>
            <div class="ds-notice ds-notice-<?php echo esc_attr( $notice_type ); ?>">
                <span class="dashicons dashicons-<?php echo $notice_type === 'success' ? 'yes-alt' : 'warning'; ?>"></span>
                <div><?php echo esc_html( $notice ); ?></div>
            </div>
        <?php endif; ?>
        
        <!-- Bento Dashboard Main Grid -->
        <div class="ds-dashboard-grid">
            
            <!-- Left Column: Form Panel -->
            <div>
                <div class="ds-card">
                    <h2 class="ds-card-title">
                        <?php echo $edit_mode ? sprintf( __( 'Edit Item: %s', 'datascience' ), esc_html( $edit_title ) ) : __( 'Publish New Item', 'datascience' ); ?>
                    </h2>
                    <?php if ( $is_accessories ) : ?>
                        <p style="margin: -8px 0 20px; color: #64748b; line-height: 1.55;">
                            <?php esc_html_e( 'Complete the same core fields used for computers: title, description, image, accessory type, price, and specifications. The Accessories category is assigned automatically.', 'datascience' ); ?>
                        </p>
                    <?php endif; ?>
                    
                    <form method="post" action="">
                        <?php wp_nonce_field( 'ds_catalog_save', 'ds_catalog_nonce_field' ); ?>
                        <input type="hidden" name="ds_is_edit" value="<?php echo $edit_mode ? '1' : '0'; ?>" />
                        <?php if ( $edit_mode ) : ?>
                            <input type="hidden" name="ds_post_id" value="<?php echo intval( $_GET['post_id'] ); ?>" />
                        <?php endif; ?>
                        
                        <!-- Title -->
                        <div class="ds-form-group">
                            <label><?php _e( 'Product Title', 'datascience' ); ?> <span style="color:red;">*</span></label>
                            <input type="text" name="post_title" value="<?php echo esc_attr( $edit_title ); ?>" class="ds-form-control" placeholder="<?php echo esc_attr( $is_app ? 'DataScience Portal' : ( $is_accessories ? 'Logitech Wireless Mouse' : 'HP EliteBook 840 G9' ) ); ?>" required />
                        </div>
                        
                        <!-- Description -->
                        <div class="ds-form-group">
                            <label><?php _e( 'Detailed Description', 'datascience' ); ?> <span style="color:red;">*</span></label>
                            <textarea name="post_content" class="ds-form-control" style="height: 120px;" placeholder="<?php _e( 'Explain key benefits, target audience, configuration, and usability features...', 'datascience' ); ?>" required><?php echo esc_textarea( $edit_content ); ?></textarea>
                        </div>
                        
                        <!-- Image Upload (Media Library) -->
                        <div class="ds-form-group">
                            <label><?php _e( 'Product Primary Image', 'datascience' ); ?> <span style="color:red;">*</span></label>
                            <div class="ds-image-upload-box">
                                <input type="hidden" id="ds_image_id" name="ds_image_id" value="<?php echo esc_attr( $edit_image_id ); ?>" />
                                <img id="ds_image_preview" src="<?php echo esc_url( $edit_image_url ); ?>" style="max-width: 100%; max-height: 140px; border-radius: 6px; margin-bottom: 12px; display: <?php echo $edit_image_id ? 'inline-block' : 'none'; ?>; object-fit: contain;" />
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <button type="button" id="ds_upload_image_btn" class="ds-btn ds-btn-secondary">
                                        <span class="dashicons dashicons-upload" style="margin-top: 3px;"></span>
                                        <?php echo $edit_image_id ? __( 'Change Image', 'datascience' ) : __( 'Upload Image', 'datascience' ); ?>
                                    </button>
                                    <button type="button" id="ds_remove_image_btn" class="ds-btn ds-btn-secondary" style="color:red; display: <?php echo $edit_image_id ? 'inline-flex' : 'none'; ?>;">
                                        <span class="dashicons dashicons-no-alt" style="margin-top: 3px;"></span>
                                        <?php _e( 'Remove', 'datascience' ); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Category Checkboxes -->
                        <div class="ds-form-group">
                            <label><?php _e( 'Product Category', 'datascience' ); ?></label>
                            <div class="ds-checkbox-list">
                                <?php
                                $category_args = [ 'taxonomy' => $catalog_taxonomy, 'hide_empty' => false ];
                                if ( $is_accessories && $accessories_term_id ) {
                                    $category_args['child_of'] = $accessories_term_id;
                                } elseif ( ! $is_app && $accessories_term_id ) {
                                    $accessory_children = get_term_children( $accessories_term_id, 'ds_equipment_cat' );
                                    if ( is_wp_error( $accessory_children ) ) $accessory_children = [];
                                    $excluded = array_merge( [ $accessories_term_id ], $accessory_children );
                                    $category_args['exclude'] = array_map( 'intval', $excluded );
                                }
                                $categories = get_terms( $category_args );
                                if ( $is_accessories && $accessories_term_id ) {
                                    echo '<input type="hidden" name="tax_input[ds_equipment_cat][]" value="' . intval( $accessories_term_id ) . '" />';
                                }
                                if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) {
                                    foreach ( $categories as $cat ) {
                                        $checked = in_array( $cat->term_id, $edit_cats ) ? 'checked' : '';
                                        echo '<div class="ds-checkbox-item">';
                                        echo '<input type="checkbox" name="tax_input[' . esc_attr( $catalog_taxonomy ) . '][]" value="' . intval( $cat->term_id ) . '" id="cat_' . $cat->term_id . '" ' . $checked . ' />';
                                        echo '<label for="cat_' . $cat->term_id . '">' . esc_html( $cat->name ) . '</label>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<p style="color:#64748b; font-size:13px; margin:0;">' . __( 'No categories configured. Go to taxonomy editor to add them.', 'datascience' ) . '</p>';
                                }
                                ?>
                            </div>
                        </div>
                        
                        <!-- Metadata Fields based on Post Type -->
                        <?php if ( $is_app ) : ?>
                            <!-- APP METADATA FIELDS -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div class="ds-form-group">
                                    <label><?php _e( 'Downloads Count', 'datascience' ); ?></label>
                                    <input type="text" name="ds_downloads" value="<?php echo esc_attr( isset($edit_meta['downloads']) ? $edit_meta['downloads'] : '10,000+' ); ?>" class="ds-form-control" placeholder="10,000+" />
                                </div>
                                <div class="ds-form-group">
                                    <label><?php _e( 'Rating Stars', 'datascience' ); ?></label>
                                    <input type="text" name="ds_rating" value="<?php echo esc_attr( isset($edit_meta['rating']) ? $edit_meta['rating'] : '4.8' ); ?>" class="ds-form-control" placeholder="4.8" />
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 14px;">
                                <div class="ds-form-group">
                                    <label><?php _e( 'Badge Label (optional)', 'datascience' ); ?></label>
                                    <input type="text" name="ds_badge" value="<?php echo esc_attr( isset($edit_meta['badge']) ? $edit_meta['badge'] : '' ); ?>" class="ds-form-control" placeholder="ERP System" />
                                </div>
                                <div class="ds-form-group">
                                    <label><?php _e( 'Icon Type', 'datascience' ); ?></label>
                                    <select name="ds_icon_type" class="ds-form-control" style="height: 40px; padding: 6px 12px;">
                                        <?php
                                        $icons = [
                                            'books'     => 'Books/Education',
                                            'database'  => 'Database/Backend',
                                            'chart'     => 'Chart/Analytics',
                                            'shield'    => 'Shield/Security',
                                            'code'      => 'Code/Terminal',
                                            'award'     => 'Award/Certification',
                                            'users'     => 'Users/Social',
                                            'box'       => 'Box/Package',
                                            'cpu'       => 'CPU/Hardware',
                                            'activity'  => 'Activity/Pulse'
                                        ];
                                        foreach ( $icons as $val => $lbl ) {
                                            $selected = (isset($edit_meta['icon_type']) && $edit_meta['icon_type'] === $val) ? 'selected' : '';
                                            echo '<option value="' . esc_attr($val) . '" ' . $selected . '>' . esc_html($lbl) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="ds-form-group">
                                <label><?php _e( 'Theme Accent Color', 'datascience' ); ?></label>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <input type="color" id="ds_color_picker" value="<?php echo esc_attr( isset($edit_meta['color']) ? $edit_meta['color'] : '#06b6d4' ); ?>" style="width: 40px; height: 40px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 2px; cursor: pointer; background: #fff;" oninput="document.getElementById('ds_color_text').value = this.value;" />
                                    <input type="text" id="ds_color_text" name="ds_color" value="<?php echo esc_attr( isset($edit_meta['color']) ? $edit_meta['color'] : '#06b6d4' ); ?>" class="ds-form-control" placeholder="#06b6d4" oninput="document.getElementById('ds_color_picker').value = this.value;" />
                                </div>
                            </div>
                            
                            <div class="ds-form-group">
                                <label><?php _e( 'Google Play Link (optional)', 'datascience' ); ?></label>
                                <input type="url" name="ds_play_url" value="<?php echo esc_attr( isset($edit_meta['play_url']) ? $edit_meta['play_url'] : '' ); ?>" class="ds-form-control" placeholder="https://play.google.com/store/apps/details?id=..." />
                            </div>
                            <div class="ds-form-group">
                                <label><?php _e( 'App Store Link (optional)', 'datascience' ); ?></label>
                                <input type="url" name="ds_app_store_url" value="<?php echo esc_attr( isset($edit_meta['app_store_url']) ? $edit_meta['app_store_url'] : '' ); ?>" class="ds-form-control" placeholder="https://apps.apple.com/app/..." />
                            </div>
                            <div class="ds-form-group">
                                <label><?php _e( 'Web Portal Link (optional)', 'datascience' ); ?></label>
                                <input type="url" name="ds_web_url" value="<?php echo esc_attr( isset($edit_meta['web_url']) ? $edit_meta['web_url'] : '' ); ?>" class="ds-form-control" placeholder="https://webapp.yourdomain.com" />
                            </div>
                            
                        <?php else : ?>
                            <!-- EQUIPMENT METADATA FIELDS -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div class="ds-form-group">
                                    <label><?php _e( 'Price (ብር) - Numbers only', 'datascience' ); ?> <span style="color:red;">*</span></label>
                                    <input type="number" name="ds_price" value="<?php echo esc_attr( isset($edit_meta['price']) ? $edit_meta['price'] : '65000' ); ?>" class="ds-form-control" placeholder="65000" required />
                                </div>
                                <div class="ds-form-group">
                                    <label><?php _e( 'Original Price (optional)', 'datascience' ); ?></label>
                                    <input type="number" name="ds_original_price" value="<?php echo esc_attr( isset($edit_meta['original_price']) ? $edit_meta['original_price'] : '' ); ?>" class="ds-form-control" placeholder="78000" />
                                </div>
                            </div>
                            
                            <div class="ds-form-group">
                                <label><?php _e( 'Badge Label (optional)', 'datascience' ); ?></label>
                                <input type="text" name="ds_badge" value="<?php echo esc_attr( isset($edit_meta['badge']) ? $edit_meta['badge'] : '' ); ?>" class="ds-form-control" placeholder="New, Sale, 20% OFF" />
                            </div>
                            
                            <div class="ds-form-group">
                                <label><?php _e( 'Specifications list', 'datascience' ); ?></label>
                                <textarea name="ds_specs" class="ds-form-control" style="height: 80px;" placeholder="<?php echo esc_attr( $is_accessories ? 'Wireless, USB receiver, ergonomic design, 24-month battery life' : 'Intel Core i5 12th Gen, 16GB RAM, 512GB NVMe SSD, 14 inch Display' ); ?>"><?php echo esc_textarea( isset($edit_meta['specs']) ? $edit_meta['specs'] : '' ); ?></textarea>
                            </div>
                            
                            <div class="ds-form-group">
                                <label><?php _e( 'CTA Button Link (optional - defaults to details page)', 'datascience' ); ?></label>
                                <input type="text" name="ds_buy_url" value="<?php echo esc_attr( isset($edit_meta['buy_url']) ? $edit_meta['buy_url'] : '' ); ?>" class="ds-form-control" placeholder="https://checkout-external.com/product/..." />
                            </div>
                            
                            <div class="ds-form-group">
                                <label><?php _e( 'Technical Features Checklist (one per line)', 'datascience' ); ?></label>
                                <textarea name="ds_tech_features" class="ds-form-control" style="height: 100px;" placeholder="<?php echo esc_attr( $is_accessories ? "Easy setup\nManufacturer warranty\nCompatible with Windows and macOS\nTested by DataScience IT experts" : "Complimentary Heavy-Duty Laptop Bag Included\nHigh-Speed Solid State Drive (SSD)\nDual-Channel DDR4 RAM Multi-tasking\nDedicated Graphics Processing Unit (GPU)\nPre-configured & certified by DataScience IT experts" ); ?>"><?php echo esc_textarea( isset($edit_meta['tech_features']) ? $edit_meta['tech_features'] : '' ); ?></textarea>
                                <span style="font-size: 11.5px; color: #64748b; margin-top: 4px; display: block;"><?php _e( 'If left blank, features will be auto-generated from specifications.', 'datascience' ); ?></span>
                            </div>
                            
                            <?php if ( ! $is_accessories ) : ?>
                                <div class="ds-form-group">
                                    <label style="cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 500;">
                                        <input type="checkbox" name="ds_include_bag" value="1" <?php checked( isset($edit_meta['include_bag']) && $edit_meta['include_bag'] === '1' ); ?> />
                                        <?php _e( 'Include Complimentary Laptop Bag', 'datascience' ); ?>
                                    </label>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <div class="ds-form-group">
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 500;">
                                <input type="checkbox" name="ds_featured" value="1" <?php checked( isset($edit_meta['featured']) && $edit_meta['featured'] === '1' ); ?> />
                                <?php _e( 'Show on Homepage Slider / Featured list', 'datascience' ); ?>
                            </label>
                        </div>
                        
                        <!-- Submit Buttons -->
                        <div style="display: flex; gap: 10px; margin-top: 24px;">
                            <button type="submit" class="ds-btn ds-btn-primary" style="flex-grow: 1;">
                                <span class="dashicons dashicons-saved" style="margin-top: 3px;"></span>
                                <?php echo $edit_mode ? __( 'Update Catalog Item', 'datascience' ) : __( 'Publish Catalog Item', 'datascience' ); ?>
                            </button>
                            <?php if ( $edit_mode ) : ?>
                                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . $current_post_type . '&page=' . $manager_page ) ); ?>" class="ds-btn ds-btn-secondary">
                                    <?php _e( 'Cancel', 'datascience' ); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Right Column: Current Inventory List -->
            <div>
                <div class="ds-card">
                    <h2 class="ds-card-title">
                            <?php echo esc_html( $is_app ? __( 'Active Applications Inventory', 'datascience' ) : ( $is_accessories ? __( 'Active Accessories Inventory', 'datascience' ) : __( 'Active Computers Inventory', 'datascience' ) ) ); ?>
                        <span style="float: right; font-size: 13px; font-weight: 500; color: #64748b; margin-top: 4px;">
                            <?php printf( __( 'Total: %d items', 'datascience' ), $items_query->found_posts ); ?>
                        </span>
                    </h2>
                    
                    <?php if ( $items_query->have_posts() ) : ?>
                        <div style="max-height: 800px; overflow-y: auto; padding-right: 4px;">
                            <?php while ( $items_query->have_posts() ) : $items_query->the_post(); 
                                $id = get_the_ID();
                                $thumb_id = get_post_thumbnail_id( $id );
                                $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : '';
                                
                                // Details based on type
                                if ( $is_app ) {
                                    $rating = get_post_meta( $id, '_ds_rating', true ) ?: '4.8';
                                    $meta_text = sprintf( __( 'Installs: %s | Rating: %s', 'datascience' ), get_post_meta( $id, '_ds_downloads', true ) ?: '10K+', $rating );
                                } else {
                                    $price = get_post_meta( $id, '_ds_price', true );
                                    $meta_text = $price ? number_format( intval($price) ) . ' ብር' : __( 'No price set', 'datascience' );
                                }
                                
                                $cats = wp_get_post_terms( $id, $catalog_taxonomy, ['fields' => 'names'] );
                                $cat_text = ! is_wp_error( $cats ) && ! empty( $cats ) ? implode( ', ', $cats ) : __( 'Uncategorized', 'datascience' );
                                
                                $delete_nonce = wp_create_nonce( 'ds_delete_' . $id );
                                $delete_url = admin_url( 'edit.php?post_type=' . $current_post_type . '&page=' . $manager_page . '&action=delete&post_id=' . $id . '&nonce=' . $delete_nonce );
                                $edit_url = admin_url( 'edit.php?post_type=' . $current_post_type . '&page=' . $manager_page . '&action=edit&post_id=' . $id );
                            ?>
                                <div class="ds-item-card">
                                    <?php if ( $thumb_url ) : ?>
                                        <img src="<?php echo esc_url( $thumb_url ); ?>" alt="thumbnail" />
                                    <?php else : ?>
                                        <div style="width: 64px; height: 64px; border-radius: 6px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #cbd5e1; border: 1px solid #e2e8f0; flex-shrink: 0;">
                                            <span class="dashicons dashicons-laptop" style="font-size: 32px; width: 32px; height: 32px;"></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="ds-item-details">
                                        <div class="ds-item-title"><?php the_title(); ?></div>
                                        <div class="ds-item-meta">
                                            <span><strong><?php echo $meta_text; ?></strong></span>
                                            <span><?php echo esc_html( $cat_text ); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="ds-item-actions">
                                        <a href="<?php the_permalink(); ?>" target="_blank" class="ds-btn ds-btn-secondary" style="padding: 6px 10px; border-radius: 4px;" title="<?php _e( 'View Live', 'datascience' ); ?>">
                                            <span class="dashicons dashicons-visibility" style="font-size:18px; width:18px; height:18px; margin-top:2px;"></span>
                                        </a>
                                        <a href="<?php echo esc_url( $edit_url ); ?>" class="ds-btn ds-btn-secondary" style="padding: 6px 10px; border-radius: 4px;" title="<?php _e( 'Edit', 'datascience' ); ?>">
                                            <span class="dashicons dashicons-edit" style="font-size:18px; width:18px; height:18px; margin-top:2px;"></span>
                                        </a>
                                        <a href="<?php echo esc_url( $delete_url ); ?>" class="ds-btn ds-btn-secondary ds-btn-trash-item" style="padding: 6px 10px; border-radius: 4px; color:#ef4444; border-color:#fee2e2;" title="<?php _e( 'Trash', 'datascience' ); ?>" onclick="return confirm('<?php _e( 'Are you sure you want to trash this catalog item?', 'datascience' ); ?>');">
                                            <span class="dashicons dashicons-trash" style="font-size:18px; width:18px; height:18px; margin-top:2px;"></span>
                                        </a>
                                    </div>
                                </div>
                            <?php endwhile; wp_reset_postdata(); ?>
                            
                            <!-- Pagination -->
                            <div style="margin-top: 20px; display: flex; justify-content: center; gap: 8px;">
                                <?php
                                echo paginate_links( [
                                    'base'      => add_query_arg( 'paged', '%#%' ),
                                    'format'    => '',
                                    'prev_text' => __( '&laquo; Prev', 'datascience' ),
                                    'next_text' => __( 'Next &raquo;', 'datascience' ),
                                    'total'     => $items_query->max_num_pages,
                                    'current'   => $paged,
                                ] );
                                ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <div style="text-align: center; padding: 60px 0; color: #64748b;">
                            <span class="dashicons dashicons-insert" style="font-size: 48px; width: 48px; height: 48px; margin-bottom: 12px; color: #cbd5e1;"></span>
                            <h3><?php _e( 'No catalog items found', 'datascience' ); ?></h3>
                            <p><?php _e( 'Publish your first item using the creation form.', 'datascience' ); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
    
    <!-- Native Media Uploader Script -->
    <script>
    jQuery(document).ready(function($){
        var mediaUploader;
        $('#ds_upload_image_btn').click(function(e) {
            e.preventDefault();
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            mediaUploader = wp.media({
                title: '<?php esc_attr_e( 'Choose Catalog Item Image', 'datascience' ); ?>',
                button: {
                    text: '<?php esc_attr_e( 'Use Image', 'datascience' ); ?>'
                },
                multiple: false
            });
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#ds_image_id').val(attachment.id);
                $('#ds_image_preview').attr('src', attachment.url).show();
                $('#ds_upload_image_btn').html('<span class="dashicons dashicons-upload" style="margin-top:3px;"></span> <?php esc_attr_e( 'Change Image', 'datascience' ); ?>');
                $('#ds_remove_image_btn').show();
            });
            mediaUploader.open();
        });
        
        $('#ds_remove_image_btn').click(function(e){
            e.preventDefault();
            $('#ds_image_id').val('');
            $('#ds_image_preview').hide();
            $(this).hide();
            $('#ds_upload_image_btn').html('<span class="dashicons dashicons-upload" style="margin-top:3px;"></span> <?php esc_attr_e( 'Upload Image', 'datascience' ); ?>');
        });
    });
    </script>
    <?php
}

<?php
/**
 * DataScience Theme Functions
 *
 * @package DataScience
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ============================================
// THEME SETUP
// ============================================
function datascience_setup() {
    // Text domain
    load_theme_textdomain( 'datascience', get_template_directory() . '/languages' );

    // Theme supports
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    add_theme_support( 'responsive-embeds' );

    // Image sizes
    add_image_size( 'equipment-thumb', 600, 400, true );
    add_image_size( 'app-icon', 128, 128, true );
    add_image_size( 'hero-image', 1200, 700, false );

    // Navigation menus
    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'datascience' ),
        'footer'  => __( 'Footer Navigation', 'datascience' ),
    ] );
}
add_action( 'after_setup_theme', 'datascience_setup' );

// ============================================
// ENQUEUE ASSETS
// ============================================
function datascience_enqueue_assets() {
    // File modification time prevents browsers from keeping stale layout or navigation code.
    $version = (string) max(
        (int) @filemtime( get_stylesheet_directory() . '/style.css' ),
        (int) @filemtime( get_template_directory() . '/assets/js/main.js' )
    );

    // Google Fonts
    wp_enqueue_style(
        'datascience-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style( 'datascience-style', get_stylesheet_uri(), ['datascience-fonts'], $version );

    // Supplementary premium styles
    wp_enqueue_style(
        'datascience-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['datascience-style'],
        $version
    );

    // Main JS
    wp_enqueue_script(
        'datascience-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        $version,
        true
    );

    // Localize script
    $cart_count = 0;
    if ( function_exists( 'WC' ) && WC()->cart ) {
        $cart_count = WC()->cart->get_cart_contents_count();
    }
    wp_localize_script( 'datascience-main', 'dsTheme', [
        'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
        'nonce'      => wp_create_nonce( 'datascience_nonce' ),
        'siteUrl'    => get_site_url(),
        'cartCount'  => $cart_count,
    ] );

    // WooCommerce assets
    if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
        wp_enqueue_style(
            'datascience-woo',
            get_template_directory_uri() . '/assets/css/woocommerce.css',
            ['datascience-style'],
            $version
        );
    }

    // Comment reply
    if ( is_singular() && comments_open() ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'datascience_enqueue_assets' );

// ============================================
// CUSTOM POST TYPES
// ============================================
require_once get_template_directory() . '/inc/custom-post-types.php';

// ============================================
// WIDGET AREAS
// ============================================
function datascience_register_widgets() {
    register_sidebar( [
        'name'          => __( 'Sidebar', 'datascience' ),
        'id'            => 'main-sidebar',
        'description'   => __( 'Main sidebar area', 'datascience' ),
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );

    register_sidebar( [
        'name'          => __( 'Footer Col 1', 'datascience' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'datascience_register_widgets' );

// ============================================
// THEME CUSTOMIZER
// ============================================
function datascience_add_manager_fields( $wp_customize, $section, $fields ) {
    foreach ( $fields as $id => $field ) {
        $type = $field[2] ?? 'text';
        $wp_customize->add_setting( $id, [
            'default'           => $field[1],
            'transport'         => 'refresh',
            'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : ( 'url' === $type ? 'esc_url_raw' : 'sanitize_text_field' ),
        ] );
        $wp_customize->add_control( $id, [
            'label'   => $field[0],
            'section' => $section,
            'type'    => $type,
        ] );
    }
}

function datascience_customizer( $wp_customize ) {
    $wp_customize->add_panel( 'datascience_site_manager', [
        'title'       => __( 'Website Manager', 'datascience' ),
        'description' => __( 'Manage common website content and footer copyright.', 'datascience' ),
        'priority'    => 25,
    ] );

    // ----- Hero Section -----
    $wp_customize->add_section( 'datascience_hero', [
        'title'    => __( 'Hero Section', 'datascience' ),
        'panel'    => 'datascience_site_manager',
        'priority' => 30,
    ] );

    $wp_customize->add_setting( 'hero_title', [
        'default'   => 'Smart Technology Solutions for a',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'hero_title', [
        'label'   => __( 'Hero Title', 'datascience' ),
        'section' => 'datascience_hero',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'hero_highlight', [
        'default'   => 'Better Tomorrow',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'hero_highlight', [
        'label'   => __( 'Hero Highlighted Text', 'datascience' ),
        'section' => 'datascience_hero',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'hero_desc', [
        'default'   => 'We deliver smart software, educational apps and reliable IT equipment to empower businesses, students and communities.',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 'hero_desc', [
        'label'   => __( 'Hero Description', 'datascience' ),
        'section' => 'datascience_hero',
        'type'    => 'textarea',
    ] );

    $wp_customize->add_setting( 'hero_btn1_text', [
        'default'   => 'Explore Products',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'hero_btn1_text', [
        'label'   => __( 'Button 1 Text', 'datascience' ),
        'section' => 'datascience_hero',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'hero_btn1_url', [
        'default'   => '#products',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( 'hero_btn1_url', [
        'label'   => __( 'Button 1 URL', 'datascience' ),
        'section' => 'datascience_hero',
        'type'    => 'url',
    ] );

    $wp_customize->add_setting( 'hero_btn2_text', [
        'default'   => 'Our Services',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'hero_btn2_text', [
        'label'   => __( 'Button 2 Text', 'datascience' ),
        'section' => 'datascience_hero',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'hero_btn2_url', [
        'default'   => '#services',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( 'hero_btn2_url', [
        'label'   => __( 'Button 2 URL', 'datascience' ),
        'section' => 'datascience_hero',
        'type'    => 'url',
    ] );

    $wp_customize->add_setting( 'hero_image', [
        'default'   => '',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', [
        'label'   => __( 'Hero Image', 'datascience' ),
        'section' => 'datascience_hero',
    ] ) );

    // ----- Stats -----
    $wp_customize->add_section( 'datascience_stats', [
        'title'    => __( 'Stats Bar', 'datascience' ),
        'panel'    => 'datascience_site_manager',
        'priority' => 35,
    ] );

    for ( $i = 1; $i <= 4; $i++ ) {
        $defaults = [
            1 => ['5+', 'Years in Business'],
            2 => ['15+', 'Software Products Built'],
            3 => ['600+', 'Devices Delivered'],
            4 => ['500+', 'Clients Served'],
        ];

        $wp_customize->add_setting( "stat_{$i}_number", [
            'default'   => $defaults[$i][0],
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( "stat_{$i}_number", [
            'label'   => sprintf( __( 'Stat %d Number', 'datascience' ), $i ),
            'section' => 'datascience_stats',
            'type'    => 'text',
        ] );

        $wp_customize->add_setting( "stat_{$i}_label", [
            'default'   => $defaults[$i][1],
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( "stat_{$i}_label", [
            'label'   => sprintf( __( 'Stat %d Label', 'datascience' ), $i ),
            'section' => 'datascience_stats',
            'type'    => 'text',
        ] );
    }

    // ----- CTA Banner -----
    $wp_customize->add_section( 'datascience_cta', [
        'title'    => __( 'CTA Banner', 'datascience' ),
        'panel'    => 'datascience_site_manager',
        'priority' => 40,
    ] );

    $wp_customize->add_setting( 'cta_label', [
        'default'   => 'READY TO UPGRADE?',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'cta_label', [
        'label'   => __( 'CTA Label', 'datascience' ),
        'section' => 'datascience_cta',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'cta_title', [
        'default'   => 'Find the Right Solution for You',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'cta_title', [
        'label'   => __( 'CTA Title', 'datascience' ),
        'section' => 'datascience_cta',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'cta_desc', [
        'default'   => 'Explore our products, services and apps that help you work smarter, learn better and grow faster.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 'cta_desc', [
        'label'   => __( 'CTA Description', 'datascience' ),
        'section' => 'datascience_cta',
        'type'    => 'textarea',
    ] );

    $wp_customize->add_setting( 'cta_btn_text', [
        'default'   => 'Shop Now',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'cta_btn_text', [
        'label'   => __( 'CTA Button Text', 'datascience' ),
        'section' => 'datascience_cta',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'cta_btn_url', [
        'default'   => '/shop',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( 'cta_btn_url', [
        'label'   => __( 'CTA Button URL', 'datascience' ),
        'section' => 'datascience_cta',
        'type'    => 'url',
    ] );

    // ----- Homepage Content -----
    $wp_customize->add_section( 'datascience_home_content', [
        'title' => __( 'Homepage Sections', 'datascience' ), 'panel' => 'datascience_site_manager', 'priority' => 42,
    ] );
    $home_fields = [
        'home_feature_1_title' => [ 'Feature 1 title', 'Quality IT Equipment' ],
        'home_feature_1_desc' => [ 'Feature 1 description', 'Reliable laptops, desktops and accessories from trusted brands.', 'textarea' ],
        'home_feature_2_title' => [ 'Feature 2 title', 'Easy Shopping' ],
        'home_feature_2_desc' => [ 'Feature 2 description', 'Simple ordering, secure payments and fast delivery.', 'textarea' ],
        'home_feature_3_title' => [ 'Feature 3 title', 'Trusted Partner' ],
        'home_feature_3_desc' => [ 'Feature 3 description', 'We are committed to your success with dedicated support.', 'textarea' ],
        'home_apps_label' => [ 'Applications section label', 'OUR PRODUCTS' ],
        'home_apps_title' => [ 'Applications section title', 'Powerful Apps for Everyone' ],
        'home_apps_link' => [ 'Applications link text', 'View All Products' ],
        'home_equipment_label' => [ 'Computers section label', 'FEATURED COMPUTERS' ],
        'home_equipment_title' => [ 'Computers section title', 'Reliable Computers for Work, Learning, and Growth' ],
        'home_equipment_link' => [ 'Computers link text', 'View All Computers' ],
        'home_accessories_label' => [ 'Accessories section label', 'FEATURED ACCESSORIES' ],
        'home_accessories_title' => [ 'Accessories section title', 'Complete Your Setup with the Right Accessories' ],
        'home_accessories_link' => [ 'Accessories link text', 'View All Accessories' ],
        'home_why_label' => [ 'Why-us section label', 'WHY CHOOSE US' ],
        'home_why_title' => [ 'Why-us section title', 'We Empower Your Digital Business Journey' ],
        'newsletter_title' => [ 'Newsletter title', 'Subscribe to Our Newsletter' ],
        'newsletter_desc' => [ 'Newsletter description', 'Get real-time alerts on premium IT stock arrivals, software version releases and expert developer tech articles.', 'textarea' ],
        'newsletter_button' => [ 'Newsletter button', 'Subscribe' ],
    ];
    $why_defaults = [
        [ 'Reliable Quality', 'All our software and hardware solutions pass rigorous industry-standard testing for security and execution.' ],
        [ 'Swift Logistics', 'We offer rapid and reliable courier delivery and setup services to get your systems running immediately.' ],
        [ 'Secure Ecosystems', 'Your transactions, accounts, and private customer databases are fully protected by military-grade encryption.' ],
        [ '24/7 Dedicated Support', 'Our expert support engineers are always on standby to resolve technical queries and keep you online.' ],
    ];
    foreach ( $why_defaults as $i => $default ) {
        $n = $i + 1;
        $home_fields[ "home_why_{$n}_title" ] = [ "Why-us item {$n} title", $default[0] ];
        $home_fields[ "home_why_{$n}_desc" ] = [ "Why-us item {$n} description", $default[1], 'textarea' ];
    }
    datascience_add_manager_fields( $wp_customize, 'datascience_home_content', $home_fields );

    // ----- About Page -----
    $wp_customize->add_section( 'datascience_about_page', [
        'title' => __( 'About Page', 'datascience' ), 'panel' => 'datascience_site_manager', 'priority' => 43,
    ] );
    $about_fields = [
        'about_hero_title' => [ 'Hero title', 'About DataScience' ],
        'about_hero_desc' => [ 'Hero description', 'Empowering businesses, students, and communities through smart technology solutions.', 'textarea' ],
        'about_mission_label' => [ 'Mission label', 'OUR MISSION' ],
        'about_mission_title' => [ 'Mission title', 'Building a Smarter Future with Technology' ],
        'about_mission_desc_1' => [ 'Mission paragraph 1', 'DataScience is an Ethiopian technology company dedicated to delivering innovative software solutions, educational applications, and reliable IT equipment. We bridge the digital divide by making technology accessible and impactful for businesses, educational institutions, and everyday users.', 'textarea' ],
        'about_mission_desc_2' => [ 'Mission paragraph 2', 'Founded with the vision of transforming how people interact with technology, we combine local expertise with global standards to deliver solutions that truly matter.', 'textarea' ],
        'about_mission_button' => [ 'Mission button text', 'Our Services' ],
        'about_values_label' => [ 'Values label', 'OUR VALUES' ],
        'about_values_title' => [ 'Values title', 'What Drives Us Forward' ],
        'about_workflow_label' => [ 'Workflow label', 'OUR WORKFLOW' ],
        'about_workflow_title' => [ 'Workflow title', 'Our Proven Tech Process' ],
        'about_quality_label' => [ 'Quality card label', 'IT EQUIPMENT ETHIOPIA' ],
        'about_quality_badge' => [ 'Quality card badge', 'Trusted & Verified' ],
        'about_quality_title' => [ 'Quality card title', 'Reliable Technology & Flexible Credit Options' ],
        'about_quality_desc' => [ 'Quality card description', 'Looking for reliable IT equipment in Ethiopia? We specialize in high-quality laptops, desktops, and technology solutions for individuals and businesses. We are committed to delivering affordable, trusted, and efficient technology solutions that help you work smarter and grow faster.', 'textarea' ],
        'about_quality_1_title' => [ 'Quality benefit 1 title', 'Flexible Credit Installments' ],
        'about_quality_1_desc' => [ 'Quality benefit 1 description', 'Ease your purchase with credit payment options offering up to 4 months installment plans.', 'textarea' ],
        'about_quality_2_title' => [ 'Quality benefit 2 title', 'Support & After-Sales Service' ],
        'about_quality_2_desc' => [ 'Quality benefit 2 description', 'Includes expert professional technical support and dependable after-sales maintenance.', 'textarea' ],
        'about_quality_3_title' => [ 'Quality benefit 3 title', 'Affordable & Efficient Solutions' ],
        'about_quality_3_desc' => [ 'Quality benefit 3 description', 'High-quality laptops and desktops tailored to help individuals and businesses grow faster.', 'textarea' ],
    ];
    $about_values = [
        [ 'Innovation', 'We continuously explore new technologies to build products that solve real-world problems in the Ethiopian market and beyond.' ],
        [ 'Community Impact', 'Our educational apps and affordable IT solutions are designed to uplift communities and bridge the digital divide.' ],
        [ 'Excellence', 'We hold ourselves to the highest standards in every product we ship, every service we deliver, and every client we serve.' ],
    ];
    $about_steps = [
        [ 'Consultation & Blueprinting', 'We sit down with you to map out workflows, define exact hardware specifications, or architect custom software blueprints tailored to your business needs.' ],
        [ 'High-Fidelity Integration', 'Our experienced developers build state-of-the-art apps, while our supply chain team procures and configures top-tier, enterprise-grade IT systems.' ],
        [ 'Rigorous Quality Assurance', 'Every piece of IT equipment undergoes stress-testing, and every software build is tested for security and scalability to ensure absolute reliability.' ],
    ];
    foreach ( $about_values as $i => $default ) { $n=$i+1; $about_fields["about_value_{$n}_title"]=["Value {$n} title",$default[0]]; $about_fields["about_value_{$n}_desc"]=["Value {$n} description",$default[1],'textarea']; }
    foreach ( $about_steps as $i => $default ) { $n=$i+1; $about_fields["about_step_{$n}_title"]=["Workflow step {$n} title",$default[0]]; $about_fields["about_step_{$n}_desc"]=["Workflow step {$n} description",$default[1],'textarea']; }
    datascience_add_manager_fields( $wp_customize, 'datascience_about_page', $about_fields );

    // ----- Services Page -----
    $wp_customize->add_section( 'datascience_services_page', [
        'title' => __( 'Services Page', 'datascience' ), 'panel' => 'datascience_site_manager', 'priority' => 44,
    ] );
    $service_fields = [
        'services_hero_title' => [ 'Hero title', 'Technology Services Built Around Your Goals' ],
        'services_hero_desc' => [ 'Hero description', 'From strategy and software to equipment, integration, and support, we deliver practical technology that moves organizations forward.', 'textarea' ],
        'services_intro_label' => [ 'Introduction label', 'END-TO-END CAPABILITY' ],
        'services_intro_title' => [ 'Introduction title', 'One Technology Partner, Every Stage Covered' ],
        'services_intro_desc' => [ 'Introduction description', 'Our team combines local market understanding, reliable engineering, and responsive support to take projects from planning through launch and long-term improvement.', 'textarea' ],
        'services_process_label' => [ 'Process label', 'HOW WE DELIVER' ],
        'services_process_title' => [ 'Process title', 'Clear, Collaborative, Accountable' ],
        'services_process_desc' => [ 'Process description', 'A straightforward delivery model keeps priorities visible, reduces risk, and gives you confidence at every milestone.', 'textarea' ],
        'services_cta_title' => [ 'CTA title', 'Ready to Move Your Technology Forward?' ],
        'services_cta_desc' => [ 'CTA description', 'Tell us what you need. We will recommend a practical path, the right tools, and a clear next step.', 'textarea' ],
        'services_cta_button' => [ 'CTA button text', 'Start a Conversation' ],
    ];
    $services = [
        [ 'Custom Software Development', 'Secure web, mobile, and business applications designed around your workflows and ready to scale.' ],
        [ 'IT Equipment & Accessories', 'Computers, printers, networking equipment, peripherals, configuration, and dependable delivery.' ],
        [ 'Educational Applications', 'Accessible learning platforms with curriculum-aligned experiences, offline capability, and local-language support.' ],
        [ 'IT Consulting & Support', 'Technology planning, infrastructure reviews, security guidance, maintenance, and responsive technical support.' ],
        [ 'System Integration', 'Connected platforms, clean data migration, workflow automation, and a reliable single source of truth.' ],
        [ 'Training & Workshops', 'Practical team training covering digital tools, cybersecurity, systems adoption, and digital literacy.' ],
    ];
    foreach ( $services as $i => $default ) { $n=$i+1; $service_fields["service_{$n}_title"]=["Service {$n} title",$default[0]]; $service_fields["service_{$n}_desc"]=["Service {$n} description",$default[1],'textarea']; }
    for ( $i=1; $i<=3; $i++ ) { $titles=[1=>'Discover & Plan',2=>'Build & Configure',3=>'Launch & Support']; $descs=[1=>'We clarify goals, users, constraints, timing, and success measures before recommending a solution.',2=>'Specialists implement, configure, test, and document the solution with regular progress updates.',3=>'We deploy carefully, train your team, measure results, and remain available after launch.']; $service_fields["services_step_{$i}_title"]=["Process step {$i} title",$titles[$i]]; $service_fields["services_step_{$i}_desc"]=["Process step {$i} description",$descs[$i],'textarea']; }
    datascience_add_manager_fields( $wp_customize, 'datascience_services_page', $service_fields );

    // ----- Accessories Page -----
    $wp_customize->add_section( 'datascience_accessories_page', [
        'title' => __( 'Accessories Page', 'datascience' ), 'panel' => 'datascience_site_manager', 'priority' => 45,
    ] );
    datascience_add_manager_fields( $wp_customize, 'datascience_accessories_page', [
        'accessories_hero_label' => [ 'Hero label', 'ACCESSORIES & PERIPHERALS' ],
        'accessories_hero_title' => [ 'Hero title', 'Complete Your Technology Setup' ],
        'accessories_hero_desc' => [ 'Hero description', 'Reliable printers, mice, keyboards, monitors, storage, networking equipment, cables, and adapters—selected for compatibility and dependable everyday performance.', 'textarea' ],
        'accessories_intro_label' => [ 'Introduction label', 'SHOP WITH CONFIDENCE' ],
        'accessories_intro_title' => [ 'Introduction title', 'The Right Accessories, Without the Guesswork' ],
        'accessories_intro_desc' => [ 'Introduction description', 'Browse practical accessories for offices, schools, businesses, and home users. Our team can help confirm compatibility before you order.', 'textarea' ],
        'accessories_benefit_1_title' => [ 'Benefit 1 title', 'Compatibility Checked' ],
        'accessories_benefit_1_desc' => [ 'Benefit 1 description', 'We help match accessories to your existing devices and operating environment.', 'textarea' ],
        'accessories_benefit_2_title' => [ 'Benefit 2 title', 'Trusted Selection' ],
        'accessories_benefit_2_desc' => [ 'Benefit 2 description', 'Products are selected for usability, value, and dependable performance.', 'textarea' ],
        'accessories_benefit_3_title' => [ 'Benefit 3 title', 'Business Support' ],
        'accessories_benefit_3_desc' => [ 'Benefit 3 description', 'Get sourcing help for quantities, mixed requirements, delivery, and setup.', 'textarea' ],
        'accessories_products_title' => [ 'Products heading', 'Browse Accessories' ],
        'accessories_empty_text' => [ 'Empty-catalog message', 'Accessories are being added now. Contact us and we will help source exactly what you need.', 'textarea' ],
        'accessories_cta_title' => [ 'CTA title', 'Need Help Finding a Specific Accessory?' ],
        'accessories_cta_desc' => [ 'CTA description', 'Tell us your device model, quantity, and requirements. We will confirm compatibility and availability.', 'textarea' ],
        'accessories_cta_button' => [ 'CTA button text', 'Ask Our Team' ],
    ] );

    // ----- Contact and FAQ Pages -----
    $wp_customize->add_section( 'datascience_contact_page', [ 'title'=>__( 'Contact Page Text', 'datascience' ), 'panel'=>'datascience_site_manager', 'priority'=>46 ] );
    datascience_add_manager_fields( $wp_customize, 'datascience_contact_page', [
        'contact_hero_title'=>['Hero title','Contact Us'], 'contact_hero_desc'=>['Hero description','Have a question or want to work together? We would love to hear from you.','textarea'],
        'contact_form_title'=>['Form title','Send a Message'], 'contact_form_desc'=>['Form description','Fill out the form and we will get back to you within 24 hours.','textarea'],
        'contact_form_button'=>['Form button','Send Message'], 'contact_info_title'=>['Contact information title','Get in Touch'],
        'contact_info_desc'=>['Contact information description','Whether you need IT equipment, custom software, or technical support, we are here to help.','textarea'],
        'contact_address_title'=>['Address card title','Visit Our Office'], 'contact_phone_title'=>['Phone card title','Call Us'], 'contact_email_title'=>['Email card title','Email Us'],
        'contact_hours_title'=>['Business hours title','Business Hours'], 'contact_hours_weekdays'=>['Weekday hours','Monday – Friday: 8:30 AM – 5:30 PM'],
        'contact_hours_saturday'=>['Saturday hours','Saturday: 9:00 AM – 1:00 PM'], 'contact_hours_sunday'=>['Sunday hours','Sunday: Closed'],
    ] );

    $wp_customize->add_section( 'datascience_faq_page', [ 'title'=>__( 'FAQ Page', 'datascience' ), 'panel'=>'datascience_site_manager', 'priority'=>47 ] );
    $faq_fields=[
        'faq_hero_title'=>['Hero title','Frequently Asked Questions'], 'faq_hero_desc'=>['Hero description','Find quick answers to the most common questions about our products and services.','textarea'],
        'faq_cta_title'=>['CTA title','Still Have Questions?'], 'faq_cta_desc'=>['CTA description','Our team is ready to help. Get in touch and we will respond within 24 hours.','textarea'], 'faq_cta_button'=>['CTA button','Contact Us'],
    ];
    $faq_defaults=[
        ['What products does DataScience offer?','DataScience provides custom software development, educational mobile applications, computers, accessories, IT consulting, system integration, and technology training services.'],
        ['Do you ship IT equipment across Ethiopia?','Yes. We deliver IT equipment nationwide. Delivery timing depends on destination, availability, and order size.'],
        ['Can you build custom software for my business?','Absolutely. We build tailored web and mobile applications from requirements gathering through testing, deployment, and support.'],
        ['What brands of IT equipment do you carry?','We supply hardware and accessories from trusted manufacturers, with availability and warranty information confirmed for each order.'],
        ['Do you offer technical support after purchase?','Yes. Support options can include remote assistance, setup, maintenance, and on-site service depending on the product and agreement.'],
        ['Are your educational apps available offline?','Many educational applications are designed with offline access for users in areas with limited connectivity.'],
        ['How can I request a quote for a project?','Use the Contact page, call, or email us. We will clarify your requirements and provide the appropriate next steps.'],
        ['Do you offer payment plans for large orders?','Flexible terms may be available for qualified enterprise and bulk orders. Contact our sales team to discuss your requirements.'],
    ];
    foreach($faq_defaults as $i=>$faq){$n=$i+1;$faq_fields["faq_{$n}_question"]=["FAQ {$n} question",$faq[0]];$faq_fields["faq_{$n}_answer"]=["FAQ {$n} answer",$faq[1],'textarea'];}
    datascience_add_manager_fields($wp_customize,'datascience_faq_page',$faq_fields);

    // ----- Contact Info -----
    $wp_customize->add_section( 'datascience_contact', [
        'title'    => __( 'Contact Info', 'datascience' ),
        'panel'    => 'datascience_site_manager',
        'priority' => 45,
    ] );

    $wp_customize->add_setting( 'contact_address', [
        'default'   => "ሜክሲኮ፣ ኬኬር, ግራውንድ G-29\nAddis Ababa, Mexico, Ke Kare G-29",
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 'contact_address', [
        'label'   => __( 'Address', 'datascience' ),
        'section' => 'datascience_contact',
        'type'    => 'textarea',
    ] );

    $wp_customize->add_setting( 'contact_phone', [
        'default'   => '+251 98 52 78 48',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'contact_phone', [
        'label'   => __( 'Phone', 'datascience' ),
        'section' => 'datascience_contact',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'contact_email', [
        'default'   => 'info@datascience.com',
        'sanitize_callback' => 'sanitize_email',
    ] );
    $wp_customize->add_control( 'contact_email', [
        'label'   => __( 'Email', 'datascience' ),
        'section' => 'datascience_contact',
        'type'    => 'email',
    ] );

    // Social links with defaults
    $social_defaults = [
        'facebook'  => '#',
        'telegram'  => 'https://t.me/datascience_plc',
        'youtube'   => '#',
        'linkedin'  => 'https://www.linkedin.com/in/esubalew-amenu/',
        'tiktok'    => 'https://www.tiktok.com/@datascienceplc?_r=1&_t=ZS-96WBqWe8Ini'
    ];

    foreach ( $social_defaults as $social => $default_url ) {
        $wp_customize->add_setting( "social_{$social}", [
            'default'   => $default_url,
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( "social_{$social}", [
            'label'   => sprintf( __( '%s URL', 'datascience' ), ucfirst( $social ) ),
            'section' => 'datascience_contact',
            'type'    => 'url',
        ] );
    }

    $wp_customize->add_section( 'datascience_footer', [
        'title'    => __( 'Footer', 'datascience' ),
        'panel'    => 'datascience_site_manager',
        'priority' => 90,
    ] );
    $wp_customize->add_setting( 'footer_copyright', [
        'default'           => '2026 DataScience. All rights reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'footer_copyright', [
        'label'   => __( 'Copyright Text (include year)', 'datascience' ),
        'section' => 'datascience_footer',
        'type'    => 'text',
    ] );
}
add_action( 'customize_register', 'datascience_customizer' );

// ============================================
// AJAX: NEWSLETTER SUBSCRIPTION
// ============================================
function datascience_newsletter_subscribe() {
    check_ajax_referer( 'datascience_nonce', 'nonce' );

    $email = sanitize_email( $_POST['email'] ?? '' );

    if ( ! is_email( $email ) ) {
        wp_send_json_error( ['message' => __( 'Please enter a valid email address.', 'datascience' )] );
    }

    // Store email
    $subscribers = get_option( 'datascience_subscribers', [] );
    if ( in_array( $email, $subscribers, true ) ) {
        wp_send_json_error( ['message' => __( 'This email is already subscribed.', 'datascience' )] );
    }

    $subscribers[] = $email;
    update_option( 'datascience_subscribers', $subscribers );

    // Send email notification to admin
    $admin_email = get_option( 'admin_email' );
    $subject     = 'New Newsletter Subscription - DataScience';
    $body        = "A new user has subscribed to the DataScience newsletter.\n\nEmail Address: " . $email . "\n\nDate: " . current_time( 'mysql' );
    $headers     = array('Content-Type: text/plain; charset=UTF-8');
    @wp_mail( $admin_email, $subject, $body, $headers );

    wp_send_json_success( ['message' => __( 'Thank you for subscribing!', 'datascience' )] );
}
add_action( 'wp_ajax_datascience_subscribe', 'datascience_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_datascience_subscribe', 'datascience_newsletter_subscribe' );

// ============================================
// AJAX: CONTACT FORM
// ============================================
function datascience_contact_form() {
    check_ajax_referer( 'datascience_contact_nonce', 'contact_nonce' );

    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
        wp_send_json_error( ['message' => __( 'Please fill in all required fields.', 'datascience' )] );
    }

    // Additional fields for App Order / Equipment Quote Forms
    $app_model     = sanitize_text_field( $_POST['app_model'] ?? '' );
    $product_model = sanitize_text_field( $_POST['product_model'] ?? '' );
    $phone         = sanitize_text_field( $_POST['phone'] ?? '' );
    $timeline      = sanitize_text_field( $_POST['timeline'] ?? '' );
    $subject_val   = sanitize_text_field( $_POST['subject'] ?? '' );

    // Target Email Address
    $to = 'tadesse.amenu32@gmail.com';

    // SMTP friendly "From" header using local domain to pass SPF/DMARC checks
    $host = parse_url( home_url(), PHP_URL_HOST );
    if ( empty( $host ) ) {
        $host = 'datascience.com';
    }
    $from_email = 'no-reply@' . $host;

    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: DataScience Portal <' . $from_email . '>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    ];

    // Determine form context and build customized subject & body
    if ( ! empty( $app_model ) ) {
        $subject = 'App Custom Build Request: ' . $app_model;
        $body = '<h2>New Custom App Order Request</h2>';
        $body .= '<p><strong>Reference App:</strong> ' . esc_html( $app_model ) . '</p>';
        $body .= '<p><strong>Client Name:</strong> ' . esc_html( $name ) . '</p>';
        $body .= '<p><strong>Email Address:</strong> ' . esc_html( $email ) . '</p>';
        if ( ! empty( $phone ) ) {
            $body .= '<p><strong>Phone Number:</strong> ' . esc_html( $phone ) . '</p>';
        }
        if ( ! empty( $timeline ) ) {
            $timeline_text = ( $timeline === '1_month' ) ? 'Within 1 Month' : ( ( $timeline === '3_months' ) ? '1 - 3 Months' : 'Flexible' );
            $body .= '<p><strong>Target Timeline:</strong> ' . esc_html( $timeline_text ) . '</p>';
        }
        $body .= '<p><strong>Scope & Requirements:</strong><br>' . nl2br( esc_html( $message ) ) . '</p>';
    } elseif ( ! empty( $product_model ) ) {
        $subject = 'IT Equipment Quote Request: ' . $product_model;
        $body = '<h2>New IT Equipment Quote Request</h2>';
        $body .= '<p><strong>Equipment Model:</strong> ' . esc_html( $product_model ) . '</p>';
        $body .= '<p><strong>Client Name:</strong> ' . esc_html( $name ) . '</p>';
        $body .= '<p><strong>Email Address:</strong> ' . esc_html( $email ) . '</p>';
        $body .= '<p><strong>Requested Specs/Message:</strong><br>' . nl2br( esc_html( $message ) ) . '</p>';
    } else {
        $display_subject = ! empty( $subject_val ) ? $subject_val : 'General Business Inquiry';
        $subject = 'Contact Inquiry: ' . $display_subject;
        $body = '<h2>New Contact Form Inquiry</h2>';
        $body .= '<p><strong>Client Name:</strong> ' . esc_html( $name ) . '</p>';
        $body .= '<p><strong>Email Address:</strong> ' . esc_html( $email ) . '</p>';
        $body .= '<p><strong>Inquiry Subject:</strong> ' . esc_html( $display_subject ) . '</p>';
        $body .= '<p><strong>Message Detail:</strong><br>' . nl2br( esc_html( $message ) ) . '</p>';
    }

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( ['message' => __( 'Your message has been sent! We\'ll get back to you shortly.', 'datascience' )] );
    } else {
        wp_send_json_error( ['message' => __( 'Failed to send message. Please check your mail configurations or try again.', 'datascience' )] );
    }
}
add_action( 'wp_ajax_datascience_contact', 'datascience_contact_form' );
add_action( 'wp_ajax_nopriv_datascience_contact', 'datascience_contact_form' );

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Get theme option with fallback
 */
function ds_option( $key, $default = '' ) {
    return get_theme_mod( $key, $default );
}

/**
 * Get equipment posts
 */
function ds_get_equipment( $count = -1 ) {
    return get_posts( [
        'post_type'      => 'ds_equipment',
        'posts_per_page' => $count,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    ] );
}

/**
 * Get app posts
 */
function ds_get_apps( $count = -1 ) {
    return get_posts( [
        'post_type'      => 'ds_app',
        'posts_per_page' => $count,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    ] );
}

/**
 * Format Ethiopian Birr price
 */
function ds_format_price( $price ) {
    return number_format( (float) $price, 0, '.', ',' ) . ' ብር';
}

/**
 * SVG Icons helper
 */
function ds_icon( $name, $class = '' ) {
    $icons = [
        'monitor'  => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0H3" /></svg>',
        'cart'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" /></svg>',
        'handshake'=> '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" /></svg>',
        'users'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>',
        'box'      => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>',
        'code'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" /></svg>',
        'award'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0" /></svg>',
        'shield'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>',
        'lock'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>',
        'truck'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>',
        'headset'  => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>',
        'arrow-right' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>',
        'chevron-left' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>',
        'chevron-right' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>',
        'search'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0015.803 15.803z" /></svg>',
        'x'        => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>',
        'location' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>',
        'phone'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>',
        'email'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>',
        'chevron-down' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>',
        'user'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>',
        'paper-plane' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>',
        'chevron-up' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" /></svg>',
    ];

    $svg = $icons[ $name ] ?? '';
    if ( $class ) {
        $svg = str_replace( '<svg ', '<svg class="' . esc_attr( $class ) . '" ', $svg );
    }
    return $svg;
}

// ============================================
// WOOCOMMERCE SUPPORT
// ============================================
if ( function_exists( 'WC' ) ) {
    require_once get_template_directory() . '/inc/woocommerce-support.php';
}

// ============================================
// WALKER NAV
// ============================================
require_once get_template_directory() . '/inc/walker-nav.php';

// ============================================
// REMOVE EMOJI SCRIPTS (PERFORMANCE)
// ============================================
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

// ============================================
// REMOVE JQUERY MIGRATE (PERFORMANCE)
// ============================================
function datascience_remove_jquery_migrate( $scripts ) {
    if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
        $script = $scripts->registered['jquery'];
        if ( $script->deps ) {
            $script->deps = array_diff( $script->deps, ['jquery-migrate'] );
        }
    }
}
add_filter( 'wp_default_scripts', 'datascience_remove_jquery_migrate' );

// ============================================
// EXCERPT LENGTH
// ============================================
function datascience_excerpt_length( $length ) {
    return 18;
}
add_filter( 'excerpt_length', 'datascience_excerpt_length' );

// ============================================
// BODY CLASSES
// ============================================
function datascience_body_classes( $classes ) {
    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }
    return $classes;
}
add_filter( 'body_class', 'datascience_body_classes' );

/**
 * Resolve navigation destinations through WordPress so links work with both
 * plain query-string permalinks and pretty permalinks.
 */
function datascience_page_url( $slug ) {
    $page = get_page_by_path( sanitize_title( $slug ) );
    return $page ? get_permalink( $page ) : home_url( '/' );
}

function datascience_navigation_links() {
    $app_url       = get_post_type_archive_link( 'ds_app' );
    $equipment_url = get_post_type_archive_link( 'ds_equipment' );
    $accessory_url = '';
    $accessory     = get_term_by( 'slug', 'accessories', 'ds_equipment_cat' );
    if ( $accessory && ! is_wp_error( $accessory ) ) {
        $term_link = get_term_link( $accessory );
        if ( ! is_wp_error( $term_link ) ) {
            $accessory_url = $term_link;
        }
    }

    return [
        'Home'         => home_url( '/' ),
        'Apps'         => $app_url ?: add_query_arg( 'post_type', 'ds_app', home_url( '/' ) ),
        'Equipment'    => $equipment_url ?: add_query_arg( 'post_type', 'ds_equipment', home_url( '/' ) ),
        'Accessories'  => $accessory_url ?: add_query_arg( 'ds_equipment_cat', 'accessories', home_url( '/' ) ),
        'About Us'     => datascience_page_url( 'about' ),
        'Our Services' => datascience_page_url( 'services' ),
        'Contact Us'   => datascience_page_url( 'contact' ),
        'FAQ'          => datascience_page_url( 'faq' ),
    ];
}

/** Return whether a managed navigation label represents the current request. */
function datascience_nav_item_is_active( $label ) {
    $accessory_active = false;
    if ( is_tax( 'ds_equipment_cat' ) ) {
        $term = get_queried_object();
        if ( $term instanceof WP_Term ) {
            $accessory = get_term_by( 'slug', 'accessories', 'ds_equipment_cat' );
            $ancestors = get_ancestors( $term->term_id, 'ds_equipment_cat', 'taxonomy' );
            $accessory_active = 'accessories' === $term->slug || ( $accessory instanceof WP_Term && in_array( $accessory->term_id, $ancestors, true ) );
        }
    }

    switch ( $label ) {
        case 'Home':
            return is_front_page();
        case 'Apps':
            return is_post_type_archive( 'ds_app' ) || is_singular( 'ds_app' ) || is_tax( 'ds_app_cat' );
        case 'Accessories':
            return $accessory_active;
        case 'Equipment':
            return ! $accessory_active && ( is_post_type_archive( 'ds_equipment' ) || is_singular( 'ds_equipment' ) || is_tax( 'ds_equipment_cat' ) );
        case 'About Us':
            return is_page( 'about' );
        case 'Our Services':
            return is_page( 'services' );
        case 'Contact Us':
            return is_page( 'contact' );
        case 'FAQ':
            return is_page( 'faq' );
        default:
            return false;
    }
}

/**
 * Repair previously generated custom menu URLs at render time. This avoids
 * stale pretty-permalink URLs when WordPress is configured for plain links.
 */
function datascience_resolve_menu_item_urls( $items, $args ) {
    if ( empty( $args->theme_location ) || ! in_array( $args->theme_location, [ 'primary', 'footer' ], true ) ) {
        return $items;
    }
    $links = datascience_navigation_links();
    foreach ( $items as $item ) {
        $title = wp_strip_all_tags( $item->title );
        if ( isset( $links[ $title ] ) ) {
            $item->url = $links[ $title ];
        }
    }
    return $items;
}
add_filter( 'wp_nav_menu_objects', 'datascience_resolve_menu_item_urls', 10, 2 );

// ============================================
// AUTO-CREATE PAGES ON THEME ACTIVATION
// ============================================
function datascience_create_pages() {
    $pages = [
        'about'    => ['About Us', 'page-about.php'],
        'services' => ['Our Services', 'page-services.php'],
        'contact'  => ['Contact Us', 'page-contact.php'],
        'faq'      => ['FAQ', 'page-faq.php'],
    ];

    foreach ( $pages as $slug => $data ) {
        $existing = get_page_by_path( $slug );
        if ( ! $existing ) {
            wp_insert_post( [
                'post_title'   => $data[0],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
                'page_template'=> $data[1],
            ] );
        }
    }

    // Set homepage to front page display
    $front = get_page_by_path( 'home' );
    if ( ! $front ) {
        $front_id = wp_insert_post( [
            'post_title'  => 'Home',
            'post_name'   => 'home',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ] );
    } else {
        $front_id = $front->ID;
    }
    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $front_id );

    // Create primary menu if it doesn't exist
    $menu_name = 'Primary Menu';
    $menu_exists = wp_get_nav_menu_object( $menu_name );
    if ( ! $menu_exists ) {
        $menu_id = wp_create_nav_menu( $menu_name );
        $menu_pages = datascience_navigation_links();
        $i = 1;
        foreach ( $menu_pages as $title => $url ) {
            wp_update_nav_menu_item( $menu_id, 0, [
                'menu-item-title'     => $title,
                'menu-item-url'       => $url,
                'menu-item-status'    => 'publish',
                'menu-item-type'      => 'custom',
                'menu-item-position'  => $i++,
            ] );
        }
        $locations = get_theme_mod( 'nav_menu_locations' );
        $locations['primary'] = $menu_id;
        $locations['footer']  = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }

    // Insert dummy equipment posts if none exist
    $existing_equipment = get_posts( [ 'post_type' => 'ds_equipment', 'posts_per_page' => 1 ] );
    if ( ! $existing_equipment ) {
        // Create Terms
        wp_insert_term( 'Laptops', 'ds_equipment_cat', [ 'slug' => 'laptops' ] );
        wp_insert_term( 'Accessories', 'ds_equipment_cat', [ 'slug' => 'accessories' ] );

        $dummy_equipment = [
            [
                'title' => 'HP EliteBook 840 G8',
                'specs' => 'Core i5 11th Gen 512GB SSD 8GB RAM 4GB GPU + Bag',
                'price' => '66500',
                'orig'  => '75000',
                'badge' => 'New',
                'cat'   => 'laptops',
            ],
            [
                'title' => 'HP EliteBook 840 G4 Core i7',
                'specs' => '7th Gen 512GB SSD 8GB RAM 4GB GPU + PC Bag',
                'price' => '48500',
                'orig'  => '',
                'badge' => '',
                'cat'   => 'laptops',
            ],
            [
                'title' => 'HP EliteBook 640 Ryzen ULTRA 5',
                'specs' => '13th Gen 512GB SSD 8GB RAM',
                'price' => '99000',
                'orig'  => '115000',
                'badge' => 'Hot',
                'cat'   => 'laptops',
            ],
            [
                'title' => 'HP EliteBook 840 G3 Core i5',
                'specs' => '6th Gen 512GB SSD 8GB RAM 4GB GPU + PC Bag',
                'price' => '47000',
                'orig'  => '',
                'badge' => '',
                'cat'   => 'laptops',
            ],
            [
                'title' => 'HP ProBook 450 G9',
                'specs' => 'Core i7 12th Gen 512GB SSD 16GB RAM + Bag',
                'price' => '85000',
                'orig'  => '92000',
                'badge' => 'Sale',
                'cat'   => 'laptops',
            ]
        ];
        foreach ( $dummy_equipment as $eq ) {
            $pid = wp_insert_post( [
                'post_title'   => $eq['title'],
                'post_status'  => 'publish',
                'post_type'    => 'ds_equipment',
                'post_excerpt' => $eq['specs'],
                'post_content' => 'The premium ' . $eq['title'] . ' is engineered for maximum performance, featuring an ultra-slim design, superior security features, and exceptional battery life to power your professional workflow in modern enterprises.',
            ] );
            if ( $pid ) {
                update_post_meta( $pid, '_ds_price', $eq['price'] );
                update_post_meta( $pid, '_ds_original_price', $eq['orig'] );
                update_post_meta( $pid, '_ds_specs', $eq['specs'] );
                update_post_meta( $pid, '_ds_badge', $eq['badge'] );
                update_post_meta( $pid, '_ds_featured', '1' );
                update_post_meta( $pid, '_ds_buy_url', '#' );
                wp_set_object_terms( $pid, $eq['cat'], 'ds_equipment_cat' );
            }
        }
    }

    // Insert dummy app posts if none exist or if not upgraded to developer profile apps v3
    $existing_apps = get_posts( [ 'post_type' => 'ds_app', 'posts_per_page' => 1 ] );
    $upgraded = get_option( 'datascience_dev_apps_upgraded_v3' );
    if ( ! $existing_apps || ! $upgraded ) {
        // Clear out old default CPT apps to make room for real developer profile apps
        $all_old_apps = get_posts( [ 'post_type' => 'ds_app', 'posts_per_page' => -1 ] );
        if ( ! empty( $all_old_apps ) ) {
            foreach ( $all_old_apps as $old_app ) {
                wp_delete_post( $old_app->ID, true );
            }
        }

        // Create Terms
        wp_insert_term( 'Educational', 'ds_app_cat', [ 'slug' => 'educational' ] );
        wp_insert_term( 'Entertainment', 'ds_app_cat', [ 'slug' => 'entertainment' ] );
        wp_insert_term( 'Enterprise', 'ds_app_cat', [ 'slug' => 'enterprise' ] );

        $real_apps = [
            [
                'title'     => 'የመንጃ ፈቃድ መማሪያ',
                'desc'      => 'Learn to drive in Ethiopia with this beautiful, comprehensive, and interactive Ethiopian Driving License application.',
                'cat'       => 'educational',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.herma.apps.drivertraining&utm_source=chatgpt.com',
                'rating'    => '4.8',
                'downloads' => '500,000+',
                'badge'     => 'Popular',
                'color'     => '#06b6d4',
                'icon'      => 'driving'
            ],
            [
                'title'     => '1-12 Textbooks',
                'desc'      => 'Access all official primary and secondary school curriculum textbooks for Ethiopia, fully readable offline.',
                'cat'       => 'educational',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.herma.apps.textbooks&utm_source=chatgpt.com',
                'rating'    => '4.6',
                'downloads' => '1,000,000+',
                'badge'     => 'Top Free',
                'color'     => '#f97316',
                'icon'      => 'books'
            ],
            [
                'title'     => 'DriveERP - CRM, HR and more',
                'desc'      => 'Modular mobile-first ERP suite providing CRM, bookkeeping, employee clock-in, inventory, and sales intelligence.',
                'cat'       => 'enterprise',
                'play_url'  => 'https://play.google.com/store/apps/details?id=datascience.apps.driveerp&utm_source=chatgpt.com',
                'rating'    => '4.7',
                'downloads' => '10,000+',
                'badge'     => 'Enterprise',
                'color'     => '#2563eb',
                'icon'      => 'erp'
            ],
            [
                'title'     => 'Egg Farm Daily Tracker',
                'desc'      => 'Precision agriculture tool for tracking egg collections, mortality, feed usage, overhead expense rows, and dynamic sales.',
                'cat'       => 'enterprise',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.app.eggfarmdailytracker&utm_source=chatgpt.com',
                'rating'    => '4.6',
                'downloads' => '10,000+',
                'badge'     => 'Productivity',
                'color'     => '#10b981',
                'icon'      => 'farm'
            ],
            [
                'title'     => 'Memory Match',
                'desc'      => 'A gorgeous board game and brain training system to improve recall and visual memory matching through adaptive levels.',
                'cat'       => 'entertainment',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.tadeapp.memorymatch&utm_source=chatgpt.com',
                'rating'    => '4.5',
                'downloads' => '50,000+',
                'badge'     => 'Brain Game',
                'color'     => '#8b5cf6',
                'icon'      => 'game'
            ],
            [
                'title'     => 'CutOpt Studio',
                'desc'      => 'State-of-the-art layout and cutting optimization system for woodworkers, sheet metal engineers, and designers.',
                'cat'       => 'enterprise',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.cutoptstudio.app&utm_source=chatgpt.com',
                'rating'    => '4.4',
                'downloads' => '5,000+',
                'badge'     => 'Industrial',
                'color'     => '#00f2fe',
                'icon'      => 'erp'
            ],
            [
                'title'     => 'Tic Toc Toe Pro',
                'desc'      => 'High-fidelity online and offline board game with visual retro designs, neon overlays, and dynamic CPU difficulty.',
                'cat'       => 'entertainment',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.tadeapp.tictactoepro&utm_source=chatgpt.com',
                'rating'    => '4.3',
                'downloads' => '20,000+',
                'badge'     => 'Casual',
                'color'     => '#ec4899',
                'icon'      => 'game'
            ],
            [
                'title'     => '(India)Textbooks',
                'desc'      => 'Access NCERT and regional Indian board textbooks and classroom study aids offline directly from your phone.',
                'cat'       => 'educational',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.herma.apps.indiatextbooks&utm_source=chatgpt.com',
                'rating'    => '4.5',
                'downloads' => '100,000+',
                'badge'     => 'Academic',
                'color'     => '#14b8a6',
                'icon'      => 'books'
            ],
            [
                'title'     => 'Movies Pro',
                'desc'      => 'Clean stylized hub for tracking reviews, trailer playbacks, meta scores, casting, and multi-network stream listings.',
                'cat'       => 'entertainment',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.herma.apps.movies&utm_source=chatgpt.com',
                'rating'    => '4.2',
                'downloads' => '50,000+',
                'badge'     => 'Entertainment',
                'color'     => '#6366f1',
                'icon'      => 'movie'
            ],
            [
                'title'     => 'College Books',
                'desc'      => 'Digital textbooks, syllabus sheets, and research modules optimized for university and college engineering streams.',
                'cat'       => 'educational',
                'play_url'  => 'https://play.google.com/store/apps/details?id=com.herma.apps.collegebooks&utm_source=chatgpt.com',
                'rating'    => '4.4',
                'downloads' => '50,000+',
                'badge'     => 'University',
                'color'     => '#ef4444',
                'icon'      => 'college'
            ]
        ];

        foreach ( $real_apps as $app ) {
            $pid = wp_insert_post( [
                'post_title'   => $app['title'],
                'post_status'  => 'publish',
                'post_type'    => 'ds_app',
                'post_content' => 'The premium ' . $app['title'] . ' is a professional-grade software product developed by Data S Trading PLC. Built for the modern ecosystem, it combines a responsive layout, native fluidity, offline synchronization capabilities, and robust security protocols. Download the app directly from the Google Play Store to unlock high-performance tools.',
                'post_excerpt' => $app['desc'],
            ] );
            if ( $pid ) {
                update_post_meta( $pid, '_ds_featured', '1' );
                update_post_meta( $pid, '_ds_play_url', $app['play_url'] );
                update_post_meta( $pid, '_ds_downloads', $app['downloads'] );
                update_post_meta( $pid, '_ds_rating', $app['rating'] );
                update_post_meta( $pid, '_ds_badge', $app['badge'] );
                update_post_meta( $pid, '_ds_color', $app['color'] );
                update_post_meta( $pid, '_ds_icon_type', $app['icon'] );
                wp_set_object_terms( $pid, $app['cat'], 'ds_app_cat' );
            }
        }
        update_option( 'datascience_dev_apps_upgraded_v3', '1' );
    }

    // Flush rewrite rules on dynamic creation to ensure CPT URLs function perfectly
    if ( ! get_option( 'datascience_flush_rewrites_done_v3' ) ) {
        flush_rewrite_rules();
        update_option( 'datascience_flush_rewrites_done_v3', '1' );
    }
}
add_action( 'init', 'datascience_create_pages', 20 );

/**
 * Get premium fallback Unsplash images for equipment
 */
function ds_get_equipment_fallback_image( $title ) {
    $title = strtolower( $title );
    if ( strpos( $title, '840 g8' ) !== false ) {
        return 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600&auto=format&fit=crop&q=80';
    }
    if ( strpos( $title, 'g4' ) !== false ) {
        return 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=600&auto=format&fit=crop&q=80';
    }
    if ( strpos( $title, 'ryzen' ) !== false ) {
        return 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?w=600&auto=format&fit=crop&q=80';
    }
    if ( strpos( $title, 'g3' ) !== false ) {
        return 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&auto=format&fit=crop&q=80';
    }
    return 'https://images.unsplash.com/photo-1496181130204-7552cc1454b4?w=600&auto=format&fit=crop&q=80';
}

/**
 * Helper to fetch high-resolution icons dynamically from Google Play Store.
 * Uses <meta property="og:image"> tag and caches response in transient for 7 days.
 */
function ds_get_play_store_icon_url( $play_url ) {
    if ( empty( $play_url ) ) {
        return '';
    }
    
    // Extract package ID parameter 'id'
    $query = parse_url( $play_url, PHP_URL_QUERY );
    if ( empty( $query ) ) {
        return '';
    }
    
    parse_str( $query, $params );
    $package_id = isset( $params['id'] ) ? $params['id'] : '';
    if ( empty( $package_id ) ) {
        return '';
    }
    
    // Check transient cache
    $transient_key = 'ds_play_icon_' . md5( $package_id );
    $cached_url = get_transient( $transient_key );
    if ( $cached_url !== false ) {
        return $cached_url;
    }
    
    // Fetch official play store page using wp_remote_get
    $response = wp_remote_get( $play_url, [ 'timeout' => 8, 'sslverify' => false ] );
    if ( is_wp_error( $response ) ) {
        return '';
    }
    
    $html = wp_remote_retrieve_body( $response );
    if ( empty( $html ) ) {
        return '';
    }
    
    // Look for <meta property="og:image" content="..." />
    if ( preg_match( '/<meta[^>]*property="og:image"[^>]*content="([^"]+)"/', $html, $matches ) ) {
        $icon_url = esc_url_raw( $matches[1] );
        
        // Cache in transient for 7 days
        set_transient( $transient_key, $icon_url, 7 * DAY_IN_SECONDS );
        return $icon_url;
    }
    
    return '';
}

/**
 * Render standard post thumbnail or fall back to local high-res WebP or high-res dynamic Play Store icon or SVG icon
 */
function ds_get_app_card_icon_html( $post_id ) {
    $title = trim( get_the_title( $post_id ) );
    
    // Map of title to exact WebP filename in assets/images
    $img_map = [
        'የመንጃ ፈቃድ መማሪያ' => 'driving-license.webp',
        '1-12 Textbooks' => '1-12 Textbooks.webp',
        'DriveERP - CRM, HR and more' => 'DriveERP - CRM, HR and more.webp',
        'Egg Farm Daily Tracker' => 'Egg Farm Daily Tracker.webp',
        'Memory Match' => 'memorymatch.webp',
        'CutOpt Studio' => 'CutOpt Studio.webp',
        'Tic Toc Toe Pro' => 'Tic Toc Toe Pro.webp',
        '(India)Textbooks' => '(India)Textbooks.webp',
        'Movies Pro' => 'Movies Pro.webp',
        'College Books' => 'College Books.webp'
    ];
    
    $theme_uri = get_template_directory_uri();
    
    if ( isset( $img_map[$title] ) ) {
        $filename = $img_map[$title];
        $img_url = $theme_uri . '/assets/images/' . $filename;
        return '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $title ) . '" class="equipment-card__img" style="width:100%; height:100%; object-fit:cover; display:block;" loading="lazy" />';
    }
    
    $play_url = get_post_meta( $post_id, '_ds_play_url', true );
    $icon_type = get_post_meta( $post_id, '_ds_icon_type', true );
    $color     = get_post_meta( $post_id, '_ds_color', true ) ?: '#06b6d4';
    
    if ( has_post_thumbnail( $post_id ) ) {
        return get_the_post_thumbnail( $post_id, 'app-icon', [ 'alt' => $title, 'class' => 'equipment-card__img', 'style' => 'width:100%; height:100%; object-fit:cover; display:block;' ] );
    }
    
    // Try to get Google Play high-res icon
    $play_icon = ds_get_play_store_icon_url( $play_url );
    if ( ! empty( $play_icon ) ) {
        return '<img src="' . esc_url( $play_icon ) . '" alt="' . esc_attr( $title ) . '" class="equipment-card__img" style="width:100%; height:100%; object-fit:cover; display:block;" loading="lazy" />';
    }
    
    // Graceful offline fallback to beautiful custom themed SVG
    ob_start();
    ds_render_app_svg_icon( $icon_type, $color );
    return ob_get_clean();
}

/**
 * Render gorgeous custom glowing app-specific SVG icons
 */
function ds_render_app_svg_icon( $type, $color = '#06b6d4' ) {
    $bg = 'rgba(' . hexdec(substr($color, 1, 2)) . ', ' . hexdec(substr($color, 3, 2)) . ', ' . hexdec(substr($color, 5, 2)) . ', 0.08)';
    $icons = [
        'driving' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22a10 10 0 100-20 10 10 0 000 20z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V12L16 14" /><circle cx="12" cy="12" r="3" /></svg>',
        'books'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>',
        'erp'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>',
        'farm'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707-.707m0-12.728l.707.707m12.728 12.728l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" /></svg>',
        'movie'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" /></svg>',
        'college' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7" /></svg>',
        'game'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5v2m0 4v2m0 4v2M3 12h18M3 6h18m-18 12h18" /></svg>',
    ];
    
    $svg = isset($icons[$type]) ? $icons[$type] : $icons['books'];
    $svg = str_replace('<svg ', '<svg width="32" height="32" style="color: ' . $color . '; display:block;" ', $svg);
    echo '<div style="width:64px; height:64px; border-radius:18px; display:flex; align-items:center; justify-content:center; background:' . $bg . '; color:' . $color . '; border: 1px solid rgba(' . hexdec(substr($color, 1, 2)) . ', ' . hexdec(substr($color, 3, 2)) . ', ' . hexdec(substr($color, 5, 2)) . ', 0.15); box-shadow: 0 8px 16px rgba(' . hexdec(substr($color, 1, 2)) . ', ' . hexdec(substr($color, 3, 2)) . ', ' . hexdec(substr($color, 5, 2)) . ', 0.1);">' . $svg . '</div>';
}

/**
 * Parses raw specs strings (e.g. "Core i5 11th Gen 512GB SSD 8GB RAM 4GB GPU + Bag") into structured array
 */
function ds_parse_equipment_specs( $specs_string ) {
    $parsed = [
        'cpu' => '',
        'ram' => '',
        'storage' => '',
        'gpu' => '',
        'accessories' => '',
    ];

    if ( empty( $specs_string ) ) {
        return $parsed;
    }

    // Identify CPU
    if ( preg_match( '/(Core\s+i[3579]|Ryzen\s+ULTRA\s+\d+|Ryzen\s+[3579])/i', $specs_string, $matches ) ) {
        $parsed['cpu'] = $matches[1];
    } elseif ( preg_match( '/(\d+(st|nd|rd|th)\s+Gen)/i', $specs_string, $matches ) ) {
        $parsed['cpu'] = $matches[1];
    }

    // Identify RAM
    if ( preg_match( '/(\d+\s*GB\s*RAM)/i', $specs_string, $matches ) ) {
        $parsed['ram'] = $matches[1];
    } elseif ( preg_match( '/(RAM\s*\d+\s*GB)/i', $specs_string, $matches ) ) {
        $parsed['ram'] = str_replace('RAM', '', $matches[0]) . ' RAM';
    }

    // Identify Storage
    if ( preg_match( '/(\d+\s*(GB|TB)\s*(SSD|HDD))/i', $specs_string, $matches ) ) {
        $parsed['storage'] = $matches[1];
    }

    // Identify GPU
    if ( preg_match( '/(\d+\s*GB\s*GPU)/i', $specs_string, $matches ) ) {
        $parsed['gpu'] = $matches[1];
    }

    // Identify Accessories (everything after the + sign)
    if ( strpos( $specs_string, '+' ) !== false ) {
        $parts = explode( '+', $specs_string );
        $parsed['accessories'] = trim( end( $parts ) );
    }

    // Fill in generation if CPU is i5/i7 and Gen is also in the string
    if ( ! empty( $parsed['cpu'] ) && preg_match( '/(\d+(st|nd|rd|th)\s+Gen)/i', $specs_string, $matches ) ) {
        if ( strpos( $parsed['cpu'], $matches[1] ) === false ) {
            $parsed['cpu'] .= ' (' . $matches[1] . ')';
        }
    }

    return $parsed;
}

/**
 * Render structured specs badges with hardware vectors
 */
function ds_render_equipment_specs_badges( $specs_string, $post_id = null ) {
    $parsed = ds_parse_equipment_specs( $specs_string );
    $include_bag = $post_id ? get_post_meta( $post_id, '_ds_include_bag', true ) : '';
    
    echo '<div class="eq-specs-badges" style="display:flex; flex-wrap:wrap; gap:8px; margin:16px 0;">';
    
    if ( ! empty( $parsed['cpu'] ) ) {
        echo '<span class="eq-spec-badge eq-spec-badge--cpu" title="Processor" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#3b82f6; background:rgba(59,130,246,0.06); border:1px solid rgba(59,130,246,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
             '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="15" x2="23" y2="15"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="15" x2="4" y2="15"></line></svg>' . 
             esc_html( $parsed['cpu'] ) . '</span>';
    }
    
    if ( ! empty( $parsed['ram'] ) ) {
        echo '<span class="eq-spec-badge eq-spec-badge--ram" title="Memory" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#8b5cf6; background:rgba(139,92,246,0.06); border:1px solid rgba(139,92,246,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
             '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M6 19h12V5H6v14z"></path><path d="M10 5v4M14 5v4M10 15v4M14 15v4M6 9h12M6 15h12"></path></svg>' . 
             esc_html( $parsed['ram'] ) . '</span>';
    }
    
    if ( ! empty( $parsed['storage'] ) ) {
        echo '<span class="eq-spec-badge eq-spec-badge--storage" title="Storage" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#10b981; background:rgba(16,185,129,0.06); border:1px solid rgba(16,185,129,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
             '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect><rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="6" y1="18" x2="6.01" y2="18"></line></svg>' . 
             esc_html( $parsed['storage'] ) . '</span>';
    }
    
    if ( ! empty( $parsed['gpu'] ) ) {
        echo '<span class="eq-spec-badge eq-spec-badge--gpu" title="Graphics" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#f59e0b; background:rgba(245,158,11,0.06); border:1px solid rgba(245,158,11,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
             '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><rect x="2" y="7" width="20" height="10" rx="2" ry="2"></rect><path d="M6 17v2M10 17v2M14 17v2M18 17v2M2 10h20M7 10v4M11 10v4M15 10v4M19 10v4"></path></svg>' . 
             esc_html( $parsed['gpu'] ) . '</span>';
    }
    
    // Laptop Bag Badge (Pink/Rose style)
    if ( $include_bag === '1' || strpos( strtolower( $specs_string ), 'bag' ) !== false ) {
        echo '<span class="eq-spec-badge eq-spec-badge--bag" title="Accessories Included" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#ec4899; background:rgba(236,72,153,0.06); border:1px solid rgba(236,72,153,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
             '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M4 19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v10z"></path><path d="M9 7V5a3 3 0 0 1 6 0v2"></path></svg>' . 
             'Laptop Bag</span>';
    }
    
    echo '</div>';
    
    $acc = ! empty( $parsed['accessories'] ) ? $parsed['accessories'] : '';
    if ( $include_bag === '1' || strpos( strtolower( $specs_string ), 'bag' ) !== false ) {
        if ( empty( $acc ) ) {
            $acc = 'Complimentary Heavy-Duty Laptop Bag';
        } else if ( stripos( $acc, 'bag' ) === false ) {
            $acc = 'Complimentary Heavy-Duty Laptop Bag, ' . $acc;
        }
    }
    
    if ( ! empty( $acc ) ) {
        echo '<div class="eq-accessories-wrap" style="display:flex; align-items:center; gap:6px; font-size:12.5px; color:#4b5563; background:#f3f4f6; border-radius:6px; padding:6px 12px; margin-top:8px; border: 1px solid rgba(0,0,0,0.03);">';
        echo '<span class="eq-accessories-label" style="font-weight:700; color:#1f2937;">' . __( 'Included:', 'datascience' ) . '</span>';
        echo '<span class="eq-accessories-value" style="font-weight:500;">' . esc_html( $acc ) . '</span>';
        echo '</div>';
    }
}

/**
 * Render structured spec badges for Apps with symmetric visual styling
 */
function ds_render_app_specs_badges( $app_id, $fallback = null ) {
    if ( $fallback ) {
        $cat = isset( $fallback['category'] ) ? $fallback['category'] : 'Utility';
        $rating = isset( $fallback['rating'] ) ? $fallback['rating'] : '4.8';
        $platform = isset( $fallback['platform'] ) ? $fallback['platform'] : 'Android';
        $license = isset( $fallback['license'] ) ? $fallback['license'] : 'Free';
    } else {
        $categories = wp_get_post_terms( $app_id, 'ds_app_cat' );
        $cat = ! empty( $categories ) ? $categories[0]->name : 'Application';
        $rating = get_post_meta( $app_id, '_ds_rating', true ) ?: '4.8';
        $platform = get_post_meta( $app_id, '_ds_platform', true ) ?: 'Android';
        $license = get_post_meta( $app_id, '_ds_license', true ) ?: 'Free';
    }

    // Standardize platform text and remove iOS reference
    if ( strtolower( trim( $platform ) ) === 'android & ios' ) {
        $platform = 'Android';
    }
    // Standardize license text and remove Pro Version reference
    if ( strtolower( trim( $license ) ) === 'free / pro version' ) {
        $license = 'Free';
    }

    echo '<div class="eq-specs-badges" style="display:flex; flex-wrap:wrap; gap:8px; margin:16px 0;">';
    
    // Category Badge (Amber/Orange)
    echo '<span class="eq-spec-badge eq-spec-badge--cpu" title="Category" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#f59e0b; background:rgba(245,158,11,0.06); border:1px solid rgba(245,158,11,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
         '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>' . 
         esc_html( $cat ) . '</span>';
         
    // Rating Badge (Yellow)
    echo '<span class="eq-spec-badge eq-spec-badge--ram" title="Rating" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#eab308; background:rgba(234,179,8,0.06); border:1px solid rgba(234,179,8,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
         '<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" stroke="none" style="flex-shrink:0; color:#eab308; vertical-align:middle; margin-top:-2px;"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>' . 
         esc_html( $rating ) . ' Rating</span>';
         
    // Platform Badge (Purple)
    echo '<span class="eq-spec-badge eq-spec-badge--storage" title="Platform" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; color:#8b5cf6; background:rgba(139,92,246,0.06); border:1px solid rgba(139,92,246,0.12); padding:4px 10px; border-radius:6px; text-transform:uppercase;">' . 
         '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>' . 
         esc_html( $platform ) . '</span>';
         
    echo '</div>';
    
    // License/Included Metadata Box
    if ( ! empty( $license ) ) {
        echo '<div class="eq-accessories-wrap" style="display:flex; align-items:center; gap:6px; font-size:12.5px; color:#4b5563; background:#f3f4f6; border-radius:6px; padding:6px 12px; margin-top:8px; border: 1px solid rgba(0,0,0,0.03);">';
        echo '<span class="eq-accessories-label" style="font-weight:700; color:#1f2937;">' . __( 'Included:', 'datascience' ) . '</span>';
        echo '<span class="eq-accessories-value" style="font-weight:500;">' . esc_html( $license ) . '</span>';
        echo '</div>';
    }
}

/**
 * Verify packet size in the dashboard and warn administrators when MailPoet may be affected.
 * Database server configuration is deliberately never mutated by the theme.
 */
function ds_check_mysql_packet_limit() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
        return;
    }
    
    // Ensure helper function is_plugin_active is loaded
    if ( ! function_exists( 'is_plugin_active' ) ) {
        include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
    }
    
    global $wpdb;
    if ( isset( $wpdb ) && method_exists( $wpdb, 'get_var' ) ) {
        $current_limit = (int) $wpdb->get_var( "SELECT @@global.max_allowed_packet" );
        
        // If current global limit is less than 32MB, and MailPoet plugin is active, set display notice option
        if ( $current_limit > 0 && $current_limit < 33554432 && is_plugin_active( 'mailpoet/mailpoet.php' ) ) {
            update_option( 'ds_show_packet_size_notice', 1 );
        } else {
            delete_option( 'ds_show_packet_size_notice' );
        }
    }
}
add_action( 'admin_init', 'ds_check_mysql_packet_limit' );

/**
 * Render a beautiful, premium, bento-styled warning notice if MySQL max_allowed_packet is too small
 */
function ds_render_packet_size_warning_notice() {
    if ( get_option( 'ds_show_packet_size_notice' ) && current_user_can( 'manage_options' ) ) {
        ?>
        <div class="notice notice-warning is-dismissible" style="border-left-color: #ec4899; padding: 16px 20px; border-radius: 12px; margin: 20px 0; background: #fff; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.04); border-left-width: 5px;">
            <div style="display: flex; gap: 12px; align-items: flex-start;">
                <div style="color: #ec4899; font-size: 20px; line-height: 1;">⚠️</div>
                <div style="flex-grow: 1;">
                    <h4 style="margin: 0 0 6px 0; font-size: 14.5px; font-weight: 700; color: #0f172a; letter-spacing: -0.2px;">
                        <?php _e( 'MySQL max_allowed_packet Size Warning (MailPoet Compatibility)', 'datascience' ); ?>
                    </h4>
                    <p style="margin: 0 0 12px 0; font-size: 13.5px; color: #475569; line-height: 1.6;">
                        <?php echo wp_kses_post( __( 'The database packet-size limit is below 32MB. If <strong>MailPoet</strong> reports a <code>max_allowed_packet</code> error, ask your hosting provider or server administrator to increase it. The theme does not change database-server settings.', 'datascience' ) ); ?>
                    </p>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; font-size: 13px; color: #334155; line-height: 1.65;">
                        <span style="font-weight: 700; color: #0f172a; display: block; margin-bottom: 8px; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;"><?php esc_html_e( 'Recommended server configuration:', 'datascience' ); ?></span>
                        <ol style="margin: 0; padding-left: 18px;">
                            <li><?php echo wp_kses_post( __( 'Open the MySQL or MariaDB server configuration with your hosting provider or server administrator.', 'datascience' ) ); ?></li>
                            <li><?php echo wp_kses_post( __( 'Set <code>max_allowed_packet = 64M</code> under the server section.', 'datascience' ) ); ?></li>
                            <li><?php echo wp_kses_post( __( 'Restart the database service and verify the value before retrying MailPoet.', 'datascience' ) ); ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
add_action( 'admin_notices', 'ds_render_packet_size_warning_notice' );

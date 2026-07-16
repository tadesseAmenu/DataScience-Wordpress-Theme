<?php
/**
 * Header Template
 * @package DataScience
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'datascience' ); ?></a>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileOverlay" aria-hidden="true"></div>

<!-- Mobile Nav -->
<nav class="mobile-nav" id="mobileNav" aria-label="Mobile Navigation" aria-hidden="true">
    <div class="mobile-nav-header">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
            <?php if ( has_custom_logo() ) :
                echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, [
                    'class'    => 'custom-logo',
                    'alt'      => get_bloginfo( 'name' ),
                    'loading'  => 'eager',
                    'decoding' => 'async',
                ] );
            else : ?>
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="132" height="32" class="logo-image" style="max-height:32px; width:auto; display:block; object-fit:contain;" />
            <?php endif; ?>
        </a>
        <button type="button" class="mobile-nav-close" id="mobileNavClose" aria-label="Close menu">
            <?php echo ds_icon( 'x' ); ?>
        </button>
    </div>
    <div class="mobile-nav-links">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new DataScience_Walker_Nav(),
            'fallback_cb'    => function() {
                foreach ( datascience_navigation_links() as $label => $url ) {
                    echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
                }
            },
        ] );
        ?>
    </div>
</nav>

<!-- HEADER -->
<header id="site-header" role="banner">
    <div class="container">
        <div class="header-inner">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' Home' ); ?>">
                <?php if ( has_custom_logo() ) :
                    echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, [
                        'class'    => 'custom-logo',
                        'alt'      => get_bloginfo( 'name' ),
                        'loading'  => 'eager',
                        'decoding' => 'async',
                    ] );
                else : ?>
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="144" height="36" class="logo-image" style="max-height:36px; width:auto; display:block; object-fit:contain;" />
                <?php endif; ?>
            </a>

            <!-- Primary Navigation -->
            <nav class="primary-nav" role="navigation" aria-label="Primary Navigation">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'nav-menu',
                    'walker'         => new DataScience_Walker_Nav(),
                    'fallback_cb'    => function() {
                        echo '<ul class="nav-menu">';
                        foreach ( datascience_navigation_links() as $label => $url ) {
                            $active = datascience_nav_item_is_active( $label );
                            $class = $active ? ' class="current-menu-item"' : '';
                            echo '<li' . $class . '><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
                        }
                        echo '</ul>';
                    },
                ] );
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <!-- Mobile Toggle -->
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobileNav">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

        </div>
    </div>
</header>

<main id="main-content" tabindex="-1">

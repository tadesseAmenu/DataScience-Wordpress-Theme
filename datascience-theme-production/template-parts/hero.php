<?php
/**
 * Hero Section Template Part
 * @package DataScience
 */

$hero_title = ds_option('hero_title', 'Smart Technology Solutions for a');
$hero_highlight = ds_option('hero_highlight', 'Better Tomorrow');
$hero_desc = ds_option('hero_desc', 'We deliver smart software, educational apps and reliable IT equipment to empower businesses, students and communities.');
$btn1_text = ds_option('hero_btn1_text', 'Explore Services');
$btn1_url = ds_option('hero_btn1_url', datascience_page_url('services'));
$btn2_text = ds_option('hero_btn2_text', 'Contact Us');
$btn2_url = ds_option('hero_btn2_url', datascience_page_url('contact'));
$hero_image = ds_option('hero_image', '');
?>

<section class="hero-section" id="home" aria-label="Hero">
    <div class="hero-glow hero-glow--blue"></div>
    <div class="hero-glow hero-glow--purple"></div>

    <div class="container">
        <div class="hero-grid">

            <!-- Content -->
            <div class="hero-content animate-on-scroll animate-on-scroll--left">
                <h1 class="hero-title">
                    <?php echo esc_html($hero_title); ?>
                    <span class="highlight"><?php echo esc_html($hero_highlight); ?></span>
                </h1>
                <p class="hero-desc"><?php echo esc_html($hero_desc); ?></p>
                <div class="hero-actions">
                    <a href="<?php echo esc_url($btn1_url); ?>" class="btn btn--primary btn--lg">
                        <?php echo esc_html($btn1_text); ?>
                        <?php echo ds_icon('arrow-right'); ?>
                    </a>
                    <a href="<?php echo esc_url($btn2_url); ?>" class="btn btn--outline btn--lg">
                        <?php echo esc_html($btn2_text); ?>
                        <?php echo ds_icon('arrow-right'); ?>
                    </a>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="hero-image animate-on-scroll animate-on-scroll--right">
                <?php if ($hero_image): ?>
                    <img src="<?php echo esc_url($hero_image); ?>"
                        alt="<?php esc_attr_e('Smart Technology Solutions', 'datascience'); ?>" width="580" height="420"
                        loading="eager" />
                <?php else: ?>
                    <!-- Placeholder SVG that mimics the isometric laptop design -->
                    <svg width="560" height="400" viewBox="0 0 560 400" fill="none" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <!-- Glow backdrop -->
                        <ellipse cx="280" cy="340" rx="180" ry="30" fill="rgba(96,165,250,0.15)" />

                        <!-- Background grid lines -->
                        <g opacity="0.15">
                            <line x1="0" y1="200" x2="560" y2="200" stroke="#60a5fa" stroke-width="0.5" />
                            <line x1="0" y1="240" x2="560" y2="240" stroke="#60a5fa" stroke-width="0.5" />
                            <line x1="0" y1="280" x2="560" y2="280" stroke="#60a5fa" stroke-width="0.5" />
                            <line x1="140" y1="0" x2="140" y2="400" stroke="#60a5fa" stroke-width="0.5" />
                            <line x1="280" y1="0" x2="280" y2="400" stroke="#60a5fa" stroke-width="0.5" />
                            <line x1="420" y1="0" x2="420" y2="400" stroke="#60a5fa" stroke-width="0.5" />
                        </g>

                        <!-- Floating cubes (background) -->
                        <g transform="translate(60, 120)" opacity="0.7">
                            <rect x="0" y="20" width="40" height="40" rx="4" fill="#1a56db" opacity="0.6" />
                            <rect x="0" y="0" width="40" height="20" rx="4" fill="#3b82f6" opacity="0.8" />
                            <rect x="40" y="10" width="20" height="50" rx="4" fill="#1a56db" opacity="0.5" />
                        </g>

                        <g transform="translate(450, 80)" opacity="0.6">
                            <rect x="0" y="15" width="35" height="35" rx="4" fill="#7c3aed" opacity="0.6" />
                            <rect x="0" y="0" width="35" height="15" rx="4" fill="#8b5cf6" opacity="0.8" />
                            <rect x="35" y="8" width="18" height="42" rx="4" fill="#7c3aed" opacity="0.5" />
                        </g>

                        <!-- Laptop base -->
                        <g transform="translate(120, 80)">
                            <!-- Screen -->
                            <rect x="30" y="10" width="260" height="180" rx="10" fill="#0f172a" stroke="#3b82f6"
                                stroke-width="1.5" />
                            <!-- Screen content -->
                            <rect x="40" y="20" width="240" height="160" rx="6" fill="#0d1b3e" />

                            <!-- Chart bars -->
                            <rect x="60" y="100" width="20" height="60" rx="3" fill="#3b82f6" opacity="0.9" />
                            <rect x="90" y="80" width="20" height="80" rx="3" fill="#60a5fa" opacity="0.9" />
                            <rect x="120" y="60" width="20" height="100" rx="3" fill="#3b82f6" opacity="0.9" />
                            <rect x="150" y="90" width="20" height="70" rx="3" fill="#60a5fa" opacity="0.9" />
                            <rect x="180" y="50" width="20" height="110" rx="3" fill="#1d4ed8" opacity="0.9" />
                            <rect x="210" y="70" width="20" height="90" rx="3" fill="#3b82f6" opacity="0.9" />

                            <!-- Line chart overlay -->
                            <polyline points="60,80 90,60 120,40 150,55 180,30 240,50" stroke="#00d4ff" stroke-width="2"
                                fill="none" stroke-linecap="round" />
                            <circle cx="60" cy="80" r="3" fill="#00d4ff" />
                            <circle cx="120" cy="40" r="3" fill="#00d4ff" />
                            <circle cx="180" cy="30" r="3" fill="#00d4ff" />
                            <circle cx="240" cy="50" r="3" fill="#00d4ff" />

                            <!-- Donut chart -->
                            <circle cx="245" cy="50" r="24" fill="none" stroke="#1e40af" stroke-width="8" />
                            <circle cx="245" cy="50" r="24" fill="none" stroke="#60a5fa" stroke-width="8"
                                stroke-dasharray="80 70" stroke-dashoffset="25" />
                            <circle cx="245" cy="50" r="24" fill="none" stroke="#00d4ff" stroke-width="8"
                                stroke-dasharray="30 120" stroke-dashoffset="-55" />

                            <!-- Screen header bar -->
                            <rect x="40" y="20" width="240" height="20" rx="6" fill="#172554" />
                            <circle cx="55" cy="30" r="4" fill="#ef4444" />
                            <circle cx="67" cy="30" r="4" fill="#f59e0b" />
                            <circle cx="79" cy="30" r="4" fill="#22c55e" />
                            <text x="100" y="34" font-size="8" fill="rgba(255,255,255,0.6)" font-family="monospace">Data
                                Analytics Dashboard</text>

                            <!-- Laptop body bottom -->
                            <rect x="10" y="190" width="300" height="18" rx="4" fill="#1e293b" stroke="#3b82f6"
                                stroke-width="1" />
                            <!-- Keyboard hint -->
                            <rect x="80" y="195" width="160" height="8" rx="2" fill="#0f172a" opacity="0.5" />
                            <!-- Trackpad -->
                            <rect x="120" y="196" width="80" height="6" rx="2" fill="#1a56db" opacity="0.3" />
                        </g>

                        <!-- Small floating data cards -->
                        <g transform="translate(380, 140)">
                            <rect width="100" height="60" rx="8" fill="rgba(26,86,219,0.2)" stroke="rgba(96,165,250,0.3)"
                                stroke-width="1" />
                            <text x="10" y="20" font-size="10" fill="#60a5fa" font-family="Inter,sans-serif"
                                font-weight="600">Users</text>
                            <text x="10" y="40" font-size="18" fill="white" font-family="Inter,sans-serif"
                                font-weight="800">100K+</text>
                        </g>

                        <g transform="translate(60, 240)">
                            <rect width="90" height="55" rx="8" fill="rgba(124,58,237,0.2)" stroke="rgba(139,92,246,0.3)"
                                stroke-width="1" />
                            <text x="8" y="18" font-size="9" fill="#a78bfa" font-family="Inter,sans-serif"
                                font-weight="600">Products</text>
                            <text x="8" y="38" font-size="16" fill="white" font-family="Inter,sans-serif"
                                font-weight="800">10+</text>
                        </g>

                        <!-- Animated dot particles -->
                        <circle cx="400" cy="250" r="3" fill="#60a5fa" opacity="0.6" />
                        <circle cx="160" cy="60" r="2" fill="#00d4ff" opacity="0.5" />
                        <circle cx="480" cy="180" r="2.5" fill="#a78bfa" opacity="0.6" />
                        <circle cx="80" cy="340" r="2" fill="#60a5fa" opacity="0.4" />
                    </svg>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

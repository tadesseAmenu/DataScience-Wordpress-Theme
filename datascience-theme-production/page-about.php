<?php
/**
 * Template Name: About Us
 * @package DataScience
 */
get_header();

$about_values = [
    ['shield', ds_option('about_value_1_title', 'Innovation'), ds_option('about_value_1_desc', 'We continuously explore new technologies to build products that solve real-world problems in the Ethiopian market and beyond.')],
    ['users', ds_option('about_value_2_title', 'Community Impact'), ds_option('about_value_2_desc', 'Our educational apps and affordable IT solutions are designed to uplift communities and bridge the digital divide.')],
    ['award', ds_option('about_value_3_title', 'Excellence'), ds_option('about_value_3_desc', 'We hold ourselves to the highest standards in every product we ship, every service we deliver, and every client we serve.')],
];
$about_steps = [
    ['01', ds_option('about_step_1_title', 'Consultation & Blueprinting'), ds_option('about_step_1_desc', 'We sit down with you to map out workflows, define exact hardware specifications, or architect custom software blueprints tailored to your business needs.')],
    ['02', ds_option('about_step_2_title', 'High-Fidelity Integration'), ds_option('about_step_2_desc', 'Our experienced developers build state-of-the-art apps, while our supply chain team procures and configures top-tier, enterprise-grade IT systems.')],
    ['03', ds_option('about_step_3_title', 'Rigorous Quality Assurance'), ds_option('about_step_3_desc', 'Every piece of IT equipment undergoes stress-testing, and every software build is tested for security and scalability to ensure absolute reliability.')],
];
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php echo esc_html( ds_option( 'about_hero_title', 'About DataScience' ) ); ?></h1>
        <p style="color: rgba(255,255,255,0.6); font-size: 16px; max-width: 600px; margin: 0 auto; position: relative; z-index: 1;">
            <?php echo esc_html( ds_option( 'about_hero_desc', 'Empowering businesses, students, and communities through smart technology solutions.' ) ); ?>
        </p>
    </div>
</section>

<div class="page-content">

    <!-- Mission Section -->
    <section class="container animate-on-scroll" style="margin-bottom: var(--section-gap);">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div>
                <span class="section-label"><?php echo esc_html( ds_option( 'about_mission_label', 'OUR MISSION' ) ); ?></span>
                <h2 class="section-title"><?php echo esc_html( ds_option( 'about_mission_title', 'Building a Smarter Future with Technology' ) ); ?></h2>
                <p style="color: var(--text-gray); line-height: 1.8; margin-bottom: 20px;">
                    <?php echo esc_html( ds_option( 'about_mission_desc_1', 'DataScience is an Ethiopian technology company dedicated to delivering innovative software solutions, educational applications, and reliable IT equipment. We bridge the digital divide by making technology accessible and impactful for businesses, educational institutions, and everyday users.' ) ); ?>
                </p>
                <p style="color: var(--text-gray); line-height: 1.8; margin-bottom: 28px;">
                    <?php echo esc_html( ds_option( 'about_mission_desc_2', 'Founded with the vision of transforming how people interact with technology, we combine local expertise with global standards to deliver solutions that truly matter.' ) ); ?>
                </p>
                <a href="<?php echo esc_url( datascience_page_url( 'services' ) ); ?>" class="btn btn--primary"><?php echo esc_html( ds_option( 'about_mission_button', 'Our Services' ) ); ?> <?php echo ds_icon('arrow-right'); ?></a>
            </div>
            <div style="background: linear-gradient(135deg, rgba(37,99,235,0.08) 0%, rgba(6,182,212,0.06) 100%); border-radius: var(--radius-2xl); padding: 48px; text-align: center;">
                <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin: 0 auto;">
                    <circle cx="100" cy="100" r="80" stroke="#2563eb" stroke-width="2" stroke-dasharray="8 4" opacity="0.3"/>
                    <circle cx="100" cy="100" r="50" fill="#2563eb" opacity="0.1"/>
                    <path d="M70 110 L90 90 L110 105 L130 85" stroke="#2563eb" stroke-width="3" fill="none" stroke-linecap="round"/>
                    <circle cx="70" cy="110" r="4" fill="#2563eb"/>
                    <circle cx="90" cy="90" r="4" fill="#2563eb"/>
                    <circle cx="110" cy="105" r="4" fill="#06b6d4"/>
                    <circle cx="130" cy="85" r="4" fill="#f97316"/>
                    <text x="100" y="145" text-anchor="middle" fill="#2563eb" font-size="12" font-weight="600">DataScience</text>
                </svg>
            </div>
        </div>
    </section>

    <!-- Values Grid -->
    <section style="background: var(--light-bg); padding: var(--section-gap) 0;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 48px;" class="animate-on-scroll">
                <span class="section-label"><?php echo esc_html( ds_option( 'about_values_label', 'OUR VALUES' ) ); ?></span>
                <h2 class="section-title"><?php echo esc_html( ds_option( 'about_values_title', 'What Drives Us Forward' ) ); ?></h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px;" class="animate-on-scroll stagger-children">
                <?php
                foreach ( $about_values as $v ) :
                ?>
                <div class="about-value-card">
                    <div style="width: 56px; height: 56px; border-radius: var(--radius-lg); background: transparent; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--primary);">
                        <?php echo ds_icon($v[0]); ?>
                    </div>
                    <h3 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;"><?php echo esc_html( $v[1] ); ?></h3>
                    <p style="font-size: 14px; color: var(--text-gray); line-height: 1.7;"><?php echo esc_html( $v[2] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Process & Client Success Bento Showcase -->
    <section class="process-success-section animate-on-scroll" style="padding: var(--section-gap) 0; background: radial-gradient(120% 120% at 50% 100%, rgba(243, 244, 246, 0.5) 0%, rgba(255, 255, 255, 0) 100%);">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 60px; align-items: center;" class="bento-grid">
                
                <!-- Left: Interactive Timeline -->
                <div class="process-timeline-wrap">
                    <span class="section-label"><?php echo esc_html( ds_option( 'about_workflow_label', 'OUR WORKFLOW' ) ); ?></span>
                    <h2 class="section-title" style="text-align: left; margin-bottom: 30px;"><?php echo esc_html( ds_option( 'about_workflow_title', 'Our Proven Tech Process' ) ); ?></h2>
                    
                    <div class="timeline-steps" style="display: flex; flex-direction: column; gap: 24px;">
                        <?php
                        foreach ( $about_steps as $s ) :
                        ?>
                        <div class="timeline-step" style="display: flex; gap: 20px; align-items: flex-start; padding: 20px; border-radius: var(--radius-lg); background: rgba(255, 255, 255, 0.6); border: 1px solid var(--border); transition: var(--transition);" onmouseover="this.style.background='var(--white)'; this.style.borderColor='rgba(37,99,235,0.2)'; this.style.transform='translateX(6px)'" onmouseout="this.style.background='rgba(255,255,255,0.6)'; this.style.borderColor='var(--border)'; this.style.transform=''">
                            <div class="step-num" style="font-size: 20px; font-weight: 800; color: var(--primary); background: rgba(37, 99, 235, 0.08); padding: 8px 12px; border-radius: var(--radius-md); line-height: 1;"><?php echo esc_html( $s[0] ); ?></div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;"><?php echo esc_html( $s[1] ); ?></h3>
                                <p style="font-size: 13.5px; color: var(--text-gray); line-height: 1.6; margin: 0;"><?php echo esc_html( $s[2] ); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Right: Client Success Glassmorphism Card -->
                <!-- Right: Enterprise Quality & Partners Card -->
                <div class="client-success-wrap" style="position: relative;">
                    <!-- Floating decorative gradient glows -->
                    <div style="position: absolute; top: -40px; right: -40px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(37,99,235,0.12) 0%, rgba(255,255,255,0) 70%); filter: blur(30px); z-index: 1;"></div>
                    <div style="position: absolute; bottom: -50px; left: -30px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(6,182,212,0.1) 0%, rgba(255,255,255,0) 70%); filter: blur(20px); z-index: 1;"></div>
                    
                    <div class="glass-card" style="position: relative; z-index: 2; padding: 40px 36px; border-radius: var(--radius-2xl); background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.08); transition: var(--transition);" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 30px 60px -10px rgba(15, 23, 42, 0.12)';" onmouseout="this.style.transform=''; this.style.boxShadow='0 25px 50px -12px rgba(15, 23, 42, 0.08)';">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                            <span class="section-label" style="background: rgba(37, 99, 235, 0.08); color: var(--primary); border-color: rgba(37, 99, 235, 0.15); margin-bottom: 0;"><?php echo esc_html( ds_option( 'about_quality_label', 'IT EQUIPMENT ETHIOPIA' ) ); ?></span>
                            <span style="font-size: 11px; font-weight: 700; color: var(--emerald); background: rgba(16, 185, 129, 0.08); padding: 4px 10px; border-radius: var(--radius-full); display: flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--emerald); display: inline-block;"></span>
                                <?php echo esc_html( ds_option( 'about_quality_badge', 'Trusted & Verified' ) ); ?>
                            </span>
                        </div>

                        <h3 style="font-size: 25px; font-weight: 800; color: var(--text-dark); margin-bottom: 16px; letter-spacing: -0.5px; line-height: 1.25;">
                            <?php echo esc_html( ds_option( 'about_quality_title', 'Reliable Technology & Flexible Credit Options' ) ); ?>
                        </h3>
                        
                        <p style="font-size: 14.5px; color: var(--text-gray); line-height: 1.7; margin-bottom: 28px;">
                            <?php echo esc_html( ds_option( 'about_quality_desc', 'Looking for reliable IT equipment in Ethiopia? We specialize in high-quality laptops, desktops, and technology solutions for individuals and businesses. We are committed to delivering affordable, trusted, and efficient technology solutions that help you work smarter and grow faster.' ) ); ?>
                        </p>

                        <!-- Sourcing highlights list -->
                        <div style="display: flex; flex-direction: column; gap: 18px; border-top: 1px solid var(--border); padding-top: 24px;">
                            
                            <!-- Installments -->
                            <div style="display: flex; gap: 14px; align-items: flex-start;">
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: rgba(16, 185, 129, 0.08); color: var(--emerald); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="4" width="20" height="16" rx="2" /><line x1="2" y1="10" x2="22" y2="10" /></svg>
                                </div>
                                <div>
                                    <h4 style="font-size: 14.5px; font-weight: 700; color: var(--text-dark); margin: 0 0 3px 0;"><?php echo esc_html( ds_option( 'about_quality_1_title', 'Flexible Credit Installments' ) ); ?></h4>
                                    <p style="font-size: 13px; color: var(--text-gray); margin: 0; line-height: 1.5;"><?php echo esc_html( ds_option( 'about_quality_1_desc', 'Ease your purchase with credit payment options offering up to 4 months installment plans.' ) ); ?></p>
                                </div>
                            </div>

                            <!-- Professional Support -->
                            <div style="display: flex; gap: 14px; align-items: flex-start;">
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: rgba(37, 99, 235, 0.08); color: var(--primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" /></svg>
                                </div>
                                <div>
                                    <h4 style="font-size: 14.5px; font-weight: 700; color: var(--text-dark); margin: 0 0 3px 0;"><?php echo esc_html( ds_option( 'about_quality_2_title', 'Support & After-Sales Service' ) ); ?></h4>
                                    <p style="font-size: 13px; color: var(--text-gray); margin: 0; line-height: 1.5;"><?php echo esc_html( ds_option( 'about_quality_2_desc', 'Includes expert professional technical support and dependable after-sales maintenance.' ) ); ?></p>
                                </div>
                            </div>

                            <!-- Quality & Trust -->
                            <div style="display: flex; gap: 14px; align-items: flex-start;">
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: rgba(6, 182, 212, 0.08); color: var(--cyan); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /></svg>
                                </div>
                                <div>
                                    <h4 style="font-size: 14.5px; font-weight: 700; color: var(--text-dark); margin: 0 0 3px 0;"><?php echo esc_html( ds_option( 'about_quality_3_title', 'Affordable & Efficient Solutions' ) ); ?></h4>
                                    <p style="font-size: 13px; color: var(--text-gray); margin: 0; line-height: 1.5;"><?php echo esc_html( ds_option( 'about_quality_3_desc', 'High-quality laptops and desktops tailored to help individuals and businesses grow faster.' ) ); ?></p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>

<?php
/**
 * Template Name: Our Services
 * @package DataScience
 */
get_header();

$services = [
    ['code', ds_option('service_1_title', 'Custom Software Development'), ds_option('service_1_desc', 'Secure web, mobile, and business applications designed around your workflows and ready to scale.'), '#2563eb'],
    ['monitor', ds_option('service_2_title', 'IT Equipment & Accessories'), ds_option('service_2_desc', 'Computers, printers, networking equipment, peripherals, configuration, and dependable delivery.'), '#06b6d4'],
    ['handshake', ds_option('service_3_title', 'Educational Applications'), ds_option('service_3_desc', 'Accessible learning platforms with curriculum-aligned experiences, offline capability, and local-language support.'), '#f97316'],
    ['shield', ds_option('service_4_title', 'IT Consulting & Support'), ds_option('service_4_desc', 'Technology planning, infrastructure reviews, security guidance, maintenance, and responsive technical support.'), '#7c3aed'],
    ['truck', ds_option('service_5_title', 'System Integration'), ds_option('service_5_desc', 'Connected platforms, clean data migration, workflow automation, and a reliable single source of truth.'), '#10b981'],
    ['award', ds_option('service_6_title', 'Training & Workshops'), ds_option('service_6_desc', 'Practical team training covering digital tools, cybersecurity, systems adoption, and digital literacy.'), '#f43f5e'],
];
$steps = [];
for ($i=1; $i<=3; $i++) {
    $titles=[1=>'Discover & Plan',2=>'Build & Configure',3=>'Launch & Support'];
    $descs=[1=>'We clarify goals, users, constraints, timing, and success measures before recommending a solution.',2=>'Specialists implement, configure, test, and document the solution with regular progress updates.',3=>'We deploy carefully, train your team, measure results, and remain available after launch.'];
    $steps[]=[sprintf('%02d',$i),ds_option("services_step_{$i}_title",$titles[$i]),ds_option("services_step_{$i}_desc",$descs[$i])];
}
?>

<section class="page-hero services-page-hero">
    <div class="container">
        <span class="section-label services-hero-label"><?php echo esc_html(ds_option('services_intro_label','END-TO-END CAPABILITY')); ?></span>
        <h1 class="page-hero__title"><?php echo esc_html(ds_option('services_hero_title','Technology Services Built Around Your Goals')); ?></h1>
        <p class="services-hero-copy"><?php echo esc_html(ds_option('services_hero_desc','From strategy and software to equipment, integration, and support, we deliver practical technology that moves organizations forward.')); ?></p>
    </div>
</section>

<div class="services-page-content">
    <section class="services-intro-section">
        <div class="container services-intro-grid animate-on-scroll">
            <div>
                <span class="section-label"><?php echo esc_html(ds_option('services_intro_label','END-TO-END CAPABILITY')); ?></span>
                <h2 class="section-title"><?php echo esc_html(ds_option('services_intro_title','One Technology Partner, Every Stage Covered')); ?></h2>
            </div>
            <p><?php echo esc_html(ds_option('services_intro_desc','Our team combines local market understanding, reliable engineering, and responsive support to take projects from planning through launch and long-term improvement.')); ?></p>
        </div>
    </section>

    <section class="services-offerings-section">
        <div class="container">
            <div class="services-offerings-grid stagger-children">
                <?php foreach ($services as $index => $service): ?>
                    <article class="service-offering-card animate-on-scroll" style="--service-accent:<?php echo esc_attr($service[3]); ?>">
                        <div class="service-offering-number"><?php echo esc_html(sprintf('%02d',$index+1)); ?></div>
                        <div class="service-offering-icon"><?php echo ds_icon($service[0]); ?></div>
                        <h3><?php echo esc_html($service[1]); ?></h3>
                        <p><?php echo esc_html($service[2]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="services-process-section">
        <div class="container">
            <div class="services-process-heading animate-on-scroll">
                <span class="section-label"><?php echo esc_html(ds_option('services_process_label','HOW WE DELIVER')); ?></span>
                <h2 class="section-title"><?php echo esc_html(ds_option('services_process_title','Clear, Collaborative, Accountable')); ?></h2>
                <p><?php echo esc_html(ds_option('services_process_desc','A straightforward delivery model keeps priorities visible, reduces risk, and gives you confidence at every milestone.')); ?></p>
            </div>
            <div class="services-process-grid stagger-children">
                <?php foreach ($steps as $step): ?>
                    <article class="services-process-card animate-on-scroll">
                        <span><?php echo esc_html($step[0]); ?></span>
                        <h3><?php echo esc_html($step[1]); ?></h3>
                        <p><?php echo esc_html($step[2]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="services-final-cta">
        <div class="container services-final-cta__inner animate-on-scroll">
            <div>
                <h2><?php echo esc_html(ds_option('services_cta_title','Ready to Move Your Technology Forward?')); ?></h2>
                <p><?php echo esc_html(ds_option('services_cta_desc','Tell us what you need. We will recommend a practical path, the right tools, and a clear next step.')); ?></p>
            </div>
            <a href="<?php echo esc_url(datascience_page_url('contact')); ?>" class="btn btn--primary btn--lg"><?php echo esc_html(ds_option('services_cta_button','Start a Conversation')); ?> <?php echo ds_icon('arrow-right'); ?></a>
        </div>
    </section>
</div>

<?php get_footer(); ?>

<?php
/**
 * Template Name: FAQ
 * @package DataScience
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php echo esc_html(ds_option('faq_hero_title','Frequently Asked Questions')); ?></h1>
        <p style="color: rgba(255,255,255,0.6); font-size: 16px; max-width: 560px; margin: 0 auto; position: relative; z-index: 1;">
            <?php echo esc_html(ds_option('faq_hero_desc','Find quick answers to the most common questions about our products and services.')); ?>
        </p>
    </div>
</section>

<div class="page-content">
    <div class="container" style="max-width: 800px;">

        <?php
        $faq_defaults = [
            ['What products does DataScience offer?', 'DataScience provides custom software development, educational mobile applications, IT equipment (laptops, desktops, networking gear), IT consulting, system integration, and technology training services.'],
            ['Do you ship IT equipment across Ethiopia?', 'Yes! We deliver IT equipment nationwide. For Addis Ababa, we offer same-day or next-day delivery. Regional orders typically arrive within 3–5 business days.'],
            ['Can you build custom software for my business?', 'Absolutely. We specialize in building tailored web and mobile applications. We work with you from requirements gathering through development, testing, and deployment.'],
            ['What brands of IT equipment do you carry?', 'We supply hardware from trusted brands including HP, Dell, Lenovo, Acer, and more. All equipment comes with manufacturer warranties.'],
            ['Do you offer technical support after purchase?', 'Yes, we provide 24/7 technical support for all our products and services. Our support team can assist remotely or on-site depending on your needs.'],
            ['Are your educational apps available offline?', 'Yes, our educational applications are designed to work offline, making them accessible in areas with limited internet connectivity across Ethiopia.'],
            ['How can I request a quote for a project?', 'You can contact us through our Contact page, call us directly, or send an email. We\'ll schedule a consultation to understand your requirements and provide a detailed proposal.'],
            ['Do you offer payment plans for large orders?', 'Yes, we offer flexible payment options for enterprise and bulk orders. Contact our sales team to discuss terms that work for your organization.'],
        ];
        $faqs = [];
        foreach ($faq_defaults as $i => $faq) { $n=$i+1; $faqs[]=[ds_option("faq_{$n}_question",$faq[0]),ds_option("faq_{$n}_answer",$faq[1])]; }
        ?>

        <div style="display: flex; flex-direction: column; gap: 16px;" class="animate-on-scroll stagger-children">
            <?php foreach ( $faqs as $i => $faq ) : ?>
            <div class="faq-item" style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); overflow: hidden; transition: var(--transition);">
                <button class="faq-toggle" onclick="this.parentElement.classList.toggle('open'); this.setAttribute('aria-expanded', this.parentElement.classList.contains('open'))" aria-expanded="false" style="width: 100%; display: flex; align-items: center; justify-content: space-between; padding: 22px 28px; background: none; border: none; cursor: pointer; font-family: inherit; text-align: left; gap: 16px;">
                    <span style="font-size: 16px; font-weight: 700; color: var(--text-dark); letter-spacing: -0.01em;"><?php echo esc_html( $faq[0] ); ?></span>
                    <span class="faq-icon" style="width: 32px; height: 32px; border-radius: var(--radius-sm); background: linear-gradient(135deg, rgba(37,99,235,0.08), rgba(37,99,235,0.04)); display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: var(--transition); color: var(--primary);">
                        <?php echo ds_icon('chevron-down'); ?>
                    </span>
                </button>
                <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1);">
                    <div style="padding: 0 28px 24px; font-size: 14px; color: var(--text-gray); line-height: 1.8; border-top: 1px solid var(--border-light);">
                        <p style="margin-top: 18px;"><?php echo esc_html( $faq[1] ); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Contact CTA -->
        <div class="animate-on-scroll" style="text-align: center; margin-top: 64px;">
            <h2 style="font-size: 24px; font-weight: 800; color: var(--text-dark); margin-bottom: 12px; letter-spacing: -0.02em;"><?php echo esc_html(ds_option('faq_cta_title','Still Have Questions?')); ?></h2>
            <p style="color: var(--text-gray); margin-bottom: 28px; line-height: 1.7;"><?php echo esc_html(ds_option('faq_cta_desc','Our team is ready to help. Get in touch and we will respond within 24 hours.')); ?></p>
            <a href="<?php echo esc_url( datascience_page_url( 'contact' ) ); ?>" class="btn btn--primary btn--lg"><?php echo esc_html(ds_option('faq_cta_button','Contact Us')); ?> <?php echo ds_icon('arrow-right'); ?></a>
        </div>
    </div>
</div>

<style>
.faq-item.open { border-color: rgba(37,99,235,0.15); box-shadow: var(--shadow-card-hover); }
.faq-item.open .faq-icon { background: var(--primary); color: var(--white); transform: rotate(180deg); }
.faq-item.open .faq-answer { max-height: 300px; }
</style>

<?php get_footer(); ?>

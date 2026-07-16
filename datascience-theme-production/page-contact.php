<?php
/**
 * Template Name: Contact Us
 * @package DataScience
 */
get_header();
$address = get_theme_mod( 'contact_address', "ሜክሲኮ፣ ኬኬር, ግራውንድ G-29\nAddis Ababa, Mexico, Ke Kare G-29" );
$phone   = get_theme_mod( 'contact_phone', '+251 98 52 78 48' );
$email   = get_theme_mod( 'contact_email', 'info@datascience.com' );
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php echo esc_html(ds_option('contact_hero_title','Contact Us')); ?></h1>
        <p style="color: rgba(255,255,255,0.6); font-size: 16px; max-width: 560px; margin: 0 auto; position: relative; z-index: 1;">
            <?php echo esc_html(ds_option('contact_hero_desc','Have a question or want to work together? We would love to hear from you.')); ?>
        </p>
    </div>
</section>

<div class="page-content">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: start;" class="animate-on-scroll">

            <!-- Contact Form -->
            <div style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-2xl); padding: 40px 36px; box-shadow: var(--shadow-lg);">
                <h2 style="font-size: 22px; font-weight: 800; color: var(--text-dark); margin-bottom: 6px; letter-spacing: -0.02em;"><?php echo esc_html(ds_option('contact_form_title','Send a Message')); ?></h2>
                <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 28px;"><?php echo esc_html(ds_option('contact_form_desc','Fill out the form and we will get back to you within 24 hours.')); ?></p>

                <form id="contactForm" class="ds-contact-form" method="post">
                    <input type="hidden" name="action" value="datascience_contact" />
                    <?php wp_nonce_field( 'datascience_contact_nonce', 'contact_nonce' ); ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label for="cf_name" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Full Name', 'datascience' ); ?></label>
                            <input type="text" id="cf_name" name="name" required placeholder="<?php esc_attr_e( 'Your full name', 'datascience' ); ?>" style="width:100%; padding: 12px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-md); font-size: 14px; outline: none; transition: var(--transition); background: var(--light-bg);" onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 4px rgba(37,99,235,0.1)';this.style.background='var(--white)'" onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none';this.style.background='var(--light-bg)'" />
                        </div>
                        <div>
                            <label for="cf_email" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Email', 'datascience' ); ?></label>
                            <input type="email" id="cf_email" name="email" required placeholder="<?php esc_attr_e( 'you@example.com', 'datascience' ); ?>" style="width:100%; padding: 12px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-md); font-size: 14px; outline: none; transition: var(--transition); background: var(--light-bg);" onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 4px rgba(37,99,235,0.1)';this.style.background='var(--white)'" onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none';this.style.background='var(--light-bg)'" />
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label for="cf_subject" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Subject', 'datascience' ); ?></label>
                        <input type="text" id="cf_subject" name="subject" required placeholder="<?php esc_attr_e( 'How can we help?', 'datascience' ); ?>" style="width:100%; padding: 12px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-md); font-size: 14px; outline: none; transition: var(--transition); background: var(--light-bg);" onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 4px rgba(37,99,235,0.1)';this.style.background='var(--white)'" onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none';this.style.background='var(--light-bg)'" />
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label for="cf_message" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;"><?php esc_html_e( 'Message', 'datascience' ); ?></label>
                        <textarea id="cf_message" name="message" rows="5" required placeholder="<?php esc_attr_e( 'Tell us about your project or question...', 'datascience' ); ?>" style="width:100%; padding: 12px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-md); font-size: 14px; outline: none; transition: var(--transition); resize: vertical; background: var(--light-bg); font-family: inherit;" onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 4px rgba(37,99,235,0.1)';this.style.background='var(--white)'" onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none';this.style.background='var(--light-bg)'"></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary btn--full btn--lg" id="contactSubmit">
                        <span><?php echo esc_html(ds_option('contact_form_button','Send Message')); ?></span>
                        <?php echo ds_icon('arrow-right'); ?>
                    </button>
                    <div id="contactMessage" style="display:none; margin-top: 16px; padding: 14px 18px; border-radius: var(--radius-md); font-size: 14px; font-weight: 600; text-align: center;"></div>
                </form>
            </div>

            <!-- Contact Info -->
            <div>
                <div style="margin-bottom: 36px;">
                    <h2 style="font-size: 22px; font-weight: 800; color: var(--text-dark); margin-bottom: 6px; letter-spacing: -0.02em;"><?php echo esc_html(ds_option('contact_info_title','Get in Touch')); ?></h2>
                    <p style="color: var(--text-gray); font-size: 14px; line-height: 1.7;"><?php echo esc_html(ds_option('contact_info_desc','Whether you need IT equipment, custom software, or technical support, we are here to help.')); ?></p>
                </div>

                <!-- Info Cards -->
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 24px 28px; display: flex; align-items: flex-start; gap: 18px;">
                        <div style="width: 48px; height: 48px; border-radius: var(--radius-lg); background: transparent; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: var(--primary);">
                            <?php echo ds_icon('location'); ?>
                        </div>
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;"><?php echo esc_html(ds_option('contact_address_title','Visit Our Office')); ?></h3>
                            <p style="font-size: 14px; color: var(--text-gray); line-height: 1.6;"><?php echo nl2br( esc_html( $address ) ); ?></p>
                        </div>
                    </div>
                    <div style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 24px 28px; display: flex; align-items: flex-start; gap: 18px;">
                        <div style="width: 48px; height: 48px; border-radius: var(--radius-lg); background: transparent; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: #06b6d4;">
                            <?php echo ds_icon('phone'); ?>
                        </div>
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;"><?php echo esc_html(ds_option('contact_phone_title','Call Us')); ?></h3>
                            <a href="tel:<?php echo esc_attr( preg_replace('/\s+/', '', $phone) ); ?>" style="font-size: 14px; color: var(--primary); font-weight: 600;"><?php echo esc_html( $phone ); ?></a>
                        </div>
                    </div>
                    <div style="background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 24px 28px; display: flex; align-items: flex-start; gap: 18px;">
                        <div style="width: 48px; height: 48px; border-radius: var(--radius-lg); background: transparent; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: #f97316;">
                            <?php echo ds_icon('email'); ?>
                        </div>
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;"><?php echo esc_html(ds_option('contact_email_title','Email Us')); ?></h3>
                            <a href="mailto:<?php echo esc_attr( $email ); ?>" style="font-size: 14px; color: var(--primary); font-weight: 600;"><?php echo esc_html( $email ); ?></a>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div style="margin-top: 32px; background: linear-gradient(135deg, #020617 0%, #0f2051 100%); border-radius: var(--radius-xl); padding: 28px 32px; color: var(--white);">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px;"><?php echo esc_html(ds_option('contact_hours_title','Business Hours')); ?></h3>
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                        <div><?php echo esc_html(ds_option('contact_hours_weekdays','Monday – Friday: 8:30 AM – 5:30 PM')); ?></div>
                        <div><?php echo esc_html(ds_option('contact_hours_saturday','Saturday: 9:00 AM – 1:00 PM')); ?></div>
                        <div style="color:#fda4af;"><?php echo esc_html(ds_option('contact_hours_sunday','Sunday: Closed')); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>

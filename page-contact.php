<?php

/**
 * Template for Contact Page
 * 
 * @package TransfertMarrakech
 * @since 1.0.0
 */

if (! defined('ABSPATH')) {
	exit;
}

get_header();

// Get current page
$page = \TM\Utils\MetaHelper::get_current_post();
if (! $page instanceof \WP_Post) {
	get_footer();
	return;
}

// Extract page data
$title = \TM\Utils\MetaHelper::get_post_title($page);

// Contact information
$contact_email = 'contact@wolftravel.ma';
$contact_address = 'IMMEUBLE 6 SHEMS AL MADINA, MAGASIN N° 7 TRANCH T3, Pachalik de Marrakech, 40000, MA';
$opening_hours = sprintf(
	'%s<br>%s',
	esc_html__('Monday to Friday', 'transfertmarrakech'),
	esc_html__('09:00–17:00', 'transfertmarrakech')
);
?>

<main>
	<div class="contact__header">
		<h1 class="contact__title animated-title"><?php echo esc_html($title); ?></h1>
	</div>

	<div class="contact__body">
		<div class="contact__infos">
			<div class="contact__info">
				<h5 class="contact__info-title"><?php esc_html_e( 'Email', 'transfertmarrakech' ); ?></h5>
				<p><a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a></p>
			</div>
			<div class="contact__info">
				<h5 class="contact__info-title">
					<?php echo esc_html__('Address', 'transfertmarrakech'); ?>
				</h5>
				<p><?php echo wp_kses_post(nl2br(esc_html($contact_address))); ?></p>
			</div>
			<div class="contact__info">
				<h5 class="contact__info-title">
					<?php echo esc_html__('Opening Hours', 'transfertmarrakech'); ?>
				</h5>
				<p><?php echo wp_kses_post($opening_hours); ?></p>
			</div>
		</div>

		<div class="contact__form" id="contact-form">
			<?php
			$form_id = \TM\Core\ContactForm7::ensure_form();
			if ( $form_id ) {
				echo do_shortcode( '[contact-form-7 id="' . absint( $form_id ) . '" html_class="contact-form"]' );
			} else {
				?>
				<p><?php esc_html_e( 'Please contact us by email:', 'transfertmarrakech' ); ?>
					<a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
				</p>
				<?php
			}
			?>
		</div>
	</div>
</main>

<?php
get_footer();

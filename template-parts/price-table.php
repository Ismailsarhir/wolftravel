<?php
/** Quote request section, replacing the former public price table. */
$post_id = (int) ( $post_id ?? get_the_ID() );
$cancellation = $cancellation ?? '';
?>
<section class="quote-request" id="departs">
	<h2 class="quote-request__title"><?php esc_html_e( 'Request a quote', 'transfertmarrakech' ); ?></h2>
	<p><?php esc_html_e( 'Tell us your travel dates and group size. We will send you a personalised quote.', 'transfertmarrakech' ); ?></p>
	<a class="quote-button" href="<?php echo esc_url( \TM\Core\QuoteRequest::url( $post_id ) ); ?>"><?php esc_html_e( 'Request a quote', 'transfertmarrakech' ); ?></a>
	<?php if ( $cancellation ) : ?>
		<div class="quote-request__cancellation"><?php echo wpautop( esc_html( $cancellation ) ); ?></div>
	<?php endif; ?>
</section>

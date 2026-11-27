<?php
/**
 * Template part pour une carte transfert
 * 
 * @package TransfertMarrakech
 * @since 1.0.0
 * 
 * @var array $transfer_data Données du transfert
 */

if ( ! isset( $transfer_data ) || empty( $transfer_data ) ) {
	return;
}

$transfer = $transfer_data['transfer'] ?? null;
if ( ! $transfer || ! $transfer instanceof \WP_Post ) {
	return;
}

// Extraction des données
$transfer_id   = (int) ( $transfer_data['transfer_id'] ?? ( $transfer ? $transfer->ID : 0 ) );
$title         = $transfer_data['title'] ?? '';
$permalink     = $transfer_data['permalink'] ?? '';
$thumbnail     = $transfer_data['thumbnail'] ?? '';
$type          = $transfer_data['type'] ?? '';
$pickup        = $transfer_data['pickup'] ?? '';
$dropoff       = $transfer_data['dropoff'] ?? '';
$duration      = $transfer_data['duration'] ?? '';

// Validation des données essentielles
if ( empty( $title ) || empty( $permalink ) || empty( $thumbnail ) ) {
	return;
}

?>

<article class="transfert-card varianteVedette">
	<a class="transfert-card__img" href="<?php echo \esc_url( $permalink ); ?>" tabindex="-1" aria-hidden="true">
		<div class="parallax">
			<img 
					src="<?php echo \esc_url( $thumbnail ); ?>" 
					alt="<?php echo \esc_attr( $title ); ?>"
					fetchpriority="low" 
					decoding="async" 
					loading="lazy"
				>
		</div>
	</a>
	<div class="transfert-card__infos">
		<h5 class="transfert-card__infos-title">
			<a class="catalog-card__title-link" href="<?php echo \esc_url( $permalink ); ?>"><?php echo \esc_html( $title ); ?></a>
		</h5>
		<div class="transfert-card__infos-table">
			<?php if ( ! empty( $pickup ) || ! empty( $dropoff ) || ! empty( $duration ) ) : ?>
				<ul>
					<?php if ( ! empty( $pickup ) ) : ?>
						<li><?php echo \esc_html( $pickup ); ?></li>
					<?php endif; ?>
					<?php if ( ! empty( $dropoff ) ) : ?>
						<li><?php echo \esc_html( $dropoff ); ?></li>
					<?php endif; ?>
					<?php if ( ! empty( $duration ) ) : ?>
						<li><?php echo \esc_html( $duration ); ?></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
			<a class="quote-button" href="<?php echo \esc_url( \TM\Core\QuoteRequest::url( $transfer_id ) ); ?>">
				<?php \esc_html_e( 'Request a quote', 'transfertmarrakech' ); ?>
			</a>
		</div>
	</div>
</article>


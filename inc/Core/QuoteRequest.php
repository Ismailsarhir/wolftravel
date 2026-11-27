<?php
/** Quote links and canonical public item details. */
namespace TM\Core;

class QuoteRequest {
	public static function register(): void {
		\add_filter( 'the_content', [ self::class, 'content_quotes' ], 20 );
		\add_filter( 'get_the_excerpt', [ self::class, 'excerpt_quotes' ], 20 );
	}

	/** Match explicit currency amounts, including ranges in editorial text. */
	private static function money_pattern(): string {
		$number = '\d[\d.,]*(?:[ \x{00a0}\x{202f}]\d{3})*';
		$amount = $number . '(?:\s*(?:[-–—]|to|à)\s*' . $number . ')?';
		return '/(?<![\p{L}\d])(?:[€$£]\s*' . $amount . '|' . $amount . '\s*(?:€|\$|£|(?:EUR|MAD|DH|USD|GBP|dirhams?)\b))/iu';
	}

	/** Replace visible amounts without modifying HTML attributes or scripts. */
	public static function content_quotes( string $content ): string {
		$id = (int) \get_the_ID();
		if ( \is_admin() || ! self::context( $id ) ) {
			return $content;
		}
		$button = '<a class="quote-button" href="' . \esc_url( self::url( $id ) ) . '">' . \esc_html__( 'Request a quote', 'transfertmarrakech' ) . '</a>';
		$parts = \wp_html_split( $content );
		$in_link = false;
		$in_script = false;
		$append_button = false;
		foreach ( $parts as &$part ) {
			if ( isset( $part[0] ) && '<' === $part[0] ) {
				if ( preg_match( '/^<a(?:\s|>)/i', $part ) ) { $in_link = true; }
				if ( preg_match( '/^<\/a\s*>/i', $part ) ) { $in_link = false; }
				if ( preg_match( '/^<(script|style)(?:\s|>)/i', $part ) ) { $in_script = true; }
				if ( preg_match( '/^<\/(script|style)\s*>/i', $part ) ) { $in_script = false; }
			} elseif ( ! $in_script ) {
				$part = preg_replace_callback( self::money_pattern(), static function () use ( $in_link, $button, &$append_button ) {
					if ( $in_link ) {
						$append_button = true;
						return \esc_html__( 'Request a quote', 'transfertmarrakech' );
					}
					return $button;
				}, $part );
			}
		}
		unset( $part );
		return implode( '', $parts ) . ( $append_button ? '<p>' . $button . '</p>' : '' );
	}

	public static function excerpt_quotes( string $excerpt ): string {
		return \is_admin() ? $excerpt : preg_replace( self::money_pattern(), \__( 'Request a quote', 'transfertmarrakech' ), $excerpt );
	}

	public static function context( int $id ): array {
		if ( $id < 1 ) {
			return [];
		}
		$post = \get_post( $id );
		if ( ! $post || 'publish' !== $post->post_status || $post->post_password
			|| ! in_array( $post->post_type, [ 'post', 'tours', 'circuits', 'transferts' ], true ) ) {
			return [];
		}

		return [
			'id' => $post->ID,
			'title' => \wp_strip_all_tags( \get_the_title( $post ) ),
			'url' => \get_permalink( $post ),
		];
	}

	public static function url( int $id = 0 ): string {
		$contact = \get_page_by_path( 'contact' );
		$url = $contact ? \get_permalink( $contact ) : \home_url( '/contact/' );
		if ( self::context( $id ) ) {
			$url = \add_query_arg( 'quote_item', $id, $url );
		}
		return $url . '#contact-form';
	}
}

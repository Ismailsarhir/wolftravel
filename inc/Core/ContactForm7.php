<?php
/**
 * Contact Form 7 integration for the Wolf Travel contact page.
 *
 * @package TransfertMarrakech
 */

namespace TM\Core;

class ContactForm7 {
	private const OPTION = 'wolftravel_contact_form_id';
	private const QUOTE_VERSION = 1;

	public static function register(): void {
		\add_action( 'init', [ self::class, 'ensure_form' ], 30 );
		\add_filter( 'wpcf7_mail_tag_replaced', [ self::class, 'format_message' ], 10, 4 );
		\add_filter( 'wpcf7_form_tag', [ self::class, 'prefill_quote' ] );
		\add_filter( 'wpcf7_posted_data', [ self::class, 'quote_submission' ] );
	}

	private static function is_contact_form(): bool {
		$form = \WPCF7_ContactForm::get_current();
		return $form && $form->id() === (int) \get_option( self::OPTION );
	}

	/** Only published, public items can populate the quote fields. */
	public static function prefill_quote( $tag ) {
		if ( ! self::is_contact_form() ) {
			return $tag;
		}
		$tag = new \WPCF7_FormTag( $tag );
		$id = isset( $_GET['quote_item'] ) && is_scalar( $_GET['quote_item'] ) ? \absint( $_GET['quote_item'] ) : 0;
		$item = $id ? QuoteRequest::context( $id ) : [];
		$values = [
			'your-service' => $item['title'] ?? 'Demande générale',
			'quote-id' => (string) ( $item['id'] ?? 0 ),
			'quote-url' => $item['url'] ?? '',
		];
		if ( isset( $values[ $tag->name ] ) ) {
			$tag->values = [ $values[ $tag->name ] ];
		} elseif ( 'your-message' === $tag->name && $item ) {
			$tag->values = [ sprintf( "Bonjour, je souhaite recevoir un devis pour : %s.\n\nDate souhaitée :\nNombre de personnes :\nPrécisions :", $item['title'] ) ];
		}
		return $tag;
	}

	/** Derive email context from the item ID rather than trusting browser fields. */
	public static function quote_submission( $data ) {
		if ( ! self::is_contact_form() ) {
			return $data;
		}
		$id = isset( $data['quote-id'] ) && is_scalar( $data['quote-id'] ) ? \absint( $data['quote-id'] ) : 0;
		$item = $id ? QuoteRequest::context( $id ) : [];
		$data['your-service'] = $item['title'] ?? 'Demande générale';
		$data['quote-id'] = (string) ( $item['id'] ?? 0 );
		$data['quote-url'] = $item['url'] ?? '';
		return $data;
	}

	/** Add quote fields to the existing dedicated form once. */
	private static function upgrade_quote_form( $form ): void {
		if ( (int) \get_option( 'wolftravel_quote_form_version', 0 ) >= self::QUOTE_VERSION ) {
			return;
		}
		$markup = $form->prop( 'form' );
		if ( ! preg_match( '/\[text\s+your-service\b/', $markup ) ) {
			$markup = file_get_contents( TM_THEME_DIR . '/template-parts/contact/quote-fields.html' ) . "\n" . $markup;
		}
		$mail = $form->prop( 'mail' );
		$mail['subject'] = 'Wolf Travel — [your-service] — [your-name]';
		$mail['body'] = file_get_contents( TM_THEME_DIR . '/template-parts/contact/email.html' );
		$form->set_properties( [ 'form' => $markup, 'mail' => $mail ] );
		if ( $form->save() ) {
			\update_option( 'wolftravel_quote_form_version', self::QUOTE_VERSION, false );
		}
	}

	/** Preserve message paragraphs after CF7 has escaped the visitor's text. */
	public static function format_message( $replaced, $submitted, $html, $mail_tag ) {
		$form = \WPCF7_ContactForm::get_current();
		if ( $html && $form && $form->id() === (int) \get_option( self::OPTION )
			&& 'your-message' === $mail_tag->field_name() && is_string( $replaced ) ) {
			return nl2br( $replaced );
		}

		return $replaced;
	}

	/** Create the dedicated form once; subsequent edits stay editable in CF7. */
	public static function ensure_form(): int {
		if ( ! class_exists( '\WPCF7_ContactForm' ) ) {
			return 0;
		}

		$id = (int) \get_option( self::OPTION, 0 );
		if ( $id && ( $existing = \WPCF7_ContactForm::get_instance( $id ) ) ) {
			self::upgrade_quote_form( $existing );
			return $id;
		}

		$form = \WPCF7_ContactForm::get_template( [
			'title' => 'Wolf Travel — Contact',
			'locale' => \get_locale(),
		] );
		$mail = $form->prop( 'mail' );
		$mail['recipient'] = 'contact@wolftravel.ma, wolftravel.ma@gmail.com';
		$mail['sender'] = 'Wolf Travel <contact@wolftravel.ma>';
		$mail['subject'] = 'Wolf Travel — Nouveau message de [your-name]';
		$mail['additional_headers'] = 'Reply-To: [your-email]';
		$mail['body'] = file_get_contents( TM_THEME_DIR . '/template-parts/contact/email.html' );
		$mail['use_html'] = true;
		$mail['exclude_blank'] = false;

		$form->set_properties( [
			'form' => file_get_contents( TM_THEME_DIR . '/template-parts/contact/form.html' ),
			'mail' => $mail,
		] );
		$id = $form->save();
		if ( $id ) {
			\update_option( self::OPTION, $id, false );
			\delete_option( 'wolftravel_quote_form_version' );
			self::upgrade_quote_form( $form );
		}

		return (int) $id;
	}
}

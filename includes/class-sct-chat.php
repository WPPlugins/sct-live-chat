<?php
/**
 * Puts the chat on every page, and one page in the menu of WordPress.
 *
 * Two things are kept: the key of the website, which is public (it stands in every page with the
 * chat), and a private key that can only read three numbers. The second one never leaves the server.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class SCT_Chat {

	private const OPTION = 'sct_chat_key';
	private const TOKEN  = 'sct_chat_token';
	private const PAGE   = 'sct-chat';

	public static function boot(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'chat' ) );
		add_filter( 'script_loader_tag', array( self::class, 'tag' ), 10, 2 );
		add_action( 'wp_footer', array( self::class, 'test' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'style' ) );
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_init', array( self::class, 'back' ) );
		add_action( 'admin_post_sct_chat_new', array( self::class, 'fresh' ) );
		add_action( 'admin_post_sct_chat_save', array( self::class, 'save' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/sct-live-chat.php' ), array( self::class, 'links' ) );
	}

	/** The key out of a key, or out of the whole code from Simple Chat. Empty when there is none. */
	public static function key( string $text ): string {
		$text = trim( $text );
		if ( preg_match( '/data-site=["\']([a-z0-9]{16,64})["\']/', $text, $found ) === 1 ) {
			return $found[1];
		}
		return preg_match( '/^[a-z0-9]{16,64}$/', $text ) === 1 ? $text : '';
	}

	private static function saved(): string {
		$key = get_option( self::OPTION, '' );
		return is_string( $key ) ? self::key( $key ) : '';
	}

	public static function chat(): void {
		if ( self::saved() === '' ) {
			return;
		}
		// No version in the address: Simple Chat keeps its own file fresh.
		wp_enqueue_script(
			'sct-chat',
			SCT_CHAT_URL . '/widget/sct-chat.js',
			array(),
			null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- see above.
			array(
				'strategy'  => 'async',
				'in_footer' => true,
			)
		);
	}

	public static function tag( string $tag, string $handle ): string {
		if ( 'sct-chat' !== $handle ) {
			return $tag;
		}
		return str_replace( ' src=', ' data-site="' . esc_attr( self::saved() ) . '" src=', $tag );
	}

	/** "Send a test message" opens the chat by itself, only for the owner. */
	public static function test(): void {
		if ( '' === self::saved() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		wp_print_inline_script_tag( 'if(location.hash==="#simple-chat"){var n=0,t=setInterval(function(){if(window.SCTChat){clearInterval(t);window.SCTChat.open()}else if(++n>50)clearInterval(t)},200)}' );
	}

	/** An own place in the menu, with the cloud. */
	public static function menu(): void {
		$icon = (string) file_get_contents( dirname( __DIR__ ) . '/assets/menu.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a file of this plugin.
		add_menu_page( 'Simple Chat', 'Simple Chat', 'manage_options', self::PAGE, array( self::class, 'page' ), 'data:image/svg+xml;base64,' . base64_encode( $icon ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- how WordPress takes an icon.
	}

	public static function style( string $hook ): void {
		if ( 'toplevel_page_' . self::PAGE === $hook ) {
			wp_enqueue_style( 'sct-chat', plugins_url( 'assets/admin.css', __DIR__ ), array(), SCT_CHAT_VERSION );
		}
	}

	/**
	 * A link in the list of plugins.
	 *
	 * @param array<int|string, string> $links
	 * @return array<int|string, string>
	 */
	public static function links( array $links ): array {
		array_unshift( $links, '<a href="' . esc_url( self::address() ) . '">' . esc_html__( 'Open', 'sct-live-chat' ) . '</a>' );
		return $links;
	}

	private static function address( string $said = '' ): string {
		return add_query_arg(
			array_filter(
				array(
					'page' => self::PAGE,
					'said' => $said,
				)
			),
			admin_url( 'admin.php' )
		);
	}

	/** Back from Simple Chat with the key. The nonce proves that this person asked for it here. */
	public static function back(): void {
		if ( ! isset( $_GET['page'], $_GET['simple_chat_key'], $_GET['state'] ) || self::PAGE !== $_GET['page'] || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$key = self::key( sanitize_text_field( wp_unslash( $_GET['simple_chat_key'] ) ) );
		$ok  = '' !== $key && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['state'] ) ), 'sct_chat_connect' );
		if ( $ok ) {
			update_option( self::OPTION, $key );
			delete_option( self::TOKEN );
			$code   = isset( $_GET['simple_chat_code'] ) ? sanitize_text_field( wp_unslash( $_GET['simple_chat_code'] ) ) : '';
			$answer = '' === $code ? null : self::ask( 'POST', 'token', array( 'code' => $code ) );
			if ( is_string( $answer['token'] ?? null ) ) {
				update_option( self::TOKEN, $answer['token'], false );
			}
		}
		wp_safe_redirect( self::address( $ok ? 'on' : 'failed' ) );
		exit;
	}

	/**
	 * "Create a free account": gives Simple Chat the name and email of this person, so only a password is left
	 * to choose. From server to server: they never stand in a web address. Without an answer the form is empty.
	 */
	public static function fresh(): void {
		check_admin_referer( 'sct_chat_new' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You cannot change this.', 'sct-live-chat' ) );
		}
		$me    = wp_get_current_user();
		$name  = trim( $me->first_name . ' ' . $me->last_name );
		$said  = self::ask(
			'POST',
			'hello',
			array(
				'name'  => '' !== $name ? $name : $me->display_name,
				'email' => $me->user_email,
			)
		);
		$asked = self::asked();
		if ( is_string( $said['code'] ?? null ) ) {
			$asked['hello'] = rawurlencode( $said['code'] );
		}
		wp_redirect( add_query_arg( $asked, SCT_CHAT_URL . '/connect/wordpress/new' ) ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- our own service.
		exit;
	}

	/**
	 * Which website asks, and where to come back.
	 *
	 * @return array<string, string>
	 */
	private static function asked(): array {
		return array(
			'site'  => rawurlencode( home_url() ),
			'back'  => rawurlencode( self::address() ),
			'state' => wp_create_nonce( 'sct_chat_connect' ),
		);
	}

	/** The pasted code, or Disconnect (nothing pasted). */
	public static function save(): void {
		check_admin_referer( 'sct_chat_save' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You cannot change this.', 'sct-live-chat' ) );
		}
		if ( isset( $_POST['disconnect'] ) ) {
			self::ask( 'DELETE', 'token' );
			delete_option( self::TOKEN );
			delete_option( self::OPTION );
			wp_safe_redirect( self::address( 'off' ) );
			exit;
		}
		// It is never shown or kept: only the key inside it is read.
		$key = self::key( isset( $_POST['code'] ) ? (string) wp_unslash( $_POST['code'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( '' !== $key ) {
			update_option( self::OPTION, $key );
			delete_option( self::TOKEN );
		}
		wp_safe_redirect( self::address( '' !== $key ? 'on' : 'wrong' ) );
		exit;
	}

	/**
	 * Asks Simple Chat something, from server to server. Null when there is no good answer: the page works without.
	 *
	 * @param array<string, string> $body
	 * @return array<string, mixed>|null
	 */
	private static function ask( string $method, string $what, array $body = array() ): ?array {
		$token = get_option( self::TOKEN, '' );
		if ( array() === $body && ( ! is_string( $token ) || '' === $token ) ) {
			return null;
		}
		$args = array(
			'method'  => $method,
			'timeout' => 4,
			'headers' => array( 'Accept' => 'application/json' ),
		);
		if ( array() === $body ) {
			$args['headers']['Authorization'] = 'Bearer ' . $token;
		} else {
			$args['body'] = $body;
		}
		$answer = wp_remote_request( SCT_CHAT_URL . '/api/plugin/v1/' . $what, $args );
		if ( is_wp_error( $answer ) || 200 !== wp_remote_retrieve_response_code( $answer ) ) {
			return null;
		}
		$said = json_decode( wp_remote_retrieve_body( $answer ), true );
		return is_array( $said ) ? $said : null;
	}

	public static function page(): void {
		$on    = self::saved() !== '';
		$said  = isset( $_GET['said'] ) ? sanitize_key( $_GET['said'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$notes = array(
			'on'     => __( 'Connected. Do you use a cache plugin? Empty its cache, then open your website.', 'sct-live-chat' ),
			'off'    => __( 'The chat is off. Your chats are still in Simple Chat.', 'sct-live-chat' ),
			'wrong'  => __( 'This is not the code from Simple Chat. Copy it again and paste all of it.', 'sct-live-chat' ),
			'failed' => __( 'That did not work. Press Connect again.', 'sct-live-chat' ),
		);
		$note  = $notes[ $said ] ?? '';
		$bad   = in_array( $said, array( 'wrong', 'failed' ), true );

		$connect = add_query_arg( self::asked(), SCT_CHAT_URL . '/connect/wordpress' );
		$account = wp_nonce_url( admin_url( 'admin-post.php?action=sct_chat_new' ), 'sct_chat_new' );
		$numbers = $on ? self::ask( 'GET', 'numbers' ) : null;
		$domain  = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$assets  = plugins_url( 'assets/', __DIR__ );
		require __DIR__ . '/page.php';
	}
}

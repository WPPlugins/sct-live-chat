<?php
/**
 * The page of Simple Chat in WordPress. Everything here comes from SCT_Chat::page().
 *
 * @var bool $on
 * @var string $note
 * @var bool $bad
 * @var string $connect
 * @var string $account
 * @var array<string, mixed>|null $numbers
 * @var string $domain
 * @var string $assets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// This file is read inside SCT_Chat::page(): nothing here is global.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

$icon = static function ( string $name ): void {
	$paths = array(
		'globe' => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20a15 15 0 0 1 0-20"/>',
		'users' => '<circle cx="9" cy="7" r="4"/><path d="M2 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2M16 3.1a4 4 0 0 1 0 7.8M22 21v-2a4 4 0 0 0-3-3.9"/>',
		'chat'  => '<path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/>',
		'send'  => '<path d="m22 2-7 20-4-9-9-4ZM22 2 11 13"/>',
		'tune'  => '<path d="M3 6h9M18 6h3M3 12h3M12 12h9M3 18h11M20 18h1"/><circle cx="15" cy="6" r="2.5"/><circle cx="9" cy="12" r="2.5"/><circle cx="17" cy="18" r="2.5"/>',
		'bell'  => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10.3 20a2 2 0 0 0 3.4 0"/>',
		'plus'  => '<path d="M12 5v14M5 12h14"/>',
		'out'   => '<path d="M7 17 17 7M8 7h9v9"/>',
		'go'    => '<path d="M4 12h16M14 6l6 6-6 6"/>',
		'check' => '<path d="m5 12.5 4.5 4.5L19 7"/>',
		'down'  => '<path d="m6 9 6 6 6-6"/>',
	);
	echo '<svg class="sc-i" viewBox="0 0 24 24" aria-hidden="true">' . $paths[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed drawings from the list above.
};

/** Our cloud, with eyes that look around. */
$cloud = static function ( string $extra = '' ): void {
	echo '<svg class="sc-cloud ' . esc_attr( $extra ) . '" viewBox="-2 -2 122 88" aria-hidden="true"><path fill="#05f" d="M113.99 28.19L112.84 26.49L111.46 24.76L109.74 22.94L108.16 21.51L106.49 20.21L104.14 18.71L102.21 17.76L100.66 17.09L98.14 16.29L96.44 15.89L95.31 15.69L93.09 15.46L90.99 15.44L88.61 15.61L86.76 15.89L85.44 16.19L83.96 16.61L83.84 16.56L83.66 16.29L83.29 15.34L82.41 13.59L81.51 12.06L80.21 10.21L79.24 9.01L78.21 7.89L77.41 7.09L76.31 6.11L74.64 4.79L73.34 3.89L71.76 2.99L70.41 2.31L68.39 1.49L66.51 0.89L65.41 0.61L63.29 0.24L61.31 0.01L58.66 -0.01L57.54 0.04L55.41 0.31L54.01 0.56L52.16 1.04L50.74 1.51L49.06 2.19L47.56 2.91L46.26 3.64L45.24 4.29L43.61 5.44L42.04 6.76L40.09 8.71L38.69 10.36L37.56 11.89L36.49 13.61L35.49 15.51L35.19 16.24L35.01 16.39L34.76 16.36L33.36 15.91L31.51 15.49L30.14 15.29L28.56 15.14L26.16 15.14L25.36 15.19L23.59 15.39L21.89 15.71L20.36 16.09L18.56 16.66L16.11 17.74L14.89 18.36L13.46 19.21L11.69 20.44L10.06 21.71L8.89 22.81L7.04 24.74L5.14 27.16L3.49 29.81L2.74 31.29L1.94 33.06L1.26 34.99L0.99 35.94L0.56 37.69L0.24 39.66L0.11 41.04L0.06 43.36L0.14 44.89L0.34 46.69L0.74 48.81L1.09 50.14L1.66 51.89L2.21 53.21L3.06 54.91L3.94 56.39L5.16 58.14L6.49 59.71L8.21 61.49L9.86 62.94L11.71 64.34L12.79 65.04L14.81 66.24L16.79 67.19L18.19 67.76L20.49 68.46L20.66 68.59L20.74 68.96L20.69 81.91L20.74 82.19L20.91 82.61L21.19 82.99L21.39 83.16L21.89 83.41L22.24 83.49L22.69 83.49L23.14 83.36L23.54 83.11L37.29 71.09L43.54 65.71L43.74 65.76L45.79 67.66L47.74 69.16L49.04 70.01L50.26 70.71L52.49 71.76L54.86 72.61L57.51 73.24L58.91 73.44L60.26 73.54L62.31 73.56L63.44 73.51L65.04 73.34L67.74 72.81L70.19 72.04L71.84 71.36L73.09 70.76L75.44 69.34L77.76 67.59L79.59 65.91L79.84 65.74L80.04 65.76L80.89 66.24L82.79 67.11L84.66 67.79L86.34 68.21L87.76 68.51L89.21 68.71L90.51 68.81L92.61 68.84L94.41 68.71L95.71 68.54L97.49 68.16L98.61 67.86L101.14 66.99L103.19 66.04L104.81 65.14L105.91 64.44L107.04 63.61L109.24 61.76L111.39 59.59L112.86 57.69L113.99 56.04L114.81 54.59L115.51 53.21L116.46 50.86L116.89 49.59L117.19 48.46L117.74 45.84L117.96 43.51L117.96 40.74L117.86 39.51L117.64 37.89L117.04 35.14L116.29 32.89L115.74 31.54L114.99 29.94Z"/><g class="sc-eyes"><ellipse cx="46.9" cy="40" rx="12.5" ry="13.1" fill="#fff"/><ellipse cx="77" cy="40" rx="12.5" ry="13.1" fill="#fff"/><g class="sc-pupils" fill="#10213f"><ellipse cx="50" cy="40.5" rx="5.6" ry="5.9"/><ellipse cx="80" cy="40.5" rx="5.6" ry="5.9"/></g></g></svg>';
};

$is_off = null !== $numbers && false === ( $numbers['on'] ?? true );
$site   = is_string( $numbers['site'] ?? null ) ? $numbers['site'] : '';
$design = SCT_CHAT_URL . ( '' !== $site ? '/sites/' . rawurlencode( $site ) . '/design' : '/sites' );
$owner  = is_string( $numbers['account'] ?? null ) ? $numbers['account'] : '';
$state  = $on ? ( $is_off ? 'sc-is-off' : 'sc-is-on' ) : 'sc-is-new';
?>
<div class="sc">
	<main class="sc-sky <?php echo esc_attr( $state ); ?>">
		<header class="sc-top">
			<img src="<?php echo esc_url( $assets . 'logo.svg' ); ?>" alt="Simple Chat" width="148" height="38">
			<?php if ( '' !== $owner ) : ?>
				<p class="sc-who"><span><?php echo esc_html( mb_substr( $owner, 0, 1 ) ); ?></span><?php echo esc_html( $owner ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( '' !== $note ) : ?>
			<p class="sc-note<?php echo $bad ? ' sc-bad' : ''; ?>" role="status"><?php echo esc_html( $note ); ?></p>
		<?php endif; ?>

		<?php if ( ! $on ) : ?>
			<div class="sc-link" aria-hidden="true">
				<span class="sc-from"><span class="dashicons dashicons-wordpress"></span></span>
				<span class="sc-line"></span>
				<?php $cloud(); ?>
			</div>
			<h1><?php esc_html_e( 'Connect your website', 'sct-live-chat' ); ?></h1>
			<p class="sc-lead">
				<?php
				/* translators: %s: the address of this website. */
				echo esc_html( sprintf( __( 'Log in once, and the chat is on at %s.', 'sct-live-chat' ), $domain ) );
				?>
			</p>
			<a class="sc-btn sc-blue" href="<?php echo esc_url( $connect ); ?>"><?php esc_html_e( 'Connect Simple Chat', 'sct-live-chat' ); ?><?php $icon( 'go' ); ?></a>
			<p class="sc-under"><?php esc_html_e( 'New here?', 'sct-live-chat' ); ?> <a href="<?php echo esc_url( $account ); ?>"><?php esc_html_e( 'Create a free account', 'sct-live-chat' ); ?></a></p>
		<?php else : ?>
			<div class="sc-now">
				<div>
					<p class="sc-pill"><i></i><?php echo esc_html( $domain ); ?></p>
					<h1><?php echo $is_off ? esc_html__( 'Your chat is switched off', 'sct-live-chat' ) : esc_html__( 'Your chat is live', 'sct-live-chat' ); ?></h1>
					<p class="sc-lead"><?php echo $is_off ? esc_html__( 'You switched it off in Simple Chat. Switch it on there.', 'sct-live-chat' ) : esc_html__( 'Your visitors can write to you now.', 'sct-live-chat' ); ?></p>
					<div class="sc-two">
						<a class="sc-btn sc-blue" href="<?php echo esc_url( SCT_CHAT_URL . '/inbox' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open inbox', 'sct-live-chat' ); ?><?php $icon( 'out' ); ?></a>
						<a class="sc-btn sc-glass" href="<?php echo esc_url( home_url( '/#simple-chat' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Send test message', 'sct-live-chat' ); ?></a>
					</div>
				</div>
				<?php $cloud( $is_off ? 'sc-asleep' : '' ); ?>
			</div>
			<?php if ( null !== $numbers ) : ?>
				<dl class="sc-numbers">
					<?php
					foreach ( array(
						'live'   => __( 'Live visitors', 'sct-live-chat' ),
						'unread' => __( 'Unread chats', 'sct-live-chat' ),
						'today'  => __( 'Chats today', 'sct-live-chat' ),
					) as $key => $name ) :
						if ( ! is_int( $numbers[ $key ] ?? null ) ) {
							continue;
						}
						?>
						<div><dt><?php echo esc_html( $name ); ?></dt><dd><?php echo esc_html( number_format_i18n( $numbers[ $key ] ) ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		<?php endif; ?>
	</main>

	<?php if ( $on ) : ?>
		<nav class="sc-tiles" aria-label="Simple Chat">
			<?php
			foreach ( array(
				array( 'tune', $design, __( 'Chat design', 'sct-live-chat' ), __( 'Colour, button and greeting', 'sct-live-chat' ) ),
				array( 'bell', SCT_CHAT_URL . '/settings/alerts', __( 'Notifications', 'sct-live-chat' ), __( 'What rings, and when', 'sct-live-chat' ) ),
				array( 'users', SCT_CHAT_URL . '/settings/team', __( 'Add a person', 'sct-live-chat' ), __( 'A login for this website only', 'sct-live-chat' ) ),
			) as list( $drawing, $url, $name, $text ) ) :
				?>
				<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php $icon( $drawing ); ?><span><b><?php echo esc_html( $name ); ?></b><?php echo esc_html( $text ); ?></span></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<section class="sc-many">
		<h2><?php esc_html_e( 'More than one website?', 'sct-live-chat' ); ?></h2>
		<p><?php esc_html_e( 'Install this plugin on each of them, then choose:', 'sct-live-chat' ); ?></p>
		<div>
			<div>
				<span class="sc-sites" aria-hidden="true"><i></i><i></i><i></i><em></em><?php $cloud(); ?></span>
				<b><?php esc_html_e( 'One login for all', 'sct-live-chat' ); ?></b>
				<p><?php esc_html_e( 'Connect every website with the same account. All messages arrive in one inbox.', 'sct-live-chat' ); ?></p>
			</div>
			<div>
				<span class="sc-sites sc-apart" aria-hidden="true"><i></i><em></em><?php $cloud(); ?><i></i><em></em><?php $cloud(); ?></span>
				<b><?php esc_html_e( 'A different login for each', 'sct-live-chat' ); ?></b>
				<p><?php esc_html_e( 'Connect each website with its own account, or invite a person who sees only that website.', 'sct-live-chat' ); ?></p>
			</div>
		</div>
	</section>

	<form class="sc-more" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="sct_chat_save">
		<?php wp_nonce_field( 'sct_chat_save' ); ?>
		<?php if ( $on ) : ?>
			<details>
				<summary><?php $icon( 'down' ); ?><?php esc_html_e( 'Manage connection', 'sct-live-chat' ); ?></summary>
				<p><?php esc_html_e( 'Disconnect takes the chat off this website. Your chats stay in Simple Chat.', 'sct-live-chat' ); ?></p>
				<p>
					<button class="sc-btn sc-small sc-red" name="disconnect" value="1"><?php esc_html_e( 'Disconnect', 'sct-live-chat' ); ?></button>
					<a class="sc-btn sc-small" href="<?php echo esc_url( $connect ); ?>"><?php esc_html_e( 'Connect again', 'sct-live-chat' ); ?></a>
				</p>
			</details>
		<?php else : ?>
			<details<?php echo $bad ? ' open' : ''; ?>>
				<summary><?php $icon( 'down' ); ?><?php esc_html_e( 'Or paste the code', 'sct-live-chat' ); ?></summary>
				<p><label for="sct-chat-code"><?php esc_html_e( 'The code from Simple Chat', 'sct-live-chat' ); ?></label></p>
				<textarea id="sct-chat-code" name="code" rows="3"></textarea>
				<p><button class="sc-btn sc-small"><?php esc_html_e( 'Save', 'sct-live-chat' ); ?></button></p>
			</details>
		<?php endif; ?>
	</form>
</div>

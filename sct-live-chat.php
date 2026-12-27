<?php
/**
 * Plugin Name:       SCT Live Chat
 * Plugin URI:        https://simplechat.simpleclouds.tech
 * Description:       Talk with the visitors of your website. Press Connect and the chat is on.
 * Version:           1.3.1
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            Simple Cloud Technologies
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sct-live-chat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SCT_CHAT_VERSION', '1.3.1' );

// Another address only for our own tests: set it in wp-config.php.
if ( ! defined( 'SCT_CHAT_URL' ) ) {
	define( 'SCT_CHAT_URL', 'https://simplechat.simpleclouds.tech' );
}

require_once __DIR__ . '/includes/class-sct-chat.php';

SCT_Chat::boot();

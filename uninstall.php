<?php
/**
 * Leaves nothing behind. The chats stay in Simple Chat.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'sct_chat_key' );
delete_option( 'sct_chat_token' );

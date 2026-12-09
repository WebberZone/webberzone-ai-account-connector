<?php
/**
 * ChatGPT admin.
 *
 * @package WebberZone\AI_Account_Connector
 */

namespace WebberZone\AI_Account_Connector\ChatGPT;

defined( 'ABSPATH' ) || exit;

/** ChatGPT admin. */
class Admin extends \WebberZone\AI_Account_Connector\Admin {
	const PREFIX        = 'wzaiac_chatgpt';
	const OAUTH         = OAuth::class;
	const CONFIG        = Config::class;
	const NONCE         = 'wzaiac_chatgpt_admin';
	const REVOKE_FAILED = 'wzaiac_chatgpt_revoke_failed_';

	/**
	 * Start sign-in, using a new registration only when switching workspace.
	 *
	 * @since 1.1.0
	 * @return array Authorization URL and expiry timestamp.
	 */
	protected static function start_sign_in() {
		// This is an exact flag comparison. Admin::ajax_start() checks the nonce and capability.
		$switch_workspace = isset( $_POST['switch_workspace'] ) && '1' === $_POST['switch_workspace']; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return OAuth::start_sign_in( $switch_workspace );
	}
}

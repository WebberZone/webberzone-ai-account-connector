<?php
/**
 * ChatGPT connectors.
 *
 * @package WebberZone\AI_Account_Connector
 */

namespace WebberZone\AI_Account_Connector\ChatGPT;

defined( 'ABSPATH' ) || exit;

/** ChatGPT connectors. */
class Connectors extends \WebberZone\AI_Account_Connector\Connectors {
	const PROVIDER_ID = PROVIDER_ID;
	const TOKEN_STORE = Token_Store::class;
	const CONFIG      = Config::class;
	const ADMIN       = Admin::class;
	const PREFIX      = 'wzaiac_chatgpt';

	/**
	 * Add workspace switching to the ChatGPT card only.
	 *
	 * @since 1.1.0
	 * @param array $data Existing module data.
	 * @return array
	 */
	public static function module_data( $data ) {
		$data                               = parent::module_data( $data );
		$data['openManually']               = true;
		$data['strings']['preparingSignIn'] = __( 'Preparing the sign-in link…', 'webberzone-ai-account-connector' );
		if ( $data['connected'] || $data['manageUrl'] ) {
			$data['strings']['switchWorkspace']     = __( 'Switch workspace', 'webberzone-ai-account-connector' );
			$data['strings']['switchWorkspaceHelp'] = __( 'Choose the workspace you want to use on the ChatGPT sign-in page and allow plan usage if it is available. Your current connection stays in place until the new sign-in succeeds.', 'webberzone-ai-account-connector' );
		}
		// Keep the direct link in the failed-revocation notice, not on the card.
		unset( $data['manageUrl'] );
		return $data;
	}
}

<?php
/**
 * Provide the optional consent plugin settings for opt-in tests.
 *
 * @package GalleryRandom
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

/**
 * Provide the optional consent plugin settings for opt-in tests.
 */
class PPTU_Frontend {
	/**
	 * Supply the active policy.
	 *
	 * @return array
	 */
	public static function get_settings() {
		return array(
			'enabled'        => 1,
			'respect_gpc'    => 1,
			'policy_version' => '1',
		);
	}
}

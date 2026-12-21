<?php
/**
 * GitHub release integration for the WordPress plugin updater.
 *
 * @package GalleryRandom
 */

defined( 'ABSPATH' ) || exit;

define( 'GALLERY_RENDOM_REPOSITORY', 'https://github.com/lwangdu/gallery-random' );

/**
 * Build the only acceptable production download URL for a stable version.
 *
 * @param string $version Release version without a tag prefix.
 * @return string
 */
function gallery_rendom_package_url( $version ) {
	return GALLERY_RENDOM_REPOSITORY . "/releases/download/v{$version}/gallery-random-{$version}-production.zip";
}

/**
 * Match a published release to its uploaded, checksummed production ZIP.
 *
 * @param mixed $release Decoded GitHub response.
 * @return array|false
 */
function gallery_rendom_release_data( $release ) {
	if ( ! is_array( $release ) || false !== ( $release['draft'] ?? null ) || false !== ( $release['prerelease'] ?? null )
		|| ! is_string( $release['tag_name'] ?? null ) || ! preg_match( '/^v(\d+\.\d+\.\d+)$/D', $release['tag_name'], $matches )
		|| ! is_array( $release['assets'] ?? null ) ) {
		return false;
	}

	$version = $matches[1];
	$package = gallery_rendom_package_url( $version );
	foreach ( $release['assets'] as $asset ) {
		if ( 'uploaded' !== ( $asset['state'] ?? null ) || basename( $package ) !== ( $asset['name'] ?? null )
			|| ( $asset['browser_download_url'] ?? null ) !== $package || ! is_string( $asset['digest'] ?? null )
			|| ! preg_match( '/^sha256:([a-f0-9]{64})$/D', $asset['digest'], $digest ) ) {
			continue;
		}

		return array(
			'slug'                  => 'gallery-random',
			'version'               => $version,
			'url'                   => GALLERY_RENDOM_REPOSITORY . '/releases/tag/v' . $version,
			'package'               => $package,
			'gallery_rendom_sha256' => $digest[1],
		);
	}

	return false;
}

/**
 * Let WordPress schedule, compare and cache this plugin's release checks.
 *
 * @param array|false $update      Previous filter result.
 * @param array       $plugin_data Installed headers.
 * @param string      $plugin_file Relative plugin path.
 * @return array|false
 */
function gallery_rendom_check_update( $update, $plugin_data, $plugin_file ) {
	if ( plugin_basename( GALLERY_RENDOM_PLUGIN_FILE ) !== $plugin_file || GALLERY_RENDOM_REPOSITORY !== ( $plugin_data['UpdateURI'] ?? '' ) ) {
		return $update;
	}

	$response = wp_safe_remote_get(
		'https://api.github.com/repos/lwangdu/gallery-random/releases/latest',
		array(
			'timeout'             => 5,
			'redirection'         => 0,
			'limit_response_size' => 262144,
			'user-agent'          => 'Gallery-Random-Updater',
			'headers'             => array( 'Accept' => 'application/vnd.github+json' ),
		)
	);

	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}

	return gallery_rendom_release_data( json_decode( wp_remote_retrieve_body( $response ), true ) );
}
add_filter( 'update_plugins_github.com', 'gallery_rendom_check_update', 10, 3 );

/**
 * Point the dashboard details dialog at the matching release notes.
 *
 * @param mixed  $result Previous API result.
 * @param string $action Requested API action.
 * @param object $args   API parameters.
 * @return mixed
 */
function gallery_rendom_update_details( $result, $action, $args ) {
	if ( 'plugin_information' !== $action || 'gallery-random' !== ( $args->slug ?? '' ) ) {
		return $result;
	}

	$updates = get_site_transient( 'update_plugins' );
	$file    = plugin_basename( GALLERY_RENDOM_PLUGIN_FILE );
	$offer   = $updates->response[ $file ] ?? $updates->no_update[ $file ] ?? null;
	if ( empty( $offer->gallery_rendom_sha256 ) ) {
		return $result;
	}

	$link = sprintf( '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>', esc_url( $offer->url ), esc_html__( 'Read the release notes on GitHub', 'gallery-random' ) );
	return (object) array(
		'name'          => 'Gallery Random',
		'slug'          => 'gallery-random',
		'version'       => $offer->new_version,
		'homepage'      => GALLERY_RENDOM_REPOSITORY,
		'download_link' => isset( $updates->response[ $file ] ) ? $offer->package : '',
		'sections'      => array(
			'description' => esc_html__( 'Display a random gallery image with a title, description, buttons and an optional caption.', 'gallery-random' ),
			'changelog'   => $link,
		),
	);
}
add_filter( 'plugins_api', 'gallery_rendom_update_details', 10, 3 );

/**
 * Verify the asset against the digest WordPress cached during discovery.
 *
 * @param mixed       $reply      Previous download filter result.
 * @param string      $package    Requested package URL.
 * @param WP_Upgrader $upgrader   Current upgrader.
 * @param array       $extra      Upgrade context.
 * @return mixed
 */
function gallery_rendom_verify_download( $reply, $package, $upgrader, $extra ) {
	$file = plugin_basename( GALLERY_RENDOM_PLUGIN_FILE );
	if ( ( $extra['plugin'] ?? '' ) !== $file || ! ( $upgrader instanceof Plugin_Upgrader ) || is_wp_error( $reply ) ) {
		return $reply;
	}

	$updates = get_site_transient( 'update_plugins' );
	$offer   = $updates->response[ $file ] ?? null;
	if ( empty( $offer->gallery_rendom_sha256 ) || ! preg_match( '/^\d+\.\d+\.\d+$/D', $offer->new_version )
		|| ! version_compare( $offer->new_version, GALLERY_RENDOM_VERSION, '>' )
		|| gallery_rendom_package_url( $offer->new_version ) !== $package ) {
		return new WP_Error( 'gallery_rendom_invalid_update', __( 'Gallery Random could not verify the update. Check for updates again.', 'gallery-random' ) );
	}

	$path = false === $reply ? download_url( $package, 60 ) : $reply;
	if ( is_wp_error( $path ) ) {
		return $path;
	}

	if ( ! is_string( $path ) || ! is_readable( $path ) || ! hash_equals( $offer->gallery_rendom_sha256, hash_file( 'sha256', $path ) ) ) {
		if ( false === $reply ) {
			wp_delete_file( $path );
		}
		return new WP_Error( 'gallery_rendom_checksum', __( 'Gallery Random update cancelled because the ZIP checksum did not match GitHub.', 'gallery-random' ) );
	}

	return $path;
}
add_filter( 'upgrader_pre_download', 'gallery_rendom_verify_download', 10, 4 );

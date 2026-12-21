<?php
/**
 * Standalone regression checks for gallery rendering, caching and consent.
 *
 * @package GalleryRandom
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ );
define( 'DAY_IN_SECONDS', 86400 );

/**
 * Record a callback for lifecycle tests.
 *
 * @param mixed ...$args WordPress arguments.
 * @return void
 */
function add_action( ...$args ) {
	$GLOBALS['actions'][ $args[0] ][] = $args[1];
}

/**
 * Register filters alongside the standalone action fixtures.
 *
 * @param mixed ...$args WordPress arguments.
 */
function add_filter( ...$args ) {
	add_action( ...$args );
}

/**
 * Accept shortcode registration without a registry.
 *
 * @param mixed ...$args WordPress arguments.
 * @return void
 */
function add_shortcode( ...$args ) {}

/**
 * Return the local directory as an asset base.
 *
 * @param string $file Plugin path.
 * @return string
 */
function plugin_dir_url( $file ) {
	return dirname( $file ) . '/';
}

/**
 * Look up a fixture translation.
 *
 * @param mixed  $value Input value.
 * @param string $domain Translation domain.
 * @return string
 */
function __( $value, $domain = '' ) {
	return $GLOBALS['gallery_translations'][ $domain ][ $value ] ?? $value;
}

/**
 * Escape HTML text.
 *
 * @param mixed $value Input value.
 * @return string
 */
function esc_html( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES );
}

/**
 * Escape a quoted attribute.
 *
 * @param mixed $value Input value.
 * @return string
 */
function esc_attr( $value ) {
	return esc_html( $value );
}

/**
 * Print escaped fixture text.
 *
 * @param mixed  $value Input value.
 * @param string $domain Translation domain.
 * @return void
 */
function esc_html_e( $value, $domain = '' ) {
	echo esc_html( $GLOBALS['gallery_translations'][ $domain ][ $value ] ?? $value );
}

/**
 * Strip tags and trim the fixture.
 *
 * @param mixed $value Input value.
 * @return string
 */
function sanitize_text_field( $value ) {
	return trim( wp_strip_all_tags( $value ) );
}

/**
 * Sanitize multiline fixture text.
 *
 * @param mixed $value Input value.
 * @return string
 */
function sanitize_textarea_field( $value ) {
	return sanitize_text_field( $value );
}

/**
 * Reject script URLs in fixtures.
 *
 * @param mixed $value Input value.
 * @return string
 */
function esc_url_raw( $value ) {
	return preg_match( '/^javascript:/i', $value ) ? '' : $value;
}

/**
 * Escape a filtered URL.
 *
 * @param mixed $value Input value.
 * @return string
 */
function esc_url( $value ) {
	return esc_attr( esc_url_raw( $value ) );
}

/**
 * Read a fixture option.
 *
 * @param string $key Lookup key.
 * @param mixed  $fallback Missing option fallback.
 * @return mixed
 */
function get_option( $key, $fallback = false ) {
	return $GLOBALS['options'][ $key ] ?? $fallback;
}

/**
 * Read a single fixture metadata value.
 *
 * @param int    $id Post or attachment ID.
 * @param string $key Lookup key.
 * @return mixed
 */
function get_post_meta( $id, $key ) {
	return $GLOBALS['meta'][ $id ][ $key ] ?? '';
}

/**
 * Read a raw field from the fixture post.
 *
 * @param string $key Lookup key.
 * @param int    $id Post or attachment ID.
 * @return string
 */
function get_post_field( $key, $id ) {
	return $GLOBALS['gallery_test_posts'][ $id ][ $key ] ?? '';
}

/**
 * Remove markup from fixture text.
 *
 * @param mixed $value Input value.
 * @return string
 */
function wp_strip_all_tags( $value ) {
	return strip_tags( $value ); // phpcs:ignore WordPress.WP.AlternativeFunctions.strip_tags_strip_tags -- Implements the standalone wp_strip_all_tags stub.
}

/**
 * Pass through text without shortcodes.
 *
 * @param mixed $value Input value.
 * @return string
 */
function strip_shortcodes( $value ) {
	return $value;
}

/**
 * Validate six-digit hexadecimal colors.
 *
 * @param mixed $value Input value.
 * @return string
 */
function sanitize_hex_color( $value ) {
	return preg_match( '/^#[a-f0-9]{6}$/i', $value ) ? $value : '';
}

/**
 * Merge the supplied shortcode attributes.
 *
 * @param array $defaults Default attributes.
 * @param array $atts Supplied attributes.
 * @return array
 */
function shortcode_atts( $defaults, $atts ) {
	return array_merge( $defaults, $atts );
}

/**
 * Convert a fixture value to a nonnegative integer.
 *
 * @param mixed $value Input value.
 * @return int
 */
function absint( $value ) {
	return abs( (int) $value );
}

/**
 * Generate distinct IDs for repeated renders.
 *
 * @param string $prefix ID prefix.
 * @return string
 */
function wp_unique_id( $prefix = '' ) {
	static $id = 0;
	++$id;
	return $prefix . $id;
}

/**
 * Read the post type during deletion.
 *
 * @param int $id Post or attachment ID.
 * @return string|false
 */
function get_post_type( $id ) {
	return $GLOBALS['post_types'][ $id ] ?? false;
}

/**
 * Record cache invalidation.
 *
 * @param string $key Lookup key.
 * @return void
 */
function delete_transient( $key ) {
	$GLOBALS['deleted_transients'][] = $key;
}

/**
 * Return the configured gallery item IDs.
 *
 * @param string $key Lookup key.
 * @return array|false
 */
function get_transient( $key ) {
	return GALLERY_RENDOM_ITEM_IDS_TRANSIENT === $key ? ( $GLOBALS['item_ids'] ?? array( 1 ) ) : false;
}

/**
 * Remove slashes from cookie text.
 *
 * @param mixed $value Input value.
 * @return string
 */
function wp_unslash( $value ) {
	return stripslashes( $value );
}

/**
 * Simulate WordPress cookie slashing.
 *
 * @param mixed $value Input value.
 * @return string
 */
function wp_slash( $value ) {
	return addslashes( $value );
}

/**
 * Accept style requests without a stylesheet registry.
 *
 * @param mixed ...$args WordPress arguments.
 * @return void
 */
function wp_enqueue_style( ...$args ) {}

/**
 * Record the classic script handle.
 *
 * @param mixed ...$args WordPress arguments.
 * @return void
 */
function wp_enqueue_script( ...$args ) {
	$GLOBALS['enqueued_scripts'][] = $args[0];
}

/**
 * Report whether the block theme has printed the import map.
 *
 * @param string $hook Action name.
 * @return int
 */
function did_action( $hook ) {
	return (int) ( 'wp_head' === $hook && $GLOBALS['gallery_after_head'] );
}

/**
 * Simulate a block theme.
 *
 * @return bool
 */
function wp_is_block_theme() {
	return true;
}

/**
 * Supply the simulated WordPress version.
 *
 * @param string $field Requested site field.
 * @return string
 */
function get_bloginfo( $field ) {
	return 'version' === $field ? $GLOBALS['gallery_test_version'] : '';
}

/**
 * Append a custom class to the block wrapper.
 *
 * @param array $attributes Extra wrapper attributes.
 * @return string
 */
function get_block_wrapper_attributes( $attributes ) {
	return 'class="' . esc_attr( $attributes['class'] ) . ' custom-test"';
}

/**
 * Record classic script registration.
 *
 * @param string $handle Script handle.
 * @return void
 */
function wp_register_script( $handle ) {
	$GLOBALS['registered_scripts'][] = $handle;
}

/**
 * Accept style registration without a registry.
 *
 * @return void
 */
function wp_register_style() {}

if ( in_array( '--modules', $argv, true ) || in_array( '--legacy-modules', $argv, true ) ) {

	/**
	 * Record module registration.
	 *
	 * @param string $id Module identifier.
	 * @return void
	 */
	function wp_register_script_module( $id ) {
		$GLOBALS['registered_scripts'][] = $id;
	}

	/**
	 * Record module enqueue requests.
	 *
	 * @param string $id Module identifier.
	 * @return void
	 */
	function wp_enqueue_script_module( $id ) {
		$GLOBALS['enqueued_scripts'][] = $id;
	}
}

/**
 * Return the unrelated outer post ID.
 *
 * @return int
 */
function get_the_id() {
	return 99;
}

/**
 * Return an image only for the explicitly selected item.
 *
 * @param int $id Post or attachment ID.
 * @return int
 */
function get_post_thumbnail_id( $id = 99 ) {
	return 1 === $id ? $GLOBALS['image_id'] : 0;
}

/**
 * Read the attachment caption.
 *
 * @param int $id Post or attachment ID.
 * @return string
 */
function wp_get_attachment_caption( $id ) {
	return $GLOBALS['captions'][ $id ] ?? '';
}

/**
 * Pass through the short fixture description.
 *
 * @param string $text Fixture text.
 * @return string
 */
function wp_trim_words( $text ) {
	return $text;
}

/**
 * Wrap the single paragraph fixture.
 *
 * @param string $text Fixture text.
 * @return string
 */
function wpautop( $text ) {
	return '<p>' . $text . '</p>';
}

/**
 * Encode fixture data for cookies and interactive context.
 *
 * @param mixed $value Input value.
 * @return string|false
 */
function wp_json_encode( $value ) {
	return json_encode( $value ); // phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode -- Implements the standalone wp_json_encode stub.
}

/**
 * Check the specified post for an image.
 *
 * @param int $id Post or attachment ID.
 * @return bool
 */
function has_post_thumbnail( $id ) {
	return (bool) get_post_thumbnail_id( $id );
}

/**
 * Expose the rendered alternative text for assertions.
 *
 * @param mixed ...$args WordPress arguments.
 * @return string
 */
function wp_get_attachment_image( ...$args ) {
	return '<img alt="' . esc_attr( $args[3]['alt'] ) . '">';
}

/**
 * Pass through trusted fixture markup.
 *
 * @param mixed $value Input value.
 * @return string
 */
function wp_kses_post( $value ) {
	return $value;
}

/**
 * Detect a reset of the outer post context.
 *
 * @return void
 */
function wp_reset_postdata() {
	$GLOBALS['gallery_loop_changed'] = true;
}

require __DIR__ . '/class-wp-query.php';
require dirname( __DIR__ ) . '/gallery-rendom.php';

/**
 * Report an assertion or stop on failure.
 *
 * @param bool   $condition Assertion result.
 * @param string $message Assertion description.
 * @throws RuntimeException When an assertion fails.
 * @return void
 */
function check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( esc_html( $message ) );
	}
	echo 'PASS: ' . esc_html( $message ) . PHP_EOL;
}

$gallery_release_asset = array(
	'name'                 => 'gallery-random-1.2.3-production.zip',
	'state'                => 'uploaded',
	'browser_download_url' => 'https://github.com/lwangdu/gallery-random/releases/download/v1.2.3/gallery-random-1.2.3-production.zip',
	'digest'               => 'sha256:' . str_repeat( 'a', 64 ),
);
$gallery_release       = array(
	'tag_name'   => 'v1.2.3',
	'draft'      => false,
	'prerelease' => false,
	'assets'     => array( $gallery_release_asset ),
);
$gallery_offer         = gallery_rendom_release_data( $gallery_release );
check( '1.2.3' === $gallery_offer['version'] && $gallery_release_asset['browser_download_url'] === $gallery_offer['package'] && str_repeat( 'a', 64 ) === $gallery_offer['gallery_rendom_sha256'], 'A stable GitHub release supplies the exact production ZIP and digest' );
check( false === gallery_rendom_release_data( null ), 'Reject invalid release JSON' );
foreach ( array(
	array( 'draft' => true ),
	array( 'prerelease' => true ),
	array( 'tag_name' => 'v1.2.3-rc1' ),
	array( 'tag_name' => 'v1.2.4' ),
	array( 'assets' => array() ),
) as $gallery_override ) {
	check( false === gallery_rendom_release_data( array_merge( $gallery_release, $gallery_override ) ), 'Skip drafts, prereleases and missing or mismatched assets' );
}
foreach ( array(
	'name'                 => 'source.zip',
	'state'                => 'starter',
	'browser_download_url' => 'https://example.org/gallery-random-1.2.3-production.zip',
	'digest'               => 'sha256:invalid',
) as $gallery_key => $gallery_value ) {
	$gallery_invalid                              = $gallery_release;
	$gallery_invalid['assets'][0][ $gallery_key ] = $gallery_value;
	check( false === gallery_rendom_release_data( $gallery_invalid ), 'Reject invalid release asset ' . $gallery_key );
}

$modern                          = in_array( '--modules', $argv, true );
$GLOBALS['gallery_after_head']   = in_array( '--late', $argv, true );
$GLOBALS['gallery_test_version'] = $modern ? '6.8' : '6.7';
$expected_script                 = $modern && ! $GLOBALS['gallery_after_head'] ? 'gallery-random/view' : 'gallery-random';
$expected_handles                = $modern ? array( 'gallery-random/view', 'gallery-random' ) : array( 'gallery-random' );
gallery_rendom_register_assets();
check( $expected_handles === $GLOBALS['registered_scripts'], 'Register the fallback and only supported modules' );
$GLOBALS['gallery_translations']['gallery-random']     = array(
	'Show image caption' => 'Afficher',
	'Hide image caption' => 'Masquer',
);
$GLOBALS['options']['gallery_rendom_content_defaults'] = array(
	'title'           => 'Shared title',
	'description'     => 'Shared description',
	'primary_label'   => 'Explore',
	'primary_url'     => 'https://example.com',
	'secondary_label' => 'About',
	'secondary_url'   => 'https://example.com/about',
	'image_position'  => 'center top',
);
$content = gallery_rendom_get_item_content( 1 );
check( $content === $GLOBALS['options']['gallery_rendom_content_defaults'], 'Blank fields inherit all defaults' );
$GLOBALS['gallery_test_posts'][1]                     = array(
	'post_title'   => 'Image title',
	'post_content' => '<p>Image description</p>',
);
$GLOBALS['meta'][1]['_gallery_rendom_primary_label']  = 'Custom label';
$GLOBALS['meta'][1]['_gallery_rendom_image_position'] = 'left center';
$content = gallery_rendom_get_item_content( 1 );
check( 'Image title' === $content['title'] && 'Image description' === $content['description'], 'Item title and content override defaults' );
check( 'Custom label' === $content['primary_label'] && 'https://example.com' === $content['primary_url'], 'Button fields inherit independently' );
check( 'left center' === $content['image_position'], 'Explicit focal position overrides default' );
$GLOBALS['meta'][1]['_gallery_rendom_use_default_title'] = '1';
check( 'Shared title' === gallery_rendom_get_item_content( 1 )['title'], 'Checked item title override uses the shared default title' );
$GLOBALS['meta'][1]['_gallery_rendom_use_default_title'] = '';
$GLOBALS['gallery_test_posts'][1]['post_excerpt']        = 'Item excerpt';
check( 'Item excerpt' === gallery_rendom_get_item_content( 1 )['description'], 'Excerpt takes priority over content' );
$GLOBALS['gallery_test_posts'][1] = array(
	'post_title'   => '  ',
	'post_content' => '<!-- wp:paragraph --><p></p><!-- /wp:paragraph -->',
);
check( 'Shared description' === gallery_rendom_get_item_content( 1 )['description'], 'Empty block markup inherits description' );
check( 'Shared title' === gallery_rendom_get_item_content( 1 )['title'], 'Whitespace title inherits default' );
check( '' === gallery_rendom_sanitize_optional_position( '' ), 'Blank focal position remains blank for storage' );
$clean = gallery_rendom_sanitize_content_defaults(
	array(
		'title'          => array(),
		'primary_url'    => 'javascript:alert(1)',
		'image_position' => 'bad',
		'caption'        => 'Not allowed',
	)
);
check( '' === $clean['title'] && '' === $clean['primary_url'] && 'center center' === $clean['image_position'] && ! isset( $clean['caption'] ), 'Malformed values and unknown settings are rejected' );
check( 'center center' === gallery_rendom_sanitize_content_defaults( 'invalid' )['image_position'], 'Malformed option has safe defaults' );
$GLOBALS['image_id']      = 10;
$GLOBALS['test_password'] = 'protected';
check( '' === gallery_rendom_render_shortcode( array() ), 'Protected item is rejected even if returned by a query filter' );
check( '' === gallery_rendom_render_block( array() ), 'Block rejects protected results after retry' );
unset( $GLOBALS['test_password'] );
$GLOBALS['captions'][10]                       = 'Media caption <script>alert(1)</script>';
$GLOBALS['meta'][1]['_gallery_rendom_caption'] = 'Legacy caption';
$GLOBALS['enqueued_scripts']                   = array();
$html = gallery_rendom_render_shortcode( array() );
check( array( $expected_script ) === $GLOBALS['enqueued_scripts'], 'Enqueue the registered caption script' );
check( empty( $GLOBALS['gallery_loop_changed'] ), 'Rendering preserves the caller loop' );
check( false === strpos( $html, 'custom-test' ) && false !== strpos( gallery_rendom_render_block( array() ), 'gallery-rendom--hero custom-test' ), 'Only blocks apply wrapper attributes' );
check( false !== strpos( $html, 'Afficher' ) && false !== strpos( $html, 'Masquer' ), 'Both caption labels are translated' );
check( false !== strpos( $html, 'data-wp-interactive="galleryRandom"' ), 'Caption enables its script and interactive markup' );
check( false !== strpos( $html, 'Media caption &lt;script&gt;' ) && false === strpos( $html, 'Legacy caption' ), 'Caption comes from attachment and is escaped' );
check( false !== strpos( $html, '<img alt="">' ), 'Decorative image does not repeat the heading' );
check( strpos( $html, 'class="gallery-rendom__caption"' ) < strpos( $html, 'class="gallery-rendom__body"' ), 'Caption precedes the gallery body in reading order' );
$GLOBALS['meta'][10]['_wp_attachment_image_alt'] = 'Forest canopy';
check( false !== strpos( gallery_rendom_render_block( array() ), 'alt="Forest canopy"' ), 'Block retains the featured image alternative' );
check( false !== strpos( $html, ' hidden>' ) && false !== strpos( $html, 'aria-expanded="false"' ), 'Caption starts hidden with collapsed button' );
check( false !== strpos( $html, 'Shared title' ) && false !== strpos( $html, 'Shared description' ), 'Renderer uses inherited content' );
$second_html = gallery_rendom_render_shortcode( array() );
preg_match_all( '/\bid="([^"]+)"/', $html . $second_html, $ids );
check( count( $ids[1] ) === count( array_unique( $ids[1] ) ), 'Repeated gallery items have unique HTML IDs' );
foreach ( array( $html, $second_html ) as $instance ) {
	preg_match_all( '/aria-(?:controls|labelledby|describedby)="([^"]+)"/', $instance, $references );
	foreach ( $references[1] as $reference ) {
		check( false !== strpos( $instance, 'id="' . $reference . '"' ), 'Accessibility reference targets its own gallery instance' );
	}
}
$GLOBALS['post_types'][1]      = 'gallery_rendom_item';
$GLOBALS['deleted_transients'] = array();
foreach ( $GLOBALS['actions']['before_delete_post'] ?? array() as $callback ) {
	$callback( 1 );
}
check( array( GALLERY_RENDOM_ITEM_IDS_TRANSIENT ) === $GLOBALS['deleted_transients'], 'Permanent deletion clears cache while the post still exists' );
$GLOBALS['deleted_transients'] = array();
$GLOBALS['post_types'][2]      = 'post';
gallery_rendom_clear_item_ids_cache( 2 );
check( array() === $GLOBALS['deleted_transients'], 'Unrelated post deletion leaves gallery cache intact' );
$GLOBALS['captions'][10]     = '';
$GLOBALS['enqueued_scripts'] = array();
$html                        = gallery_rendom_render_shortcode( array() );
check( array() === $GLOBALS['enqueued_scripts'] && false === strpos( $html, 'data-wp-interactive' ) && false === strpos( $html, 'data-wp-context' ) && false === strpos( $html, 'data-wp-on-document' ), 'Captionless hero needs no caption script or interactive markup' );
check( false === strpos( $html, 'gallery-rendom__info' ), 'Empty attachment caption hides info button despite legacy caption' );
$GLOBALS['image_id'] = 0;
check( false === strpos( gallery_rendom_render_shortcode( array() ), 'gallery-rendom__info' ), 'Missing featured image has no caption control' );
check( array() === $GLOBALS['enqueued_scripts'], 'Missing image does not enqueue caption behavior' );
$GLOBALS['image_id']     = 10;
$GLOBALS['captions'][10] = 'Caption on a later gallery';
gallery_rendom_render_shortcode( array() );
check( count( $GLOBALS['enqueued_scripts'] ) === 1, 'A later captioned gallery still enqueues behavior after a captionless gallery' );
$GLOBALS['options'] = array();
$html               = gallery_rendom_render_shortcode( array() );
check( false === strpos( $html, 'aria-labelledby=' ) && false === strpos( $html, 'class="gallery-rendom__title"' ), 'Missing title omits empty heading and label reference' );
check( ! gallery_rendom_has_functional_consent(), 'No consent provider means no personalization' );
if ( ! class_exists( 'PPTU_Frontend' ) ) {
	require __DIR__ . '/class-pptu-frontend.php';
}
$choice                  = array(
	'policy'     => '1',
	'categories' => array(
		'functional' => true,
		'analytics'  => false,
		'marketing'  => false,
	),
);
$_COOKIE['pptu_consent'] = wp_slash( str_replace( 'true', '<b>true</b>', wp_json_encode( $choice ) ) );
check( ! gallery_rendom_has_functional_consent(), 'Reject malformed consent even if sanitization produces valid JSON' );
foreach ( array( false, 'false', 1, null ) as $invalid ) {
	$invalid_choice                             = $choice;
	$invalid_choice['categories']['functional'] = $invalid;
	$_COOKIE['pptu_consent']                    = wp_slash( wp_json_encode( $invalid_choice ) );
	check( ! gallery_rendom_has_functional_consent(), 'Require boolean true' );
}
$_COOKIE['pptu_consent'] = wp_slash( wp_json_encode( array_merge( $choice, array( 'policy' => 'old' ) ) ) );
check( ! gallery_rendom_has_functional_consent(), 'Ignore stale policy' );
$_COOKIE['pptu_consent'] = wp_slash( wp_json_encode( $choice ) );
$_SERVER['HTTP_SEC_GPC'] = '1';
check( ! gallery_rendom_has_functional_consent(), 'Respect GPC' );
unset( $_SERVER['HTTP_SEC_GPC'] );
check( gallery_rendom_has_functional_consent(), 'Allow a valid functional choice' );
$GLOBALS['item_ids']                   = array( 11, 22 );
$_COOKIE[ GALLERY_RENDOM_LAST_COOKIE ] = '11';
check( 22 === gallery_rendom_get_random_item_id(), 'Selection handles a gap at the start after excluding the previous item' );
$_COOKIE[ GALLERY_RENDOM_LAST_COOKIE ] = '22';
check( 11 === gallery_rendom_get_random_item_id(), 'Selection excludes the last item at the end of the list' );
$GLOBALS['item_ids'] = array( 22 );
check( 22 === gallery_rendom_get_random_item_id(), 'One-item gallery still renders when it matches the cookie' );
$GLOBALS['item_ids'] = array();
check( 0 === gallery_rendom_get_random_item_id(), 'Empty gallery returns no item' );
$GLOBALS['item_ids']                   = array( 11, 22, 33 );
$_COOKIE[ GALLERY_RENDOM_LAST_COOKIE ] = '22';
for ( $attempt = 0; $attempt < 100; ++$attempt ) {
	if ( ! in_array( gallery_rendom_get_random_item_id(), array( 11, 33 ), true ) ) {
		throw new RuntimeException( 'Selection repeated the previous item or returned an invalid ID' );
	}
}
check( true, 'Repeated draws preserve valid selections and avoid the previous item' );
echo "All checks passed. These isolated stubs do not replace WordPress browser testing.\n";

<?php
/**
 * Plugin Name: Gallery Random
 * Description: Displays one randomized hero gallery image with title, description, buttons, and click-to-view captions.
 * Version: 1.1.0
 * Update URI: https://github.com/lwangdu/gallery-random
 * Author: Lobsang Wangdu
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.0
 * Text Domain: gallery-random
 *
 * @package GalleryRandom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GALLERY_RENDOM_VERSION', '1.1.0' );
define( 'GALLERY_RENDOM_LAST_COOKIE', 'gallery_rendom_last_item' );
define( 'GALLERY_RENDOM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'GALLERY_RENDOM_DEFAULT_CONTENT_BACKGROUND', '#f6f4ef' );
define( 'GALLERY_RENDOM_DEFAULT_TITLE_COLOR', '#1f1f1f' );
define( 'GALLERY_RENDOM_DEFAULT_DESCRIPTION_COLOR', '#3f3f3f' );
define( 'GALLERY_RENDOM_DEFAULT_BUTTON_BACKGROUND', '#004a89' );
define( 'GALLERY_RENDOM_DEFAULT_BUTTON_TEXT', '#ffffff' );
define( 'GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_BACKGROUND', '#003764' );
define( 'GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_TEXT', '#ffffff' );
define( 'GALLERY_RENDOM_ITEM_IDS_TRANSIENT', 'gallery_rendom_item_ids' );

define( 'GALLERY_RENDOM_PLUGIN_FILE', __FILE__ );
require_once __DIR__ . '/github-updates.php';

/**
 * Register gallery item post type.
 */
function gallery_rendom_register_post_type() {
	$labels = array(
		'name'               => __( 'Gallery Random Items', 'gallery-random' ),
		'singular_name'      => __( 'Gallery Random Item', 'gallery-random' ),
		'add_new_item'       => __( 'Add New Gallery Item', 'gallery-random' ),
		'edit_item'          => __( 'Edit Gallery Item', 'gallery-random' ),
		'new_item'           => __( 'New Gallery Item', 'gallery-random' ),
		'view_item'          => __( 'View Gallery Item', 'gallery-random' ),
		'search_items'       => __( 'Search Gallery Items', 'gallery-random' ),
		'not_found'          => __( 'No gallery items found.', 'gallery-random' ),
		'not_found_in_trash' => __( 'No gallery items found in Trash.', 'gallery-random' ),
		'menu_name'          => __( 'Gallery Random', 'gallery-random' ),
	);

	register_post_type(
		'gallery_rendom_item',
		array(
			'labels'       => $labels,
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-gallery',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'gallery_rendom_register_post_type' );

/**
 * Register the block editor wrapper for the shortcode.
 */
function gallery_rendom_register_block() {
	wp_register_script(
		'gallery-random-block',
		GALLERY_RENDOM_PLUGIN_URL . 'assets/gallery-random-block.js',
		array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n', 'wp-server-side-render' ),
		GALLERY_RENDOM_VERSION,
		true
	);

	wp_set_script_translations( 'gallery-random-block', 'gallery-random' );

	register_block_type(
		'gallery-random/random-hero',
		array(
			'api_version'     => 2,
			'editor_script'   => 'gallery-random-block',
			'render_callback' => 'gallery_rendom_render_block',
			'attributes'      => array(
				'headingLevel' => array(
					'type'    => 'number',
					'default' => 2,
				),
			),
		)
	);

	register_block_type(
		'gallery-rendom/random-hero',
		array(
			'api_version'     => 2,
			'render_callback' => 'gallery_rendom_render_block',
			'attributes'      => array(
				'headingLevel' => array(
					'type'    => 'number',
					'default' => 2,
				),
			),
		)
	);
}
add_action( 'init', 'gallery_rendom_register_block' );

/**
 * Add item settings meta box.
 */
function gallery_rendom_add_meta_boxes() {
	add_meta_box(
		'gallery_rendom_details',
		__( 'Gallery Item Details', 'gallery-random' ),
		'gallery_rendom_render_meta_box',
		'gallery_rendom_item',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'gallery_rendom_add_meta_boxes' );

/**
 * Render meta box fields.
 *
 * @param WP_Post $post Current post.
 */
function gallery_rendom_render_meta_box( $post ) {
	wp_nonce_field( 'gallery_rendom_save_meta', 'gallery_rendom_meta_nonce' );

	$primary_label      = get_post_meta( $post->ID, '_gallery_rendom_primary_label', true );
	$primary_url        = get_post_meta( $post->ID, '_gallery_rendom_primary_url', true );
	$secondary_label    = get_post_meta( $post->ID, '_gallery_rendom_secondary_label', true );
	$secondary_url      = get_post_meta( $post->ID, '_gallery_rendom_secondary_url', true );
	$image_position     = get_post_meta( $post->ID, '_gallery_rendom_image_position', true );
	$use_default_title  = '1' === get_post_meta( $post->ID, '_gallery_rendom_use_default_title', true );
	$featured_image_tip = __( 'Set the Featured Image caption and alternative text in the Media Library. Describe meaningful images and leave alternative text empty for decorative images. Leave description and button fields blank to use Settings > Gallery Random defaults. The excerpt takes priority over editor content for the description.', 'gallery-random' );
	?>
	<p><?php echo esc_html( $featured_image_tip ); ?></p>
	<p>
		<label>
			<input type="checkbox" name="gallery_rendom_use_default_title" value="1" <?php checked( $use_default_title ); ?>>
			<?php esc_html_e( 'Use the default gallery title for this item', 'gallery-random' ); ?>
		</label>
	</p>

	<p>
		<label for="gallery_rendom_image_position"><strong><?php esc_html_e( 'Image Focal Position', 'gallery-random' ); ?></strong></label>
		<select class="widefat" id="gallery_rendom_image_position" name="gallery_rendom_image_position">
			<option value="" <?php selected( $image_position, '' ); ?>><?php esc_html_e( 'Use plugin default', 'gallery-random' ); ?></option>
			<?php
			$image_positions = array(
				'center center' => __( 'Center', 'gallery-random' ),
				'center top'    => __( 'Top', 'gallery-random' ),
				'center bottom' => __( 'Bottom', 'gallery-random' ),
				'left center'   => __( 'Left', 'gallery-random' ),
				'right center'  => __( 'Right', 'gallery-random' ),
			);

			foreach ( $image_positions as $value => $label ) :
				?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $image_position, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>

	<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
		<p>
			<label for="gallery_rendom_primary_label"><strong><?php esc_html_e( 'Primary Button Text', 'gallery-random' ); ?></strong></label>
			<input class="widefat" id="gallery_rendom_primary_label" name="gallery_rendom_primary_label" type="text" value="<?php echo esc_attr( $primary_label ); ?>">
		</p>
		<p>
			<label for="gallery_rendom_primary_url"><strong><?php esc_html_e( 'Primary Button URL', 'gallery-random' ); ?></strong></label>
			<input class="widefat" id="gallery_rendom_primary_url" name="gallery_rendom_primary_url" type="url" value="<?php echo esc_url( $primary_url ); ?>">
		</p>
		<p>
			<label for="gallery_rendom_secondary_label"><strong><?php esc_html_e( 'Secondary Button Text', 'gallery-random' ); ?></strong></label>
			<input class="widefat" id="gallery_rendom_secondary_label" name="gallery_rendom_secondary_label" type="text" value="<?php echo esc_attr( $secondary_label ); ?>">
		</p>
		<p>
			<label for="gallery_rendom_secondary_url"><strong><?php esc_html_e( 'Secondary Button URL', 'gallery-random' ); ?></strong></label>
			<input class="widefat" id="gallery_rendom_secondary_url" name="gallery_rendom_secondary_url" type="url" value="<?php echo esc_url( $secondary_url ); ?>">
		</p>
	</div>
	<?php
}

/**
 * Save gallery item meta.
 *
 * @param int $post_id Current post ID.
 */
function gallery_rendom_save_meta( $post_id ) {
	if ( ! isset( $_POST['gallery_rendom_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gallery_rendom_meta_nonce'] ) ), 'gallery_rendom_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields            = array(
		'gallery_rendom_primary_label',
		'gallery_rendom_primary_url',
		'gallery_rendom_secondary_label',
		'gallery_rendom_secondary_url',
		'gallery_rendom_image_position',
	);
	$use_default_title = isset( $_POST['gallery_rendom_use_default_title'] ) ? '1' : '';
	if ( '' === $use_default_title ) {
		delete_post_meta( $post_id, '_gallery_rendom_use_default_title' );
	} else {
		update_post_meta( $post_id, '_gallery_rendom_use_default_title', $use_default_title );
	}

	foreach ( $fields as $field_name ) {
		$meta_key = '_' . $field_name;
		$value    = '';
		if ( isset( $_POST[ $field_name ] ) ) {
			if ( ! is_string( $_POST[ $field_name ] ) ) {
				continue;
			}
			if ( in_array( $field_name, array( 'gallery_rendom_primary_url', 'gallery_rendom_secondary_url' ), true ) ) {
				$value = esc_url_raw( wp_unslash( $_POST[ $field_name ] ) );
			} else {
				$value = sanitize_text_field( wp_unslash( $_POST[ $field_name ] ) );
				if ( 'gallery_rendom_image_position' === $field_name ) {
					$value = gallery_rendom_sanitize_optional_position( $value );
				}
			}
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $value );
		}
	}
}
add_action( 'save_post_gallery_rendom_item', 'gallery_rendom_save_meta' );

/**
 * Clear cached gallery item IDs when item content changes.
 *
 * @param int $post_id Changed post ID.
 */
function gallery_rendom_clear_item_ids_cache( $post_id = 0 ) {
	if ( $post_id && 'gallery_rendom_item' !== get_post_type( $post_id ) ) {
		return;
	}

	delete_transient( GALLERY_RENDOM_ITEM_IDS_TRANSIENT );
}
add_action( 'save_post_gallery_rendom_item', 'gallery_rendom_clear_item_ids_cache' );
add_action( 'before_delete_post', 'gallery_rendom_clear_item_ids_cache' );
add_action( 'trashed_post', 'gallery_rendom_clear_item_ids_cache' );
add_action( 'untrashed_post', 'gallery_rendom_clear_item_ids_cache' );

/**
 * Add plugin settings page.
 */
function gallery_rendom_add_settings_page() {
	add_options_page(
		__( 'Gallery Random Settings', 'gallery-random' ),
		__( 'Gallery Random', 'gallery-random' ),
		'manage_options',
		'gallery-random-settings',
		'gallery_rendom_render_settings_page'
	);
	add_submenu_page(
		'edit.php?post_type=gallery_rendom_item',
		__( 'Gallery Random Settings', 'gallery-random' ),
		__( 'Settings', 'gallery-random' ),
		'manage_options',
		'gallery-random-settings',
		'gallery_rendom_render_settings_page'
	);
}
add_action( 'admin_menu', 'gallery_rendom_add_settings_page' );

/**
 * Register plugin settings.
 */
function gallery_rendom_register_settings() {
	register_setting(
		'gallery_rendom_settings',
		'gallery_rendom_content_defaults',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'gallery_rendom_sanitize_content_defaults',
			'default'           => array(),
		)
	);
	$settings = array(
		'gallery_rendom_content_background'      => GALLERY_RENDOM_DEFAULT_CONTENT_BACKGROUND,
		'gallery_rendom_title_color'             => GALLERY_RENDOM_DEFAULT_TITLE_COLOR,
		'gallery_rendom_description_color'       => GALLERY_RENDOM_DEFAULT_DESCRIPTION_COLOR,
		'gallery_rendom_button_background'       => GALLERY_RENDOM_DEFAULT_BUTTON_BACKGROUND,
		'gallery_rendom_button_text'             => GALLERY_RENDOM_DEFAULT_BUTTON_TEXT,
		'gallery_rendom_button_hover_background' => GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_BACKGROUND,
		'gallery_rendom_button_hover_text'       => GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_TEXT,
	);

	foreach ( $settings as $setting_name => $default ) {
		register_setting(
			'gallery_rendom_settings',
			$setting_name,
			array(
				'type'              => 'string',
				'sanitize_callback' => 'gallery_rendom_sanitize_hex_color',
				'default'           => $default,
			)
		);
	}
}
add_action( 'admin_init', 'gallery_rendom_register_settings' );

/**
 * Render plugin settings page.
 */
function gallery_rendom_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$content_background = gallery_rendom_get_content_background();
	$text_colors        = gallery_rendom_get_text_colors();
	$button_colors      = gallery_rendom_get_button_colors();
	$reset_notice_key   = 'gallery_rendom_reset_notice_' . get_current_user_id();
	$show_reset_notice  = get_transient( $reset_notice_key );

	if ( $show_reset_notice ) {
		delete_transient( $reset_notice_key );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Gallery Random Settings', 'gallery-random' ); ?></h1>
		<?php if ( $show_reset_notice ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Gallery Random color settings were reset to defaults.', 'gallery-random' ); ?></p>
			</div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'gallery_rendom_settings' ); ?>
			<?php gallery_rendom_render_content_defaults(); ?>
			<h2><?php esc_html_e( 'Colors', 'gallery-random' ); ?></h2>
			<p id="gallery-rendom-color-format"><?php esc_html_e( 'Enter six hexadecimal digits for each color, with or without # (for example, #004a89).', 'gallery-random' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="gallery_rendom_content_background"><?php esc_html_e( 'Text Area Background Color', 'gallery-random' ); ?></label>
					</th>
					<td>
						<input class="regular-text" id="gallery_rendom_content_background" name="gallery_rendom_content_background" type="text" value="<?php echo esc_attr( $content_background ); ?>" aria-describedby="gallery-rendom-color-format gallery_rendom_content_background-help" pattern="^#?[0-9a-fA-F]{6}$" placeholder="#f6f4ef">
						<p id="gallery_rendom_content_background-help" class="description"><?php esc_html_e( 'This controls the right-side title, description, and button area background.', 'gallery-random' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="gallery_rendom_title_color"><?php esc_html_e( 'Title Text Color', 'gallery-random' ); ?></label>
					</th>
					<td>
						<input class="regular-text" id="gallery_rendom_title_color" name="gallery_rendom_title_color" type="text" value="<?php echo esc_attr( $text_colors['title'] ); ?>" aria-describedby="gallery-rendom-color-format gallery_rendom_title_color-help" pattern="^#?[0-9a-fA-F]{6}$" placeholder="#1f1f1f">
						<p id="gallery_rendom_title_color-help" class="description"><?php esc_html_e( 'Title color for the text area.', 'gallery-random' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="gallery_rendom_description_color"><?php esc_html_e( 'Description Text Color', 'gallery-random' ); ?></label>
					</th>
					<td>
						<input class="regular-text" id="gallery_rendom_description_color" name="gallery_rendom_description_color" type="text" value="<?php echo esc_attr( $text_colors['description'] ); ?>" aria-describedby="gallery-rendom-color-format gallery_rendom_description_color-help" pattern="^#?[0-9a-fA-F]{6}$" placeholder="#3f3f3f">
						<p id="gallery_rendom_description_color-help" class="description"><?php esc_html_e( 'Description color for the text area.', 'gallery-random' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="gallery_rendom_button_background"><?php esc_html_e( 'Button Background Color', 'gallery-random' ); ?></label>
					</th>
					<td>
						<input class="regular-text" id="gallery_rendom_button_background" name="gallery_rendom_button_background" type="text" value="<?php echo esc_attr( $button_colors['background'] ); ?>" aria-describedby="gallery-rendom-color-format gallery_rendom_button_background-help" pattern="^#?[0-9a-fA-F]{6}$" placeholder="#004a89">
						<p id="gallery_rendom_button_background-help" class="description"><?php esc_html_e( 'Primary button background and secondary button border/text color.', 'gallery-random' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="gallery_rendom_button_text"><?php esc_html_e( 'Button Text Color', 'gallery-random' ); ?></label>
					</th>
					<td>
						<input class="regular-text" id="gallery_rendom_button_text" name="gallery_rendom_button_text" type="text" value="<?php echo esc_attr( $button_colors['text'] ); ?>" aria-describedby="gallery-rendom-color-format gallery_rendom_button_text-help" pattern="^#?[0-9a-fA-F]{6}$" placeholder="#ffffff">
						<p id="gallery_rendom_button_text-help" class="description"><?php esc_html_e( 'Primary button text color.', 'gallery-random' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="gallery_rendom_button_hover_background"><?php esc_html_e( 'Button Hover Background Color', 'gallery-random' ); ?></label>
					</th>
					<td>
						<input class="regular-text" id="gallery_rendom_button_hover_background" name="gallery_rendom_button_hover_background" type="text" value="<?php echo esc_attr( $button_colors['hover_background'] ); ?>" aria-describedby="gallery-rendom-color-format gallery_rendom_button_hover_background-help" pattern="^#?[0-9a-fA-F]{6}$" placeholder="#003764">
						<p id="gallery_rendom_button_hover_background-help" class="description"><?php esc_html_e( 'Primary button hover background and secondary button hover background.', 'gallery-random' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="gallery_rendom_button_hover_text"><?php esc_html_e( 'Button Hover Text Color', 'gallery-random' ); ?></label>
					</th>
					<td>
						<input class="regular-text" id="gallery_rendom_button_hover_text" name="gallery_rendom_button_hover_text" type="text" value="<?php echo esc_attr( $button_colors['hover_text'] ); ?>" aria-describedby="gallery-rendom-color-format gallery_rendom_button_hover_text-help" pattern="^#?[0-9a-fA-F]{6}$" placeholder="#ffffff">
						<p id="gallery_rendom_button_hover_text-help" class="description"><?php esc_html_e( 'Button text color on hover and focus.', 'gallery-random' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<hr>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="gallery_rendom_reset_colors">
			<?php wp_nonce_field( 'gallery_rendom_reset_colors' ); ?>
			<p><?php esc_html_e( 'Reset all Gallery Random color settings to their default values.', 'gallery-random' ); ?></p>
			<?php submit_button( __( 'Reset to Default Colors', 'gallery-random' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/**
 * Reset plugin color settings to defaults.
 */
function gallery_rendom_reset_colors() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to reset these settings.', 'gallery-random' ) );
	}

	check_admin_referer( 'gallery_rendom_reset_colors' );

	update_option( 'gallery_rendom_content_background', GALLERY_RENDOM_DEFAULT_CONTENT_BACKGROUND );
	update_option( 'gallery_rendom_title_color', GALLERY_RENDOM_DEFAULT_TITLE_COLOR );
	update_option( 'gallery_rendom_description_color', GALLERY_RENDOM_DEFAULT_DESCRIPTION_COLOR );
	update_option( 'gallery_rendom_button_background', GALLERY_RENDOM_DEFAULT_BUTTON_BACKGROUND );
	update_option( 'gallery_rendom_button_text', GALLERY_RENDOM_DEFAULT_BUTTON_TEXT );
	update_option( 'gallery_rendom_button_hover_background', GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_BACKGROUND );
	update_option( 'gallery_rendom_button_hover_text', GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_TEXT );

	set_transient( 'gallery_rendom_reset_notice_' . get_current_user_id(), 1, MINUTE_IN_SECONDS );

	wp_safe_redirect(
		admin_url( 'edit.php?post_type=gallery_rendom_item&page=gallery-random-settings' )
	);
	exit;
}
add_action( 'admin_post_gallery_rendom_reset_colors', 'gallery_rendom_reset_colors' );

/**
 * Sanitize a hex color value.
 *
 * @param string $value Raw color.
 * @return string
 */
function gallery_rendom_sanitize_hex_color( $value ) {
	$value = trim( (string) $value );

	if ( $value && '#' !== $value[0] ) {
		$value = '#' . $value;
	}

	$color = sanitize_hex_color( $value );

	return $color ? $color : '';
}

/**
 * Get an option color with fallback.
 *
 * @param string $option_name Option name.
 * @param string $fallback    Default hex color.
 * @return string
 */
function gallery_rendom_get_color_option( $option_name, $fallback ) {
	$color = gallery_rendom_sanitize_hex_color( get_option( $option_name, $fallback ) );

	return $color ? $color : $fallback;
}

/**
 * Get configured content background color.
 *
 * @return string
 */
function gallery_rendom_get_content_background() {
	return gallery_rendom_get_color_option( 'gallery_rendom_content_background', GALLERY_RENDOM_DEFAULT_CONTENT_BACKGROUND );
}

/**
 * Get configured text colors.
 *
 * @return array
 */
function gallery_rendom_get_text_colors() {
	return array(
		'title'       => gallery_rendom_get_color_option( 'gallery_rendom_title_color', GALLERY_RENDOM_DEFAULT_TITLE_COLOR ),
		'description' => gallery_rendom_get_color_option( 'gallery_rendom_description_color', GALLERY_RENDOM_DEFAULT_DESCRIPTION_COLOR ),
	);
}

/**
 * Get configured button colors.
 *
 * @return array
 */
function gallery_rendom_get_button_colors() {
	return array(
		'background'       => gallery_rendom_get_color_option( 'gallery_rendom_button_background', GALLERY_RENDOM_DEFAULT_BUTTON_BACKGROUND ),
		'text'             => gallery_rendom_get_color_option( 'gallery_rendom_button_text', GALLERY_RENDOM_DEFAULT_BUTTON_TEXT ),
		'hover_background' => gallery_rendom_get_color_option( 'gallery_rendom_button_hover_background', GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_BACKGROUND ),
		'hover_text'       => gallery_rendom_get_color_option( 'gallery_rendom_button_hover_text', GALLERY_RENDOM_DEFAULT_BUTTON_HOVER_TEXT ),
	);
}

/**
 * Sanitize the object-position value used for hero image cropping.
 *
 * @param string $value Raw object-position value.
 * @return string
 */
function gallery_rendom_sanitize_image_position( $value ) {
	$allowed_positions = array(
		'center center',
		'center top',
		'center bottom',
		'left center',
		'right center',
	);

	return in_array( $value, $allowed_positions, true ) ? $value : 'center center';
}

/**
 * Sanitize an optional per-item focal position, preserving inheritance.
 *
 * @param string $value Submitted position.
 * @return string
 */
function gallery_rendom_sanitize_optional_position( $value ) {
	return is_string( $value ) && '' !== trim( $value ) ? gallery_rendom_sanitize_image_position( $value ) : '';
}

/**
 * Get labels for shared content settings.
 *
 * @return array
 */
function gallery_rendom_content_fields() {
	return array(
		'title'           => __( 'Gallery Title', 'gallery-random' ),
		'description'     => __( 'Gallery Description', 'gallery-random' ),
		'primary_label'   => __( 'Primary Button Text', 'gallery-random' ),
		'primary_url'     => __( 'Primary Button URL', 'gallery-random' ),
		'secondary_label' => __( 'Secondary Button Text', 'gallery-random' ),
		'secondary_url'   => __( 'Secondary Button URL', 'gallery-random' ),
		'image_position'  => __( 'Image Focal Position', 'gallery-random' ),
	);
}

/**
 * Sanitize shared content, accepting only known scalar fields.
 *
 * @param mixed $input Submitted settings.
 * @return array
 */
function gallery_rendom_sanitize_content_defaults( $input ) {
	$input  = is_array( $input ) ? $input : array();
	$result = array();
	foreach ( gallery_rendom_content_fields() as $key => $label ) {
		$value = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? trim( $input[ $key ] ) : '';
		if ( 'image_position' === $key ) {
			$result[ $key ] = gallery_rendom_sanitize_image_position( $value );
		} elseif ( in_array( $key, array( 'primary_url', 'secondary_url' ), true ) ) {
			$result[ $key ] = esc_url_raw( $value );
		} elseif ( 'description' === $key ) {
			$result[ $key ] = sanitize_textarea_field( $value );
		} else {
			$result[ $key ] = sanitize_text_field( $value );
		}
	}
	return $result;
}

/**
 * Resolve blank item fields against shared defaults without copying data.
 *
 * @param int $post_id Gallery item ID.
 * @return array
 */
function gallery_rendom_get_item_content( $post_id ) {
	$content = gallery_rendom_sanitize_content_defaults( get_option( 'gallery_rendom_content_defaults', array() ) );
	foreach ( $content as $key => $default ) {
		if ( 'title' === $key ) {
			$use_default_title = '1' === get_post_meta( $post_id, '_gallery_rendom_use_default_title', true );
			$value             = $use_default_title ? '' : get_post_field( 'post_title', $post_id, 'raw' );
		} elseif ( 'description' === $key ) {
			$value = trim( wp_strip_all_tags( get_post_field( 'post_excerpt', $post_id, 'raw' ) ) );
			if ( '' === $value ) {
				$value = wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post_id, 'raw' ) ) );
			}
		} else {
			$value = get_post_meta( $post_id, '_gallery_rendom_' . $key, true );
		}
		if ( is_string( $value ) && '' !== trim( $value ) ) {
			$content[ $key ] = trim( $value );
		}
	}
	$content['image_position'] = gallery_rendom_sanitize_image_position( $content['image_position'] );
	return $content;
}

/**
 * Render accessible controls for plugin-wide content defaults.
 */
function gallery_rendom_render_content_defaults() {
	$defaults  = gallery_rendom_sanitize_content_defaults( get_option( 'gallery_rendom_content_defaults', array() ) );
	$positions = array(
		'center center' => __( 'Center', 'gallery-random' ),
		'center top'    => __( 'Top', 'gallery-random' ),
		'center bottom' => __( 'Bottom', 'gallery-random' ),
		'left center'   => __( 'Left', 'gallery-random' ),
		'right center'  => __( 'Right', 'gallery-random' ),
	);
	?>
	<h2><?php esc_html_e( 'Default Gallery Content', 'gallery-random' ); ?></h2>
	<p><?php esc_html_e( 'Blank item fields use these defaults. Each button needs both text and a URL. Captions always come from the featured image in the Media Library.', 'gallery-random' ); ?></p>
	<table class="form-table" role="presentation">
		<?php foreach ( gallery_rendom_content_fields() as $key => $label ) : ?>
			<tr>
				<th scope="row"><label for="gallery-default-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
				<td>
					<?php if ( 'description' === $key ) : ?>
						<textarea class="large-text" rows="4" id="gallery-default-<?php echo esc_attr( $key ); ?>" name="gallery_rendom_content_defaults[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $defaults[ $key ] ); ?></textarea>
					<?php elseif ( 'image_position' === $key ) : ?>
						<select id="gallery-default-<?php echo esc_attr( $key ); ?>" name="gallery_rendom_content_defaults[<?php echo esc_attr( $key ); ?>]">
							<?php foreach ( $positions as $position => $position_label ) : ?>
								<option value="<?php echo esc_attr( $position ); ?>" <?php selected( $defaults[ $key ], $position ); ?>><?php echo esc_html( $position_label ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input class="regular-text" type="<?php echo in_array( $key, array( 'primary_url', 'secondary_url' ), true ) ? 'url' : 'text'; ?>" id="gallery-default-<?php echo esc_attr( $key ); ?>" name="gallery_rendom_content_defaults[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $defaults[ $key ] ); ?>">
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
}

/**
 * The caption module imports withSyncEvent, available since WordPress 6.8.
 *
 * @return bool
 */
function gallery_rendom_supports_caption_module() {
	return function_exists( 'wp_register_script_module' )
		&& function_exists( 'wp_enqueue_script_module' )
		&& version_compare( get_bloginfo( 'version' ), '6.8', '>=' );
}

/**
 * Register front-end assets.
 */
function gallery_rendom_register_assets() {
	wp_register_style(
		'gallery-random',
		GALLERY_RENDOM_PLUGIN_URL . 'assets/gallery-random.css',
		array(),
		GALLERY_RENDOM_VERSION
	);

	if ( gallery_rendom_supports_caption_module() ) {
		wp_register_script_module(
			'gallery-random/view',
			GALLERY_RENDOM_PLUGIN_URL . 'assets/gallery-random-view.js',
			array( '@wordpress/interactivity' ),
			GALLERY_RENDOM_VERSION
		);
	}
	wp_register_script(
		'gallery-random',
		GALLERY_RENDOM_PLUGIN_URL . 'assets/gallery-random.js',
		array(),
		GALLERY_RENDOM_VERSION,
		true
	);
}
add_action( 'init', 'gallery_rendom_register_assets' );

/**
 * Enqueue the best available frontend behavior script.
 */
function gallery_rendom_enqueue_frontend_behavior() {
	// Block themes print the import map in wp_head. Use one handler for all instances.
	static $use_module = null;
	if ( null === $use_module ) {
		$use_module = gallery_rendom_supports_caption_module();
		if ( $use_module && did_action( 'wp_head' ) && wp_is_block_theme() ) {
			$use_module = false;
		}
	}

	if ( $use_module ) {
		wp_enqueue_script_module( 'gallery-random/view' );
	} else {
		wp_enqueue_script( 'gallery-random' );
	}
}

/**
 * Choose one random gallery item, avoiding the item shown on the previous load.
 *
 * @return int
 */
function gallery_rendom_get_random_item_id() {
	$item_ids = get_transient( GALLERY_RENDOM_ITEM_IDS_TRANSIENT );

	if ( false === $item_ids ) {
		$item_ids = get_posts(
			array(
				'post_type'              => 'gallery_rendom_item',
				'post_status'            => 'publish',
				'has_password'           => false,
				'posts_per_page'         => -1,
				'fields'                 => 'ids',
				'orderby'                => 'menu_order',
				'order'                  => 'ASC',
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'cache_results'          => false,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$item_ids = array_map( 'absint', $item_ids );

		set_transient( GALLERY_RENDOM_ITEM_IDS_TRANSIENT, $item_ids, DAY_IN_SECONDS );
	}

	if ( ! $item_ids ) {
		return 0;
	}

	$last_item_id = gallery_rendom_has_functional_consent() && isset( $_COOKIE[ GALLERY_RENDOM_LAST_COOKIE ] ) ? absint( wp_unslash( $_COOKIE[ GALLERY_RENDOM_LAST_COOKIE ] ) ) : 0;
	// Cached IDs are already normalized; array_rand() also accepts non-sequential keys.
	$choices = array_diff( $item_ids, array( $last_item_id ) );

	if ( ! $choices ) {
		$choices = $item_ids;
	}

	return absint( $choices[ array_rand( $choices ) ] );
}

/**
 * Only use the previous selection for a current, explicit Functional choice.
 *
 * @return bool
 */
function gallery_rendom_has_functional_consent() {
	if ( ! class_exists( 'PPTU_Frontend' ) || ! isset( $_COOKIE['pptu_consent'] ) || ! is_string( $_COOKIE['pptu_consent'] ) ) {
		return false;
	}

	$settings = PPTU_Frontend::get_settings();
	$gpc      = isset( $_SERVER['HTTP_SEC_GPC'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_SEC_GPC'] ) ) : '';
	if ( empty( $settings['enabled'] ) || ( ! empty( $settings['respect_gpc'] ) && '1' === $gpc ) ) {
		return false;
	}

	// PHP has already URL-decoded the cookie. Validate the JSON fields individually.
	$json = sanitize_text_field( wp_unslash( $_COOKIE['pptu_consent'] ) );
	if ( wp_slash( $json ) !== $_COOKIE['pptu_consent'] ) {
		return false;
	}
	$choice = json_decode( $json, true );
	if ( ( $choice['policy'] ?? null ) !== (string) $settings['policy_version'] ) {
		return false;
	}
	foreach ( array( 'functional', 'analytics', 'marketing' ) as $category ) {
		if ( ! is_bool( $choice['categories'][ $category ] ?? null ) ) {
			return false;
		}
	}

	return $choice['categories']['functional'];
}

/**
 * Let the browser remember the displayed item only after Functional consent.
 *
 * @param int $item_id Rendered gallery item ID.
 */
function gallery_rendom_remember_rendered_item( $item_id ) {
	if ( ! $item_id || ! function_exists( 'pptu_register_consent_script' ) || ! class_exists( 'PPTU_Frontend' ) ) {
		return;
	}

	$settings = PPTU_Frontend::get_settings();
	if ( empty( $settings['enabled'] ) || ! pptu_register_consent_script( 'gallery-random-memory', 'functional' ) ) {
		return;
	}

	wp_enqueue_script( 'gallery-random-memory', GALLERY_RENDOM_PLUGIN_URL . 'assets/gallery-random-memory.js', array(), GALLERY_RENDOM_VERSION, true );
}

/**
 * Render one randomized gallery hero shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function gallery_rendom_render_shortcode( $atts ) {
	return gallery_rendom_render_hero( $atts, false );
}

/**
 * Render a validated gallery item without changing the calling loop.
 *
 * @param array $atts     Shortcode attributes.
 * @param bool  $is_block Whether to apply the current block's wrapper attributes.
 * @return string
 */
function gallery_rendom_render_hero( $atts, $is_block ) {
	$atts = shortcode_atts(
		array(
			'heading_level' => 2,
			'orderby'       => 'rand',
		),
		$atts,
		'gallery_rendom'
	);

	$heading_level = min( 6, max( 1, absint( $atts['heading_level'] ) ) );
	$heading_tag   = 'h' . $heading_level;

	// A pre-upgrade transient may include protected items. Refresh at most once.
	for ( $attempt = 0; $attempt < 2; ++$attempt ) {
		$selected_item_id = gallery_rendom_get_random_item_id();
		if ( ! $selected_item_id ) {
			return '';
		}

		$query = new WP_Query(
			array(
				'post_type'           => 'gallery_rendom_item',
				'post_status'         => 'publish',
				'has_password'        => false,
				'posts_per_page'      => 1,
				'p'                   => $selected_item_id,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);

		$item = $query->post;
		if ( 1 === $query->post_count && $item && $selected_item_id === $item->ID
			&& 'gallery_rendom_item' === $item->post_type && 'publish' === $item->post_status
			&& '' === $item->post_password ) {
			break;
		}
		gallery_rendom_clear_item_ids_cache();
		$query = null;
	}

	if ( ! $query ) {
		return '';
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		// Some full-page caches decide before shortcodes run; exclude pages manually if this is too late.
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Shared page-cache opt-out requires this exact constant.
	}

	gallery_rendom_remember_rendered_item( $selected_item_id );
	wp_enqueue_style( 'gallery-random' );
	if ( class_exists( 'PPTU_Frontend' ) ) {
		wp_enqueue_script( 'gallery-random-focus', GALLERY_RENDOM_PLUGIN_URL . 'assets/gallery-random-focus.js', array(), GALLERY_RENDOM_VERSION, true );
	}

	$post_id            = $item->ID;
	$content            = gallery_rendom_get_item_content( $post_id );
	$title              = $content['title'];
	$image_id           = get_post_thumbnail_id( $post_id );
	$caption            = $image_id ? trim( (string) wp_get_attachment_caption( $image_id ) ) : '';
	$image_position     = $content['image_position'];
	$content_background = gallery_rendom_get_content_background();
	$text_colors        = gallery_rendom_get_text_colors();
	$button_colors      = gallery_rendom_get_button_colors();
	$style              = sprintf(
		'--gallery-rendom-content-background:%1$s;--gallery-rendom-title-color:%2$s;--gallery-rendom-description-color:%3$s;--gallery-rendom-button-background:%4$s;--gallery-rendom-button-text:%5$s;--gallery-rendom-button-hover-background:%6$s;--gallery-rendom-button-hover-text:%7$s;',
		esc_attr( $content_background ),
		esc_attr( $text_colors['title'] ),
		esc_attr( $text_colors['description'] ),
		esc_attr( $button_colors['background'] ),
		esc_attr( $button_colors['text'] ),
		esc_attr( $button_colors['hover_background'] ),
		esc_attr( $button_colors['hover_text'] )
	);
	$primary_label      = $content['primary_label'];
	$primary_url        = $content['primary_url'];
	$secondary_label    = $content['secondary_label'];
	$secondary_url      = $content['secondary_url'];
	$instance_id        = wp_unique_id( 'gallery-rendom-' );
	$title_id           = $instance_id . '-title';
	$description_id     = $instance_id . '-description';
	$caption_id         = $instance_id . '-caption';
	$description        = $content['description'];
	$description        = trim( wp_trim_words( $description, 32, '&hellip;' ) );
	$description_html   = $description ? wpautop( $description ) : '';
	$describedby        = array();

	if ( $description ) {
		$describedby[] = $description_id;
	}

	if ( $caption ) {
		gallery_rendom_enqueue_frontend_behavior();
	}

	$context = array(
		'isCaptionOpen'   => false,
		'showCaptionText' => __( 'Show image caption', 'gallery-random' ),
		'hideCaptionText' => __( 'Hide image caption', 'gallery-random' ),
	);

	$classes = 'alignfull gallery-rendom gallery-rendom--hero';
	ob_start();
	?>
	<div
		<?php
		if ( $is_block ) {
			echo get_block_wrapper_attributes( array( 'class' => $classes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes each wrapper attribute.
		} else {
			echo 'class="' . esc_attr( $classes ) . '"';
		}
		?>
		data-gallery-item="<?php echo esc_attr( $selected_item_id ); ?>">
		<article class="gallery-rendom__item" style="<?php echo esc_attr( $style ); ?>"
		<?php
		if ( $caption ) :
			?>
			data-wp-interactive="galleryRandom" data-wp-context="<?php echo esc_attr( wp_json_encode( $context ) ); ?>" data-wp-on-document--keydown="actions.closeCaptionOnEscape"<?php endif; ?><?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ''; ?><?php echo $describedby ? ' aria-describedby="' . esc_attr( implode( ' ', $describedby ) ) . '"' : ''; ?>>
			<div class="gallery-rendom__media">
				<?php
				if ( $image_id && has_post_thumbnail( $post_id ) ) {
					$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );

					echo wp_get_attachment_image(
						$image_id,
						'full',
						false,
						array(
							'alt'   => $image_alt,
							'class' => 'gallery-rendom__image',
							'style' => '--gallery-rendom-object-position:' . esc_attr( $image_position ) . ';',
						)
					);
				}
				?>
				<?php if ( $caption ) : ?>
					<button class="gallery-rendom__info" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $caption_id ); ?>" data-wp-on--click="actions.toggleCaption" data-wp-bind--aria-expanded="context.isCaptionOpen">
						<span aria-hidden="true">i</span>
						<span class="screen-reader-text" data-wp-text="state.captionButtonLabel"><?php esc_html_e( 'Show image caption', 'gallery-random' ); ?></span>
					</button>
				<?php endif; ?>
			</div>

			<?php if ( $caption ) : ?>
				<p class="gallery-rendom__caption" id="<?php echo esc_attr( $caption_id ); ?>" role="note" aria-live="polite" data-wp-bind--hidden="!context.isCaptionOpen" hidden><?php echo esc_html( $caption ); ?></p>
			<?php endif; ?>
			<div class="gallery-rendom__body">
				<?php if ( '' !== $title ) : ?>
					<<?php echo esc_html( $heading_tag ); ?> class="gallery-rendom__title" id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $title ); ?></<?php echo esc_html( $heading_tag ); ?>>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<div class="gallery-rendom__description" id="<?php echo esc_attr( $description_id ); ?>"><?php echo wp_kses_post( $description_html ); ?></div>
				<?php endif; ?>

				<?php if ( ( $primary_label && $primary_url ) || ( $secondary_label && $secondary_url ) ) : ?>
					<div class="gallery-rendom__actions">
						<?php if ( $primary_label && $primary_url ) : ?>
							<a class="gallery-rendom__button gallery-rendom__button--primary" href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $primary_label ); ?></a>
						<?php endif; ?>
						<?php if ( $secondary_label && $secondary_url ) : ?>
							<a class="gallery-rendom__button gallery-rendom__button--secondary" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_label ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>

			</div>
		</article>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Render the block using the shortcode renderer so editor and shortcode output stay aligned.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function gallery_rendom_render_block( $attributes ) {
	return gallery_rendom_render_hero(
		array(
			'heading_level' => isset( $attributes['headingLevel'] ) ? absint( $attributes['headingLevel'] ) : 2,
		),
		true
	);
}

// Keep the misspelled legacy shortcodes for existing content compatibility.
add_shortcode( 'gallery_random', 'gallery_rendom_render_shortcode' );
add_shortcode( 'gallery-random', 'gallery_rendom_render_shortcode' );
add_shortcode( 'gallery_rendom', 'gallery_rendom_render_shortcode' );
add_shortcode( 'gallery-rendom', 'gallery_rendom_render_shortcode' );

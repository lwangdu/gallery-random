<?php
/**
 * Return a single gallery post with a configurable password.
 *
 * @package GalleryRandom
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

/**
 * Return a single gallery post with a configurable password.
 */
class WP_Query {
	/**
	 * Selected gallery item.
	 *
	 * @var object
	 */
	public $post;

	/**
	 * Number of matches.
	 *
	 * @var int
	 */
	public $post_count = 1;

	/**
	 * Whether the item is still available.
	 *
	 * @var bool
	 */
	private $pending = true;

	/**
	 * Build the selected item.
	 *
	 * @param array $args Query arguments.
	 */
	public function __construct( $args ) {
		$this->post = (object) array(
			'ID'            => $args['p'],
			'post_type'     => 'gallery_rendom_item',
			'post_status'   => 'publish',
			'post_password' => $GLOBALS['test_password'] ?? '',
		);
	}

	/**
	 * Check for an unconsumed item.
	 *
	 * @return bool
	 */
	public function have_posts() {
		return $this->pending;
	}

	/**
	 * Detect unwanted changes to the caller's loop.
	 */
	public function the_post() {
		$this->pending                   = false;
		$GLOBALS['gallery_loop_changed'] = true;
	}
}

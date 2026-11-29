<?php
/**
 * Bootstrap: loads files and attaches hooks.
 *
 * @package SidcraftRestaurant
 */

namespace SidcraftRestaurant;

defined( 'ABSPATH' ) || exit;

/**
 * Class Plugin
 */
final class Plugin {

	/**
	 * Instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Template loader.
	 *
	 * @var Templates
	 */
	public $templates;

	/**
	 * Renderer.
	 *
	 * @var Renderer
	 */
	public $renderer;

	/**
	 * Singleton.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Load and hook everything.
	 */
	public function boot() {
		foreach ( array(
			'includes/helpers.php',
			'includes/class-dietary.php',
			'includes/class-post-types.php',
			'includes/class-item.php',
			'includes/class-section.php',
			'includes/class-menu.php',
			'includes/class-templates.php',
			'includes/class-renderer.php',
			'includes/class-schema.php',
			'includes/class-ordering.php',
			'includes/class-frontend.php',
			'includes/class-units.php',
			'includes/class-blocks.php',
			'includes/class-patterns.php',
			'includes/class-widget.php',
			'includes/class-compat.php',
			'includes/delivery/class-platforms.php',
			'includes/delivery/class-couriers.php',
			'includes/delivery/class-delivery.php',
			'includes/delivery/class-zones.php',
			'includes/service/class-hours.php',
			'includes/service/class-schedule.php',
			'includes/service/class-availability.php',
			'includes/service/class-allergens.php',
			'includes/service/class-deals.php',
			'includes/service/class-kitchen.php',
			'includes/service/class-tips.php',
			'includes/service/class-dine-in.php',
			'includes/service/class-bookings.php',
		) as $file ) {
			require_once SIDREST_PATH . $file;
		}

		$this->templates = new Templates();
		$this->renderer  = new Renderer();

		( new Post_Types() )->hooks();
		( new Schema() )->hooks();
		( new Ordering() )->hooks();
		( new Frontend() )->hooks();
		( new Units() )->hooks();
		( new Blocks() )->hooks();
		( new Patterns() )->hooks();
		( new Compat() )->hooks();
		( new Delivery\Delivery() )->hooks();
		// 1.2.0: hours and order-ahead times, availability, kitchen, meal deals, tips, dine-in, reservations, zones.
		( new Delivery\Zones() )->hooks();
		( new Service\Schedule() )->hooks();
		( new Service\Availability() )->hooks();
		( new Service\Deals() )->hooks();
		( new Service\Kitchen() )->hooks();
		( new Service\Tips() )->hooks();
		( new Service\Dine_In() )->hooks();
		( new Service\Bookings() )->hooks();
		add_action( 'widgets_init', array( __NAMESPACE__ . '\\Widget', 'register' ) );

		if ( is_admin() ) {
			require_once SIDREST_PATH . 'includes/admin/class-admin.php';
			require_once SIDREST_PATH . 'includes/admin/class-settings.php';
			require_once SIDREST_PATH . 'includes/admin/class-other-plugins.php';
			require_once SIDREST_PATH . 'includes/admin/class-qr.php';
			require_once SIDREST_PATH . 'includes/admin/class-delivery-admin.php';
			require_once SIDREST_PATH . 'includes/admin/class-extras.php';
			require_once SIDREST_PATH . 'includes/admin/class-kitchen-admin.php';
			require_once SIDREST_PATH . 'includes/admin/class-bookings-admin.php';
			( new Admin\Admin() )->hooks();
			( new Admin\Settings() )->hooks();
			// "More from Sidcraft": a folded card above the Menus list (the plugin's main screen).
			add_action(
				'admin_notices',
				static function () {
					$screen = get_current_screen();
					if ( $screen && 'edit-' . Post_Types::MENU === $screen->id && current_user_can( manage_cap() ) ) {
						Admin\Other_Plugins::render( 'sidcraft-restaurant-for-sidcraft-commerce', false );
					}
				}
			);
			( new Admin\Qr() )->hooks();
			( new Admin\Delivery_Admin() )->hooks();
			( new Admin\Extras() )->hooks();
			( new Admin\Kitchen_Admin() )->hooks();
			( new Admin\Bookings_Admin() )->hooks();
		}

		/**
		 * Fires after Sidcraft Restaurant has loaded.
		 *
		 * @param Plugin $plugin This instance.
		 */
		do_action( 'sidrest_loaded', $this );
	}
}

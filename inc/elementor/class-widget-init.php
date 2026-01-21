<?php

namespace Togo_Visa\Elementor;

use Elementor\Plugin;

defined('ABSPATH') || exit;

class Widget_Init
{

	private static $_instance = null;

	public static function instance()
	{
		if (is_null(self::$_instance)) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	function __construct()
	{
		add_shortcode('togo-visa-template', [$this, 'togo_visa_template_elementor']);
		add_action('elementor/elements/categories_registered', [$this, 'add_elementor_widget_categories']);

		// Registered Widgets.
		add_action('elementor/widgets/widgets_registered', [$this, 'init_widgets']);

		add_action('elementor/frontend/after_register_scripts', [$this, 'after_register_scripts']);
	}

	public function after_register_scripts()
	{
		// Reserved for future widget scripts
	}

	/**
	 * @param \Elementor\Elements_Manager $elements_manager
	 *
	 * Add category.
	 */
	function add_elementor_widget_categories($elements_manager)
	{
		$elements_manager->add_category('single-visas', [
			'title' => esc_html__('Single Visas', 'togo-visa'),
			'icon'  => 'fa fa-plug',
		]);
	}

	/**
	 * Init Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since  1.0.0
	 *
	 * @access public
	 */
	public function init_widgets()
	{
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/base.php';

		// General widgets
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/visa-search-form.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/my-wishlist.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/my-bookings.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/my-reviews.php';

		// Single visa widgets
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/heading.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/location.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/featured-image.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/overview.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/requirements.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/info-cards.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/eligibility.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/additional-services.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/faqs.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/application-form.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/wishlist.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/reviews.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/single-visas/related.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/visa-list.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/visa-grid.php';
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/visa-steps.php';

		// Register general widgets
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_Visa_Search_Form());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_My_Wishlist());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_My_Bookings());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_My_Reviews());

		// Register single visa widgets
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Heading());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Location());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Featured_Image());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Overview());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Requirements());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Info_Cards());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Eligibility());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Additional_Services());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_FAQs());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Application_Form());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Wishlist());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Reviews());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Single_Visas\Widget_Related());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_Visa_List());
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_Visa_Grid());
        Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_Visa_Steps());
		
		require_once TOGO_VISA_PATH . 'inc/elementor/widgets/visa-taxonomy-list.php';
		Plugin::instance()->widgets_manager->register(new \Togo_Visa\Elementor\Widget_Visa_Taxonomy_List());
	}

	public function togo_visa_template_elementor($atts)
	{
		if (!class_exists('Elementor\\Plugin')) {
			return '';
		}
		if (!isset($atts['id']) || empty($atts['id'])) {
			return '';
		}

		$post_id = $atts['id'];
		$response = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($post_id);
		return $response;
	}
}

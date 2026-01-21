<?php

/**
 * My Visa Bookings widget.
 *
 * @package Togo_Visa\Elementor
 */

namespace Togo_Visa\Elementor;

use Elementor\Controls_Manager;

defined('ABSPATH') || exit;

/**
 * Class My Visa Bookings Widget.
 *
 * @package Togo_Visa\Elementor
 */
class Widget_My_Bookings extends Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-my-bookings';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('My Visa Bookings', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-calendar';
    }

    /**
     * Register the controls for the widget.
     *
     * @return void
     */
    protected function _register_controls()
    {
        $this->add_content_section();
    }

    /**
     * Add the content section for the widget.
     *
     * @return void
     */
    protected function add_content_section()
    {
        /**
         * Content section.
         *
         * @var array The content section.
         */
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Show filter
        $this->add_control(
            'show_filter',
            [
                'label' => __('Show Filter', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'togo-visa'),
                'label_off' => __('Hide', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Number of posts
        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Posts per page', 'togo-visa'),
                'type' => Controls_Manager::NUMBER,
                'default' => 10,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render the widget output.
     *
     * @return void
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        
        $args = [
            'show_filter' => $settings['show_filter'],
            'posts_per_page' => $settings['posts_per_page'],
        ];
        
        // Check if viewing booking detail
        if (isset($_GET['view_visa']) && !empty($_GET['view_visa'])) {
            $template_path = TOGO_VISA_PATH . 'templates/my-booking-detail.php';
        } else {
            $template_path = TOGO_VISA_PATH . 'templates/my-bookings.php';
        }
        
        if (file_exists($template_path)) {
            include $template_path;
        }
    }
}

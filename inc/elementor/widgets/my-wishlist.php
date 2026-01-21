<?php

/**
 * My Wishlist widget.
 *
 * @package Togo_Visa\Elementor
 */

namespace Togo_Visa\Elementor;

use Elementor\Controls_Manager;

defined('ABSPATH') || exit;

/**
 * Class My Wishlist Widget.
 *
 * @package Togo_Visa\Elementor
 */
class Widget_My_Wishlist extends Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-my-wishlist';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('My Visa Wishlist', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-heart';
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

        // Columns responsive control
        $this->add_responsive_control(
            'columns',
            [
                'label' => __('Columns', 'togo-visa'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => __('1', 'togo-visa'),
                    '2' => __('2', 'togo-visa'),
                    '3' => __('3', 'togo-visa'),
                    '4' => __('4', 'togo-visa'),
                ],
                'default' => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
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
        
        $columns = $settings['columns'] ? $settings['columns'] : 3;
        $columns_tablet = isset($settings['columns_tablet']) && !empty($settings['columns_tablet']) ? $settings['columns_tablet'] : 2;
        $columns_mobile = isset($settings['columns_mobile']) && !empty($settings['columns_mobile']) ? $settings['columns_mobile'] : 1;
        
        $args = [
            'columns' => $columns,
            'columns_tablet' => $columns_tablet,
            'columns_mobile' => $columns_mobile,
        ];
        
        $template_path = TOGO_VISA_PATH . 'templates/my-wishlist.php';
        if (file_exists($template_path)) {
            include $template_path;
        }
    }
}

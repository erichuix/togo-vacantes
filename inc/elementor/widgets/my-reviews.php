<?php

/**
 * My Visa Reviews widget.
 *
 * @package Togo_Visa\Elementor
 */

namespace Togo_Visa\Elementor;

use Elementor\Controls_Manager;

defined('ABSPATH') || exit;

/**
 * Class My Visa Reviews Widget.
 *
 * @package Togo_Visa\Elementor
 */
class Widget_My_Reviews extends Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-my-reviews';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('My Visa Reviews', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-review';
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
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Review Criteria
        $this->add_control(
            'review_criteria',
            [
                'label' => __('Review Criteria', 'togo-visa'),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'text',
                        'label' => __('Criteria Name', 'togo-visa'),
                        'type' => Controls_Manager::TEXT,
                        'default' => __('Overall Rating', 'togo-visa'),
                        'label_block' => true,
                    ],
                ],
                'default' => [
                    [
                        'text' => __('Service Quality', 'togo-visa'),
                    ],
                    [
                        'text' => __('Processing Speed', 'togo-visa'),
                    ],
                    [
                        'text' => __('Communication', 'togo-visa'),
                    ],
                    [
                        'text' => __('Overall Experience', 'togo-visa'),
                    ],
                ],
                'title_field' => '{{{ text }}}',
            ]
        );

        // Max Stars
        $this->add_control(
            'max_stars',
            [
                'label' => __('Maximum Stars', 'togo-visa'),
                'type' => Controls_Manager::NUMBER,
                'default' => 5,
                'min' => 3,
                'max' => 10,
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
        
        $template_path = TOGO_VISA_PATH . 'templates/my-reviews.php';
        if (file_exists($template_path)) {
            include $template_path;
        }
    }
}

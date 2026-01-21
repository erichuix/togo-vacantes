<?php

/**
 * Visa Location widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined('ABSPATH') || exit;

/**
 * Class Widget_Location.
 *
 * A widget for displaying visa destination/location.
 *
 * @package Togo_Visa
 */
class Widget_Location extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-location';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Location', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-map-pin';
    }

    public function get_categories()
    {
        return ['single-visas'];
    }

    /**
     * Register the controls for the widget.
     *
     * @return void
     */
    protected function _register_controls()
    {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .togo-visa-location',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-location' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-location' => 'background-color: {{VALUE}}',
                ],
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
        if (!is_singular('togo_visa')) {
            return;
        }
        $id = get_the_ID();

        // Get destination taxonomy terms
        $destinations = get_the_terms($id, 'togo_visa_destination');

        if ($destinations && !is_wp_error($destinations)) {
            foreach ($destinations as $destination) {
                // Get country code from term meta
                $country_code = get_term_meta($destination->term_id, 'country_code', true);
                
                echo '<div class="togo-visa-location">';
                if (!empty($country_code)) {
                    echo '<span class="location-code">' . esc_html($country_code) . '</span> ';
                }
                echo '<span class="location-name">' . esc_html($destination->name) . '</span>';
                echo '</div>';
            }
        }
    }
}

<?php

/**
 * Visa Additional Services widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

defined('ABSPATH') || exit;

/**
 * Class Widget_Additional_Services.
 *
 * A widget for displaying additional visa services.
 *
 * @package Togo_Visa
 */
class Widget_Additional_Services extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-additional-services';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Additional Services', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-bullet-list';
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

        $this->add_control(
            'heading',
            [
                'label' => __('Heading', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Additional Services', 'togo-visa'),
            ]
        );

        $this->add_control(
            'currency_symbol',
            [
                'label' => __('Currency Symbol', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => '$',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_heading',
            [
                'label' => __('Heading', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .services-heading',
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .services-heading' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Service Item Style
        $this->start_controls_section(
            'style_service',
            [
                'label' => __('Service Item', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'service_border',
                'label' => __('Border', 'togo-visa'),
                'selector' => '{{WRAPPER}} .service-item',
            ]
        );

        $this->add_control(
            'service_background',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .service-item' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'service_padding',
            [
                'label' => __('Padding', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .service-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        // Get additional services from meta
        $services = get_post_meta($id, 'visa_additional_services', true);

        if (!empty($services) && is_array($services)) {
            echo '<div class="togo-visa-additional-services">';
            
            if (!empty($settings['heading'])) {
                echo '<h3 class="services-heading">' . esc_html($settings['heading']) . '</h3>';
            }
            
            echo '<div class="services-list">';
            
            foreach ($services as $service) {
                if (!empty($service['name'])) {
                    echo '<div class="service-item">';
                    echo '<div class="service-header">';
                    echo '<h4 class="service-name">' . esc_html($service['name']) . '</h4>';
                    
                    if (!empty($service['price'])) {
                        echo '<span class="service-price">' . esc_html($settings['currency_symbol']) . esc_html($service['price']) . '</span>';
                    }
                    
                    echo '</div>'; // .service-header
                    
                    if (!empty($service['duration'])) {
                        echo '<div class="service-duration">' . esc_html($service['duration']) . '</div>';
                    }
                    
                    if (!empty($service['description'])) {
                        echo '<div class="service-description">' . esc_html($service['description']) . '</div>';
                    }
                    
                    echo '</div>'; // .service-item
                }
            }
            
            echo '</div>'; // .services-list
            echo '</div>'; // .togo-visa-additional-services
            
            // Add default styles
            echo '<style>
                .togo-visa-additional-services .services-list {
                    margin-top: 20px;
                }
                .togo-visa-additional-services .service-item {
                    margin-bottom: 15px;
                    padding: 15px;
                    border: 1px solid #e0e0e0;
                    border-radius: 4px;
                }
                .togo-visa-additional-services .service-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 10px;
                }
                .togo-visa-additional-services .service-name {
                    margin: 0;
                    font-size: 18px;
                    font-weight: 600;
                }
                .togo-visa-additional-services .service-price {
                    font-size: 20px;
                    font-weight: 700;
                    color: #2271b1;
                }
                .togo-visa-additional-services .service-duration {
                    color: #666;
                    font-size: 14px;
                    margin-bottom: 8px;
                }
                .togo-visa-additional-services .service-description {
                    color: #444;
                    line-height: 1.6;
                }
            </style>';
        }
    }
}

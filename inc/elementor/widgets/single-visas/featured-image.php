<?php

/**
 * Visa Featured Image widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

defined('ABSPATH') || exit;

/**
 * Class Widget_Featured_Image.
 *
 * A widget for displaying visa featured image.
 *
 * @package Togo_Visa
 */
class Widget_Featured_Image extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-featured-image';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Featured Image', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-featured-image';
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
                'label' => __('Settings', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image_size',
            [
                'label' => __('Image Size', 'togo-visa'),
                'type' => Controls_Manager::SELECT,
                'default' => 'full',
                'options' => [
                    'thumbnail' => __('Thumbnail', 'togo-visa'),
                    'medium' => __('Medium', 'togo-visa'),
                    'medium_large' => __('Medium Large', 'togo-visa'),
                    'large' => __('Large', 'togo-visa'),
                    'full' => __('Full', 'togo-visa'),
                ],
            ]
        );

        $this->add_control(
            'enable_gradient',
            [
                'label' => __('Enable Gradient Overlay', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'togo-visa'),
                'label_off' => __('No', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'background_size',
            [
                'label' => __('Background Size', 'togo-visa'),
                'type' => Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'cover' => __('Cover', 'togo-visa'),
                    'contain' => __('Contain', 'togo-visa'),
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label' => __('Width', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'vw'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 0,
                        'max' => 2000,
                    ],
                    'vw' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-featured-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => __('Height', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-featured-image img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;',
                ],
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label' => __('Border Radius', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-featured-image img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border',
                'selector' => '{{WRAPPER}} .togo-visa-featured-image img',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'selector' => '{{WRAPPER}} .togo-visa-featured-image img',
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

        // Get featured image
        if (has_post_thumbnail($id)) {
            $image_size = $settings['image_size'];
            $enable_gradient = $settings['enable_gradient'];
            
            $wrapper_class = 'togo-visa-featured-image';
            if ($enable_gradient === 'yes') {
                $wrapper_class .= ' has-gradient';
            }
            
            echo '<div class="' . esc_attr($wrapper_class) . '">';
            echo get_the_post_thumbnail($id, $image_size);
            if ($enable_gradient === 'yes') {
                echo '<div class="featured-image-gradient-dark"></div>';
                echo '<div class="featured-image-gradient"></div>';
            }
            echo '</div>';
        }
    }
}

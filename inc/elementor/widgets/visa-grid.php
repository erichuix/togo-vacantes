<?php

namespace Togo_Visa\Elementor;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Visa Grid Widget
 */
class Widget_Visa_Grid extends Base
{
    /**
     * Get widget name.
     */
    public function get_name()
    {
        return 'togo-visa-grid';
    }

    /**
     * Get widget title.
     */
    public function get_title()
    {
        return __('Visa Grid', 'togo-visa');
    }

    /**
     * Get widget icon.
     */
    public function get_icon_part()
    {
        return 'eicon-gallery-grid';
    }

    /**
     * Get script dependencies.
     */
    public function get_script_depends()
    {
        return ['togo-widget-carousel'];
    }

    /**
     * Register widget controls.
     */
    protected function _register_controls()
    {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Content', 'togo-visa'),
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Posts Per Page', 'togo-visa'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => __('Columns', 'togo-visa'),
                'type' => Controls_Manager::SELECT,
                'default' => '2',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
                'selectors' => [
                    '{{WRAPPER}} .visa-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'gap',
            [
                'label' => __('Gap', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 24,
                ],
                'selectors' => [
                    '{{WRAPPER}} .visa-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Query Section
        $this->start_controls_section(
            'section_query',
            [
                'label' => __('Query', 'togo-visa'),
            ]
        );

        $this->add_control(
            'destinations',
            [
                'label' => __('Destinations', 'togo-visa'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_taxonomy_options('togo_visa_destination'),
                'multiple' => true,
            ]
        );

        $this->add_control(
            'nationalities',
            [
                'label' => __('Nationalities', 'togo-visa'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_taxonomy_options('togo_visa_nationality'),
                'multiple' => true,
            ]
        );

        $this->add_control(
            'visa_types',
            [
                'label' => __('Visa Types', 'togo-visa'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_taxonomy_options('togo_visa_type'),
                'multiple' => true,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get taxonomy options.
     */
    protected function get_taxonomy_options($taxonomy) {
        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
        ]);
        $options = [];
        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $options[$term->slug] = $term->name;
            }
        }
        return $options;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        
        $args = [
            'post_type' => 'togo_visa',
            'posts_per_page' => $settings['posts_per_page'],
            'post_status' => 'publish',
        ];

        // Tax Query
        $tax_query = ['relation' => 'AND'];
        
        if (!empty($settings['destinations'])) {
            $tax_query[] = [
                'taxonomy' => 'togo_visa_destination',
                'field' => 'slug',
                'terms' => $settings['destinations'],
            ];
        }

        if (!empty($settings['nationalities'])) {
            $tax_query[] = [
                'taxonomy' => 'togo_visa_nationality',
                'field' => 'slug',
                'terms' => $settings['nationalities'],
            ];
        }

        if (!empty($settings['visa_types'])) {
            $tax_query[] = [
                'taxonomy' => 'togo_visa_type',
                'field' => 'slug',
                'terms' => $settings['visa_types'],
            ];
        }

        if (count($tax_query) > 1) {
            $args['tax_query'] = $tax_query;
        }

        $query = new \WP_Query($args);

        if ($query->have_posts()) {
            // Swiper data attributes for mobile slider
            $swiper_attrs = [
                'class' => 'visa-grid-swiper togo-swiper',
                'data-lg-items' => '3',
                'data-md-items' => '2', 
                'data-sm-items' => '1.15',
                'data-lg-gutter' => '24',
                'data-md-gutter' => '16',
                'data-sm-gutter' => '16',
                'data-pagination' => '1',
                'data-pagination-type' => 'bullets',
                'data-loop' => '0',
                'data-simulate-touch' => '1',
            ];
            
            $attr_string = '';
            foreach ($swiper_attrs as $key => $value) {
                $attr_string .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
            }
            ?>
            <div class="visa-grid-wrapper">
                <!-- Desktop Grid -->
                <div class="visa-grid visa-grid-desktop">
                    <?php
                    while ($query->have_posts()) {
                        $query->the_post();
                        \Togo_Visa\Helper::get_template_part('template-parts/visa-card', array('visa_id' => get_the_ID()));
                    }
                    $query->rewind_posts();
                    ?>
                </div>
                
                <!-- Mobile Swiper -->
                <div<?php echo $attr_string; ?>>
                    <div class="swiper-wrapper">
                        <?php
                        while ($query->have_posts()) {
                            $query->the_post();
                            echo '<div class="swiper-slide">';
                            \Togo_Visa\Helper::get_template_part('template-parts/visa-card', array('visa_id' => get_the_ID()));
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php
            wp_reset_postdata();
        } else {
            echo '<p>' . __('No visas found.', 'togo-visa') . '</p>';
        }
    }
}

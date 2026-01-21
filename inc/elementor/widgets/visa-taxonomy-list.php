<?php

namespace Togo_Visa\Elementor;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Visa Taxonomy List Widget
 */
class Widget_Visa_Taxonomy_List extends Widget_Base
{
    /**
     * Get widget name.
     */
    public function get_name()
    {
        return 'togo-visa-taxonomy-list';
    }

    /**
     * Get widget title.
     */
    public function get_title()
    {
        return __('Visa Taxonomy List', 'togo-visa');
    }

    /**
     * Get widget icon.
     */
    public function get_icon()
    {
        return 'eicon-gallery-grid';
    }

    /**
     * Get widget categories.
     */
    public function get_categories()
    {
        return ['general'];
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
        
        // ... (rest of controls remain same, maybe remove columns/gap if not relevant for slider, but can double as responsive settings for slider) ...
        $this->add_control(
            'taxonomy',
            [
                'label' => __('Taxonomy', 'togo-visa'),
                'type' => Controls_Manager::SELECT,
                'default' => 'togo_visa_type',
                'options' => [
                    'togo_visa_category' => __('Categories', 'togo-visa'),
                    'togo_visa_destination' => __('Destinations', 'togo-visa'),
                    'togo_visa_nationality' => __('Nationalities', 'togo-visa'),
                    'togo_visa_type' => __('Visa Types', 'togo-visa'),
                    'togo_visa_service' => __('Services', 'togo-visa'),
                ],
            ]
        );

        $this->add_responsive_control(
            'slides_to_show',
            [
                'label' => __('Slides to Show', 'togo-visa'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
            ]
        );

        $this->add_responsive_control(
            'slides_gap',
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
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'section_style',
            [
                'label' => __('Style', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'card_bg_color',
            [
                'label' => __('Card Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-taxonomy-item-inner' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => __('Border Radius', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .visa-taxonomy-item-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .visa-taxonomy-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} 0 0;',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .visa-taxonomy-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => __('Description Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .visa-taxonomy-desc',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $taxonomy = $settings['taxonomy'];

        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
        ]);

        if (empty($terms) || is_wp_error($terms)) {
            return;
        }

        // Map taxonomy to filter parameter
        $param_map = [
            'togo_visa_category' => 'categories',
            'togo_visa_destination' => 'destinations',
            'togo_visa_nationality' => 'nationalities',
            'togo_visa_type' => 'visa_types',
            'togo_visa_service' => 'services',
        ];

        $filter_param = isset($param_map[$taxonomy]) ? $param_map[$taxonomy] : '';
        $archive_url = get_post_type_archive_link('togo_visa');

         // Swiper settings
         $slides_to_show = isset($settings['slides_to_show']) ? $settings['slides_to_show'] : 4;
         $slides_to_show_tablet = isset($settings['slides_to_show_tablet']) ? $settings['slides_to_show_tablet'] : 2;
         $slides_to_show_mobile = isset($settings['slides_to_show_mobile']) ? $settings['slides_to_show_mobile'] : 1;
         
         $gap = isset($settings['slides_gap']['size']) ? $settings['slides_gap']['size'] : 24;
         $gap_tablet = isset($settings['slides_gap_tablet']['size']) ? $settings['slides_gap_tablet']['size'] : 16;
         $gap_mobile = isset($settings['slides_gap_mobile']['size']) ? $settings['slides_gap_mobile']['size'] : 16;
 
         $swiper_attrs = [
             'class' => 'visa-taxonomy-swiper togo-swiper',
             'data-lg-items' => $slides_to_show,
             'data-md-items' => $slides_to_show_tablet,
             'data-sm-items' => $slides_to_show_mobile,
             'data-lg-gutter' => $gap,
             'data-md-gutter' => $gap_tablet,
             'data-sm-gutter' => $gap_mobile,
             'data-navigation' => '0', // Disable auto-nav
             'data-custom-nav' => '1', // Enable custom nav
             'data-next-button-class' => 'visa-swiper-button-next',
             'data-prev-button-class' => 'visa-swiper-button-prev',
             'data-pagination' => '0',
             'data-loop' => '1',
             'data-simulate-touch' => '1',
         ];
         
         $attr_string = '';
         foreach ($swiper_attrs as $key => $value) {
             $attr_string .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
         }

        ?>
        <div class="visa-taxonomy-list-wrapper">
             <!-- Navigation Arrows -->
             <div class="swiper-navigation-wrapper">
                <div class="visa-swiper-button-prev">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.75 5.5L8.25 11L13.75 16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="visa-swiper-button-next">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.25 16.5L13.75 11L8.25 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>

            <div <?php echo $attr_string; ?>>
                <div class="swiper-wrapper">
                    <?php foreach ($terms as $term) : 
                        // Fix: get_term_meta might return array, handle that
                        $image_id = get_term_meta($term->term_id, 'togo_visa_taxonomy_image', true);
                        
                        // If it's an array (sometimes happens with some frameworks), get first item
                        if (is_array($image_id)) {
                            $image_id = isset($image_id['id']) ? $image_id['id'] : (isset($image_id[0]) ? $image_id[0] : 0);
                        }

                        $image_url = '';
                        if ($image_id) {
                            $image_url = wp_get_attachment_image_url($image_id, 'medium_large');
                        }
                        
                        // Generate filtered link
                        if ($filter_param && $archive_url) {
                            $term_link = add_query_arg($filter_param, $term->slug, $archive_url);
                        } else {
                            $term_link = get_term_link($term);
                        }
                    ?>
                        <div class="swiper-slide visa-taxonomy-item">
                            <div class="visa-taxonomy-item-inner">
                                <?php if ($image_url) : ?>
                                    <div class="visa-taxonomy-image">
                                        <a href="<?php echo esc_url($term_link); ?>">
                                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>">
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="visa-taxonomy-content">
                                    <h3 class="visa-taxonomy-title">
                                        <a href="<?php echo esc_url($term_link); ?>"><?php echo esc_html($term->name); ?></a>
                                    </h3>
                                    
                                    <?php if (!empty($term->description)) : ?>
                                        <div class="visa-taxonomy-desc">
                                            <?php echo wp_trim_words($term->description, 20); ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="visa-taxonomy-footer">
                                        <a href="<?php echo esc_url($term_link); ?>" class="visa-taxonomy-link">
                                            <?php echo esc_html__('VIEW DETAILS', 'togo-visa'); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    }
}

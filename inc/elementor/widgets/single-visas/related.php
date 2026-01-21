<?php

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Togo_Visa\Elementor\Base;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Visa Related Widget
 */
class Widget_Related extends Base
{
    /**
     * Get widget name.
     */
    public function get_name()
    {
        return 'togo-visa-related';
    }

    /**
     * Get widget title.
     */
    public function get_title()
    {
        return __('Visa Related', 'togo-visa');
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
            'title',
            [
                'label' => __('Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Related Visas', 'togo-visa'),
                'label_block' => true,
            ]
        );

        $this->add_responsive_control(
            'title_spacing',
            [
                'label' => __('Spacing', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .visa-related-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-related-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .visa-related-title',
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Posts Per Page', 'togo-visa'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => __('Columns', 'togo-visa'),
                'type' => Controls_Manager::SELECT,
                'default' => '3',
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
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        
        $current_post_id = get_the_ID();
        
        $args = [
            'post_type' => 'togo_visa',
            'posts_per_page' => $settings['posts_per_page'],
            'post_status' => 'publish',
            'post__not_in' => [$current_post_id],
        ];

        // Get current post destination terms
        $terms = get_the_terms($current_post_id, 'togo_visa_destination');
        
        if (!empty($terms) && !is_wp_error($terms)) {
            $term_ids = wp_list_pluck($terms, 'term_id');
            $args['tax_query'] = [
                [
                    'taxonomy' => 'togo_visa_destination',
                    'field'    => 'term_id',
                    'terms'    => $term_ids,
                ],
            ];
        } else {
            // Need a fallback if no related found? For now, if no taxonomy, related might fetch recent posts? 
            // Or better to fetch nothing if "related" implies relation.
            // Let's assume broad related behavior: show nothing if no terms, or fall back to recent.
            // Typically related widgets fall back to recent valid items if no relation is found, but let's stick to true related.
            // If no terms, query will just be "exclude current post" (recent posts).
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
                <?php if ( ! empty( $settings['title'] ) ) : ?>
                    <h3 class="visa-related-title"><?php echo esc_html( $settings['title'] ); ?></h3>
                <?php endif; ?>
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
        }
    }
}

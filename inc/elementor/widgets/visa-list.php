<?php

namespace Togo_Visa\Elementor;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Visa List Widget
 */
class Widget_Visa_List extends Base
{
    /**
     * Get widget name.
     */
    public function get_name()
    {
        return 'togo-visa-list';
    }

    /**
     * Get widget title.
     */
    public function get_title()
    {
        return __('Visa List', 'togo-visa');
    }

    /**
     * Get widget icon.
     */
    public function get_icon_part()
    {
        return 'eicon-post-list';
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
                'default' => '3',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => __('Button Icon', 'togo-visa'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-arrow-right',
                    'library' => 'fa-solid',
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
            'card_radius',
            [
                'label' => __('Border Radius', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => [
                    'top' => '20',
                    'right' => '20',
                    'bottom' => '20',
                    'left' => '20',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => __('Icon Size', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-card .visa-apply-btn svg' => 'width: {{SIZE}}{{UNIT}};',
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
        $columns = isset($settings['columns']) ? $settings['columns'] : 3;
        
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
                'class' => 'visa-list-swiper togo-swiper',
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
            <div class="togo-visa-list-outer">
                <!-- Desktop Grid -->
                <div class="togo-visa-list-wrapper togo-visa-list-desktop columns-<?php echo esc_attr($columns); ?>">
                    <?php
                    while ($query->have_posts()) {
                        $query->the_post();
                        $this->render_card($settings);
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
                            $this->render_card($settings);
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

    /**
     * Render a single visa card.
     */
    protected function render_card($settings)
    {
        $post_id = get_the_ID();
        
        // Get Meta Data
        $price = get_post_meta($post_id, 'visa_price', true);
        $sale_price = get_post_meta($post_id, 'visa_sale_price', true);
        $visa_type = get_post_meta($post_id, 'visa_type_detail', true);
        $validity = get_post_meta($post_id, 'visa_validity', true);
        
        // Determine Badge Text
        $badge_text = '';
        $badge_class = '';
        if (!empty($visa_type)) {
            $badge_text = $visa_type;
            $badge_class = 'is-type';
        } elseif (!empty($validity)) {
            $badge_text = $validity;
            $badge_class = 'is-validity';
        }

        // Calculate Discount
        $has_discount = false;
        $discount_text = '';
        if (!empty($price) && !empty($sale_price) && floatval($price) > 0) {
            $p = floatval($price);
            $s = floatval($sale_price);
            if ($p > $s) {
                $has_discount = true;
                $percentage = round((($p - $s) / $p) * 100);
                $discount_text = '-' . $percentage . '% ' . __('OFF', 'togo-visa');
            }
        }
        
        // Image
        $image_url = get_the_post_thumbnail_url($post_id, 'large');
        if (!$image_url) {
            $image_url = 'https://via.placeholder.com/600x400';
        }
        
        // Format Price
        $price_html = '';
        if (function_exists('wc_price')) {
             if ($has_discount) {
                $price_html = '<span class="price-current">' . wc_price($sale_price) . '</span> <span class="price-old">' . wc_price($price) . '</span>';
             } elseif (!empty($price)) {
                $price_html = '<span class="price-current">' . wc_price($price) . '</span>';
             }
        } else {
             if ($has_discount) {
                $price_html = '<span class="price-current">$' . $sale_price . '</span> <span class="price-old">$' . $price . '</span>';
             } elseif (!empty($price)) {
                $price_html = '<span class="price-current">$' . $price . '</span>';
             }
        }
        
        ?>
        <div class="togo-visa-card">
            <div class="togo-visa-card-inner" style="background-image: url('<?php echo esc_url($image_url); ?>');">
                <div class="togo-visa-overlay"></div>
                
                <!-- Badges -->
                <div class="togo-visa-badges">
                    <?php if ($badge_text) : ?>
                        <span class="badge-item badge-left <?php echo esc_attr($badge_class); ?>">
                            <?php echo esc_html($badge_text); ?>
                        </span>
                    <?php endif; ?>
                    
                    <?php if ($has_discount) : ?>
                        <span class="badge-item badge-right badge-discount">
                            <?php echo esc_html($discount_text); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Content -->
                <div class="togo-visa-content">
                    <h3 class="visa-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="visa-excerpt">
                        <?php echo wp_trim_words(get_the_excerpt(), 10, '...'); ?>
                    </div>
                    
                    <div class="visa-footer">
                        <div class="visa-price">
                            <?php echo $price_html; ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="visa-apply-btn">
                            <?php _e('Apply Now', 'togo-visa'); ?>
                            <?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}

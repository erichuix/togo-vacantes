<?php

/**
 * Visa Requirements widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined('ABSPATH') || exit;

/**
 * Class Widget_Requirements.
 *
 * A widget for displaying visa requirements.
 *
 * @package Togo_Visa
 */
class Widget_Requirements extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-requirements';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Requirements', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-check-circle';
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
            'title',
            [
                'label' => __('Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Requirements', 'togo-visa'),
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
                'name' => 'title_typography',
                'label' => __('Title Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .togo-visa-requirements-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => __('Text Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .togo-visa-requirements-content',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-requirements-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => __('Text Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-requirements-content' => 'color: {{VALUE}}',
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

        // Get requirements from meta field
        $requirements = get_post_meta($id, 'visa_requirements', true);

        if (!empty($requirements) && is_array($requirements)) {
            $unique_id = 'requirements-' . $id . '-' . rand(1000, 9999);
            
            echo '<div class="togo-visa-requirements">';
            
            if (!empty($settings['title'])) {
                echo '<h3 class="togo-visa-requirements-title">' . esc_html($settings['title']) . '</h3>';
            }
            
            echo '<div class="requirements-accordion" id="' . esc_attr($unique_id) . '">';
            
            foreach ($requirements as $index => $req) {
                if (!empty($req['title'])) {
                    $req_id = $unique_id . '-' . $index;
                    
                    echo '<div class="requirement-item">';
                    echo '<div class="requirement-title" data-target="' . esc_attr($req_id) . '">';
                    echo '<span class="requirement-title-text">' . esc_html($req['title']) . '</span>';
                    echo '<span class="requirement-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down text-gray-400" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg></span>';
                    echo '</div>';
                    
                    echo '<div class="requirement-content togo-visa-requirements-content" id="' . esc_attr($req_id) . '" style="display: none;">';
                    if (!empty($req['content'])) {
                        echo '<div class="requirement-content-text">' . wp_kses_post(wpautop($req['content'])) . '</div>';
                    }
                    echo '</div>';
                    echo '</div>'; // .requirement-item
                }
            }
            
            echo '</div>'; // .requirements-accordion
            echo '</div>'; // .togo-visa-requirements
            
            echo '<script>
                (function($) {
                    $(document).ready(function() {
                        $("#' . esc_js($unique_id) . ' .requirement-title").on("click", function() {
                            var target = $(this).data("target");
                            var $content = $("#" + target);
                            var isActive = $content.hasClass("active");
                            
                            // Close all other accordion items
                            $("#' . esc_js($unique_id) . ' .requirement-title").removeClass("active");
                            $("#' . esc_js($unique_id) . ' .requirement-content").removeClass("active").hide();
                            
                            // If this item was not active, open it
                            if (!isActive) {
                                $(this).addClass("active");
                                $content.addClass("active").show();
                            }
                        });
                    });
                })(jQuery);
            </script>';
        } else if (!empty($settings['title'])) {
            // Fallback for empty requirements
            echo '<div class="togo-visa-requirements">';
            echo '<h3 class="togo-visa-requirements-title">' . esc_html($settings['title']) . '</h3>';
            echo '<p>' . __('No requirements specified.', 'togo-visa') . '</p>';
            echo '</div>';
        }
    }
}

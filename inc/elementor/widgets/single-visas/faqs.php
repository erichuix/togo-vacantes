<?php

/**
 * Visa FAQs widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

defined('ABSPATH') || exit;

/**
 * Class Widget_FAQs.
 *
 * A widget for displaying visa FAQs in accordion format.
 *
 * @package Togo_Visa
 */
class Widget_FAQs extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-faqs';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - FAQs', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-accordion';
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
                'default' => __('Frequently Asked Questions', 'togo-visa'),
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
                'selector' => '{{WRAPPER}} .togo-visa-faqs-title',
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-faqs-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Question Style
        $this->start_controls_section(
            'style_question',
            [
                'label' => __('Question', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'question_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .faq-question-text',
            ]
        );

        $this->add_control(
            'question_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .faq-question-text' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'question_background',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .faq-question' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Answer Style
        $this->start_controls_section(
            'style_answer',
            [
                'label' => __('Answer', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'answer_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .faq-answer-text',
            ]
        );

        $this->add_control(
            'answer_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .faq-answer-text' => 'color: {{VALUE}}',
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

        // Get FAQs from meta
        $faqs = get_post_meta($id, 'visa_faqs', true);

        if (!empty($faqs) && is_array($faqs)) {
            $unique_id = 'faqs-' . $id . '-' . rand(1000, 9999);
            
            echo '<div class="togo-visa-faqs">';
            
            if (!empty($settings['heading'])) {
                echo '<h3 class="togo-visa-faqs-title">' . esc_html($settings['heading']) . '</h3>';
            }
            
            echo '<div class="faqs-accordion" id="' . esc_attr($unique_id) . '">';
            
            foreach ($faqs as $index => $faq) {
                if (!empty($faq['question'])) {
                    $faq_id = $unique_id . '-' . $index;
                    
                    echo '<div class="faq-item">';
                    echo '<div class="faq-question" data-target="' . esc_attr($faq_id) . '">';
                    echo '<span class="faq-question-text">' . esc_html($faq['question']) . '</span>';
                    echo '<span class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down text-gray-400" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg></span>';
                    echo '</div>';
                    
                    echo '<div class="faq-answer" id="' . esc_attr($faq_id) . '" style="display: none;">';
                    if (!empty($faq['answer'])) {
                        echo '<div class="faq-answer-text">' . wp_kses_post(wpautop($faq['answer'])) . '</div>';
                    }
                    echo '</div>';
                    echo '</div>'; // .faq-item
                }
            }
            
            echo '</div>'; // .faqs-accordion
            echo '</div>'; // .togo-visa-faqs
            
            echo '<script>
                (function($) {
                    $(document).ready(function() {
                        $("#' . esc_js($unique_id) . ' .faq-question").on("click", function() {
                            var target = $(this).data("target");
                            var $content = $("#" + target);
                            var isActive = $content.hasClass("active");
                            
                            // Close all other accordion items
                            $("#' . esc_js($unique_id) . ' .faq-question").removeClass("active");
                            $("#' . esc_js($unique_id) . ' .faq-answer").removeClass("active").hide();
                            
                            // If this item was not active, open it
                            if (!isActive) {
                                $(this).addClass("active");
                                $content.addClass("active").show();
                            }
                        });
                    });
                })(jQuery);
            </script>';
        } else if (!empty($settings['heading'])) {
            // Fallback for empty FAQs
            echo '<div class="togo-visa-faqs">';
            echo '<h3 class="togo-visa-faqs-title">' . esc_html($settings['heading']) . '</h3>';
            echo '<p>' . __('No FAQs specified.', 'togo-visa') . '</p>';
            echo '</div>';
        }
    }
}

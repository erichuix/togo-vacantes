<?php

/**
 * Visa Eligibility widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined('ABSPATH') || exit;

/**
 * Class Widget_Eligibility.
 *
 * A widget for displaying visa eligibility criteria.
 *
 * @package Togo_Visa
 */
class Widget_Eligibility extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-eligibility';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Eligibility', 'togo-visa');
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
            'title',
            [
                'label' => __('Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Eligibility', 'togo-visa'),
            ]
        );

        $this->add_control(
            'who_can_label',
            [
                'label' => __('Who Can Apply Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Who can apply', 'togo-visa'),
            ]
        );

        $this->add_control(
            'who_cannot_label',
            [
                'label' => __('Who Cannot Apply Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Who cannot apply', 'togo-visa'),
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

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .togo-visa-eligibility-title',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-eligibility-title' => 'color: {{VALUE}}',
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

        // Get eligibility from meta fields
        $who_can_apply = get_post_meta($id, 'visa_who_can_apply', true);
        $who_cannot_apply = get_post_meta($id, 'visa_who_cannot_apply', true);

        if (!empty($who_can_apply) || !empty($who_cannot_apply)) {
            echo '<div class="togo-visa-eligibility">';
            
            if (!empty($settings['title'])) {
                echo '<h3 class="togo-visa-eligibility-title">' . esc_html($settings['title']) . '</h3>';
            }
            
            echo '<div class="eligibility-grid">';
            
            // Who can apply column
            if (!empty($who_can_apply)) {
                echo '<div class="eligibility-column can-apply">';
                echo '<div class="eligibility-header">';
                echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>';
                if (!empty($settings['who_can_label'])) {
                    echo '<span class="eligibility-label">' . esc_html($settings['who_can_label']) . '</span>';
                }
                echo '</div>';
                echo '<div class="eligibility-content">';
                // Convert line-by-line input to ul/li
                $lines = array_filter(array_map('trim', explode("\n", $who_can_apply)));
                if (!empty($lines)) {
                    echo '<ul>';
                    foreach ($lines as $line) {
                        if (!empty($line)) {
                            echo '<li>' . esc_html($line) . '</li>';
                        }
                    }
                    echo '</ul>';
                }
                echo '</div>';
                echo '</div>';
            }
            
            // Who cannot apply column
            if (!empty($who_cannot_apply)) {
                echo '<div class="eligibility-column cannot-apply">';
                echo '<div class="eligibility-header">';
                echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="m15 9-6 6"></path><path d="m9 9 6 6"></path></svg>';
                if (!empty($settings['who_cannot_label'])) {
                    echo '<span class="eligibility-label">' . esc_html($settings['who_cannot_label']) . '</span>';
                }
                echo '</div>';
                echo '<div class="eligibility-content">';
                // Convert line-by-line input to ul/li
                $lines = array_filter(array_map('trim', explode("\n", $who_cannot_apply)));
                if (!empty($lines)) {
                    echo '<ul>';
                    foreach ($lines as $line) {
                        if (!empty($line)) {
                            echo '<li>' . esc_html($line) . '</li>';
                        }
                    }
                    echo '</ul>';
                }
                echo '</div>';
                echo '</div>';
            }
            
            echo '</div>'; // .eligibility-grid
            echo '</div>'; // .togo-visa-eligibility
        }
    }
}

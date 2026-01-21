<?php

/**
 * Visa Overview widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined('ABSPATH') || exit;

/**
 * Class Widget_Overview.
 *
 * A widget for displaying visa overview/description.
 *
 * @package Togo_Visa
 */
class Widget_Overview extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-overview';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Overview', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-text-area';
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
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('Section Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Visa Overview', 'togo-visa'),
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'title_style_section',
            [
                'label' => __('Title Style', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .section-title',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .section-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Content Style Section
        $this->start_controls_section(
            'content_style_section',
            [
                'label' => __('Content Style', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .togo-visa-overview',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-overview' => 'color: {{VALUE}}',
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
        
        // Get visa overview from meta field
        $visa_overview = get_post_meta($id, 'visa_overview', true);
        
        // Fallback to post content if no overview is set
        if (empty($visa_overview)) {
            ob_start();
            the_content();
            $visa_overview = ob_get_clean();
        }
        
        if (empty($visa_overview)) {
            return;
        }
        ?>
        
        <?php if (!empty($settings['section_title'])) : ?>
            <h2 class="section-title"><?php echo esc_html($settings['section_title']); ?></h2>
        <?php endif; ?>
        
        <div class="togo-visa-overview">
            <?php echo wp_kses_post($visa_overview); ?>
        </div>
        <?php
    }
}

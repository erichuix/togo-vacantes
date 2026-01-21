<?php

/**
 * Visa Info Cards widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

defined('ABSPATH') || exit;

/**
 * Class Widget_Info_Cards.
 *
 * A widget for displaying visa information cards (Processing Time, Validity, Max Stay).
 *
 * @package Togo_Visa
 */
class Widget_Info_Cards extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-info-cards';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Info Cards', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-info-box';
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
            'processing_label',
            [
                'label' => __('Processing Time Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('PROCESSING', 'togo-visa'),
            ]
        );

        $this->add_control(
            'processing_icon',
            [
                'label' => __('Processing Time Icon', 'togo-visa'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-clock',
                    'library' => 'solid',
                ],
            ]
        );

        $this->add_control(
            'validity_label',
            [
                'label' => __('Validity Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('VALIDITY', 'togo-visa'),
            ]
        );

        $this->add_control(
            'validity_icon',
            [
                'label' => __('Validity Icon', 'togo-visa'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-calendar-alt',
                    'library' => 'solid',
                ],
            ]
        );

        $this->add_control(
            'max_stay_label',
            [
                'label' => __('Max Stay Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('MAX STAY', 'togo-visa'),
            ]
        );

        $this->add_control(
            'max_stay_icon',
            [
                'label' => __('Max Stay Icon', 'togo-visa'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-map-marker-alt',
                    'library' => 'solid',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Card Style', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_background',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-info-card' => 'background-color: {{VALUE}}',
                ],
                'default' => '#ffffff',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .visa-info-card',
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => __('Border Radius', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .visa-info-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => [
                    'top' => 12,
                    'right' => 12,
                    'bottom' => 12,
                    'left' => 12,
                    'unit' => 'px',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_shadow',
                'selector' => '{{WRAPPER}} .visa-info-card',
            ]
        );

        $this->add_control(
            'card_padding',
            [
                'label' => __('Padding', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .visa-info-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Typography Section
        $this->start_controls_section(
            'typography_section',
            [
                'label' => __('Typography', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => __('Label Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-info-label' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => __('Label Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .visa-info-label',
            ]
        );

        $this->add_control(
            'value_color',
            [
                'label' => __('Value Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-info-value' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'value_typography',
                'label' => __('Value Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .visa-info-value',
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => __('Icon Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-info-icon' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => __('Icon Size', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .visa-info-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .visa-info-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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

        // Get visa information from meta fields
        $processing_time = get_post_meta($id, 'visa_processing_time', true);
        $validity = get_post_meta($id, 'visa_validity', true);
        $type_detail = get_post_meta($id, 'visa_type_detail', true);

        ?>
        <div class="visa-info-cards-wrapper">
            <?php if (!empty($processing_time)) : ?>
                <div class="visa-info-card">
                    <?php if (!empty($settings['processing_icon']['value'])) : ?>
                        <div class="visa-info-icon">
                            <?php \Elementor\Icons_Manager::render_icon($settings['processing_icon'], ['aria-hidden' => 'true']); ?>
                        </div>
                    <?php endif; ?>
                    <div class="visa-info-content">
                        <?php if (!empty($settings['processing_label'])) : ?>
                            <div class="visa-info-label"><?php echo esc_html($settings['processing_label']); ?></div>
                        <?php endif; ?>
                        <div class="visa-info-value"><?php echo esc_html($processing_time); ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($validity)) : ?>
                <div class="visa-info-card">
                    <?php if (!empty($settings['validity_icon']['value'])) : ?>
                        <div class="visa-info-icon">
                            <?php \Elementor\Icons_Manager::render_icon($settings['validity_icon'], ['aria-hidden' => 'true']); ?>
                        </div>
                    <?php endif; ?>
                    <div class="visa-info-content">
                        <?php if (!empty($settings['validity_label'])) : ?>
                            <div class="visa-info-label"><?php echo esc_html($settings['validity_label']); ?></div>
                        <?php endif; ?>
                        <div class="visa-info-value"><?php echo esc_html($validity); ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($type_detail)) : ?>
                <div class="visa-info-card">
                    <?php if (!empty($settings['max_stay_icon']['value'])) : ?>
                        <div class="visa-info-icon">
                            <?php \Elementor\Icons_Manager::render_icon($settings['max_stay_icon'], ['aria-hidden' => 'true']); ?>
                        </div>
                    <?php endif; ?>
                    <div class="visa-info-content">
                        <?php if (!empty($settings['max_stay_label'])) : ?>
                            <div class="visa-info-label"><?php echo esc_html($settings['max_stay_label']); ?></div>
                        <?php endif; ?>
                        <div class="visa-info-value"><?php echo esc_html($type_detail); ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}

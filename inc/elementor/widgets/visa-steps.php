<?php

namespace Togo_Visa\Elementor;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Visa Steps Widget
 */
class Widget_Visa_Steps extends Base
{
    /**
     * Get widget name.
     */
    public function get_name()
    {
        return 'togo-visa-steps';
    }

    /**
     * Get widget title.
     */
    public function get_title()
    {
        return __('Visa Steps', 'togo-visa');
    }

    /**
     * Get widget icon.
     */
    public function get_icon_part()
    {
        return 'eicon-flow';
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

        $repeater = new Repeater();

        $repeater->add_control(
            'step_icon',
            [
                'label' => __('Icon', 'togo-visa'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $repeater->add_control(
            'step_number',
            [
                'label' => __('Number', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => '01',
            ]
        );

        $repeater->add_control(
            'step_title',
            [
                'label' => __('Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Step Title', 'togo-visa'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'step_description',
            [
                'label' => __('Description', 'togo-visa'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('Step description goes here.', 'togo-visa'),
            ]
        );

        $this->add_control(
            'steps',
            [
                'label' => __('Steps', 'togo-visa'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'step_title' => __('Apply Online', 'togo-visa'),
                        'step_number' => '01',
                    ],
                    [
                        'step_title' => __('Get an Appointment', 'togo-visa'),
                        'step_number' => '02',
                    ],
                    [
                        'step_title' => __('Submit Documents', 'togo-visa'),
                        'step_number' => '03',
                    ],
                    [
                        'step_title' => __('Receive Visa', 'togo-visa'),
                        'step_number' => '04',
                    ],
                ],
                'title_field' => '{{{ step_title }}}',
            ]
        );

        $this->end_controls_section();

        // Style Section - Items
        $this->start_controls_section(
            'section_style_items',
            [
                'label' => __('Items', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'items_alignment',
            [
                'label' => __('Alignment', 'togo-visa'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'togo-visa'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'togo-visa'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'togo-visa'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .visa-step-item' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .step-icon-box' => 'margin-left: auto; margin-right: auto;', 
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Number
        $this->start_controls_section(
            'section_style_number',
            [
                'label' => __('Number', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'number_color',
            [
                'label' => __('Text Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .step-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'number_bg_color',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ff4a52',
                'selectors' => [
                    '{{WRAPPER}} .step-number' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'number_typography',
                'selector' => '{{WRAPPER}} .step-number',
            ]
        );

        $this->end_controls_section();

         // Style Section - Content
         $this->start_controls_section(
            'section_style_content',
            [
                'label' => __('Content', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .step-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .step-title',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => __('Description Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .step-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'selector' => '{{WRAPPER}} .step-description',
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

        if (empty($settings['steps'])) {
            return;
        }

        echo '<div class="togo-visa-steps-wrapper">';
        foreach ($settings['steps'] as $index => $item) {
            ?>
            <div class="visa-step-item elementor-repeater-item-<?php echo esc_attr($item['_id']); ?>">
                <div class="step-icon-wrapper">
                    <!-- Connector Line (Before) -->
                    <?php if ($index > 0) : ?>
                        <div class="step-connector"></div>
                    <?php endif; ?>

                    <div class="step-icon-box">
                        <div class="step-icon">
                            <?php \Elementor\Icons_Manager::render_icon($item['step_icon'], ['aria-hidden' => 'true']); ?>
                        </div>
                        <?php if (!empty($item['step_number'])) : ?>
                            <span class="step-number"><?php echo esc_html($item['step_number']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="step-content">
                    <?php if (!empty($item['step_title'])) : ?>
                        <h4 class="step-title"><?php echo esc_html($item['step_title']); ?></h4>
                    <?php endif; ?>
                    
                    <?php if (!empty($item['step_description'])) : ?>
                        <div class="step-description"><?php echo esc_html($item['step_description']); ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        }
        echo '</div>';
    }
}

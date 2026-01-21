<?php

/**
 * Visa Search Form widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

defined('ABSPATH') || exit;

/**
 * Class Widget_Visa_Search_Form.
 *
 * A widget for displaying visa search form.
 *
 * @package Togo_Visa
 */
class Widget_Visa_Search_Form extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-search-form';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa Search Form', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-search';
    }

    public function get_categories()
    {
        return ['general'];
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
            'destination_label',
            [
                'label' => __('Destination Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('DESTINATION', 'togo-visa'),
            ]
        );

        $this->add_control(
            'destination_placeholder',
            [
                'label' => __('Destination Placeholder', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Select Country', 'togo-visa'),
            ]
        );

        $this->add_control(
            'nationality_label',
            [
                'label' => __('Nationality Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('NATIONALITY', 'togo-visa'),
            ]
        );

        $this->add_control(
            'nationality_placeholder',
            [
                'label' => __('Nationality Placeholder', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Select Nationality', 'togo-visa'),
            ]
        );

        $this->add_control(
            'purpose_label',
            [
                'label' => __('Purpose Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('PURPOSE', 'togo-visa'),
            ]
        );

        $this->add_control(
            'purpose_placeholder',
            [
                'label' => __('Purpose Placeholder', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Tourism', 'togo-visa'),
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'form_style_section',
            [
                'label' => __('Form Container', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'form_background',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-search-form' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_padding',
            [
                'label' => __('Padding', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-search-form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'form_border_radius',
            [
                'label' => __('Border Radius', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-search-form' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'form_box_shadow',
                'selector' => '{{WRAPPER}} .togo-visa-search-form',
            ]
        );

        $this->end_controls_section();

        // Button Style
        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __('Search Button', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_background',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-search-submit' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'button_hover_background',
            [
                'label' => __('Hover Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-search-submit:hover' => 'background-color: {{VALUE}}',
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

        // Get taxonomies
        $destinations = get_terms(array('taxonomy' => 'togo_visa_destination', 'hide_empty' => false));
        $nationalities = get_terms(array('taxonomy' => 'togo_visa_nationality', 'hide_empty' => false));
        $purposes = get_terms(array('taxonomy' => 'togo_visa_type', 'hide_empty' => false));

        ?>
        <div class="togo-visa-search-form">
            <form class="visa-search-form-inner" method="get" action="<?php echo esc_url(home_url('/visas')); ?>">
                <div class="visa-search-fields">
                    <!-- Destination Field -->
                    <div class="visa-search-field">
                        <label class="field-label"><?php echo esc_html($settings['destination_label']); ?></label>
                        <div class="field-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <select name="destinations" class="field-select">
                                <option value=""><?php echo esc_html($settings['destination_placeholder']); ?></option>
                                <?php if (!empty($destinations) && !is_wp_error($destinations)) : ?>
                                    <?php foreach ($destinations as $destination) : ?>
                                        <option value="<?php echo esc_attr($destination->slug); ?>">
                                            <?php echo esc_html($destination->name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Nationality Field -->
                    <div class="visa-search-field">
                        <label class="field-label"><?php echo esc_html($settings['nationality_label']); ?></label>
                        <div class="field-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="10" r="3"></circle><path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"></path></svg>
                            <select name="nationalities" class="field-select">
                                <option value=""><?php echo esc_html($settings['nationality_placeholder']); ?></option>
                                <?php if (!empty($nationalities) && !is_wp_error($nationalities)) : ?>
                                    <?php foreach ($nationalities as $nationality) : ?>
                                        <option value="<?php echo esc_attr($nationality->slug); ?>">
                                            <?php echo esc_html($nationality->name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Purpose Field -->
                    <div class="visa-search-field">
                        <label class="field-label"><?php echo esc_html($settings['purpose_label']); ?></label>
                        <div class="field-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>
                            <select name="visa_types" class="field-select">
                                <option value=""><?php echo esc_html($settings['purpose_placeholder']); ?></option>
                                <?php if (!empty($purposes) && !is_wp_error($purposes)) : ?>
                                    <?php foreach ($purposes as $purpose) : ?>
                                        <option value="<?php echo esc_attr($purpose->slug); ?>">
                                            <?php echo esc_html($purpose->name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Search Button -->
                <button type="submit" class="visa-search-submit">
                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                    <span class="search-text"><?php _e('Search', 'togo-visa'); ?></span>
                </button>
            </form>
        </div>
        <?php
    }
}

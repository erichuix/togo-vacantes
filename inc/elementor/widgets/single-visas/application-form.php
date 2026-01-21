<?php

/**
 * Visa Application Form widget.
 *
 * @package Togo_Visa
 */

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined('ABSPATH') || exit;

/**
 * Class Widget_Application_Form.
 *
 * A widget for displaying visa application form.
 *
 * @package Togo_Visa
 */
class Widget_Application_Form extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-application-form';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Application Form', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-form-horizontal';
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
            'form_title',
            [
                'label' => __('Form Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Visa Inquiry', 'togo-visa'),
            ]
        );

        $this->add_control(
            'submit_button_text',
            [
                'label' => __('Submit Button Text', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Submit Inquiry', 'togo-visa'),
            ]
        );

        $this->add_control(
            'trust_message',
            [
                'label' => __('Trust Message', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('We will contact you within 2 hours. No payment required.', 'togo-visa'),
            ]
        );

        $this->end_controls_section();

        // Field Visibility Section
        $this->start_controls_section(
            'field_visibility_section',
            [
                'label' => __('Field Visibility', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_nationality',
            [
                'label' => __('Show Nationality', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'togo-visa'),
                'label_off' => __('Hide', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_visa_type',
            [
                'label' => __('Show Visa Type', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'togo-visa'),
                'label_off' => __('Hide', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_estimated_fee',
            [
                'label' => __('Show Estimated Fee', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'togo-visa'),
                'label_off' => __('Hide', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_processing_options',
            [
                'label' => __('Show Processing Options', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'togo-visa'),
                'label_off' => __('Hide', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_message',
            [
                'label' => __('Show Message Field', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'togo-visa'),
                'label_off' => __('Hide', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_trust_badges',
            [
                'label' => __('Show Trust Badges', 'togo-visa'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'togo-visa'),
                'label_off' => __('Hide', 'togo-visa'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Field Labels Section
        $this->start_controls_section(
            'field_labels_section',
            [
                'label' => __('Field Labels', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'label_full_name',
            [
                'label' => __('Full Name Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Full Name', 'togo-visa'),
            ]
        );

        $this->add_control(
            'label_email',
            [
                'label' => __('Email Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Email', 'togo-visa'),
            ]
        );

        $this->add_control(
            'label_phone',
            [
                'label' => __('Phone Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Phone', 'togo-visa'),
            ]
        );

        $this->add_control(
            'label_nationality',
            [
                'label' => __('Nationality Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Nationality', 'togo-visa'),
            ]
        );

        $this->add_control(
            'label_visa_type',
            [
                'label' => __('Visa Type Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Visa Type', 'togo-visa'),
            ]
        );

        $this->add_control(
            'label_processing_options',
            [
                'label' => __('Processing Options Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Processing Options', 'togo-visa'),
            ]
        );

        $this->add_control(
            'label_message',
            [
                'label' => __('Message Label', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Message (Optional)', 'togo-visa'),
            ]
        );

        $this->end_controls_section();

        // Placeholders Section
        $this->start_controls_section(
            'placeholders_section',
            [
                'label' => __('Placeholders', 'togo-visa'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'placeholder_full_name',
            [
                'label' => __('Full Name Placeholder', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Your Name', 'togo-visa'),
            ]
        );

        $this->add_control(
            'placeholder_email',
            [
                'label' => __('Email Placeholder', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('example@email.com', 'togo-visa'),
            ]
        );

        $this->add_control(
            'placeholder_phone',
            [
                'label' => __('Phone Placeholder', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('+1234...', 'togo-visa'),
            ]
        );

        $this->add_control(
            'placeholder_message',
            [
                'label' => __('Message Placeholder', 'togo-visa'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('Tell us about your travel plan or questions...', 'togo-visa'),
            ]
        );

        $this->end_controls_section();

        // Style - Form Container
        $this->start_controls_section(
            'form_container_style',
            [
                'label' => __('Form Container', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'form_background_color',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-application-form' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_padding',
            [
                'label' => __('Padding', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-application-form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-application-form' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style - Title
        $this->start_controls_section(
            'title_style_section',
            [
                'label' => __('Title', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .togo-visa-form-title',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-form-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Style - Fields
        $this->start_controls_section(
            'fields_style_section',
            [
                'label' => __('Form Fields', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => __('Label Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .visa-application-form label',
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => __('Label Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-application-form label' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form .processing-label' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'input_background_color',
            [
                'label' => __('Input Background', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-application-form input[type="text"]' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form input[type="email"]' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form input[type="tel"]' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form select' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form textarea' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'input_border_color',
            [
                'label' => __('Input Border Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-application-form input[type="text"]' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form input[type="email"]' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form input[type="tel"]' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form select' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .visa-application-form textarea' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Style - Estimated Fee
        $this->start_controls_section(
            'fee_style_section',
            [
                'label' => __('Estimated Fee', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'fee_background_color',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-estimated-fee' => 'background: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'fee_text_color',
            [
                'label' => __('Text Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .visa-estimated-fee .fee-label' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .visa-estimated-fee .fee-amount' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .visa-estimated-fee .fee-note' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Style - Button
        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __('Submit Button', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .togo-visa-submit-btn',
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => __('Background Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-submit-btn' => 'background: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => __('Text Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-submit-btn' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'button_hover_background',
            [
                'label' => __('Hover Background', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-submit-btn:hover' => 'background: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => __('Padding', 'togo-visa'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-submit-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => __('Border Radius', 'togo-visa'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .togo-visa-submit-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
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
        
        // Get visa price for estimated fee
        $visa_price = get_post_meta($id, 'visa_price', true);
        $visa_sale_price = get_post_meta($id, 'visa_sale_price', true);
        $base_price = !empty($visa_sale_price) ? $visa_sale_price : $visa_price;
        
        // Get taxonomies
        $nationalities = get_terms(array('taxonomy' => 'togo_visa_nationality', 'hide_empty' => false));
        $visa_types = get_terms(array('taxonomy' => 'togo_visa_type', 'hide_empty' => false));
        $services = get_terms(array('taxonomy' => 'togo_visa_service', 'hide_empty' => false, 'orderby' => 'term_id', 'order' => 'ASC'));

        ?>
        <div class="togo-visa-application-form">
            <?php if (!empty($settings['form_title'])) : ?>
                <h3 class="togo-visa-form-title"><?php echo esc_html($settings['form_title']); ?></h3>
            <?php endif; ?>
            
            <form class="visa-application-form" method="post" action="">
                <?php wp_nonce_field('visa_application_form', 'visa_application_nonce'); ?>
                <input type="hidden" name="visa_id" value="<?php echo esc_attr($id); ?>">
                
                <!-- Full Name -->
                <div class="form-group">
                    <label for="applicant_name"><?php echo esc_html($settings['label_full_name']); ?></label>
                    <input type="text" id="applicant_name" name="applicant_name" placeholder="<?php echo esc_attr($settings['placeholder_full_name']); ?>" required>
                </div>
                
                <!-- Email and Phone (2 columns) -->
                <div class="form-row">
                    <div class="form-group form-col-half">
                        <label for="applicant_email"><?php echo esc_html($settings['label_email']); ?></label>
                        <input type="email" id="applicant_email" name="applicant_email" placeholder="<?php echo esc_attr($settings['placeholder_email']); ?>" required>
                    </div>
                    
                    <div class="form-group form-col-half">
                        <label for="applicant_phone"><?php echo esc_html($settings['label_phone']); ?></label>
                        <input type="tel" id="applicant_phone" name="applicant_phone" placeholder="<?php echo esc_attr($settings['placeholder_phone']); ?>" required>
                    </div>
                </div>
                
                <!-- Nationality -->
                <?php if ($settings['show_nationality'] === 'yes') : ?>
                <div class="form-group">
                    <label for="nationality"><?php echo esc_html($settings['label_nationality']); ?></label>
                    <select id="nationality" name="nationality" required>
                        <option value=""><?php echo esc_html__('Select Nationality', 'togo-visa'); ?></option>
                        <?php if (!empty($nationalities) && !is_wp_error($nationalities)) : ?>
                            <?php foreach ($nationalities as $nationality) : ?>
                                <option value="<?php echo esc_attr($nationality->slug); ?>">
                                    <?php echo esc_html($nationality->name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <!-- Visa Type -->
                <?php if ($settings['show_visa_type'] === 'yes') : ?>
                <div class="form-group">
                    <label for="visa_type"><?php echo esc_html($settings['label_visa_type']); ?></label>
                    <select id="visa_type" name="visa_type" required>
                        <option value=""><?php echo esc_html__('Select Visa Type', 'togo-visa'); ?></option>
                        <?php if (!empty($visa_types) && !is_wp_error($visa_types)) : ?>
                            <?php foreach ($visa_types as $type) : ?>
                                <option value="<?php echo esc_attr($type->slug); ?>">
                                    <?php echo esc_html($type->name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <!-- Processing Options -->
                <?php if ($settings['show_processing_options'] === 'yes') : ?>
                <div class="form-group">
                    <label for="processing_option"><?php echo esc_html($settings['label_processing_options']); ?></label>
                    <select id="processing_option" name="processing_option" required>
                        <?php if (!empty($services) && !is_wp_error($services)) : ?>
                            <?php foreach ($services as $service) : ?>
                                <?php 
                                $service_price = get_term_meta($service->term_id, 'service_price', true);
                                $service_price = !empty($service_price) ? floatval($service_price) : 0;
                                $service_duration = get_term_meta($service->term_id, 'service_duration', true);
                                $price_display = $service_price > 0 ? ' (+$' . number_format($service_price, 0) . ')' : ' (' . esc_html__('Free', 'togo-visa') . ')';
                                
                                // Build display name with duration and price
                                $display_name = $service->name;
                                if (!empty($service_duration)) {
                                    $display_name .= ' - ' . $service_duration;
                                }
                                $display_name .= $price_display;
                                ?>
                                <option value="<?php echo esc_attr($service->slug); ?>" data-price="<?php echo esc_attr($service_price); ?>">
                                    <?php echo esc_html($display_name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <!-- Estimated Fee -->
                <?php if ($settings['show_estimated_fee'] === 'yes' && !empty($base_price)) : ?>
                <div class="visa-estimated-fee">
                    <div class="fee-label"><?php echo esc_html__('ESTIMATED FEE', 'togo-visa'); ?></div>
                    <div class="fee-amount" id="visa-estimated-fee" data-base-price="<?php echo esc_attr($base_price); ?>">
                        <?php if (!empty($visa_sale_price) && !empty($visa_price) && $visa_sale_price < $visa_price) : ?>
                            <div class="fee-price-wrapper">
                                <span class="fee-regular-price">$<?php echo esc_html($visa_price); ?></span>
                                <span class="fee-sale-price"><?php echo esc_html__('From', 'togo-visa'); ?> $<span id="total-price"><?php echo esc_html($base_price); ?></span></span>
                            </div>
                        <?php else : ?>
                            <?php echo esc_html__('From', 'togo-visa'); ?> $<span id="total-price"><?php echo esc_html($base_price); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="fee-note">
                        <?php echo esc_html__('Exact fee will be confirmed by our consultant', 'togo-visa'); ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Message (Optional) -->
                <?php if ($settings['show_message'] === 'yes') : ?>
                <div class="form-group">
                    <label for="additional_info"><?php echo esc_html($settings['label_message']); ?></label>
                    <textarea id="additional_info" name="additional_info" rows="4" placeholder="<?php echo esc_attr($settings['placeholder_message']); ?>"></textarea>
                </div>
                <?php endif; ?>
                
                <!-- Form Message -->
                <div class="form-message-container"></div>

                <!-- Submit Button -->
                <div class="form-group">
                    <button type="submit" class="togo-visa-submit-btn" name="submit_visa_application">
                        <?php echo esc_html($settings['submit_button_text']); ?>
                    </button>
                </div>
                
                <!-- Trust Message -->
                <div class="form-trust-message">
                    <?php echo esc_html($settings['trust_message']); ?>
                </div>
                
                <!-- Trust Badges -->
                <?php if ($settings['show_trust_badges'] === 'yes') : ?>
                <div class="form-trust-badges">
                    <div class="trust-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check text-green-500" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
                        <span><?php echo esc_html__('Secure Data', 'togo-visa'); ?></span>
                    </div>
                    <div class="trust-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone text-green-500" aria-hidden="true"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>
                        <span><?php echo esc_html__('24/7 Support', 'togo-visa'); ?></span>
                    </div>
                    <div class="trust-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check-big text-green-500" aria-hidden="true"><path d="M21.801 10A10 10 0 1 1 17 3.335"></path><path d="m9 11 3 3L22 4"></path></svg>
                        <span><?php echo esc_html__('No Hidden Fees', 'togo-visa'); ?></span>
                    </div>
                </div>
                <?php endif; ?>
            </form>
        </div>
        <?php
    }
}

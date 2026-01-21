<?php

namespace Togo_Visa\Meta_Box;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Visa Booking Meta Box Class
 *
 * @since 1.0.0
 */
class Visa_Booking_Meta_Box
{
    /**
     * Instance
     *
     * @var $instance
     */
    private static $instance;

    /**
     * Initiator
     *
     * @since 1.0.0
     * @return object
     */
    public static function instance()
    {
        if (!isset(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Constructor
     *
     * @since 1.0.0
     * @return void
     */
    public function __construct()
    {
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_togo_visa_booking', array($this, 'save_booking_meta'), 10, 2);
        
        // Customize admin columns
        add_filter('manage_togo_visa_booking_posts_columns', array($this, 'set_custom_columns'));
        add_action('manage_togo_visa_booking_posts_custom_column', array($this, 'custom_column_content'), 10, 2);
    }

    /**
     * Add Meta Boxes
     *
     * @since 1.0.0
     * @return void
     */
    public function add_meta_boxes()
    {
        add_meta_box(
            'visa_booking_details',
            __('Booking Details', 'togo-visa'),
            array($this, 'render_booking_details_meta_box'),
            'togo_visa_booking',
            'normal',
            'high'
        );

        add_meta_box(
            'visa_booking_info',
            __('Visa Information', 'togo-visa'),
            array($this, 'render_visa_info_meta_box'),
            'togo_visa_booking',
            'side',
            'default'
        );
    }

    /**
     * Render Booking Details Meta Box
     *
     * @since 1.0.0
     * @param object $post
     * @return void
     */
    public function render_booking_details_meta_box($post)
    {
        wp_nonce_field('visa_booking_meta_nonce', 'visa_booking_meta_nonce_field');

        $applicant_name = get_post_meta($post->ID, '_applicant_name', true);
        $applicant_email = get_post_meta($post->ID, '_applicant_email', true);
        $applicant_phone = get_post_meta($post->ID, '_applicant_phone', true);
        $nationality = get_post_meta($post->ID, '_nationality', true);
        $visa_type = get_post_meta($post->ID, '_visa_type', true);
        $processing_option = get_post_meta($post->ID, '_processing_option', true);
        $booking_price = get_post_meta($post->ID, '_booking_price', true);
        $additional_info = get_post_meta($post->ID, '_additional_info', true);
        $booking_status = get_post_meta($post->ID, '_booking_status', true);
        $submitted_at = get_post_meta($post->ID, '_submitted_at', true);

        // Get taxonomy terms
        $nationalities = get_terms(array('taxonomy' => 'togo_visa_nationality', 'hide_empty' => false));
        $visa_types = get_terms(array('taxonomy' => 'togo_visa_type', 'hide_empty' => false));
        $services = get_terms(array('taxonomy' => 'togo_visa_service', 'hide_empty' => false));

        ?>
        <style>
            .booking-meta-box-wrapper { padding: 10px 0; }
            .booking-meta-field { margin-bottom: 20px; }
            .booking-meta-field label { display: block; font-weight: 600; margin-bottom: 8px; color: #1d2327; }
            .booking-meta-field input[type="text"],
            .booking-meta-field input[type="email"],
            .booking-meta-field input[type="tel"],
            .booking-meta-field input[type="number"],
            .booking-meta-field select,
            .booking-meta-field textarea { width: 100%; padding: 8px 12px; border: 1px solid #8c8f94; border-radius: 4px; }
            .booking-meta-field select { padding: 0 12px; }
            .booking-meta-field textarea { min-height: 100px; }
            .booking-meta-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
            .booking-status-badge { display: inline-block; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; }
            .status-pending { background: #fcf0cd; color: #997404; }
            .status-approved { background: #d4edda; color: #155724; }
            .status-rejected { background: #f8d7da; color: #721c24; }
            .status-processing { background: #d1ecf1; color: #0c5460; }
        </style>

        <div class="booking-meta-box-wrapper">
            <div class="booking-meta-row">
                <div class="booking-meta-field">
                    <label for="applicant_name"><?php _e('Full Name', 'togo-visa'); ?> <span style="color: red;">*</span></label>
                    <input type="text" id="applicant_name" name="applicant_name" value="<?php echo esc_attr($applicant_name); ?>" required>
                </div>

                <div class="booking-meta-field">
                    <label for="applicant_email"><?php _e('Email', 'togo-visa'); ?> <span style="color: red;">*</span></label>
                    <input type="email" id="applicant_email" name="applicant_email" value="<?php echo esc_attr($applicant_email); ?>" required>
                </div>
            </div>

            <div class="booking-meta-row">
                <div class="booking-meta-field">
                    <label for="applicant_phone"><?php _e('Phone', 'togo-visa'); ?> <span style="color: red;">*</span></label>
                    <input type="tel" id="applicant_phone" name="applicant_phone" value="<?php echo esc_attr($applicant_phone); ?>" required>
                </div>

                <div class="booking-meta-field">
                    <label for="nationality"><?php _e('Nationality', 'togo-visa'); ?></label>
                    <select id="nationality" name="nationality">
                        <option value=""><?php _e('Select Nationality', 'togo-visa'); ?></option>
                        <?php if (!empty($nationalities) && !is_wp_error($nationalities)) : ?>
                            <?php foreach ($nationalities as $nat) : ?>
                                <option value="<?php echo esc_attr($nat->slug); ?>" <?php selected($nationality, $nat->slug); ?>>
                                    <?php echo esc_html($nat->name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="booking-meta-row">
                <div class="booking-meta-field">
                    <label for="visa_type"><?php _e('Visa Type', 'togo-visa'); ?></label>
                    <select id="visa_type" name="visa_type">
                        <option value=""><?php _e('Select Visa Type', 'togo-visa'); ?></option>
                        <?php if (!empty($visa_types) && !is_wp_error($visa_types)) : ?>
                            <?php foreach ($visa_types as $type) : ?>
                                <option value="<?php echo esc_attr($type->slug); ?>" <?php selected($visa_type, $type->slug); ?>>
                                    <?php echo esc_html($type->name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="booking-meta-field">
                    <label for="processing_option"><?php _e('Processing Option', 'togo-visa'); ?></label>
                    <select id="processing_option" name="processing_option">
                        <option value=""><?php _e('Select Processing Option', 'togo-visa'); ?></option>
                        <?php if (!empty($services) && !is_wp_error($services)) : ?>
                            <?php foreach ($services as $service) : ?>
                                <option value="<?php echo esc_attr($service->slug); ?>" <?php selected($processing_option, $service->slug); ?>>
                                    <?php echo esc_html($service->name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="booking-meta-row">
                <div class="booking-meta-field">
                    <label for="booking_price"><?php _e('Booking Price (USD)', 'togo-visa'); ?></label>
                    <input type="number" id="booking_price" name="booking_price" value="<?php echo esc_attr($booking_price); ?>" step="0.01" min="0">
                </div>

                <div class="booking-meta-field">
                    <label for="booking_status"><?php _e('Booking Status', 'togo-visa'); ?></label>
                    <select id="booking_status" name="booking_status">
                        <option value="pending" <?php selected($booking_status, 'pending'); ?>><?php _e('Pending', 'togo-visa'); ?></option>
                        <option value="processing" <?php selected($booking_status, 'processing'); ?>><?php _e('Processing', 'togo-visa'); ?></option>
                        <option value="approved" <?php selected($booking_status, 'approved'); ?>><?php _e('Approved', 'togo-visa'); ?></option>
                        <option value="rejected" <?php selected($booking_status, 'rejected'); ?>><?php _e('Rejected', 'togo-visa'); ?></option>
                    </select>
                </div>
            </div>



            <div class="booking-meta-field">
                <label for="additional_info"><?php _e('Additional Information', 'togo-visa'); ?></label>
                <textarea id="additional_info" name="additional_info"><?php echo esc_textarea($additional_info); ?></textarea>
            </div>

            <?php if ($submitted_at) : ?>
            <div class="booking-meta-field">
                <label><?php _e('Submitted At', 'togo-visa'); ?></label>
                <p><strong><?php echo esc_html(date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($submitted_at))); ?></strong></p>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render Visa Info Meta Box
     *
     * @since 1.0.0
     * @param object $post
     * @return void
     */
    public function render_visa_info_meta_box($post)
    {
        $visa_id = get_post_meta($post->ID, '_visa_id', true);
        
        if ($visa_id) {
            $visa = get_post($visa_id);
            if ($visa) {
                ?>
                <div style="padding: 10px 0;">
                    <p><strong><?php _e('Associated Visa:', 'togo-visa'); ?></strong></p>
                    <p>
                        <a href="<?php echo esc_url(get_edit_post_link($visa_id)); ?>" target="_blank">
                            <?php echo esc_html($visa->post_title); ?>
                        </a>
                    </p>
                    <p>
                        <a href="<?php echo esc_url(get_permalink($visa_id)); ?>" target="_blank" class="button">
                            <?php _e('View Visa Page', 'togo-visa'); ?>
                        </a>
                    </p>
                </div>
                <?php
            }
        } else {
            echo '<p>' . __('No visa associated', 'togo-visa') . '</p>';
        }
    }

    /**
     * Save Booking Meta
     *
     * @since 1.0.0
     * @param int $post_id
     * @param object $post
     * @return void
     */
    public function save_booking_meta($post_id, $post)
    {
        // Verify nonce
        if (!isset($_POST['visa_booking_meta_nonce_field']) || 
            !wp_verify_nonce($_POST['visa_booking_meta_nonce_field'], 'visa_booking_meta_nonce')) {
            return;
        }

        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save fields
        $fields = array(
            '_applicant_name',
            '_applicant_email',
            '_applicant_phone',
            '_nationality',
            '_visa_type',
            '_processing_option',
            '_booking_price',
            '_additional_info',
            '_booking_status',
        );

        foreach ($fields as $field) {
            $key = ltrim($field, '_'); // Remove only leading underscore
            if (isset($_POST[$key])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$key]));
            }
        }

        // Update post title based on applicant name
        if (isset($_POST['applicant_name'])) {
            $visa_id = get_post_meta($post_id, '_visa_id', true);
            $visa_title = $visa_id ? get_the_title($visa_id) : '';
            
            $new_title = sprintf(
                '%s - %s',
                sanitize_text_field($_POST['applicant_name']),
                $visa_title
            );

            // Unhook this function to prevent infinite loop
            remove_action('save_post_togo_visa_booking', array($this, 'save_booking_meta'), 10);
            
            wp_update_post(array(
                'ID' => $post_id,
                'post_title' => $new_title,
            ));

            // Re-hook this function
            add_action('save_post_togo_visa_booking', array($this, 'save_booking_meta'), 10, 2);
        }
    }

    /**
     * Set Custom Columns
     *
     * @since 1.0.0
     * @param array $columns
     * @return array
     */
    public function set_custom_columns($columns)
    {
        $new_columns = array();
        
        foreach ($columns as $key => $value) {
            if ($key === 'title') {
                $new_columns[$key] = $value;
                $new_columns['applicant'] = __('Applicant', 'togo-visa');
                $new_columns['visa'] = __('Visa', 'togo-visa');
                $new_columns['status'] = __('Status', 'togo-visa');
                $new_columns['submitted'] = __('Submitted', 'togo-visa');
            } elseif ($key !== 'date') {
                $new_columns[$key] = $value;
            }
        }
        
        return $new_columns;
    }

    /**
     * Custom Column Content
     *
     * @since 1.0.0
     * @param string $column
     * @param int $post_id
     * @return void
     */
    public function custom_column_content($column, $post_id)
    {
        switch ($column) {
            case 'applicant':
                $name = get_post_meta($post_id, '_applicant_name', true);
                $email = get_post_meta($post_id, '_applicant_email', true);
                $phone = get_post_meta($post_id, '_applicant_phone', true);
                
                echo '<strong>' . esc_html($name) . '</strong><br>';
                echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a><br>';
                echo esc_html($phone);
                break;

            case 'visa':
                $visa_id = get_post_meta($post_id, '_visa_id', true);
                if ($visa_id) {
                    $visa = get_post($visa_id);
                    if ($visa) {
                        echo '<a href="' . esc_url(get_edit_post_link($visa_id)) . '">' . esc_html($visa->post_title) . '</a>';
                    }
                }
                break;

            case 'status':
                $status = get_post_meta($post_id, '_booking_status', true);
                $status_labels = array(
                    'pending' => __('Pending', 'togo-visa'),
                    'processing' => __('Processing', 'togo-visa'),
                    'approved' => __('Approved', 'togo-visa'),
                    'rejected' => __('Rejected', 'togo-visa'),
                );
                
                $label = isset($status_labels[$status]) ? $status_labels[$status] : __('Pending', 'togo-visa');
                echo '<span class="booking-status-badge status-' . esc_attr($status) . '">' . esc_html($label) . '</span>';
                break;

            case 'submitted':
                $submitted_at = get_post_meta($post_id, '_submitted_at', true);
                if ($submitted_at) {
                    echo esc_html(date_i18n(get_option('date_format'), strtotime($submitted_at)));
                }
                break;
        }
    }
}

<?php

namespace Togo_Visa;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Service Taxonomy Meta Class
 * Adds price and duration meta fields to togo_visa_service taxonomy terms
 *
 * @since 1.0.0
 */
class Service_Tax_Meta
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
        // Add form fields when adding new term
        add_action('togo_visa_service_add_form_fields', array($this, 'add_term_fields'));
        
        // Add form fields when editing term
        add_action('togo_visa_service_edit_form_fields', array($this, 'edit_term_fields'), 10, 2);
        
        // Save term meta
        add_action('created_togo_visa_service', array($this, 'save_term_fields'));
        add_action('edited_togo_visa_service', array($this, 'save_term_fields'));
        
        // Add columns to terms list
        add_filter('manage_edit-togo_visa_service_columns', array($this, 'add_columns'));
        add_filter('manage_togo_visa_service_custom_column', array($this, 'populate_columns'), 10, 3);
    }

    /**
     * Add fields when creating new term
     *
     * @since 1.0.0
     * @return void
     */
    public function add_term_fields()
    {
        ?>
        <div class="form-field">
            <label for="service_price"><?php esc_html_e('Price (USD)', 'togo-visa'); ?></label>
            <input type="number" name="service_price" id="service_price" step="0.01" min="0" value="0">
            <p class="description"><?php esc_html_e('Price for this service (e.g., 0 for free, 20 for express, 60 for urgent)', 'togo-visa'); ?></p>
        </div>
        
        <div class="form-field">
            <label for="service_duration"><?php esc_html_e('Duration', 'togo-visa'); ?></label>
            <input type="text" name="service_duration" id="service_duration" value="">
            <p class="description"><?php esc_html_e('Processing duration (e.g., "5-7 days", "2-3 days", "24-48h")', 'togo-visa'); ?></p>
        </div>
        <?php
    }

    /**
     * Add fields when editing term
     *
     * @since 1.0.0
     * @param object $term
     * @return void
     */
    public function edit_term_fields($term)
    {
        $price = get_term_meta($term->term_id, 'service_price', true);
        $duration = get_term_meta($term->term_id, 'service_duration', true);
        ?>
        <tr class="form-field">
            <th scope="row">
                <label for="service_price"><?php esc_html_e('Price (USD)', 'togo-visa'); ?></label>
            </th>
            <td>
                <input type="number" name="service_price" id="service_price" step="0.01" min="0" value="<?php echo esc_attr($price); ?>">
                <p class="description"><?php esc_html_e('Price for this service (e.g., 0 for free, 20 for express, 60 for urgent)', 'togo-visa'); ?></p>
            </td>
        </tr>
        
        <tr class="form-field">
            <th scope="row">
                <label for="service_duration"><?php esc_html_e('Duration', 'togo-visa'); ?></label>
            </th>
            <td>
                <input type="text" name="service_duration" id="service_duration" value="<?php echo esc_attr($duration); ?>">
                <p class="description"><?php esc_html_e('Processing duration (e.g., "5-7 days", "2-3 days", "24-48h")', 'togo-visa'); ?></p>
            </td>
        </tr>
        <?php
    }

    /**
     * Save term meta fields
     *
     * @since 1.0.0
     * @param int $term_id
     * @return void
     */
    public function save_term_fields($term_id)
    {
        if (isset($_POST['service_price'])) {
            update_term_meta($term_id, 'service_price', sanitize_text_field($_POST['service_price']));
        }
        
        if (isset($_POST['service_duration'])) {
            update_term_meta($term_id, 'service_duration', sanitize_text_field($_POST['service_duration']));
        }
    }

    /**
     * Add custom columns to terms list
     *
     * @since 1.0.0
     * @param array $columns
     * @return array
     */
    public function add_columns($columns)
    {
        $new_columns = array();
        
        foreach ($columns as $key => $value) {
            $new_columns[$key] = $value;
            
            // Add custom columns after name column
            if ($key === 'name') {
                $new_columns['service_price'] = esc_html__('Price', 'togo-visa');
                $new_columns['service_duration'] = esc_html__('Duration', 'togo-visa');
            }
        }
        
        return $new_columns;
    }

    /**
     * Populate custom columns
     *
     * @since 1.0.0
     * @param string $content
     * @param string $column_name
     * @param int $term_id
     * @return string
     */
    public function populate_columns($content, $column_name, $term_id)
    {
        if ($column_name === 'service_price') {
            $price = get_term_meta($term_id, 'service_price', true);
            $content = !empty($price) && $price > 0 ? '$' . $price : esc_html__('Free', 'togo-visa');
        }
        
        if ($column_name === 'service_duration') {
            $duration = get_term_meta($term_id, 'service_duration', true);
            $content = !empty($duration) ? esc_html($duration) : '—';
        }
        
        return $content;
    }
}

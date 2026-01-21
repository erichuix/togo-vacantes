<?php

namespace Togo_Visa;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Term Meta Class
 *
 * @since 1.0.0
 */
class Term_Meta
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
        add_filter('uxper_register_term_meta', array($this, 'register_term_meta'));
    }

    /**
     * Register Term Meta
     *
     * @since 1.0.0
     * @param array $configs
     * @return array
     */
    public function register_term_meta($configs)
    {
        $configs['togo_visa_taxonomy_image'] = array(
            'name'     => esc_html__('Visa Settings', 'togo-visa'),
            'taxonomy' => array(
                'togo_visa_category',
                'togo_visa_destination',
                'togo_visa_nationality',
                'togo_visa_type',
                'togo_visa_service'
            ),
            'fields'   => array(
                array(
                    'id'   => 'togo_visa_taxonomy_image',
                    'type' => 'image',
                    'title' => esc_html__('Featured Image', 'togo-visa'),
                ),
            ),
        );

        return $configs;
    }
}

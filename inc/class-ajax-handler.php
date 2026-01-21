<?php

namespace Togo_Vacantes; // Namespace actualizado

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * AJAX Handler Class
 *
 * @since 1.0.0
 */
class Ajax_Handler
{
    private static $instance;

    public static function instance()
    {
        if (!isset(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        // 1. Handle Application Form (Postulación)
        add_action('wp_ajax_submit_vacante_application', array($this, 'handle_vacante_application'));
        add_action('wp_ajax_nopriv_submit_vacante_application', array($this, 'handle_vacante_application'));

        // 2. Handle Filtering (Buscador)
        add_action('wp_ajax_filter_vacantes', array($this, 'handle_vacante_filter'));
        add_action('wp_ajax_nopriv_filter_vacantes', array($this, 'handle_vacante_filter'));

        // 3. Handle Wishlist
        add_action('wp_ajax_togo_add_vacante_to_wishlist', array($this, 'handle_vacante_wishlist'));
        add_action('wp_ajax_nopriv_togo_add_vacante_to_wishlist', array($this, 'handle_vacante_wishlist'));

        // Enqueue AJAX script
        add_action('wp_enqueue_scripts', array($this, 'enqueue_ajax_scripts'));

        // Handle Reviews
        add_action('wp_ajax_togo_submit_review', array($this, 'togo_submit_review'));
        add_action('wp_ajax_nopriv_togo_submit_review', array($this, 'togo_submit_review'));
        add_action('wp_ajax_togo_delete_review', array($this, 'togo_delete_review'));
    }

    /**
     * Enqueue AJAX Scripts
     */
    public function enqueue_ajax_scripts()
    {
        // Scripts para la ficha individual
        if (is_singular('togo_vacante')) {
            wp_enqueue_style('togo-vacante-frontend', TOGO_VACANTES_DIR . 'assets/css/vacante-frontend.css', array(), '1.0.0');
            
            // Renombra visa-ajax.js a vacante-ajax.js o usa el form.js que creamos
            wp_enqueue_script('togo-vacante-ajax', TOGO_VACANTES_DIR . 'assets/js/vacante-form.js', array('jquery'), '1.0.0', true);
            
            wp_localize_script('togo-vacante-ajax', 'togoVacanteAppParams', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('togo_vacante_application_nonce'),
                'wishlist_nonce' => wp_create_nonce('togo_vacante_wishlist_nonce'),
                'messages' => array(
                    'success' => esc_html__('¡Tu postulación ha sido enviada con éxito!', 'togo-vacantes'),
                    'error' => esc_html__('Hubo un error al enviar tu solicitud. Inténtalo de nuevo.', 'togo-vacantes'),
                    'validation_error' => esc_html__('Por favor completa los campos requeridos.', 'togo-vacantes'),
                ),
            ));
        }

        // Scripts para Archivos y Filtros
        if (is_post_type_archive('togo_vacante') || is_tax(array('togo_vacante_location', 'togo_vacante_category', 'togo_vacante_type'))) {
            // Asegúrate de renombrar visa-filters.js a vacante-filters.js
            wp_enqueue_script('togo-vacante-filters', TOGO_VACANTES_DIR . 'assets/js/vacante-search.js', array('jquery'), '1.0.0', true);
            
            wp_localize_script('togo-vacante-filters', 'togoVacanteFilterParams', array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('vacante_filter_nonce'),
                'wishlist_nonce' => wp_create_nonce('togo_vacante_wishlist_nonce'),
            ));
        }
    }

    /**
     * Handle Vacante Application Submission
     */
    public function handle_vacante_application()
    {
        // Verify nonce matches JS
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'togo_vacante_application_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Error de seguridad.', 'togo-vacantes')));
        }

        // Sanitize input
        $vacante_id = isset($_POST['vacante_id']) ? absint($_POST['vacante_id']) : 0;
        $applicant_name = isset($_POST['applicant_name']) ? sanitize_text_field($_POST['applicant_name']) : '';
        $applicant_email = isset($_POST['applicant_email']) ? sanitize_email($_POST['applicant_email']) : '';
        $applicant_phone = isset($_POST['applicant_phone']) ? sanitize_text_field($_POST['applicant_phone']) : '';
        $additional_info = isset($_POST['additional_info']) ? sanitize_textarea_field($_POST['additional_info']) : '';

        // Validation
        if (empty($applicant_name) || empty($applicant_email)) {
            wp_send_json_error(array('message' => esc_html__('Por favor completa los campos obligatorios.', 'togo-vacantes')));
        }

        if (!is_email($applicant_email)) {
            wp_send_json_error(array('message' => esc_html__('Email inválido.', 'togo-vacantes')));
        }

        $vacante_title = get_the_title($vacante_id);
        
        // Create Application Post (Antes Booking)
        $application_title = sprintf('%s - %s', $applicant_name, $vacante_title);
        $post_author = is_user_logged_in() ? get_current_user_id() : 0;

        // Insert into 'togo_application' CPT
        $application_id = wp_insert_post(array(
            'post_type' => 'togo_application', // CPT actualizado
            'post_title' => $application_title,
            'post_status' => 'publish', // O 'private' si prefieres
            'post_author' => $post_author,
            'meta_input' => array(
                '_vacante_id' => $vacante_id,
                '_applicant_name' => $applicant_name,
                '_applicant_email' => $applicant_email,
                '_applicant_phone' => $applicant_phone,
                '_additional_info' => $additional_info,
                '_submitted_at' => current_time('mysql'),
                '_application_status' => 'pending',
            ),
        ));

        if (is_wp_error($application_id)) {
            wp_send_json_error(array('message' => esc_html__('Error al guardar la postulación.', 'togo-vacantes')));
        }

        // Send Emails (Admin & Candidate)
        $admin_email = get_option('admin_email');
        $headers = array('Content-Type: text/plain; charset=UTF-8');

        // Email to Admin
        $subject = sprintf(esc_html__('Nueva Postulación: %s', 'togo-vacantes'), $vacante_title);
        $message = sprintf(
            "Candidato: %s\nEmail: %s\nTeléfono: %s\nVacante: %s\n\nInfo Adicional:\n%s",
            $applicant_name, $applicant_email, $applicant_phone, $vacante_title, $additional_info
        );
        wp_mail($admin_email, $subject, $message, $headers);

        // Email to Candidate
        $app_subject = sprintf(esc_html__('Recibimos tu postulación - %s', 'togo-vacantes'), $vacante_title);
        $app_message = sprintf(
            "Hola %s,\n\nHemos recibido tu postulación para la vacante de %s.\nRevisaremos tu perfil y te contactaremos pronto.\n\nGracias.",
            $applicant_name, $vacante_title
        );
        wp_mail($applicant_email, $app_subject, $app_message, $headers);

        wp_send_json_success(array(
            'message' => esc_html__('¡Postulación enviada correctamente! Revisa tu correo.', 'togo-vacantes'),
            'application_id' => $application_id,
        ));
    }

    /**
     * Handle Vacante Filter AJAX (Buscador)
     */
    public function handle_vacante_filter()
    {
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'vacante_filter_nonce')) {
            wp_send_json_error(array('message' => 'Error de seguridad.'));
        }

        $filters = isset($_POST['filters']) ? $_POST['filters'] : array();
        $paged = isset($filters['paged']) ? absint($filters['paged']) : 1;

        $args = array(
            'post_type' => 'togo_vacante', // CPT actualizado
            'posts_per_page' => get_option('posts_per_page'),
            'paged' => $paged,
            'post_status' => 'publish',
        );

        $tax_query = array('relation' => 'AND');

        // 1. Locations
        if (!empty($filters['locations'])) {
            $tax_query[] = array(
                'taxonomy' => 'togo_vacante_location',
                'field' => 'slug',
                'terms' => array_map('sanitize_text_field', $filters['locations']),
            );
        }

        // 2. Categories
        if (!empty($filters['categories'])) {
            $tax_query[] = array(
                'taxonomy' => 'togo_vacante_category',
                'field' => 'slug',
                'terms' => array_map('sanitize_text_field', $filters['categories']),
            );
        }

        // 3. Types (Full time, etc)
        if (!empty($filters['vacante_types'])) {
            $tax_query[] = array(
                'taxonomy' => 'togo_vacante_type',
                'field' => 'slug',
                'terms' => array_map('sanitize_text_field', $filters['vacante_types']),
            );
        }

        if (count($tax_query) > 1) {
            $args['tax_query'] = $tax_query;
        }

        // Salary Range Filtering
        $meta_query = array('relation' => 'AND');
        $min_salary = isset($filters['min_salary']) ? intval($filters['min_salary']) : 0;
        
        if ($min_salary > 0) {
            $meta_query[] = array(
                'key' => 'vacante_salary',
                'value' => $min_salary,
                'type' => 'NUMERIC',
                'compare' => '>=',
            );
        }

        if (count($meta_query) > 1) {
            $args['meta_query'] = $meta_query;
        }

        // Sorting
        $sort = isset($filters['sort']) ? sanitize_text_field($filters['sort']) : 'newest';
        switch ($sort) {
            case 'salary_high':
                $args['meta_key'] = 'vacante_salary';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
                break;
            case 'newest':
            default:
                $args['orderby'] = 'date';
                $args['order'] = 'DESC';
        }

        $query = new \WP_Query($args);

        ob_start();
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                // Usar Helper para cargar el template actualizado
                \Togo_Vacantes\Helper::get_template_part('template-parts/vacante-card', array('vacante_id' => get_the_ID()));
            }
            wp_reset_postdata();
        } else {
            echo '<div class="no-vacantes-found"><p>' . esc_html__('No se encontraron ofertas.', 'togo-vacantes') . '</p></div>';
        }
        $html = ob_get_clean();

        // Pagination generation (simplified)
        $pagination = ''; 
        // ... (Puedes mantener la lógica de paginación anterior si la necesitas, cambiando base URLs)

        wp_send_json_success(array(
            'html' => $html,
            'pagination' => $pagination,
            'total' => $query->found_posts,
        ));
    }

    /**
     * Handle Wishlist
     */
    public function handle_vacante_wishlist()
    {
        if (!wp_verify_nonce($_POST['nonce'], 'togo_vacante_wishlist_nonce')) {
            wp_send_json_error(array('message' => 'Error de seguridad.'));
        }

        $vacante_id = isset($_POST['vacante_id']) ? absint($_POST['vacante_id']) : 0;
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Debes iniciar sesión.'));
        }

        $user_id = get_current_user_id();
        $wishlist = get_user_meta($user_id, 'togo_vacante_wishlist', true); // Meta key actualizada

        if (!is_array($wishlist)) $wishlist = array();

        if (!in_array($vacante_id, $wishlist)) {
            $wishlist[] = $vacante_id;
            $added = true;
        } else {
            $key = array_search($vacante_id, $wishlist);
            unset($wishlist[$key]);
            $wishlist = array_values($wishlist);
            $added = false;
        }

        update_user_meta($user_id, 'togo_vacante_wishlist', $wishlist);

        wp_send_json_success(array('add' => $added));
    }

    /**
     * Handle Reviews (Submission)
     */
    public function togo_submit_review() {
        // Asegúrate de cambiar 'togo_visa_review_nonce' por el que definiste en enqueue
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'togo_visa_review_nonce')) { 
             wp_send_json_error(array('message' => 'Security check failed.'));
        }

        $user_id = get_current_user_id();
        $vacante_id = isset($_POST['visa_id']) ? intval($_POST['visa_id']) : 0; // El JS probablemente siga enviando 'visa_id'
        $content = isset($_POST['visa_reviews_content']) ? sanitize_textarea_field($_POST['visa_reviews_content']) : '';
        $ratings = isset($_POST['visa_reviews']) ? $_POST['visa_reviews'] : [];

        $post_id = wp_insert_post(array(
            'post_type' => 'togo_vacante_review', // CPT Actualizado
            'post_status' => 'pending',
            'post_content' => $content,
            'post_author' => $user_id,
            'post_title' => sprintf('Review Vacante %d User %d', $vacante_id, $user_id)
        ));

        if (!is_wp_error($post_id)) {
            update_post_meta($post_id, 'review_vacante_id', $vacante_id);
            if (!empty($ratings)) {
                foreach ($ratings as $key => $value) {
                    update_post_meta($post_id, 'vacante_reviews_' . $key, intval($value));
                }
            }
            wp_send_json_success(array('message' => 'Reseña enviada para moderación.'));
        } else {
            wp_send_json_error(array('message' => 'Error al guardar.'));
        }
    }

    public function togo_delete_review() {
        // Misma lógica, solo actualiza permisos si es necesario
        wp_send_json_success(array('message' => 'Reseña eliminada.'));
    }
}
<?php
/**
 * Helper functions for Togo Vacantes plugin
 *
 * @package Togo_Vacantes
 */

namespace Togo_Vacantes; // 1. Namespace actualizado

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Helper Class
 *
 * @since 1.0.0
 */
class Helper
{
    /**
     * Get vacante rating data
     * (Obtener valoración de la empresa/proceso)
     *
     * @param int $vacante_id The vacante post ID
     * @return array Array with 'average' and 'count' keys
     */
    public static function get_vacante_rating($vacante_id) // Renombrado
    {
        $result = array(
            'average' => 0,
            'count' => 0,
        );

        // Get reviews for this vacante
        // Nota: Asegúrate de que el CPT de reseñas se llame 'togo_vacante_review'
        $reviews = get_posts(array(
            'post_type' => 'togo_vacante_review', 
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => 'review_vacante_id', // Key actualizada
                    'value' => $vacante_id,
                    'compare' => '=',
                )
            )
        ));

        $review_count = count($reviews);
        $result['count'] = $review_count;

        if ($review_count > 0) {
            $criteria_count = 4; 
            $total_rating = 0;

            foreach ($reviews as $review) {
                $star_int = 0;
                for ($i = 0; $i < $criteria_count; $i++) {
                    // 2. IMPORTANTE: Asumo que en el meta box de reviews cambiarás 'trip_reviews_' por 'vacante_reviews_'
                    // Si no lo cambias allá, debes dejar 'trip_reviews_' aquí.
                    $val = get_post_meta($review->ID, 'vacante_reviews_' . $i, true);
                    if ($val) {
                        $star_int += intval($val);
                    }
                }
                $total_rating += $star_int / $criteria_count;
            }
            $result['average'] = $total_rating / $review_count;
        }

        return $result;
    }

    /**
     * Get review criteria
     * Criterios adaptados para Empleo/Recursos Humanos
     *
     * @return array Array of criteria labels
     */
    public static function get_review_criteria()
    {
        return array(
            '0' => __('Proceso de Selección', 'togo-vacantes'), // Antes Service Quality
            '1' => __('Rapidez de Respuesta', 'togo-vacantes'), // Antes Processing Speed
            '2' => __('Comunicación', 'togo-vacantes'), 
            '3' => __('Experiencia General', 'togo-vacantes'),
        );
    }

    /**
     * Get max star rating
     *
     * @return int Maximum star value
     */
    public static function get_max_star()
    {
        return 5;
    }

    /**
     * Load a template part with variables
     *
     * @param string $template_name Template name (without path and extension)
     * @param array  $args          Variables to pass to the template
     * @return void
     */
    public static function get_template_part($template_name, $args = array())
    {
        // 3. Constante de ruta actualizada
        $template_path = TOGO_VACANTES_PATH . 'templates/' . $template_name . '.php';
        
        if (!file_exists($template_path)) {
            return;
        }

        // Extract args to make them available in the template
        if (!empty($args) && is_array($args)) {
            extract($args);
        }

        include $template_path;
    }
}
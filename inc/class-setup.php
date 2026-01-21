<?php

namespace Togo_Vacantes; // 1. Namespace actualizado

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main Setup Class
 *
 * @since 1.0.0
 */
class Setup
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
        // 2. Include post type class (REQUIERE RENOMBRAR ARCHIVO FÍSICO)
        // De: class-visa.php -> A: class-vacante.php
        require_once TOGO_VACANTES_PATH . 'inc/post-type/class-vacante.php';
        
        // Initialize post type
        Post_Type\Vacante::instance(); // Asumiendo que cambias el nombre de la clase dentro del archivo

        // Include Review post type class
        require_once TOGO_VACANTES_PATH . 'inc/post-type/class-vacante-review.php';
        Post_Type\Vacante_Review::instance();

        // Include and initialize Elementor integration
        if (did_action('elementor/loaded')) {
            // Asegúrate de actualizar el namespace dentro de este archivo también
            require_once TOGO_VACANTES_PATH . 'inc/elementor/class-elementor.php';
            Elementor\Setup::instance();
        }

        // 3. Include and initialize Meta Boxes (Datos del empleo: Salario, Horario, etc.)
        require_once TOGO_VACANTES_PATH . 'inc/meta-box/class-vacante-meta-box.php';
        Meta_Box\Vacante_Meta_Box::instance();

        // Include and initialize Booking (Application) Meta Boxes
        require_once TOGO_VACANTES_PATH . 'inc/meta-box/class-application-meta-box.php';
        Meta_Box\Application_Meta_Box::instance();

        // Include and initialize Review Meta Boxes
        require_once TOGO_VACANTES_PATH . 'inc/meta-box/class-vacante-review-meta-box.php';
        Meta_Box\Vacante_Review_Meta_Box::instance();

        // Include and initialize AJAX Handler
        require_once TOGO_VACANTES_PATH . 'inc/class-ajax-handler.php';
        Ajax_Handler::instance();

        // Include and initialize Service (Skill) Taxonomy Meta
        require_once TOGO_VACANTES_PATH . 'inc/class-skill-tax-meta.php'; // Antes service-tax-meta
        Skill_Tax_Meta::instance();

        // Include and initialize General Term Meta (Image)
        require_once TOGO_VACANTES_PATH . 'inc/class-term-meta.php';
        Term_Meta::instance();

        // Enqueue frontend scripts
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));

        // Load custom templates
        add_filter('template_include', array($this, 'load_vacante_templates'));

        // Modify archive query (FILTROS DE BÚSQUEDA)
        add_action('pre_get_posts', array($this, 'modify_vacante_archive_query'));
    }

    /**
     * Enqueue Frontend Scripts
     *
     * @since 1.0.0
     * @return void
     */
   public function enqueue_frontend_scripts()
   {
       // Enqueue main CSS
       wp_enqueue_style(
           'togo-vacante-frontend',
           TOGO_VACANTES_DIR . 'assets/css/vacante-frontend.css', // Renombrar archivo CSS
           array(),
           '1.0.0'
       );
   
       // Enqueue form JS (only on single vacante pages)
       if (is_singular('togo_vacante')) {
           wp_enqueue_script(
               'togo-vacante-form',
               TOGO_VACANTES_DIR . 'assets/js/vacante-form.js', // Renombrar JS
               array('jquery'),
               '1.0.0',
               true
           );
       }

        // Enqueue custom search select JS
        wp_enqueue_script(
            'togo-vacante-search',
            TOGO_VACANTES_DIR . 'assets/js/vacante-search.js', // Renombrar JS
            array('jquery'),
            '1.0.0',
            true
        );
    }

    /**
     * Load Custom Templates
     *
     * @since 1.0.0
     * @param string $template
     * @return string
     */
    public function load_vacante_templates($template)
    {
        // Check if we're viewing a vacante post type archive
        if (is_post_type_archive('togo_vacante')) {
            $archive_template = TOGO_VACANTES_PATH . 'templates/archive-togo_vacante.php';
            if (file_exists($archive_template)) {
                return $archive_template;
            }
        }

        if (is_singular('togo_vacante')) {
            // Opcional: Plantilla single personalizada si la necesitas
             $single_template = TOGO_VACANTES_PATH . 'templates/single-togo_vacante.php';
             if (file_exists($single_template)) {
                 return $single_template;
             }
        }

        return $template;
    }

    /**
     * Modify Vacante Archive Query
     * Lógica para filtrar empleos por ubicación, categoría, salario, etc.
     *
     * @since 1.0.0
     * @param WP_Query $query
     * @return void
     */
    public function modify_vacante_archive_query($query)
    {
        if (!is_admin() && $query->is_main_query()) {
            // Detectar si estamos en archivo de vacantes o sus taxonomías
            if (is_post_type_archive('togo_vacante') || is_tax(array('togo_vacante_location', 'togo_vacante_type', 'togo_vacante_category'))) {
                
                $query->set('posts_per_page', get_option('posts_per_page'));

                // Apply filters from URL parameters
                $tax_query = array('relation' => 'AND');

                // 4. Locations filter (Antes Destinations)
                // URL: ?location=madrid,barcelona
                if (!empty($_GET['location'])) {
                    $locations = explode(',', sanitize_text_field($_GET['location']));
                    $tax_query[] = array(
                        'taxonomy' => 'togo_vacante_location',
                        'field' => 'slug',
                        'terms' => $locations,
                    );
                }

                // Visa Types -> Job Types (Tiempo completo, medio tiempo)
                // URL: ?job_type=full-time
                if (!empty($_GET['job_type'])) {
                    $job_types = explode(',', sanitize_text_field($_GET['job_type']));
                    $tax_query[] = array(
                        'taxonomy' => 'togo_vacante_type',
                        'field' => 'slug',
                        'terms' => $job_types,
                    );
                }

                // Categories filter (Marketing, IT, HR)
                // URL: ?category=it
                if (!empty($_GET['category'])) {
                    $categories = explode(',', sanitize_text_field($_GET['category']));
                    $tax_query[] = array(
                        'taxonomy' => 'togo_vacante_category',
                        'field' => 'slug',
                        'terms' => $categories,
                    );
                }

                // Skills filter (Antes Services)
                // URL: ?skill=php,java
                if (!empty($_GET['skill'])) {
                    $skills = explode(',', sanitize_text_field($_GET['skill']));
                    $tax_query[] = array(
                        'taxonomy' => 'togo_vacante_skill',
                        'field' => 'slug',
                        'terms' => $skills,
                    );
                }

                if (count($tax_query) > 1) {
                    $query->set('tax_query', $tax_query);
                }

                // 5. Price/Salary range filter
                // Cambiamos la lógica de Precio a Salario
                $meta_query = array('relation' => 'OR');
                $min_salary = isset($_GET['min_salary']) ? intval($_GET['min_salary']) : 0;
                $max_salary = isset($_GET['max_salary']) ? intval($_GET['max_salary']) : 1000000; // Un tope alto por defecto

                // Solo filtramos si hay parámetros en la URL
                if (isset($_GET['min_salary']) || isset($_GET['max_salary'])) {
                    $meta_query[] = array(
                        'key' => 'vacante_salary', // Meta key actualizada
                        'value' => array($min_salary, $max_salary),
                        'type' => 'NUMERIC',
                        'compare' => 'BETWEEN',
                    );
                }

                if (count($meta_query) > 1) {
                    $query->set('meta_query', $meta_query);
                }

                // 6. Sorting (Ordenamiento)
                if (!empty($_GET['sort'])) {
                    $sort = sanitize_text_field($_GET['sort']);
                    switch ($sort) {
                        case 'salary_low': // Antes price_low
                        case 'salary-low':
                            $query->set('meta_key', 'vacante_salary');
                            $query->set('orderby', 'meta_value_num');
                            $query->set('order', 'ASC');
                            break;
                        case 'salary_high': // Antes price_high
                        case 'salary-high':
                            $query->set('meta_key', 'vacante_salary');
                            $query->set('orderby', 'meta_value_num');
                            $query->set('order', 'DESC');
                            break;
                        case 'newest':
                            $query->set('orderby', 'date');
                            $query->set('order', 'DESC');
                            break;
                        case 'oldest':
                             $query->set('orderby', 'date');
                             $query->set('order', 'ASC');
                             break;
                    }
                }
            }
        }
    }
}
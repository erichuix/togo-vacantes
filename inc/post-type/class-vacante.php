<?php

namespace Togo_Vacantes\Post_Type; // 1. Namespace actualizado

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Vacante Post Type Class
 *
 * @since 1.0.0
 */
class Vacante // 2. Nombre de clase actualizado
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
		// Hook the post type and taxonomy registration to the 'init' action
		// Nota: Mantenemos el filtro 'uxper_' asumiendo que el tema padre lo requiere
		add_filter('uxper_register_post_type', array($this, 'register_post_type'));
		add_filter('uxper_register_taxonomy', array($this, 'register_taxonomy'));
	}

	/**
	 * Register Vacante Post Type
	 *
	 * @since 1.0.0
	 * @param array $post_types
	 * @return array
	 */
	public function register_post_type($post_types)
	{
		// 3. Definición del CPT Principal: VACANTE
		$post_types['togo_vacante'] = array(
			'label'           => esc_html__('Vacantes', 'togo-vacantes'),
			'singular_name'   => esc_html__('Vacante', 'togo-vacantes'),
			'supports'        => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'), // 'custom-fields' si lo necesitas
			'menu_icon'       => 'dashicons-briefcase', // Icono de Maletín
			'can_export'      => true,
			'show_in_rest'    => true, // Cambiado a true para compatibilidad con bloque editor/Gutenberg
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'menu_position'   => 5,
			'rewrite'         => array(
				'slug' => 'vacantes', // URL: midominio.com/vacantes/programador-php
			),
		);

		// 4. Definición del CPT Secundario: POSTULACIONES (Applications)
		// Antes "Visa Booking" -> Ahora "Applications"
		$post_types['togo_application'] = array(
			'label'           => esc_html__('Postulaciones', 'togo-vacantes'),
			'singular_name'   => esc_html__('Postulación', 'togo-vacantes'),
			'supports'        => array('title', 'editor'), // Quizás solo title si los datos van a meta fields
			'menu_icon'       => 'dashicons-email-alt', // Icono de sobre/email
			'public'          => false, // No son visibles al público en frontend
			'show_ui'         => true,
			'show_in_menu'    => true, // Aparecerá como submenú o menú separado
			'can_export'      => true,
			'show_in_rest'    => false,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'menu_position'   => 6,
			'hierarchical'    => false,
		);

		return $post_types;
	}

	/**
	 * Register Taxonomies for Vacante
	 *
	 * @since 1.0.0
	 * @param array $taxonomies
	 * @return array
	 */
	public function register_taxonomy($taxonomies)
	{
		// 5. Categoría (Sector)
		$taxonomies['togo_vacante_category'] = array(
			'post_type'    => 'togo_vacante',
			'hierarchical' => true,
			'show_in_rest' => true,
			'label'        => esc_html__('Categorías Vacante', 'togo-vacantes'),
			'singular_name'=> esc_html__('Categoría', 'togo-vacantes'),
			'rewrite'      => array(
				'slug' => 'vacante-category',
			),
		);

		// 6. Ubicación (Location) - Reemplaza a Destination
		$taxonomies['togo_vacante_location'] = array(
			'post_type'    => 'togo_vacante',
			'hierarchical' => true,
			'show_in_rest' => true,
			'label'        => esc_html__('Ubicaciones', 'togo-vacantes'),
			'singular_name'=> esc_html__('Ubicación', 'togo-vacantes'),
			'rewrite'      => array(
				'slug' => 'vacante-location',
			),
		);

		// Eliminé 'togo_visa_nationality' - No es necesaria para empleos generalmente

		// 7. Tipo de Empleo (Type) - Full time, Part time, Freelance
		$taxonomies['togo_vacante_type'] = array(
			'post_type'    => 'togo_vacante',
			'hierarchical' => true,
			'show_in_rest' => true,
			'label'        => esc_html__('Tipos de Contrato', 'togo-vacantes'),
			'singular_name'=> esc_html__('Tipo de Contrato', 'togo-vacantes'),
			'rewrite'      => array(
				'slug' => 'vacante-type',
			),
		);

		// 8. Habilidades (Skills) - Reemplaza a Service
		// Útil para etiquetas como: "Inglés Avanzado", "PHP", "Liderazgo"
		$taxonomies['togo_vacante_skill'] = array(
			'post_type'    => 'togo_vacante',
			'hierarchical' => false, // False funciona mejor como "Etiquetas" (Tags)
			'show_in_rest' => true,
			'label'        => esc_html__('Habilidades (Skills)', 'togo-vacantes'),
			'singular_name'=> esc_html__('Habilidad', 'togo-vacantes'),
			'rewrite'      => array(
				'slug' => 'vacante-skill',
			),
		);

		return $taxonomies;
	}
}
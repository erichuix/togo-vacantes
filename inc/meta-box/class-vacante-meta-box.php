<?php

namespace Togo_Vacantes\Meta_Box; // Namespace actualizado

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Vacante Meta Box Class
 */
class Vacante_Meta_Box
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
		add_action('add_meta_boxes', array($this, 'add_vacante_meta_boxes'));
		add_action('save_post_togo_vacante', array($this, 'save_vacante_meta_boxes'), 10, 2);
	}

	/**
	 * Registro de cajas de metadatos
	 */
	public function add_vacante_meta_boxes()
	{
		add_meta_box(
			'vacante_details',
			esc_html__('Detalles de la Vacante', 'togo-vacantes'),
			array($this, 'render_vacante_details_meta_box'),
			'togo_vacante',
			'normal',
			'high'
		);

		add_meta_box(
			'vacante_overview',
			esc_html__('Descripción del Puesto', 'togo-vacantes'),
			array($this, 'render_vacante_overview_meta_box'),
			'togo_vacante',
			'normal',
			'high'
		);

		add_meta_box(
			'vacante_requirements',
			esc_html__('Requisitos Detallados', 'togo-vacantes'),
			array($this, 'render_vacante_requirements_meta_box'),
			'togo_vacante',
			'normal',
			'high'
		);

		add_meta_box(
			'vacante_faqs',
			esc_html__('Preguntas sobre el Proceso', 'togo-vacantes'),
			array($this, 'render_vacante_faqs_meta_box'),
			'togo_vacante',
			'normal',
			'default'
		);
	}

	/**
	 * Render Detalles (Salario, Jornada, etc)
	 */
	public function render_vacante_details_meta_box($post)
	{
		wp_nonce_field('vacante_details_nonce', 'vacante_details_nonce_field');

		// Mapeo de campos: de Visa a Vacante
		$vacante_salary = get_post_meta($post->ID, 'vacante_salary', true);
		$vacante_hours = get_post_meta($post->ID, 'vacante_hours', true); // Antes processing_time
		$vacante_duration = get_post_meta($post->ID, 'vacante_duration', true); // Antes validity
		$vacante_experience = get_post_meta($post->ID, 'vacante_experience', true); // Antes type_detail
		?>
		<div class="vacante-meta-box-wrapper">
			<style>
				.vacante-meta-box-wrapper { padding: 10px 0; }
				.vacante-meta-field { margin-bottom: 20px; }
				.vacante-meta-field label { display: block; font-weight: 600; margin-bottom: 5px; }
				.vacante-meta-field input[type="text"],
				.vacante-meta-field input[type="number"],
				.vacante-meta-field textarea { width: 100%; padding: 8px; }
				.vacante-meta-field .description { font-size: 13px; color: #666; margin-top: 5px; }
			</style>

			<div class="vacante-meta-field">
				<label for="vacante_salary"><?php esc_html_e('Salario Ofrecido (Anual/Mensual)', 'togo-vacantes'); ?></label>
				<input type="number" id="vacante_salary" name="vacante_salary" value="<?php echo esc_attr($vacante_salary); ?>" step="0.01">
				<p class="description"><?php esc_html_e('Ejemplo: 35000 (Solo números)', 'togo-vacantes'); ?></p>
			</div>

			<div class="vacante-meta-field">
				<label for="vacante_hours"><?php esc_html_e('Horario / Jornada', 'togo-vacantes'); ?></label>
				<input type="text" id="vacante_hours" name="vacante_hours" value="<?php echo esc_attr($vacante_hours); ?>" placeholder="Ej: Lunes a Viernes, 9:00 - 18:00">
			</div>

			<div class="vacante-meta-field">
				<label for="vacante_experience"><?php esc_html_e('Experiencia Requerida', 'togo-vacantes'); ?></label>
				<input type="text" id="vacante_experience" name="vacante_experience" value="<?php echo esc_attr($vacante_experience); ?>" placeholder="Ej: 2-3 años en puestos similares">
			</div>

			<?php
			$benefits = get_post_meta($post->ID, 'vacante_benefits', true);
			$exclusions = get_post_meta($post->ID, 'vacante_exclusions', true);
			?>
			<div class="vacante-meta-field">
				<label for="vacante_benefits"><?php esc_html_e('Beneficios (Uno por línea)', 'togo-vacantes'); ?></label>
				<textarea id="vacante_benefits" name="vacante_benefits" rows="4"><?php echo esc_textarea($benefits); ?></textarea>
				<p class="description"><?php esc_html_e('Seguro médico, Trabajo remoto, Bonos, etc.', 'togo-vacantes'); ?></p>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Descripción del Puesto (Editor HTML)
	 */
	public function render_vacante_overview_meta_box($post)
	{
		wp_nonce_field('vacante_overview_nonce', 'vacante_overview_nonce_field');
		$content = get_post_meta($post->ID, 'vacante_overview', true);
		?>
		<div style="padding: 10px 0;">
			<textarea name="vacante_overview" id="vacante_overview" rows="10" style="width: 100%;"><?php echo esc_textarea($content); ?></textarea>
		</div>
		<?php
	}

	/**
	 * Requisitos (Mantiene estilo repetidor/acordeón)
	 */
	public function render_vacante_requirements_meta_box($post)
	{
		wp_nonce_field('vacante_requirements_nonce', 'vacante_requirements_nonce_field');
		$requirements = get_post_meta($post->ID, 'vacante_requirements', true);
		if (empty($requirements)) $requirements = array();
		?>
		<div class="requirements-accordion">
			<style>
				.requirement-item { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; background: #f9f9f9; position: relative; }
				.remove-requirement { position: absolute; right: 10px; top: 10px; color: red; cursor: pointer; font-weight: bold; }
			</style>
			<div id="requirements-list">
				<?php foreach ($requirements as $index => $req) : ?>
					<div class="requirement-item">
						<span class="remove-requirement">&times;</span>
						<input type="text" name="vacante_requirements[<?php echo $index; ?>][title]" value="<?php echo esc_attr($req['title']); ?>" placeholder="Título del requisito" style="width:100%; margin-bottom:10px;">
						<textarea name="vacante_requirements[<?php echo $index; ?>][content]" style="width:100%;"><?php echo esc_textarea($req['content']); ?></textarea>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button add-requirement"><?php esc_html_e('Añadir Requisito', 'togo-vacantes'); ?></button>
			<script>
				jQuery(document).ready(function($) {
					var idx = <?php echo count($requirements); ?>;
					$('.add-requirement').on('click', function() {
						var html = '<div class="requirement-item"><span class="remove-requirement">&times;</span>' +
							'<input type="text" name="vacante_requirements['+idx+'][title]" placeholder="Título" style="width:100%; margin-bottom:10px;">' +
							'<textarea name="vacante_requirements['+idx+'][content]" style="width:100%;"></textarea></div>';
						$('#requirements-list').append(html);
						idx++;
					});
					$(document).on('click', '.remove-requirement', function() { $(this).parent().remove(); });
				});
			</script>
		</div>
		<?php
	}

	/**
	 * FAQs (Mantiene estilo repetidor)
	 */
	public function render_vacante_faqs_meta_box($post)
	{
		wp_nonce_field('vacante_faqs_nonce', 'vacante_faqs_nonce_field');
		$faqs = get_post_meta($post->ID, 'vacante_faqs', true);
		if (empty($faqs)) $faqs = array();
		?>
		<div id="faqs-list">
			<?php foreach ($faqs as $index => $faq) : ?>
				<div class="faq-item" style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
					<input type="text" name="vacante_faqs[<?php echo $index; ?>][question]" value="<?php echo esc_attr($faq['question']); ?>" style="width:100%; margin-bottom:5px;">
					<textarea name="vacante_faqs[<?php echo $index; ?>][answer]" style="width:100%;"><?php echo esc_textarea($faq['answer']); ?></textarea>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button add-faq"><?php esc_html_e('Añadir Pregunta', 'togo-vacantes'); ?></button>
		<?php
	}

	/**
	 * Guardar Datos
	 */
	public function save_vacante_meta_boxes($post_id, $post)
	{
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
		if (!current_user_can('edit_post', $post_id)) return;

		// Guardar Detalles principales
		if (isset($_POST['vacante_details_nonce_field']) && wp_verify_nonce($_POST['vacante_details_nonce_field'], 'vacante_details_nonce')) {
			$fields = ['vacante_salary', 'vacante_hours', 'vacante_experience', 'vacante_benefits'];
			foreach ($fields as $field) {
				if (isset($_POST[$field])) {
					update_post_meta($post_id, $field, wp_kses_post($_POST[$field]));
				}
			}
		}

		// Guardar Descripción
		if (isset($_POST['vacante_overview_nonce_field']) && wp_verify_nonce($_POST['vacante_overview_nonce_field'], 'vacante_overview_nonce')) {
			update_post_meta($post_id, 'vacante_overview', wp_kses_post($_POST['vacante_overview']));
		}

		// Guardar Requisitos (Array)
		if (isset($_POST['vacante_requirements_nonce_field']) && wp_verify_nonce($_POST['vacante_requirements_nonce_field'], 'vacante_requirements_nonce')) {
			update_post_meta($post_id, 'vacante_requirements', $_POST['vacante_requirements']);
		}
	}
}
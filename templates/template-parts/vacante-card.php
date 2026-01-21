<?php
/**
 * Template part for displaying vacante card in grid
 *
 * @package Togo_Vacantes
 */

$vacante_id = isset($vacante_id) ? $vacante_id : get_the_ID();

// 1. Obtener Metadatos del Empleo
$salary = get_post_meta($vacante_id, 'vacante_salary', true);
$hours = get_post_meta($vacante_id, 'vacante_hours', true);
$experience = get_post_meta($vacante_id, 'vacante_experience', true);

// 2. Obtener Taxonomías (Ubicación y Tipo)
$locations = get_the_terms($vacante_id, 'togo_vacante_location');
$location_name = '';
if ($locations && !is_wp_error($locations)) {
    $location_name = $locations[0]->name;
}

$types = get_the_terms($vacante_id, 'togo_vacante_type');
$type_name = '';
if ($types && !is_wp_error($types)) {
    $type_name = $types[0]->name;
}
?>

<article <?php post_class('vacante-card'); ?>>
    <div class="vacante-card-inner">
        
        <div class="vacante-card-image">
            <?php if (has_post_thumbnail($vacante_id)) : ?>
                <a href="<?php echo get_the_permalink($vacante_id); ?>">
                    <?php echo get_the_post_thumbnail($vacante_id, 'medium_large', array('class' => 'attachment-medium_large size-medium_large wp-post-image', 'alt' => get_the_title($vacante_id)) ); ?>
                </a>
            <?php else : ?>
                <a href="<?php echo get_the_permalink($vacante_id); ?>">
                    <img src="<?php echo esc_url(TOGO_VACANTES_DIR . 'assets/images/placeholder.jpg'); ?>" alt="<?php the_title_attribute(); ?>">
                </a>
            <?php endif; ?>

            <?php if ($type_name) : ?>
                <div class="vacante-card-badges">
                    <span class="badge badge-type"><?php echo esc_html($type_name); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($location_name) : ?>
                <div class="vacante-card-destination">
                    <span><?php echo esc_html(strtoupper($location_name)); ?></span>
                </div>
            <?php endif; ?>

            <?php
            $is_in_wishlist = false;
            // Nota: Debemos actualizar el JS para que apunte a 'togo-add-vacante-wishlist'
            $wishlist_class = 'vacante-card-wishlist togo-add-vacante-wishlist';
            
            if (is_user_logged_in()) {
                $user_wishlist = get_user_meta(get_current_user_id(), 'togo_vacante_wishlist', true);
                if (!empty($user_wishlist) && is_array($user_wishlist)) {
                    $is_in_wishlist = in_array($vacante_id, $user_wishlist);
                    if ($is_in_wishlist) {
                        $wishlist_class .= ' added';
                    }
                }
            }
            ?>
            <button class="<?php echo esc_attr($wishlist_class); ?>" data-vacante-id="<?php echo esc_attr($vacante_id); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                </svg>
            </button>
        </div>

        <div class="vacante-card-content">
            
            <h3 class="vacante-card-title">
                <a href="<?php echo get_the_permalink($vacante_id); ?>"><?php echo get_the_title($vacante_id); ?></a>
            </h3>

            <div class="vacante-card-meta">
                
                <?php if ($location_name) : ?>
                    <div class="vacante-meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span><?php echo esc_html($location_name); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($hours) : ?>
                    <div class="vacante-meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span><?php echo esc_html($hours); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($experience) : ?>
                    <div class="vacante-meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span><?php echo esc_html($experience); ?></span>
                    </div>
                <?php endif; ?>

            </div>

            <div class="vacante-card-footer">
                
                <div class="vacante-date">
                    <span class="date-text">
                        <?php printf( esc_html__( '%s ago', 'togo-vacantes' ), human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) ); ?>
                    </span>
                </div>

                <?php if ($salary) : ?>
                    <div class="vacante-card-price">
                        <span class="price-amount">$<?php echo number_format((float)$salary); ?></span>
                    </div>
                <?php else : ?>
                    <div class="vacante-card-price">
                        <span class="price-amount" style="font-size: 14px;"><?php esc_html_e('Ver oferta', 'togo-vacantes'); ?></span>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>
</article>
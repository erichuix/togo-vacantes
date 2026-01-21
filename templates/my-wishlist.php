<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

$columns = $args['columns'] ? $args['columns'] : 3;
$columns_tablet = isset($args['columns_tablet']) && !empty($args['columns_tablet']) ? $args['columns_tablet'] : 2;
$columns_mobile = isset($args['columns_mobile']) && !empty($args['columns_mobile']) ? $args['columns_mobile'] : 1;

$user_id = get_current_user_id();
$wishlist = get_user_meta($user_id, 'togo_wishlist', true);

// Filter to get only visa items
$visa_wishlist = array();
if (!empty($wishlist) && is_array($wishlist)) {
    foreach ($wishlist as $post_id) {
        if (get_post_type($post_id) === 'togo_visa') {
            $visa_wishlist[] = $post_id;
        }
    }
}

if (!empty($visa_wishlist)) {
    echo '<div class="my-visa-wishlist">';
    echo '<div class="visa-grid" style="display: grid; grid-template-columns: repeat(' . $columns . ', 1fr); gap: 24px;">';
    echo '<style>';
    echo '@media (max-width: 991px) { .visa-grid { grid-template-columns: repeat(' . $columns_tablet . ', 1fr) !important; } }';
    echo '@media (max-width: 767px) { .visa-grid { grid-template-columns: repeat(' . $columns_mobile . ', 1fr) !important; } }';
    echo '</style>';
    
    
    foreach ($visa_wishlist as $visa_id) {
        // Set visa_id explicitly for the template
        $visa_id = $visa_id; // Make it clear we're passing this variable
        
        // Include visa card template with visa_id in scope
        \Togo_Visa\Helper::get_template_part('template-parts/visa-card', array('visa_id' => $visa_id));
    }
    
    echo '</div>';
    echo '</div>';
} else {
    echo '<div class="template-empty" style="text-align: center; padding: 60px 20px;">';
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 20px; color: #d1d5db;">';
    echo '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>';
    echo '</svg>';
    echo '<h3 style="margin: 0 0 12px; font-size: 24px; color: #1f2937;">' . __('No visas saved yet!', 'togo-visa') . '</h3>';
    echo '<p style="margin: 0 0 24px; color: #6b7280; font-size: 16px;">' . __('Click the heart icon to save visas you\'re interested in.', 'togo-visa') . '</p>';
    echo '<a href="' . esc_url(get_post_type_archive_link('togo_visa')) . '" class="togo-button full-filled" style="display: inline-block; padding: 12px 32px; background: #ef4444; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">' . __('Browse Visas', 'togo-visa') . '</a>';
    echo '</div>';
}

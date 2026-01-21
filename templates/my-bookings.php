<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

$show_filter = isset($args['show_filter']) ? $args['show_filter'] : 'yes';
$current_user = wp_get_current_user();
$user_id = $current_user->ID;

// Get current page number
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$posts_per_page = isset($args['posts_per_page']) ? $args['posts_per_page'] : 10;
$status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : 'all';

// Get the current page URL
$current_url = strtok((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]", '?');

// Query arguments
$query_args = array(
    'post_type' => 'togo_visa_booking',
    'posts_per_page' => $posts_per_page,
    'paged' => $paged,
    'author' => $user_id,
    'orderby' => 'date',
    'order' => 'DESC'
);

// Add status filter if not "all"
if (!empty($status) && $status != 'all') {
    $query_args['meta_query'][] = array(
        'key' => '_booking_status',
        'value' => $status,
        'compare' => '='
    );
}

$bookings_query = new WP_Query($query_args);
$total_pages = $bookings_query->max_num_pages;

echo '<div class="togo-my-visa-bookings">';

// Status filter
if ($show_filter == 'yes') {
    echo '<ul class="filter-status">';
    echo '<li><a href="' . add_query_arg('status', 'all') . '" class="' . ($status == 'all' ? 'active' : '') . '">' . __('All', 'togo-visa') . '</a></li>';
    echo '<li><a href="' . add_query_arg('status', 'pending') . '" class="' . ($status == 'pending' ? 'active' : '') . '">' . __('Pending', 'togo-visa') . '</a></li>';
    echo '<li><a href="' . add_query_arg('status', 'processing') . '" class="' . ($status == 'processing' ? 'active' : '') . '">' . __('Processing', 'togo-visa') . '</a></li>';
    echo '<li><a href="' . add_query_arg('status', 'approved') . '" class="' . ($status == 'approved' ? 'active' : '') . '">' . __('Approved', 'togo-visa') . '</a></li>';
    echo '<li><a href="' . add_query_arg('status', 'rejected') . '" class="' . ($status == 'rejected' ? 'active' : '') . '">' . __('Rejected', 'togo-visa') . '</a></li>';
    echo '</ul>';
}

if ($bookings_query->have_posts()) {
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th scope="col">' . __('#ID', 'togo-visa') . '</th>';
    echo '<th scope="col">' . __('Visa', 'togo-visa') . '</th>';
    echo '<th scope="col">' . __('Submitted', 'togo-visa') . '</th>';
    echo '<th scope="col">' . __('Applicant', 'togo-visa') . '</th>';
    echo '<th scope="col">' . __('Status', 'togo-visa') . '</th>';
    echo '<th scope="col"></th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    while ($bookings_query->have_posts()) {
        $bookings_query->the_post();
        $booking_id = get_the_ID();
        
        // Get booking meta
        $visa_id = get_post_meta($booking_id, '_visa_id', true);
        $applicant_name = get_post_meta($booking_id, '_applicant_name', true);
        $booking_status = get_post_meta($booking_id, '_booking_status', true);
        $submitted_at = get_post_meta($booking_id, '_submitted_at', true);
        
        $view_booking_url = add_query_arg('view_visa', $booking_id, $current_url);
        
        echo '<tr>';
        echo '<td data-label="' . __('#ID', 'togo-visa') . '" class="booking-id">' . $booking_id . '</td>';
        echo '<td data-label="' . __('Visa', 'togo-visa') . '" class="visa-info">';
        if ($visa_id) {
            $visa_image = get_the_post_thumbnail($visa_id, 'thumbnail');
            echo '<p>';
            if ($visa_image) {
                echo $visa_image;
            }
            echo '<span class="visa-name">' . get_the_title($visa_id) . '</span>';
            echo '</p>';
        }
        echo '</td>';
        echo '<td data-label="' . __('Submitted', 'togo-visa') . '">' . ($submitted_at ? date('M d, Y', strtotime($submitted_at)) : '-') . '</td>';
        echo '<td data-label="' . __('Applicant', 'togo-visa') . '">' . esc_html($applicant_name) . '</td>';
        
        // Status badge
        $status_class = $booking_status ? $booking_status : 'pending';
        $status_label = ucfirst($status_class);
        echo '<td data-label="' . __('Status', 'togo-visa') . '"><span class="status-badge ' . $status_class . '">' . $status_label . '</span></td>';
        
        echo '<td>';
        echo '<a href="' . esc_url($view_booking_url) . '" class="togo-button full-filled view-booking">' . __('Detail', 'togo-visa') . '</a>';
        echo '</td>';
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    
    wp_reset_postdata();
    
    // Pagination
    if ($total_pages > 1) {
        echo '<div class="togo-pagination">';
        echo paginate_links(array(
            'base' => add_query_arg('paged', '%#%'),
            'format' => '?paged=%#%',
            'current' => max(1, $paged),
            'total' => $total_pages,
            'prev_text' => __('<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'),
            'next_text' => __('<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'),
            'type' => 'list',
        ));
        echo '</div>';
    }
} else {
    echo '<div class="template-empty" style="text-align: center; padding: 60px 20px;">';
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 20px; color: #d1d5db;">';
    echo '<path d="M9 11H15M9 15H15M17 3H7C5.89543 3 5 3.89543 5 5V19C5 20.1046 5.89543 21 7 21H17C18.1046 21 19 20.1046 19 19V5C19 3.89543 18.1046 3 17 3Z"></path>';
    echo '</svg>';
    echo '<h3 style="margin: 0 0 12px; font-size: 24px; color: #1f2937;">' . __('No visa bookings found', 'togo-visa') . '</h3>';
    echo '<p style="margin: 0 0 24px; color: #6b7280; font-size: 16px;">' . __('You have not submitted any visa applications yet.', 'togo-visa') . '</p>';
    echo '<a href="' . esc_url(get_post_type_archive_link('togo_visa')) . '" class="togo-button full-filled" style="display: inline-block; padding: 12px 32px; background: #ef4444; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">' . __('Browse Visas', 'togo-visa') . '</a>';
    echo '</div>';
}

echo '</div>';

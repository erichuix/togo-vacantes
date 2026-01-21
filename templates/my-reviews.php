<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Check if the user is logged in before proceeding
if (!is_user_logged_in()) {
    return;
}

// Get the current user ID
$current_user = wp_get_current_user();
if (!$current_user || !isset($current_user->ID)) {
    return; // User not found or not logged in
}

$user_id = $current_user->ID;

// Query for completed/approved visa bookings for this user
$args = array(
    'post_type' => 'togo_visa_booking',
    'posts_per_page' => -1,
    'author' => $user_id,
    'meta_query' => array(
        'relation' => 'AND',
        array(
            'key' => '_booking_status',
            'value' => 'approved',
            'compare' => '='
        )
    ),
    'orderby' => 'date',
    'order' => 'DESC'
);

$bookings_query = new WP_Query($args);
$visas = [];

// Check if there are any completed bookings
if (!$bookings_query->have_posts()) {
    echo '<div class="template-empty">';
    echo '<h5>' . __('No visa bookings completed yet!', 'togo-visa') . '</h5>';
    echo '<a href="' . esc_url(get_post_type_archive_link('togo_visa')) . '" class="togo-button full-filled">' . __('Browse Visas', 'togo-visa') . '</a>';
    echo '</div>';
} else {
    while ($bookings_query->have_posts()) {
        $bookings_query->the_post();
        $visa_id = get_post_meta(get_the_ID(), '_visa_id', true);
        if ($visa_id && get_post_type($visa_id) === 'togo_visa') {
            $visas[] = $visa_id;
        }
    }
    wp_reset_postdata();
}

// Remove duplicate visas
$visas = array_unique($visas);

// Pagination setup
$posts_per_page = get_option('posts_per_page');
$items_per_page = apply_filters('togo_visa_reviews_per_page', $posts_per_page);
$total_items = count($visas);
$current_page = max(1, get_query_var('paged', 1));
$total_pages = ceil($total_items / $items_per_page);

// Slice the visas array for the current page
$visas_to_display = array_slice($visas, ($current_page - 1) * $items_per_page, $items_per_page);

// Set global review settings for child templates to access
global $togo_visa_review_settings;
$togo_visa_review_settings = $settings;
?>
<div class="my-account-wrapper">
    <?php
    if (isset($_GET['new']) && $_GET['new'] != '') {
        // Add review form (will need to create this)
        $template_path = TOGO_VISA_PATH . 'templates/my-reviews/add-review.php';
        if (file_exists($template_path)) {
            include $template_path;
        }
    } else if (isset($_GET['edit']) && $_GET['edit'] != '') {
        // Edit review form (will need to create this)
        $template_path = TOGO_VISA_PATH . 'templates/my-reviews/edit-review.php';
        if (file_exists($template_path)) {
            include $template_path;
        }
    } else if (isset($_GET['success']) && $_GET['success'] === 'true') {
        // Thank you page (will need to create this)
        $template_path = TOGO_VISA_PATH . 'templates/my-reviews/review-thankyou.php';
        if (file_exists($template_path)) {
            include $template_path;
        }
    } else {
    ?>
        <div class="review-items">
            <?php
            // Loop through the visas for the current page and display the reviews
            foreach ($visas_to_display as $visa_id) {
                // Include review item template with settings
                $template_path = TOGO_VISA_PATH . 'templates/my-reviews/review-item.php';
                if (file_exists($template_path)) {
                    // Pass settings to template
                    $review_settings = $settings;
                    include $template_path;
                }
            }
            ?>
        </div>
        <?php
        if ($total_pages > 1) {
            echo '<div class="togo-pagination">';
            echo paginate_links(array(
                'base' => add_query_arg('paged', '%#%'),
                'format' => '?paged=%#%',
                'total' => $total_pages,
                'prev_text' => __('<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'),
                'next_text' => __('<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'),
                'type' => 'list',
            ));
            echo '</div>';
        }
        ?>
    <?php } ?>
</div>

<div class="togo-modal togo-modal-delete-review" id="delete-review">
    <div class="togo-modal-overlay"></div>
    <div class="togo-modal-content">
        <div class="togo-modal-header">
            <h3 class="togo-modal-title"><?php echo esc_html__('Delete Review', 'togo-visa'); ?></h3>
            <div class="togo-modal-close"><?php echo \Togo\Icon::get_svg('x'); ?></div>
        </div>
        <div class="togo-modal-body">
            <p><?php echo esc_html__('Are you sure you want to delete this review?', 'togo-visa'); ?></p>
        </div>
        <div class="togo-modal-footer">
            <input type="hidden" name="review_id" value="">
            <a href="#" class="togo-modal-close togo-button line"><?php echo esc_html__('Cancel', 'togo-visa'); ?></a>
            <a href="#" class="togo-button full-filled action-delete-review">
                <?php echo esc_html__('Delete', 'togo-visa'); ?>
                <?php echo \Togo\Icon::get_svg('spinner-one', 'loading-icon'); ?>
            </a>
        </div>
    </div>
</div>

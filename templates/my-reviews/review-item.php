<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Get the current user ID
$current_user = wp_get_current_user();
if (!$current_user || !isset($current_user->ID)) {
    return; // User not found or not logged in
}

// $visa_id is passed from the parent template
if (empty($visa_id)) {
    return; // No visa ID provided
}

// Get the current page URL
$current_url = home_url($_SERVER['REQUEST_URI']);
// Link to visa single page for new review
$new_review_url = add_query_arg('new', $visa_id, get_permalink($current_url));

// Get review settings from widget or use defaults
if (isset($review_settings) && !empty($review_settings['review_criteria'])) {
    $single_visa_reviews = $review_settings['review_criteria'];
    $single_visa_max_star = $review_settings['max_stars'];
} else {
    // Fallback to default criteria
    $single_visa_reviews = [
        ['text' => __('Service Quality', 'togo-visa')],
        ['text' => __('Processing Speed', 'togo-visa')],
        ['text' => __('Communication', 'togo-visa')],
        ['text' => __('Overall Experience', 'togo-visa')],
    ];
    $single_visa_max_star = 5;
}

$visa_link = get_permalink($visa_id);
$args_review = array(
    'post_type' => 'togo_visa_review',
    'posts_per_page' => 1,
    'post_status' => array('publish', 'pending'),
    'author' => $current_user->ID,
    'meta_query' => array(
        array(
            'key' => 'review_visa_id',
            'value' => $visa_id,
            'compare' => '=',
        )
    )
);

$visa_reviews = get_posts($args_review);

if ($visa_reviews) {
    // Remove all query parameter from the URL
    $current_url = remove_query_arg(array_keys($_GET), get_permalink($current_url));
    $edit_review_url = add_query_arg('edit', $visa_reviews[0]->ID, $current_url);
} else {
    $edit_review_url = '#';
}

echo '<div class="review-item">';
echo '<div class="review-item__top">';
echo sprintf(
    '<h3 class="review-item__title"><span class="review-item__label">%s:</span><a href="%s" target="_blank">%s %s</a></h3>',
    esc_html__('For visa', 'togo-visa'),
    esc_url($visa_link),
    esc_html(get_the_title($visa_id)),
    \Togo\Icon::get_svg('external-link')
);
if ($visa_reviews) {
    $visa_review_status = get_post_status($visa_reviews[0]->ID);
    if ($visa_review_status === 'pending') {
        echo '<span class="review-item__status pending">' . esc_html__('Waiting for approval', 'togo-visa') . '</span>';
    }
    if ($visa_review_status === 'publish') {
        echo '<span class="review-item__status published">' . esc_html__('Published', 'togo-visa') . '</span>';
    }
}
echo '</div>';
echo '<div class="review-item__content">';
if ($visa_reviews) {
    $percent = 0;
    $review_id = $visa_reviews[0]->ID;
    $review_content = $visa_reviews[0]->post_content;
    $review_date = date('M d, Y', strtotime($visa_reviews[0]->post_date));
    $visa_reviews_images = get_post_meta($review_id, 'trip_reviews_images', true);
    $overall = 0;
    foreach ($single_visa_reviews as $key => $value) {
        $value = get_post_meta($review_id, 'trip_reviews_' . $key, true);
        $overall += intval($value);
    }
    $star = $overall / count($single_visa_reviews);
    if ($star) {
        $percent = $star / $single_visa_max_star * 100;
    }
    echo '<div class="review-item__rating">';
    for ($i = 1; $i <= $single_visa_max_star; $i++) {
        echo \Togo\Icon::get_svg('star');
    }
    echo '<span class="current-stars" style="width: ' . $percent . '%">';
    for ($i = 1; $i <= $single_visa_max_star; $i++) {
        echo \Togo\Icon::get_svg('star');
    }
    echo '</span>';
    echo '</div>';
    if ($review_content) {
        echo '<div class="review-item__description">';
        echo '<p>' . esc_html($review_content) . '</p>';
        echo '</div>';
    }
    if ($visa_reviews_images) {
        $visa_reviews_images = explode('|', $visa_reviews_images);
        echo '<div class="review-item__images">';
        foreach ($visa_reviews_images as $image) {
            echo '<div class="review-item__image">';
            echo wp_get_attachment_image($image, 'thumbnail');
            echo '</div>';
        }
        echo '</div>';
    }
    echo '<div class="review-item__meta">';
    if ($review_date) {
        echo sprintf(
            '<div class="review-item__date">%s %s</div>',
            esc_html__('On', 'togo-visa'),
            esc_html($review_date)
        );
    }
    echo '<div class="review-item__actions">';
    echo sprintf(
        '<a href="%s" class="edit-review">%s %s</a>',
        esc_url($edit_review_url),
        \Togo\Icon::get_svg('pencil'),
        esc_html__('Edit', 'togo-visa')
    );
    echo sprintf(
        '<a href="#delete-review" data-review-id="%s" class="delete-review togo-open-modal">%s %s</a>',
        esc_attr($visa_reviews[0]->ID),
        \Togo\Icon::get_svg('trash'),
        esc_html__('Delete', 'togo-visa')
    );
    echo '</div>';
    echo '</div>';
} else {
    echo sprintf(
        '<a href="%s" class="leave-review">%s %s</a>',
        esc_url($new_review_url),
        \Togo\Icon::get_svg('pencil'),
        esc_html__('Leave a review', 'togo-visa')
    );
}
echo '</div>';
echo '</div>';

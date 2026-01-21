<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Get the current user ID
$current_user = wp_get_current_user();
if (!$current_user || !isset($current_user->ID)) {
    return; // User not found or not logged in
}

// Get the user ID
$user_id = $current_user->ID;

// Get current page URL without query parameters
$current_url = home_url($_SERVER['REQUEST_URI']);

// Remove all query parameter from the URL
$current_url = remove_query_arg(array_keys($_GET), $current_url);

// Add the "success" query parameter to the URL
$current_url = add_query_arg('success', 'true', $current_url);

// Check if the 'edit' parameter is set and not empty
if (!isset($_GET['edit']) || empty($_GET['edit'])) {
    return;
}

$review_id = intval($_GET['edit']);

// Get review settings from session/global or use defaults
global $togo_visa_review_settings;
if (isset($togo_visa_review_settings) && !empty($togo_visa_review_settings['review_criteria'])) {
    $single_visa_reviews = $togo_visa_review_settings['review_criteria'];
    $single_visa_max_star = $togo_visa_review_settings['max_stars'];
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

// Get the review post by id
$review_post = get_post($review_id);
// Get content from the review post
$review_content = $review_post->post_content;
$review_visa_id = get_post_meta($review_id, 'review_visa_id', true);
$review_gallery = get_post_meta($review_id, 'trip_reviews_images', true);
$visa_name = get_the_title($review_visa_id);
?>
<div class="add-review-wrapper">
    <h3><?php echo esc_html__('Edit review for', 'togo-visa') . ' ' . esc_html($visa_name); ?></h3>
    <form action="" method="post" multipart="multipart/form-data" class="my-review-form edit-review-form">
        <?php
        if ($single_visa_reviews) {
            foreach ($single_visa_reviews as $key => $value) {
                $visa_review = get_post_meta($review_id, 'trip_reviews_' . $key, true);
                if (intval($visa_review)) {
                    $rating_active = 'active';
                } else {
                    $rating_active = '';
                }
                echo '<div class="form-group rating-group">';
                echo '<label for="visa_reviews_' . $key . '">' . esc_html($value['text']) . '</label>';
                echo '<div class="rating ' . $rating_active . '">';
                for ($i = 1; $i <= $single_visa_max_star; $i++) {
                    if ($i == intval($visa_review)) {
                        echo \Togo\Icon::get_svg('star', 'active');
                    } else {
                        echo \Togo\Icon::get_svg('star');
                    }
                }
                echo '</div>';
                echo '<input type="hidden" name="visa_reviews[' . $key . ']" id="visa_reviews_' . $key . '" min="0" max="' . $single_visa_max_star . '" value="' . esc_attr($visa_review) . '" required>';
                echo '</div>';
            }
        }
        ?>
        <div class="form-group">
            <label for="visa_reviews_content"><?php echo esc_html__('Review', 'togo-visa'); ?></label>
            <textarea name="visa_reviews_content" id="visa_reviews_content" rows="5" placeholder="<?php echo esc_html__('Write your review here', 'togo-visa'); ?>" required><?php echo esc_html($review_content); ?></textarea>
        </div>
        <div class="form-group">
            <div class="label"><?php echo esc_html__('Images', 'togo-visa'); ?></div>
            <div class="review-gallery">
                <div id="image-preview">
                    <?php
                    if ($review_gallery) {
                        $review_gallery = explode('|', $review_gallery);
                        foreach ($review_gallery as $image_id) {
                            $image_url = wp_get_attachment_url($image_id);
                            if ($image_url) {
                                echo '<div class="preview-item">';
                                echo '<img src="' . esc_url($image_url) . '" width="100" />';
                                echo '<input type="hidden" name="review_images[]" value="' . esc_attr($image_id) . '" />';
                                echo '<button type="button" class="remove-image">' . \Togo\Icon::get_svg('trash') . '</button>';
                                echo '</div>';
                            }
                        }
                    }
                    ?>
                </div>
                <label for="review_images" class="upload-button">
                    <input type="file" name="review_images_upload[]" id="review_images" accept="image/*" multiple>
                    <?php echo \Togo\Icon::get_svg('upload', 'upload-icon'); ?>
                    <?php echo \Togo\Icon::get_svg('spinner-one', 'loading-icon'); ?>
                </label>
            </div>
        </div>
        <div class="form-group">
            <input type="hidden" name="review_id" value="<?php echo esc_attr($review_id); ?>">
            <input type="hidden" name="visa_id" value="<?php echo esc_attr($review_visa_id); ?>">
            <input type="hidden" name="redirect" value="<?php echo esc_url($current_url); ?>">
            <button type="submit" class="togo-button full-filled"><?php echo esc_html__('Submit', 'togo-visa'); ?>
                <?php echo \Togo\Icon::get_svg('spinner-one', 'loading-icon'); ?>
            </button>
        </div>
    </form>
</div>

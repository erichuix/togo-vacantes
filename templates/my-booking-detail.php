<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Get the current page URL
$current_url = strtok((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]", '?');

$booking_id = isset($_GET['view_visa']) ? absint($_GET['view_visa']) : 0;

if (!$booking_id) {
    echo '<p>' . __('Invalid booking ID.', 'togo-visa') . '</p>';
    return;
}

// Get booking post
$booking = get_post($booking_id);

if (!$booking || $booking->post_type !== 'togo_visa_booking') {
    echo '<p>' . __('Booking not found.', 'togo-visa') . '</p>';
    return;
}

// Verify user owns this booking
$applicant_email = get_post_meta($booking_id, '_applicant_email', true);
$author_id = $booking->post_author;
$current_user = wp_get_current_user();

if (intval($author_id) !== $current_user->ID) {
    echo '<p>' . __('You do not have permission to view this booking.', 'togo-visa') . '</p>';
    return;
}

// Get booking meta
$visa_id = get_post_meta($booking_id, '_visa_id', true);
$applicant_name = get_post_meta($booking_id, '_applicant_name', true);
$applicant_phone = get_post_meta($booking_id, '_applicant_phone', true);
$nationality = get_post_meta($booking_id, '_nationality', true);
$visa_type = get_post_meta($booking_id, '_visa_type', true);
$processing_option = get_post_meta($booking_id, '_processing_option', true);
$additional_info = get_post_meta($booking_id, '_additional_info', true);
$booking_status = get_post_meta($booking_id, '_booking_status', true);
$submitted_at = get_post_meta($booking_id, '_submitted_at', true);
$booking_price = get_post_meta($booking_id, '_booking_price', true);

if (!$booking_status) {
    $booking_status = 'pending';
}
?>

<div class="booking-details">
    <div class="booking-details__summary">
        <!-- Order Status -->
        <div class="booking-details__summary-item">
            <h6><?php echo esc_html__('Booking Status', 'togo-visa'); ?></h6>
            <div class="booking-details__summary-content">
                <span class="<?php echo esc_attr($booking_status); ?>"><?php echo esc_html(ucfirst($booking_status)); ?></span>
            </div>
        </div>

        <!-- Booking Summary -->
        <div class="booking-details__summary-item">
            <h6><?php echo esc_html__('Booking Summary', 'togo-visa'); ?></h6>
            <div class="booking-details__summary-content">
                <ul>
                    <li>
                        <p class="label"><?php echo esc_html__('Booking ID', 'togo-visa'); ?>:</p>
                        <p class="content">#<?php echo esc_html($booking_id); ?></p>
                    </li>
                    <li>
                        <p class="label"><?php echo esc_html__('Submitted Date', 'togo-visa'); ?>:</p>
                        <p class="content"><?php echo $submitted_at ? date('M d, Y', strtotime($submitted_at)) : '-'; ?></p>
                    </li>
                    <?php if ($visa_id): ?>
                    <li class="tour-name">
                        <p class="label"><?php echo esc_html__('Visa', 'togo-visa'); ?>:</p>
                        <p class="content">
                            <a href="<?php echo get_the_permalink($visa_id); ?>"><?php echo get_the_title($visa_id); ?></a>
                        </p>
                    </li>
                    <?php endif; ?>
                    <li>
                        <p class="label"><?php echo esc_html__('Visa Type', 'togo-visa'); ?>:</p>
                        <p class="content"><?php echo esc_html($visa_type); ?></p>
                    </li>
                    <li>
                        <p class="label"><?php echo esc_html__('Processing', 'togo-visa'); ?>:</p>
                        <p class="content"><?php echo esc_html(ucfirst($processing_option)); ?></p>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Applicant Details -->
        <div class="booking-details__summary-item">
            <h6><?php echo esc_html__('Applicant Details', 'togo-visa'); ?></h6>
            <div class="booking-details__summary-content">
                <ul>
                    <li>
                        <p class="label"><?php echo esc_html__('Full Name', 'togo-visa'); ?>:</p>
                        <p class="content"><?php echo esc_html($applicant_name); ?></p>
                    </li>
                    <li>
                        <p class="label"><?php echo esc_html__('Email', 'togo-visa'); ?>:</p>
                        <p class="content"><?php echo esc_html($applicant_email); ?></p>
                    </li>
                    <li>
                        <p class="label"><?php echo esc_html__('Phone', 'togo-visa'); ?>:</p>
                        <p class="content"><?php echo esc_html($applicant_phone); ?></p>
                    </li>
                    <li>
                        <p class="label"><?php echo esc_html__('Nationality', 'togo-visa'); ?>:</p>
                        <p class="content"><?php echo esc_html($nationality); ?></p>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Additional Information -->
        <?php if ($additional_info): ?>
        <div class="booking-details__summary-item">
            <h6><?php echo esc_html__('Additional Information', 'togo-visa'); ?></h6>
            <div class="booking-details__summary-content">
                <p><?php echo nl2br(esc_html($additional_info)); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="booking-detail-actions">
            <a href="<?php echo esc_url($current_url); ?>" class="togo-button full-filled">
                <?php echo esc_html__('Back to bookings', 'togo-visa'); ?>
            </a>
        </div>
    </div>

    <!-- Price Breakdown -->
    <?php if ($booking_price): ?>
    <div class="booking-details__price">
        <h6><?php echo esc_html__('Price Breakdown', 'togo-visa'); ?></h6>
        
        <?php if ($visa_id): ?>
        <div class="booking-details__price-item">
            <div class="product-name">
                <h6><?php echo esc_html(get_the_title($visa_id)); ?></h6>
            </div>
            <div class="product-price">
                <div class="item">
                    <span class="value"><?php echo esc_html(ucfirst($processing_option)); ?> Processing</span>
                    <span class="price"><?php echo wc_price($booking_price); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="booking-details__price-subtotal">
            <p class="label"><?php echo esc_html__('Total', 'togo-visa'); ?></p>
            <p class="content"><?php echo wc_price($booking_price); ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>

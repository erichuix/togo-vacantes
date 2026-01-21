<?php

namespace Togo_Visa\Meta_Box;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Visa Review Meta Box Class
 *
 * @since 1.0.0
 */
class Visa_Review_Meta_Box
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
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_togo_visa_review', array($this, 'save_review_meta'), 10, 2);
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * Enqueue Scripts
     * 
     * @since 1.0.0
     * @param string $hook
     */
    public function enqueue_scripts($hook) {
        global $post;
        if ( $hook == 'post-new.php' || $hook == 'post.php' ) {
            if ( 'togo_visa_review' === $post->post_type ) {
                wp_enqueue_media();
            }
        }
    }

    /**
     * Add Meta Boxes
     *
     * @since 1.0.0
     * @return void
     */
    public function add_meta_boxes()
    {
        add_meta_box(
            'visa_review_details',
            __('Review Details', 'togo-visa'),
            array($this, 'render_review_details_meta_box'),
            'togo_visa_review',
            'normal',
            'high'
        );
    }

    /**
     * Render Review Details Meta Box
     *
     * @since 1.0.0
     * @param object $post
     * @return void
     */
    public function render_review_details_meta_box($post)
    {
        wp_nonce_field('visa_review_meta_nonce', 'visa_review_meta_nonce_field');

        $review_visa_id = get_post_meta($post->ID, 'review_visa_id', true);
        $review_images = get_post_meta($post->ID, 'trip_reviews_images', true);
        
        // Default criteria matching frontend
        $criteria = [
            '0' => __('Service Quality', 'togo-visa'),
            '1' => __('Processing Speed', 'togo-visa'),
            '2' => __('Communication', 'togo-visa'),
            '3' => __('Overall Experience', 'togo-visa'),
        ];

        // Get all Visas for dropdown
        $visas = get_posts(array(
            'post_type' => 'togo_visa',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));

        ?>
        <style>
            .review-meta-box-wrapper { padding: 10px 0; }
            .review-meta-field { margin-bottom: 20px; }
            .review-meta-field label { display: block; font-weight: 600; margin-bottom: 8px; color: #1d2327; }
            .review-meta-field input[type="text"],
            .review-meta-field input[type="number"],
            .review-meta-field select { width: 100%; max-width: 400px; border: 1px solid #8c8f94; border-radius: 4px; padding: 0 8px; height: 36px; line-height: 36px; }
            .review-criteria-row { display: flex; align-items: center; margin-bottom: 10px; }
            .review-criteria-row label { width: 200px; margin-bottom: 0; font-weight: normal; }
            .review-criteria-row input { width: 80px; }
            
            /* Image Upload Styles */
            .review-images-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
            .review-image-item { position: relative; width: 100px; height: 100px; border: 1px solid #ddd; background: #f0f0f1; }
            .review-image-item img { width: 100%; height: 100%; object-fit: cover; }
            .review-image-item .remove-image { 
                position: absolute; top: -5px; right: -5px; 
                background: #d63638; color: #fff; border-radius: 50%; width: 20px; height: 20px; 
                text-align: center; line-height: 18px; cursor: pointer; border: 1px solid #fff; font-size: 14px;
            }
            .review-image-item .remove-image:hover { background: #ba2e30; }
        </style>

        <div class="review-meta-box-wrapper">
            
            <!-- Associated Visa -->
            <div class="review-meta-field">
                <label for="review_visa_id"><?php _e('Associated Visa', 'togo-visa'); ?></label>
                <select id="review_visa_id" name="review_visa_id">
                    <option value=""><?php _e('Select Visa', 'togo-visa'); ?></option>
                    <?php if ($visas) : ?>
                        <?php foreach ($visas as $visa) : ?>
                            <option value="<?php echo esc_attr($visa->ID); ?>" <?php selected($review_visa_id, $visa->ID); ?>>
                                <?php echo esc_html($visa->post_title); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Ratings -->
            <div class="review-meta-field">
                <label><?php _e('Ratings (1-5)', 'togo-visa'); ?></label>
                <div class="review-criteria-wrapper">
                    <?php foreach ($criteria as $key => $label) : 
                        $val = get_post_meta($post->ID, 'trip_reviews_' . $key, true);
                    ?>
                        <div class="review-criteria-row">
                            <label for="trip_reviews_<?php echo $key; ?>"><?php echo esc_html($label); ?></label>
                            <input type="number" id="trip_reviews_<?php echo $key; ?>" name="trip_reviews_<?php echo $key; ?>" 
                                   value="<?php echo esc_attr($val); ?>" min="1" max="5" step="1">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Images -->
            <div class="review-meta-field">
                <label><?php _e('Review Images', 'togo-visa'); ?></label>
                <input type="hidden" id="trip_reviews_images" name="trip_reviews_images" value="<?php echo esc_attr($review_images); ?>">
                
                <div class="review-images-container" id="review_images_preview">
                    <?php 
                    if (!empty($review_images)) {
                        $ids = explode('|', $review_images);
                        foreach ($ids as $id) {
                            $url = wp_get_attachment_image_url($id, 'thumbnail');
                            if ($url) {
                                echo '<div class="review-image-item" data-id="' . esc_attr($id) . '">';
                                echo '<img src="' . esc_url($url) . '">';
                                echo '<span class="remove-image">&times;</span>';
                                echo '</div>';
                            }
                        }
                    }
                    ?>
                </div>
                
                <div style="margin-top: 10px;">
                    <button type="button" class="button button-secondary" id="add_review_images"><?php _e('Add Images', 'togo-visa'); ?></button>
                </div>

                <script>
                jQuery(document).ready(function($){
                    var frame;
                    var $container = $('#review_images_preview');
                    var $input = $('#trip_reviews_images');

                    function updateInput() {
                        var ids = [];
                        $container.find('.review-image-item').each(function(){
                            ids.push($(this).data('id'));
                        });
                        $input.val(ids.join('|'));
                    }

                    $('#add_review_images').on('click', function(e){
                        e.preventDefault();

                        if (frame) {
                            frame.open();
                            return;
                        }

                        frame = wp.media({
                            title: '<?php _e('Select Review Images', 'togo-visa'); ?>',
                            button: {
                                text: '<?php _e('Add Images', 'togo-visa'); ?>'
                            },
                            multiple: true
                        });

                        frame.on('select', function(){
                            var selection = frame.state().get('selection');
                            selection.map(function(attachment){
                                attachment = attachment.toJSON();
                                // Check if already added
                                if($container.find('[data-id="'+attachment.id+'"]').length === 0) {
                                    var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                                    var html = '<div class="review-image-item" data-id="' + attachment.id + '">';
                                    html += '<img src="' + url + '">';
                                    html += '<span class="remove-image">&times;</span>';
                                    html += '</div>';
                                    $container.append(html);
                                }
                            });
                            updateInput();
                        });

                        frame.open();
                    });

                    $container.on('click', '.remove-image', function(){
                        $(this).parent().remove();
                        updateInput();
                    });
                });
                </script>
            </div>

        </div>
        <?php
    }

    /**
     * Save Review Meta
     *
     * @since 1.0.0
     * @param int $post_id
     * @param object $post
     * @return void
     */
    public function save_review_meta($post_id, $post)
    {
        // Verify nonce
        if (!isset($_POST['visa_review_meta_nonce_field']) || 
            !wp_verify_nonce($_POST['visa_review_meta_nonce_field'], 'visa_review_meta_nonce')) {
            return;
        }

        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save Visa ID
        if (isset($_POST['review_visa_id'])) {
            update_post_meta($post_id, 'review_visa_id', sanitize_text_field($_POST['review_visa_id']));
        }

        // Save Images
        if (isset($_POST['trip_reviews_images'])) {
            update_post_meta($post_id, 'trip_reviews_images', sanitize_text_field($_POST['trip_reviews_images']));
        }

        // Save Ratings
        $criteria_keys = ['0', '1', '2', '3']; // Hardcoded keys based on defaults
        foreach ($criteria_keys as $key) {
            if (isset($_POST['trip_reviews_' . $key])) {
                update_post_meta($post_id, 'trip_reviews_' . $key, intval($_POST['trip_reviews_' . $key]));
            }
        }
    }
}

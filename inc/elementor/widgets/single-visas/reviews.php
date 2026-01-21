<?php

namespace Togo_Visa\Elementor\Single_Visas;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined('ABSPATH') || exit;


class Widget_Reviews extends \Togo_Visa\Elementor\Base
{

    /**
     * Get the widget name.
     *
     * @return string The widget name.
     */
    public function get_name()
    {
        return 'togo-visa-reviews';
    }

    /**
     * Get the widget title.
     *
     * @return string The widget title.
     */
    public function get_title()
    {
        return __('Visa - Reviews', 'togo-visa');
    }

    /**
     * Get the icon for the widget.
     *
     * @return string The icon for the widget.
     */
    public function get_icon_part()
    {
        return 'eicon-rating';
    }

    public function get_categories()
    {
        return ['single-visas'];
    }

    /**
     * Register the controls for the widget.
     *
     * @return void
     */
    protected function _register_controls()
    {
        $this->add_content_heading_section();
        $this->add_content_reviews_section();
        $this->add_content_heading_style_section();
    }

    protected function add_content_heading_section()
    {
        $this->start_controls_section(
            'content_heading',
            [
                'label' => __('Heading', 'togo-visa'),
            ]
        );

        $this->add_control(
            'heading',
            [
                'label' => __('Heading', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Customer reviews',
                'label_block' => true,
            ],
        );

        $this->end_controls_section();
    }

    protected function add_content_reviews_section()
    {
        $this->start_controls_section(
            'content_reviews',
            [
                'label' => __('Reviews', 'togo-visa'),
            ]
        );

        $this->add_control(
            'overall_title',
            [
                'label' => __('Overall Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Overall rating', 'togo-visa'),
                'label_block' => true,
            ],
        );

        $this->add_control(
            'summary_title',
            [
                'label' => __('Summary Title', 'togo-visa'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Review summary', 'togo-visa'),
                'label_block' => true,
            ],
        );

        $this->end_controls_section();
    }

    protected function add_content_heading_style_section()
    {
        $this->start_controls_section(
            'content_heading_style',
            [
                'label' => __('Heading', 'togo-visa'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => __('Color', 'togo-visa'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .togo-st-heading' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_typography',
                'label' => __('Typography', 'togo-visa'),
                'selector' => '{{WRAPPER}} .togo-st-heading',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render the widget output.
     *
     * @return void
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $id = get_the_ID();
        
        // Query for visa reviews
        $args = array(
            'post_type' => 'togo_visa_review',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => 'review_visa_id',
                    'value' => $id,
                    'compare' => '=',
                )
            )
        );
        $visa_reviews = get_posts($args);

        // Define review criteria
        $criteria = [
            '0' => __('Service Quality', 'togo-visa'),
            '1' => __('Processing Speed', 'togo-visa'),
            '2' => __('Communication', 'togo-visa'),
            '3' => __('Overall Experience', 'togo-visa'),
        ];
        $single_visa_max_star = 5;

        if (!is_singular('togo_visa') || empty($visa_reviews)) {
            return;
        }

        $heading = $settings['heading'];
        $overall_title = $settings['overall_title'];
        $summary_title = $settings['summary_title'];

        if (!empty($heading)) {
            echo '<div class="togo-st-heading-wrap">';
            echo '<h2 class="togo-st-heading">';
            echo esc_html__($heading, 'togo-visa');
            echo '</h2>';
            echo '</div>';
        }
?>

        <div class="togo-st-reviews togo-visa-reviews" id="togo-visa-reviews">
            <?php
            $overall = [];
            $count_visa_reviews = count($visa_reviews);
            ?>
            <div class="reviews">
                <?php
                foreach ($visa_reviews as $review) {
                    $star_int = 0;
                    $review_id = $review->ID;
                    $author_id = $review->post_author;
                    $review_date = $review->post_date;
                    $review_gallery = get_post_meta($review_id, 'trip_reviews_images', true);
                    
                    for ($i = 0; $i < count($criteria); $i++) {
                        $visa_review = get_post_meta($review_id, 'trip_reviews_' . $i, true);
                        if ($visa_review) {
                            $star_int += intval($visa_review);
                            $overall[$i][] = $visa_review;
                        }
                    }
                    
                    $star = $star_int / count($criteria);
                    if ($star) {
                        $percent = $star / $single_visa_max_star * 100;
                    } else {
                        $percent = 0;
                    }
                    
                    echo '<div class="item">';
                    echo '<div class="info">';
                    if (!empty($author_id)) {
                        $avatar_id = get_user_meta($author_id, 'avatar', true);
                        echo '<div class="avatar">';
                        if ($avatar_id) {
                            echo wp_get_attachment_image($avatar_id, array(48, 48), false, array('class' => 'avatar'));
                        } else {
                            echo get_avatar($author_id, 48);
                        }
                        echo '</div>';
                    }
                    echo '<div class="content">';
                    echo '<div class="name">' . get_the_author_meta('display_name', $author_id) . '</div>';
                    echo '<div class="date">' . sprintf(__('On %s', 'togo-visa'), date('F j, Y', strtotime($review_date))) . '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="rating">';
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo '<span class="current-stars" style="width: ' . $percent . '%">';
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo \Togo\Icon::get_svg('star');
                    echo '</span>';
                    echo '</div>';
                    echo '<div class="content">';
                    echo '<p>' . $review->post_content . '</p>';
                    echo '</div>';
                    
                    if ($review_gallery) {
                        $review_gallery = explode('|', $review_gallery);
                        echo '<div class="gallery">';
                        foreach ($review_gallery as $image_id) {
                            $image_url = wp_get_attachment_url($image_id);
                            if ($image_url) {
                                echo '<a href="' . esc_url($image_url) . '" class="item" data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="review-gallery-' . $review_id . '">';
                                echo '<img src="' . esc_url($image_url) . '" width="100" />';
                                echo '</a>';
                            }
                        }
                        echo '</div>';
                    }
                    echo '</div>';
                }
                ?>
            </div>
            <div class="banner">
                <?php
                $overall_rating = 0;
                for ($i = 0; $i < count($criteria); $i++) {
                    $average = 0;
                    if (array_key_exists($i, $overall)) {
                        $total = array_sum(array_map('intval', $overall[$i]));
                        if ($total) {
                            $average = $total / count($overall[$i]);
                            $overall_rating += $average;
                        }
                    }
                }
                ?>
                <div class="overall">
                    <?php
                    if (!empty($overall_title)) {
                        echo '<h6>' . $overall_title . '</h6>';
                    }
                    ?>
                    <div class="stars">
                        <?php echo \Togo\Icon::get_svg('star'); ?>
                        <span class="current-stars"><?php echo number_format($overall_rating / count($criteria), 1); ?></span>
                        <span class="max-stars"><?php echo '/' . $single_visa_max_star; ?></span>
                    </div>
                    <span class="count"><?php printf(_n('(%s review)', '(%s reviews)', $count_visa_reviews, 'togo-visa'), $count_visa_reviews); ?></span>
                </div>
                <div class="summary">
                    <?php
                    if (!empty($summary_title)) {
                        echo '<h6>' . $summary_title . '</h6>';
                    }
                    ?>
                    <div class="list-reviews">
                        <?php
                        for ($i = 0; $i < count($criteria); $i++) {
                            $average = 0;
                            $percent = 0;
                            if (array_key_exists($i, $overall)) {
                                $total = array_sum(array_map('intval', $overall[$i]));
                                if ($total) {
                                    $average = $total / count($overall[$i]);
                                    $percent = $average / $single_visa_max_star * 100;
                                }
                            }
                            echo '<div class="item">';
                            echo '<div class="label">';
                            echo '<span>' . $criteria[$i] . '</span>';
                            echo '<span>' . number_format($average, 1) . '/' . $single_visa_max_star . '</span>';
                            echo '</div>';
                            echo '<div class="progress"><span style="width: ' . $percent . '%"></span></div>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}

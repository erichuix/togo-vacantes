<?php
/**
 * Template part for visa archive filters
 *
 * @package Togo_Visa
 */

// Get taxonomies for filters
$destinations = get_terms(array('taxonomy' => 'togo_visa_destination', 'hide_empty' => false));
$nationalities = get_terms(array('taxonomy' => 'togo_visa_nationality', 'hide_empty' => false));
$visa_types = get_terms(array('taxonomy' => 'togo_visa_type', 'hide_empty' => false));
$categories = get_terms(array('taxonomy' => 'togo_visa_category', 'hide_empty' => false));
$services = get_terms(array('taxonomy' => 'togo_visa_service', 'hide_empty' => false));
?>

<div class="visa-filters">
    
    <!-- Mobile Filter Header -->
    <div class="visa-filters-mobile-header">
        <h3><?php esc_html_e('Filters', 'togo-visa'); ?></h3>
        <button class="visa-filters-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>
    
    <!-- Price Range Filter -->
    <div class="filter-group filter-price open">
        <h4 class="filter-title">
            <?php esc_html_e('Price range', 'togo-visa'); ?>
            <span class="togo-svg-icon">
                <svg aria-hidden="true" role="img" focusable="false" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
        </h4>
        <div class="filter-content">
            <div class="range-slider">
                <span class="full-range"></span>
                <span class="incl-range"></span>
                <input name="min_price" value="0" min="0" max="666" step="1" type="range">
                <input name="max_price" value="666" min="0" max="666" step="1" type="range">
            </div>
            <div class="range-preview">
                <div class="min-price">
                    <span><?php esc_html_e('Min. price', 'togo-visa'); ?></span>
                    <div class="show-min-price">$0</div>
                </div>
                <div class="max-price">
                    <span><?php esc_html_e('Max. price', 'togo-visa'); ?></span>
                    <div class="show-max-price">$666</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Visa Types Filter -->
    <?php if (!empty($visa_types) && !is_wp_error($visa_types)) : ?>
        <div class="filter-group open">
            <h4 class="filter-title">
                <?php esc_html_e('Types', 'togo-visa'); ?>
                <span class="togo-svg-icon">
                    <svg aria-hidden="true" role="img" focusable="false" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </h4>
            <div class="filter-content">
                <?php foreach ($visa_types as $type) : ?>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="visa_type[]" value="<?php echo esc_attr($type->slug); ?>">
                        <span><?php echo esc_html($type->name); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Destinations Filter -->
    <?php if (!empty($destinations) && !is_wp_error($destinations)) : ?>
        <div class="filter-group open">
            <h4 class="filter-title">
                <?php esc_html_e('Destinations', 'togo-visa'); ?>
                <span class="togo-svg-icon">
                    <svg aria-hidden="true" role="img" focusable="false" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </h4>
            <div class="filter-content">
                <?php 
                $destination_count = 0;
                foreach ($destinations as $destination) : 
                    $destination_count++;
                    $hidden_class = $destination_count > 5 ? 'filter-hidden' : '';
                ?>
                    <label class="filter-checkbox <?php echo $hidden_class; ?>">
                        <input type="checkbox" name="destination[]" value="<?php echo esc_attr($destination->slug); ?>">
                        <span><?php echo esc_html($destination->name); ?></span>
                    </label>
                <?php endforeach; ?>
                <?php if (count($destinations) > 5) : ?>
                    <a href="#" class="filter-show-more" data-group="destinations">
                        <?php esc_html_e('Show more', 'togo-visa'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Nationalities Filter -->
    <?php if (!empty($nationalities) && !is_wp_error($nationalities)) : ?>
        <div class="filter-group open">
            <h4 class="filter-title">
                <?php esc_html_e('Nationality', 'togo-visa'); ?>
                <span class="togo-svg-icon">
                    <svg aria-hidden="true" role="img" focusable="false" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </h4>
            <div class="filter-content">
                <?php 
                $nationality_count = 0;
                foreach ($nationalities as $nationality) : 
                    $nationality_count++;
                    $hidden_class = $nationality_count > 5 ? 'filter-hidden' : '';
                ?>
                    <label class="filter-checkbox <?php echo $hidden_class; ?>">
                        <input type="checkbox" name="nationality[]" value="<?php echo esc_attr($nationality->slug); ?>">
                        <span><?php echo esc_html($nationality->name); ?></span>
                    </label>
                <?php endforeach; ?>
                <?php if (count($nationalities) > 5) : ?>
                    <a href="#" class="filter-show-more" data-group="nationalities">
                        <?php esc_html_e('Show more', 'togo-visa'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Categories Filter -->
    <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
        <div class="filter-group open">
            <h4 class="filter-title">
                <?php esc_html_e('Categories', 'togo-visa'); ?>
                <span class="togo-svg-icon">
                    <svg aria-hidden="true" role="img" focusable="false" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </h4>
            <div class="filter-content">
                <?php 
                $category_count = 0;
                foreach ($categories as $category) : 
                    $category_count++;
                    $hidden_class = $category_count > 5 ? 'filter-hidden' : '';
                ?>
                    <label class="filter-checkbox <?php echo $hidden_class; ?>">
                        <input type="checkbox" name="category[]" value="<?php echo esc_attr($category->slug); ?>">
                        <span><?php echo esc_html($category->name); ?></span>
                    </label>
                <?php endforeach; ?>
                <?php if (count($categories) > 5) : ?>
                    <a href="#" class="filter-show-more" data-group="categories">
                        <?php esc_html_e('Show more', 'togo-visa'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Services Filter -->
    <?php if (!empty($services) && !is_wp_error($services)) : ?>
        <div class="filter-group open">
            <h4 class="filter-title">
                <?php esc_html_e('Services', 'togo-visa'); ?>
                <span class="togo-svg-icon">
                    <svg aria-hidden="true" role="img" focusable="false" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </h4>
            <div class="filter-content">
                <?php 
                $service_count = 0;
                foreach ($services as $service) : 
                    $service_count++;
                    $hidden_class = $service_count > 5 ? 'filter-hidden' : '';
                ?>
                    <label class="filter-checkbox <?php echo $hidden_class; ?>">
                        <input type="checkbox" name="service[]" value="<?php echo esc_attr($service->slug); ?>">
                        <span><?php echo esc_html($service->name); ?></span>
                    </label>
                <?php endforeach; ?>
                <?php if (count($services) > 5) : ?>
                    <a href="#" class="filter-show-more" data-group="services">
                        <?php esc_html_e('Show more', 'togo-visa'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
jQuery(document).ready(function($) {
    // Toggle filter groups
    $('.filter-title').on('click', function() {
        $(this).closest('.filter-group').toggleClass('open');
    });

    // Show more functionality
    $('.filter-show-more').on('click', function(e) {
        e.preventDefault();
        var $this = $(this);
        var $group = $this.closest('.filter-content');
        
        $group.find('.filter-hidden').toggleClass('filter-visible');
        
        if ($group.find('.filter-hidden').length === 0) {
            $this.html('<?php esc_html_e('Show less', 'togo-visa'); ?> <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"></polyline></svg>');
        } else {
            $this.html('<?php esc_html_e('Show more', 'togo-visa'); ?> <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>');
        }
    });

    // Dual Range Slider functionality
    var $filterPrice = $('.filter-price');
    if ($filterPrice.length) {
        var $rangeSlider = $filterPrice.find('.range-slider');
        var $minRange = $rangeSlider.find('input[name="min_price"]');
        var $maxRange = $rangeSlider.find('input[name="max_price"]');
        var $inclRange = $rangeSlider.find('.incl-range');
        var $minPriceDisplay = $filterPrice.find('.show-min-price');
        var $maxPriceDisplay = $filterPrice.find('.show-max-price');
        
        var minPrice = parseInt($minRange.attr('min'));
        var maxPrice = parseInt($maxRange.attr('max'));
        
        function updateRangeSlider() {
            var minVal = parseInt($minRange.val());
            var maxVal = parseInt($maxRange.val());
            
            // Prevent overlap
            if (maxVal - minVal < 0) {
                if ($(this).attr('name') === 'min_price') {
                    minVal = maxVal;
                    $minRange.val(minVal);
                } else {
                    maxVal = minVal;
                    $maxRange.val(maxVal);
                }
            }
            
            // Update visual bar
            var percentMin = ((minVal - minPrice) / (maxPrice - minPrice)) * 100;
            var percentMax = ((maxVal - minPrice) / (maxPrice - minPrice)) * 100;
            
            $inclRange.css({
                'left': percentMin + '%',
                'width': (percentMax - percentMin) + '%'
            });
            
            // Update price displays
            $minPriceDisplay.text('$' + minVal);
            $maxPriceDisplay.text('$' + maxVal);
        }
        
        $minRange.on('input', updateRangeSlider);
        $maxRange.on('input', updateRangeSlider);
        
        // Initialize
        updateRangeSlider();
    }
});
</script>

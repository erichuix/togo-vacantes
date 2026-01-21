<?php
/**
 * The template for displaying visa archive pages.
 *
 * @package Togo_Visa
 */

get_header();
?>

<?php do_action('togo_visa_archive_before_content'); ?>

<div class="visa-archive-wrapper">
    <div class="container-fluid">
        <div class="visa-archive-layout">
            
            <!-- Sidebar Filters -->
            <aside class="visa-archive-sidebar">
                <?php include(TOGO_VISA_PATH . 'templates/template-parts/visa-filters.php'); ?>
            </aside>

            <!-- Main Content -->
            <main class="visa-archive-main">
                
                <!-- Archive Header -->
                <div class="visa-archive-header">
                    <button id="visa-mobile-filter-toggle" class="visa-mobile-filter-toggle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sliders-horizontal"><line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/></svg>
                        <?php esc_html_e('Filter', 'togo-visa'); ?>
                    </button>
                    
                    <div class="visa-archive-count">
                        <?php
                        global $wp_query;
                        $total = $wp_query->found_posts;
                        printf(
                            esc_html(_n('%s visa found', '%s visas found', $total, 'togo-visa')),
                            '<strong>' . $total . '</strong>'
                        );
                        ?>
                    </div>
                   
                    <div class="visa-archive-sort">
                        <?php
                        // Check if any filters are active
                        $has_filters = !empty($_GET['destinations']) || 
                                       !empty($_GET['nationalities']) || 
                                       !empty($_GET['visa_types']) || 
                                       !empty($_GET['categories']) || 
                                       !empty($_GET['services']) || 
                                       (isset($_GET['min_price']) && intval($_GET['min_price']) > 0) || 
                                       (isset($_GET['max_price']) && intval($_GET['max_price']) < 666);
                        ?>
                        <button class="visa-clear-filters" <?php echo $has_filters ? '' : 'style="display:none;"'; ?>>
                            <?php esc_html_e('Clear filter', 'togo-visa'); ?>
                        </button>
                        
                        <select name="visa_sort" id="visa-sort">
                            <option value="default"><?php esc_html_e('Sort by', 'togo-visa'); ?></option>
                            <option value="price_low"><?php esc_html_e('Price: Low to High', 'togo-visa'); ?></option>
                            <option value="price_high"><?php esc_html_e('Price: High to Low', 'togo-visa'); ?></option>
                            <option value="newest"><?php esc_html_e('Newest', 'togo-visa'); ?></option>
                        </select>
                    </div>
                </div>
                
                <div class="visa-sidebar-overlay"></div>

                <!-- Visa Grid -->
                <div class="visa-grid">
                    <?php
                    if (have_posts()) :
                        while (have_posts()) :
                            the_post();
                            \Togo_Visa\Helper::get_template_part('template-parts/visa-card', array('visa_id' => get_the_ID()));
                        endwhile;
                    else :
                        ?>
                        <div class="no-visas-found">
                            <p><?php esc_html_e('No visas found matching your criteria.', 'togo-visa'); ?></p>
                        </div>
                        <?php
                    endif;
                    ?>
                </div>

                <!-- Pagination -->
                <div class="navigation">
                    <?php
                    global $wp_query;
                    if ($wp_query->found_posts > 0 && $wp_query->max_num_pages > 1) :
                        the_posts_pagination(array(
                            'mid_size' => 2,
                            'prev_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>',
                            'next_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>',
                        ));
                    endif;
                    ?>
                </div>

            </main>

        </div>
    </div>
</div>

<?php do_action('togo_visa_archive_after_content'); ?>

<?php
get_footer();

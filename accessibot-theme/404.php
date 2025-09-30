<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-20">
        <div class="max-w-2xl mx-auto text-center">
            <div class="mb-8">
                <h1 class="text-6xl md:text-8xl font-bold text-indigo-600 mb-4">404</h1>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4"><?php _e('Page Not Found', 'accessibot'); ?></h2>
                <p class="text-lg text-gray-600 mb-8">
                    <?php _e('Sorry, the page you are looking for could not be found. It might have been moved, deleted, or you entered the wrong URL.', 'accessibot'); ?>
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="<?php echo home_url(); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-md text-center font-medium transition-all">
                    <?php _e('Go Home', 'accessibot'); ?>
                </a>
                <a href="javascript:history.back()" class="border border-indigo-600 text-indigo-600 hover:bg-indigo-50 px-6 py-3 rounded-md text-center font-medium transition-all">
                    <?php _e('Go Back', 'accessibot'); ?>
                </a>
            </div>
            
            <!-- Search form -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4"><?php _e('Search for something else?', 'accessibot'); ?></h3>
                <?php get_search_form(); ?>
            </div>
            
            <!-- Popular pages or recent posts -->
            <div class="mt-12">
                <h3 class="text-lg font-semibold text-gray-900 mb-6"><?php _e('Popular Pages', 'accessibot'); ?></h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php
                    $popular_pages = get_pages(array(
                        'sort_column' => 'post_date',
                        'sort_order' => 'desc',
                        'number' => 4,
                        'exclude' => get_option('page_on_front')
                    ));
                    
                    if ($popular_pages) :
                        foreach ($popular_pages as $page) : ?>
                            <a href="<?php echo get_permalink($page->ID); ?>" class="block bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-all border border-gray-200">
                                <h4 class="font-medium text-gray-900 mb-2"><?php echo esc_html($page->post_title); ?></h4>
                                <p class="text-sm text-gray-600"><?php echo wp_trim_words($page->post_content, 15); ?></p>
                            </a>
                        <?php endforeach;
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>

<?php
/**
 * The main template file
 */

get_header(); ?>

<main id="main" class="site-main">
    <?php if (is_front_page()) : ?>
        <!-- Accessibility toolbar -->
        <?php get_template_part('template-parts/accessibility-toolbar'); ?>
        
        <!-- Navigation -->
        <?php get_template_part('template-parts/navigation'); ?>
        
        <!-- Hero Section -->
        <?php get_template_part('template-parts/hero-section'); ?>
        
        <!-- Trusted By Section -->
        <?php get_template_part('template-parts/trusted-by'); ?>
        
        <!-- Features Section -->
        <?php get_template_part('template-parts/features-section'); ?>
        
        <!-- How It Works Section -->
        <?php get_template_part('template-parts/how-it-works'); ?>
        
        <!-- Pricing Section -->
        <?php get_template_part('template-parts/pricing-section'); ?>
        
        <!-- Testimonials Section -->
        <?php get_template_part('template-parts/testimonials-section'); ?>
        
        <!-- FAQ Section -->
        <?php get_template_part('template-parts/faq-section'); ?>
        
        <!-- CTA Section -->
        <?php get_template_part('template-parts/cta-section'); ?>
        
    <?php else : ?>
        <!-- Default WordPress content for other pages -->
        <div class="container mx-auto px-4 py-20">
            <?php if (have_posts()) : ?>
                <div class="max-w-4xl mx-auto">
                    <?php while (have_posts()) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-xl shadow-md p-8 mb-8'); ?>>
                            <header class="entry-header mb-6">
                                <?php the_title('<h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">', '</h1>'); ?>
                                <div class="entry-meta text-gray-600">
                                    <time datetime="<?php echo get_the_date('c'); ?>">
                                        <?php echo get_the_date(); ?>
                                    </time>
                                </div>
                            </header>
                            
                            <div class="entry-content">
                                <?php
                                the_content();
                                
                                wp_link_pages(array(
                                    'before' => '<div class="page-links">' . __('Pages:', 'accessibot'),
                                    'after'  => '</div>',
                                ));
                                ?>
                            </div>
                            
                            <?php if (get_edit_post_link()) : ?>
                                <footer class="entry-footer mt-6">
                                    <?php
                                    edit_post_link(
                                        sprintf(
                                            wp_kses(
                                                __('Edit <span class="screen-reader-text">%s</span>', 'accessibot'),
                                                array(
                                                    'span' => array(
                                                        'class' => array(),
                                                    ),
                                                )
                                            ),
                                            get_the_title()
                                        ),
                                        '<span class="edit-link">',
                                        '</span>'
                                    );
                                    ?>
                                </footer>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; ?>
                    
                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        <?php
                        the_posts_pagination(array(
                            'mid_size'  => 2,
                            'prev_text' => __('Previous', 'accessibot'),
                            'next_text' => __('Next', 'accessibot'),
                        ));
                        ?>
                    </div>
                </div>
            <?php else : ?>
                <div class="text-center py-20">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4"><?php _e('Nothing Found', 'accessibot'); ?></h1>
                    <p class="text-gray-600 mb-8"><?php _e('It seems we can\'t find what you\'re looking for.', 'accessibot'); ?></p>
                    <a href="<?php echo home_url(); ?>" class="btn-primary">
                        <?php _e('Go Home', 'accessibot'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>

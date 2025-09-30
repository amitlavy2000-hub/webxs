<?php
/**
 * The template for displaying all pages
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-20">
        <div class="max-w-4xl mx-auto">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-xl shadow-md p-8 mb-8'); ?>>
                    <header class="entry-header mb-6">
                        <?php the_title('<h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">', '</h1>'); ?>
                    </header>
                    
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="entry-thumbnail mb-6">
                            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto rounded-lg')); ?>
                        </div>
                    <?php endif; ?>
                    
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
                        <footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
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
                                '<span class="text-indigo-600 hover:text-indigo-800">',
                                '</span>'
                            );
                            ?>
                        </footer>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>

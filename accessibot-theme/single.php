<?php
/**
 * The template for displaying all single posts
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-20">
        <div class="max-w-4xl mx-auto">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-xl shadow-md p-8 mb-8'); ?>>
                    <header class="entry-header mb-6">
                        <?php the_title('<h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">', '</h1>'); ?>
                        <div class="entry-meta text-gray-600 mb-4">
                            <time datetime="<?php echo get_the_date('c'); ?>">
                                <?php echo get_the_date(); ?>
                            </time>
                            <span class="mx-2">•</span>
                            <span>By <?php the_author(); ?></span>
                        </div>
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
                    
                    <footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <?php
                            $tags = get_the_tags();
                            if ($tags) :
                                foreach ($tags as $tag) : ?>
                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                                        <?php echo esc_html($tag->name); ?>
                                    </span>
                                <?php endforeach;
                            endif; ?>
                        </div>
                        
                        <?php if (get_edit_post_link()) : ?>
                            <div class="edit-link">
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
                            </div>
                        <?php endif; ?>
                    </footer>
                </article>
                
                <!-- Navigation to next/previous posts -->
                <nav class="post-navigation flex justify-between items-center py-8">
                    <div class="nav-previous">
                        <?php
                        $prev_post = get_previous_post();
                        if ($prev_post) : ?>
                            <a href="<?php echo get_permalink($prev_post->ID); ?>" class="flex items-center text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-arrow-left mr-2"></i>
                                <span><?php echo esc_html($prev_post->post_title); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="nav-next">
                        <?php
                        $next_post = get_next_post();
                        if ($next_post) : ?>
                            <a href="<?php echo get_permalink($next_post->ID); ?>" class="flex items-center text-indigo-600 hover:text-indigo-800">
                                <span><?php echo esc_html($next_post->post_title); ?></span>
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </nav>
                
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>

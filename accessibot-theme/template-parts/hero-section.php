<?php
/**
 * Hero Section Template Part
 */
?>

<!-- Hero Section -->
<section class="hero-gradient py-20">
    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mb-10 md:mb-0">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                <?php echo get_acf_option('hero_title', 'Make Your Website <span class="text-indigo-600">Accessible to Everyone</span>'); ?>
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                <?php echo get_acf_option('hero_subtitle', 'Our AI-powered Ada widget automatically makes your website compliant with WCAG 2.1, ADA, and Section 508 requirements in minutes.'); ?>
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <?php
                $hero_buttons = get_acf_option('hero_buttons');
                if ($hero_buttons) :
                    foreach ($hero_buttons as $button) : ?>
                        <a href="<?php echo esc_url($button['url']); ?>" class="<?php echo esc_attr($button['style']); ?>">
                            <?php echo esc_html($button['text']); ?>
                        </a>
                    <?php endforeach;
                else : ?>
                    <a href="#pricing" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-md text-center font-medium transition-all">
                        Get Started - Free Trial
                    </a>
                    <a href="#demo" class="border border-indigo-600 text-indigo-600 hover:bg-indigo-50 px-6 py-3 rounded-md text-center font-medium transition-all">
                        See Live Demo
                    </a>
                <?php endif; ?>
            </div>
            <div class="mt-8 flex items-center">
                <div class="flex -space-x-2">
                    <?php
                    $hero_avatars = get_acf_option('hero_avatars');
                    if ($hero_avatars) :
                        foreach ($hero_avatars as $avatar) : ?>
                            <img src="<?php echo esc_url($avatar['url']); ?>" class="w-10 h-10 rounded-full border-2 border-white" alt="<?php echo esc_attr($avatar['alt']); ?>">
                        <?php endforeach;
                    else : ?>
                        <img src="https://randomuser.me/api/portraits/women/12.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="User avatar">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="User avatar">
                        <img src="https://randomuser.me/api/portraits/women/45.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="User avatar">
                    <?php endif; ?>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600"><?php echo get_acf_option('hero_trust_text', 'Trusted by 5,000+ websites'); ?></p>
                    <div class="flex">
                        <?php
                        $rating = get_acf_option('hero_rating', 5);
                        for ($i = 1; $i <= 5; $i++) : ?>
                            <i class="fas fa-star text-yellow-400"></i>
                        <?php endfor; ?>
                        <span class="ml-2 text-sm font-medium"><?php echo get_acf_option('hero_rating_text', '4.9/5'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="md:w-1/2 flex justify-center">
            <div class="ada-widget-preview w-full max-w-md">
                <?php
                $hero_image = get_acf_option('hero_image');
                if ($hero_image) : ?>
                    <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt']); ?>" class="w-full h-auto rounded-lg">
                <?php else : ?>
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=2850&q=80"
                         alt="Dashboard showing AccessiBot widget in action"
                         class="w-full h-auto rounded-lg">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

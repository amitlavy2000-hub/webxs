<?php
/**
 * Navigation Template Part
 */
?>

<!-- Navigation -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="<?php echo home_url(); ?>" class="flex items-center space-x-2">
            <?php
            $logo = get_acf_option('site_logo');
            if ($logo) : ?>
                <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="w-10 h-10">
            <?php else : ?>
                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">AB</div>
            <?php endif; ?>
            <span class="text-xl font-bold text-indigo-600"><?php echo get_acf_option('site_name', 'AccessiBot'); ?></span>
        </a>
        
        <div class="hidden md:flex space-x-8">
            <?php
            $nav_links = get_acf_option('navigation_links');
            if ($nav_links) :
                foreach ($nav_links as $link) : ?>
                    <a href="<?php echo esc_url($link['url']); ?>" class="text-gray-600 hover:text-indigo-600 transition-all"><?php echo esc_html($link['text']); ?></a>
                <?php endforeach;
            else : ?>
                <a href="#features" class="text-gray-600 hover:text-indigo-600 transition-all">Features</a>
                <a href="#how-it-works" class="text-gray-600 hover:text-indigo-600 transition-all">How It Works</a>
                <a href="#pricing" class="text-gray-600 hover:text-indigo-600 transition-all">Pricing</a>
                <a href="#testimonials" class="text-gray-600 hover:text-indigo-600 transition-all">Testimonials</a>
                <a href="#faq" class="text-gray-600 hover:text-indigo-600 transition-all">FAQ</a>
            <?php endif; ?>
        </div>
        
        <div class="flex items-center space-x-4">
            <?php
            $cta_buttons = get_acf_option('header_cta_buttons');
            if ($cta_buttons) :
                foreach ($cta_buttons as $button) : ?>
                    <a href="<?php echo esc_url($button['url']); ?>" class="<?php echo esc_attr($button['style']); ?>"><?php echo esc_html($button['text']); ?></a>
                <?php endforeach;
            else : ?>
                <a href="#" class="text-gray-600 hover:text-indigo-600 transition-all">Login</a>
                <a href="#pricing" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition-all">Get Started</a>
            <?php endif; ?>
        </div>
        
        <button class="md:hidden text-gray-600" aria-label="Menu">
            <i class="fas fa-bars text-2xl"></i>
        </button>
    </div>
</nav>

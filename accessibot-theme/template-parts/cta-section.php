<?php
/**
 * CTA Section Template Part
 */
?>

<!-- CTA Section -->
<section class="py-20 bg-indigo-600">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
            <?php echo get_acf_option('cta_title', 'Ready to Make Your Website Accessible?'); ?>
        </h2>
        <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
            <?php echo get_acf_option('cta_subtitle', 'Join thousands of websites that are already accessible to everyone. Start your free trial today.'); ?>
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <?php
            $cta_buttons = get_acf_option('cta_buttons');
            if ($cta_buttons) :
                foreach ($cta_buttons as $button) : ?>
                    <a href="<?php echo esc_url($button['url']); ?>" class="<?php echo esc_attr($button['style']); ?>">
                        <?php echo esc_html($button['text']); ?>
                    </a>
                <?php endforeach;
            else : ?>
                <a href="#pricing" class="bg-white hover:bg-gray-100 text-indigo-600 px-8 py-4 rounded-md text-center font-medium transition-all">
                    Start Free Trial
                </a>
                <a href="#" class="border border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-md text-center font-medium transition-all">
                    Schedule Demo
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

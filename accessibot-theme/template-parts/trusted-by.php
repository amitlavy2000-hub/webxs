<?php
/**
 * Trusted By Section Template Part
 */
?>

<!-- Trusted By Section -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <p class="text-center text-gray-500 mb-8"><?php echo get_acf_option('trusted_by_title', 'TRUSTED BY INNOVATIVE COMPANIES WORLDWIDE'); ?></p>
        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">
            <?php
            $company_logos = get_acf_option('company_logos');
            if ($company_logos) :
                foreach ($company_logos as $logo) : ?>
                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <?php endforeach;
            else : ?>
                <img src="https://placehold.co/120x40/6366f1/ffffff?text=Company+1" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/10b981/ffffff?text=Company+2" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/8b5cf6/ffffff?text=Company+3" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/f59e0b/ffffff?text=Company+4" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/ef4444/ffffff?text=Company+5" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
/**
 * Features Section Template Part
 */
?>

<!-- Features Section -->
<section id="features" class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"><?php echo get_acf_option('features_title', 'Powerful Features for Complete Accessibility'); ?></h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo get_acf_option('features_subtitle', 'Our AI-powered widget continuously scans and adapts your website to ensure compliance with all major accessibility standards.'); ?>
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $features = get_acf_option('features');
            if ($features) :
                foreach ($features as $index => $feature) : ?>
                    <div class="feature-card bg-white p-8 rounded-xl shadow-md transition-all">
                        <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-6">
                            <i class="<?php echo esc_attr($feature['icon']); ?> text-indigo-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3"><?php echo esc_html($feature['title']); ?></h3>
                        <p class="text-gray-600 mb-4">
                            <?php echo esc_html($feature['description']); ?>
                        </p>
                        <?php if ($feature['features_list']) : ?>
                            <ul class="space-y-2">
                                <?php foreach ($feature['features_list'] as $item) : ?>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                                        <span><?php echo esc_html($item['feature']); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endforeach;
            else : ?>
                <!-- Default features -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-md transition-all">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-robot text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">AI-Powered Adjustments</h3>
                    <p class="text-gray-600 mb-4">
                        Our advanced AI automatically fixes 85% of common accessibility issues in real-time, including color contrast, text spacing, and more.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Automatic color contrast optimization</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Dynamic text resizing and spacing</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Image alt-text generation</span>
                        </li>
                    </ul>
                </div>
                
                <div class="feature-card bg-white p-8 rounded-xl shadow-md transition-all">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-wheelchair text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">User Control Panel</h3>
                    <p class="text-gray-600 mb-4">
                        Empower all users with our comprehensive accessibility interface that allows personalized adjustments.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Screen reader optimization</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Keyboard navigation enhancements</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Seizure-safe mode</span>
                        </li>
                    </ul>
                </div>
                
                <div class="feature-card bg-white p-8 rounded-xl shadow-md transition-all">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Compliance Protection</h3>
                    <p class="text-gray-600 mb-4">
                        Stay protected with automated compliance monitoring and detailed accessibility reports.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>WCAG 2.1, ADA, Section 508 compliance</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Monthly compliance reports</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-indigo-600 mt-1 mr-2"></i>
                            <span>Legal support documentation</span>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

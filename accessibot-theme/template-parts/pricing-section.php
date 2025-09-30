<?php
/**
 * Pricing Section Template Part
 */
?>

<!-- Pricing Section -->
<section id="pricing" class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"><?php echo get_acf_option('pricing_title', 'Simple, Transparent Pricing'); ?></h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo get_acf_option('pricing_subtitle', 'Choose the plan that fits your needs. All plans include a 14-day free trial.'); ?>
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <?php
            $pricing_plans = get_acf_option('pricing_plans');
            if ($pricing_plans) :
                foreach ($pricing_plans as $index => $plan) : ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 <?php echo $plan['featured'] ? 'border-2 border-indigo-600 transform md:-translate-y-4' : ''; ?>">
                        <?php if ($plan['featured']) : ?>
                            <div class="bg-indigo-600 text-white text-center py-2">
                                <p class="font-medium"><?php echo esc_html($plan['badge_text']); ?></p>
                            </div>
                        <?php endif; ?>
                        <div class="p-8">
                            <h3 class="text-2xl font-bold mb-2"><?php echo esc_html($plan['name']); ?></h3>
                            <p class="text-gray-600 mb-6"><?php echo esc_html($plan['description']); ?></p>
                            <div class="mb-6">
                                <span class="text-4xl font-bold">$<?php echo esc_html($plan['price']); ?></span>
                                <span class="text-gray-600">/month</span>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <?php foreach ($plan['features'] as $feature) : ?>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                        <span><?php echo esc_html($feature['feature']); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="<?php echo esc_url($plan['button_url']); ?>" class="block w-full <?php echo $plan['featured'] ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800'; ?> font-medium py-3 px-4 rounded-md text-center transition-all">
                                <?php echo esc_html($plan['button_text']); ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach;
            else : ?>
                <!-- Default pricing plans -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Basic</h3>
                        <p class="text-gray-600 mb-6">Perfect for small websites and blogs</p>
                        <div class="mb-6">
                            <span class="text-4xl font-bold">$49</span>
                            <span class="text-gray-600">/month</span>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Up to 10,000 pageviews/month</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Basic AI adjustments</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>User accessibility interface</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Monthly compliance report</span>
                            </li>
                        </ul>
                        <a href="#" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-3 px-4 rounded-md text-center transition-all">
                            Start Free Trial
                        </a>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-2 border-indigo-600 transform md:-translate-y-4">
                    <div class="bg-indigo-600 text-white text-center py-2">
                        <p class="font-medium">MOST POPULAR</p>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Professional</h3>
                        <p class="text-gray-600 mb-6">For growing businesses and eCommerce</p>
                        <div class="mb-6">
                            <span class="text-4xl font-bold">$149</span>
                            <span class="text-gray-600">/month</span>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Up to 100,000 pageviews/month</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Advanced AI adjustments</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Customizable interface</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Weekly compliance reports</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Priority support</span>
                            </li>
                        </ul>
                        <a href="#" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-4 rounded-md text-center transition-all">
                            Start Free Trial
                        </a>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Enterprise</h3>
                        <p class="text-gray-600 mb-6">For large organizations and high-traffic sites</p>
                        <div class="mb-6">
                            <span class="text-4xl font-bold">$499</span>
                            <span class="text-gray-600">/month</span>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Unlimited pageviews</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Premium AI adjustments</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>White-label interface</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Daily compliance reports</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>24/7 dedicated support</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Custom legal support</span>
                            </li>
                        </ul>
                        <a href="#" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-3 px-4 rounded-md text-center transition-all">
                            Start Free Trial
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="mt-12 text-center">
            <p class="text-gray-600 mb-4"><?php echo get_acf_option('pricing_custom_text', 'Need something custom? We\'ve got you covered.'); ?></p>
            <a href="<?php echo get_acf_option('pricing_custom_button_url', '#'); ?>" class="inline-block border border-indigo-600 text-indigo-600 hover:bg-indigo-50 px-6 py-3 rounded-md font-medium transition-all">
                <?php echo get_acf_option('pricing_custom_button_text', 'Contact Sales'); ?>
            </a>
        </div>
    </div>
</section>

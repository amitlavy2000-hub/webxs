<?php
/**
 * FAQ Section Template Part
 */
?>

<!-- FAQ Section -->
<section id="faq" class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"><?php echo get_acf_option('faq_title', 'Frequently Asked Questions'); ?></h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo get_acf_option('faq_subtitle', 'Everything you need to know about AccessiBot and web accessibility.'); ?>
            </p>
        </div>
        
        <div class="max-w-3xl mx-auto space-y-6">
            <?php
            $faqs = get_acf_option('faqs');
            if ($faqs) :
                foreach ($faqs as $index => $faq) : ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="w-full p-6 text-left flex justify-between items-center hover:bg-gray-50 transition-all" onclick="toggleFAQ(<?php echo $index + 1; ?>)">
                            <h3 class="text-lg font-medium"><?php echo esc_html($faq['question']); ?></h3>
                            <i class="fas fa-chevron-down transition-transform" id="faq-icon-<?php echo $index + 1; ?>"></i>
                        </button>
                        <div class="px-6 pb-6 hidden" id="faq-content-<?php echo $index + 1; ?>">
                            <p class="text-gray-600">
                                <?php echo esc_html($faq['answer']); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach;
            else : ?>
                <!-- Default FAQs -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="w-full p-6 text-left flex justify-between items-center hover:bg-gray-50 transition-all" onclick="toggleFAQ(1)">
                        <h3 class="text-lg font-medium">How quickly can AccessiBot make my website accessible?</h3>
                        <i class="fas fa-chevron-down transition-transform" id="faq-icon-1"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-1">
                        <p class="text-gray-600">
                            AccessiBot starts working immediately after installation. Most accessibility improvements are applied within seconds, and full compliance is typically achieved within 24-48 hours as our AI continues to scan and optimize your site.
                        </p>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="w-full p-6 text-left flex justify-between items-center hover:bg-gray-50 transition-all" onclick="toggleFAQ(2)">
                        <h3 class="text-lg font-medium">Does AccessiBot work with all website platforms?</h3>
                        <i class="fas fa-chevron-down transition-transform" id="faq-icon-2"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-2">
                        <p class="text-gray-600">
                            Yes! AccessiBot works with any website platform including WordPress, Shopify, Squarespace, custom HTML sites, and more. Simply add our JavaScript code to your site's header and we'll handle the rest.
                        </p>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="w-full p-6 text-left flex justify-between items-center hover:bg-gray-50 transition-all" onclick="toggleFAQ(3)">
                        <h3 class="text-lg font-medium">What accessibility standards does AccessiBot comply with?</h3>
                        <i class="fas fa-chevron-down transition-transform" id="faq-icon-3"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-3">
                        <p class="text-gray-600">
                            AccessiBot ensures compliance with WCAG 2.1 AA standards, ADA (Americans with Disabilities Act), and Section 508 requirements. We continuously update our system to meet the latest accessibility guidelines.
                        </p>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="w-full p-6 text-left flex justify-between items-center hover:bg-gray-50 transition-all" onclick="toggleFAQ(4)">
                        <h3 class="text-lg font-medium">Can I customize the accessibility interface?</h3>
                        <i class="fas fa-chevron-down transition-transform" id="faq-icon-4"></i>
                    </button>
                    <div class="px-6 pb-6 hidden" id="faq-content-4">
                        <p class="text-gray-600">
                            Absolutely! Professional and Enterprise plans include customizable interfaces that match your brand colors and styling. You can also choose which accessibility tools to display to your users.
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

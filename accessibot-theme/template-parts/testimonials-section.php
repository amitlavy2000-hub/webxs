<?php
/**
 * Testimonials Section Template Part
 */
?>

<!-- Testimonials Section -->
<section id="testimonials" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"><?php echo get_acf_option('testimonials_title', 'What Our Customers Say'); ?></h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo get_acf_option('testimonials_subtitle', 'Join thousands of satisfied customers who have made their websites accessible with AccessiBot.'); ?>
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            $testimonials = get_acf_option('testimonials');
            if ($testimonials) :
                foreach ($testimonials as $testimonial) : ?>
                    <div class="bg-white p-8 rounded-xl shadow-md">
                        <div class="flex mb-4">
                            <?php
                            $rating = $testimonial['rating'] ? $testimonial['rating'] : 5;
                            for ($i = 1; $i <= 5; $i++) : ?>
                                <i class="fas fa-star text-yellow-400"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-gray-600 mb-6">
                            "<?php echo esc_html($testimonial['testimonial']); ?>"
                        </p>
                        <div class="flex items-center">
                            <?php if ($testimonial['avatar']) : ?>
                                <img src="<?php echo esc_url($testimonial['avatar']['url']); ?>" class="w-12 h-12 rounded-full mr-4" alt="<?php echo esc_attr($testimonial['avatar']['alt']); ?>">
                            <?php endif; ?>
                            <div>
                                <p class="font-medium"><?php echo esc_html($testimonial['name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo esc_html($testimonial['position']); ?>, <?php echo esc_html($testimonial['company']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            else : ?>
                <!-- Default testimonials -->
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-600 mb-6">
                        "AccessiBot transformed our website's accessibility in just minutes. The AI automatically fixed issues we didn't even know existed."
                    </p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-12 h-12 rounded-full mr-4" alt="Sarah Johnson">
                        <div>
                            <p class="font-medium">Sarah Johnson</p>
                            <p class="text-sm text-gray-500">CEO, TechStart Inc.</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-600 mb-6">
                        "The compliance reports are incredibly detailed and helped us avoid potential legal issues. Highly recommended!"
                    </p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-12 h-12 rounded-full mr-4" alt="Michael Chen">
                        <div>
                            <p class="font-medium">Michael Chen</p>
                            <p class="text-sm text-gray-500">CTO, GlobalCorp</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-600 mb-6">
                        "Implementation was seamless and the customer support is outstanding. Our accessibility scores improved dramatically."
                    </p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="w-12 h-12 rounded-full mr-4" alt="Emily Rodriguez">
                        <div>
                            <p class="font-medium">Emily Rodriguez</p>
                            <p class="text-sm text-gray-500">Web Director, RetailPlus</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

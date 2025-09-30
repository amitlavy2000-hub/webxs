<?php
/**
 * How It Works Section Template Part
 */
?>

<!-- How It Works Section -->
<section id="how-it-works" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"><?php echo get_acf_option('how_it_works_title', 'How AccessiBot Works'); ?></h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo get_acf_option('how_it_works_subtitle', 'Implementing accessibility has never been easier. Get started in just 3 simple steps.'); ?>
            </p>
        </div>
        
        <div class="flex flex-col md:flex-row gap-8 mb-16">
            <?php
            $steps = get_acf_option('how_it_works_steps');
            if ($steps) :
                foreach ($steps as $index => $step) : ?>
                    <div class="md:w-1/3 flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-indigo-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4"><?php echo $index + 1; ?></div>
                        <h3 class="text-xl font-bold mb-3"><?php echo esc_html($step['title']); ?></h3>
                        <p class="text-gray-600">
                            <?php echo esc_html($step['description']); ?>
                        </p>
                    </div>
                <?php endforeach;
            else : ?>
                <!-- Default steps -->
                <div class="md:w-1/3 flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-indigo-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4">1</div>
                    <h3 class="text-xl font-bold mb-3">Add Our Script</h3>
                    <p class="text-gray-600">
                        Copy and paste a single line of JavaScript code into your website's header. No technical expertise required.
                    </p>
                </div>
                <div class="md:w-1/3 flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-indigo-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4">2</div>
                    <h3 class="text-xl font-bold mb-3">Let AI Work Its Magic</h3>
                    <p class="text-gray-600">
                        Our AI scans your website and automatically makes hundreds of accessibility adjustments in real-time.
                    </p>
                </div>
                <div class="md:w-1/3 flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-indigo-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4">3</div>
                    <h3 class="text-xl font-bold mb-3">Monitor & Improve</h3>
                    <p class="text-gray-600">
                        Access detailed reports and continuously improve your accessibility with our dashboard.
                    </p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                    <h3 class="text-2xl font-bold mb-4"><?php echo get_acf_option('demo_section_title', 'See It In Action'); ?></h3>
                    <p class="text-gray-600 mb-6">
                        <?php echo get_acf_option('demo_section_description', 'Watch how AccessiBot transforms a non-compliant website into an accessible experience in seconds.'); ?>
                    </p>
                    <a href="<?php echo get_acf_option('demo_button_url', '#demo'); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-md text-center font-medium transition-all w-fit">
                        <?php echo get_acf_option('demo_button_text', 'View Live Demo'); ?>
                    </a>
                </div>
                <div class="md:w-1/2">
                    <div class="aspect-w-16 aspect-h-9">
                        <?php
                        $demo_image = get_acf_option('demo_image');
                        if ($demo_image) : ?>
                            <img src="<?php echo esc_url($demo_image['url']); ?>" alt="<?php echo esc_attr($demo_image['alt']); ?>" class="w-full h-full object-cover">
                        <?php else : ?>
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                                 alt="AccessiBot dashboard showing accessibility improvements"
                                 class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

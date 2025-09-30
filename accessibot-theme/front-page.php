<?php
/**
 * The template for displaying the front page
 */

get_header(); ?>

<main id="main" class="site-main">
    <!-- Accessibility toolbar -->
    <div class="accessibility-bar">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <span>Accessibility Tools:</span>
            <div class="accessibility-tools">
                <button aria-label="Increase text size" onclick="adjustFontSize(1)">
                    <i class="fas fa-text-height"></i> <span>Text +</span>
                </button>
                <button aria-label="Decrease text size" onclick="adjustFontSize(-1)">
                    <i class="fas fa-text-height"></i> <span>Text -</span>
                </button>
                <button aria-label="High contrast mode" onclick="toggleContrast()">
                    <i class="fas fa-adjust"></i> <span>Contrast</span>
                </button>
                <button aria-label="Read page aloud" onclick="readAloud()">
                    <i class="fas fa-volume-up"></i> <span>Read Aloud</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="<?php echo home_url(); ?>" class="flex items-center space-x-2">
                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">AB</div>
                <span class="text-xl font-bold text-indigo-600">AccessiBot</span>
            </a>
            
            <div class="hidden md:flex space-x-8">
                <a href="#features" class="text-gray-600 hover:text-indigo-600 transition-all">Features</a>
                <a href="#how-it-works" class="text-gray-600 hover:text-indigo-600 transition-all">How It Works</a>
                <a href="#pricing" class="text-gray-600 hover:text-indigo-600 transition-all">Pricing</a>
                <a href="#testimonials" class="text-gray-600 hover:text-indigo-600 transition-all">Testimonials</a>
                <a href="#faq" class="text-gray-600 hover:text-indigo-600 transition-all">FAQ</a>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="#" class="text-gray-600 hover:text-indigo-600 transition-all">Login</a>
                <a href="#pricing" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition-all">Get Started</a>
            </div>
            
            <button class="md:hidden text-gray-600" aria-label="Menu">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient py-20">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                    Make Your Website <span class="text-indigo-600">Accessible to Everyone</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    Our AI-powered Ada widget automatically makes your website compliant with WCAG 2.1, ADA, and Section 508 requirements in minutes.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#pricing" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-md text-center font-medium transition-all">
                        Get Started - Free Trial
                    </a>
                    <a href="#demo" class="border border-indigo-600 text-indigo-600 hover:bg-indigo-50 px-6 py-3 rounded-md text-center font-medium transition-all">
                        See Live Demo
                    </a>
                </div>
                <div class="mt-8 flex items-center">
                    <div class="flex -space-x-2">
                        <img src="https://randomuser.me/api/portraits/women/12.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="User avatar">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="User avatar">
                        <img src="https://randomuser.me/api/portraits/women/45.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="User avatar">
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Trusted by 5,000+ websites</p>
                        <div class="flex">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <span class="ml-2 text-sm font-medium">4.9/5</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <div class="ada-widget-preview w-full max-w-md">
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=2850&q=80"
                         alt="Dashboard showing AccessiBot widget in action"
                         class="w-full h-auto rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted By Section -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <p class="text-center text-gray-500 mb-8">TRUSTED BY INNOVATIVE COMPANIES WORLDWIDE</p>
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">
                <img src="https://placehold.co/120x40/6366f1/ffffff?text=Company+1" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/10b981/ffffff?text=Company+2" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/8b5cf6/ffffff?text=Company+3" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/f59e0b/ffffff?text=Company+4" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
                <img src="https://placehold.co/120x40/ef4444/ffffff?text=Company+5" alt="Company logo" class="h-8 opacity-60 hover:opacity-100 transition-all">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Powerful Features for Complete Accessibility</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Our AI-powered widget continuously scans and adapts your website to ensure compliance with all major accessibility standards.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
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
                
                <!-- Feature 2 -->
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
                
                <!-- Feature 3 -->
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
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-indigo-600">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Ready to Make Your Website Accessible?
            </h2>
            <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                Join thousands of websites that are already accessible to everyone. Start your free trial today.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#pricing" class="bg-white hover:bg-gray-100 text-indigo-600 px-8 py-4 rounded-md text-center font-medium transition-all">
                    Start Free Trial
                </a>
                <a href="#" class="border border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-md text-center font-medium transition-all">
                    Schedule Demo
                </a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

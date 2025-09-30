    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <?php
                        $logo = get_acf_option('footer_logo');
                        if ($logo) : ?>
                            <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="w-8 h-8">
                        <?php else : ?>
                            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">AB</div>
                        <?php endif; ?>
                        <span class="text-xl font-bold"><?php echo get_acf_option('footer_company_name', 'AccessiBot'); ?></span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        <?php echo get_acf_option('footer_description', 'Making the web accessible to everyone with AI-powered solutions.'); ?>
                    </p>
                    <div class="flex space-x-4">
                        <?php
                        $social_links = get_acf_option('social_links');
                        if ($social_links) :
                            foreach ($social_links as $social) : ?>
                                <a href="<?php echo esc_url($social['url']); ?>" class="text-gray-400 hover:text-white transition-all" target="_blank" rel="noopener">
                                    <i class="<?php echo esc_attr($social['icon']); ?>"></i>
                                </a>
                            <?php endforeach;
                        endif; ?>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4"><?php echo get_acf_option('footer_column_1_title', 'Product'); ?></h3>
                    <?php
                    $footer_links_1 = get_acf_option('footer_links_1');
                    if ($footer_links_1) : ?>
                        <ul class="space-y-2">
                            <?php foreach ($footer_links_1 as $link) : ?>
                                <li><a href="<?php echo esc_url($link['url']); ?>" class="text-gray-400 hover:text-white transition-all"><?php echo esc_html($link['text']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4"><?php echo get_acf_option('footer_column_2_title', 'Support'); ?></h3>
                    <?php
                    $footer_links_2 = get_acf_option('footer_links_2');
                    if ($footer_links_2) : ?>
                        <ul class="space-y-2">
                            <?php foreach ($footer_links_2 as $link) : ?>
                                <li><a href="<?php echo esc_url($link['url']); ?>" class="text-gray-400 hover:text-white transition-all"><?php echo esc_html($link['text']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4"><?php echo get_acf_option('footer_column_3_title', 'Legal'); ?></h3>
                    <?php
                    $footer_links_3 = get_acf_option('footer_links_3');
                    if ($footer_links_3) : ?>
                        <ul class="space-y-2">
                            <?php foreach ($footer_links_3 as $link) : ?>
                                <li><a href="<?php echo esc_url($link['url']); ?>" class="text-gray-400 hover:text-white transition-all"><?php echo esc_html($link['text']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400">
                    <?php echo get_acf_option('footer_copyright', '© 2024 AccessiBot. All rights reserved. Making the web accessible to everyone.'); ?>
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Accessibility functions
        function adjustFontSize(direction) {
            const body = document.body;
            const currentSize = parseFloat(getComputedStyle(body).fontSize);
            const newSize = Math.max(12, Math.min(24, currentSize + (direction * 2)));
            body.style.fontSize = newSize + 'px';
        }

        function toggleContrast() {
            document.body.classList.toggle('high-contrast');
            if (document.body.classList.contains('high-contrast')) {
                document.body.style.filter = 'contrast(150%) brightness(1.2)';
            } else {
                document.body.style.filter = 'none';
            }
        }

        function readAloud() {
            if ('speechSynthesis' in window) {
                const text = document.body.innerText;
                const utterance = new SpeechSynthesisUtterance(text);
                speechSynthesis.speak(utterance);
            } else {
                alert('Text-to-speech is not supported in this browser.');
            }
        }

        // FAQ toggle function
        function toggleFAQ(index) {
            const content = document.getElementById(`faq-content-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile menu toggle
        const mobileMenuButton = document.querySelector('.md\\:hidden button');
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', function() {
                const mobileMenu = document.querySelector('.mobile-menu');
                if (mobileMenu) {
                    mobileMenu.classList.toggle('hidden');
                }
            });
        }
    </script>

    <?php wp_footer(); ?>
</div><!-- #page -->
</body>
</html>

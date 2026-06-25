</main>

    <!-- ====== BACK TO TOP ====== -->
    <button id="backToTop" class="fixed bottom-6 right-6 w-12 h-12 bg-primary-600 text-white rounded-xl shadow-lg hover:bg-primary-700 transition-all duration-300 z-40 opacity-0 invisible translate-y-4 flex items-center justify-center">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- ====== FOOTER ====== -->
    <footer class="bg-gray-900 text-gray-300">
        <!-- Newsletter -->
        <div class="bg-gradient-to-r from-primary-700 to-primary-600">
            <div class="container mx-auto px-4 py-10">
                <div class="max-w-3xl mx-auto text-center">
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">Join Our Newsletter</h3>
                    <p class="text-primary-200 mb-6">Subscribe and get <strong>10% off</strong> your first order!</p>
                    <form id="newsletterForm" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                        <input type="email" id="newsletterEmail" placeholder="Enter your email address" required
                               class="flex-1 px-5 py-3.5 rounded-xl text-gray-900 focus:ring-2 focus:ring-white outline-none">
                        <button type="submit" class="bg-gray-900 text-white px-8 py-3.5 rounded-xl font-medium hover:bg-gray-800 transition whitespace-nowrap">
                            Subscribe <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </form>
                    <p id="newsletterMsg" class="text-sm mt-2 hidden"></p>
                </div>
            </div>
        </div>

        <!-- Footer Content -->
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-store text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-lg"><?php echo SITE_NAME; ?></h3>
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed mb-4">Your premium destination for fashion, accessories, and electronics. Quality products curated for your lifestyle.</p>
                    <div class="flex gap-3">
                        <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition-all"><i class="fab fa-facebook-f text-sm"></i></a>
                        <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition-all"><i class="fab fa-twitter text-sm"></i></a>
                        <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition-all"><i class="fab fa-instagram text-sm"></i></a>
                        <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition-all"><i class="fab fa-youtube text-sm"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-8 after:h-0.5 after:bg-primary-500">Quick Links</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="<?php echo SITE_URL; ?>/index.php" class="hover:text-white transition inline-flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php" class="hover:text-white transition inline-flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Shop All</a></li>
                        <li><a href="#" class="hover:text-white transition inline-flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>About Us</a></li>
                        <li><a href="#" class="hover:text-white transition inline-flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>Contact</a></li>
                        <li><a href="#" class="hover:text-white transition inline-flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-primary-500"></i>FAQs</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div>
                    <h4 class="text-white font-semibold mb-4 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-8 after:h-0.5 after:bg-primary-500">Categories</h4>
                    <ul class="space-y-2.5 text-sm">
                        <?php $footerCats = getCategoriesWithCount(); ?>
                        <?php foreach ($footerCats as $fc): ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($fc['category']); ?>" 
                               class="hover:text-white transition inline-flex items-center gap-2 group">
                                <i class="fas fa-chevron-right text-xs text-primary-500"></i>
                                <span><?php echo h($fc['category']); ?></span>
                                <span class="bg-gray-800 text-gray-400 text-xs px-2 py-0.5 rounded-full group-hover:bg-primary-600 group-hover:text-white transition"><?php echo $fc['count']; ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-white font-semibold mb-4 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-8 after:h-0.5 after:bg-primary-500">Contact Us</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt mt-1 text-primary-500"></i>
                            <span><?php echo SITE_ADDRESS; ?></span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone text-primary-500"></i>
                            <a href="tel:<?php echo SITE_PHONE; ?>" class="hover:text-white transition"><?php echo SITE_PHONE; ?></a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-envelope text-primary-500"></i>
                            <a href="mailto:<?php echo SITE_EMAIL; ?>" class="hover:text-white transition"><?php echo SITE_EMAIL; ?></a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-clock text-primary-500"></i>
                            <span>Mon - Sat: 9:00 AM - 9:00 PM</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-10 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-500">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved. Crafted with <i class="fas fa-heart text-red-500"></i></p>
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <span class="text-gray-700">|</span>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                    <span class="text-gray-700">|</span>
                    <a href="#" class="hover:text-white transition">Shipping Info</a>
                </div>
                <div class="flex items-center gap-2 text-xl text-gray-600">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                </div>
            </div>
        </div>
    </footer>

    <!-- ====== SCRIPTS ====== -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <?php if (isset($page_scripts)): ?>
        <?php foreach ($page_scripts as $script): ?>
            <script src="<?php echo SITE_URL; ?>/assets/js/<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- AOS Init -->
    <script>AOS.init({ duration: 600, once: true });</script>
    
    <!-- Tailwind Custom Config -->
    <script>
        // Google Analytics placeholder
        // console.log('StyleShop v2.0 - Professional eCommerce');
    </script>
</body>
</html>
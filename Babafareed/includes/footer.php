<?php
// ============================================================
// Baba Fareed Restaurant — Shared Footer
// ============================================================
?>
</main>

<!-- Footer -->
<footer class="bf-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    <span class="me-2" style="font-size:2rem">🍽️</span>
                    <span class="footer-brand-text">Baba Fareed Restaurant</span>
                </div>
                <p class="footer-desc">Serving authentic Pakistani flavors in the heart of North Karachi since years. From sizzling BBQ to rich Karahi — every bite tells a story.</p>
                <div class="social-links mt-3">
                    <a href="https://facebook.com/babafareed" class="social-link" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com/babafareed" class="social-link" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/923133377848" class="social-link" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/">Home</a></li>
                    <li><a href="<?= SITE_URL ?>/menu.php">Menu</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php">About Us</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                    <li><a href="<?= SITE_URL ?>/cart.php">Cart</a></li>
                </ul>
            </div>

            <!-- Menu Categories -->
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Our Menu</h6>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/menu.php?cat=bbq">🔥 BBQ</a></li>
                    <li><a href="<?= SITE_URL ?>/menu.php?cat=karahi">🍲 Karahi</a></li>
                    <li><a href="<?= SITE_URL ?>/menu.php?cat=chinese-food">🥡 Chinese</a></li>
                    <li><a href="<?= SITE_URL ?>/menu.php?cat=handi">🫕 Handi</a></li>
                    <li><a href="<?= SITE_URL ?>/menu.php?cat=deals">🎯 Deals</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-heading">Contact Us</h6>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?= RESTAURANT_ADDRESS ?></span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:<?= preg_replace('/\s/','',$p=RESTAURANT_PHONE) ?>"><?= RESTAURANT_PHONE ?></a>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp"></i>
                        <a href="https://wa.me/923133377848" target="_blank">WhatsApp Us</a>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span><?= OPENING_HOURS ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <small>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small>Made with ❤️ in Karachi, Pakistan</small>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/923133377848" class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" title="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- MDB Bootstrap 5 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
<!-- Font Awesome -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" defer></script>
<!-- Custom JS -->
<script src="<?= SITE_URL ?>/assets/js/app.js"></script>
</body>
</html>

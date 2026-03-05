<footer class="section-footer bg-black text-white pt-5 pb-5">
    <div class="container">
        <div class="row g-4 justify-content-between mb-5">
            <!-- Brand & Perspective -->
            <div class="col-lg-4 col-md-12 text-start">
                <div class="footer-brand mb-4">
                    <img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="Nirantara Voyages"
                        style="height: 60px; width: auto;" class="mb-3 rounded-circle">
                    <h2 class="font-tenor text-uppercase ls-4 mb-0 h4">Nirantara</h2>
                    <span class="small ls-2 text-primary fw-bold" style="font-size: 0.6rem;">VOYAGES</span>
                </div>
                <p class="text-white-50 mb-4 pe-lg-5 small" style="line-height: 1.8; max-width: 300px;">
                    Curators of ultraluxe, tailormade journeys across the Indonesian archipelago. Crafting narratives
                    through travel.
                </p>
                <div class="social-links d-flex gap-2">
                    <a href="#" class="social-item"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-item"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-item"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="col-lg-2 col-6 text-start">
                <h6 class="font-tenor text-uppercase ls-2 mb-4 small fw-bold text-white">Explore</h6>
                <ul class="footer-links list-unstyled p-0 m-0">
                    <li><a href="<?php echo e(route('public.packages')); ?>" wire:navigate>Packages</a></li>
                    <li><a href="<?php echo e(route('public.gallery')); ?>" wire:navigate>Gallery</a></li>
                    <li><a href="<?php echo e(route('public.testimonials')); ?>" wire:navigate>Testimonials</a></li>
                    <li><a href="<?php echo e(route('public.blog')); ?>" wire:navigate>Blog</a></li>
                </ul>
            </div>

            <!-- Company Detail -->
            <div class="col-lg-2 col-6 text-start">
                <h6 class="font-tenor text-uppercase ls-2 mb-4 small fw-bold text-white">Company</h6>
                <ul class="footer-links list-unstyled p-0 m-0">
                    <li><a href="<?php echo e(route('public.about')); ?>" wire:navigate>About Us</a></li>
                    <li><a href="<?php echo e(route('public.contact')); ?>" wire:navigate>Contact</a></li>
                </ul>
            </div>

            <!-- Newsletter Subscription -->
            <div class="col-lg-3 col-md-12 text-start">
                <h6 class="font-tenor text-uppercase ls-2 mb-4 small fw-bold text-white">Newsletter</h6>
                <p class="small text-white-50 mb-4 pe-lg-4">Join our world for exclusive curated travel inspiration.</p>
                <div class="newsletter-wrapper">
                    <input type="email" placeholder="Email address" class="newsletter-input">
                    <button class="newsletter-btn">JOIN</button>
                </div>
            </div>
        </div>

        <!-- Copyright & Legal -->
        <div
            class="footer-bottom border-top mt-5 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="small mb-0 opacity-40">© 2026 Nirantara Voyages. All rights reserved.</p>
            <div class="legal-links d-flex gap-4">
                <a href="#" class="small hover-white opacity-40">Privacy Policy</a>
                <a href="#" class="small hover-white opacity-40">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\laragon\www\majesticbalitrip\resources\views/components/public/footer.blade.php ENDPATH**/ ?>
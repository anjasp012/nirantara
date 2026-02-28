<?php
use Livewire\Component;
?>

<div>
    <!-- Section: Contact Hero -->
    <header class="header-contact py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=1920&auto=format&fit=crop"
                alt="Contact Background" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.home')); ?>"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4">Get in Touch</h1>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>

    <!-- Section: Contact Channels -->
    <section class="section-contact" style="background-color: #ffffff; padding: 5rem 0 6rem;">
        <div class="container">

            
            <div class="text-center mb-6" data-aos="fade-up">
                <h6 class="text-primary text-uppercase ls-3 fw-bold mb-3 small">Connect With Us</h6>
                <h2 class="h1 font-tenor text-uppercase mb-3">Ready to Plan Your Bali Journey?</h2>
                <p class="text-muted mx-auto" style="max-width: 520px;">
                    Reach out through any of the channels below, or fill in the form and our team will get back to you
                    within 24 hours.
                </p>
            </div>

            
            <div class="row g-3 justify-content-center" style="margin-bottom: 3.5rem;">
                <div class="col-md-4" data-aos="fade-up">
                    <a href="tel:+62812345678" class="contact-channel-card text-decoration-none d-block">
                        <div class="icon-box"><i class="bi bi-telephone-fill"></i></div>
                        <h5>Call Us</h5>
                        <p>+62 812 345 678</p>
                        <span class="channel-hint">Mon–Sat, 09.00 – 18.00 WITA</span>
                    </a>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <a href="mailto:hello@majesticbalitrip.com"
                        class="contact-channel-card text-decoration-none d-block">
                        <div class="icon-box"><i class="bi bi-envelope-fill"></i></div>
                        <h5>Email Us</h5>
                        <p>hello@majesticbalitrip.com</p>
                        <span class="channel-hint">We'll reply within 24 hours</span>
                    </a>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <a href="https://wa.me/62812345678" target="_blank"
                        class="contact-channel-card text-decoration-none d-block">
                        <div class="icon-box"><i class="bi bi-whatsapp"></i></div>
                        <h5>WhatsApp</h5>
                        <p>@majesticbalitrip</p>
                        <span class="channel-hint">Quick response guaranteed</span>
                    </a>
                </div>
            </div>

            
            <div class="row justify-content-center">
                <div class="col-lg-8" data-aos="fade-up">
                    <div class="contact-form-wrapper">
                        <h4 class="font-tenor text-uppercase text-center mb-4" style="padding-top: 0.5rem;">Send Us a
                            Message</h4>

                        <form wire:submit.prevent="submit">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
                                <div
                                    class="alert alert-success border-0 rounded-4 mb-5 p-4 d-flex align-items-center gap-3">
                                    <i class="bi bi-check-circle-fill fs-2"></i>
                                    <div><?php echo e(session('success')); ?></div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Enter Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" wire:model="email" class="form-control"
                                        placeholder="yourname@email.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Subject</label>
                                <input type="text" wire:model="subject" class="form-control"
                                    placeholder="e.g. 7-Day Bali Private Tour" required>
                            </div>
                            <div class="mb-5">
                                <label class="form-label">Message</label>
                                <textarea wire:model="message" class="form-control" placeholder="Tell us about your dream trip..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-black ls-2 w-100">
                                SEND MESSAGE
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="section-consult py-7 position-relative overflow-hidden">
        <div class="consult-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1559628233-eb1b1a45564b?q=80&w=1920&auto=format&fit=crop"
                alt="Bali Landscape at Sunrise" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="consult-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-4" data-aos="fade-up">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h6 class="text-primary text-uppercase ls-4 fw-bold mb-4 small">Begin Your Journey</h6>
                    <h2 class="display-4 font-tenor text-uppercase text-white mb-5">Talk to a Destination Expert</h2>
                    <p class="text-white-50 mb-5 fs-5">Our experts are ready to curate your dream Bali narrative.
                        Experience travel that is exclusively yours.</p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center mt-2">
                        <a href="#" class="btn btn-primary rounded-pill px-5 py-3 fw-black ls-2">REQUEST A
                            QUOTE</a>
                        <a href="tel:+62812345678"
                            class="btn btn-outline-light rounded-pill px-5 py-3 fw-black ls-2"><i
                                class="bi bi-whatsapp me-2"></i> CHAT WITH US</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/e9c34538.blade.php ENDPATH**/ ?>
@extends('layouts.app')

@section('content')
<!-- Hero Section with Gradient -->
<header class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold mb-4">Streamline Your <span style="color: #ffc107;">Invoicing Process</span></h1>
                <p class="lead mb-4">Create, manage, and track invoices with our powerful and easy-to-use invoice management system. Save time and get paid faster.</p>
                @guest
                    <div class="d-grid gap-2 d-sm-flex">
                        <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-4 me-sm-3 fw-bold">
                            <i class="fas fa-rocket me-2"></i>Get Started Free
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-play-circle me-2"></i>Learn More
                        </a>
                    </div>
                @else
                    <div class="d-grid gap-2 d-sm-flex">
                        <a href="{{ route('invoices.create') }}" class="btn btn-warning btn-lg px-4 me-sm-3 fw-bold">
                            <i class="fas fa-plus-circle me-2"></i>Create Invoice
                        </a>
                        <a href="{{ route('invoices.index') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-list-ul me-2"></i>View Invoices
                        </a>
                    </div>
                @endguest

                <!-- Stats Badge -->
                <div class="mt-5 d-flex gap-4">
                    <div>
                        <h3 class="fw-bold mb-0">16K+</h3>
                        <small>Happy Users</small>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">30K+</h3>
                        <small>Invoices Created</small>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">99.9%</h3>
                        <small>Uptime</small>
                    </div>
                </div>
            </div>
           <div class="col-lg-6 text-center" data-aos="fade-left">
                <div class="position-relative">
                    <img src="{{ asset('images/invoice.png') }}"
                         class="img-fluid rounded-3 shadow-lg"
                         style="max-width:470px; transform: rotate(2deg);">
                    <!-- Floating Badge -->
                    <div class="position-absolute bottom-0 start-0 bg-white text-dark p-3 rounded-3 shadow" style="transform: translate(-20px, -20px);">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <span class="fw-bold">Trusted Worldwide</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Features Section with Icons -->
<section id="features" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">Powerful Features</h2>
            <p class="lead text-muted">Everything you need to manage your invoicing efficiently</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon-wrapper mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-bolt text-primary fa-3x"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-3">Quick Invoicing</h5>
                        <p class="text-muted">Create professional invoices in minutes with our intuitive interface and templates.</p>
                        <a href="#" class="text-primary text-decoration-none">Learn more <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon-wrapper mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-file-pdf text-primary fa-3x"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-3">PDF Generation</h5>
                        <p class="text-muted">Generate and download beautiful PDF invoices with your custom branding and logo.</p>
                        <a href="#" class="text-primary text-decoration-none">Learn more <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon-wrapper mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-chart-line text-primary fa-3x"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-3">Track Payments</h5>
                        <p class="text-muted">Easily track payments, send reminders, and monitor outstanding balances in real-time.</p>
                        <a href="#" class="text-primary text-decoration-none">Learn more <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works with Timeline -->
<section class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">How It Works</h2>
            <p class="lead text-muted">Get started in just a few simple steps</p>
        </div>

        <div class="row g-4 position-relative">
            <!-- Timeline Line (Desktop) -->
            <div class="d-none d-md-block position-absolute start-50 translate-middle-x" style="width: 2px; height: 70%; background: linear-gradient(180deg, #0d6efd 0%, #e9ecef 100%); top: 15%;"></div>

            <div class="col-md-4 text-center" data-aos="fade-right">
                <div class="position-relative mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center step-number" style="width: 70px; height: 70px; font-size: 1.8rem; font-weight: bold; box-shadow: 0 10px 20px rgba(13,110,253,0.3);">1</div>
                </div>
                <h5 class="fw-bold mb-3">Create an Account</h5>
                <p class="text-muted">Sign up for free and set up your company profile in minutes with our simple registration process.</p>
            </div>

            <div class="col-md-4 text-center" data-aos="fade-up">
                <div class="position-relative mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center step-number" style="width: 70px; height: 70px; font-size: 1.8rem; font-weight: bold; box-shadow: 0 10px 20px rgba(13,110,253,0.3);">2</div>
                </div>
                <h5 class="fw-bold mb-3">Add Your Clients</h5>
                <p class="text-muted">Add your clients and their information to get started. Store all client details securely.</p>
            </div>

            <div class="col-md-4 text-center" data-aos="fade-left">
                <div class="position-relative mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center step-number" style="width: 70px; height: 70px; font-size: 1.8rem; font-weight: bold; box-shadow: 0 10px 20px rgba(13,110,253,0.3);">3</div>
                </div>
                <h5 class="fw-bold mb-3">Create & Send Invoices</h5>
                <p class="text-muted">Generate professional invoices and send them directly to your clients via email.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials with Carousel -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">What Our Users Say</h2>
            <p class="lead text-muted">Trusted by thousands of businesses worldwide</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm testimonial-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-quote-left text-primary opacity-25 fa-2x"></i>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="mb-4 fst-italic">"This invoice system has saved me countless hours of work. The interface is intuitive and the PDF generation is flawless. Highly recommended!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=John+Doe&background=0d6efd&color=fff&bold=true" alt="John Doe" class="rounded-circle me-3" width="60" height="60">
                            <div>
                                <h6 class="mb-0 fw-bold">John Doe</h6>
                                <small class="text-muted">Freelance Designer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm testimonial-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-quote-left text-primary opacity-25 fa-2x"></i>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="mb-4 fst-italic">"The multi-company support is a game-changer for our agency. We can now manage all our clients' invoices from one place efficiently."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Sarah+Smith&background=0d6efd&color=fff&bold=true" alt="Sarah Smith" class="rounded-circle me-3" width="60" height="60">
                            <div>
                                <h6 class="mb-0 fw-bold">Sarah Smith</h6>
                                <small class="text-muted">Agency Owner</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm testimonial-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-quote-left text-primary opacity-25 fa-2x"></i>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                        <p class="mb-4 fst-italic">"Excellent customer support and continuous improvements. The team is always adding new features based on user feedback. Very responsive!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Mike+Johnson&background=0d6efd&color=fff&bold=true" alt="Mike Johnson" class="rounded-circle me-3" width="60" height="60">
                            <div>
                                <h6 class="mb-0 fw-bold">Mike Johnson</h6>
                                <small class="text-muted">Small Business Owner</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trust Badges -->
        <div class="row mt-5 pt-4">
            <div class="col-12">
                <div class="d-flex justify-content-center gap-5 flex-wrap">
                    <div class="text-center">
                        <i class="fas fa-shield-alt text-primary fa-2x mb-2"></i>
                        <h6 class="fw-bold mb-0">Secure & Safe</h6>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-clock text-primary fa-2x mb-2"></i>
                        <h6 class="fw-bold mb-0">24/7 Support</h6>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-cloud-upload-alt text-primary fa-2x mb-2"></i>
                        <h6 class="fw-bold mb-0">Cloud Backup</h6>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-mobile-alt text-primary fa-2x mb-2"></i>
                        <h6 class="fw-bold mb-0">Mobile Ready</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section with Parallax Effect -->
<section class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="container py-5 text-center">
        <h2 class="fw-bold display-5 mb-4">Ready to Get Started?</h2>
        <p class="lead mb-4 fs-3">Join <span class="fw-bold text-warning">10,000+</span> businesses that trust our invoice management system.</p>
        @guest
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold">
                    <i class="fas fa-user-plus me-2"></i>Create Free Account
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                    <i class="fas fa-headset me-2"></i>Contact Sales
                </a>
            </div>
        @else
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('invoices.create') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>Create Your First Invoice
                </a>
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                    <i class="fas fa-list-ul me-2"></i>View Dashboard
                </a>
            </div>
        @endguest
    </div>
</section>

<!-- Enhanced Footer -->
<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Invoice System</h5>
                <p class="text-white-50 mb-3">Making invoicing simple and professional for businesses worldwide.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50 hover-text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white-50 hover-text-white"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white-50 hover-text-white"><i class="fab fa-linkedin-in fa-lg"></i></a>
                    <a href="#" class="text-white-50 hover-text-white"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold mb-3">Product</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#features" class="text-white-50 text-decoration-none">Features</a></li>
                    <li class="mb-2"><a href="{{ route('faq') }}" class="text-white-50 text-decoration-none me-3">FAQ</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold mb-3">Company</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('aboutus') }}" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contact Us</a></li>
                </ul>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold mb-3">Support</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('privacy') }}" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                    <li class="mb-2"><a href="{{ route('terms') }}" class="text-white-50 text-decoration-none">Terms of Service</a></li>

            </div>
        </div>

        <hr class="my-4 bg-white-50">

        <div class="row">
            <div class="col-md-6">
                <p class="mb-0 text-white-50">&copy; {{ date('Y') }} Invoice System. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<!-- Add this CSS in your stylesheet or <style> tag -->
<style>
    .feature-card, .testimonial-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .feature-card:hover, .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 30px rgba(0,0,0,0.1) !important;
    }
    .step-number {
        transition: transform 0.3s ease;
    }
    .step-number:hover {
        transform: scale(1.1);
    }
    .hover-text-white:hover {
        color: white !important;
    }
    [data-aos] {
        transition: all 0.8s ease;
    }
</style>

<!-- Add AOS library for scroll animations (add to your layout if not already included) -->
@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
@endpush

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endpush
@endsection

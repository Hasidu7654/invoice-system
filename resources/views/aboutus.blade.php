@extends('layouts.app')

@section('content')
<!-- About Us Hero Section -->
<section class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold mb-4">About Us</h1>
        <p class="lead mb-0 mx-auto" style="max-width: 800px;">We're on a mission to make invoicing simple, professional, and accessible for businesses of all sizes.</p>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="fw-bold display-6 mb-4">Our <span class="text-primary">Story</span></h2>
                <p class="lead mb-4">Founded in 2020, Invoice System started with a simple idea: make invoicing easier for everyone.</p>
                <p class="text-muted mb-4">We realized that small businesses and freelancers were spending too much time on manual invoicing, tracking payments, and following up with clients. So we built a solution that automates the entire process, saving time and helping businesses get paid faster.</p>
                <p class="text-muted mb-4">Today, we serve thousands of businesses worldwide, from freelancers to growing agencies, helping them manage their finances more efficiently.</p>
                <div class="d-flex gap-4 mt-4">
                    <div>
                        <h3 class="fw-bold text-primary mb-0">5+</h3>
                        <small class="text-muted">Years Experience</small>
                    </div>
                    <div>
                        <h3 class="fw-bold text-primary mb-0">15K+</h3>
                        <small class="text-muted">Happy Customers</small>
                    </div>
                    <div>
                        <h3 class="fw-bold text-primary mb-0">30K+</h3>
                        <small class="text-muted">Invoices Created</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80"
                         class="img-fluid rounded-3 shadow-lg"
                         alt="Our Team"
                         style="max-width: 100%;">

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">Our <span class="text-primary">Core Values</span></h2>
            <p class="lead text-muted">The principles that guide everything we do</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                            <i class="fas fa-heart text-primary fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Customer First</h5>
                        <p class="text-muted mb-0">We put our customers at the heart of everything we do, listening to feedback and constantly improving.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                            <i class="fas fa-lightbulb text-primary fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Innovation</h5>
                        <p class="text-muted mb-0">We continuously innovate to bring you the best invoicing experience with cutting-edge features.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                            <i class="fas fa-shield-alt text-primary fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Trust & Security</h5>
                        <p class="text-muted mb-0">We maintain the highest standards of security and transparency to earn and keep your trust.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                            <i class="fas fa-users text-primary fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Teamwork</h5>
                        <p class="text-muted mb-0">We believe in the power of collaboration, both within our team and with our customers.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                            <i class="fas fa-chart-line text-primary fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Continuous Growth</h5>
                        <p class="text-muted mb-0">We're always learning, growing, and improving to serve you better.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                            <i class="fas fa-hand-holding-heart text-primary fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Community</h5>
                        <p class="text-muted mb-0">We're building a community of successful businesses and supporting each other's growth.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="fw-bold display-6 mb-4">Why Choose <span class="text-primary">Invoice System?</span></h2>
                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-check-circle text-primary fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold">Simple & Intuitive</h5>
                        <p class="text-muted">Our platform is designed to be easy to use, even for non-technical users.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-clock text-primary fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold">Time-Saving Automation</h5>
                        <p class="text-muted">Automate recurring invoices, payment reminders, and tracking.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-headset text-primary fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold">24/7 Customer Support</h5>
                        <p class="text-muted">Our support team is always ready to help you with any questions.</p>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-lock text-primary fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold">Enterprise-Grade Security</h5>
                        <p class="text-muted">Your data is protected with bank-level encryption and security.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="bg-light p-5 rounded-4">
                    <h3 class="fw-bold mb-4">Company Milestones</h3>
                    <div class="timeline">
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-pill px-3 py-2">2020</span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0 fw-bold">Company Founded</p>
                                <small class="text-muted">Started with a vision to simplify invoicing</small>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-pill px-3 py-2">2021</span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0 fw-bold">Launched First Version</p>
                                <small class="text-muted">Released our initial invoice management system</small>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-pill px-3 py-2">2022</span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0 fw-bold">Reached 5,000 Users</p>
                                <small class="text-muted">Milestone achievement in user growth</small>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-pill px-3 py-2">2023</span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0 fw-bold">International Expansion</p>
                                <small class="text-muted">Launched in 10+ countries worldwide</small>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-pill px-3 py-2">2024</span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0 fw-bold">10,000+ Happy Customers</p>
                                <small class="text-muted">Trusted by businesses globally</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="container py-5 text-center">
        <h2 class="fw-bold display-5 mb-4">Join Thousands of Happy Customers</h2>
        <p class="lead mb-4 fs-3">Start simplifying your invoicing process today.</p>
        @guest
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold">
                    <i class="fas fa-user-plus me-2"></i>Get Started Free
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                    <i class="fas fa-headset me-2"></i>Contact Us
                </a>
            </div>
        @else
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('invoices.create') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>Create Your First Invoice
                </a>
            </div>
        @endguest
    </div>
</section>

<!-- Add AOS animations -->
@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,            
        offset: 100
    });
</script>
@endpush

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .hover-scale {
        transition: transform 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
    }
    .timeline .badge {
        min-width: 70px;
    }
</style>
@endpush
@endsection

@extends('layouts.app')

@section('content')
<!-- Terms of Service Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold mb-4">Terms of Service</h1>
        <p class="lead mb-0">Please read these terms carefully before using our Invoice System</p>
    </div>
</section>

<!-- Terms of Service Content -->
<section class="py-5">
    <div class="container py-4">
        <!-- Last Updated -->
        <div class="text-end mb-4">
            <p class="text-muted"><small>Last Updated: {{ date('F d, Y') }}</small></p>
        </div>

        <!-- Introduction -->
        <div class="mb-5">
            <div class="bg-light p-4 rounded-3">
                <p class="lead mb-0">Welcome to our Invoice System. By accessing or using our service, you agree to be bound by these Terms of Service and our Privacy Policy. If you do not agree to these terms, please do not use our service.</p>
            </div>
        </div>

        <!-- Terms Cards -->
        <div class="row g-4">
            <!-- 1. Acceptance of Terms -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">1</span>
                            <h4 class="fw-bold mb-0">Acceptance of Terms</h4>
                        </div>
                        <p class="text-muted mb-0">By accessing and using our Invoice System, you agree to comply with and be bound by these Terms of Service. If you do not agree with any part of these terms, you may not use our services.</p>
                    </div>
                </div>
            </div>

            <!-- 2. Description of Service -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">2</span>
                            <h4 class="fw-bold mb-0">Description of Service</h4>
                        </div>
                        <p class="text-muted mb-0">Our Invoice System provides online invoicing tools including invoice creation, management, PDF generation, and payment tracking features. We reserve the right to modify or discontinue any feature at any time.</p>
                    </div>
                </div>
            </div>

            <!-- 3. User Accounts -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">3</span>
                            <h4 class="fw-bold mb-0">User Accounts</h4>
                        </div>
                        <p class="text-muted mb-0">You are responsible for maintaining the confidentiality of your account credentials. All activities under your account are your responsibility. Notify us immediately of any unauthorized use.</p>
                    </div>
                </div>
            </div>

            <!-- 4. User Responsibilities -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">4</span>
                            <h4 class="fw-bold mb-0">User Responsibilities</h4>
                        </div>
                        <p class="text-muted mb-0">You agree to use the service only for lawful purposes and in accordance with these Terms. You shall not misuse the service or attempt to gain unauthorized access to our systems.</p>
                    </div>
                </div>
            </div>

            <!-- 5. Payment Terms -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">5</span>
                            <h4 class="fw-bold mb-0">Payment Terms</h4>
                        </div>
                        <p class="text-muted mb-0">Subscription fees are non-refundable except as required by law. We may change our fees with 30 days notice. Late payments may result in service suspension.</p>
                    </div>
                </div>
            </div>

            <!-- 6. Intellectual Property -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">6</span>
                            <h4 class="fw-bold mb-0">Intellectual Property</h4>
                        </div>
                        <p class="text-muted mb-0">All content and materials available on our service are protected by copyright, trademark, and other intellectual property laws. You may not use our content without permission.</p>
                    </div>
                </div>
            </div>

            <!-- 7. Privacy -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">7</span>
                            <h4 class="fw-bold mb-0">Privacy</h4>
                        </div>
                        <p class="text-muted mb-0">Your privacy is important to us. Our Privacy Policy explains how we collect, use, and protect your personal information when you use our service.</p>
                    </div>
                </div>
            </div>

            <!-- 8. Limitation of Liability -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">8</span>
                            <h4 class="fw-bold mb-0">Limitation of Liability</h4>
                        </div>
                        <p class="text-muted mb-0">To the maximum extent permitted by law, we shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of the service.</p>
                    </div>
                </div>
            </div>

            <!-- 9. Termination -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">9</span>
                            <h4 class="fw-bold mb-0">Termination</h4>
                        </div>
                        <p class="text-muted mb-0">We may terminate or suspend your account immediately, without prior notice, for conduct that we believe violates these Terms or is harmful to other users or our business interests.</p>
                    </div>
                </div>
            </div>

            <!-- 10. Changes to Terms -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">10</span>
                            <h4 class="fw-bold mb-0">Changes to Terms</h4>
                        </div>
                        <p class="text-muted mb-0">We reserve the right to modify these terms at any time. We will notify users of significant changes. Continued use of the service after changes constitutes acceptance.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 bg-light">
                    <div class="card-body p-5 text-center">
                        <h4 class="fw-bold mb-3">Questions About Our Terms?</h4>
                        <p class="text-muted mb-4">If you have any questions or concerns about these Terms of Service, please contact our support team.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('contact') }}" class="btn btn-primary">
                                <i class="fas fa-envelope me-2"></i>Contact Support
                            </a>
                            <a href="{{ route('privacy') }}" class="btn btn-outline-primary">
                                <i class="fas fa-shield-alt me-2"></i>Privacy Policy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Agreement -->
        <div class="text-center mt-5">
            <p class="text-muted">
                <i class="fas fa-check-circle text-primary me-2"></i>
                By using our Invoice System, you acknowledge that you have read and understood these Terms of Service.
            </p>
        </div>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('content')
<!-- Privacy Policy Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold mb-4">Privacy Policy</h1>
        <p class="lead mb-0">We value your privacy. Learn how we collect, use, and protect your information.</p>
    </div>
</section>

<!-- Privacy Policy Content -->
<section class="py-5">
    <div class="container py-4">
        <!-- Last Updated -->
        <div class="text-end mb-4">
            <p class="text-muted"><small>Last Updated: {{ date('F d, Y') }}</small></p>
        </div>

        <!-- Introduction -->
        <div class="mb-5">
            <div class="bg-light p-4 rounded-3">
                <p class="lead mb-0">At Invoice System, we are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our invoice management system.</p>
            </div>
        </div>

        <!-- Privacy Cards -->
        <div class="row g-4">
            <!-- 1. Information We Collect -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">1</span>
                            <h4 class="fw-bold mb-0">Information We Collect</h4>
                        </div>
                        <p class="text-muted mb-0">We collect personal information you provide when creating an account, such as your name, email address, company details, and billing information. We also collect invoice data you create and store in our system.</p>
                    </div>
                </div>
            </div>

            <!-- 2. How We Use Your Information -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">2</span>
                            <h4 class="fw-bold mb-0">How We Use Your Information</h4>
                        </div>
                        <p class="text-muted mb-0">We use your information to provide and improve our invoicing services, process payments, communicate with you about your account, send updates, and ensure compliance with legal obligations.</p>
                    </div>
                </div>
            </div>

            <!-- 3. Data Security -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">3</span>
                            <h4 class="fw-bold mb-0">Data Security</h4>
                        </div>
                        <p class="text-muted mb-0">We implement industry-standard security measures including encryption, secure socket layer technology (SSL), and regular security audits to protect your personal information from unauthorized access or disclosure.</p>
                    </div>
                </div>
            </div>

            <!-- 4. Cookies and Tracking -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">4</span>
                            <h4 class="fw-bold mb-0">Cookies and Tracking</h4>
                        </div>
                        <p class="text-muted mb-0">We use cookies and similar tracking technologies to enhance your experience, analyze usage patterns, and personalize content. You can control cookie settings through your browser preferences.</p>
                    </div>
                </div>
            </div>

            <!-- 5. Third-Party Services -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">5</span>
                            <h4 class="fw-bold mb-0">Third-Party Services</h4>
                        </div>
                        <p class="text-muted mb-0">We may integrate with third-party services for payment processing (like Stripe, PayPal) and analytics. These services have their own privacy policies, and we encourage you to review them.</p>
                    </div>
                </div>
            </div>

            <!-- 6. Data Retention -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">6</span>
                            <h4 class="fw-bold mb-0">Data Retention</h4>
                        </div>
                        <p class="text-muted mb-0">We retain your personal information and invoice data for as long as your account is active or as needed to provide services. You can request deletion of your data by contacting our support team.</p>
                    </div>
                </div>
            </div>

            <!-- 7. Your Rights -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">7</span>
                            <h4 class="fw-bold mb-0">Your Rights</h4>
                        </div>
                        <p class="text-muted mb-0">You have the right to access, correct, or delete your personal information. You can also object to or restrict certain processing of your data. Contact us to exercise these rights.</p>
                    </div>
                </div>
            </div>

            <!-- 8. Children's Privacy -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">8</span>
                            <h4 class="fw-bold mb-0">Children's Privacy</h4>
                        </div>
                        <p class="text-muted mb-0">Our services are not intended for individuals under the age of 18. We do not knowingly collect personal information from children. If we become aware of such data, we will take steps to delete it.</p>
                    </div>
                </div>
            </div>

            <!-- 9. International Data Transfers -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">9</span>
                            <h4 class="fw-bold mb-0">International Data Transfers</h4>
                        </div>
                        <p class="text-muted mb-0">Your information may be transferred to and processed in countries other than your own. We ensure appropriate safeguards are in place to protect your data in compliance with applicable laws.</p>
                    </div>
                </div>
            </div>

            <!-- 10. Changes to Privacy Policy -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">10</span>
                            <h4 class="fw-bold mb-0">Changes to Privacy Policy</h4>
                        </div>
                        <p class="text-muted mb-0">We may update this Privacy Policy from time to time. We will notify you of any significant changes by posting the new policy on this page with an updated effective date.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 bg-light">
                    <div class="card-body p-5 text-center">
                        <h4 class="fw-bold mb-3">Have Questions About Your Privacy?</h4>
                        <p class="text-muted mb-4">If you have any questions or concerns about our Privacy Policy or how we handle your data, please don't hesitate to contact our privacy team.</p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a href="{{ route('contact') }}" class="btn btn-primary">
                                <i class="fas fa-envelope me-2"></i>Contact Privacy Team
                            </a>
                            <a href="{{ route('terms') }}" class="btn btn-outline-primary">
                                <i class="fas fa-file-contract me-2"></i>Terms of Service
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Consent -->
        <div class="text-center mt-5">
            <p class="text-muted">
                <i class="fas fa-shield-alt text-primary me-2"></i>
                By using our Invoice System, you consent to our Privacy Policy and agree to its terms.
            </p>
        </div>


    </div>
</section>
@endsection

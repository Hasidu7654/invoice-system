@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- FAQ Card with Border (matching login/register) -->
            <div class="card border-primary shadow-sm mt-4" style="border-width: 2px !important;">
                <div class="card-header bg-primary text-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-question-circle me-2"></i>{{ __('Frequently Asked Questions') }}
                    </h5>
                </div>

                <div class="card-body p-4">
                    <!-- Header Text -->
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-primary">FAQ</h4>
                        <p class="text-muted">Find answers to the most common questions about our Invoice Management System</p>
                    </div>

                    <!-- Divider (matching login/register) -->
                    <div class="position-relative my-4">
                        <hr class="text-muted">
                        <span class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-muted small">Common Questions</span>
                    </div>

                    <!-- FAQ Accordion -->
                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ 1 -->
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed bg-light rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    <i class="fas fa-file-invoice text-primary me-3"></i>
                                    How do I create a new invoice?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body bg-white rounded-3 mt-1 p-4">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Step-by-Step Guide:</h6>
                                            <ol class="text-muted mb-0">
                                                <li>Log in to your account</li>
                                                <li>Click on "Invoices" from the main menu</li>
                                                <li>Click the "Create New Invoice" button</li>
                                                <li>Fill in client details, items, and amounts</li>
                                                <li>Click "Save" or "Generate Invoice"</li>
                                            </ol>
                                            <p class="text-muted mt-2 mb-0">
                                                <i class="fas fa-lightbulb text-warning me-1"></i>
                                                Tip: You can also use the quick create button from the dashboard.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed bg-light rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    <i class="fas fa-file-pdf text-primary me-3"></i>
                                    How do I download an invoice as PDF?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body bg-white rounded-3 mt-1 p-4">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Download PDF:</h6>
                                            <p class="text-muted">There are two ways to download PDF invoices:</p>
                                            <ul class="text-muted">
                                                <li><span class="fw-bold">From Invoices List:</span> Click the PDF icon next to any invoice</li>
                                                <li><span class="fw-bold">From Invoice View:</span> Open the invoice and click "Download PDF" button</li>
                                            </ul>
                                            <div class="alert alert-light border mt-2 p-2 small">
                                                <i class="fas fa-info-circle text-primary me-1"></i>
                                                PDF files include your company logo and all invoice details automatically.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed bg-light rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <i class="fas fa-users text-primary me-3"></i>
                                    How do I add multiple companies?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body bg-white rounded-3 mt-1 p-4">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Multi-Company Support:</h6>
                                            <p class="text-muted">Our system supports managing multiple companies under one account.</p>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="fw-bold mb-1">Steps to add a company:</p>
                                                    <ol class="text-muted small">
                                                        <li>Go to Settings</li>
                                                        <li>Click "Companies" tab</li>
                                                        <li>Click "Add New Company"</li>
                                                        <li>Enter company details</li>
                                                        <li>Save and switch between companies</li>
                                                    </ol>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="fw-bold mb-1">Benefits:</p>
                                                    <ul class="text-muted small">
                                                        <li>Separate invoices per company</li>
                                                        <li>Different logos and branding</li>
                                                        <li>Individual client lists</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed bg-light rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    <i class="fas fa-credit-card text-primary me-3"></i>
                                    How do I track payments?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body bg-white rounded-3 mt-1 p-4">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Payment Tracking Features:</h6>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>Status</th>
                                                            <th>Description</th>
                                                            <th>Color</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><span class="badge bg-warning">Pending</span></td>
                                                            <td>Invoice sent, payment not received</td>
                                                            <td>Yellow</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="badge bg-success">Paid</span></td>
                                                            <td>Payment received in full</td>
                                                            <td>Green</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="badge bg-danger">Overdue</span></td>
                                                            <td>Payment past due date</td>
                                                            <td>Red</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="badge bg-secondary">Partially Paid</span></td>
                                                            <td>Partial payment received</td>
                                                            <td>Gray</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p class="text-muted mt-2">
                                                <i class="fas fa-bell text-primary me-1"></i>
                                                You'll receive notifications when payments are received or become overdue.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 5 -->
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed bg-light rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    <i class="fas fa-shield-alt text-primary me-3"></i>
                                    Is my data secure?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                <div class="accordion-body bg-white rounded-3 mt-1 p-4">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-shield-alt text-primary fa-2x me-3"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-success">Yes! Your data is completely secure.</h6>
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <p class="fw-bold mb-2">Security Features:</p>
                                                    <ul class="text-muted small">
                                                        <li><i class="fas fa-lock text-primary me-2"></i>256-bit SSL Encryption</li>
                                                        <li><i class="fas fa-database text-primary me-2"></i>Daily automated backups</li>
                                                        <li><i class="fas fa-user-shield text-primary me-2"></i>Two-factor authentication</li>
                                                        <li><i class="fas fa-clock text-primary me-2"></i>24/7 security monitoring</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="alert alert-primary border-0 mt-3 p-2 small">
                                                <i class="fas fa-info-circle me-1"></i>
                                                We never share your data with third parties. Read our Privacy Policy for more details.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Still Have Questions -->
                    <div class="text-center mt-5 p-4 bg-light rounded-3">
                        <i class="fas fa-question-circle text-primary fa-3x mb-3"></i>
                        <h5 class="fw-bold">Still Have Questions?</h5>
                        <p class="text-muted mb-3">Can't find what you're looking for? Our support team is here to help.</p>
                        <a href="{{ route('contact') }}" class="btn btn-primary px-4">
                            <i class="fas fa-envelope me-2"></i>Contact Support
                        </a>
                    </div>
                </div>

                <!-- Footer with Help Links -->
                <div class="card-footer bg-light border-0 py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-headset me-1 text-primary"></i>
                                24/7 Customer Support Available
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <a href="{{ route('terms') }}" class="text-primary text-decoration-none small me-3">Terms</a>
                            <a href="{{ route('privacy') }}" class="text-primary text-decoration-none small me-3">Privacy</a>
                            <a href="{{ route('contact') }}" class="text-primary text-decoration-none small">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .accordion-button:not(.collapsed) {
        background-color: #e7f1ff;
        color: #0d6efd;
    }
    .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(13, 110, 253, 0.25);
    }
    .accordion-item {
        background-color: transparent;
    }
    .accordion-button {
        padding: 1rem 1.25rem;
        font-weight: 600;
    }
    .accordion-body {
        border-left: 3px solid #0d6efd;
    }
    .table th, .table td {
        padding: 0.5rem;
        font-size: 0.9rem;
    }
</style>
@endpush
@endsection

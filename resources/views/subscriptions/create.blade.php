@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Add New Subscription</h5>
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Pass config to JS --}}
                    <script>
                        const servicesConfig = @json($servicesConfig['services']);
                        const paymentMethods = @json($servicesConfig['payment_methods']);
                    </script>

                    <form action="{{ route('subscriptions.store') }}" method="POST">
                        @csrf
                        
                        {{-- Client Selection --}}
                        <div class="mb-4 bg-light p-3 rounded border">
                            <label for="client_id" class="form-label fw-bold">1. Select Client <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required onchange="updateClientDetails()">
                                    <option value="">Choose a client...</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" 
                                            data-email="{{ $client->email }}" 
                                            data-company="{{ $client->business_name ?? $client->name }}">
                                            {{ $client->name }} ({{ $client->company->name ?? 'No Company' }})
                                        </option>
                                    @endforeach
                                </select>
                                <a href="{{ route('clients.create') }}" class="btn btn-outline-primary" target="_blank">
                                    <i class="fas fa-plus"></i> Add New Client
                                </a>
                            </div>
                            @error('client_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        {{-- Details --}}
                        <h6 class="fw-bold mb-3">2. Service & Subscription Details</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="service_type" class="form-label">Service Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('service_type') is-invalid @enderror" id="service_type" name="service_type" required onchange="updateServiceDetails()">
                                    <option value="">-- Select Service --</option>
                                    @foreach($servicesConfig['services'] as $key => $service)
                                        <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="billing_cycle" class="form-label">Billing Cycle <span class="text-danger">*</span></label>
                                <select class="form-select @error('billing_cycle') is-invalid @enderror" id="billing_cycle" name="billing_cycle" required onchange="calculateDates()">
                                    <option value="">Select Cycle</option>
                                    <option value="Monthly">Monthly</option>
                                    <option value="Yearly">Yearly</option>
                                    <option value="One-time">One-time</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="invoice_number" class="form-label">Invoice Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="invoice_number" name="invoice_number" required readonly style="background-color: #e9ecef;">
                                <small class="text-muted">Auto-assigned based on client entity.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="domain_name" class="form-label">Domain Name (if applicable)</label>
                                <input type="text" class="form-control" id="domain_name" name="domain_name" placeholder="example.com">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                 <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                 <input type="date" class="form-control" id="start_date" name="start_date" required onchange="calculateDates()" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                 <label for="renewal_date" class="form-label">Next Renewal Date <span class="text-danger">*</span></label>
                                 <input type="date" class="form-control" id="renewal_date" name="renewal_date" required readonly style="background-color: #e9ecef;">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                 <label for="subscription_status" class="form-label">Status</label>
                                 <input type="text" class="form-control" id="subscription_status" name="subscription_status" value="Active" readonly style="background-color: #e9ecef;">
                            </div>
                            {{-- Hidden auto-filled fields --}}
                            <input type="hidden" id="email" name="email">
                            <input type="hidden" id="business_name" name="business_name">
                        </div>

                        <h6 class="fw-bold mb-3 mt-4">3. Payment & Financials</h6>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                 <label for="payment_method" class="form-label">Payment Method</label>
                                 <select class="form-select" id="payment_method" name="payment_method">
                                    <option value="">Select Method</option>
                                    @foreach($servicesConfig['payment_methods'] as $method)
                                        <option value="{{ $method }}">{{ $method }}</option>
                                    @endforeach
                                 </select>
                            </div>
                            <div class="col-md-4">
                                <label for="payment_date" class="form-label">Payment Date</label>
                                <input type="date" class="form-control" id="payment_date" name="payment_date" value="{{ date('Y-m-d') }}">
                            </div>
                             <div class="col-md-4">
                                <label for="profit" class="form-label">Profit (Auto-filled)</label>
                                <input type="number" step="0.01" class="form-control" id="profit" name="profit" placeholder="0.00" readonly style="background-color: #e9ecef;">
                            </div>
                        </div>

                        <div class="row mb-3 bg-white border p-3 rounded mx-1">
                            <div class="col-md-4">
                                <label for="fee_amount" class="form-label fw-bold">Total Fee</label>
                                <input type="number" step="0.01" class="form-control fw-bold" id="fee_amount" name="fee_amount" value="0.00" readonly>
                                <small class="text-muted">Pre-configured based on service</small>
                            </div>
                            <div class="col-md-4">
                                <label for="paid_amount" class="form-label fw-bold text-success">Paid Amount</label>
                                <input type="number" step="0.01" class="form-control border-success" id="paid_amount" name="paid_amount" placeholder="0.00" oninput="calculateRemaining()">
                            </div>
                            <div class="col-md-4">
                                <label for="remaining_amount" class="form-label fw-bold text-danger">Remaining Amount</label>
                                <input type="number" step="0.01" class="form-control border-danger text-danger fw-bold" id="remaining_amount" value="0.00" readonly>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-1"></i> Add Subscription
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateClientDetails() {
        const select = document.getElementById('client_id');
        const clientId = select.value;
        
        if (clientId) {
            fetch(`/api/clients/${clientId}/details`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('email').value = data.email || '';
                    document.getElementById('business_name').value = data.business_name || '';
                    if(data.next_invoice_number) {
                         document.getElementById('invoice_number').value = data.next_invoice_number;
                    }
                })
                .catch(error => console.error('Error fetching client details:', error));
        } else {
            document.getElementById('email').value = '';
            document.getElementById('business_name').value = '';
            document.getElementById('invoice_number').value = '';
        }
    }

    function updateServiceDetails() {
        const type = document.getElementById('service_type').value;
        const service = servicesConfig[type];

        if (service) {
            document.getElementById('profit').value = service.default_profit.toFixed(2);
            document.getElementById('fee_amount').value = service.default_fee.toFixed(2);
            calculateRemaining();

            const cycleSelect = document.getElementById('billing_cycle');
            // Reset options but keep "Select Cycle"
            cycleSelect.innerHTML = '<option value="">Select Cycle</option>';
            
            if(service.billing_cycles && service.billing_cycles.length > 0) {
                 service.billing_cycles.forEach(cycle => {
                    const opt = document.createElement('option');
                    opt.value = cycle;
                    opt.text = cycle;
                    cycleSelect.appendChild(opt);
                });
                // Auto-select first option
                cycleSelect.value = service.billing_cycles[0];
            } else {
                // Fallback defaults
                 ['Monthly', 'Yearly', 'One-time'].forEach(cycle => {
                    const opt = document.createElement('option');
                    opt.value = cycle;
                    opt.text = cycle;
                    cycleSelect.appendChild(opt);
                });
            }
            calculateDates();
        }
    }

    function calculateDates() {
        const startDateStr = document.getElementById('start_date').value;
        const cycle = document.getElementById('billing_cycle').value;
        
        if (startDateStr && cycle) {
            const startDate = new Date(startDateStr);
            let renewalDate = new Date(startDate); // Copy date

            if (cycle === 'Monthly') {
                renewalDate.setMonth(renewalDate.getMonth() + 1);
            } else if (cycle === 'Yearly') {
                renewalDate.setFullYear(renewalDate.getFullYear() + 1);
            } else if (cycle === 'Bi-yearly') {
                renewalDate.setFullYear(renewalDate.getFullYear() + 2);
            } else if (cycle === 'One-time') {
                // Set to 100 years later or clear it. 
                // Since field is required, we prefer a distant future date or just same date + 1 day?
                // Let's set it to same date + 10 years to signify 'forever'
                renewalDate.setFullYear(renewalDate.getFullYear() + 10);
            }

            // Format to YYYY-MM-DD
            const yyyy = renewalDate.getFullYear();
            const mm = String(renewalDate.getMonth() + 1).padStart(2, '0');
            const dd = String(renewalDate.getDate()).padStart(2, '0');
            document.getElementById('renewal_date').value = `${yyyy}-${mm}-${dd}`;
        }
    }

    function calculateRemaining() {
        const fee = parseFloat(document.getElementById('fee_amount').value) || 0;
        const paid = parseFloat(document.getElementById('paid_amount').value) || 0;
        const remaining = fee - paid;
        const remainingInput = document.getElementById('remaining_amount');
        remainingInput.value = remaining.toFixed(2);
        
        if(remaining > 0) {
            remainingInput.classList.add('is-invalid'); // Visual cue (red border)
            remainingInput.classList.remove('is-valid');
        } else {
             remainingInput.classList.remove('is-invalid');
             remainingInput.classList.add('is-valid');
        }
    }
</script>
@endsection

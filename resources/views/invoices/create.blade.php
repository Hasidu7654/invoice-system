@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Create Invoice</h2>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <form action="{{ route('invoices.store') }}" method="POST" id="invoiceForm">
        @csrf
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-header">General Info</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="company_id" class="form-label">From Company <span class="text-danger">*</span></label>
                            <select class="form-select @error('company_id') is-invalid @enderror" id="company_id" name="company_id" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                            </select>
                            @error('company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="client_id" class="form-label">To Client <span class="text-danger">*</span></label>
                            <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                                @endforeach
                            </select>
                             @error('client_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                 <div class="card h-100">
                    <div class="card-header">Dates & Details</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="issue_date" class="form-label">Issue Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('issue_date') is-invalid @enderror" id="issue_date" name="issue_date" value="{{ old('issue_date', date('Y-m-d')) }}" required>
                             @error('issue_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Due Date</label>
                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date') }}">
                             @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="Project_Name" class="form-label">Project Name</label>
                            <input type="text" class="form-control" id="Project_Name" name="Project_Name" value="{{ old('Project_Name') }}">
                        </div>
                    </div>
                </div>
            </div>
            
             <div class="col-md-4 mb-3">
                 <div class="card h-100">
                    <div class="card-header">Settings</div>
                    <div class="card-body">
                        <div class="mb-3">
                             <label for="currency" class="form-label">Currency</label>
                            <select class="form-select" id="currency" name="currency">
                                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                <option value="LKR" {{ old('currency') == 'LKR' ? 'selected' : '' }}>LKR (Rs)</option>
                            </select>
                        </div>
                         <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_locked" name="is_locked" value="1" {{ old('is_locked') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_locked">
                                Lock this invoice (prevent editing)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Items</span>
                <button type="button" class="btn btn-sm btn-success" id="addItemBtn"><i class="fas fa-plus"></i> Add Item</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0" id="itemsTable">
                        <thead class="bg-light">
                            <tr>
                                <th width="30%">Item</th>
                                <th>Description</th>
                                <th width="10%">Qty</th>
                                <th width="15%">Price</th>
                                <th width="15%">Total</th>
                                <th width="5%"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody">
                            {{-- JS will populate this --}}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end fw-bold">Tax</td>
                                <td>
                                    <input type="number" step="0.01" class="form-control text-end" id="tax" name="tax" value="{{ old('tax', 0) }}">
                                </td>
                                <td></td>
                            </tr>
                             <tr>
                                <td colspan="4" class="text-end fw-bold">Discount (%)</td>
                                <td>
                                    <input type="number" step="0.01" class="form-control text-end" id="discount" name="discount" value="{{ old('discount', 0) }}">
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end fw-bold display-6" style="font-size: 1.2rem;">Grand Total</td>
                                <td class="text-end fw-bold" id="grandTotal" style="font-size: 1.2rem;">0.00</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Notes</div>
            <div class="card-body">
                <textarea class="form-control" name="notes" rows="3">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-lg btn-primary">Create Invoice</button>
        </div>
    </form>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        $('textarea[name="notes"]').summernote({
            placeholder: 'Invoice Notes...',
            tabsize: 2,
            height: 150,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Auto-fill company details
        $('#company_id').on('change', function() {
            var companyId = $(this).val();
            if(companyId) {
               $.ajax({
                    url: '/api/companies/' + companyId + '/details',
                    type: 'GET',
                    success: function(data) {
                        if(data.default_notes) {
                            $('textarea[name="notes"]').summernote('code', data.default_notes);
                        }
                        // If you have fields for terms/payment details in the form, fill them here too.
                        // Currently only notes is visible in the form logic shown, but placeholders exist in DB.
                    },
                    error: function(err) {
                        console.error('Error fetching company details', err);
                    }
               });
            }
        });

        // Add Item Logic
        let itemIndex = {{ old('items') ? count(old('items')) : 1 }}; // Correct starting index

        window.addItem = function(data = {}) {
            const body = document.getElementById('itemsBody');
            const row = document.createElement('tr');
            
            const item = data.Item || '';
            const description = data.description || '';
            const quantity = data.quantity || 1;
            const price = data.unit_price || 0;
            
            row.innerHTML = `
                <td>
                    <input type="text" class="form-control" name="items[${itemIndex}][Item]" value="${item}" required placeholder="Item name">
                </td>
                <td>
                    <input type="text" class="form-control" name="items[${itemIndex}][description]" value="${description}" placeholder="Description">
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control qty-input" name="items[${itemIndex}][quantity]" value="${quantity}" required oninput="calculateRow(this)">
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control price-input" name="items[${itemIndex}][unit_price]" value="${price}" required oninput="calculateRow(this)">
                </td>
                <td class="text-end row-total">
                    0.00
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-row"><i class="fas fa-times"></i></button>
                </td>
            `;

            body.appendChild(row);
            
            row.querySelector('.remove-row').addEventListener('click', function() {
                if(document.querySelectorAll('#itemsBody tr').length > 1) {
                    row.remove();
                    calculateTotals();
                } else {
                    alert('At least one item is required.');
                }
            });

            const qtyInput = row.querySelector('.qty-input');
            calculateRow(qtyInput);
            
            itemIndex++;
        }

        window.calculateRow = function(input) {
            const row = input.closest('tr');
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const total = qty * price;
            row.querySelector('.row-total').textContent = total.toFixed(2);
            calculateTotals();
        }

        window.calculateTotals = function() {
            let subtotal = 0;
            document.querySelectorAll('.row-total').forEach(el => {
                subtotal += parseFloat(el.textContent) || 0;
            });

            const tax = parseFloat(document.getElementById('tax').value) || 0;
            const discountPercent = parseFloat(document.getElementById('discount').value) || 0;
            
            // Discount is a percentage
            const discountAmount = (subtotal * discountPercent) / 100;

            const grandTotal = subtotal + tax - discountAmount;
            
            document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
        }

        document.getElementById('addItemBtn').addEventListener('click', () => addItem());
        document.getElementById('tax').addEventListener('input', calculateTotals);
        document.getElementById('discount').addEventListener('input', calculateTotals);

        // Pre-load items
        @if(old('items'))
            @foreach(old('items') as $item)
                addItem(@json($item));
            @endforeach
        @else
           // addItem(); // Handled by simple initial call if empty
           if(document.querySelectorAll('#itemsBody tr').length === 0) {
               addItem();
           }
        @endif
    });
</script>
@endpush
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Record Payment for Invoice #{{ $invoice->invoice_number }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('payments.store', $invoice) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $invoice->currency }}</span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                    id="amount" name="amount" step="0.01" 
                                    value="{{ old('amount', $invoice->outstanding_amount) }}" required>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Outstanding Balance: {{ $invoice->currency }} {{ number_format($invoice->outstanding_amount, 2) }}</div>
                        </div>

                        <div class="mb-3">
                            <label for="method" class="form-label">Payment Method</label>
                            <select class="form-select @error('method') is-invalid @enderror" id="method" name="method" required>
                                <option value="">Select Method</option>
                                <option value="Bank Transfer" {{ old('method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="Credit Card" {{ old('method') == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                                <option value="PayPal" {{ old('method') == 'PayPal' ? 'selected' : '' }}>PayPal</option>
                                <option value="Cash" {{ old('method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Check" {{ old('method') == 'Check' ? 'selected' : '' }}>Check</option>
                                <option value="Other" {{ old('method') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paid_at" class="form-label">Payment Date</label>
                            <input type="date" class="form-control @error('paid_at') is-invalid @enderror" 
                                id="paid_at" name="paid_at" 
                                value="{{ old('paid_at', date('Y-m-d')) }}" required>
                            @error('paid_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Record Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app') 

@section('sales')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-lg-8">
            <div class="card iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Product List</h4>
                    <div class="input-group" style="max-width: 300px;">
                        <input type="text" class="form-control" id="search-product" placeholder="Search product...">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="product-list">
                        @forelse($products as $product)
                            <div class="col-6 col-md-4 col-lg-3 mb-3 product-item"
                                data-name="{{ strtolower($product->name) }}">
                                <div class="iq-product card product-card text-center border h-100"
                                    data-id="{{ $product->id }}"
                                    data-price="{{ $product->productUnits->first()->price_before_discount ?? 0 }}">
                                    <div class="card-body p-2 d-flex flex-column">
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}"
                                                    class="img-fluid rounded mb-2 product-image"
                                                    style="height: 100px; object-fit: cover;">
                                        <h6 class="mb-1 product-name">{{ $product->name }}</h6>
    
                                    @if($product->description)
                                        <p class="mb-1 text-muted" style="font-size: 0.75rem; line-height: 1.2; max-height: 3.6em; overflow: hidden;">
                                            {{ $product->description }}
                                        </p>
                                    @endif

                                <div class="mt-auto">
                                    <span class="text-success fw-bold product-price">
                                        Rp {{ number_format($product->productUnits->first()->price_before_discount ?? 0, 0, ',', '.') }}
                                    </span>
                                        @php
                                            $stock = $product->base_stock ?? 0;
                                            $unit = $product->unit->name ?? '';
                                            $badgeClass = $stock <= 5 ? 'bg-danger' : ($stock <= 10 ? 'bg-warning text-dark' : 'bg-success');
                                        @endphp
                                        <div class="text-muted small">
                                            Stock: <span class="badge {{ $badgeClass }}">{{ $stock }}</span> {{ $unit }}
                                        </div>
                                    </div>
                                        <button class="btn btn-sm btn-primary mt-2 add-to-cart">
                                            <i class="bi bi-cart-plus"></i> Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted">
                                <em>No products available.</em>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

       <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 small">Shopping Cart</h5>
                <button class="btn btn-sm btn-outline-danger" id="clear-cart">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        <div class="card-body d-flex flex-column p-2">
            <div id="cart-list" class="flex-grow-1 overflow-auto mb-2" style="max-height:400px;"></div>
            <hr class="my-1">

            <div class="small">
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal</span>
                    <span id="cart-subtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1 align-items-center">
                    <span>Discount (%)</span>
                    <input type="number" class="form-control form-control-sm w-25 text-end" id="discount" min="0" max="100" value="0">
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Total Discount</span>
                    <span id="discount-amount">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between fw-bold border-top pt-1 mb-1">
                    <span>Total</span>
                    <span id="cart-total">Rp 0</span>
                </div>
                <div class="input-group input-group-sm mb-1">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="payment" min="0" placeholder="Payment">
                </div>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Change</span>
                    <span id="change">Rp 0</span>
                </div>
            </div>

            <button class="btn btn-primary btn-sm mt-2 w-100" id="checkout-btn" disabled>
                <i class="bi bi-cart-check"></i> Process Payment
            </button>
        </div>
    </div>

    <template id="cart-item-template">
        <div class="cart-item d-flex align-items-center mb-2 p-2 border rounded" data-index="${index}">
            <img src="${item.image}" alt="${item.name}" class="cart-item-image img-thumbnail me-2" 
                style="width:50px; height:50px; object-fit:cover;">
        <div class="flex-grow-1 d-flex flex-column me-2">
            <span class="cart-item-name fw-bold" style="font-size:0.85rem;">${item.name}</span>
            <span class="cart-item-desc text-muted" style="font-size:0.75rem;">${item.description}</span>
        </div>
        <div class="d-flex flex-column align-items-end" style="min-width:110px;">
            <div class="btn-group btn-group-sm mb-1" role="group">
                <button class="btn btn-outline-secondary btn-decrease">-</button>
                <button class="btn btn-outline-light" disabled style="width:30px;">${item.quantity}</button>
                <button class="btn btn-outline-secondary btn-increase">+</button>
            </div>
                <span class="cart-item-price fw-bold">Rp ${subtotal.toLocaleString('id-ID')}</span>
            </div>

            <button class="btn btn-sm btn-outline-danger ms-2 btn-remove-item">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </template>
</div>

<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="checkoutModalLabel">Payment Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="checkout-form">
                    <div class="mb-3">
                        <label for="customer_id" class="form-label fw-bold">Customer</label>
                        <select id="customer_id" class="form-select">
                            <option value="">General</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="cash_id" class="form-label">Cash Account</label>
                        <select class="form-select" id="cash_id" name="cash_id" required>
                            @foreach($cashList as $cash)
                                <option value="{{ $cash->id }}">{{ $cash->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="type_payment" class="form-label">Payment Method</label>
                        <select class="form-select" id="type_payment" name="type_payment">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="card">Card</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment Summary</label>
                        <table class="table table-sm">
                            <tr><td>Subtotal:</td><td class="text-end" id="summary-subtotal">Rp 0</td></tr>
                            <tr><td>Discount:</td><td class="text-end" id="summary-discount">Rp 0</td></tr>
                            <tr><td>Total:</td><td class="text-end" id="summary-total">Rp 0</td></tr>
                            <tr><td>Paid:</td><td class="text-end" id="summary-payment">Rp 0</td></tr>
                            <tr><td>Change:</td><td class="text-end" id="summary-change">Rp 0</td></tr>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" id="confirm-checkout">Confirm</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="receiptModalLabel">Purchase Receipt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="receipt-content">
                </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary" id="print-receipt">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="{{ asset('js/sales.js') }}"></script>
@endpush

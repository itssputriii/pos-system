@extends('layouts.app')

@section('purchase')
<div class="container-fluid py-3">
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div class="header-title">
                <h4 class="card-title">Purchase</h4>
            </div>
            <button class="btn btn-primary btn-sm" id="btn-add">
                <i class="fa fa-plus me-1"></i> Add Purchase
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="purchases-table" class="table align-middle table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Date</th>
                            <th>Purchase Number</th>
                            <th>Supplier</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment Type</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="purchaseModal" tabindex="-1" aria-labelledby="purchaseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="purchaseForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="purchaseModalLabel">Add Purchase</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" id="purchase_id" name="purchase_id">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Purchase Date</label>
                                <input type="date" name="purchase_date" id="purchase_date" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Purchase Number</label>
                                <input type="text" name="purchase_number" id="purchase_number" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Supplier</label>
                                <select name="supplier_id" id="supplier_id" class="form-select form-select-sm" required>
                                    <option value="">-- Select Supplier --</option>
                                    @foreach(App\Models\Supplier::all() as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Total Cost</label>
                                <input type="number" name="total_cost" id="total_cost" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" id="status" class="form-select form-select-sm">
                                    <option value="Completed">Completed</option>
                                    <option value="Pending">Pending</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Type</label>
                                <select name="type_payment" id="type_payment" class="form-select form-select-sm">
                                    <option value="Cash">Cash</option>
                                    <option value="Transfer">Transfer</option>
                                    <option value="Credit">Credit</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control form-control-sm" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" id="btn-save" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/purchase.js') }}"></script>
@endpush

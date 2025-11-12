@extends('layouts.app')

@section('adjusment')
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
               <h4 class="card-title">Adjustment List</h4>
               <button class="btn btn-primary" id="addAdjustmentBtn">
                    <i class="fa fa-plus"></i> Add Adjustment
                </button>
            </div>
            <div class="card-body">
               <div class="table-responsive">
                  <table id="datatable" class="table table-striped" data-url="{{ route('adjustments.data') }}">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Adjustment Number</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Description</th>
                            <th>Warehouse</th>      
                            <th>Action</th>
                        </tr>
                    </thead>
                     <tbody></tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="modal fade" id="adjustmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="adjustmentForm">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Adjustment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="adjustment_id">

                    <div class="mb-3">
                        <label>Adjustment Number</label>
                        <input type="text" name="adjustment_number" class="form-control" required>
                        <div class="invalid-feedback"></div>
                        <small class="text-muted">Example: ADJ-001</small>
                    </div>

                    <div class="mb-3">
                        <label>Adjustment Date</label>
                        <input type="date" name="adjustment_date" class="form-control" required>
                        <div class="invalid-feedback"></div>
                        <small class="text-muted">Example: 2025-10-16</small>
                    </div>

                    <div class="mb-3">
                        <label>Total</label>
                        <input type="number" name="total" class="form-control" required>
                        <div class="invalid-feedback"></div>
                        <small class="text-muted">Example: 10000</small>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                        <div class="invalid-feedback"></div>
                        <small class="text-muted">Example: Adjustment due to damaged stock</small>
                    </div>

                    <div class="mb-3">
                        <label>Warehouse</label>
                        <select name="warehouse_id" class="form-control" required>
                            @foreach(App\Models\Warehouse::all() as $g)
                                <option value="{{ $g->id }}" {{ $g->name == 'Gudang Utama' ? 'selected' : '' }}>
                                    {{ $g->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                            <small class="text-muted">Pilih gudang tempat penyesuaian stok</small>
                    </div>

                    <div class="mb-3">
                        <label>Product</label>
                        <table class="table table-bordered" id="productsTable">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th><button type="button" id="addRow" class="btn btn-sm btn-primary">+</button></th>
                            </tr>
                        </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <i class="fa fa-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const productsData = @json($products);
</script>
<script src="{{ asset('js/adjustment.js') }}"></script>
@endpush

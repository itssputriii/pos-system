@extends('layouts.app')

@section('opname')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title">Stock Opname Data</h4>
                    </div>
                    <button class="btn btn-primary" id="addOpnameBtn">
                        <i class="fa fa-plus"></i> Add Opname
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped" data-url="{{ route('opname.data') }}">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Opname Number</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Warehouse</th>   
                                    <th>Detail Count</th>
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

<div class="modal fade" id="opnameModal" tabindex="-1" aria-labelledby="opnameModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="opnameForm">
                @csrf
                <input type="hidden" id="opname_id" name="id">
                <div class="modal-header">
                    <h5 class="modal-title" id="opnameModalLabel">Add Stock Opname</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="opname_date" class="form-label">Opname Date</label>
                        <input type="date" class="form-control" id="opname_date" name="opname_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="warehouse_id" class="form-label">Warehouse</label>
                        <select id="warehouse_id" name="warehouse_id" class="form-select" required>
                            <option value="">-- Pilih Gudang --</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="border p-3 rounded">
                        <h6 class="mb-3">Product Details</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle" id="detailTable">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th style="width:25%;">Product</th>
                                            <th style="width:15%;">System Stock</th>
                                            <th style="width:15%;">Physical Stock</th>
                                            <th style="width:40%;">Note</th>
                                            <th style="width:5%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        <div class="text-end mt-2">
                            <button type="button" class="btn btn-sm btn-primary" id="addDetailRow">
                                <i class="fa fa-plus"></i> Add Row
                            </button>
                        </div>
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveOpnameBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="loadingSpinner"></span>
                        <span id="btnText">
                          <i class="fa fa-save"></i> Save
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script>
    const products = @json($products);
    const warehouses = @json($warehouses);
</script>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/opname.js') }}"></script>
@endpush

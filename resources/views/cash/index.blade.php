@extends('layouts.app')

@section('cash')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
               <h4 class="card-title">Cash List</h4>
               <button class="btn btn-primary" id="addCashBtn">
                  <i class="fa fa-plus"></i> Add Cash
               </button>
            </div>
            <div class="card-body">
               <div class="table-responsive">
                  <table id="cashTable" class="table table-striped" data-url="{{ route('cash.data') }}">
                     <thead>
                        <tr>
                           <th>No</th>
                           <th>Cash Name</th>
                           <th>Initial Balance</th>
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

<div class="modal fade" id="cashModal" tabindex="-1" aria-labelledby="cashModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="cashForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cashModalLabel">Add/Edit Cash</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="cash_id" id="cash_id">

          <div class="mb-3">
            <label for="name" class="form-label">Cash Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
            <div class="invalid-feedback" id="name_feedback"></div>
          </div>

          <div class="mb-3">
            <label for="amount" class="form-label">Initial Balance</label>
            <input type="number" class="form-control" id="amount" name="amount" required>
            <div class="invalid-feedback" id="amount_feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="saveBtn">
            <i class="fa fa-save"></i> Save
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/cash.js') }}"></script>
@endpush

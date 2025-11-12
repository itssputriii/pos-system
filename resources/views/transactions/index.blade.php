@extends('layouts.app')

@section('transaction')
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between">
               <div class="header-title">
                  <h4 class="card-title">Transaction</h4>
               </div>
               <button class="btn btn-primary" id="addTransactionBtn">
                    <i class="fa fa-plus"></i> Add Transaction
                </button>
            </div>
            <div class="card-body">
               <div class="table-responsive">
                  <table id="datatable" class="table table-striped" data-url="{{ route('transactions.data') }}">
                     <thead>
                        <tr>
                           <th>No</th>
                           <th>Date</th>
                           <th>Category</th>
                           <th>Cash</th>
                           <th>Name</th>
                           <th>Amount</th>
                           <th>Description</th>
                           <th>Image</th>
                           <th>Actions</th>
                        </tr>
                     </thead>
                     <tbody></tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>

   <!-- Modal -->
   <div class="modal fade" id="transactionModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
         <div class="modal-content">
            <form id="transactionForm">
               @csrf
               <div class="modal-header">
                  <h5 class="modal-title">Add Transaction</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
               </div>
               <div class="modal-body">
                  <div class="mb-3">
                     <label>Date</label>
                     <input type="date" name="date" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label>Category</label>
                     <select name="transaction_category_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <div class="mb-3">
                     <label>Cash</label>
                     <select name="cash_id" class="form-control" required>
                        <option value="">-- Select Cash --</option>
                        @foreach($cashList as $cash)
                            <option value="{{ $cash->id }}">{{ $cash->name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <div class="mb-3">
                     <label>Name</label>
                     <input type="text" name="name" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label>Amount</label>
                     <input type="number" name="amount" class="form-control" required>
                  </div>
                  <div class="mb-3">
                     <label>Description</label>
                     <textarea name="description" class="form-control"></textarea>
                  </div>
                  <div class="mb-3">
                     <label for="image" class="form-label">Upload Image</label>
                     <input type="file" name="image" class="form-control" accept="image/*">
                     <div class="mt-2 text-center">
                        <img id="imagePreview" src="" alt="Preview Gambar" class="img-fluid rounded" style="max-height: 150px; display: none; border: 1px solid #ccc; padding: 4px;">
                     </div>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" id="saveBtn">
                     <span class="spinner-border spinner-border-sm d-none" id="loading"></span>
                     <i class="fa fa-save"></i> Save
                  </button>
               </div>
            </form>
         </div>
      </div>
   </div>
 
   <div class="modal fade" id="viewTransactionModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Date:</strong> <span id="viewDate"></span></li>
                            <li class="list-group-item"><strong>Category:</strong> <span id="viewCategory"></span></li>
                            <li class="list-group-item"><strong>Cash:</strong> <span id="viewCash"></span></li>
                            <li class="list-group-item"><strong>Name:</strong> <span id="viewName"></span></li>
                            <li class="list-group-item"><strong>Amount:</strong> <span id="viewAmount"></span></li>
                            <li class="list-group-item"><strong>Description:</strong> <span id="viewDescription"></span></li>
                        </ul>
                    </div>
                    <div class="col-md-5 text-center">
                        <img id="viewImage" src="" alt="Transaction Image" class="img-fluid rounded border" style="max-height: 250px;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
      </div>
   </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/transactions.js') }}"></script>
@endpush
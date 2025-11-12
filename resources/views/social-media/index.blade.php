@extends('layouts.app')

@section('sosialmedia')
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-xl-12 col-lg-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between">
               <div class="header-title">
                  <h4 class="card-title">Social Media</h4>
               </div>
               <button class="btn btn-primary btn-sm" id="btnAdd" data-bs-toggle="modal" data-bs-target="#socialMediaModal">
                 <i class="fa fa-plus"></i> Add Social Media
               </button>
            </div>
            <div class="card-body">
               <div class="table-responsive">
                  <table id="socialMediaTable" class="table table-striped">
                     <thead>
                        <tr>
                           <th>ID</th>
                           <th>Profile</th>
                           <th>Name</th>
                           <th>Description</th>
                           <th>Link</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($socialMedias as $sm)
                        <tr>
                           <td>{{ $sm->id }}</td>
                           <td>{{ $sm->profile->profile_name }}</td>
                           <td>{{ $sm->name }}</td>
                           <td>{{ $sm->description }}</td>
                           <td><a href="{{ $sm->link }}" target="_blank">{{ $sm->link }}</a></td>
                           <td>
                              <button class="btn btn-sm btn-primary btnEdit" data-id="{{ $sm->id }}">
                                 <i class="fa fa-edit"></i>
                              </button>
                              <button class="btn btn-sm btn-danger btnDelete" data-id="{{ $sm->id }}">
                                 <i class="fa fa-trash"></i>
                              </button>
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="modal fade" id="socialMediaModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <form id="socialMediaForm">
            @csrf
            <input type="hidden" id="social_media_id" name="social_media_id">
            <div class="modal-header">
               <h5 class="modal-title" id="modalTitle">Social Media</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
               <div class="mb-3">
                  <label for="profile_id" class="form-label">Profile</label>
                  <select name="profile_id" id="profile_id" class="form-control">
                     @foreach($profiles as $profile)
                     <option value="{{ $profile->id }}">{{ $profile->profile_name }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="name" name="name">
               </div>
               <div class="mb-3">
                  <label for="description" class="form-label">Description</label>
                  <textarea class="form-control" id="description" name="description"></textarea>
               </div>
               <div class="mb-3">
                  <label for="link" class="form-label">Link</label>
                  <input type="text" class="form-control" id="link" name="link">
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
               <button type="submit" class="btn btn-primary" id="saveBtn">
                  <span id="saveBtnText">
                    <i class="fa fa-save"></i> Save
                  </span>
                  <span id="saveBtnLoading" class="spinner-border spinner-border-sm d-none"></span>
               </button>
            </div>
         </form>
      </div>
   </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/social-media.js') }}"></script>
@endpush
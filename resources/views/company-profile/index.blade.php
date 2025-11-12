@extends('layouts.app')

@section('profile')
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between">
               <div class="header-title">
                  <h4 class="card-title">Company Profile</h4>
               </div>
            </div>
            <div class="card-body">
               <form id="profileForm" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="profile_id" id="profile_id" value="{{ $profile->id }}">
                  <div class="row g-3">

                     <div class="col-md-6">
                        <label class="form-label" for="profile_name">Name Profile</label>
                        <input type="text" class="form-control" id="profile_name" name="profile_name" value="{{ $profile->profile_name }}">
                     </div>

                     <div class="col-md-6">
                        <label class="form-label" for="alias">Alias</label>
                        <input type="text" class="form-control" id="alias" name="alias" value="{{ $profile->alias }}">
                     </div>

                     <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $profile->email }}">
                     </div>

                     <div class="col-md-6">
                        <label class="form-label" for="phone_number">Telepon</label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ $profile->phone_number }}">
                     </div>

                     <div class="col-md-6">
                        <label class="form-label" for="whatsapp_number">WhatsApp</label>
                        <input type="text" class="form-control" id="whatsapp_number" name="whatsapp_number" value="{{ $profile->whatsapp_number }}">
                     </div>

                     <div class="col-md-6">
                        <label class="form-label" for="website">Website</label>
                        <input type="text" class="form-control" id="website" name="website" value="{{ $profile->website }}">
                     </div>

                     <div class="col-md-12">
                        <label class="form-label" for="address">Alamat</label>
                        <textarea class="form-control" id="address" name="address">{{ $profile->address }}</textarea>
                     </div>

                     <div class="col-md-6">
                        <label class="form-label" for="theme_color">Theme Color</label>
                        <input type="text" class="form-control" id="theme_color" name="theme_color" value="{{ $profile->theme_color }}">
                     </div>

                     @php
                        $images = ['logo','logo_dark','favicon','banner','login_background'];
                     @endphp

                     @foreach($images as $img)
                     <div class="col-md-6">
                        <label class="form-label" for="{{ $img }}">{{ ucfirst(str_replace('_',' ',$img)) }}</label>
                        <input type="file" class="form-control mb-2" id="{{ $img }}" name="{{ $img }}" accept="image/*">
                        @if($profile->$img)
                           <img id="{{ $img }}Preview" src="{{ asset('storage/' . $profile->$img) }}" style="max-width: 150px; max-height: 150px; object-fit: contain; border:1px solid #ddd; padding:5px; border-radius:5px;">
                        @else
                           <img id="{{ $img }}Preview" class="d-none" style="max-width: 150px; max-height: 150px; object-fit: contain; border:1px solid #ddd; padding:5px; border-radius:5px;">
                        @endif
                     </div>
                     @endforeach

                  </div>

                  <div class="mt-4">
                     <button type="submit" class="btn btn-primary" id="saveBtn">
                        <span id="saveBtnText">
                           <i class="fa fa-save"></i>  Save
                        </span>
                        <span id="saveBtnLoading" class="spinner-border spinner-border-sm d-none" role="status"></span>
                     </button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/company-profile.js') }}"></script>
@endpush
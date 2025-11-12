{{-- @extends('layouts.app')

@section('dashboard.admin')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="row row-cols-1">
                <div class="overflow-hidden d-slider1">
                    <ul class="p-0 m-0 mb-2 swiper-wrapper list-inline">

                        <li class="swiper-slide card card-slide">
                            <div class="card-body">
                                <div class="progress-widget text-center">
                                    <p class="mb-2">Total Users</p>
                                    <h4 class="counter" id="totalUsers">0</h4>
                                </div>
                            </div>
                        </li>

                        <li class="swiper-slide card card-slide">
                            <div class="card-body">
                                <div class="progress-widget text-center">
                                    <p class="mb-2">Total Products</p>
                                    <h4 class="counter" id="totalProducts">0</h4>
                                </div>
                            </div>
                        </li>

                        <li class="swiper-slide card card-slide">
                            <div class="card-body">
                                <div class="progress-widget text-center">
                                    <p class="mb-2">Today's Sales</p>
                                    <h4 class="counter" id="totalSalesToday">Rp 0</h4>
                                </div>
                            </div>
                        </li>

                        <li class="swiper-slide card card-slide">
                            <div class="card-body">
                                <div class="progress-widget text-center">
                                    <p class="mb-2">Purchases This Month</p>
                                    <h4 class="counter" id="totalPurchasesThisMonth">Rp 0</h4>
                                </div>
                            </div>
                        </li>

                        <li class="swiper-slide card card-slide">
                            <div class="card-body">
                                <div class="progress-widget text-center">
                                    <p class="mb-2">Net Cash</p>
                                    <h4 class="counter" id="netCash">Rp 0</h4>
                                </div>
                            </div>
                        </li>

                        <li class="swiper-slide card card-slide">
                            <div class="card-body">
                                <div class="progress-widget text-center">
                                    <p class="mb-2">Customers / Suppliers</p>
                                    <h4 class="counter" id="custSupp">0 / 0</h4>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Grafik --}}
        <div class="col-md-12 col-lg-12 mt-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Sales & Purchases Overview</h4>
                </div>
                <div class="card-body">
                    <canvas id="chartSummary"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/admin/dashboard.js') }}"></script>
@endpush --}}
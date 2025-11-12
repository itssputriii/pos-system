{{-- @extends('layouts.app')

@section('dashboard.kasir')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <!-- Statistik -->
        <div class="col-md-12 col-lg-12">
            <div class="row row-cols-1">
                <div class="overflow-hidden d-slider1">
                    <ul class="p-0 m-0 mb-2 swiper-wrapper list-inline">

                        <li class="swiper-slide card card-slide">
                            <div class="card-body text-center">
                                <p>Total Transaksi Hari Ini</p>
                                <h4 class="counter" id="totalSalesToday">0</h4>
                            </div>
                        </li>

                        <li class="swiper-slide card card-slide">
                            <div class="card-body text-center">
                                <p>Total Pendapatan Hari Ini</p>
                                <h4 class="counter" id="totalRevenueToday">Rp 0</h4>
                            </div>
                        </li>

                        <li class="swiper-slide card card-slide">
                            <div class="card-body text-center">
                                <p>Produk Terjual Hari Ini</p>
                                <h4 class="counter" id="totalProductsSold">0</h4>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Grafik -->
        <div class="col-md-12 col-lg-12 mt-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Penjualan 7 Hari Terakhir</h4>
                </div>
                <div class="card-body">
                    <canvas id="kasirChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/kasir/dashboardkasir.js') }}"></script>
@endpush --}}
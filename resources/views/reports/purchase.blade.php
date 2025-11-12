@extends('layouts.app')

@section('purchase.report')
<div class="conatiner-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Laporan Pembelian</h4>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="p-3">
                        <form method="GET" class="row g-2">
                            <div class="col-md-3">
                                <input type="date" name="start_date" class="form-control" 
                                       value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="end_date" class="form-control" 
                                       value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('reports.purchase') }}" class="btn btn-secondary w-100"><i class="fas fa-redo me-1"></i> Reset</a>
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Purchase</th>
                                    <th>Tanggal</th>
                                    <th>Supplier</th>
                                    <th>Metode/Kas</th>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Total</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($purchases as $purchase)
                                    @php
                                        $items = $purchase->purchaseItems;
                                        $rowCount = $items->count();
                                        $first = true;
                                    @endphp
                                    @foreach($items as $item)
                                        <tr>
                                            @if($first)
                                                <td rowspan="{{ $rowCount }}">{{ $no++ }}</td>
                                                <td rowspan="{{ $rowCount }}">{{ $purchase->purchase_number }}</td>
                                                <td rowspan="{{ $rowCount }}">{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                                                <td rowspan="{{ $rowCount }}">{{ $purchase->supplier->name ?? '-' }}</td>
                                                <td rowspan="{{ $rowCount }}">{{ $purchase->cash->name ?? $purchase->type_payment }}</td>
                                            @endif

                                            <td>{{ $item->product->name ?? '-' }}</td>
                                            <td>{{ $item->product->category->name ?? '-' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->purchase_price,0,',','.') }}</td>
                                            <td>{{ number_format($item->total_price,0,',','.') }}</td>

                                            @if($first)
                                                <td rowspan="{{ $rowCount }}">{{ $purchase->description ?? '-' }}</td>
                                            @endif
                                        </tr>
                                        @php $first = false; @endphp
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

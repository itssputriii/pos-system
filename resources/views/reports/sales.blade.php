@extends('layouts.app')

@section('report.sales')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Sales Report</h4>
                    </div>
                </div>

                <div class="card-body">
                    <form method="GET" action="{{ route('reports.sales') }}" class="mb-3">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped" data-toggle="data-table" style="width: 100%;" data-url="{{ route('reports.sales') }}">
                            <thead class="text-center">
                                <tr>
                                    <th>Order Number</th>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Total Cost</th>
                                    <th>Items</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr class="text-center">
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->order_date->format('Y-m-d') }}</td>
                                    <td>{{ $order->customer ? $order->customer->name : '-' }}</td>
                                    <td>{{ number_format($order->total_cost, 0, ',', '.') }}</td>
                                    <td>
                                        <button 
                                            class="btn btn-sm btn-info" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#itemsModal{{ $order->id }}">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="itemsModal{{ $order->id }}" tabindex="-1" aria-labelledby="itemsModalLabel{{ $order->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="itemsModalLabel{{ $order->id }}">
                                                    Order Items - {{ $order->order_number }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                @if($order->orderItems->count() > 0)
                                                    <ul class="list-group">
                                                        @foreach($order->orderItems as $item)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                <span>
                                                                    {{ $item->product ? $item->product->name : '-' }}  
                                                                    <small class="text-muted">x{{ $item->quantity }}</small>
                                                                </span>
                                                                <strong>{{ number_format($item->total_price, 0, ',', '.') }}</strong>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p class="text-muted mb-0">No items found.</p>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

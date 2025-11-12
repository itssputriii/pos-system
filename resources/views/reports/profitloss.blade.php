@extends('layouts.app')

@section('reports.profitloss')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row mb-3">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Profit & Loss Report</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-2 mb-4">
                        <div class="col-md-3">
                            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('reports.profitloss') }}" class="btn btn-secondary w-100"><i class="fas fa-redo me-1"></i> Reset</a>
                        </div>
                    </form>

                    <div class="d-flex justify-content-center mb-4" style="gap: 30px;">
                        <div class="card text-center p-4" style="min-width: 220px; border-radius: 12px; box-shadow: 0 6px 10px rgba(0,0,0,0.15);">
                            <h5 class="mb-3">Total Income</h5>
                            <h3 class="text-success mb-0">Rp {{ number_format($totalIncome,0,',','.') }}</h3>
                        </div>

                        <div class="card text-center p-4" style="min-width: 220px; border-radius: 12px; box-shadow: 0 6px 10px rgba(0,0,0,0.15);">
                            <h5 class="mb-3">Total Expense</h5>
                            <h3 class="text-danger mb-0">Rp {{ number_format($totalExpense,0,',','.') }}</h3>
                        </div>

                        <div class="card text-center p-4" style="min-width: 220px; border-radius: 12px; box-shadow: 0 6px 10px rgba(0,0,0,0.15);">
                            <h5 class="mb-3">Profit / Loss</h5>
                            <h3 class="{{ $profitLoss >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                                {{ number_format($profitLoss,0,',','.') }}
                            </h3>
                        </div>
                    </div>
                 
                    <ul class="nav nav-tabs mb-3" id="plTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales" type="button">Sales</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="purchases-tab" data-bs-toggle="tab" data-bs-target="#purchases" type="button">Purchases</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button">Transactions</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="adjustments-tab" data-bs-toggle="tab" data-bs-target="#adjustments" type="button">Adjustments</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="opname-tab" data-bs-toggle="tab" data-bs-target="#opname" type="button">Stock Opname</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        {{-- Sales --}}
                        <div class="tab-pane fade show active" id="sales">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Date</th>
                                            <th>Order Number</th>
                                            <th>Cash</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sales as $index => $pl)
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($pl->date)->format('Y-m-d') }}</td>
                                            <td>{{ optional($pl->order)->order_number ?? '-' }}</td>
                                            <td>{{ optional($pl->cash)->name ?? '-' }}</td>
                                            <td>{{ number_format($pl->amount,0,',','.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Purchases --}}
                        <div class="tab-pane fade" id="purchases">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Date</th>
                                            <th>Purchase Number</th>
                                            <th>Cash</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchases as $index => $pl)
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($pl->date)->format('Y-m-d') }}</td>
                                            <td>{{ optional($pl->purchase)->purchase_number ?? '-' }}</td>
                                            <td>{{ optional($pl->cash)->name ?? '-' }}</td>
                                            <td>{{ number_format($pl->amount,0,',','.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Transactions --}}
                        <div class="tab-pane fade" id="transactions">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Date</th>
                                            <th>Transaction</th>
                                            <th>Cash</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($transactions as $index => $pl)
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($pl->date)->format('Y-m-d') }}</td>
                                            <td>{{ optional($pl->transaction)->name ?? '-' }}</td>
                                            <td>{{ optional($pl->cash)->name ?? '-' }}</td>
                                            <td>{{ number_format($pl->amount,0,',','.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Adjustments --}}
                        <div class="tab-pane fade" id="adjustments">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($adjustments as $index => $pl)
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($pl->date)->format('Y-m-d') }}</td>
                                            <td>{{ $pl->category }}</td>
                                            <td>{{ number_format($pl->amount,0,',','.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Stock Opname --}}
                        <div class="tab-pane fade" id="opname">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($stockOpnames as $index => $pl)
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($pl->date)->format('Y-m-d') }}</td>
                                            <td>{{ $pl->category }}</td>
                                            <td>{{ number_format($pl->amount,0,',','.') }}</td>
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
    </div>
</div>
@endsection

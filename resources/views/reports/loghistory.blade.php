@extends('layouts.app')

@section('reports.loghistory')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex flex-column">
                    <div class="header-title mb-3">
                        <h4 class="card-title mb-0">Log History Report</h4>
                    </div>

                    <form method="GET" action="{{ route('reports.loghistories') }}" class="row mb-3">
                        <div class="col-md-3 mb-2">
                            <label>User</label>
                            <select name="user_id" class="form-control form-control-sm">
                                <option value="">All Users</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label>Table</label>
                            <select name="table_name" class="form-control form-control-sm">
                                <option value="">All Tables</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table }}" {{ request('table_name') == $table ? 'selected' : '' }}>
                                        {{ $table }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-12 mt-2">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                            <a href="{{ route('reports.loghistories') }}" class="btn btn-sm btn-secondary"><i class="fas fa-redo me-1"></i> Reset</a>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="loghistory-table">
                            <thead class="text-center">
                                <tr>
                                    <th>ID</th>
                                    <th>Table</th>
                                    <th>Entity ID</th>
                                    <th>Action</th>
                                    <th>User</th>
                                    <th>Data</th> 
                                    <th>Log Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr>
                                    <td class="text-center">{{ $log->id }}</td>
                                    <td>{{ $log->table_name }}</td>
                                    <td class="text-center">{{ $log->entity_id }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $log->action == 'create' ? 'success' : ($log->action == 'update' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($log->action) }}
                                        </span>
                                    </td>
                                    <td>{{ $log->userData->name ?? 'Unknown' }}</td>

                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-info view-log-btn" data-bs-toggle="modal" data-bs-target="#logModal"
                                            data-old="{{ $log->old_data }}" 
                                            data-new="{{ $log->new_data }}">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>

                                    <td class="text-center" title="{{ $log->timestamp->format('d M Y') }}">
                                        {{ $log->timestamp->format('d M Y') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-2">No logs found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
                        <div>
                            {{ $logs->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="logModal" tabindex="-1" aria-labelledby="logModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6>Old Data</h6>
                <pre id="modal-old-data" style="white-space:pre-wrap;"></pre>

                <h6 class="mt-3">New Data</h6>
                <pre id="modal-new-data" style="white-space:pre-wrap;"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


{{-- Script --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/reports/loghistory.js') }}"></script>
@endsection
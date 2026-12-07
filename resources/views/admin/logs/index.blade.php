@extends('layouts.app')

@section('title', 'Activity Audit Logs')
@section('page_title', 'System Activity Audit Trail')
@section('page_subtitle', 'Immutable audit logs tracking system actions, report status updates, logins, and maintenance activities.')

@section('content')
<!-- Filter Card -->
<div class="card mb-4 border-0 shadow-sm p-3">
    <form method="GET" action="{{ route('admin.logs.index') }}" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" class="form-control form-control-sm" name="search" value="{{ request('search') }}" placeholder="Search action, description, IP, or user...">
        </div>
        <div class="col-md-3">
            <select class="form-select form-select-sm" name="action">
                <option value="">All Action Types</option>
                @foreach($actionTypes as $type)
                    <option value="{{ $type }}" {{ request('action') == $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" class="form-control form-control-sm" name="from_date" value="{{ request('from_date') }}" title="From Date">
        </div>
        <div class="col-md-2">
            <input type="date" class="form-control form-control-sm" name="to_date" value="{{ request('to_date') }}" title="To Date">
        </div>
        <div class="col-md-1 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100" title="Apply Filter"><i class="bi bi-funnel-fill"></i></button>
            @if(request()->anyFilled(['search', 'action', 'from_date', 'to_date']))
                <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Logs Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action Type</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="small text-muted" style="white-space: nowrap;">
                                <i class="bi bi-clock me-1"></i>{{ $log->created_at->format('M d, Y h:i:s A') }}
                            </td>
                            <td>
                                @if($log->user)
                                    <div class="fw-bold text-dark small">{{ $log->user->name }}</div>
                                    <div class="small text-muted" style="font-size: 0.7rem;">{{ $log->user->role }}</div>
                                @else
                                    <span class="text-muted small fst-italic">System Daemon</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark border font-monospace" style="font-size: 0.75rem;">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="small">{{ $log->description }}</td>
                            <td class="small text-muted font-monospace" style="font-size: 0.75rem;">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No activity logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'Equipment Records')
@section('page_title', 'Classroom Equipment & Facility Registry')
@section('page_subtitle', 'Track asset codes, operating condition, serial numbers, and equipment locations.')

@section('page_actions')
<a href="{{ route('admin.facilities.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
    <i class="bi bi-plus-circle"></i> Register Equipment
</a>
@endsection

@section('content')
<!-- Filter Bar -->
<div class="card mb-4 border-0 shadow-sm p-3">
    <form method="GET" action="{{ route('admin.facilities.index') }}" class="row g-2 align-items-center">
        <div class="col-md-3">
            <input type="text" class="form-control form-control-sm" name="search" value="{{ request('search') }}" placeholder="Search name, code, serial...">
        </div>
        <div class="col-md-3">
            <select class="form-select form-select-sm" name="category_id">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select form-select-sm" name="condition">
                <option value="">All Conditions</option>
                <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Good</option>
                <option value="fair" {{ request('condition') == 'fair' ? 'selected' : '' }}>Fair</option>
                <option value="damaged" {{ request('condition') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                <option value="under_maintenance" {{ request('condition') == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                <option value="decommissioned" {{ request('condition') == 'decommissioned' ? 'selected' : '' }}>Decommissioned</option>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select form-select-sm" name="building_id">
                <option value="">All Buildings</option>
                @foreach($buildings as $b)
                    <option value="{{ $b->id }}" {{ request('building_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->code }} - {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel-fill"></i></button>
            @if(request()->anyFilled(['search', 'category_id', 'condition', 'building_id']))
                <a href="{{ route('admin.facilities.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Facilities Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Asset Code</th>
                        <th>Equipment Name & Model</th>
                        <th>Location</th>
                        <th>Category</th>
                        <th>Condition</th>
                        <th>Est. Value (₱)</th>
                        <th>Incident Count</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facilities as $f)
                        <tr>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark border">{{ $f->facility_code }}</span>
                                @if($f->serial_number)
                                    <div class="small text-muted" style="font-size: 0.7rem;">SN: {{ $f->serial_number }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $f->name }}</div>
                                @if($f->brand_model)
                                    <div class="small text-muted">{{ $f->brand_model }}</div>
                                @endif
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $f->classroom->full_location }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi {{ $f->category->icon ?? 'bi-tools' }} me-1"></i>
                                    {{ $f->category->name }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $condBadge = match($f->condition) {
                                        'good' => 'success',
                                        'fair' => 'info text-dark',
                                        'damaged' => 'danger',
                                        'under_maintenance' => 'warning text-dark',
                                        'decommissioned' => 'secondary',
                                        default => 'light text-dark'
                                    };
                                @endphp
                                <span class="badge bg-{{ $condBadge }} px-2 py-1">
                                    {{ ucfirst(str_replace('_', ' ', $f->condition)) }}
                                </span>
                            </td>
                            <td class="small fw-semibold">₱{{ number_format($f->estimated_cost, 2) }}</td>
                            <td>
                                @if($f->damage_reports_count >= 2)
                                    <span class="badge bg-danger rounded-pill px-2 py-1" title="Chronic recurring issue">
                                        <i class="bi bi-arrow-repeat me-1"></i>{{ $f->damage_reports_count }} reports
                                    </span>
                                @elseif($f->damage_reports_count == 1)
                                    <span class="badge bg-warning-subtle text-dark border">1 report</span>
                                @else
                                    <span class="badge bg-light text-muted border">0 reports</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    @if($f->damage_reports_count > 0)
                                        <a href="{{ route('admin.recurring.facility_history', $f->id) }}" class="btn btn-outline-info" title="Breakdown History">
                                            <i class="bi bi-clock-history"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.facilities.edit', $f->id) }}" class="btn btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $f->id) }}" onsubmit="return confirm('Delete equipment record {{ $f->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No equipment records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($facilities->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $facilities->links() }}
        </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'Classrooms')
@section('page_title', 'Classrooms Management')
@section('page_subtitle', 'Maintain classroom inventory, room capacities, and operational statuses.')

@section('page_actions')
<a href="{{ route('admin.classrooms.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
    <i class="bi bi-plus-circle"></i> Add Classroom
</a>
@endsection

@section('content')
<!-- Filter Bar -->
<div class="card mb-4 border-0 shadow-sm p-3">
    <form method="GET" action="{{ route('admin.classrooms.index') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" class="form-control form-control-sm" name="search" value="{{ request('search') }}" placeholder="Search room number or room name...">
        </div>
        <div class="col-md-4">
            <select class="form-select form-select-sm" name="building_id">
                <option value="">All Buildings</option>
                @foreach($buildings as $b)
                    <option value="{{ $b->id }}" {{ request('building_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel-fill"></i> Filter</button>
            @if(request()->anyFilled(['search', 'building_id']))
                <a href="{{ route('admin.classrooms.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Classrooms Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Room #</th>
                        <th>Building</th>
                        <th>Room Description</th>
                        <th>Floor Level</th>
                        <th>Capacity</th>
                        <th>Equipment Count</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classrooms as $c)
                        <tr>
                            <td class="fw-bold">Room {{ $c->room_number }}</td>
                            <td>{{ $c->building->name ?? 'N/A' }}</td>
                            <td class="small">{{ $c->name ?? 'Standard Classroom' }}</td>
                            <td>Level {{ $c->floor_level }}</td>
                            <td>{{ $c->capacity }} seats</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $c->facilities_count }} items</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $c->status === 'available' ? 'success' : 'warning' }}-subtle text-{{ $c->status === 'available' ? 'success' : 'warning' }}-emphasis border">
                                    {{ ucfirst(str_replace('_', ' ', $c->status)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.recurring.classroom_history', $c->id) }}" class="btn btn-outline-info" title="History">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                    <a href="{{ route('admin.classrooms.edit', $c->id) }}" class="btn btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.classrooms.destroy', $c->id) }}" onsubmit="return confirm('Delete classroom Room {{ $c->room_number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No classrooms found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($classrooms->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $classrooms->links() }}
        </div>
    @endif
</div>
@endsection

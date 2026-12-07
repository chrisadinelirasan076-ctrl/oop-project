@extends('layouts.app')

@section('title', 'School Buildings')
@section('page_title', 'School Buildings Management')
@section('page_subtitle', 'Register and manage campus infrastructure and building structures.')

@section('page_actions')
<a href="{{ route('admin.buildings.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
    <i class="bi bi-plus-circle"></i> Add Building
</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Building Name</th>
                        <th>Floors</th>
                        <th>Classrooms</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buildings as $b)
                        <tr>
                            <td class="fw-bold"><span class="badge bg-secondary-subtle text-dark border">{{ $b->code }}</span></td>
                            <td class="fw-semibold">{{ $b->name }}</td>
                            <td>{{ $b->number_of_floors }} Floor(s)</td>
                            <td>{{ $b->classrooms_count }} Rooms</td>
                            <td>
                                <span class="badge bg-{{ $b->is_active ? 'success' : 'danger' }}-subtle text-{{ $b->is_active ? 'success' : 'danger' }} border">
                                    {{ $b->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.buildings.edit', $b->id) }}" class="btn btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.buildings.destroy', $b->id) }}" onsubmit="return confirm('Are you sure you want to delete this building?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No buildings registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

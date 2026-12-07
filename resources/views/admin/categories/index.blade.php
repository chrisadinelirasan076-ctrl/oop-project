@extends('layouts.app')

@section('title', 'Facility Categories')
@section('page_title', 'Facility Categories Management')
@section('page_subtitle', 'Manage categories for equipment (HVAC, Lighting, Projectors, Furniture, Doors, Plumbing).')

@section('page_actions')
<a href="{{ route('admin.categories.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
    <i class="bi bi-plus-circle"></i> Add Category
</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Category Code</th>
                        <th>Icon Preview</th>
                        <th>Description</th>
                        <th>Registered Equipment</th>
                        <th>Reported Incidents</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td class="fw-bold">
                                <i class="bi {{ $cat->icon ?? 'bi-tools' }} text-primary me-2 fs-5"></i>
                                {{ $cat->name }}
                            </td>
                            <td><span class="badge bg-secondary-subtle text-dark border">{{ $cat->code }}</span></td>
                            <td><code>{{ $cat->icon }}</code></td>
                            <td class="small text-muted">{{ Str::limit($cat->description, 50) }}</td>
                            <td>{{ $cat->facilities_count }} items</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $cat->damage_reports_count }} reports</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" onsubmit="return confirm('Delete category {{ $cat->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No categories registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

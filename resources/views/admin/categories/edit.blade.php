@extends('layouts.app')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category: ' . $category->name)
@section('page_subtitle', 'Update category codes and iconography.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="code" class="form-label small fw-semibold">Category Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $category->code) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="icon" class="form-label small fw-semibold">Bootstrap Icon Class</label>
                            <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $category->icon) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label small fw-semibold">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

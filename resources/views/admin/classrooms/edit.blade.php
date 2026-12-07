@extends('layouts.app')

@section('title', 'Edit Classroom')
@section('page_title', 'Edit Classroom: Room ' . $classroom->room_number)
@section('page_subtitle', 'Update room status and specifications.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.classrooms.update', $classroom->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="building_id" class="form-label small fw-semibold">School Building <span class="text-danger">*</span></label>
                            <select class="form-select @error('building_id') is-invalid @enderror" id="building_id" name="building_id" required>
                                @foreach($buildings as $b)
                                    <option value="{{ $b->id }}" {{ old('building_id', $classroom->building_id) == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('building_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="room_number" class="form-label small fw-semibold">Room Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('room_number') is-invalid @enderror" id="room_number" name="room_number" value="{{ old('room_number', $classroom->room_number) }}" required>
                            @error('room_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Classroom Name / Title</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $classroom->name) }}">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="floor_level" class="form-label small fw-semibold">Floor Level <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="50" class="form-control" id="floor_level" name="floor_level" value="{{ old('floor_level', $classroom->floor_level) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="capacity" class="form-label small fw-semibold">Capacity <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="500" class="form-control" id="capacity" name="capacity" value="{{ old('capacity', $classroom->capacity) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="available" {{ old('status', $classroom->status) === 'available' ? 'selected' : '' }}>Available</option>
                                <option value="under_maintenance" {{ old('status', $classroom->status) === 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                <option value="inactive" {{ old('status', $classroom->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label small fw-semibold">Room Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes', $classroom->notes) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.classrooms.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Classroom</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

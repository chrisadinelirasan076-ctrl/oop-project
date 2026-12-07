@extends('layouts.app')

@section('title', 'Add Classroom')
@section('page_title', 'Register New Classroom')
@section('page_subtitle', 'Associate a classroom with a building, define student capacity and floor location.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.classrooms.store') }}">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="building_id" class="form-label small fw-semibold">School Building <span class="text-danger">*</span></label>
                            <select class="form-select @error('building_id') is-invalid @enderror" id="building_id" name="building_id" required>
                                <option value="" disabled selected>-- Select Building --</option>
                                @foreach($buildings as $b)
                                    <option value="{{ $b->id }}" {{ old('building_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('building_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="room_number" class="form-label small fw-semibold">Room Number / Identifier <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('room_number') is-invalid @enderror" id="room_number" name="room_number" value="{{ old('room_number') }}" required placeholder="e.g. 101, Lab 202">
                            @error('room_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Classroom Name / Room Title</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Multimedia Presentation Room, Biology Laboratory">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="floor_level" class="form-label small fw-semibold">Floor Level <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="50" class="form-control @error('floor_level') is-invalid @enderror" id="floor_level" name="floor_level" value="{{ old('floor_level', 1) }}" required>
                            @error('floor_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="capacity" class="form-label small fw-semibold">Seating Capacity <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="500" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" value="{{ old('capacity', 40) }}" required>
                            @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label small fw-semibold">Operational Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="available" selected>Available</option>
                                <option value="under_maintenance">Under Maintenance</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label small fw-semibold">Room Notes / Installed Assets</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="e.g. Contains 2 AC units, ceiling mounted projector, 45 armchairs...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.classrooms.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Classroom</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Notifications')
@section('page_title', 'System Notifications')
@section('page_subtitle', 'Stay updated on damage report reviews, technician assignments, and maintenance completions.')

@section('page_actions')
@if($notifications->where('is_read', false)->count() > 0)
    <form method="POST" action="{{ route('notifications.read_all') }}">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
            <i class="bi bi-check2-all"></i> Mark All as Read
        </button>
    </form>
@endif
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($notifications as $n)
                        <div class="list-group-item p-3 {{ !$n->is_read ? 'bg-light' : '' }} d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-start gap-3">
                                <div class="mt-1">
                                    @if($n->type === 'danger')
                                        <i class="bi bi-exclamation-octagon-fill text-danger fs-4"></i>
                                    @elseif($n->type === 'warning')
                                        <i class="bi bi-exclamation-triangle-fill text-warning fs-4"></i>
                                    @elseif($n->type === 'success')
                                        <i class="bi bi-check-circle-fill text-success fs-4"></i>
                                    @else
                                        <i class="bi bi-info-circle-fill text-primary fs-4"></i>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold text-dark {{ !$n->is_read ? 'text-primary' : '' }}">
                                        {{ $n->title }}
                                        @if(!$n->is_read)
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-2" style="font-size: 0.65rem;">NEW</span>
                                        @endif
                                    </h6>
                                    <p class="mb-1 text-secondary small">{{ $n->message }}</p>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock me-1"></i>{{ $n->created_at->diffForHumans() }} ({{ $n->created_at->format('M d, Y h:i A') }})
                                    </span>
                                </div>
                            </div>
                            <div>
                                @if($n->link)
                                    <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary">
                                            View Details &rarr;
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bell-slash fs-2 d-block mb-2 text-secondary"></i>
                            You have no notifications at this time.
                        </div>
                    @endforelse
                </div>
            </div>
            @if($notifications->hasPages())
                <div class="card-footer bg-white py-3 border-top">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

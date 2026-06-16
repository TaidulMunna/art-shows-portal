@extends('layouts.app')
@auth
    <div class="mb-4">
        <a href="{{ route('events.create') }}" class="btn btn-primary">Post a New Show</a>
    </div>
@endauth

@section('content')
<div class="row mb-3">
    <div class="col-md-8">
        <h2>Upcoming Exhibitions in Riga</h2>
        <p class="text-muted">Discover local gallery openings, installations, and creative events.</p>
    </div>
</div>

<div class="row">
    @forelse($events as $event)
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                @if($event->image_path)
    <img src="{{ asset('storage/' . $event->image_path) }}" class="card-img-top" alt="Event Poster" style="height: 250px; object-fit: cover;">
@else
    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
        <span class="text-muted">No Poster Available</span>
    </div>
@endif
                <div class="card-body">
                    <h4 class="card-title">{{ $event->title }}</h4>
                    <h6 class="card-subtitle mb-2 text-danger">📍 {{ $event->venue }}</h6>
                    <p class="card-text mt-3">{{ $event->description }}</p>
                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this show?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete Show</button>
            </form>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <small class="text-muted">🗓 {{ $event->event_date->format('l, F j, Y \a\t H:i') }}</small>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><p>No upcoming shows right now. Be the first to post one!</p></div>
    @endforelse
</div>
@endsection
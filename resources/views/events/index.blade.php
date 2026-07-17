@extends('layouts.app')

@section('title', 'Browse Events')

@section('content')
<div class="hero">
    <div class="container">
        <h1 class="display-6 fw-bold mb-3">Find your next event in Ghana</h1>
        <p class="lead mb-4 opacity-75">Concerts, conferences, church programs, weddings & more — all in one place.</p>
        <form method="GET" action="{{ route('events.index') }}" class="row g-2 bg-white p-3 rounded-4 shadow">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search events...">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="region" class="form-select">
                    <option value="">All regions</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region }}" @selected(request('region') == $region)>{{ $region }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-gold w-100" type="submit">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">{{ $events->total() }} upcoming events</h4>
    </div>

    <div class="row g-4">
        @forelse ($events as $event)
            <div class="col-md-4">
                <a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none text-reset">
                    <div class="event-card h-100">
                        <div class="event-banner position-relative">
                            {{ $event->title }}
                            @if ($event->is_featured)
                                <span class="badge badge-featured position-absolute top-0 end-0 m-2">Featured</span>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="small text-muted mb-1">{{ $event->category->name }}</div>
                            <h6 class="fw-semibold mb-2">{{ $event->title }}</h6>
                            <div class="small text-muted mb-1"><i class="bi bi-calendar3 me-1"></i>{{ $event->event_date->format('D, M j, Y') }}</div>
                            <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $event->venue->name }}, {{ $event->venue->city }}</div>
                            <div class="fw-semibold text-brand">From {{ $event->formatted_starting_price }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">No events match your search. Try a different filter.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">
        {{ $events->links() }}
    </div>
</div>
@endsection

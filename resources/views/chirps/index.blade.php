@extends('layouts.app')

@section('title', 'Chirps')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Chirps</h1>
            <p class="text-muted mb-0">See recent chirps and share your short ideas.</p>
        </div>
        <a href="{{ route('chirps.create') }}" class="btn btn-primary">New Chirp</a>
    </div>

    <form method="GET" action="{{ route('chirps.index') }}" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search chirps...">
            <button type="submit" class="btn btn-outline-secondary">Search</button>
            @if(request('search'))
                <a href="{{ route('chirps.index') }}" class="btn btn-outline-danger">Clear</a>
            @endif
        </div>
    </form>

    @forelse($chirps as $chirp)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title mb-1">{{ $chirp->user->name }}</h5>
                        <p class="text-muted small mb-0">{{ $chirp->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="text-end">
                        <form method="POST" action="{{ route($chirp->likes->contains('user_id', auth()->id()) ? 'chirps.unlike' : 'chirps.like', $chirp) }}">
                            @csrf
                            @if($chirp->likes->contains('user_id', auth()->id()))
                                @method('DELETE')
                            @endif
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                {{ $chirp->likes->count() }} ❤️
                            </button>
                        </form>
                    </div>
                </div>

                <p class="card-text mt-3">{{ $chirp->message }}</p>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        {{ $chirp->created_at->diffForHumans() }}
                        @if($chirp->created_at != $chirp->updated_at)
                            · edited
                        @endif
                    </div>
                    @if(auth()->id() == $chirp->user_id)
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('chirps.edit', $chirp) }}" class="btn btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('chirps.destroy', $chirp) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this chirp?')">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Nenhum chirp ainda. Crie o primeiro!</div>
    @endforelse

    <div class="d-flex justify-content-center mt-4">
        {{ $chirps->links('pagination::bootstrap-5') }}
    </div>
@endsection

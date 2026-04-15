@extends('layouts.app')

@section('title', 'Edit Chirp')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Edit Chirp</h1>
            <p class="text-muted mb-0">Update your message before submitting.</p>
        </div>
        <a href="{{ route('chirps.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('chirps.update', $chirp) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" required>{{ old('message', $chirp->message) }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
@endsection

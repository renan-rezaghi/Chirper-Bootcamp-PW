@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">About the Project</h4>
                </div>
                <div class="card-body">
                    <p class="text-secondary">This project was created to demonstrate a simple messaging system (Chirps) using Laravel and Bootstrap.</p>
                    <p>It shows how to create protected routes, submission forms, and profile editing, plus a responsive interface with Blade.</p>

                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <h5>Laravel</h5>
                                <p class="mb-0">Authentication, routes, and controllers with Blade.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <h5>Bootstrap</h5>
                                <p class="mb-0">Clean layout and responsive navigation without relying on Vite or Inertia.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Chirps</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
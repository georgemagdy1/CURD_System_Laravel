@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="fw-bold mb-2">{{ $post->title }}</h1>
                <p class="text-muted small mb-4">
                    <i class="fas fa-calendar me-1"></i>{{ $post->created_at->format('F d, Y') }}
                </p>
                <hr>
                <p class="lead lh-lg">{{ $post->body }}</p>
                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning text-white">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="ms-auto"
                          onsubmit="return confirm('Delete this post?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger"><i class="fas fa-trash me-2"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
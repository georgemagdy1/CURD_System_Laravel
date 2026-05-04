@extends('layouts.app')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-primary"></i>All Posts</h5>
        <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> New Post
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td class="ps-4 text-muted">{{ $post->id }}</td>
                    <td>
                        <a href="{{ route('posts.show', $post) }}" class="text-decoration-none fw-semibold text-dark">
                            {{ $post->title }}
                        </a>
                        <p class="text-muted small mb-0">{{ Str::limit($post->body, 60) }}</p>
                    </td>
                    <td class="text-muted small">{{ $post->created_at->format('M d, Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-info me-1">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this post?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>No posts yet.
                        <a href="{{ route('posts.create') }}">Create one!</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($posts->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        {{ $posts->links() }}
    </div>
    @endif
</div>
@endsection
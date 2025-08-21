@extends('layouts.app')

@section('content')
<div class="container fade-in-up">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-4 text-primary mb-0">📝 Blog Posts</h1>
                    <p class="text-muted">Manage and view all your blog posts</p>
                </div>
                <a href="{{ route('posts.create') }}" class="btn btn-success btn-lg">
                    <i class="fas fa-plus"></i> Create New Post
                </a>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Posts Grid -->
    @if (count($posts) > 0)
        <div class="row">
            @foreach ($posts as $index => $post)
                <div class="col-lg-4 col-md-6 mb-4" style="animation-delay: {{ $index * 0.1 }}s;">
                    <div class="card h-100 shadow-sm hover-shadow fade-in-up">
                        <div class="position-relative">
                            <img src="{{ asset('images/'.$post->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $post->title }}"
                                 style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-2">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('posts.show', $post->id) }}">
                                                <i class="fas fa-eye text-info"></i> View
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('posts.edit', $post->id) }}">
                                                <i class="fas fa-edit text-warning"></i> Edit
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this post?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-primary">{{ $post->title }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($post->description, 100) }}
                            </p>
                            <div class="mt-auto">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> {{ $post->created_at->format('M d, Y') }}
                                </small>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> Read More
                                </a>
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card shadow-sm fade-in-up">
                    <div class="card-body py-5">
                        <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No Posts Found</h4>
                        <p class="text-muted">Start creating your first blog post to get started!</p>
                        <a href="{{ route('posts.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Your First Post
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transition: all 0.3s ease;
}

.card {
    transition: all 0.3s ease;
    border: none;
    border-radius: 15px;
}

.card-img-top {
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

.btn {
    border-radius: 8px;
}

.alert {
    border-radius: 10px;
    border: none;
}

.display-4 {
    font-weight: 600;
}

.fade-in-up {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection

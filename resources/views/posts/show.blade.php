@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h2 class="mb-0">{{ $post->title }}</h2>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <img class="img-fluid rounded shadow" src="{{ asset('images/'.$post->image) }}" alt="{{ $post->title }}">
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <h5 class="text-muted">Description:</h5>
                                <p class="lead">{{ $post->description }}</p>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> Created: {{ $post->created_at->format('F d, Y \a\t g:i A') }}
                                </small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Posts
                                </a>
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit Post
                                </a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Delete Post
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

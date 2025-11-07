@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Post</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please correct the following errors:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label>Body</label>
                    <textarea name="body" rows="6" class="form-control" required>{{ old('body', $post->body) }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Current Image</label><br>
                    @if ($post->image_path)
                        <img src="{{ asset('storage/' . $post->image_path) }}" width="120" class="rounded mb-2">
                    @else
                        <p class="text-muted">No image uploaded.</p>
                    @endif
                </div>

                <div class="form-group mb-3">
                    <label>Upload New Image (optional)</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Update Post</button>
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection

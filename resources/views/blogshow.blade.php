@extends('common.main')

@section('content')

<div class="container mt-4">

    <div class="card p-4 mb-4">

        <h2>{{ $blogs->title }}</h2>

        <p class="text-muted">
            By: {{ $blogs->user->name ?? 'Unknown User' }}
        </p>

        <p>
            Category: {{ $blogs->category->name ?? 'No Category' }}
        </p>

        <p>
            Description: {{ $blogs->description }}
        </p>

        <hr>

        <h5>Blog Content</h5>

        <div class="blog-content">
            {!! $blogs->body !!}
        </div>

        <h5>Tags</h5>

            @forelse ($blogs->tags as $tag)
                <a href="{{ route('blog.index', ['tag_id' => $tag->id, 'tab' => 'blogs']) }}"
                class="badge bg-primary text-decoration-none">
                    {{ $tag->name }}
                </a>
            @empty
                <p>No tags available.</p>
            @endforelse

    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>
    @endif

    <div class="card p-4 mb-4">

        <h4>Leave a Comment</h4>

        <form action="{{ route('comment.store', $blogs->id) }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label for="user_id" class="form-label">
                    Comment as
                </label>

                <select name="user_id"
                        id="user_id"
                        class="form-select"
                        required>

                    <option value="" disabled
                        {{ old('user_id') ? '' : 'selected' }}>
                        Choose a user
                    </option>

                    @foreach ($users as $user)
                        <option value="{{ $user->id }}"
                            {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach

                </select>

                @error('user_id')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <div class="mb-3">

                <textarea
                    name="comment"
                    class="form-control"
                    rows="3"
                    maxlength="1000"
                    placeholder="Write your comment..."
                    required>{{ old('comment') }}</textarea>

                @error('comment')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <button type="submit" class="btn btn-primary">
                Post Comment
            </button>

        </form>

    </div>

    <div class="card p-4">

        <h4>Comments ({{ $blogs->comments->count() }})</h4>

        @forelse ($blogs->comments as $comment)

            <div class="border-bottom py-3">

                <p class="mb-1">
                    {{ $comment->user->name ?? 'Unknown User' }}
                </p>

                <p class="mt-2">
                    {{ $comment->comment }}
                </p>

                <a href="#"
                    class="text-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteDialog"
                    data-action="{{ route('comment.destroy', $comment->id) }}"
                    data-title="Delete comment?"
                    data-message="Are you sure you want to delete this comment?">
                        Delete
                </a>

            </div>

        @empty

            <p>No comments yet. Be the first to comment!</p>

        @endforelse

    </div>

    <div class="clearfix mt-3">

        <a href="{{ route('blog.index') }}"
           class="btn btn-secondary"
           style="float: right !important;">
            Back to Blogs
        </a>

    </div>

    <div class="clearfix"></div>

</div>

@endsection
